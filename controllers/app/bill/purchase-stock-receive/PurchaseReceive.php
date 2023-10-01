<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 1:10 AM
 */

class PurchaseReceive
{
    public $model;
    public $assistant;


    use \App\PurchaseReceive\Model\PurchaseReceiveTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 57;
    public $document_type_id = 2;
    public $document_id = '';
    public $document_id_of = '';
    public $branch_id = "";
    public $receiver_id = "";
    public $table_name = "bill_purchase_receives";

    public $items = array();
    public $branch_items = array();
    public $items_units = array();
    public $item_ids = array();
    public $branch_item_ids = array();
    public $purchase_info;
    public $purchase_document_info;
    public $settings;
    public $manufacture = 0;

    public function __construct($connection = null,$document_id=null,$items=array())
    {
        $this->model = new App\PurchaseReceive\Model\PurchaseReceive();
        $this->assistant = new CommonAssistant($connection);

        if ($document_id and $items){
            $this->document_id_of = $document_id;
            $this->items = $items;
            $this->purchase_info = new Purchase($this->assistant->crud->connection);
            $this->purchase_info->update_properties($document_id);
            $this->batch = $this->purchase_info->batch;

            $this->purchase_document_info = new Document($this->assistant->crud->connection);
            $this->purchase_document_info->update_properties($document_id);
        }

        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReceive\Model\PurchaseReceiveView());
        $sql = "
        where bill_purchase_receives.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_purchase_receives",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReceive\Model\PurchaseReceiveBasicView());
        $sql = "left join documents on documents.document_id = bill_purchase_receives.document_id 
        left join bill_purchases on bill_purchases.document_id = bill_purchase_receives.document_id_of 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        left join profiles as vendor_profile on vendor_profile.user_id = documents.receiver_id 
        where documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and bill_purchase_receives.document_id = :document_id ';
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
            vendor_profile.mobile like :vendor_mobile_keyword or 
            documents.member_id like :member_keyword or 
            
            bill_purchases.memo_number like :memo_keyword or 
            bill_purchases.lc_number like :lc_number_keyword or 
            bill_purchases.ind_number like :ind_number_keyword or 
            
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":vendor_keyword" => "%$search_keyword%",
                ":vendor_mobile_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":lc_number_keyword" => "%$search_keyword%",
                ":ind_number_keyword" => "%$search_keyword%",
            ));
        }

        if ($limit and !$document_id){
            $sql .= " order by bill_purchase_receives.id desc limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("bill_purchase_receives",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['document_check_switch'] = 1;
                $debugger->data[$index]['payment_status_switch'] = 0;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
            $debugger->data['payment_status_switch'] = 0;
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


    public function get_receive_basic_records($purchase_document_id,$without_delete=true){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReceive\Model\PurchaseReceiveDeleteView());
        $sql = " left join documents on documents.document_id = bill_purchase_receives.document_id 
        where bill_purchase_receives.document_id_of = :purchase_document_id ";
        $data = array(
            ":purchase_document_id" => $purchase_document_id,
        );

        if ($without_delete){
            $sql .= " and documents.active != :delete ";
            $data[':delete'] = 2;
        }
        return $this->assistant->crud->retriever("bill_purchase_receives",$columns,$sql,$data,true);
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

    public function get_receive_document($document_id){

        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReceive\Model\PurchaseReceiveDocumentView());
        $sql = " left join documents on documents.document_id = bill_purchase_receives.document_id 
        left join item_batches on item_batches.id = bill_purchase_receives.batch 
        left join checked_documents on checked_documents.document_id = bill_purchase_receives.document_id 
        left join documents as purchase_document on bill_purchase_receives.document_id_of = purchase_document.document_id 
        where bill_purchase_receives.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $return_document = new \App\PurchaseReceive\Model\PurchaseReceiveDocumentView();


        foreach ($this->assistant->crud->retriever("bill_purchase_receives",$columns,$sql,$data) as $key => $value){
            $return_document->$key = $value;
        }


        $return_document_custom_property_view = new \App\PurchaseReceive\Model\PurchaseReceiveCustomPropertyView();
        $array_instance = new ArrayAction();
        $invoice_instance = new BillType();
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $return_item_instance = new PurchaseReceiveItem($this->assistant->crud->connection);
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

            $return_document_custom_property_view->items = $return_item_instance->get_receive_items($document_id);

            $return_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($return_document_custom_property_view->support_images){
                $return_document_custom_property_view->support_image_available = 1;
            }
            $return_document_custom_property_view->payment_amount = $return_document->net_payable_amount - $return_document->total_paid_amount;
            $return_document_custom_property_view->payment_switch = 1;
            if ($return_document_custom_property_view->payment_amount <= 0){
                $return_document_custom_property_view->payment_switch = 0;
            }

            if ($this->assistant->client->logged_user_type() != "vendor"){
                $return_document_custom_property_view->activities = $this->get_activities($document_id);
            }

            $return_document_custom_property_view->payments = (new Payment($this->assistant->crud->connection))->get_payment_records($document_id);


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

        return array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseReceive\Model\PurchaseReceiveDocumentView(),$return_document),
            get_object_vars($return_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions);


    }


    public function create(){
        //save return
        $this->assistant->crud->creator("bill_purchase_receives",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_collection(){
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? $this->branch_item_ids;
        $this->policy_reduce = $_REQUEST['policy_reduce'] ?? $this->policy_reduce;
        $this->policy_reduce = empty($this->policy_reduce) ? 0 : $this->policy_reduce;
        $this->receiver_id = $this->purchase_document_info->receiver_id;
        if (!$this->issue_date){
            $this->issue_date = date("Y-m-d");
        }
        return true;
    }

    public function line_calculation($item){
        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $number_action = new NumberAction();
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "quantity" => 0,
            "flat_quantity" => 0,
            "flat_rate" => 0,
            "grand_total" => 0,
            "name" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];
        $line_total_data['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
            $array_instance->query_in_array($this->items_units,array(
                "item_id" => $item['item_id']
            ),true),
            $item['default_unit_id']
        );

        $line_total_data['flat_rate'] = $unit_instance->item_unit_price($item['rate'],$item['unit_id'],"default",
            $array_instance->query_in_array($this->items_units,array(
                "item_id" => $item['item_id']
            ),true),
            $item['default_unit_id']
        );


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
            $this->items[$index]['flat_quantity'] = $line_calculation['flat_quantity'];
            $this->items[$index]['flat_rate'] = $line_calculation['flat_rate'];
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

    public function items_data_prepare(){

        $unit_instance = new Unit($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $this->item_ids[] = $item['item_id'];
        }

        $this->items_units = $unit_instance->get_multiple_item_units($this->item_ids);
    }


    public function save_receive_items(){
        $purchase_receive_item_instance = new PurchaseReceiveItem($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_receive_item_instance_warranty_serial = new PurchaseReceiveItemWarrantySerial($this->assistant->crud->connection);
        $purchase_item_instance_warranty_serial = new PurchaseItemWarrantySerial($this->assistant->crud->connection);

        foreach ($this->items as $item){
            $purchase_receive_item_instance->branch_item_id = $item['branch_item_id'];
            $purchase_receive_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $purchase_receive_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $purchase_receive_item_instance->combined_stock_id = $item['combined_stock_id'];
            $purchase_receive_item_instance->document_id = $this->document_id;
            $purchase_receive_item_instance->rate = $item['rate'];
            $purchase_receive_item_instance->quantity = $item['quantity'];
            $purchase_receive_item_instance->flat_quantity = $item['flat_quantity'];
            $purchase_receive_item_instance->unit_id = $item['unit_id'];
            $purchase_receive_item_instance->line_total = $item['line_total'];
            $purchase_receive_item_instance->remark = $item['remark'];
            $purchase_receive_item_instance->expire_date = $item['expire_date'];
            $purchase_receive_item_instance->shipment_item_row_id = $item['shipment_item_row_id'];
            $purchase_receive_item_instance->batch = $this->batch;
            $purchase_receive_item_instance->create();

            $purchase_receive_item_instance->id = $this->assistant->crud->last_insert_id();

            if ($this->settings->item_warranty){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $purchase_receive_item_instance_warranty_serial->warranty_serial = $warranty_serial_id;
                    $purchase_receive_item_instance_warranty_serial->document_item_row_id = $purchase_receive_item_instance->id;
                    $purchase_receive_item_instance_warranty_serial->create();

                    /// serial wise return adjusted updated
                    $purchase_item_instance_warranty_serial->item_adjusted($item['row_id'],$warranty_serial_id);

                }

            }

            /// return quantity increment in purchase items
            $purchase_item_instance->item_receive_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$this->document_id_of,$item['warranty_serial']);
        }
    }

    public function generate_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->purchase_document_info->branch_id,$this->document_type_option_id);
        $connector_ids = explode(",",(new Coordinator($this->assistant->crud->connection))->get_coordinator_ids($this->document_id_of));

        foreach ($this->items as $item){
            $advance_sources = array();

            //item amount account entry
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

            //inventory value
            $accounts_manager_instance->add_registry(134,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Purchase Return item ".$description,join(',',$advance_sources),join(",",$connector_ids));
        }
        return $accounts_manager_instance->execute();
    }

    public function generate_stock_accounts(){
        $connector_ids = explode(",",(new Coordinator($this->assistant->crud->connection))->get_coordinator_ids($this->document_id_of));

        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->purchase_document_info->branch_id,$this->document_type_option_id);

        foreach ($this->items as $item){
            $advance_sources = array();
            /// stock item account entry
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
                    $accounts_manager_instance->add_registry(133,$this->receiver_id,$item['branch_item_id'],1,"Purchase receive item ".$description,join(',',$advance_sources),join(",",$connector_ids),$item['flat_rate'],0,"",$item['expire_date'],$this->batch,$warranty_serial_id);

                }
            }
            else{
                $accounts_manager_instance->add_registry(133,$this->receiver_id,$item['branch_item_id'],$item['flat_quantity'],"Purchase receive item ".$description,join(',',$advance_sources),join(",",$connector_ids),$item['flat_rate'],0,"",$item['expire_date'],$this->batch,$item['warranty_serial']);

            }

        }

        return $accounts_manager_instance->execute();
    }

    public function add(){
        $debugger_instance = new Debugger();

        try{

            $this->form_data_collection();
            $this->items_data_prepare();
            $this->calculation();

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;


                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->purchase_document_info->branch_id,$this->receiver_id);
                $this->document_id = $document_info->document_id;

                if ($this->settings->item_additional_fields['batch']['active']){
                    $this->batch = (new ItemBatch($this->assistant->crud->connection))->get_next_batch($this->document_type_id,$this->document_type_option_id);

                }

                /// save return information
                $this->create();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                //save return items information
                $this->save_receive_items();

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

                $sale_instance = new Purchase($this->assistant->crud->connection);

                $debugger_instance->add_property('delivery_status',$sale_instance->assign_delivered_status($this->document_id_of));
                $this->settings->update_lc_shipment_property();
                if ($this->settings->lc_shipment and $debugger_instance->delivery_status == 1){
                    $sale_instance->update_properties($this->document_id_of);
                    if($sale_instance->drop_shipping_sale_id){
                        (new LCShipment($this->assistant->crud->connection))->update_fields($sale_instance->drop_shipping_sale_id,array(
                            "status_text" => "Completed"
                        ));
                    }


                }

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
        return $this->assistant->crud->modifier("bill_purchase_receives","where document_id = :document_id",array(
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

                /// update bill purchase information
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
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function decrement_receive_items($document_id){
        $return_item_instance = new PurchaseReceiveItem($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_item_warranty_instance =new PurchaseItemWarrantySerial($this->assistant->crud->connection);
        $return_items = $return_item_instance->get_receive_items($document_id);
        $purchase_document_ids = array();
        foreach ($return_items as $item){
            $item['flat_quantity'] = $this->assistant->number->negative_number($item['flat_quantity']);
            $purchase_item_instance->item_receive_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$this->document_id_of,$item['warranty_serial']);
            $this->branch_item_ids[] = $item['branch_item_id'];
            $purchase_document_ids[] = $item['purchase_document_id'];

            if ($this->settings->item_warranty and $item['warranty_switch']){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $purchase_item = $purchase_item_instance->get_purchase_item($item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$this->document_id_of);
                    if (!$purchase_item){
                        throw new Exception("Purchase item not found of ".$item['name']);
                    }
                    $purchase_item_warranty_instance->item_adjusted($purchase_item['id'],$warranty_serial_id,0);
                }
            }

        }

        $purchase_document_ids = array_unique($purchase_document_ids);
        if ($purchase_document_ids){
            $purchase_instance = new Purchase($this->assistant->crud->connection);
            foreach ($purchase_document_ids as $purchase_document_id){
                $purchase_instance->assign_delivered_status($purchase_document_id);
            }
        }

    }

    public function is_delete_possible(){

        $purchase_items = (new PurchaseItem($this->assistant->crud->connection))->get_purchase_items($this->document_id_of);
        $total_delivered = 0;
        $total_returned = 0;

        foreach ($purchase_items as $item){
            $total_delivered += $item['delivered_quantity'];
            $total_returned += $item['return_quantity'];
        }

        if ($total_delivered < $total_returned){
            throw new Exception("Delete not possible because return exist! ");
        }
    }

    public function delete($document_id){
        $debugger = new Debugger();
        $this->update_properties($document_id);
        try{
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);

                $document_instance->update_properties($document_id);



                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $document_instance->delete($document_id);

                    $this->decrement_receive_items($document_id);


                    $this->save_activity($document_id,"delete");
                }
                $this->is_delete_possible();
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
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }


    public function paid_amount_increment($amount,$document_id){
        return $this->assistant->crud->modifier("bill_purchase_receives","total_paid_amount = total_paid_amount + :amount where document_id = :document_id",array(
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
        return $this->assistant->crud->modifier("bill_purchase_receives","where document_id = :document_id",array(
            "updates" => array(
                "bank_reconciliation" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }



}