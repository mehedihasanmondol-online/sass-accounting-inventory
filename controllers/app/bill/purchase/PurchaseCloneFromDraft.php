<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:37 AM
 */

class PurchaseCloneFromDraft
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
    public $status = "";
    public $table_name = "bill_purchases";


    public function __construct($connection = null)
    {
        $this->model = new App\PurchaseDraft\Model\PurchaseDraft();
        $this->assistant = new CommonAssistant($connection);

    }


    
    public function create(){
        //save undelivered draft
        $this->assistant->crud->creator("bill_purchases",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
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

    public function form_data_collection(){
        $this->Purchase_document_id = $_REQUEST['document_id'] ?? $this->Purchase_document_id;
        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_properties($this->Purchase_document_id);
        $this->receiver_id = $document_instance->receiver_id;
        $this->branch_id = $document_instance->branch_id;
        $this->status = $_REQUEST['status'] ?? 0;

        return true;
    }


    public function copy_Purchase_table(){
        $Purchase_instance = new PurchaseDraft($this->assistant->crud->connection);
        $Purchase_instance->update_properties($this->Purchase_document_id);


        foreach (get_object_vars(new \App\PurchaseDraft\Model\PurchaseDraftCopyView()) as $key => $value){
            if ($value){
                $this->$key = $Purchase_instance->$key;
            }
        }

        $this->note .= " From requisition ";
        $this->create();

    }
    
    public function copy_Purchase_custom_field_table(){
        $Purchase_instance = new PurchaseDraftCustomField($this->assistant->crud->connection);
        $Purchase_draft_instance = new PurchaseCustomField($this->assistant->crud->connection);
        $Purchase_instance->update_properties($this->Purchase_document_id);
        foreach (get_object_vars(new \App\PurchaseDraftCustomField\Model\PurchaseDraftCustomFieldCopyView()) as $key => $value){
            if ($value){
                $Purchase_draft_instance->$key = $Purchase_instance->$key;
            }
        }
        $Purchase_draft_instance->document_id = $this->document_id;

        if ($Purchase_instance->assigned){
            $Purchase_draft_instance->create();
        }


    }
    


    public function copy_purchase_items_table(){
        $purchase_draft_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseDraftItem($this->assistant->crud->connection);
        $purchase_item_warranty_serial_instance = new PurchaseItemWarrantySerial($this->assistant->crud->connection);
        $Purchase_items = $purchase_item_instance->get_copy_purchase_draft_items($this->Purchase_document_id);


        foreach ($Purchase_items as $item){
            foreach (get_object_vars(new \App\PurchaseDraftItem\Model\PurchaseDraftCopyItemView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $purchase_draft_item_instance->$key = $item[$key];

                }
            }


            $serials = array();
            foreach ($purchase_item_warranty_serial_instance->get_purchase_item_warranty_serials($purchase_draft_item_instance->id) as $item_warranty_serial){
                $serials[] = $item_warranty_serial['warranty_serial_name'];
            }

            $purchase_draft_item_instance->warranty_serial = join(",",$serials);

            $purchase_draft_item_instance->document_id = $this->document_id;
            $purchase_draft_item_instance->create();
        }

    }

    public function copy_coordinator_table(){
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $coordinators = $coordinator_instance->get_coordinators($this->Purchase_document_id);

        $coordinator_instance->document_id = $this->document_id;
        foreach ($coordinators as $item){
            foreach (get_object_vars(new \App\Coordinator\Model\CoordinatorView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $coordinator_instance->$key = $item[$key];
                }
            }
            $coordinator_instance->create();
        }

    }
    public function copy_activity_table(){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $activitys = $activity_instance->get_raw_activities($this->Purchase_document_id);


        foreach ($activitys as $item){
            foreach (get_object_vars(new \Record\Activity\Model\ActivityView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $activity_instance->$key = $item[$key];
                }
            }
            $activity_instance->affected_id = $this->document_id;
            // $activity_instance->user_id = $this->assistant->client->logged_user_id();
            $activity_instance->table_name = "bill_purchases";
            // $activity_instance->device = $this->assistant->client->logged_user_device();

            $activity_instance->create();
        }

    }


    public function copy_support_image_table(){
        $file_instance = new FileAction();
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $support_images = $support_image_instance->get_images($this->Purchase_document_id);

        $support_image_instance->support_id = $this->document_id;
        $support_image_instance->active = 1;
        $support_image_instance->time = $this->assistant->time->current_time_stamp();
        foreach ($support_images as $item){
            foreach (get_object_vars(new \Record\SupportImage\Model\SupportImageView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $support_image_instance->$key = $item[$key];
                }
            }
            $support_image_instance->create();
        }

    }

    public function approved_conversion_form_data_prepare(){
        $Purchase_instance = new PurchaseDraft($this->assistant->crud->connection);
        $Purchase_instance->update_properties($this->Purchase_document_id);
      

        $_REQUEST['issue_date'] = $this->assistant->time->text_date_time("Y-m-d",$Purchase_instance->issue_date);
     
        $_REQUEST['receiver_id'] = $this->receiver_id;
        $_REQUEST['type_option'] = 'purchase';
        $_REQUEST['document_type'] = 'bill';
        $_REQUEST['due_day'] = $Purchase_instance->due_day;
        $_REQUEST['discount'] = $Purchase_instance->discount;
        $_REQUEST['discount_type'] = $Purchase_instance->discount_type;
        $_REQUEST['transport_cost'] = $Purchase_instance->total_transport_cost;
        $_REQUEST['labor_cost'] = $Purchase_instance->total_labor_cost;
        $_REQUEST['memo_number'] = $Purchase_instance->memo_number;
        $_REQUEST['note'] = $Purchase_instance->note .= " From requisition ";


        $purchase_item_instance = new PurchaseDraftItem($this->assistant->crud->connection);
        $Purchase_items = $purchase_item_instance->get_copy_purchase_draft_items($this->Purchase_document_id);

        foreach($Purchase_items as $item){
            $_REQUEST['branch_item_id'][] = $item['branch_item_id'];
            $_REQUEST['rate'][] = $item['rate'];
            $_REQUEST['quantity'][] = $item['quantity'];
            $_REQUEST['item_unit'][] = $item['unit_id'];
            $_REQUEST['item_size'][] = $item['branch_item_size_id'];
            $_REQUEST['item_inventory_type'][] = $item['branch_item_inventory_type_id'];
            $_REQUEST['expire_date'][] = $item['expire_date'];
        }

        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $coordinators = $coordinator_instance->get_coordinators($this->Purchase_document_id);
        foreach($coordinators as $item){
            $_REQUEST['coordinator'][] = $item['coordinator'];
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

            





            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $document_deleteable = 0;
                if ($this->status){
                    $full_approved = 0;
                    $document_approver = new DocumentApprover();
                    $before_approved_records = ($document_approver)->get_approvers($this->Purchase_document_id);
                    if(count($before_approved_records) >= 2){
                        $full_approved = 1;
                    }
                    else{
                        $document_approver->user_id = $this->assistant->client->logged_user_id();
                        $document_approver->document_id = $this->Purchase_document_id;
                        $document_approver->active = 1;
                        $document_approver->time = $this->assistant->time->current_time_stamp();
                        $document_approver->create();
                    }
                    if(count($before_approved_records) == 1){
                        $full_approved = 1;
                    }


                    $original_document_type_id = $this->document_type_option_id;
                    $this->document_type_option_id = 72;
                    $confirm_id = $this->save_activity($this->Purchase_document_id,"confirm");
                    $this->document_type_option_id = $original_document_type_id;

                    /// less one second for confirm activity
                    $this->assistant->crud->modifier("activities","where id = :id",array(
                        "updates" => array(
                            "time" => $this->assistant->time->next_time(0,0,0,"Y-m-d H:i:s",$this->assistant->time->current_time_stamp(),-1)
                        ),
                        "condition_data" => array(
                            ":id" => $confirm_id
                        )
                    ));
                    

                    if($full_approved){
                        $document_deleteable = 1;
                        
    
    
                        // $document_instance = new Document($this->assistant->crud->connection);
                        // $document_instance->requisition_status = 1;
                        // $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->branch_id,$this->receiver_id);
                        // $this->document_id = $document_info->document_id;

                        $this->approved_conversion_form_data_prepare();
                        $Purchase_instance = new Purchase($this->assistant->crud->connection);
                        $purchase_save = $Purchase_instance->add();
                        if (!$purchase_save->status){
                            $debugger_instance->merge_issues_from_other($purchase_save);
                        }
                        else{
                            $this->document_id = $purchase_save->document_id;

                            $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
                                "updates" => array(
                                    "requisition_status" => 1,
                                ),
                                "condition_data" => array(
                                    ":document_id" => $this->document_id,
                                )
                            ));
                            $this->copy_support_image_table();
                            $this->copy_activity_table();
                        }
    
                        /// save information
                        // $this->copy_Purchase_table();
                        // $this->copy_Purchase_custom_field_table();
                        // $this->copy_purchase_items_table();
                        // $this->copy_coordinator_table();
                        
                        

                        foreach($document_approver->get_approvers($this->Purchase_document_id) as $permission){
                            $document_approver->document_id = $this->document_id;
                            $document_approver->user_id = $permission['user_id'];
                            $document_approver->active = 1;
                            $document_approver->time = $permission['time'] ;
                            $document_approver->create();
                        }
    
                    }


                    

                    $debugger_instance->add_property("document_id",$this->document_id);
                    $debugger_instance->add_property("approved_status",$full_approved);

                }
                else{
                    $document_deleteable = 1;
                }

                if($document_deleteable){
                    $Purchase_draft_instance = new PurchaseDraft($this->assistant->crud->connection);
                    $delete = $Purchase_draft_instance->delete($this->Purchase_document_id);
                    if (!$delete->status){
                        $debugger_instance->merge_issues_from_other($delete);
                    }

                }


                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;

                    if ($this->status){
                        $debugger_instance->add_message('Approved and Saved in purchase');
                    }
                    else{
                        $debugger_instance->add_message('Rejected');
                    }

                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }


        return $debugger_instance;

    }


    public function draft_to_Purchase(){
        $debugger_instance = new Debugger();
        try{
            $validation = $this->form_data_validation();
            if (!$validation->status){
                $debugger_instance->merge_issues_from_other($validation);
                return $debugger_instance;
            }

            $this->document_id = $_REQUEST['document_id'] ?? '';

            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($this->document_id);
            if ($document_instance->active == 2){
                $debugger_instance->add_message("Draft deleted");
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$document_instance){

                $this->assistant->crud->connection = $transaction->connection;
                $Purchase_instance = new Purchase($this->assistant->crud->connection);
                $support_image_instance = new SupportImage($this->assistant->crud->connection);
                $purchase_save = $Purchase_instance->add();
                if (!$purchase_save->status){
                    $debugger_instance->merge_issues_from_other($purchase_save);
                }
                else{
                    $Purchase_draft_instance = new PurchaseDraft($this->assistant->crud->connection);
                    $delete = $Purchase_draft_instance->delete($this->document_id);
                    if (!$delete->status){
                        $debugger_instance->merge_issues_from_other($delete);
                    }
                    else{
                        $support_image_instance->change_support_id($this->document_id,$purchase_save->document_id);
                    }
                }


                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message('Saved to Purchase');
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }


        return $debugger_instance;
    }


}