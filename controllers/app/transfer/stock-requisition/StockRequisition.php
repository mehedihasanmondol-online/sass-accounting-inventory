<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 2:07 PM
 */

class StockRequisition
{
    public $model;
    public $assistant;

    use \App\StockRequisition\Model\StockRequisitionTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;
    use DocumentDuplicateItemRemover;

    public $document_type_option_id = 69;
    public $document_type_id = 8;

    public $receive_document_type_option_id = 9;

    public $table_name = "stock_requisitions";

    public $items = array();
    public $receive_items = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $item_ids = array();
    public $item_units = array();
    public $receiver_id = "";
    public $sales_coordinator_ids = array();
    public $edit_purchase_info;
    public $branch_id = '';
    public $settings;
    public $manufacture = 0;

    public function __construct($connection = null)
    {
        $this->model = new App\StockRequisition\Model\StockRequisition();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\StockRequisition\Model\StockRequisitionView());
        $sql = "left join documents on documents.document_id = stock_requisitions.document_id 
        where stock_requisitions.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("stock_requisitions",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function update_properties_by_receive_id($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\StockRequisition\Model\StockRequisitionView());
        $sql = "left join documents on documents.document_id = stock_requisitions.document_id 
        where stock_requisitions.receive_document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("stock_requisitions",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }


    public function get_StockRequisition(){
        return $this->assistant->crud->object_vars_by_model(new App\StockRequisition\Model\StockRequisitionView(),$this);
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


    public function get_transfer_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\StockRequisition\Model\StockRequisitionDocumentView());
        $sql = " left join documents on documents.document_id = stock_requisitions.document_id 
        left join branches on branches.branch_id = documents.branch_id 
        left join branches as receive_branch on receive_branch.branch_id = stock_requisitions.receive_branch_id 
        left join checked_documents on checked_documents.document_id = stock_requisitions.document_id 
        where stock_requisitions.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $transfer_document = new \App\StockRequisition\Model\StockRequisitionDocumentView();

        foreach ($this->assistant->crud->retriever("stock_requisitions",$columns,$sql,$data) as $key => $value){
            $transfer_document->$key = $value;
        }
        $transfer_document->net_payable_amount = $this->assistant->number->amount($transfer_document->net_payable_amount);


        $transfer_document->grand_total = $this->assistant->number->amount($transfer_document->grand_total,2);
        $transfer_document->actual_total_price= $this->assistant->number->amount($transfer_document->actual_total_price,2);
        $transfer_document->total_transport_cost= $this->assistant->number->amount($transfer_document->total_transport_cost,2);
        $transfer_document->total_labor_cost= $this->assistant->number->amount($transfer_document->total_labor_cost,2);

        $transfer_document->confirmation = intval($transfer_document->confirmation);
        $transfer_document->delivery_status = intval($transfer_document->delivery_status);
        $transfer_document->authorization = intval($transfer_document->authorization);

        $transfer_document_custom_property_view = new \App\StockRequisition\Model\StockRequisitionDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $bill_instance = new TransferType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $transfer_item_instance = new StockRequisitionItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($bill_instance->options,array(
            "id" => $this->document_type_option_id /// 69 = StockRequisition
        ));

        if ($filter){
            $transfer_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($transfer_document->document_id){
            $this->settings->update_stock_requisition_authorizers_property();
            $transfer_document_custom_property_view->different_date = 0;
            $transfer_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$transfer_document->time);
            $transfer_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$transfer_document->issue_date);
            $transfer_document_custom_property_view->input_issue_date = $this->assistant->time->text_date_time("Y-m-d",$transfer_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$transfer_document->time) != $this->assistant->time->text_date_time("Y-m-d",$transfer_document->issue_date)){
                $transfer_document_custom_property_view->different_date = 1;
                $transfer_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$transfer_document->time);

            }
//            $this->assistant->print_array($transfer_document_custom_property_view->date_format_issue_date);
            $transfer_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $transfer_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$transfer_document->issue_date);

            if ($transfer_document->delivery_status != 1 ){
                $transfer_document_custom_property_view->delivery_switch = 1;
            }
            $logged_user = (new Profile($this->assistant->crud->connection))->user_info($this->assistant->client->logged_user_id());
            if ($transfer_document->authorization < 3){

                foreach(array("authorizer_1","authorizer_1","authorizer_1") as $key){
                    if ($logged_user['designation_id'] == $this->settings->stock_requisition_authorizers[$key]){
                        $transfer_document_custom_property_view->authorization_switch = 1;
                    }
                }
            }
            if ($transfer_document->check_status_text){
                $transfer_document->check_status_text = $string_instance->readable_text($transfer_document->check_status_text);
            }
            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $transfer_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $transfer_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);
            $transfer_document_custom_property_view->items = $transfer_item_instance->get_stock_requisition_items($document_id);
            $transfer_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($transfer_document->net_payable_amount);
            $transfer_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($transfer_document_custom_property_view->support_images){
                $transfer_document_custom_property_view->support_image_available = 1;
            }

            $transfer_document_custom_property_view->activities = $this->get_activities($document_id);
            if ((!$transfer_document->confirmation or $transfer_document->delivery_status != 1) and $this->assistant->client->logged_branch_id() == $transfer_document->receive_branch_id){
                $transfer_document_custom_property_view->customization = 1;
            }

        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($transfer_document->receiver_id,$transfer_document->creator_id,$transfer_document->check_user_id,"",$transfer_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\StockRequisition\Model\StockRequisitionDocumentView(),
            $transfer_document),
            get_object_vars($transfer_document_custom_property_view),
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

        $columns = $this->assistant->crud->columns_by_model(new App\StockRequisition\Model\StockRequisitionBasicView());

        $sql = "left join documents on documents.document_id = stock_requisitions.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  ";
        if ($this->document_type_option_id == 9){
            $columns = $this->assistant->crud->columns_by_model(new App\StockRequisition\Model\ReceiveBasicView());
            $sql .= "left join branches on branches.branch_id = documents.branch_id ";

        }
        $sql .= "left join branches as receive_branch on receive_branch.branch_id = stock_requisitions.receive_branch_id 
        where documents.active != :delete  ";

        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and stock_requisitions.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }

        if (!$document_id){
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();

            $sql .= ' and (documents.branch_id = :branch_id or stock_requisitions.receive_branch_id = :branch_id) ';

//            if ($this->document_type_option_id == 69){
//
//            }
//            else{
//                $sql .= '  ';
//            }

        }


        if ($search_keyword){
            $sql .= " and 
            ( 
            receive_branch.name like :receiver_keyword or 
            stock_requisitions.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":receiver_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }


        if ($limit and !$document_id){
            $sql .= " order by stock_requisitions.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("stock_requisitions",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['document_check_switch'] = 1;
                $debugger->data[$index]['receive_confirmation_switch'] = 1;
                $debugger->data[$index]['delivery_status_switch'] = 1;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
            $debugger->data['receive_confirmation_switch'] = 1;
            $debugger->data['delivery_status_switch'] = 1;
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }

    public function create(){
        //save bill StockRequisition
        $this->assistant->crud->creator("stock_requisitions",$this->assistant->crud->prepare_insert_data($this->model,$this));

//        $this->transfer_document_id = $this->document_id;
//        //save bill receive
//        $this->assistant->crud->creator("bill_receives",$this->assistant->crud->prepare_insert_data(new App\Receive\Model\Receive(),$this,array(
//            "receive_date"
//        ),
//            array(
//                "document_id" => $this->receive_document_id,
//            )));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',
            'branch' => 'required',
            'transport_cost' => 'numeric|positive_number',
            'labor_cost' => 'numeric|positive_number',

            //// StockRequisition items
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

    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $setting_instance = $this->settings;
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();
        $stock_type_instance = new ItemStockType();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();
        $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
        $warranty_serials = $_REQUEST["warranty_serial"] ?? array();
        $storage_rates = $_REQUEST["storage_rate"] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);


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

            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));

            $serials = $array_instance->remove_empty_elements(explode(",",$warranty_serials[$index] ?? ''));
            $quantity = $item_quantities[$index];
            if ($serials){
                $quantity = count($serials);
            }

            $this->items[] = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $quantity,
                "flat_quantity" => 0,
                "flat_rate" => 0,
                "rate" => $item_rates[$index],
                "storage_rate" => $storage_rates[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "default_unit_id" => $stock_item['default_unit_id'],
                "name" => $stock_item['name'],
                "size" => '',
                "expire_date" => '',
                "batch" => 0,
                "inventory_type" => '',
                "combined_stock_id" => '',
                "promotion_status" => $stock_item['promotion_status'],
                "promotion_category" => $stock_item['promotion_category'],
                "item_id" => $item_id,
                "warranty_serial" => 0,
                "warranty_switch" => $stock_item['warranty_switch'],
                "warranty_serial_ids" => array(),
                "serials" => $serials,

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
            $item = $this->items[$index];

            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'] ?? '',
                "branch_item_id" => $branch_item_id,
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity'],false);
            foreach ($stock_validation as $key => $value){
                $this->items[$index][$key] = $value;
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

        $this->grand_total = $calculated_data['grand_total'] + $this->total_transport_cost + $this->total_labor_cost;
        $this->actual_total_price = $calculated_data['actual_total'];

        $this->net_payable_amount = $this->grand_total;



        return $calculated_data;
    }



    public function form_data_collection(){
        $this->duplication_remove_of_request_items();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->branch_id = $_REQUEST['branch'] ?? $this->branch_id;
        $this->receive_branch_id = $this->branch_id;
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
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);

        foreach ($this->items as $item){
            $advance_sources = array();
            // item account entry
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

            $accounts_manager_instance->add_registry(35,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"StockRequisition item ".$description,join(',',$advance_sources),"",$item['flat_quantity']);

        }

        //labor cost account entry
        $accounts_manager_instance->add_registry(65,$this->receiver_id,'',$this->total_labor_cost,"Labor cost ");
        // transport cost
        $accounts_manager_instance->add_registry(37,$this->receiver_id,'',$this->total_transport_cost,"Transport cost ");
        // round amount account entry

        return $accounts_manager_instance->execute();
    }

    public function generate_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        foreach ($this->items as $item){
            $advance_sources = array();
            // item stock account entry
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
                    $accounts_manager_instance->add_registry(36,'',$item['branch_item_id'],1,"StockRequisition item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,'',$item['expire_date'],$item['batch'],$warranty_serial_id);
                }
            }
            else{
                $accounts_manager_instance->add_registry(36,'',$item['branch_item_id'],$item['flat_quantity'],"StockRequisition item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,'',$item['expire_date'],$item['batch'],$item['warranty_serial']);

            }


        }

        return $accounts_manager_instance->execute();
    }

    public function save_transfer_items(){
        $transfer_item_instance = new StockRequisitionItem($this->assistant->crud->connection);
        $transfer_item_instance->document_id = $this->document_id;
        $transfer_item_instance_warranty_serial = new StockRequisitionItemWarrantySerial($this->assistant->crud->connection);

        foreach ($this->items as $item){
            $transfer_item_instance->branch_item_id = $item['branch_item_id'];
            $transfer_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $transfer_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $transfer_item_instance->combined_stock_id = $item['combined_stock_id'];
            $transfer_item_instance->quantity = $item['quantity'];
            $transfer_item_instance->flat_quantity = $item['flat_quantity'];
            $transfer_item_instance->rate = $item['rate'];
            $transfer_item_instance->line_total = $item['line_total'];
            $transfer_item_instance->grand_line_total = $item['grand_total'];
            $transfer_item_instance->unit_id = $item['unit_id'];
            $transfer_item_instance->batch = $item['batch'];
            $transfer_item_instance->expire_date = $item['expire_date'];
            $transfer_item_instance->warranty_serial = $item['warranty_serial'];
            $transfer_item_instance->storage_rate = $item['storage_rate'];

            $transfer_item_instance->create();
            $transfer_item_instance->id = $this->assistant->crud->last_insert_id();

            if ($this->settings->item_warranty){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $transfer_item_instance_warranty_serial->warranty_serial = $warranty_serial_id;
                    $transfer_item_instance_warranty_serial->document_item_row_id = $transfer_item_instance->id;
                    $transfer_item_instance_warranty_serial->create();
                }

            }
        }
        return true;
    }

    public function save_receive_items(){
        $receive_item_instance = new ReceiveItem($this->assistant->crud->connection);
        $receive_item_instance->document_id = $this->receive_document_id;
        $receive_item_instance_warranty_serial = new ReceiveItemWarrantySerial($this->assistant->crud->connection);

        foreach ($this->receive_items as $item){
            $receive_item_instance->branch_item_id = $item['branch_item_id'];
            $receive_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $receive_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $receive_item_instance->combined_stock_id = $item['combined_stock_id'];

            $receive_item_instance->transfer_branch_item_id = $item['transfer_branch_item_id'];
            $receive_item_instance->transfer_branch_item_size_id = $item['transfer_branch_item_size_id'];
            $receive_item_instance->transfer_branch_item_inventory_type_id = $item['transfer_branch_item_inventory_type_id'];
            $receive_item_instance->transfer_combined_stock_id = $item['transfer_combined_stock_id'];
            $receive_item_instance->transfer_expire_date = $item['transfer_expire_date'];
            $receive_item_instance->transfer_batch = $item['transfer_batch'];
            $receive_item_instance->transfer_warranty_serial = $item['transfer_warranty_serial'];

            $receive_item_instance->quantity = $item['quantity'];
            $receive_item_instance->flat_quantity = $item['flat_quantity'];
            $receive_item_instance->rate = $item['rate'];
            $receive_item_instance->line_total = $item['line_total'];
            $receive_item_instance->grand_line_total = $item['grand_total'];
            $receive_item_instance->unit_id = $item['unit_id'];
            $receive_item_instance->batch = $item['batch'];
            $receive_item_instance->expire_date = $item['expire_date'];
            $receive_item_instance->warranty_serial = $item['warranty_serial'];
            $receive_item_instance->storage_rate = $item['storage_rate'];

            $receive_item_instance->create();
            $receive_item_instance->id = $this->assistant->crud->last_insert_id();

            if ($this->settings->item_warranty){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $receive_item_instance_warranty_serial->warranty_serial = $warranty_serial_id;
                    $receive_item_instance_warranty_serial->document_item_row_id = $receive_item_instance->id;
                    $receive_item_instance_warranty_serial->create();
                }

            }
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

//                $document_info = $document_instance->create_document($this->document_type_id,$this->receive_document_type_option_id,$this->branch_id,$this->receiver_id);
//                $this->receive_document_id = $document_info->document_id;


                /// save bill StockRequisition information
                $this->create();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                //save StockRequisition items information
                $this->save_transfer_items();
                //save receive items information
//                $this->save_receive_items();


                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                // save coordinators record
                $this->save_coordinators();


                /// save financial accounts entries
//                $generate_accounts = $this->generate_financial_accounts();
//                if (!$generate_accounts->status){
//                    $debugger_instance->merge_issues_from_other($generate_accounts);
//                }
//
//                /// save stock accounts entries
//                $generate_accounts = $this->generate_stock_accounts();
//                if (!$generate_accounts->status){
//                    $debugger_instance->merge_issues_from_other($generate_accounts);
//                }


                $this->save_activity($this->document_id,"add");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
//                    $debugger_instance->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks($this->branch_item_ids));
//
                    $debugger_instance->add_message("Requisition added");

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
            'issue_date' => 'required|date',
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
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->sales_coordinator_ids = $_REQUEST['coordinator'] ?? $this->sales_coordinator_ids;
        $this->total_labor_cost = $_REQUEST['labor_cost'] ?? $this->total_labor_cost;
        $this->total_labor_cost = empty($this->total_labor_cost) ? 0 : $this->total_labor_cost;
        $this->total_transport_cost = $_REQUEST['transport_cost'] ?? $this->total_transport_cost;
        $this->total_transport_cost = empty($this->total_transport_cost) ? 0 : $this->total_transport_cost;

        return true;
    }


    public function edit_basic(){
        return $this->assistant->crud->modifier("stock_requisitions","where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
                "issue_date" => $this->issue_date,
                "memo_number" => $this->memo_number
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit_items_basic(){
        $ids = $_REQUEST['id'] ?? array();
        $transfer_item_instance = new StockRequisitionItem($this->assistant->crud->connection);
        $receive_item_instance = new ReceiveItem($this->assistant->crud->connection);
        foreach ($ids as $index => $id){
            $transfer_item_instance->update_fields($id,array(
                "storage_rate" => $_REQUEST['storage_rate'][$index] ?? 0
            ));

            $transfer_item_instance->update_properties($id);
            $receive_item_instance->update_storage_rate($_REQUEST['storage_rate'][$index] ?? 0
                ,$this->receive_document_id
                ,$transfer_item_instance->branch_item_id
                ,$transfer_item_instance->branch_item_size_id
                ,$transfer_item_instance->branch_item_inventory_type_id
                ,$transfer_item_instance->batch
                ,$transfer_item_instance->warranty_serial
            );
        }



    }


    public function edit_receive_basic(){
        $receive_instance = new Receive($this->assistant->crud->connection);
        $receive_instance->document_id = $this->receive_document_id;
        $receive_instance->update_fields($this->receive_document_id,array(
            "note" => $this->note,
            "issue_date" => $this->issue_date,
            "memo_number" => $this->memo_number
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

            $this->update_properties($_REQUEST['document_id'] ?? $this->document_id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->edit_form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;


                /// update invoice sale information
                $this->edit_basic();
                $this->edit_receive_basic();

                if($this->settings->cold_storage_report){
                    $this->edit_items_basic();
                }

                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                //remove before coordinators
                $this->remove_coordinators();

                // save coordinators record
                $this->save_coordinators();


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

                $this->update_properties($document_id);

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($document_id);
                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $document_instance->delete($document_id);
                }


                $receive_document_id = $this->receive_document_id;
                $document_instance->update_properties($this->receive_document_id);
                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$receive_document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $document_instance->delete($this->receive_document_id);
                }
                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);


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

    public function transfer_confirm_status_update($document_id){

        return $this->assistant->crud->modifier("stock_requisitions","where 
        document_id = :document_id 
         
         ",array(
            "updates" => array(
                "confirmation" => 1
            ),
            "condition_data" => array(
                ":document_id" => $document_id,
            )

        ));
    }

    public function update_fields($document_id,$updates){

        return $this->assistant->crud->modifier("stock_requisitions","where 
        document_id = :document_id 
        
         ",array(
            "updates" => $updates,
            "condition_data" => array(
                ":document_id" => $document_id,
            )

        ));
    }

}