<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/19/2021
 * Time: 9:21 AM
 */

class SaleChange
{
    public $model;
    public $assistant;

    use \App\SaleChange\Model\SaleChangeTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;


    public $document_type_option_id = 4;
    public $document_type_id = 1;
    public $document_id = '';
    public $branch_id = "";
    public $receiver_id = "";
    public $table_name = "invoice_delivery_changes";

    public $change_in_items = array();
    public $change_out_items = array(); /// its available only batch switch open
    public $change_in_branch_items = array();
    public $change_out_branch_items = array();
    public $items_units = array();
    public $item_ids = array();
    public $change_in_branch_item_ids = array();
    public $change_out_branch_item_ids = array();
    public $challan_ids = array();
    public $settings;

    public $sale_document_ids = array();
    public $sale_connector_data = array();


    public $manufacture = 0;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleChange\Model\SaleChange();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }
    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleChange\Model\SaleChangeView());
        $sql = "
        where invoice_delivery_changes.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_delivery_changes",$columns,$sql,$data);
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

        $columns = $this->assistant->crud->columns_by_model(new App\SaleChange\Model\SaleChangeBasicView());
        $sql = "left join documents on documents.document_id = invoice_delivery_changes.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        left join profiles as customer_profile on customer_profile.user_id = documents.receiver_id 
        where documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and invoice_delivery_changes.document_id = :document_id ';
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
            $sql .= " order by invoice_delivery_changes.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("invoice_delivery_changes",$columns,$sql,$data,$multiple_result);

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
        return $this->assistant->number->amount($this->payment_amount - $this->total_paid_amount);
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

    public function get_change_document($document_id){

        $columns = $this->assistant->crud->columns_by_model(new App\SaleChange\Model\SaleChangeDocumentView());
        $sql = " left join documents on documents.document_id = invoice_delivery_changes.document_id 
        
        left join checked_documents on checked_documents.document_id = invoice_delivery_changes.document_id 
        
        where invoice_delivery_changes.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $change_document = new \App\SaleChange\Model\SaleChangeDocumentView();


        foreach ($this->assistant->crud->retriever("invoice_delivery_changes",$columns,$sql,$data) as $key => $value){
            $change_document->$key = $value;
        }


        $change_document_custom_property_view = new \App\SaleChange\Model\SaleChangeCustomPropertyView();
        $array_instance = new ArrayAction();
        $invoice_instance = new InvoiceType();
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $change_in_item_instance = new SaleChangeInItem($this->assistant->crud->connection);
        $change_out_item_instance = new SaleChangeOutItem($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => $change_document->document_type_option
        ));

        if ($filter){
            $change_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($change_document->document_id){
            $change_document->round_amount = $this->assistant->number->amount($change_document->round_amount,2);
            $change_document->grand_total = $this->assistant->number->amount($change_document->grand_total,2);
            $change_document->change_out_total = $this->assistant->number->amount($change_document->change_out_total,2);
            $change_document->change_in_total = $this->assistant->number->amount($change_document->change_in_total,2);
            $change_document->net_payable_amount = $this->assistant->number->amount($change_document->net_payable_amount);

            $change_document_custom_property_view->different_date = 0;
            $change_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$change_document->time);
            $change_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$change_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$change_document->time) != $this->assistant->time->text_date_time("Y-m-d",$change_document->issue_date)){
                $change_document_custom_property_view->different_date = 1;
                $change_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$change_document->time);

            }

            $change_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $change_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$change_document->issue_date);

            $change_document_custom_property_view->change_in_items = $change_in_item_instance->get_change_in_items($document_id);
            $change_document_custom_property_view->change_out_items = $change_out_item_instance->get_change_out_items($document_id);
            $change_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($change_document_custom_property_view->support_images){
                $change_document_custom_property_view->support_image_available = 1;
            }

            $change_document_custom_property_view->payment_amount = $change_document->payment_amount - $change_document->total_paid_amount;
            $change_document_custom_property_view->payment_switch = 1;
            if ($change_document_custom_property_view->payment_amount <= 0){
                $change_document_custom_property_view->payment_switch = 0;
            }

            if ($change_document->payment_type == "collection"){
                $change_document_custom_property_view->payment_button_text = "Collection";
                $change_document_custom_property_view->payments = (new Payment($this->assistant->crud->connection))->get_payment_records($change_document->document_id);

            }
            elseif ($change_document->payment_type == "payment"){
                $change_document_custom_property_view->payment_button_text = "Payment";
            }
            if ($this->assistant->client->logged_user_type() != "customer"){
                $change_document_custom_property_view->activities = $this->get_activities($document_id);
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
            $change_document_custom_property_view->payment_switch = 0;
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($change_document->receiver_id,$change_document->creator_id,$change_document->check_user_id,'',$change_document->branch_id);

        return array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleChange\Model\SaleChangeDocumentView(),$change_document),
            get_object_vars($change_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions);


    }

    public function create(){
        //save change
        $this->assistant->crud->creator("invoice_delivery_changes",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',
            'receiver_id' => 'required',

            //// change in items
            'change_in_branch_item_id' => 'array|required',
            "change_in_branch_item_id.*" => "required",
            'challan_id' => 'array|required',
            "challan_id.*" => "required",

            "change_in_rate" => "array",
            "change_in_rate.*" => "required|numeric|positive_number",
            "change_in_quantity" => "array",
            "change_in_quantity.*" => "required|numeric|positive_number",

            "change_in_item_unit" => "array",
            "change_in_item_unit.*" => "required",
            "change_in_item_size" => "array",
            "change_in_item_size.*" => "required",
            "change_in_item_inventory_type" => "array",
            "change_in_item_inventory_type.*" => "required",
            


            //// change out items
            'change_out_branch_item_id' => 'array|required',
            "change_out_branch_item_id.*" => "required",

            "change_out_rate" => "array",
            "change_out_rate.*" => "required|numeric|positive_number",
            "change_out_quantity" => "array",
            "change_out_quantity.*" => "required|numeric|positive_number",

            "change_out_item_unit" => "array",
            "change_out_item_unit.*" => "required",
            "change_out_item_size" => "array",
            "change_out_item_size.*" => "required",
            "change_out_item_inventory_type" => "array",
            "change_out_item_inventory_type.*" => "required",
            
            
            

        ];
        if (!$this->settings->item_additional_fields['size']['active']){
            unset($rules['change_in_item_size']);
            unset($rules['change_in_item_size.*']);
            unset($rules['change_out_item_size']);
            unset($rules['change_out_item_size.*']);

        }
        if (!$this->manufacture){
            unset($rules['change_in_item_inventory_type']);
            unset($rules['change_in_item_inventory_type.*']);
            unset($rules['change_out_item_inventory_type']);
            unset($rules['change_out_item_inventory_type.*']);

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
        $this->challan_ids = $_REQUEST['challan_id'] ?? $this->challan_ids;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->branch_id = $this->assistant->client->logged_branch_id();

        return true;
    }

    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $setting_instance = $this->settings;

        $stock_type_instance = new ItemStockType();

        $this->change_in_branch_item_ids = $_REQUEST['change_in_branch_item_id'] ?? array();
        $this->change_out_branch_item_ids = $_REQUEST['change_out_branch_item_id'] ?? array();

        $item_change_in_quantities = $_REQUEST['change_in_quantity'] ?? array();
        $item_change_in_units = $_REQUEST['change_in_item_unit'] ?? array();
        $item_change_in_sizes = $_REQUEST['change_in_item_size'] ?? array();
        $item_change_in_inventory_types = $_REQUEST['change_in_item_inventory_type'] ?? array();
        $item_change_in_rates = $_REQUEST['change_in_rate'] ?? array();
        $item_change_in_batches = $_REQUEST['change_in_batch'] ?? array();
        $item_change_in_warranty_serials = $_REQUEST['change_in_warranty_serial'] ?? array();
        $item_change_out_warranty_serials = $_REQUEST['change_out_warranty_serial'] ?? array();
        $item_change_out_warranty_days = $_REQUEST['change_out_warranty_day'] ?? array();
        $warranty_serials_tags = $_REQUEST['change_out_warranty_serials'] ?? array();

        $item_change_out_quantities = $_REQUEST['change_out_quantity'] ?? array();
        $item_change_out_units = $_REQUEST['change_out_item_unit'] ?? array();
        $item_change_out_sizes = $_REQUEST['change_out_item_size'] ?? array();
        $item_change_out_inventory_types = $_REQUEST['change_out_item_inventory_type'] ?? array();
        $item_change_out_rates = $_REQUEST['change_out_rate'] ?? array();

        $challan_ids = $_REQUEST['challan_id'] ?? array();

        $this->change_in_branch_items = $branch_item_instance->get_stocks(array_unique($this->change_in_branch_item_ids));
        $this->change_out_branch_items = $branch_item_instance->get_stocks(array_unique($this->change_out_branch_item_ids));

        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']['active']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes(array_merge($this->change_in_branch_item_ids,$this->change_out_branch_item_ids));
        }
        $branch_item_inventory_types = array();
        if ($this->manufacture){
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types(array_merge($this->change_in_branch_item_ids,$this->change_out_branch_item_ids));
        }

        $combined_stocks = array();
        if ($this->manufacture and $this->settings->item_additional_fields['size']['active']) {
            $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks(array_merge($this->change_in_branch_item_ids,$this->change_out_branch_item_ids));
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes,
            "inventory_types" => $branch_item_inventory_types,
            "combined_stocks" => $combined_stocks,
        );

        foreach ($this->change_in_branch_item_ids as $index => $change_in_branch_item_id){
            $change_out_branch_item_id = $this->change_out_branch_item_ids[$index];
            //filter branch item
            $change_in_filter = $array_instance->query_in_array($this->change_in_branch_items,array(
                "branch_item_id" => $change_in_branch_item_id
            ));
            if (!$change_in_filter){
                throw new Exception("Change in branch item not found");
            }
            
            $change_out_filter = $array_instance->query_in_array($this->change_out_branch_items,array(
                "branch_item_id" => $change_out_branch_item_id
            ));
            if (!$change_out_filter){
                throw new Exception("Change out branch item not found");
            }
            


            $change_in_item_id = $id_information_instance->number_to_id($id_information_instance->id_info($change_in_branch_item_id,"option"));
            $change_out_item_id = $id_information_instance->number_to_id($id_information_instance->id_info($change_out_branch_item_id,"option"));
            $serials = $array_instance->remove_empty_elements(explode(",",$item_change_in_warranty_serials[$index] ?? ''));
            $quantity = $item_change_in_quantities[$index];
            if ($serials){
                $quantity = count($serials);
            }

            $this->change_in_items[] = array(
                "challan_id" => $challan_ids[$index],
                "branch_item_id" => $change_in_branch_item_id,
                "quantity" => $quantity,
                "rate" => $item_change_in_rates[$index],
                "unit_id" => $item_change_in_units[$index],
                "branch_item_size_id" => $item_change_in_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_change_in_inventory_types[$index] ?? '',
                "default_unit_id" => $change_in_filter['default_unit_id'],
                "name" => $change_in_filter['name'],
                "size" => '',
                "batch" => $item_change_in_batches[$index] ?? 0,
                "warranty_serial" => $item_change_in_warranty_serials[$index] ?? "",
                "warranty_switch" => $change_in_filter['warranty_switch'],
                "warranty_serial_ids" => array(),
                "serials" => $serials,
                "expire_date" => '',
                "inventory_type" => '',
                "combined_stock_id" => '',
                "item_id" =>$change_in_item_id,
                "row_id" =>0,

            ); /// flat quantity,line total,grand total,offer total etc added in calculation and item validation  function


            $serials = $array_instance->remove_empty_elements(explode(",",$warranty_serials_tags[$index] ?? ''));
            $quantity = $item_change_out_quantities[$index];
            if ($serials){
                $quantity = count($serials);
            }
            elseif (($item_change_out_warranty_serials[$index] ?? "")){
                $quantity = 1;
                $serials = array($item_change_out_warranty_serials[$index]);
            }

            $this->change_out_items[] = array(
                "challan_id" => $challan_ids[$index],
                "branch_item_id" => $change_out_branch_item_id,
                "quantity" => $quantity,
                "rate" => $item_change_out_rates[$index],
                "unit_id" => $item_change_out_units[$index],
                "branch_item_size_id" => $item_change_out_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_change_out_inventory_types[$index] ?? '',
                "default_unit_id" => $change_out_filter['default_unit_id'],
                "name" => $change_out_filter['name'],
                "size" => '',
                "inventory_type" => '',
                "combined_stock_id" => '',
                "batch" => '',
                "warranty_serial" => $item_change_out_warranty_serials[$index] ?? "",
                "warranty_day" => $item_change_out_warranty_days[$index] ?? 0,
                "warranty_switch" => $change_out_filter['warranty_switch'],
                "warranty_serial_ids" => array(),
                "serials" => $serials,
                "expire_date" => '',
                "item_id" =>$change_out_item_id,

            ); /// flat quantity,line total,grand total,offer total etc added in calculation and item validation  function

            
            $this->item_ids[] = $change_in_item_id;
            $this->item_ids[] = $change_out_item_id;
        }


        $this->item_ids = array_unique($this->item_ids);


        $this->items_units = $unit_instance->get_multiple_item_units($this->item_ids);


        if ($this->settings->item_warranty){
            foreach ($this->change_in_items as $index => $item){
                if ($item['warranty_switch']){
                    if (!$item['warranty_serial']){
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
                        $this->change_in_items[$index]['warranty_serial_ids'][] = $warranty_serial['id'];
                    }
                }
            }

            //// change out items by serials tags
            foreach ($this->change_out_items as $index => $item){
                if ($item['warranty_switch']){
                    if (!$item['serials'] and !$item['warranty_serial']){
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
                        $this->change_out_items[$index]['warranty_serial_ids'][] = $warranty_serial['id'];
                    }
                }
            }

        }

        foreach ($this->change_in_items as $index => $item){
            $this->change_in_items[$index]['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->items_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );

            $this->change_in_items[$index]['flat_rate'] = $unit_instance->item_unit_price($item['rate'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->items_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );
            $item = $this->change_in_items[$index];
            $stock_item = $array_instance->query_in_array($this->change_in_branch_items,array(
                "branch_item_id" => $item['branch_item_id']
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$item,$item['flat_quantity'],false);

            foreach ($stock_validation as $key => $value){
                $this->change_in_items[$index][$key] = $value;
            }

        }
        foreach ($this->change_out_items as $index => $item){
            $this->change_out_items[$index]['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->items_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );

            $this->change_out_items[$index]['flat_rate'] = $unit_instance->item_unit_price($item['rate'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->items_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );
            $item = $this->change_out_items[$index];
            $stock_item = $array_instance->query_in_array($this->change_out_branch_items,array(
                "branch_item_id" => $item['branch_item_id']
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$item,$item['flat_quantity'],true);

            foreach ($stock_validation as $key => $value){
                $this->change_out_items[$index][$key] = $value;
            }

        }
        

        if ($setting_instance->item_additional_fields['batch']['active']) {
            $stock_adjustments = (new DocumentBaseStock($this->assistant->crud->connection))->expected_adjustment_records($this->change_out_items,$this->assistant->client->logged_branch_id());
            
            $batch_wise_items = array();

            foreach ($this->change_out_items as $delivery_item){
                $additional_stock_id = '';
                if ($setting_instance->item_additional_fields['size']['active'] and $setting_instance->is_manufacture_switch_on()){
                    $additional_stock_id = $delivery_item['combined_stock_id'];
                }
                elseif ($setting_instance->item_additional_fields['size']['active']){
                    $additional_stock_id = $delivery_item['branch_item_size_id'];

                }
                elseif ($setting_instance->is_manufacture_switch_on()){
                    $additional_stock_id = $delivery_item['branch_item_inventory_type_id'];

                }

                $stock_adjustment = $array_instance->query_in_array($stock_adjustments,array(
                    "branch_item_id" => $delivery_item['branch_item_id'],
                    "additional_stock_id" => $additional_stock_id,
                ));
                foreach ($stock_adjustment['adjustment_items'] as $item){
                    $batch_wise_items[] = array_merge($delivery_item,array(
                        "quantity" =>$unit_instance->item_unit_quantity($item['amount'],$delivery_item['default_unit_id'],$delivery_item['unit_id'],$array_instance->filter_in_array($this->items_units,array(
                            "item_id" => $delivery_item['item_id'],
                        )),$delivery_item['default_unit_id']),
                        "flat_quantity" => $item['amount'],
                        "batch" => $item['batch'],
                        "expire_date" => $item['expire_date'],
                    ));
                }
            }
            $this->change_out_items = $batch_wise_items;

        }

    }

    public function line_calculation($item){
        $number_action = $this->assistant->number;
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "flat_rate" => 0,
            "quantity" => 0,
            "flat_quantity" => 0,
            "grand_total" => 0,
            "name" => '',
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);

        return $line_total_data;
    }
    public function calculation(){
        $number_instance = new NumberAction();

        $calculated_data = array(
            "change_in_total" => 0,
            "change_out_total" => 0,
            "grand_total" => 0,
            "net_payable_amount" => 0,
            "round_amount" => 0,
        );

        foreach ($this->change_in_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['change_in_total'] += $line_calculation['line_total'];
            $this->change_in_items[$index]['line_total'] = $line_calculation['line_total'];
        }
        foreach ($this->change_out_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['change_out_total'] += $line_calculation['line_total'];
            $this->change_out_items[$index]['line_total'] = $line_calculation['line_total'];
        }



        $this->change_in_total = $calculated_data['change_in_total'];
        $this->change_out_total = $calculated_data['change_out_total'];
        $this->grand_total = $calculated_data['change_in_total'] - $calculated_data['change_out_total'];
        $this->net_payable_amount = $this->grand_total;
        $round_figure = $number_instance->round($this->net_payable_amount);
        $this->round_amount = $round_figure['round_amount'];
        $this->net_payable_amount = $round_figure['amount'];

        $this->payment_type = "collection";
        $this->payment_amount = 0;

        /// if net payable amount is positive then company will payment to customer
        /// if net payable amount is negative then customer will payment to company

        if ($this->net_payable_amount > 0){
            $this->payment_amount = $this->net_payable_amount;
            $this->payment_type = "payment";
        }
        elseif ($this->net_payable_amount < 0){
            $this->payment_amount = $this->assistant->number->negative_number($this->net_payable_amount);
            $this->payment_type = "collection";
        }


        return $calculated_data;
    }


    /// after calculation
    public function item_data_validation(){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $challan_item_instance = new DeliveryChallanItem($this->assistant->crud->connection);
        $changeable_items = $challan_item_instance->get_changeable_items($this->receiver_id,$this->change_in_branch_item_ids,$this->challan_ids);

        foreach ($this->change_in_items as $index => $item){
            $changeable = $array_instance->query_in_array($changeable_items,array(
                "branch_item_id" => $item['branch_item_id'],
                "document_id" => $item['challan_id'],
                "branch_item_size_id" => $item['branch_item_size_id'],
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
                "batch" => $item['batch']
            ));
            if ($changeable){
                $this->change_out_items[$index]['sale_document_id'] = $changeable['sale_document_id'];
                $this->change_in_items[$index]['sale_document_id'] = $changeable['sale_document_id'];
                $this->change_in_items[$index]['expire_date'] = $changeable['expire_date'];
                $this->change_in_items[$index]['row_id'] = $changeable['id'];
                $this->sale_document_ids[] = $changeable['sale_document_id'];
                if ($changeable['selected_unit_adjustable_quantity'] < $item['quantity'] ){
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

    public function save_change_items(){
        $sale_change_in_item_instance = new SaleChangeInItem($this->assistant->crud->connection);
        $sale_change_out_item_instance = new SaleChangeOutItem($this->assistant->crud->connection);
        $challan_item_instance =new DeliveryChallanItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);

        $delivery_challan_item_instance_warranty_serial = new DeliveryChallanItemWarrantySerial($this->assistant->crud->connection);
        $sale_change_in_item_instance_warranty_serial = new SaleChangeInItemWarrantySerial($this->assistant->crud->connection);
        $sale_change_out_item_instance_warranty_serial = new SaleChangeOutItemWarrantySerial($this->assistant->crud->connection);


        foreach ($this->change_in_items as $item){
            $sale_change_in_item_instance->branch_item_id = $item['branch_item_id'];
            $sale_change_in_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $sale_change_in_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $sale_change_in_item_instance->combined_stock_id = $item['combined_stock_id'];
            $sale_change_in_item_instance->document_id = $this->document_id;
            $sale_change_in_item_instance->rate = $item['rate'];
            $sale_change_in_item_instance->flat_rate = $item['flat_rate'];
            $sale_change_in_item_instance->quantity = $item['quantity'];
            $sale_change_in_item_instance->flat_quantity = $item['flat_quantity'];
            $sale_change_in_item_instance->unit_id = $item['unit_id'];
            $sale_change_in_item_instance->line_total = $item['line_total'];
            $sale_change_in_item_instance->expire_date = $item['expire_date'];
            $sale_change_in_item_instance->batch = $item['batch'];
            $sale_change_in_item_instance->warranty_serial = $item['warranty_serial'];
            $sale_change_in_item_instance->challan_id = $item['challan_id'];
            $sale_change_in_item_instance->create();

            $sale_change_in_item_instance->id = $this->assistant->crud->last_insert_id();

            if ($this->settings->item_warranty){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $sale_change_in_item_instance_warranty_serial->warranty_serial = $warranty_serial_id;
                    $sale_change_in_item_instance_warranty_serial->document_item_row_id = $sale_change_in_item_instance->id;
                    $sale_change_in_item_instance_warranty_serial->create();

                    /// serial wise return adjusted updated
                    $delivery_challan_item_instance_warranty_serial->item_adjusted($item['row_id'],$warranty_serial_id);

                }

            }

            /// return quantity increment in sale items,challan item
            $challan_item_instance->item_change_in_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['challan_id'],$item['batch'],$item['warranty_serial']);
            $sale_item_instance->item_change_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['sale_document_id']);
        }


        foreach ($this->change_out_items as $item){

            $sale_change_out_item_instance->branch_item_id = $item['branch_item_id'];
            $sale_change_out_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $sale_change_out_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $sale_change_out_item_instance->combined_stock_id = $item['combined_stock_id'];
            $sale_change_out_item_instance->document_id = $this->document_id;
            $sale_change_out_item_instance->rate = $item['rate'];
            $sale_change_out_item_instance->flat_rate = $item['flat_rate'];
            $sale_change_out_item_instance->quantity = $item['quantity'];
            $sale_change_out_item_instance->flat_quantity = $item['flat_quantity'];
            $sale_change_out_item_instance->unit_id = $item['unit_id'];
            $sale_change_out_item_instance->line_total = $item['line_total'];
            $sale_change_out_item_instance->challan_id = $item['challan_id'];
            $sale_change_out_item_instance->expire_date = $item['expire_date'];
            $sale_change_out_item_instance->batch = $item['batch'];
            $sale_change_out_item_instance->warranty_serial = $item['warranty_serial'];
            $sale_change_out_item_instance->create();
            $sale_change_out_item_instance->id = $this->assistant->crud->last_insert_id();
            /// return quantity increment in sale items,challan item
            $challan_item_instance->item_change_out_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['challan_id'],$item['batch'],$item['warranty_serial']);

            if ($this->settings->item_warranty){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $sale_change_out_item_instance_warranty_serial->warranty_serial = $warranty_serial_id;
                    $sale_change_out_item_instance_warranty_serial->document_item_row_id = $sale_change_out_item_instance->id;
                    $sale_change_out_item_instance_warranty_serial->create();


                }

            }
        }

    }

    public function generate_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);


        //// (-) for customer's payment and (+) for company's collection

        foreach ($this->change_in_items as $item){
            $sale_connector_ids = $this->sale_connector_data[$item['sale_document_id']];
            $change_in_advance_sources = array();
            $change_in_description = $item['name'];

            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $change_in_advance_sources[] = $item['combined_stock_id'];
//                $change_in_description .= ' - '.$item['size'];
//                $change_in_description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $change_in_advance_sources[] = $item['branch_item_size_id'];
//                $change_in_description .= ' - '.$item['size'];
            }
            elseif ($this->manufacture){
                $change_in_advance_sources[] = $item['branch_item_inventory_type_id'];
//                $change_in_description .= " - ".$item['inventory_type'];
            }
            // change in account entry
            $accounts_manager_instance->add_registry(13,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Change in item ".$change_in_description,join(',',$change_in_advance_sources),join(",",$sale_connector_ids),$item['flat_quantity']);
            // change in inventory entry
            $accounts_manager_instance->add_registry(103,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Change in item ".$change_in_description,join(',',$change_in_advance_sources),join(",",$sale_connector_ids));




        }

        foreach ($this->change_out_items as $item){
            $sale_connector_ids = $this->sale_connector_data[$item['sale_document_id']];

            $change_out_advance_sources = array();
            $change_out_description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $change_out_advance_sources[] = $item['combined_stock_id'];
//                $change_out_description .= ' - '.$item['size'];
//                $change_out_description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $change_out_advance_sources[] = $item['branch_item_size_id'];
//                $change_out_description .= ' - '.$item['size'];
            }
            elseif ($this->manufacture){
                $change_out_advance_sources[] = $item['branch_item_inventory_type_id'];
//                $change_out_description .= " - ".$item['inventory_type'];
            }





            // change out account entry
            $accounts_manager_instance->add_registry(15,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Change out item ".$change_out_description,join(',',$change_out_advance_sources),join(",",$sale_connector_ids),$item['flat_quantity']);

            // change out inventory entry
            $accounts_manager_instance->add_registry(104,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Change out item ".$change_out_description,join(',',$change_out_advance_sources),join(",",$sale_connector_ids));

        }

        if ($this->round_amount > 0){
            /// payment
            if ($this->net_payable_amount > 0){
                $accounts_manager_instance->add_registry(19,$this->receiver_id,'',$this->round_amount,"Change payment round amount ",'','');
            }
            /// collection
            else if ($this->net_payable_amount < 0){
                $accounts_manager_instance->add_registry(20,$this->receiver_id,'',$this->round_amount,"Change collection round amount ",'','');
            }

        }

        return $accounts_manager_instance->execute();
    }

    public function generate_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->branch_id,$this->document_type_option_id);
        foreach ($this->change_in_items as $item){
            $sale_connector_ids = $this->sale_connector_data[$item['sale_document_id']];
            $change_in_advance_sources = array();
            $change_in_description = $item['name'];

            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $change_in_advance_sources[] = $item['combined_stock_id'];
//                $change_in_description .= ' - '.$item['size'];
//                $change_in_description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $change_in_advance_sources[] = $item['branch_item_size_id'];
//                $change_in_description .= ' - '.$item['size'];
            }
            elseif ($this->manufacture){
                $change_in_advance_sources[] = $item['branch_item_inventory_type_id'];
//                $change_in_description .= " - ".$item['inventory_type'];
            }

            if ($item['warranty_serial_ids']) {
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id) {
                    /// in stock account entry
                    $accounts_manager_instance->add_registry(14,$this->receiver_id,$item['branch_item_id'],1,"Change in item ".$change_in_description,join(',',$change_in_advance_sources),join(",",$sale_connector_ids),$item['flat_rate'],0,"",$item['expire_date'],$item['batch'],$warranty_serial_id);

                }
            }
            else{
                /// in stock account entry
                $accounts_manager_instance->add_registry(14,$this->receiver_id,$item['branch_item_id'],$item['flat_quantity'],"Change in item ".$change_in_description,join(',',$change_in_advance_sources),join(",",$sale_connector_ids),$item['flat_rate'],0,"",$item['expire_date'],$item['batch'],$item['warranty_serial']);

            }





        }

        foreach ($this->change_out_items as $item){
            $sale_connector_ids = $this->sale_connector_data[$item['sale_document_id']];

            $change_out_advance_sources = array();
            $change_out_description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $change_out_advance_sources[] = $item['combined_stock_id'];
//                $change_out_description .= ' - '.$item['size'];
//                $change_out_description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $change_out_advance_sources[] = $item['branch_item_size_id'];
//                $change_out_description .= ' - '.$item['size'];
            }
            elseif ($this->manufacture){
                $change_out_advance_sources[] = $item['branch_item_inventory_type_id'];
//                $change_out_description .= " - ".$item['inventory_type'];
            }

            if ($item['warranty_serial_ids']) {
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id) {
                    // out stock account entry
                    $accounts_manager_instance->add_registry(16,$this->receiver_id,$item['branch_item_id'],1,"Change out item ".$change_out_description,join(',',$change_out_advance_sources),join(",",$sale_connector_ids),$item['flat_rate'],0,"",$item['expire_date'],$item['batch'],$warranty_serial_id);

                }
            }
            else{
                // out stock account entry
                $accounts_manager_instance->add_registry(16,$this->receiver_id,$item['branch_item_id'],$item['flat_quantity'],"Change out item ".$change_out_description,join(',',$change_out_advance_sources),join(",",$sale_connector_ids),$item['flat_rate'],0,"",$item['expire_date'],$item['batch'],$item['warranty_serial']);

            }

        }



        return $accounts_manager_instance->execute();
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

                /// save return information
                $this->create();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                //save return items information
                $this->save_change_items();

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

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks(array_unique(array_merge($this->change_out_branch_item_ids,$this->change_in_branch_item_ids))));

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
        return $this->assistant->crud->modifier("invoice_delivery_changes","where document_id = :document_id",array(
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
                    $this->decrement_change_items($document_id);
                    $document_instance->delete($document_id);
                    $this->save_activity($document_id,"delete");
                }
                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);


                if (!$debugger->issue_found()){

                    $debugger->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks(array_unique(array_merge($this->change_out_branch_item_ids,$this->change_in_branch_item_ids))));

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

    public function decrement_change_items($document_id){
        $challan_item_warranty_instance =new DeliveryChallanItemWarrantySerial($this->assistant->crud->connection);
        $sale_change_in_item_instance = new SaleChangeInItem($this->assistant->crud->connection);
        $sale_change_out_item_instance = new SaleChangeOutItem($this->assistant->crud->connection);
        $challan_item_instance =new DeliveryChallanItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        $change_in_items = $sale_change_in_item_instance->get_change_in_items($document_id);
        $change_out_items = $sale_change_out_item_instance->get_change_out_items($document_id);
        foreach ($change_in_items as $item){
            $item['flat_quantity'] = $this->assistant->number->negative_number($item['flat_quantity']);
            $challan_item_instance->item_change_in_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['challan_id'],$item['batch'],$item['warranty_serial']);
            $sale_item_instance->item_change_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['sale_document_id']);
            $this->change_in_branch_item_ids[] = $item['branch_item_id'];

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
        foreach ($change_out_items as $item){
            $item['flat_quantity'] = $this->assistant->number->negative_number($item['flat_quantity']);

            $challan_item_instance->item_change_out_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['challan_id'],$item['batch'],$item['warranty_serial']);
            $this->change_out_branch_item_ids[] = $item['branch_item_id'];
        }

    }

    public function paid_amount_increment($amount,$document_id){
        return $this->assistant->crud->modifier("invoice_delivery_changes","total_paid_amount = total_paid_amount + :amount where document_id = :document_id",array(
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
        return $this->assistant->crud->modifier("invoice_delivery_changes","where document_id = :document_id",array(
            "updates" => array(
                "bank_reconciliation" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }
}