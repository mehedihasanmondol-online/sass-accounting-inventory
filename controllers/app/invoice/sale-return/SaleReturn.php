<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/18/2021
 * Time: 4:10 PM
 */

class SaleReturn
{
    public $model;
    public $assistant;

    use \App\SaleReturn\Model\SaleReturnTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 2;
    public $document_type_id = 1;
    public $document_id = '';
    public $branch_id = "";
    public $receiver_id = "";
    public $member_id = "";
    public $table_name = "invoice_sale_returns";

    public $items = array();
    public $branch_items = array();
    public $items_units = array();
    public $item_ids = array();
    public $branch_item_ids = array();
    public $challan_ids = array();
    public $settings;
    public $manufacture = 0;
    public $refurbish_return = 0;

    public $sale_document_ids = array();
    public $sale_connector_data = array();


    public function __construct($connection = null)
    {
        $this->model = new App\SaleReturn\Model\SaleReturn();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleReturn\Model\SaleReturnView());
        $sql = "
        where invoice_sale_returns.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_sale_returns",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';
        $receiver_id = $requirement['receiver_id'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\SaleReturn\Model\SaleReturnBasicView());
        $sql = "left join documents on documents.document_id = invoice_sale_returns.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        left join profiles as customer_profile on customer_profile.user_id = documents.receiver_id 
        where documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($document_id){
            $sql .= ' and invoice_sale_returns.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }

        if ($receiver_id){
            $sql .= ' and documents.receiver_id = :receiver_id ';
            $data[':receiver_id'] = $receiver_id;
        }

        if (!$document_id){
            $sql .= '  and documents.branch_id = :branch_id ';
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
        }
        if ($search_keyword){
            $sql .= " and 
            ( 
            customer_profile.name like :customer_keyword or 
            customer_profile.mobile like :customer_mobile_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":customer_keyword" => "%$search_keyword%",
                ":customer_mobile_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }

        if ($limit and !$document_id){
            $sql .= " order by invoice_sale_returns.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("invoice_sale_returns",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['document_check_switch'] = 1;
                $debugger->data[$index]['payment_status_switch'] = 1;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
            $debugger->data['payment_status_switch'] = 1;
        }

        $debugger->status = 1;
        return $debugger;

    }
    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }
    public function get_net_payable_amount(){
        return $this->assistant->number->amount($this->net_payable_amount - $this->total_paid_amount);
    }
    public function get_activities($document_id){
        $payment_records = (new Payment($this->assistant->crud->connection))->get_payments_basic($document_id);
        $affected_ids = array($document_id);
        foreach ($payment_records as $item){
            $affected_ids[] = $item['document_id'];
        }

        $affected_ids = array_unique($affected_ids);

        return (new Activity($this->assistant->crud->connection))->get_list(array('affected_ids'=>$affected_ids))->data;


    }
    public function get_return_document($document_id){

        $columns = $this->assistant->crud->columns_by_model(new App\SaleReturn\Model\SaleReturnDocumentView());
        $sql = " left join documents on documents.document_id = invoice_sale_returns.document_id 
        
        left join checked_documents on checked_documents.document_id = invoice_sale_returns.document_id 
        where invoice_sale_returns.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $return_document = new \App\SaleReturn\Model\SaleReturnDocumentView();


        foreach ($this->assistant->crud->retriever("invoice_sale_returns",$columns,$sql,$data) as $key => $value){
            $return_document->$key = $value;
        }


        $return_document_custom_property_view = new \App\SaleReturn\Model\SaleReturnCustomPropertyView();
        $array_instance = new ArrayAction();
        $invoice_instance = new InvoiceType();
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $return_item_instance = new SaleReturnItem($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => $return_document->document_type_option
        ));

        if ($filter){
            $return_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($return_document->document_id){
            $return_document->round_amount = $this->assistant->number->amount($return_document->round_amount,2);
            $return_document->grand_total = $this->assistant->number->amount($return_document->grand_total,2);
            $return_document->net_payable_amount = $this->assistant->number->amount($return_document->net_payable_amount);
            $return_document->total_policy_reduce = $this->assistant->number->amount($return_document->total_policy_reduce,2);
            $return_document->policy_reduce = $this->assistant->number->amount($return_document->policy_reduce);

            $return_document_custom_property_view->different_date = 0;
            $return_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$return_document->time);
            $return_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$return_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$return_document->time) != $this->assistant->time->text_date_time("Y-m-d",$return_document->issue_date)){
                $return_document_custom_property_view->different_date = 1;
                $return_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$return_document->time);

            }

            $return_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $return_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$return_document->issue_date);

            $return_document_custom_property_view->items = $return_item_instance->get_return_items($document_id);
            $return_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($return_document_custom_property_view->support_images){
                $return_document_custom_property_view->support_image_available = 1;
            }
            $return_document_custom_property_view->payment_amount = $return_document->net_payable_amount - $return_document->total_paid_amount;
            $return_document_custom_property_view->payment_switch = 1;
            if ($return_document_custom_property_view->payment_amount <= 0){
                $return_document_custom_property_view->payment_switch = 0;
            }


            if ($this->assistant->client->logged_user_type() != "customer"){
                $return_document_custom_property_view->activities = $this->get_activities($document_id);
            }

        }

        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $document_action_instance->payment = 0;


        /*এখানে action permission গুলো pagecomponent permission থেকে নিবো।
        আর dropdown available calculation এর জন্য document action switch ব্যবহার করব, যেহেতু pagecomponent permission দিয়ে
        document action switch update করছি। তাই dropdown এর জন্য যা প্রয়োজন তাছাড়াও অতিরিক্ত switch on হয়ে যাচ্ছে, তাই
         যে switch গুলো প্রয়োজন নেই সেগুলো manually off করে দিচ্ছি।
        */

        if (!($document_action_permissions['payment'] ?? 0)){
            $return_document_custom_property_view->payment_switch = 0;
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($return_document->receiver_id,$return_document->creator_id,$return_document->check_user_id,'',$return_document->branch_id);

        return array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleReturn\Model\SaleReturnDocumentView(),$return_document),
            get_object_vars($return_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions);


    }


    public function create(){
        //save return
        $this->assistant->crud->creator("invoice_sale_returns",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }


    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',
            'receiver_id' => 'required',

            //// return items
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",
            'challan_id' => 'array|required',
            "challan_id.*" => "required",

            "rate" => "array",
            "rate.*" => "required|numeric|positive_number",
            "quantity" => "array",
            "quantity.*" => "required|numeric|positive_number|min:1",

            "item_unit" => "array",
            "item_unit.*" => "required",

            "item_size" => "array",
            "item_size.*" => "required",
            "item_inventory_type" => "array",
            "item_inventory_type.*" => "required",
            

        ];

        if (!$this->settings->item_additional_fields['size']['active']){
            unset($rules['item_size']);
            unset($rules['item_size.*']);
        }
        if (!$this->manufacture){
            unset($rules['item_inventory_type']);
            unset($rules['item_inventory_type.*']);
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

    public function form_data_collection(){
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? $this->branch_item_ids;
        $this->challan_ids = $_REQUEST['challan_id'] ?? $this->challan_ids;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->policy_reduce = $_REQUEST['policy_reduce'] ?? $this->policy_reduce;
        $this->refurbish_return = $_REQUEST['refurbish_return'] ?? $this->refurbish_return;
        $this->policy_reduce = empty($this->policy_reduce) ? 0 : $this->policy_reduce;
        $this->branch_id = $this->assistant->client->logged_branch_id();

        return true;
    }

    public function line_calculation($item){
        $number_action = $this->assistant->number;
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "quantity" => 0,
            "grand_total" => 0,
            "name" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];

        

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);
        return $line_total_data;
    }
    public function calculation(){
        $number_instance = new NumberAction();

        $calculated_data = array(
            "grand_total" => 0,
            "net_payable_amount" => 0,
            "round_amount" => 0,
            "total_policy_reduce" => 0,
        );

        foreach ($this->items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['grand_total'] += $line_calculation['line_total'];
            ///update item fields
            $this->items[$index]['line_total'] = $line_calculation['line_total'];
        }

        $this->total_policy_reduce = $this->assistant->number->amount(($calculated_data['grand_total'] * $this->policy_reduce) / 100);
        $this->grand_total = $calculated_data['grand_total'];

        $this->net_payable_amount = $this->grand_total - $this->total_policy_reduce;
        $round_figure = $number_instance->round($this->net_payable_amount);
        $this->round_amount = $round_figure['round_amount'];
        $this->net_payable_amount = $round_figure['amount'];

        return $calculated_data;
    }
    public function form_item_data_collection(){
        $setting_instance = $this->settings;
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $stock_type_instance = new ItemStockType();
        $inventory_type_recommended_tags = (new ItemInventoryType($this->assistant->crud->connection))->recommended_tags;

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $challan_ids = $_REQUEST['challan_id'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();
        $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
        $batches = $_REQUEST['batch'] ?? array();
        $warranty_serials = $_REQUEST['warranty_serial'] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids);

        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']['active']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }

        $branch_item_inventory_types = array();
        if ($this->manufacture){
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types($this->branch_item_ids);
        }

        $combined_stocks = array();
        if ($this->manufacture and $this->settings->item_additional_fields['size']['active']) {
            $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($this->branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes,
            "inventory_types" => $branch_item_inventory_types,
            "combined_stocks" => $combined_stocks,
        );


        foreach ($this->branch_item_ids as $index => $branch_item_id){
            //filter branch item
            $filter = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$filter){
                throw new Exception("Branch item not found");
            }

            $serials = $array_instance->remove_empty_elements(explode(",",$warranty_serials[$index] ?? ''));
            $quantity = $item_quantities[$index];
            if ($serials){
                $quantity = count($serials);
            }


            $arranged_item = array(
                "branch_item_id" => $branch_item_id,
                "challan_id" => $challan_ids[$index],
                "quantity" => $quantity,
                "rate" => $item_rates[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "original_branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "default_unit_id" => $filter['default_unit_id'],
                "name" => $filter['name'],
                "size" => '',
                "inventory_type" => '',
                "combined_stock_id" => '',
                "batch" => $batches[$index] ?? 0,
                "warranty_serial" => $warranty_serials[$index] ?? "",
                "warranty_switch" => $filter['warranty_switch'],
                "warranty_serial_ids" => array(),
                "serials" => $serials,
                "expire_date" => '',
                "item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"))
            ); /// flat quantity,line total,grand total,offer total etc added in calculation and item validation  function

            /// change inventory type id by refurbish inventory type id
            if ($this->refurbish_return){
                $refurbish_type = $array_instance->query_in_array($branch_item_inventory_types,array(
                    "inventory_type" => $inventory_type_recommended_tags['refurbished'],
                    "active" => 1
                ));
                if (!$refurbish_type){
                    throw new Exception("Refurbish tag not set in ".$filter['name']);
                }
                else{
                    $arranged_item['branch_item_inventory_type_id'] = $refurbish_type['branch_item_inventory_type_id'];
                }

            }

            $this->items[] = $arranged_item;
            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $this->items_units = $unit_instance->get_multiple_item_units($this->item_ids);


        if ($this->settings->item_warranty){
            foreach ($this->items as $index => $item){
                if ($item['warranty_switch']){
                    if (!$item['serials']){
                        throw new Exception("Serial required of ".$item['name']);
                    }
                    if ($item['quantity'] != count($item['serials'])){
                        throw new Exception("Serial not matched with quantity of ".$item['name']);
                    }

                    $serials = (new ItemWarrantySerial($this->assistant->crud->connection))->get_multiple_item_warranty_serials_by_tags($item['serials']);
                    foreach ($item['serials'] as $serial){
                        if (!$array_instance->query_in_array($serials,array("warranty_serial" => $serial))){
                            throw new Exception(" Serial ($serial) not found of ".$item['name']);
                        }
                    }
                    foreach ($serials as $warranty_serial){
                        $this->items[$index]['warranty_serial_ids'][] = $warranty_serial['id'];
                    }
                }
            }
        }

        foreach ($this->items as $index => $item){
            $branch_item_id = $item['branch_item_id'];
            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'],
                "branch_item_id" => $item['branch_item_id'],
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );

            $this->items[$index]['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->items_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );

            $this->items[$index]['flat_rate'] = $unit_instance->item_unit_price($item['rate'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->items_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );

            $item = $this->items[$index];

            $stock_validation = $stock_type_instance->validation($setting_instance,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity'],false);
            foreach ($stock_validation as $key => $value){
                $this->items[$index][$key] = $value;
            }


        }
    }

    /// after calculation
    public function item_data_validation(){

        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $challan_item_instance = new DeliveryChallanItem($this->assistant->crud->connection);
        $returnable_items = $challan_item_instance->get_returnable_items($this->receiver_id,$this->branch_item_ids,$this->challan_ids);

        foreach ($this->items as $index => $item){
            $returnable = $array_instance->query_in_array($returnable_items,array(
                "branch_item_id" => $item['branch_item_id'],
                "branch_item_size_id" => $item['branch_item_size_id'],
                "branch_item_inventory_type_id" => $item['original_branch_item_inventory_type_id'],
                "document_id" => $item['challan_id'],
                "batch" => $item['batch'],
            ));

            if ($returnable){
                $this->items[$index]['sale_document_id'] = $returnable['sale_document_id'];
                $this->items[$index]['expire_date'] = $returnable['expire_date'];
                $this->items[$index]['row_id'] = $returnable['id'];
                $this->sale_document_ids[] = $returnable['sale_document_id'];
                if ($returnable['selected_unit_adjustable_quantity'] < $item['quantity'] ){
                    $debugger->add_message("Too more adjustment of ".$item['name']);
                }
            }
            else{
                $debugger->add_error($item['name']." already return");
            }
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }

    public function set_sale_connector_data(){
        $sale_instance = new Sale($this->assistant->crud->connection);
        foreach (array_unique($this->sale_document_ids) as $sale_document_id){
            $this->sale_connector_data[$sale_document_id] = $sale_instance->connector_user_ids($sale_document_id);
        }

    }

    public function save_return_items(){
        $sale_return_item_instance = new SaleReturnItem($this->assistant->crud->connection);
        $challan_item_instance =new DeliveryChallanItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        $delivery_challan_item_instance_warranty_serial = new DeliveryChallanItemWarrantySerial($this->assistant->crud->connection);
        $sale_return_item_instance_warranty_serial = new SaleReturnItemWarrantySerial($this->assistant->crud->connection);

        foreach ($this->items as $item){
            $sale_return_item_instance->branch_item_id = $item['branch_item_id'];
            $sale_return_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $sale_return_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $sale_return_item_instance->combined_stock_id = $item['combined_stock_id'];
            $sale_return_item_instance->document_id = $this->document_id;
            $sale_return_item_instance->rate = $item['rate'];
            $sale_return_item_instance->quantity = $item['quantity'];
            $sale_return_item_instance->flat_quantity = $item['flat_quantity'];
            $sale_return_item_instance->unit_id = $item['unit_id'];
            $sale_return_item_instance->line_total = $item['line_total'];
            $sale_return_item_instance->challan_id = $item['challan_id'];
            $sale_return_item_instance->expire_date = $item['expire_date'];
            $sale_return_item_instance->batch = $item['batch'];
            $sale_return_item_instance->warranty_serial = $item['warranty_serial'];
            $sale_return_item_instance->create();

            $sale_return_item_instance->id = $this->assistant->crud->last_insert_id();
            if ($this->settings->item_warranty){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $sale_return_item_instance_warranty_serial->warranty_serial = $warranty_serial_id;
                    $sale_return_item_instance_warranty_serial->document_item_row_id = $sale_return_item_instance->id;
                    $sale_return_item_instance_warranty_serial->create();

                    /// serial wise return adjusted updated
                    $delivery_challan_item_instance_warranty_serial->item_adjusted($item['row_id'],$warranty_serial_id);

                }

            }

            /// return quantity increment in sale items,challan item
            $challan_item_instance->item_return_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['original_branch_item_inventory_type_id'],$item['batch'],$item['challan_id'],$item['warranty_serial']);
            $sale_item_instance->item_return_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['original_branch_item_inventory_type_id'],$item['sale_document_id']);
        }
    }

    public function generate_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        foreach ($this->items as $item){
            $sale_connector_ids = $this->sale_connector_data[$item['sale_document_id']];
            $advance_sources = array();
            $description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
//                $description .= ' - '.$item['size'];
//                $description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $advance_sources[] = $item['branch_item_size_id'];
//                $description .= ' - '.$item['size'];
            }

            elseif ($this->manufacture){
                $advance_sources[] = $item['branch_item_inventory_type_id'];
//                $description .= " - ".$item['inventory_type'];
            }

            //item amount account entry
            $accounts_manager_instance->add_registry(8,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Return item ".$description,join(',',$advance_sources),join(",",$sale_connector_ids),$item['flat_quantity']);
            //item inventory value account entry
            $accounts_manager_instance->add_registry(105,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Return item ".$description,join(',',$advance_sources),join(",",$sale_connector_ids));

        }

        /// policy reduce account entry
        $accounts_manager_instance->add_registry(10,$this->receiver_id,'',$this->total_policy_reduce,"Return policy reduce ",'','');

        // round amount
        $accounts_manager_instance->add_registry(12,$this->receiver_id,'',$this->round_amount,"Return round amount ",'','');

        return $accounts_manager_instance->execute();
    }

    public function generate_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->branch_id,$this->document_type_option_id);
        foreach ($this->items as $item){
            $sale_connector_ids = $this->sale_connector_data[$item['sale_document_id']];

            $advance_sources = array();
            $description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
//                $description .= ' - '.$item['size'];
//                $description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $advance_sources[] = $item['branch_item_size_id'];
//                $description .= ' - '.$item['size'];
            }

            elseif ($this->manufacture){
                $advance_sources[] = $item['branch_item_inventory_type_id'];
//                $description .= " - ".$item['inventory_type'];
            }

            if ($item['warranty_serial_ids']) {
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id) {
                    /// stock item account entry
                    $accounts_manager_instance->add_registry(9, $this->receiver_id, $item['branch_item_id'], 1, "Return item " . $description, join(',', $advance_sources), join(",", $sale_connector_ids), $item['rate'], 0, "", $item['expire_date'], $item['batch'], $warranty_serial_id);
                }
            }
            else{
                /// stock item account entry
                $accounts_manager_instance->add_registry(9,$this->receiver_id,$item['branch_item_id'],$item['flat_quantity'],"Return item ".$description,join(',',$advance_sources),join(",",$sale_connector_ids),$item['rate'],0,"",$item['expire_date'],$item['batch'],$item['warranty_serial']);

            }

        }

        return $accounts_manager_instance->execute();
    }


    public function send_text_message_and_notification(){
        $text_message_sender_instance = new TextMessageSender($this->assistant->crud->connection);
        $settings_instance = new Setting($this->assistant->crud->connection);
        $settings_instance->update_property();
        $settings_instance->update_customer_bulk_message_template_property();
        $template_key = "sale_return_done";
        if ($settings_instance->customer_bulk_promotion_switches[$template_key]){

            $this->update_properties($this->document_id);
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->receiver_id);

            $total_amount = $this->assistant->number->amount($this->net_payable_amount);
            $net_payable_amount = $this->assistant->number->amount($this->get_net_payable_amount());

            $preview_link = (new Server())->site_protocol()."://".$this->assistant->client->main_domain()."/invoice/return/".$this->document_id;

            /// mobile number text message
            $text_message_sender_instance->template = $settings_instance->customer_bulk_message_templates[$template_key];

            $text_message_sender_instance->company_name = $settings_instance->company_name;
            $text_message_sender_instance->document_member_id = $this->member_id;
            $text_message_sender_instance->user_name = $profile_instance->name;
            $text_message_sender_instance->user_type = $profile_instance->type;
            $text_message_sender_instance->mobile = $profile_instance->mobile;
            $text_message_sender_instance->total_amount = $total_amount;
            $text_message_sender_instance->amount = $total_amount;
            $text_message_sender_instance->due_amount = $net_payable_amount;
            $text_message_sender_instance->document_preview_link = $preview_link;
            $text_message_sender_instance->issue_date = $this->assistant->time->text_date_time("j M, Y ", $this->issue_date." 00:00:00");
            $text_message_sender_instance->send($profile_instance->mobile);


            /// chat head and push pull notification
            $system_notification_params_instance = new SystemNotificationTemplateParams();

            $message_instance = new SendCustomerMessageAndNotification($this->assistant->crud->connection);
            $message_instance->sender = $this->document_id;
            $message_instance->receiver = $this->receiver_id;
            $message_instance->message = $settings_instance->customer_bulk_message_templates[$template_key];
            $message_instance->message_title = $this->member_id;
            $message_instance->notification_title = "Sale return";
            $message_instance->message_category = 'notify';
            $message_instance->icon = $settings_instance->logo;

            $system_notification_params_instance->document_member_id = $text_message_sender_instance->document_member_id;
            $system_notification_params_instance->status = $text_message_sender_instance->status;
            $system_notification_params_instance->issue_date = $text_message_sender_instance->issue_date;
            $system_notification_params_instance->user_name = $text_message_sender_instance->user_name;
            $system_notification_params_instance->user_type = $text_message_sender_instance->user_type;
            $system_notification_params_instance->mobile = $text_message_sender_instance->mobile;
            $system_notification_params_instance->company_name = $text_message_sender_instance->company_name;
            $system_notification_params_instance->total_amount = $text_message_sender_instance->total_amount;
            $system_notification_params_instance->due_amount = $text_message_sender_instance->due_amount;
            $system_notification_params_instance->document_preview_link = $text_message_sender_instance->document_preview_link;

            $message_instance->template_render_params = $system_notification_params_instance->get_params();

            $message_instance->execution();

        }

    }

    public function add(){
        $debugger_instance = new Debugger();

        try{

            $validation = $this->form_data_validation();
            if (!$validation->status){
                $debugger_instance->merge_issues_from_other($validation);
                return $debugger_instance;
            }
            $this->form_data_collection();
            $this->form_item_data_collection();
            $this->calculation();
            $item_validation = $this->item_data_validation();
            if (!$item_validation->status){
                $debugger_instance->merge_issues_from_other($item_validation);
                return $debugger_instance;
            }
            $this->set_sale_connector_data();

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->branch_id,$this->receiver_id);
                $this->document_id = $document_info->document_id;
                $this->member_id = $document_info->member_id;

                /// save return information
                $this->create();

                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);
                //save return items information
                $this->save_return_items();

                /// save accounts entries
                $generate_accounts = $this->generate_financial_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }
                $generate_accounts = $this->generate_stock_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }
                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }
                $this->save_activity($this->document_id,"add");
                $this->send_text_message_and_notification();
                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks($this->branch_item_ids));

                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
                $debugger_instance->status = 0;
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
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;

        return true;
    }
    public function edit_basic(){
        return $this->assistant->crud->modifier("invoice_sale_returns","where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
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
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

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
                $debugger_instance->status = 0;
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
                $this->update_properties($document_id);
                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($document_id);
                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $this->decrement_return_items($document_id);
                    $document_instance->delete($document_id);
                    $this->save_activity($document_id,"delete");
                }
                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);


                if (!$debugger->issue_found()){

                    $debugger->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks($this->branch_item_ids));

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

    public function decrement_return_items($document_id){
        $return_item_instance = new SaleReturnItem($this->assistant->crud->connection);
        $challan_item_instance =new DeliveryChallanItem($this->assistant->crud->connection);
        $challan_item_warranty_instance =new DeliveryChallanItemWarrantySerial($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);

        $return_items = $return_item_instance->get_return_items($document_id);
        foreach ($return_items as $item){
            $item['flat_quantity'] = $this->assistant->number->negative_number($item['flat_quantity']);
            $challan_item_instance->item_return_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['batch'],$item['challan_id'],$item['warranty_serial']);
            $sale_item_instance->item_return_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['sale_document_id']);
            $this->branch_item_ids[] = $item['branch_item_id'];

            if ($this->settings->item_warranty and $item['warranty_switch']){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $challan_item = $challan_item_instance->get_challan_item($item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['batch'],$item['challan_id']);
                    if (!$challan_item){
                        throw new Exception("Challan item not found of ".$item['name']);
                    }
                    $challan_item_warranty_instance->item_adjusted($challan_item['id'],$warranty_serial_id,0);
                }
            }
        }

    }

    public function paid_amount_increment($amount,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_returns","total_paid_amount = total_paid_amount + :amount where document_id = :document_id",array(
            ":amount" => $amount,
            ":document_id" => $document_id
        ));

    }

    public function assign_payment_status($document_id){
        $this->update_properties($document_id);
        $status = 0;

        $net_payable_amount = $this->get_net_payable_amount();

        if ($net_payable_amount <= 0){
            $status = 1;
        }
        else if ($net_payable_amount > 0 and $this->total_paid_amount > 0){
            $status = 2;
        }

        (new Document($this->assistant->crud->connection))->update_payment_status($document_id,$status);

        return $status;

    }

    public function update_reconciliation_status($document_id,$status){
        return $this->assistant->crud->modifier("invoice_sale_returns","where document_id = :document_id",array(
            "updates" => array(
                "bank_reconciliation" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }



}