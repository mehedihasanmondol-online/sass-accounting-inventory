<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:00 PM
 */

class Purchase
{
    public $model;
    public $assistant;

    use \App\Purchase\Model\PurchaseTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 6;
    public $document_type_id = 2;
    public $table_name = "bill_purchases";

    public $items = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $item_ids = array();
    public $item_units = array();
    public $receiver_id = "";
    public $sales_coordinator_ids = array();
    public $edit_purchase_info;
    public $settings;

    public function __construct($connection = null)
    {
        $this->model = new App\Purchase\Model\Purchase();
        $this->assistant = new CommonAssistant($connection);

        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseView());
        $sql = "
        where bill_purchases.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_purchase(){
        return $this->assistant->crud->object_vars_by_model(new App\Purchase\Model\PurchaseView(),$this);
    }

    public function get_net_payable_amount(){
        return $this->assistant->number->amount($this->net_payable_amount - ($this->total_paid_amount + $this->total_return_amount));
    }

    public function get_purchase_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseDocumentView());
        $sql = " left join documents on documents.document_id = bill_purchases.document_id 
        
        left join checked_documents on checked_documents.document_id = bill_purchases.document_id 
        where bill_purchases.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $purchase_document = new \App\Purchase\Model\PurchaseDocumentView();

        foreach ($this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data) as $key => $value){
            $purchase_document->$key = $value;
        }
        $purchase_document->net_payable_amount = $this->assistant->number->amount($purchase_document->net_payable_amount);


        $purchase_document->total_paid_amount = $this->assistant->number->amount($purchase_document->total_paid_amount,2);
        $purchase_document->grand_total = $this->assistant->number->amount($purchase_document->grand_total,2);
        $purchase_document->round_amount= $this->assistant->number->amount($purchase_document->round_amount,2);
        $purchase_document->flat_discount= $this->assistant->number->amount($purchase_document->flat_discount,2);
        $purchase_document->actual_total_price= $this->assistant->number->amount($purchase_document->actual_total_price,2);
        $purchase_document->total_vat= $this->assistant->number->amount($purchase_document->total_vat,2);
        $purchase_document->total_transport_cost= $this->assistant->number->amount($purchase_document->total_transport_cost,2);
        $purchase_document->total_labor_cost= $this->assistant->number->amount($purchase_document->total_labor_cost,2);


        $purchase_document_custom_property_view = new \App\purchase\Model\purchaseDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $bill_instance = new BillType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($bill_instance->options,array(
            "id" => 6 /// 6 = purchase
        ));

        if ($filter){
            $purchase_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($purchase_document->document_id){
            $purchase_document_custom_property_view->different_date = 0;
            $purchase_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$purchase_document->time);
            $purchase_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$purchase_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$purchase_document->time) != $this->assistant->time->text_date_time("Y-m-d",$purchase_document->issue_date)){
                $purchase_document_custom_property_view->different_date = 1;
                $purchase_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$purchase_document->time);

            }
            $purchase_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $purchase_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$purchase_document->issue_date);

            if ($purchase_document->check_status_text){
                $purchase_document->check_status_text = $string_instance->readable_text($purchase_document->check_status_text);
            }
            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $purchase_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $purchase_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);
            $purchase_document_custom_property_view->items = $purchase_item_instance->get_purchase_items($document_id);
            $purchase_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($purchase_document->net_payable_amount);
            $purchase_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($purchase_document_custom_property_view->support_images){
                $purchase_document_custom_property_view->support_image_available = 1;
            }

            if ($array_instance->query_in_array($purchase_document_custom_property_view->items,array("returnable_quantity" => 0),false,">")){
                $purchase_document_custom_property_view->return_adjustment = 1;
            }

            if ($purchase_document_custom_property_view->return_adjustment){
                $purchase_document_custom_property_view->customization = 1;
            }
            $purchase_document_custom_property_view->payment_amount = $this->assistant->number->amount($purchase_document->net_payable_amount - ($purchase_document->total_paid_amount + $purchase_document->total_return_amount));
            $purchase_document_custom_property_view->payment_switch = 1;
            if ($purchase_document_custom_property_view->payment_amount <= 0){
                $purchase_document_custom_property_view->payment_switch = 0;
            }

        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $document_action_instance->payment = 0;
        $document_action_instance->return = 0;

        /*এখানে action permission গুলো pagecomponent permission থেকে নিবো।
        আর dropdown available calculation এর জন্য document action switch ব্যবহার করব, যেহেতু pagecomponent permission দিয়ে
        document action switch update করছি। তাই dropdown এর জন্য যা প্রয়োজন তাছাড়াও অতিরিক্ত switch on হয়ে যাচ্ছে, তাই
         যে switch গুলো প্রয়োজন নেই সেগুলো manually off করে দিচ্ছি।
        */


        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($purchase_document->receiver_id,$purchase_document->creator_id,$purchase_document->check_user_id,"",$purchase_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\purchase\Model\purchaseDocumentView(),
            $purchase_document),
            get_object_vars($purchase_document_custom_property_view),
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

        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseBasicView());
        $sql = "left join documents on documents.document_id = bill_purchases.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        left join profiles as vendor_profile on vendor_profile.user_id = documents.receiver_id 
        where documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and bill_purchases.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }
        if (!$document_id){
            $sql .= '  and documents.branch_id = :branch_id ';
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
        }

        if ($search_keyword){
            $sql .= " and 
            ( 
            vendor_profile.name like :vendor_keyword or 
            bill_purchases.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":vendor_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }


        if ($limit and !$document_id){
            $sql .= " order by bill_purchases.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['payment_status_switch'] = 1;
                $debugger->data[$index]['document_check_switch'] = 1;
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

    public function today_purchases(){
        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseDashboardView());
        $sql = "left join documents on documents.document_id = bill_purchases.document_id 
        where documents.active != :delete and date(documents.time) = :date";
        $data = array(
            ":delete" => 2,
            ":date" => date("Y-m-d"),
        );

        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type and $logged_user_type == "admin"){
            $branch_ids = (new Access($this->assistant->crud->connection))->my_permitted_branches();
            $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
            $sql .= " and documents.branch_id in($join_branch_ids) ";
        }

        return $this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data,true);
    }

    public function dashboard_card(){
        $report_instance = new ReportAction();
        $report_data = $report_instance->make_peity_visitor_data($this->today_purchases());

        return (new DashboardCardMeta("Purchase",$report_data->data,$report_data->total))->get_meta();
    }

    public function create(){
        //save bill purchase
        $this->assistant->crud->creator("bill_purchases",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',
            'receiver_id' => 'required',
            'type_option' => 'required',
            'document_type' => 'required',
            'due_day' => 'integer|positive_number',
            'discount' => 'numeric|positive_number',
            'transport_cost' => 'numeric|positive_number',
            'labor_cost' => 'numeric|positive_number',

            //// sale items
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
    public function duplication_remove_of_request_items(){
        $array_instance = new ArrayAction();

        /// item duplication কত বার হয়েছে তা বের করে নিয়ে duplication item সবগুলির  quantity যোগ করে unique item এর  quantity update করে দিতে হবে।

        $merge_data = array();
        foreach ($_REQUEST['branch_item_id'] as $index => $branch_item_id){
            $quantity = $_REQUEST['quantity'][$index];
            $unit_id = $_REQUEST['item_unit'][$index];
            $item_size = $_REQUEST['item_size'][$index] ?? 0;
            $key = $branch_item_id."_".$unit_id;
            if (isset($merge_data[$key])){
                $merge_data[$key]['quantity'] += $quantity;
                $merge_data[$key]['time_of_item'] += 1;
            }
            else{
                $merge_data[$key] = array(
                    "quantity" => $quantity,
                    "time_of_item" => 1,
                    "unit_id" => $unit_id,
                    "item_size" => $item_size,
                    "branch_item_id" => $branch_item_id,
                    "rate" => $_REQUEST['rate'][$index],
                );
            }
        }


        $_REQUEST['branch_item_id'] = array();
        $_REQUEST['quantity'] = array();
        $_REQUEST['item_unit'] = array();
        $_REQUEST['rate'] = array();

        $i = 0;
        foreach ($merge_data as $key => $item){
            $_REQUEST['branch_item_id'][$i] = $item['branch_item_id'];
            $_REQUEST['quantity'][$i] = $item['quantity'];
            $_REQUEST['item_unit'][$i] = $item['unit_id'];
            $_REQUEST['item_size'][$i] = $item['item_size'];
            $_REQUEST['rate'][$i] = $item['rate'];

            $i++;
        }

        return true;
    }

    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);

        foreach ($this->branch_item_ids as $index => $branch_item_id){
            //filter branch item
            $filter = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$filter){
                throw new Exception("Branch item not found");
            }

            $this->items[] = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index],
                "rate" => $item_rates[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? 0,
                "unit_id" => $item_units[$index],
                "default_unit_id" => $filter['default_unit_id'],
                "name" => $filter['name'],
                "promotion_status" => $filter['promotion_status'],
                "promotion_category" => $filter['promotion_category'],
                "item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"))
            ); /// flat quantity,line total,grand total,offer total etc added in calculation function

            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);
    }

    public function calculation(){
        $number_instance = new NumberAction();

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
            $this->items[$index]['vat'] = $line_calculation['vat'];


        }

        $this->grand_total = $calculated_data['grand_total'] + $this->total_transport_cost + $this->total_labor_cost;
        $this->actual_total_price = $calculated_data['actual_total'];
        $this->flat_discount = $number_instance->percent_or_flat_amount($this->discount,$this->grand_total,$this->discount_type);

        $this->net_payable_amount = $this->grand_total - $this->flat_discount;
        $round_figure = $number_instance->round($this->net_payable_amount);
        $this->round_amount = $round_figure['round_amount'];
        $this->net_payable_amount = $round_figure['amount'];


        return $calculated_data;
    }

    public function line_calculation($item){
        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $number_action = new NumberAction();
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "flat_rate" => 0,
            "quantity" => 0,
            "flat_quantity" => 0,
            "labor_cost" => 0,
            "commission" => 0,
            "vat" => 0,
            "grand_total" => 0,
            "discount" => 0,
            "name" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];
        $line_total_data['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
            $array_instance->query_in_array($this->item_units,array(
                "item_id" => $item['item_id']
            ),true),
            $item['default_unit_id']
        );

        $line_total_data['flat_rate'] = $unit_instance->item_unit_price($item['rate'],$item['unit_id'],"default",
            $array_instance->query_in_array($this->item_units,array(
                "item_id" => $item['item_id']
            ),true),
            $item['default_unit_id']
        );

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);

        $line_total_data['grand_total'] = $line_total_data['line_total'];



        return $line_total_data;
    }

    public function form_data_collection(){
        $this->duplication_remove_of_request_items();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->due_day = $_REQUEST['due_day'] ?? $this->due_day;
        $this->due_day = empty($this->due_day) ? 0 : $this->due_day;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->discount = $_REQUEST['discount'] ?? $this->discount;
        $this->discount = empty($this->discount) ? 0 : $this->discount;
        $this->discount_type = $_REQUEST['discount_type'] ?? $this->discount_type;
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->sales_coordinator_ids = $_REQUEST['coordinator'] ?? $this->sales_coordinator_ids;
        $this->total_labor_cost = $_REQUEST['labor_cost'] ?? $this->total_labor_cost;
        $this->total_labor_cost = empty($this->total_labor_cost) ? 0 : $this->total_labor_cost;
        $this->total_transport_cost = $_REQUEST['transport_cost'] ?? $this->total_transport_cost;
        $this->total_transport_cost = empty($this->total_transport_cost) ? 0 : $this->total_transport_cost;


        return true;
    }

    public function generate_financial_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->business_type_id,$this->document_type_option_id);

        $item_account_id = $element_map_instance->get_element_account_id(26,$elements_map);

        $labor_cost_account_id = $element_map_instance->get_element_account_id(62,$elements_map);
        $transport_cost_account_id = $element_map_instance->get_element_account_id(1,$elements_map);
        $discount_account_id = $element_map_instance->get_element_account_id(2,$elements_map);
        $vat_account_id = $element_map_instance->get_element_account_id(3,$elements_map);
        $round_amount_account_id = $element_map_instance->get_element_account_id(6,$elements_map);

        foreach ($this->items as $item){
            // item account entry
            $accounts_manager_instance->add_registry($item_account_id,26,$this->receiver_id,$item['line_total'],"Purchase item ".$item['name'],$item['branch_item_id']);
            // vat
            $accounts_manager_instance->add_registry($vat_account_id,25,$this->receiver_id,$item['vat'],"Purchase item vat ".$item['name'],$item['branch_item_id']);
        }

        //labor cost account entry
        $accounts_manager_instance->add_registry($labor_cost_account_id,64,$this->receiver_id,$this->total_labor_cost,"Labor cost ");
        // transport cost
        $accounts_manager_instance->add_registry($transport_cost_account_id,23,$this->receiver_id,$this->total_transport_cost,"Transport cost ");
        // round amount account entry
        $accounts_manager_instance->add_registry($round_amount_account_id,29,$this->receiver_id,$this->round_amount,"Purchase Round amount ");
        //discount account entry
        $accounts_manager_instance->add_registry($discount_account_id,24,$this->receiver_id,$this->flat_discount,"Purchase discount ");

        return $accounts_manager_instance->execute();
    }

    public function generate_stock_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $setting_instance->update_item_additional_fields_property();
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->stock_business_type_id,$this->document_type_option_id);

        $stock_item_account_id = $element_map_instance->get_element_account_id(27,$elements_map);
        $size_stock_item_account_id = $element_map_instance->get_element_account_id(84,$elements_map);
        $item_size_field_switch = $setting_instance->item_additional_fields['size'] ?? 0;
        foreach ($this->items as $item){
            // item stock account entry
            $accounts_manager_instance->add_registry($stock_item_account_id,27,$item['branch_item_id'],$item['flat_quantity'],"Purchase item ".$item['name'],$item['branch_item_id'],$item['flat_rate']);
            if ($item_size_field_switch){
                $accounts_manager_instance->add_registry($size_stock_item_account_id,84,$item['branch_item_size_id'],$item['flat_quantity'],"Purchase item ".$item['name'],$item['branch_item_size_id'],$item['flat_rate']);
            }

        }

        return $accounts_manager_instance->execute();
    }

    public function save_purchase_items(){
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_item_instance->document_id = $this->document_id;
        foreach ($this->items as $item){
            $purchase_item_instance->branch_item_id = $item['branch_item_id'];
            $purchase_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $purchase_item_instance->quantity = $item['quantity'];
            $purchase_item_instance->flat_quantity = $item['flat_quantity'];
            $purchase_item_instance->rate = $item['rate'];
            $purchase_item_instance->line_total = $item['line_total'];
            $purchase_item_instance->grand_line_total = $item['grand_total'];
            $purchase_item_instance->unit_id = $item['unit_id'];
            $purchase_item_instance->vat_type = 'flat';

            $purchase_item_instance->create();
        }
        return true;
    }

    public function save_coordinators(){
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        foreach ($this->sales_coordinator_ids as $coordinator_id){
            $coordinator_instance->document_id = $this->document_id;
            $coordinator_instance->coordinator = $coordinator_id;
            $coordinator_instance->create();
        }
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

                /// save bill purchase information
                $this->create();

                //save bill items information
                $this->save_purchase_items();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                // save coordinators record
                $this->save_coordinators();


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

    public function paid_amount_increment($amount,$document_id){
        return $this->assistant->crud->modifier("bill_purchases","total_paid_amount = total_paid_amount + :amount where document_id = :document_id",array(
            ":amount" => $amount,
            ":document_id" => $document_id
        ));

    }
    public function assign_payment_status($document_id){
        $this->update_properties($document_id);
        $status = 0;

        if ($this->total_paid_amount < $this->net_payable_amount - ($this->total_return_amount)){
            if ($this->assistant->number->amount($this->total_paid_amount)){
                $status = 2;
            }
        }
        elseif ($this->total_paid_amount == $this->net_payable_amount - ($this->total_return_amount)){
            $status = 1;
        }

        (new Document($this->assistant->crud->connection))->update_payment_status($document_id,$status);

        return $status;

    }
    public function update_reconciliation_status($document_id,$status){
        return $this->assistant->crud->modifier("bill_purchases","where document_id = :document_id",array(
            "updates" => array(
                "bank_reconciliation" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }


    public function edit_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
            'labor_cost' => 'numeric|positive_number',
            'transport_cost' => 'numeric|positive_number',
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
        $this->sales_coordinator_ids = $_REQUEST['coordinator'] ?? $this->sales_coordinator_ids;
        $this->total_labor_cost = $_REQUEST['labor_cost'] ?? $this->total_labor_cost;
        $this->total_labor_cost = empty($this->total_labor_cost) ? 0 : $this->total_labor_cost;
        $this->total_transport_cost = $_REQUEST['transport_cost'] ?? $this->total_transport_cost;
        $this->total_transport_cost = empty($this->total_transport_cost) ? 0 : $this->total_transport_cost;

        return true;
    }

    public function edit_calculation(){
        /// purchase instance নতুন করে নিতে হবে। কারন update properties করলে form থেকে যে ডাটা পেয়েছি তা হারিয়ে যাবে।
        $purchase_instance = new Purchase($this->assistant->crud->connection);
        $purchase_instance->update_properties($this->document_id);
        $this->edit_purchase_info = $purchase_instance->get_purchase();
        if ($this->document_id){
            $this->grand_total = $purchase_instance->grand_total - ($purchase_instance->total_labor_cost + $purchase_instance->total_transport_cost) + ($this->total_transport_cost + $this->total_labor_cost);
            $this->net_payable_amount = $this->grand_total - $purchase_instance->flat_discount;

            $round_figure = $this->assistant->number->round($this->net_payable_amount);
            $this->round_amount = $round_figure['round_amount'];
            $this->net_payable_amount = $round_figure['amount'];

        }
        else{
            throw new Exception("Document information not found");
        }


    }
    public function generate_edit_accounts(){
        $number_instance = new NumberAction();
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->business_type_id,$this->document_type_option_id);

        $labor_cost_account_id = $element_map_instance->get_element_account_id(64,$elements_map);
        $transport_cost_account_id = $element_map_instance->get_element_account_id(23,$elements_map);
        $round_amount_account_id = $element_map_instance->get_element_account_id(29,$elements_map);

        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_properties($this->document_id);

        if ($this->edit_purchase_info['total_labor_cost']){
            //reverse accounts entry for labor cost
            $accounts_manager_instance->add_registry($labor_cost_account_id,64,$document_instance->receiver_id,$number_instance->negative_number($this->edit_purchase_info['total_labor_cost']),"Labor cost reverse");
        }
        if ($this->edit_purchase_info['total_transport_cost']){
            //reverse accounts entry for transport cost
            $accounts_manager_instance->add_registry($transport_cost_account_id,23,$document_instance->receiver_id,$number_instance->negative_number($this->edit_purchase_info['total_transport_cost']),"Transport cost reverse");
        }

        if ($this->edit_purchase_info['round_amount']){
            //reverse accounts entry for round amount
            $accounts_manager_instance->add_registry($round_amount_account_id,29,$document_instance->receiver_id,$number_instance->negative_number($this->edit_purchase_info['round_amount']),"Purchase Round amount reverse");
        }

        // new account entry for labor cost
        $accounts_manager_instance->add_registry($labor_cost_account_id,64,$document_instance->receiver_id,$this->total_labor_cost,"Labor cost ");
        // new account entry for transport cost
        $accounts_manager_instance->add_registry($transport_cost_account_id,23,$document_instance->receiver_id,$this->total_transport_cost,"Transport cost ");
        // new account entry for round amount
        $accounts_manager_instance->add_registry($round_amount_account_id,29,$document_instance->receiver_id,$this->round_amount,"Purchase Round amount ");


        return $accounts_manager_instance->execute();
    }

    public function edit_basic(){
        return $this->assistant->crud->modifier("bill_purchases","where document_id = :document_id",array(
            "updates" => array(
                "grand_total" => $this->grand_total,
                "net_payable_amount" => $this->net_payable_amount,
                "round_amount" => $this->round_amount,
                "total_labor_cost" => $this->total_labor_cost,
                "total_transport_cost" => $this->total_transport_cost,
                "note" => $this->note,
                "memo_number" => $this->memo_number
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }
    public function remove_coordinators(){
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        return $coordinator_instance->remove_coordinators($this->document_id);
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

            $this->edit_calculation();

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

                //remove before coordinators
                $this->remove_coordinators();

                // save coordinators record
                $this->save_coordinators();

                /// save accounts entries
                $generate_accounts = $this->generate_edit_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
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

                $this->is_delete_possible($document_id);
                $settings = new Setting($this->assistant->crud->connection);
                $settings->update_property();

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


    public function is_delete_possible($document_id){
        $purchase_instance = new PurchaseReturn($this->assistant->crud->connection);

        $get_return_records = $purchase_instance->get_return_basic_records($document_id);

        if ($get_return_records){
            throw new Exception("Not allow for return available");
        }

    }


}