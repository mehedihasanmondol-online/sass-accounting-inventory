<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 12:45 PM
 */

class Receive
{
    public $assistant;

    use \App\Receive\Model\ReceiveTrait;
    use ActivityActionTrait;

    public $transfer_document_id = "";
    public $transfer_branch_id = "";
    public $receiver_id = "";

    public $document_type_option_id = 9;
    public $document_type_id = 2;

    public $transfer_document_type_option_id = 8;

    public $table_name = "bill_receives";

    public $settings;
    public $manufacture = 0;
    public $items = array();
    public $branch_item_ids = array();
    public $delivery_status = 0;
    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();
    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Receive\Model\ReceiveBasicView());

        $sql = "left join documents on documents.document_id = bill_receives.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  ";
        
        $sql .= "left join documents as transfer_document on transfer_document.document_id = bill_receives.transfer_document_id 
        left join branches as transfer_branch on transfer_branch.branch_id = transfer_document.branch_id 
        where documents.active != :delete  ";

        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and bill_receives.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }

        if (!$document_id){
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
            $sql .= ' and documents.branch_id = :branch_id ';
        }


        if ($search_keyword){
            $sql .= " and 
            ( 
            transfer_branch.name like :receiver_keyword or 
            bill_receives.memo_number like :memo_keyword or 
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
            $sql .= " order by bill_receives.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("bill_receives",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['confirmation'] = $item['receive_date'] == '0000-00-00' ? 0 : 1;
                $debugger->data[$index]['receive_confirmation_switch'] = 1;

            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['confirmation'] = $debugger->data['receive_date'] == '0000-00-00' ? 0 : 1;
            $debugger->data['receive_confirmation_switch'] = 1;
        }

        $debugger->status = 1;
        return $debugger;

    }


    public function get_receive_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\Receive\Model\ReceiveDocumentView());
        $sql = " left join documents on documents.document_id = bill_receives.document_id 
        left join documents as transfer_document on transfer_document.document_id = bill_receives.transfer_document_id 
        left join branches on branches.branch_id = documents.branch_id 
        left join branches as transfer_branch on transfer_branch.branch_id = transfer_document.branch_id 
        left join checked_documents on checked_documents.document_id = bill_receives.document_id 
        where bill_receives.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $transfer_document = new \App\Receive\Model\ReceiveDocumentView();

        foreach ($this->assistant->crud->retriever("bill_receives",$columns,$sql,$data) as $key => $value){
            $transfer_document->$key = $value;
        }
        $transfer_document->net_payable_amount = $this->assistant->number->amount($transfer_document->net_payable_amount);


        $transfer_document->grand_total = $this->assistant->number->amount($transfer_document->grand_total,2);
        $transfer_document->actual_total_price= $this->assistant->number->amount($transfer_document->actual_total_price,2);
        $transfer_document->total_transport_cost= $this->assistant->number->amount($transfer_document->total_transport_cost,2);
        $transfer_document->total_labor_cost= $this->assistant->number->amount($transfer_document->total_labor_cost,2);


        $transfer_document_custom_property_view = new \App\Receive\Model\ReceiveDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $bill_instance = new BillType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $transfer_item_instance = new ReceiveItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($bill_instance->options,array(
            "id" => $this->document_type_option_id /// 9 = receive
        ));

        if ($filter){
            $transfer_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($transfer_document->document_id){
            $transfer_document_custom_property_view->different_date = 0;
            $transfer_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$transfer_document->time);
            $transfer_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$transfer_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$transfer_document->time) != $this->assistant->time->text_date_time("Y-m-d",$transfer_document->issue_date)){
                $transfer_document_custom_property_view->different_date = 1;
                $transfer_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$transfer_document->time);

            }
            $transfer_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $transfer_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$transfer_document->issue_date);

            if ($transfer_document->check_status_text){
                $transfer_document->check_status_text = $string_instance->readable_text($transfer_document->check_status_text);
            }
            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $transfer_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $transfer_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);
            $transfer_document_custom_property_view->items = $transfer_item_instance->get_receive_items($document_id);
            $transfer_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($transfer_document->net_payable_amount);
            $transfer_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($transfer_document_custom_property_view->support_images){
                $transfer_document_custom_property_view->support_image_available = 1;
            }

            $transfer_document_custom_property_view->activities = $this->get_activities($document_id);

            if ($transfer_document->receive_date == "0000-00-00"){
                $transfer_document_custom_property_view->customization = 1;
            }

        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($transfer_document->receiver_id,$transfer_document->creator_id,$transfer_document->check_user_id,"",$transfer_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\Receive\Model\ReceiveDocumentView(),
            $transfer_document),
            get_object_vars($transfer_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions,
            array("total_available_action" => 0)
        );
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

    public function get_transfer_id($document_id){
        $result = $this->assistant->crud->retriever("bill_receives","transfer_document_id","where 
        document_id = :document_id ",array(
            ":document_id" => $document_id,
        ));
        return $result['transfer_document_id'] ?? '';
    }
    public function get_first_entry_date(){
        $sql = " order by issue_date asc 
         limit 1";
        $result = $this->assistant->crud->retriever("bill_receives","date(issue_date) as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $sql = "where type = :type and type_option = :type_option and active != :delete 
         order by time desc limit 1";
        $result = $this->assistant->crud->retriever("documents","date(time) as date",$sql,array(
            ":type" => $this->document_type_id,
            ":type_option" => $this->document_type_option_id,
            ":delete" => 2
        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function form_item_data_collection()
    {

        $array_instance = new ArrayAction();

        $receive_items = (new ReceiveItem($this->assistant->crud->connection))->get_receive_items($this->document_id);


//        $transfer_items = array();
//        if ($this->settings->item_warranty){
//            $transfer_items = (new TransferItem($this->assistant->crud->connection))->get_transfer_items($this->get_transfer_id($this->document_id));
//        }

        $transfer_items = (new TransferItem($this->assistant->crud->connection))->get_transfer_items($this->get_transfer_id($this->document_id));


        $item_ids = array();
        foreach ($receive_items as $item){
            $item_ids[] = $item['item_id'];
        }

        $unit_instance = new Unit($this->assistant->crud->connection);
        $units = $unit_instance->get_multiple_item_units($item_ids);

        $this->branch_item_ids = $_REQUEST['branch_item_id'];
        $receive_ids = $_REQUEST['id'];
        $warranty_serials = $_REQUEST["warranty_serial"] ?? array();



        foreach ($receive_ids as $index => $receive_id){
            $serials = $array_instance->remove_empty_elements(explode(",",$warranty_serials[$index] ?? ''));
            $quantity = $_REQUEST['quantity'][$index];
            if ($serials){
                $quantity = count($serials);
            }

            $current_item = array(
                "branch_item_id" => '',
                "branch_item_size_id" => '',
                "branch_item_inventory_type_id" => '',
                "batch" => 0,
                "warranty_serial" => 0,
                "warranty_switch" => 0,
                "warranty_serial_ids" => array(),
                "damage_warranty_serial_ids" => array(),
                "serials" => $serials,
                "expire_date" => '',
                "quantity" => $quantity,

                "combined_stock_id" => '',

                "transfer_branch_item_id" => '',
                "transfer_branch_item_size_id" => '',
                "transfer_branch_item_inventory_type_id" => '',
                "transfer_combined_stock_id" => '',
                "transfer_batch" => '',
                "transfer_warranty_serial" => '',
                "transfer_expire_date" => '',
                "row_id" => $receive_id,
                "transfer_row_id" => 0,
            );



            $receive_item = $array_instance->query_in_array($receive_items,array(
                "id" => $receive_id,
            ));


            if ($receive_item){

                $current_item['warranty_switch'] = $receive_item['warranty_switch'];
                if ($receive_item['warranty_switch'] and $this->settings->item_warranty){
                    $current_item['damage_warranty_serial_ids'] = $receive_item['transfer_serial_ids'];
                }

                $current_item['combined_stock_id'] = $receive_item['combined_stock_id'];

                $current_item['transfer_branch_item_id'] = $receive_item['transfer_branch_item_id'];
                $current_item['transfer_branch_item_size_id'] = $receive_item['transfer_branch_item_size_id'];
                $current_item['transfer_branch_item_inventory_type_id'] = $receive_item['transfer_branch_item_inventory_type_id'];
                $current_item['transfer_combined_stock_id'] = $receive_item['transfer_combined_stock_id'];
                $current_item['transfer_batch'] = $receive_item['transfer_batch'];
                $current_item['transfer_expire_date'] = $receive_item['transfer_expire_date'];
                $current_item['transfer_warranty_serial'] = $receive_item['transfer_warranty_serial'];

                $current_item['branch_item_id'] = $receive_item['branch_item_id'];
                $current_item['branch_item_size_id'] = $receive_item['branch_item_size_id'];
                $current_item['branch_item_inventory_type_id'] = $receive_item['branch_item_inventory_type_id'];
                $current_item['batch'] = $receive_item['batch'];
                $current_item['expire_date'] = $receive_item['expire_date'];
                $current_item['warranty_serial'] = $receive_item['warranty_serial'];
                $current_item['unit_id'] = $receive_item['unit_id'];
                $current_item['rate'] = $receive_item['rate'];
                $current_item['name'] = $receive_item['name'];
                $current_item['default_unit_name'] = $receive_item['default_unit_name'];
                $current_item['unit_name'] = $receive_item['unit_name'];
                $current_item['size'] = $receive_item['size'];
                $current_item['inventory_type'] = $receive_item['inventory_type'];


                $current_item['flat_quantity'] = $unit_instance->item_unit_quantity($current_item['quantity'],$current_item['unit_id'],"default",
                    $array_instance->query_in_array($units,array(
                        "item_id" => $receive_item['item_id']
                    ),true),
                    $receive_item['default_unit_id']
                );



                $current_item['flat_rate'] = $unit_instance->item_unit_quantity($receive_item['rate'],$current_item['unit_id'],"default",
                    $array_instance->query_in_array($units,array(
                        "item_id" => $receive_item['item_id']
                    ),true),
                    $receive_item['default_unit_id']
                );

                $current_item['damage_flat_quantity'] = $receive_item['flat_quantity'] - $current_item['flat_quantity'];
                $current_item['line_total'] = $current_item['quantity'] * $receive_item['rate'];
                $current_item['damage_line_total'] = $current_item['damage_flat_quantity'] * $current_item['flat_rate'];

                if ($receive_item['quantity'] < $current_item['quantity']){
                    throw new Exception(($index + 1) ." no. item not more than ".$receive_item['quantity']);
                }



                if (0 > $current_item['quantity']){
                    throw new Exception(($index + 1) ." no. item must be a positive number.");
                }

//                if ($current_item['warranty_switch'] and $this->settings->item_warranty){
////                    $transfer_item = $array_instance->query_in_array($transfer_items,array(
////                        "branch_item_id" => $current_item['transfer_branch_item_id']
////                        ,"branch_item_size_id" => $current_item['transfer_branch_item_size_id']
////                        ,"branch_item_inventory_type_id" => $current_item['transfer_branch_item_inventory_type_id']
////                        ,"batch" => $current_item['transfer_batch']
////                    ));
//                    $transfer_item = $transfer_items[$index];
//
//
//                    if (!$transfer_item){
//                        throw new Exception("Transfer item info not found of ".$current_item['name']);
//                    }
//                    $current_item['transfer_row_id'] = $transfer_item['id'];
//                }
//                else{
//
//                }

                $transfer_item = $transfer_items[$index] ?? array();

//                $this->assistant->print_array($transfer_items);
                if (!$transfer_item){
                    throw new Exception("Transfer item info not found of ".$current_item['name']);
                }
                $current_item['transfer_row_id'] = $transfer_item['id'];

            }

            $this->items[] = $current_item;







        }

        if ($this->settings->item_warranty) {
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

                        $damage_warranty_index = $array_instance->index_number_in_list($this->items[$index]['damage_warranty_serial_ids'],$warranty_serial['id']);
                        if (strlen($damage_warranty_index)){
                            unset($this->items[$index]['damage_warranty_serial_ids'][$damage_warranty_index]);
                        }

                    }

                    $this->items[$index]['damage_warranty_serial_ids'] = array_values($this->items[$index]['damage_warranty_serial_ids']);
                }
            }
        }

        if ($array_instance->query_in_array($this->items,array(
            "damage_flat_quantity" => 0
            ),false,">")
        ){
            $this->delivery_status = 2;
        }
        else{
            $this->delivery_status = 1;
        }

    }

    public function form_data_collection()
    {
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->receive_date = date("Y-m-d");

        $transfer_instance = new Transfer($this->assistant->crud->connection);
        $transfer_instance->update_properties_by_receive_id($this->document_id);
        $this->transfer_document_id = $transfer_instance->document_id;
        $this->transfer_branch_id = $transfer_instance->branch_id;
        if ($transfer_instance->confirmation){
            throw new Exception("Already confirmed");
        }


    }

    public function update_items(){

        $transfer_item_instance = new TransferItem($this->assistant->crud->connection);
        $receive_item_instance = new ReceiveItem($this->assistant->crud->connection);
        $receive_item_warranty_instance = new ReceiveItemWarrantySerial($this->assistant->crud->connection);
        $transfer_item_warranty_instance = new TransferItemWarrantySerial($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $receive_item_instance->update_delivered_quantity($item['flat_quantity'],$this->document_id
                ,$item['branch_item_id']
                ,$item['branch_item_size_id']
                ,$item['branch_item_inventory_type_id']
                ,$item['batch']
                ,$item['warranty_serial']
                ,$item['row_id']
            );
            if ($item['warranty_serial_ids']){
                foreach ($item['warranty_serial_ids'] as $id){
                    $receive_item_warranty_instance->item_adjusted($item['row_id'],$id);
                    $transfer_item_warranty_instance->item_adjusted($item['transfer_row_id'],$id);
                }

            }

            $transfer_item_instance->update_delivered_quantity($item['flat_quantity'],$this->transfer_document_id
                ,$item['transfer_branch_item_id']
                ,$item['transfer_branch_item_size_id']
                ,$item['transfer_branch_item_inventory_type_id']
                ,$item['transfer_batch']
                ,$item['warranty_serial']
                ,$item['transfer_row_id']
            );

        }
    }


    public function generate_transfer_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->transfer_document_id,$setting_instance->business_type_id,$this->transfer_branch_id,$this->transfer_document_type_option_id);

        foreach ($this->items as $item){
            if ($item['damage_line_total']){
                $advance_sources = array();
                // item account entry
                $description = $item['name'];
                if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                    $advance_sources[] = $item['transfer_combined_stock_id'];
                    $description .= ' - '.$item['size'];
                    $description .= " - ".$item['inventory_type'];
                }
                elseif ($this->settings->item_additional_fields['size']['active']){
                    $advance_sources[] = $item['transfer_branch_item_size_id'];
                    $description .= ' - '.$item['size'];
                }

                elseif ($this->manufacture){
                    $advance_sources[] = $item['transfer_branch_item_inventory_type_id'];
                    $description .= " - ".$item['inventory_type'];
                }

                $accounts_manager_instance->add_registry(35,$this->receiver_id,$item['transfer_branch_item_id'],$this->assistant->number->negative_number($item['damage_line_total']),"Transfer damage item ".$description,join(',',$advance_sources),"",$item['damage_flat_quantity']);

            }

        }

        return $accounts_manager_instance->execute();
    }
    public function generate_receive_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        foreach ($this->items as $item){
            $advance_sources = array();
            // item account entry
            $description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
                $description .= ' - '.$item['size'];
                $description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $advance_sources[] = $item['branch_item_size_id'];
                $description .= ' - '.$item['size'];
            }

            elseif ($this->manufacture){
                $advance_sources[] = $item['branch_item_inventory_type_id'];
                $description .= " - ".$item['inventory_type'];
            }

            $accounts_manager_instance->add_registry(39,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Transfer receive item ".$description,join(',',$advance_sources),"",$item['flat_quantity']);

        }


        return $accounts_manager_instance->execute();
    }



    public function generate_transfer_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->transfer_document_id,$setting_instance->stock_business_type_id,$this->transfer_branch_id,$this->transfer_document_type_option_id);
        foreach ($this->items as $item){
            if ($item['damage_flat_quantity']){
                $advance_sources = array();
                // item stock account entry
                $description = $item['name'];
                if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                    $advance_sources[] = $item['transfer_combined_stock_id'];
                    $description .= ' - '.$item['size'];
                    $description .= " - ".$item['inventory_type'];
                }
                elseif ($this->settings->item_additional_fields['size']['active']){
                    $advance_sources[] = $item['transfer_branch_item_size_id'];
                    $description .= ' - '.$item['size'];
                }

                elseif ($this->manufacture){
                    $advance_sources[] = $item['transfer_branch_item_inventory_type_id'];
                    $description .= " - ".$item['inventory_type'];
                }

                if ($item['damage_warranty_serial_ids']) {
                    foreach ($item['damage_warranty_serial_ids'] as $warranty_serial_id) {
                        $accounts_manager_instance->add_registry(36,'',$item['transfer_branch_item_id'],$this->assistant->number->negative_number(1),"Transfer damage item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,"",$item['transfer_expire_date'],$item['transfer_batch'],$warranty_serial_id);

                    }
                }
                else{
                    $accounts_manager_instance->add_registry(36,'',$item['transfer_branch_item_id'],$this->assistant->number->negative_number($item['damage_flat_quantity']),"Transfer damage item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,"",$item['transfer_expire_date'],$item['transfer_batch'],$item['transfer_warranty_serial']);

                }

            }

        }

        return $accounts_manager_instance->execute();
    }

    public function generate_receive_stock_accounts(){

        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        foreach ($this->items as $item){
            $advance_sources = array();
            // item stock account entry
            $description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
                $description .= ' - '.$item['size'];
                $description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $advance_sources[] = $item['branch_item_size_id'];
                $description .= ' - '.$item['size'];
            }

            elseif ($this->manufacture){
                $advance_sources[] = $item['branch_item_inventory_type_id'];
                $description .= " - ".$item['inventory_type'];
            }

            if ($item['warranty_serial_ids']) {
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id) {
                    $accounts_manager_instance->add_registry(40,'',$item['branch_item_id'],1,"Receive item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,'',$item['expire_date'],$item['batch'],$warranty_serial_id);

                }
            }
            else{
                $accounts_manager_instance->add_registry(40,'',$item['branch_item_id'],$item['flat_quantity'],"Receive item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,'',$item['expire_date'],$item['batch'],$item['warranty_serial']);

            }


        }

        return $accounts_manager_instance->execute();
    }



    public function transfer_confirmation(){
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

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;
                $this->update_items();

                /// confirmation status update of transfer document
                (new Transfer($this->assistant->crud->connection))->update_fields($this->transfer_document_id,array(
                    "confirmation" => 1,
                    "delivery_status" => $this->delivery_status
                ));

                /// receive date update
                $this->update_fields($this->document_id,array(
                    "receive_date" => date("Y-m-d")
                ));

                /// save financial accounts entries
                $generate_accounts = $this->generate_transfer_financial_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }
                /// save stock accounts entries
                $generate_accounts = $this->generate_transfer_stock_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                /// save receive financial accounts entries
                $generate_accounts = $this->generate_receive_financial_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                /// save receive stock accounts entries
                $generate_accounts = $this->generate_receive_stock_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                $this->save_activity($this->document_id,"receive");

                $debugger_instance->add_property("document_id",$this->document_id);
                $debugger_instance->add_property("receive_status",1);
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

        return $debugger_instance;
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            //// transfer items
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",

            'quantity' => 'array|required',
            "quantity.*" => "required",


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


    public function update_fields($document_id,$updates){

        return $this->assistant->crud->modifier("bill_receives","where 
        document_id = :document_id 
        
         ",array(
            "updates" => $updates,
            "condition_data" => array(
                ":document_id" => $document_id,
            )

        ));
    }



}