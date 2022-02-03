<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 9:54 PM
 */

class Damage
{
    public $model;
    public $assistant;

    use \App\Damage\Model\DamageTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;
    use DocumentDuplicateItemRemover;

    public $document_type_option_id = 10;
    public $document_type_id = 2;

    public $table_name = "bill_damage_outs";

    public $items = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $item_ids = array();
    public $item_units = array();
    public $receiver_id = "";
    public $sales_coordinator_ids = array();
    public $edit_damage_info;
    public $branch_id = '';
    public $settings;

    public function __construct($connection = null)
    {
        $this->model = new App\Damage\Model\Damage();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Damage\Model\DamageView());
        $sql = "
        where bill_damage_outs.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_damage_outs",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_damage(){
        return $this->assistant->crud->object_vars_by_model(new App\Damage\Model\DamageView(),$this);
    }


    public function get_damage_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Damage\Model\DamageDocumentView());
        $sql = " left join documents on documents.document_id = bill_damage_outs.document_id 
        left join branches on branches.branch_id = documents.branch_id 
        left join checked_documents on checked_documents.document_id = bill_damage_outs.document_id 
        where bill_damage_outs.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $damage_document = new \App\Damage\Model\DamageDocumentView();

        foreach ($this->assistant->crud->retriever("bill_damage_outs",$columns,$sql,$data) as $key => $value){
            $damage_document->$key = $value;
        }
        $damage_document->net_payable_amount = $this->assistant->number->amount($damage_document->net_payable_amount);


        $damage_document->grand_total = $this->assistant->number->amount($damage_document->grand_total,2);


        $damage_document_custom_property_view = new \App\Damage\Model\DamageDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $bill_instance = new BillType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $damage_item_instance = new DamageItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($bill_instance->options,array(
            "id" => $this->document_type_option_id ///
        ));

        if ($filter){
            $damage_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($damage_document->document_id){
            $damage_document_custom_property_view->different_date = 0;
            $damage_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$damage_document->time);
            $damage_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$damage_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$damage_document->time) != $this->assistant->time->text_date_time("Y-m-d",$damage_document->issue_date)){
                $damage_document_custom_property_view->different_date = 1;
                $damage_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$damage_document->time);

            }
            $damage_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $damage_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$damage_document->issue_date);

            if ($damage_document->check_status_text){
                $damage_document->check_status_text = $string_instance->readable_text($damage_document->check_status_text);
            }
            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $damage_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $damage_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);
            $damage_document_custom_property_view->items = $damage_item_instance->get_damage_items($document_id);
            $damage_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($damage_document->net_payable_amount);
            $damage_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($damage_document_custom_property_view->support_images){
                $damage_document_custom_property_view->support_image_available = 1;
            }

        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($damage_document->receiver_id,$damage_document->creator_id,$damage_document->check_user_id,"",$damage_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\Damage\Model\DamageDocumentView(),
            $damage_document),
            get_object_vars($damage_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions);
    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Damage\Model\DamageBasicView());

        $sql = "left join documents on documents.document_id = bill_damage_outs.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        where documents.active != :delete  ";

        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and bill_damage_outs.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }
        if (!$document_id){
            $sql .= '  and documents.branch_id = :branch_id ';
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
        }

        if ($search_keyword){
            $sql .= " and 
            ( 
            bill_damage_outs.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }


        if ($limit and !$document_id){
            $sql .= " order by bill_damage_outs.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("bill_damage_outs",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['document_check_switch'] = 1;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }

    public function create(){
        //save bill damage
        $this->assistant->crud->creator("bill_damage_outs",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',

            //// damage items
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",
            "rate" => "array",
            "rate.*" => "required|numeric|positive_number",
            "quantity" => "array",
            "quantity.*" => "required|numeric|positive_number",

            "item_unit" => "array",
            "item_unit.*" => "required",
            "item_size" => "array",
            "item_size.*" => "required",
        ];
        if (!$this->settings->item_additional_fields['size']){
            unset($rules['item_size']);
            unset($rules['item_size.*']);
        }

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }



    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $setting_instance = $this->settings;
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);

        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }


        foreach ($this->branch_item_ids as $index => $branch_item_id){

            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));


            $this->items[] = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index],
                "flat_quantity" => 0,
                "flat_rate" => 0,
                "rate" => $item_rates[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? 0,
                "default_unit_id" => $stock_item['default_unit_id'],
                "name" => $stock_item['name'],
                "promotion_status" => $stock_item['promotion_status'],
                "promotion_category" => $stock_item['promotion_category'],
                "item_id" => $item_id
            ); /// line total,grand total,offer total etc added in calculation function




            $this->item_ids[] = $item_id;
        }
        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);

        foreach ($this->items as $index => $item){
            $branch_item_id = $item['branch_item_id'];
            //filter branch item
            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $size_stock_item = array();
            if ($setting_instance->item_additional_fields['size']){
                $size_stock_item = $array_instance->query_in_array($branch_item_sizes,array(
                    "branch_item_size_id" => $item_sizes[$index] ?? 0
                ));
            }

            $quantity = $item['quantity'];
            $unit_id = $item['unit_id'];
            $rate = $item['rate'];
            $item_id = $item['item_id'];

            $flat_quantity = $unit_instance->item_unit_quantity($quantity,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $flat_rate = $unit_instance->item_unit_price($rate,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );
            $this->items[$index]['flat_quantity'] = $flat_quantity;
            $this->items[$index]['flat_rate'] = $flat_rate;

            if ($setting_instance->item_additional_fields['size']){
                if ($size_stock_item['stock'] < $flat_quantity){
                    throw new Exception("Stock out of ".$stock_item['name']." - ".$size_stock_item['size']);
                }
            }
            else{
                if ($stock_item['stock'] < $flat_quantity){
                    throw new Exception("Stock out of ".$stock_item['name']);
                }
            }

        }



        // receive branch এ সিলেক্টেড আইটেম গুলোর branch item id,branch item size id assign করা আছে কিনা তা চেক করে নিচ্ছি
        $branch_items_of_receive_branch = $branch_item_instance->branch_items_of_branch($this->item_ids,$this->branch_id);

        $receive_branch_item_ids = array();
        foreach ($this->items as $index => $item){
            $receive_branch_item = $array_instance->query_in_array($branch_items_of_receive_branch,array(
                "item_id" => $item['item_id'],
            ));
            if (!$receive_branch_item){
                throw new Exception("Branch item not assign of item no. ".($index + 1));
            }
            else{
                $receive_branch_item_ids[] = $receive_branch_item['branch_item_id'];
                $item['branch_item_id'] = $receive_branch_item['branch_item_id'];
                $this->receive_items[] = $item;
            }
        }

        if ($setting_instance->item_additional_fields['size']){

            $branch_item_size_instance = new BranchItemSize($this->assistant->crud->connection);
            $branch_item_details = $branch_item_size_instance->get_branch_item_size_details($item_sizes);

            $branch_item_sizes_of_receive_branch = $branch_item_size_instance->get_multiple_branch_item_sizes($receive_branch_item_ids);

            foreach ($this->receive_items as $index => $item){
                $selected_size_details = $array_instance->query_in_array($branch_item_details,array(
                    "branch_item_size_id" => $item['branch_item_size_id']
                ));
                $this->receive_items[$index]['branch_item_size_id'] = 0;

                if ($selected_size_details){
                    $receive_branch_item_size = $array_instance->query_in_array($branch_item_sizes_of_receive_branch,array(
                        "branch_item_id" => $item['branch_item_id'],
                        "item_size_id" => $selected_size_details['item_size_id'],
                    ));
                    if ($receive_branch_item_size){
                        $this->receive_items[$index]['branch_item_size_id'] = $receive_branch_item_size['branch_item_size_id'];
                    }
                    else{
                        throw new Exception("Branch item size not assigned of item no. ".($index + 1));
                    }
                }

            }
        }



    }

    public function calculation(){
        $calculated_data = array(
            "grand_total" => 0,
            "actual_total" => 0,
            "total_vat" => 0,
            "discount" => 0,
            "net_payable_amount" => 0,
            "round_amount" => 0,
        );

        foreach ($this->items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['actual_total'] += $line_calculation['line_total'];
            $calculated_data['grand_total'] += $line_calculation['grand_total'];


            ///update item fields
            $this->items[$index]['flat_quantity'] = $line_calculation['flat_quantity'];
            $this->items[$index]['flat_rate'] = $line_calculation['flat_rate'];
            $this->items[$index]['line_total'] = $line_calculation['line_total'];
            $this->items[$index]['grand_total'] = $line_calculation['grand_total'];


        }


        $this->net_payable_amount = $this->grand_total;



        return $calculated_data;
    }

    public function line_calculation($item){
        $number_action = new NumberAction();
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "flat_rate" => 0,
            "quantity" => 0,
            "flat_quantity" => 0,
            "labor_cost" => 0,
            "grand_total" => 0,
            "name" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];
        $line_total_data['flat_quantity'] = $item['flat_quantity'];

        $line_total_data['flat_rate'] = $item['flat_rate'];

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);

        $line_total_data['grand_total'] = $line_total_data['line_total'];


        return $line_total_data;
    }

    public function form_data_collection(){
        $this->duplication_remove_of_request_items();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;


        return true;
    }

    public function generate_financial_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->business_type_id,$this->document_type_option_id);

        $item_account_id = $element_map_instance->get_element_account_id(42,$elements_map);

        foreach ($this->items as $item){
            // item account entry
            $accounts_manager_instance->add_registry($item_account_id,42,$this->receiver_id,$item['line_total'],"damage item ".$item['name'],$item['branch_item_id']);

        }

        return $accounts_manager_instance->execute();
    }


    public function generate_stock_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->stock_business_type_id,$this->document_type_option_id);

        $stock_item_account_id = $element_map_instance->get_element_account_id(43,$elements_map);
        $size_stock_item_account_id = $element_map_instance->get_element_account_id(83,$elements_map);
        $item_size_field_switch = $setting_instance->item_additional_fields['size'] ?? 0;

        foreach ($this->items as $item){
            // item stock account entry
            $accounts_manager_instance->add_registry($stock_item_account_id,43,$item['branch_item_id'],$item['flat_quantity'],"Damage item ".$item['name'],$item['branch_item_id'],$item['flat_rate']);
            if ($item_size_field_switch){
                $accounts_manager_instance->add_registry($size_stock_item_account_id,83,$item['branch_item_size_id'],$item['flat_quantity'],"Damage item ".$item['name'],$item['branch_item_size_id'],$item['flat_rate']);
            }
        }

        return $accounts_manager_instance->execute();
    }



    public function save_damage_items(){
        $damage_item_instance = new DamageItem($this->assistant->crud->connection);
        $damage_item_instance->document_id = $this->document_id;
        foreach ($this->items as $item){
            $damage_item_instance->branch_item_id = $item['branch_item_id'];
            $damage_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $damage_item_instance->quantity = $item['quantity'];
            $damage_item_instance->flat_quantity = $item['flat_quantity'];
            $damage_item_instance->rate = $item['rate'];
            $damage_item_instance->line_total = $item['line_total'];
            $damage_item_instance->unit_id = $item['unit_id'];

            $damage_item_instance->create();
        }
        return true;
    }


    public function add(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();
            $this->form_item_data_collection();

            $this->calculation();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_branch_id(),$this->receiver_id);
                $this->document_id = $document_info->document_id;


                /// save bill damage information
                $this->create();

                //save damage items information
                $this->save_damage_items();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                /// save financial accounts entries
                $generate_accounts = $this->generate_financial_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                /// save stock accounts entries
                $generate_accounts = $this->generate_stock_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                $this->save_activity($this->document_id,"add");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks($this->branch_item_ids));

                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        if ($debugger_instance->status){

            $debugger_instance->data = $this->get_basic($this->document_id);
        }

        return $debugger_instance;
    }




    public function edit_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function edit_form_data_collection(){
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        return true;
    }


    public function edit_basic(){
        return $this->assistant->crud->modifier("bill_damage_outs","where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
                "memo_number" => $this->memo_number
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->edit_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->edit_form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;


                /// update invoice sale information
                $this->edit_basic();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $this->save_activity($this->document_id,"edit");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message("Updated");
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function delete($document_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $settings = new Setting($this->assistant->crud->connection);
                $settings->update_property();
                $this->update_properties($document_id);

                $finance_accounts_adjustment_instance = new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$settings->business_type_id);

                $finance = $finance_accounts_adjustment_instance->execute();
                if (!$finance->status){
                    $debugger->merge_issues_from_other($finance);
                }

                $stock_accounts_adjustment_instance = new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$settings->stock_business_type_id);

                $stock = $stock_accounts_adjustment_instance->execute();
                if (!$stock->status){
                    $debugger->merge_issues_from_other($stock);
                }



                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->delete($document_id);
                $this->save_activity($document_id,"delete");
                if (!$debugger->issue_found()){
                    $transaction->status = 1;
                    $debugger->status = 1;
                    $debugger->add_message("Delete successful");
                }

            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
                $debugger->status = 0;
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }
}