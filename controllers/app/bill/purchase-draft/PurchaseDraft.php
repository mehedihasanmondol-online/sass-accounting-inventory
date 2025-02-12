<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/21/2021
 * Time: 11:31 AM
 */

class PurchaseDraft extends Purchase
{
    public $model;
    public $assistant;

    use \App\Purchase\Model\PurchaseTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 6;
    public $document_type_id = 2;
    public $Purchase_document_id = "";
    public $branch_id = "";
    public $receiver_id = "";
    public $table_name = "bill_draft_purchases";


    public function __construct($connection = null,$document_type_option_id = null)
    {
        parent::__construct($connection);
        if ($document_type_option_id){
            $this->document_type_option_id = $document_type_option_id;

        }
        $this->model = new App\PurchaseDraft\Model\PurchaseDraft();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseDraft\Model\PurchaseDraftView());
        $sql = "left join item_batches on item_batches.id = bill_draft_purchases.batch 
        where bill_draft_purchases.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_draft_purchases",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        return true;

    }

    public function get_list($requirement=array(),$limit=0,$skip=0,$pos=false){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseDraft\Model\PurchaseDraftBasicView());
        $sql = "left join documents on documents.document_id = bill_draft_purchases.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        left join profiles as customer_profile on customer_profile.user_id = documents.receiver_id 
        where documents.active != :delete and documents.type_option = :document_type_option  ";
        $data = array(
            ":delete" => 2,
            ":document_type_option" => $this->document_type_option_id
        );
        if ($document_id){
            $sql .= ' and bill_draft_purchases.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }
        if (!$document_id){
            $sql .= '  and documents.branch_id = :branch_id ';
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
        }

        if ($search_keyword){
            $sql .= " and 
            ( 
            
            customer_profile.name like :customer_keyword or 
            bill_draft_purchases.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":customer_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }

        if ($limit and !$document_id){
            $sql .= " order by bill_draft_purchases.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("bill_draft_purchases",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                if ($this->document_type_option_id == 72){
                $debugger->data[$index]['document_check_switch'] = 1;

                }
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
            }
        }
        elseif($debugger->data){
            if ($this->document_type_option_id == 72) {
                $debugger->data['document_check_switch'] = 1;
            }
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
        }

        $debugger->status = 1;
        return $debugger;

    }
    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }
    public function get_draft_document($document_id){


        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseDraft\Model\PurchaseDraftDocumentView());
        $sql = " left join documents on documents.document_id = bill_draft_purchases.document_id 
        left join checked_documents on checked_documents.document_id = bill_draft_purchases.document_id 
       
        where bill_draft_purchases.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $draft_document = new \App\PurchaseDraft\Model\PurchaseDraftDocumentView();

        foreach ($this->assistant->crud->retriever("bill_draft_purchases",$columns,$sql,$data) as $key => $value){
            $draft_document->$key = $value;
        }

        $draft_document->lc_date = $draft_document->lc_date == "0000-00-00" ? '' : $draft_document->lc_date;
        $draft_document->ind_date = $draft_document->ind_date == "0000-00-00" ? '' : $draft_document->ind_date;


        $draft_document_custom_property_view = new \App\PurchaseDraft\Model\PurchaseDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $number_instance = $this->assistant->number;
        $string_instance = new StringAction();
        $invoice_instance = new BillType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $draft_item_instance = new PurchaseDraftItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => $this->document_type_option_id
        ));

        if ($filter){
            $draft_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($draft_document->document_id){
            $draft_document_custom_property_view->items = $draft_item_instance->get_draft_purchase_items($document_id);
            
            $draft_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id);

            $draft_document_custom_property_view->different_date = 0;
            $draft_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$draft_document->time);
            $draft_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$draft_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$draft_document->time) != $this->assistant->time->text_date_time("Y-m-d",$draft_document->issue_date)){
                $draft_document_custom_property_view->different_date = 1;
                $draft_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$draft_document->time);

            }
            $draft_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $draft_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$draft_document->issue_date);
            $draft_document_custom_property_view->due_date_string = $this->assistant->time->text_date_time(TIME_FORMAT,$draft_document->due_date." 00:00:00");

//            if ($draft_document->check_status_text){
//                $draft_document->check_status_text = $string_instance->readable_text($draft_document->check_status_text);
//            }
            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $draft_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $draft_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);

            $draft_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($draft_document->net_payable_amount);
            $draft_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($draft_document_custom_property_view->support_images){
                $draft_document_custom_property_view->support_image_available = 1;
            }


            if ($this->assistant->client->logged_user_type() != "vendor" and $this->assistant->client->logged_user_id()){
                $draft_document_custom_property_view->activities = $this->get_activities($document_id);
            }

            $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


            if (!$this->settings->sale_sticker_print ){
                $document_action_permissions['sticker_print'] = 0;
            }
            else if (!$this->assistant->client->logged_user_id() ){
                $document_action_permissions['sticker_print'] = 0;
            }

            

//            foreach ($document_action_permissions as $action => $value){
//                $document_action_instance->$action = $value;
//            }
//

        
            $draft_document->total_labor_cost = $this->assistant->number->amount($draft_document->total_labor_cost,2);
            $draft_document->total_transport_cost = $this->assistant->number->amount($draft_document->total_transport_cost,2);
            $draft_document->exchange_rate = $this->assistant->number->amount($draft_document->exchange_rate,2);
            $draft_document->discount = $this->assistant->number->amount($draft_document->discount,2);
            $draft_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);

            if ($draft_document_custom_property_view->support_images){
                $draft_document_custom_property_view->support_image_available = 1;
            }
            $draft_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$draft_document->issue_date);


        }
        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);

        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();

        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        if($this->document_type_option_id == 72)//requisition
        {
            if((new DocumentApprover($this->assistant->crud->connection))->is_approver_exist($document_id,$this->assistant->client->logged_user_id())){
                $document_action_permissions['confirm'] = 0;

            }
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($draft_document->receiver_id,$draft_document->creator_id,$draft_document->check_user_id,"",$draft_document->branch_id);



        $extra_fields = array(
            "ctn_number" => "",
            "shipping_mark" => "",
            "weight" => "",
            "cmb" => "",
            "tracking_number" => "",
        );
        if ($this->settings->purchase_tracking_report or $this->settings->drop_shipping){
            $extra_fields = array_merge($extra_fields,(new PurchaseDraftCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($document_id));
        }

        if ($this->settings->drop_shipping){
            $extra_fields['cnf_cost'] = $this->assistant->number->amount($extra_fields['cnf_cost'], 2);
            $extra_fields['customs_duty_cost'] = $this->assistant->number->amount($extra_fields['customs_duty_cost'], 2);
            $extra_fields['air_freight_cost'] = $this->assistant->number->amount($extra_fields['air_freight_cost'], 2);
            $extra_fields['lc_charge'] = $this->assistant->number->amount($extra_fields['lc_charge'], 2);
            $extra_fields['lc_value'] = $this->assistant->number->amount($extra_fields['lc_value'], 2);
            $extra_fields['international_transport_cost'] = $this->assistant->number->amount($extra_fields['international_transport_cost'], 2);
            $extra_fields['international_warehouse_cost'] = $this->assistant->number->amount($extra_fields['international_warehouse_cost'], 2);
            $extra_fields['local_transport_cost'] = $this->assistant->number->amount($extra_fields['local_transport_cost'], 2);
            $extra_fields['local_office_cost'] = $this->assistant->number->amount($extra_fields['local_office_cost'], 2);
            $extra_fields['local_labor_cost'] = $this->assistant->number->amount($extra_fields['local_labor_cost'], 2);
            $extra_fields['other_cost'] = $this->assistant->number->amount($extra_fields['other_cost'], 2);

        }

        $extra_fields = array_merge($extra_fields, array(
            "approver_1_user_name" => "",
            "approver_1_user_signature_switch" => 0,
            "approver_1_user_signature" => "",
            
            "approver_2_user_name" => "",
            "approver_2_user_signature_switch" => 0,
            "approver_2_user_signature" => "",
            
        ));
        if($this->document_type_option_id == 72)//requisition
        {
            foreach((new DocumentApprover($this->assistant->crud->connection))->get_approvers($document_id) as $ind => $user){
                $extra_fields['approver_'.$ind.'_user_name'] = $user['user_name'];
                $extra_fields['approver_'.$ind.'_user_signature'] = $user['user_signature'];
                $extra_fields['approver_'.$ind.'_user_signature_switch'] = $user['user_signature_switch'];
            }
        }

        return array_merge(
            $this->assistant->crud->object_vars_by_model(new \App\PurchaseDraft\Model\PurchaseDraftDocumentView(),$draft_document)
            ,get_object_vars($draft_document_custom_property_view)
            ,$document_action_instance->get_action_data()
            , $document_action_permissions
            ,$maintainer_info
            ,$extra_fields);


    }

    public function save_draft_items(){
        $draft_item_instance = new PurchaseDraftItem($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $draft_item_instance->branch_item_id = $item['branch_item_id'];
            $draft_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $draft_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $draft_item_instance->combined_stock_id = $item['combined_stock_id'];
            $draft_item_instance->quantity = $item['quantity'];
            $draft_item_instance->flat_quantity = $item['flat_quantity'];
            $draft_item_instance->rate = $item['rate'];
            $draft_item_instance->line_total = $item['line_total'];
            $draft_item_instance->grand_line_total = $item['grand_total'];
            $draft_item_instance->unit_id = $item['unit_id'];
            $draft_item_instance->document_id = $this->document_id;
            $draft_item_instance->vat_type = 'flat';
            $draft_item_instance->vat = $item['vat'];
            $draft_item_instance->expire_date = $item['expire_date'];

            $draft_item_instance->create();
        }
        return true;
    }


    public function create(){
        //save  draft
        $this->assistant->crud->creator("bill_draft_purchases",$this->assistant->crud->prepare_insert_data($this->model,$this));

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

                if ($this->settings->item_additional_fields['batch']['active']){
                    $this->batch = (new ItemBatch($this->assistant->crud->connection))->get_next_batch($this->document_type_id,$this->document_type_option_id);
                }

                /// save invoice draft information
                $this->create();

                //save draft items information
                $this->save_draft_items();


                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }
                // save coordinators record
                $this->save_coordinators();

                $this->save_activity($this->document_id,"add");
                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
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

    public function delete($document_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->delete($document_id);
                $this->save_activity($document_id,"delete");
                $transaction->status = 1;

                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);



            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }
}