<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 12:44 PM
 */

class SaleOrder
{
    public $model;
    public $assistant;

    use \App\SaleOrder\Model\SaleOrderTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;
    use DocumentDuplicateItemRemover;

    public $document_type_option_id = 44;
    public $document_type_id = 1;
    public $table_name = "invoice_sale_orders";

    public $items = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $item_ids = array();

    public $item_units = array();
    public $promotion_rules = array();
    public $receiver_id = "";
    public $member_id = "";
    public $sale_orders_coordinator_ids = array();
    public $saleOrder_person = "";
    public $doctor = "";

    public $edit_sale_order_info;

    public $doctor_institute = "";
    public $settings;
    public $manufacture = 0;

    public $services = array();
    public $service_ids = array();

    public function __construct($connection = null)
    {
        $this->model = new App\SaleOrder\Model\SaleOrder();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleOrder\Model\SaleOrderView());
        $sql = "
        where invoice_sale_orders.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_sale_orders",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_first_entry_date(){
        $sql = " order by issue_date asc 
         limit 1";
        $result = $this->assistant->crud->retriever("invoice_sale_orders","date(issue_date) as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $sql = "where type = :type and type_option = :type_option and active != :delete 
         order by time desc limit 1";
        $result = $this->assistant->crud->retriever("documents","date(time) as date",$sql,array(
            ":type" => 1,
            ":type_option" => 1,
            ":delete" => 2
        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_sale_order(){
        return $this->assistant->crud->object_vars_by_model(new App\SaleOrder\Model\SaleOrderView(),$this);
    }

    
    public function get_net_payable_amount(){
        return $this->assistant->number->amount($this->net_payable_amount - ($this->total_paid_amount));
    }

    public function get_sale_order_document($document_id,$only_calculation_fields=false){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleOrder\Model\SaleOrderDocumentView());
        $sql = " left join documents on documents.document_id = invoice_sale_orders.document_id 
       
        left join checked_documents on checked_documents.document_id = invoice_sale_orders.document_id 
        where invoice_sale_orders.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $saleOrder_document = new \App\SaleOrder\Model\SaleOrderDocumentView();

        $find = $this->assistant->crud->retriever("invoice_sale_orders",$columns,$sql,$data);
        $this->update_properties($document_id);
        foreach ($find as $key => $value){
            $saleOrder_document->$key = $value;
        }

        if (!$find){
            return array();
        }
        $saleOrder_document->net_payable_amount = $this->assistant->number->amount($saleOrder_document->net_payable_amount);


        $saleOrder_document->total_paid_amount = $this->assistant->number->amount($saleOrder_document->total_paid_amount,2);
        $saleOrder_document->grand_total = $this->assistant->number->amount($saleOrder_document->grand_total,2);
        $saleOrder_document->service_total = $this->assistant->number->amount($saleOrder_document->service_total,2);
        $saleOrder_document->round_amount= $this->assistant->number->amount($saleOrder_document->round_amount,2);
        $saleOrder_document->bonus_total= $this->assistant->number->amount($saleOrder_document->bonus_total,2);
        $saleOrder_document->actual_total_price= $this->assistant->number->amount($saleOrder_document->actual_total_price,2);
        $saleOrder_document->flat_discount= $this->assistant->number->amount($saleOrder_document->flat_discount + $saleOrder_document->adjustment_discount,2);
        $saleOrder_document->total_vat= $this->assistant->number->amount($saleOrder_document->total_vat,2);
        $saleOrder_document->total_transport_cost= $this->assistant->number->amount($saleOrder_document->total_transport_cost,2);
        $saleOrder_document->total_labor_cost= $this->assistant->number->amount($saleOrder_document->total_labor_cost,2);
        $saleOrder_document->adjustment_discount= $this->assistant->number->amount($saleOrder_document->adjustment_discount,2);


        $saleOrder_document_custom_property_view = new \App\SaleOrder\Model\SaleOrderDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $invoice_instance = new InvoiceType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $sale_order_item_instance = new SaleOrderItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => $this->document_type_option_id
        ));

        if ($filter){
            $saleOrder_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        $document_action_permissions = array();
        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();

        if (!$only_calculation_fields){
            $saleOrder_document_custom_property_view->different_date = 0;
            $saleOrder_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$saleOrder_document->time);
            $saleOrder_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$saleOrder_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$saleOrder_document->time) != $this->assistant->time->text_date_time("Y-m-d",$saleOrder_document->issue_date)){
                $saleOrder_document_custom_property_view->different_date = 1;
                $saleOrder_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$saleOrder_document->time);

            }
            $saleOrder_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $saleOrder_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$saleOrder_document->issue_date);

            if ($saleOrder_document->check_status_text){
                $saleOrder_document->check_status_text = $string_instance->readable_text($saleOrder_document->check_status_text);
            }
            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $saleOrder_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $saleOrder_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);
            $saleOrder_document_custom_property_view->items = $sale_order_item_instance->get_sale_order_items($document_id);
           
            $saleOrder_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($saleOrder_document->net_payable_amount);
            $saleOrder_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($saleOrder_document_custom_property_view->support_images){
                $saleOrder_document_custom_property_view->support_image_available = 1;
            }


            $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);



            foreach ($document_action_permissions as $action => $value){
                $document_action_instance->$action = $value;
            }

            $document_action_instance->delivery = 0;
            $document_action_instance->payment = 0;

            /*এখানে action permission গুলো pagecomponent permission থেকে নিবো।
            আর dropdown available calculation এর জন্য document action switch ব্যবহার করব, যেহেতু pagecomponent permission দিয়ে
            document action switch update করছি। তাই dropdown এর জন্য যা প্রয়োজন তাছাড়াও অতিরিক্ত switch on হয়ে যাচ্ছে, তাই
             যে switch গুলো প্রয়োজন নেই সেগুলো manually off করে দিচ্ছি।
            */

            if (!$saleOrder_document_custom_property_view->stock_customization){
                $document_action_instance->cancel = 0;
            }

            if (!($document_action_permissions['payment'] ?? 0)){
                $saleOrder_document_custom_property_view->payment_switch = 0;
            }

            if ($array_instance->query_in_array($saleOrder_document_custom_property_view->items,array("adjustable_quantity" => 0),false,">")){
                $saleOrder_document_custom_property_view->stock_customization = 1;
            }

            if ($saleOrder_document_custom_property_view->stock_customization or $saleOrder_document_custom_property_view->return_adjustment){
                $saleOrder_document_custom_property_view->customization = 1;
            }


        }

        $saleOrder_document_custom_property_view->payment_amount = $this->assistant->number->amount($this->get_net_payable_amount());
        $saleOrder_document_custom_property_view->payment_switch = 1;
        if ($saleOrder_document_custom_property_view->payment_amount <= 0){
            $saleOrder_document_custom_property_view->payment_switch = 0;
        }



        $result = array();
        if ($only_calculation_fields){
            $result = array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleOrder\Model\SaleOrderDocumentView(),$saleOrder_document),
                get_object_vars($saleOrder_document_custom_property_view)
            );
        }
        else{
            $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($saleOrder_document->receiver_id,$saleOrder_document->creator_id,$saleOrder_document->check_user_id,'',$saleOrder_document->branch_id);


            $result = array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleOrder\Model\SaleOrderDocumentView(),$saleOrder_document),
                get_object_vars($saleOrder_document_custom_property_view),
                $maintainer_info,
                $document_action_instance->get_action_data(),
                $document_action_permissions);
        }
        return $result;

    }


    public function get_list($requirement=array(),$limit=0,$skip=0,$pos=false){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $sale_representative_id = $requirement['sale_representative_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\SaleOrder\Model\SaleOrderBasicView());
        $sql = "left join documents on documents.document_id = invoice_sale_orders.document_id 
        left join stores on stores.store_id = documents.receiver_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id ";
        $sql .= "where documents.active != :delete  ";
        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and invoice_sale_orders.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }

        if ($sale_representative_id){
            $sql .= ' and stores.sale_representative_id = :sale_representative_id ';
            $data[':sale_representative_id'] = $sale_representative_id;
        }


        if ($search_keyword){
            $sql .= " and 
            ( 
            creator_profile.name like :saleOrder_person_keyword or 
            customer_profile.name like :customer_keyword or 
            customer_profile.mobile like :customer_mobile_keyword or 
            invoice_sale_orders.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":saleOrder_person_keyword" => "%$search_keyword%",
                ":customer_keyword" => "%$search_keyword%",
                ":customer_mobile_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }


        if ($limit and !$document_id){
            $sql .= " order by invoice_sale_orders.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("invoice_sale_orders",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['delivery_status_switch'] = 1;
                $debugger->data[$index]['payment_status_switch'] = 1;
                $debugger->data[$index]['document_check_switch'] = 1;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['delivery_status_switch'] = 1;
            $debugger->data['document_check_switch'] = 1;
            $debugger->data['payment_status_switch'] = 1;
        }

        $debugger->status = 1;
        return $debugger;

    }
    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }



    public function today_sale_orders($requirement=array(),$limit=0,$skip=0){
        $sale_representative_id = $requirement['sale_representative_id'] ?? '';
        $distributor_id = $requirement['distributor_id'] ?? '';

        $columns = $this->assistant->crud->columns_by_model(new App\SaleOrder\Model\SaleOrderDashboardView());
        $sql = "left join documents on documents.document_id = invoice_sale_orders.document_id 
        
        where documents.active != :delete and date(documents.time) = :date";
        $data = array(
            ":delete" => 2,
            ":date" => date("Y-m-d"),
        );

        if ($distributor_id){
            $sql .= " and documents.branch_id = :branch_id ";
            $data[':branch_id'] = $distributor_id;
        }

        if ($sale_representative_id){
            $sql .= ' and documents.creator_id = :sale_representative_id ';
            $data[':sale_representative_id'] = $sale_representative_id;
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

        return $this->assistant->crud->retriever("invoice_sale_orders",$columns,$sql,$data,true);
    }


    public function dashboard_card($requirement=array(),$limit=0,$skip=0){
        $report_instance = new ReportAction();

        $sale_data = $this->today_sale_orders($requirement,$limit,$skip);
        $report_data = $report_instance->make_peity_visitor_data($sale_data);
        return (new DashboardCardMeta("Sale_order",$report_data->data,$report_data->total))->get_meta();


    }

    public function send_push_pull_message(){
        $template_params_instance = new SystemNotificationTemplateParams();
        $profile_instance = new Profile($this->assistant->crud->connection);
        $profile_instance->update_properties($this->receiver_id);

        $this->settings->update_customer_bulk_message_template_property();
        $message_instance = new SendCustomerMessageAndNotification($this->assistant->crud->connection);
        $message_instance->sender = $this->document_id;
        $message_instance->receiver = $this->receiver_id;
        $message_instance->message = $this->settings->customer_bulk_message_templates['invoice_created'] ?? '';
        $message_instance->notification_title = "Invoice created";
        $message_instance->message_title = $this->member_id;
        $message_instance->message_category = 'notify';
        $message_instance->icon = $this->settings->logo;


        $template_params_instance->total_amount = $this->net_payable_amount;
        $template_params_instance->due_amount = $this->get_net_payable_amount();
        $template_params_instance->company_name = $this->settings->company_name;
        $template_params_instance->user_name = $profile_instance->name;
        $template_params_instance->issue_date = $this->issue_date;
        $template_params_instance->payment_status = (new DocumentStatusDefinition())->get_payment_status(0);
        $template_params_instance->document_member_id = $this->member_id;


        $message_instance->template_render_params = $template_params_instance->get_params();
        $message_instance->create_pair();

        $message_instance->execution();
    }

    public function create(){
        //save invoice saleOrder
        $this->assistant->crud->creator("invoice_sale_orders",$this->assistant->crud->prepare_insert_data($this->model,$this));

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





        ];

        if ($this->settings->service['active']){
            $branch_item_ids = $_REQUEST['branch_item_id'] ?? array();
            $service_ids = $_REQUEST['service_id'] ?? array();
            if ($branch_item_ids){
                $rules = array_merge($rules,array(
                    //// saleOrder items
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

                    "item_inventory_type" => "array",
                    "item_inventory_type.*" => "required",
                ));
            }

            if($service_ids){
                $rules = array_merge($rules,array(
                    //// saleOrder services
                    "service_id" => "array",
                    "service_id.*" => "required",
                    "cost" => "array",
                    "cost.*" => "required|numeric|positive_number",

                ));
            }

            if (!$branch_item_ids and !$service_ids){
                throw new Exception("At least 1 Item or Service required");
            }


        }
        else{
            $rules = array_merge($rules,array(
                //// saleOrder items
                'branch_item_id' => 'array|required',
                "branch_item_id.*" => "required",
                "rate" => "array",
                "rate.*" => "required|numeric|positive_number",
                "quantity" => "array",
                "quantity.*" => "required|numeric|positive_number",
                "cost.*" => "required|numeric|positive_number",

                "item_unit" => "array",
                "item_unit.*" => "required",

                "item_size" => "array",
                "item_size.*" => "required",

                "item_inventory_type" => "array",
                "item_inventory_type.*" => "required",
            ));
        }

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


        if ($this->receiver_id){
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->receiver_id);
            if (!$profile_instance->assigned){
                $debugger_instance->add_error("Customer not assigned");
                $validation->status = 0;
            }

        }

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
        $unit_instance = new Unit($this->assistant->crud->connection);
        $promotion_rule_instance = new PromotionRule($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();
        $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);

        $stock_type_instance = new ItemStockType();

        $branch_item_sizes = array();

        if ($this->settings->item_additional_fields['size']['active']) {
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_branch_item_size_details($item_sizes);
        }
        
        $branch_item_inventory_types = array();
        if ($this->manufacture) {
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_branch_item_inventory_type_details($item_inventory_types);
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


            $this->items[] = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index],
                "rate" => $item_rates[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "default_unit_id" => $filter['default_unit_id'],
                "name" => $filter['name'],
                "size" => '',
                "inventory_type" => '',
                "combined_stock_id" => '',
                "promotion_status" => $filter['promotion_status'],
                "promotion_start_time" => $filter['promotion_start_time'],
                "promotion_end_time" => $filter['promotion_end_time'],
                "promotion_category" => $filter['promotion_category'],
                "vat" => $filter['vat_amount'],
                "vat_type" => $filter['vat_type'],
                "item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"))
            ); /// flat quantity,line total,grand total,offer total etc added in calculation function

            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);
        $this->promotion_rules = $promotion_rule_instance->get_multiple_item_promotion_rules($this->item_ids);

        foreach ($this->items as $index => $item){
            $filter = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $item['branch_item_id']
            ));

            $this->items[$index]['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );

            $this->items[$index]['flat_rate'] = $unit_instance->item_unit_price($item['rate'],$item['unit_id'],"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item['item_id']
                ),true),
                $item['default_unit_id']
            );
            $item = $this->items[$index];

            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'],
                "branch_item_id" => $item['branch_item_id'],
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],

            );


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$filter,$stock_ids,$item['flat_quantity'],false);
            foreach ($stock_validation as $key => $value){
                $this->items[$index][$key] = $value;
            }
        }

        



    }


    public function calculation(){
        $number_instance = new NumberAction();

        $calculated_data = array(
            "grand_total" => 0,
            "service_total" => 0,
            "actual_total" => 0,
            "total_purchase_price" => 0,
            "total_vat" => 0,
            "discount" => 0,
            "net_payable_amount" => 0,
            "total_bonus_amount" => 0,
            "round_amount" => 0,
        );

        foreach ($this->items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['actual_total'] += $line_calculation['line_total'];
            $calculated_data['grand_total'] += $line_calculation['grand_total'];
            $calculated_data['total_bonus_amount'] += $line_calculation['bonus_amount'];
            $calculated_data['total_vat'] += $line_calculation['flat_vat'];


            ///update item fields
            $this->items[$index]['line_total'] = $line_calculation['line_total'];
            $this->items[$index]['grand_total'] = $line_calculation['grand_total'];
            $this->items[$index]['vat'] = $line_calculation['vat'];
            $this->items[$index]['vat_type'] = $line_calculation['vat_type'];
            $this->items[$index]['flat_vat'] = $line_calculation['flat_vat'];
            $this->items[$index]['bonus_id'] = $line_calculation['bonus_id'];
            $this->items[$index]['bonus_amount'] = $line_calculation['bonus_amount'];
            $this->items[$index]['bonus_quantity'] = $line_calculation['bonus_quantity'];


        }

        if ($this->settings->service['active']){
            foreach ($this->services as $service){
                $calculated_data['grand_total'] += $service['cost'];
                $calculated_data['service_total'] += $service['cost'];
            }
        }


        if ($this->settings->invoice_optional_inputs['vat'] and $this->settings->invoice_optional_inputs['vat_type'] == 'invoice'){
            $calculated_data['total_vat'] = $this->vat;

            if ($this->vat_type == 'percent'){
                $calculated_data['total_vat'] = ($calculated_data['actual_total'] * $this->vat ) / 100;
            }
            $calculated_data['grand_total'] += $calculated_data['total_vat'];
        }

        $this->grand_total = ($calculated_data['grand_total'] + $this->total_transport_cost + $this->total_labor_cost) - $calculated_data['total_bonus_amount'];
        $this->actual_total_price = $calculated_data['actual_total'];
        $this->service_total = $calculated_data['service_total'];
        $this->bonus_total = $calculated_data['total_bonus_amount'];
        $this->total_vat = $calculated_data['total_vat'];
        $this->flat_discount = $number_instance->percent_or_flat_amount($this->discount,$this->grand_total,$this->discount_type);

        $this->net_payable_amount = $this->grand_total - $this->flat_discount;
        $round_figure = $number_instance->round($this->net_payable_amount);
        $this->round_amount = $round_figure['round_amount'];
        $this->net_payable_amount = $round_figure['amount'];


        return $calculated_data;
    }

    public function line_calculation($item){
        $number_action = new NumberAction();
        $item_instance = new Item($this->assistant->crud->connection);
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "quantity" => 0,
            "labor_cost" => 0,
            "commission" => 0,
            "vat" => 0,
            "vat_type" => 0,
            "flat_vat" => 0,
            "grand_total" => 0,
            "discount" => 0,
            "name" => 0,
            "bonus_quantity" => 0,
            "bonus_amount" => 0,
            "bonus_id" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);

        if ($this->settings->invoice_optional_inputs['vat'] and $this->settings->invoice_optional_inputs['vat_type'] == 'item'){
            $line_total_data['vat'] = $item['vat'];
            $line_total_data['vat_type'] = $item['vat_type'];
            $line_total_data['flat_vat'] = $item['vat'];

            if ($item['vat_type'] == 'percent'){
                $line_total_data['flat_vat'] = ($line_total_data['line_total'] * $item['vat'])/100;
            }
        }



        $bonus_calculation = $item_instance->item_bonus_calculation(array_merge($item,array(
            "flat_quantity" => $item['flat_quantity'],
            "flat_rate" => $item['flat_rate'],
            "rate" => $line_total_data['rate']
        )),$this->promotion_rules);

        $line_total_data['bonus_id'] = $bonus_calculation['bonus_id'];
        $line_total_data['bonus_quantity'] = $bonus_calculation['bonus_quantity'];
        $line_total_data['bonus_amount'] = $bonus_calculation['bonus_amount'];
        if ($bonus_calculation['bonus_quantity']){
            $line_total_data['line_total'] += $bonus_calculation['bonus_amount'];
        }

        $line_total_data['grand_total'] = $line_total_data['line_total'] + $line_total_data['flat_vat'];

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
        
        $this->vat = $_REQUEST['vat'] ?? $this->vat;
        $this->vat = empty($this->vat) ? 0 : $this->vat;
        $this->vat_type = $_REQUEST['vat_type'] ?? $this->vat_type;
        
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->total_labor_cost = $_REQUEST['labor_cost'] ?? $this->total_labor_cost;
        $this->total_labor_cost = empty($this->total_labor_cost) ? 0 : $this->total_labor_cost;
        $this->total_transport_cost = $_REQUEST['transport_cost'] ?? $this->total_transport_cost;
        $this->total_transport_cost = empty($this->total_transport_cost) ? 0 : $this->total_transport_cost;
        $this->deliverable = 1;

        if (!$this->due_day){
            $this->due_day = 0;
        }
        $this->due_date = $this->assistant->time->due_date($this->issue_date,$this->due_day);
        $this->notify_date = $this->due_date;

        $this->total_paid_amount = 0;
        $this->total_return_amount = 0;
        $this->total_cancel_amount = 0;
        $this->change_total = 0;


        return true;
    }

    public function save_sale_order_items(){
        $sale_order_item_instance = new SaleOrderItem($this->assistant->crud->connection);
        $distributor_stock_instance = new DistributorStock($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $sale_order_item_instance->branch_item_id = $item['branch_item_id'];
            $sale_order_item_instance->quantity = $item['quantity'];
            $sale_order_item_instance->flat_quantity = $item['flat_quantity'];
            $sale_order_item_instance->flat_rate = $item['flat_rate'];
            $sale_order_item_instance->rate = $item['rate'];
            $sale_order_item_instance->line_total = $item['line_total'];
            $sale_order_item_instance->grand_line_total = $item['grand_total'];
            $sale_order_item_instance->bonus_id = $item['bonus_id'];
            $sale_order_item_instance->bonus_amount = $item['bonus_amount'];
            $sale_order_item_instance->bonus_quantity = $item['bonus_quantity'];
            $sale_order_item_instance->unit_id = $item['unit_id'];
            $sale_order_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $sale_order_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $sale_order_item_instance->combined_stock_id = $item['combined_stock_id'];
            $sale_order_item_instance->document_id = $this->document_id;
            $sale_order_item_instance->vat = $item['vat'];
            $sale_order_item_instance->vat_type = $item['vat_type'];
            $sale_order_item_instance->flat_vat = $item['flat_vat'];

            $sale_order_item_instance->create();

            $distributor_stock_instance->stock_increment($this->assistant->number->negative_number($sale_order_item_instance->flat_quantity),$sale_order_item_instance->branch_item_id,$this->assistant->client->logged_distributor_id());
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
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_distributor_id(),$this->receiver_id);
                $this->document_id = $document_info->document_id;
                $this->member_id = $document_info->member_id;

                /// save invoice saleOrder information
                $this->create();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                //save invoice items information
                $this->save_sale_order_items();


                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $this->save_activity($this->document_id,"add");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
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

            $item_updates = array();

            $debugger_instance->add_property('item_updates',$item_updates);
            $debugger_instance->add_property("customer_update",array(
                "saleOrder_person_id" => $this->saleOrder_person,
                "customer_id" => $this->receiver_id
            ));
            try{
                $this->send_push_pull_message();
            }catch (Exception $exception){}

        }

        return $debugger_instance;
    }


    public function delete($document_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;
                $this->update_properties($document_id);
                $this->is_delete_possible($document_id);

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($document_id);
                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $document_instance->delete($document_id);
                    $this->save_activity($document_id,"delete");
                }

                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);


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
        $challan_instance = new DeliveryChallan($this->assistant->crud->connection);
        $cancel_instance = new UndeliveredCancel($this->assistant->crud->connection);

        $get_challan_records = $challan_instance->get_challan_basic_records($document_id);
        $get_cancel_records = $cancel_instance->get_cancel_basic_records($document_id);

        if ($get_cancel_records){
            throw new Exception("Not allow for Undelivered cancel available");
        }
        if ($get_challan_records){
            throw new Exception("Not allow for Delivery challan available");
        }

    }


}