<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 12:05 PM
 */

class PurchaseUndeliveredCancel
{
    public $model;
    public $assistant;

    use \App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 58;
    public $document_type_id = 2;
    public $document_id = '';
    public $purchase_document_id = '';
    public $purchase_document_member_id = '';
    public $purchase_document_payment_status = '';
    public $branch_id = "";
    public $receiver_id = "";
    public $member_id = "";
    public $table_name = "bill_undelivered_cancel_records";

    public $items = array();
    public $items_units = array();
    public $item_ids = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $purchase_item_ids = array();

    public $purchase_document_info;
    public $settings;
    public $manufacture = 0;

    public function __construct($connection = null)
    {
        $this->model = new App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancel();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelView());
        $sql = "
        where bill_undelivered_cancel_records.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_undelivered_cancel_records",$columns,$sql,$data);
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

        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelBasicView());
        $sql = "left join documents on documents.document_id = bill_undelivered_cancel_records.document_id 
        left join bill_purchases on bill_purchases.document_id = bill_undelivered_cancel_records.document_id_of 
        left join documents as bill_document on bill_document.document_id = bill_purchases.document_id 
        
        left join profiles as customer_profile on customer_profile.user_id = documents.receiver_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        where documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and bill_undelivered_cancel_records.document_id = :document_id ';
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
            creator_profile.name like :purchase_person_keyword or 
            customer_profile.name like :customer_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":purchase_person_keyword" => "%$search_keyword%",
                ":customer_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }

        if ($limit and !$document_id){
            $sql .= " order by bill_undelivered_cancel_records.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("bill_undelivered_cancel_records",$columns,$sql,$data,$multiple_result);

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

    public function get_activities($document_id){
        $payment_records = (new Payment($this->assistant->crud->connection))->get_payments_basic($document_id);
        $affected_ids = array($document_id);
        foreach ($payment_records as $item){
            $affected_ids[] = $item['document_id'];
        }

        $affected_ids = array_unique($affected_ids);

        return (new Activity($this->assistant->crud->connection))->get_list(array('affected_ids'=>$affected_ids))->data;


    }

    public function get_cancel_document($document_id){

        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelDocumentView());
        $sql = " left join documents on documents.document_id = bill_undelivered_cancel_records.document_id 
        left join bill_purchases on bill_purchases.document_id = bill_undelivered_cancel_records.document_id_of 
        left join documents as bill_document on bill_document.document_id = bill_purchases.document_id 
        
        left join checked_documents on checked_documents.document_id = bill_undelivered_cancel_records.document_id 
        
        where bill_undelivered_cancel_records.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $cancel_document = new \App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelDocumentView();


        foreach ($this->assistant->crud->retriever("bill_undelivered_cancel_records",$columns,$sql,$data) as $key => $value){
            $cancel_document->$key = $value;
        }
        if ($cancel_document->document_id){
            $cancel_document->total_amount = $this->assistant->number->amount($cancel_document->total_amount,2);
        }


        $cancel_document_custom_property_view = new \App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelCustomPropertyView();
        $array_instance = new ArrayAction();
        $invoice_instance = new BillType();
        $cancel_item_instance = new PurchaseUndeliveredCancelItem($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => $cancel_document->document_type_option
        ));

        if ($filter){
            $cancel_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($cancel_document->document_id){
            $cancel_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$cancel_document->time);

            $cancel_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $cancel_document_custom_property_view->items = $cancel_item_instance->get_cancel_items($document_id);

            if ($this->assistant->client->logged_user_type() != "customer"){
                $cancel_document_custom_property_view->activities = $this->get_activities($document_id);
            }
        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($cancel_document->receiver_id,$cancel_document->creator_id,$cancel_document->check_user_id,"",$cancel_document->branch_id);

        return array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelDocumentView(),$cancel_document),get_object_vars($cancel_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions);


    }



    public function create(){
        //save undelivered cancel
        $this->assistant->crud->creator("bill_undelivered_cancel_records",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
            'id' => 'array|required',
            'id.*' => 'required',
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
        $this->purchase_document_id = $_REQUEST['document_id'] ?? $this->purchase_document_id;
        $this->note = $_REQUEST['note'] ?? $this->note;


        $this->document_id_of = $this->purchase_document_id;
        $this->purchase_document_info = new Document($this->assistant->crud->connection);
        $this->purchase_document_info->update_properties($this->purchase_document_id);
        $this->receiver_id = $this->purchase_document_info->receiver_id;
        $this->branch_id = $this->purchase_document_info->branch_id;
        $this->purchase_document_member_id = $this->purchase_document_info->member_id;
        $this->purchase_document_payment_status = $this->purchase_document_info->payment_status;

        $this->purchase_item_ids = $_REQUEST['id'] ?? $this->purchase_item_ids;

        return true;
    }


    public function form_data_item_collection(){
        $id_information_instance = new IdInformation();
        $setting_instance = $this->settings;
        $array_instance = new ArrayAction();
        $undelivered_instance = new PurchaseUndelivered($this->assistant->crud->connection);
        $undelivered_items = $undelivered_instance->get_undelivered_purchase_items($this->purchase_document_id);

        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? $this->branch_item_ids;

        foreach ($this->purchase_item_ids as $index => $id){
            $branch_item_id = $_REQUEST[$id."_branch_item_id"];
            $this->branch_item_ids[] = $branch_item_id;
            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }

        $branch_item_instance = new BranchItem($this->assistant->crud->connection);

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);

        $item_unit_instance = new Unit($this->assistant->crud->connection);
        $items_units = $item_unit_instance->get_multiple_item_units($this->item_ids);

        $stock_type_instance = new ItemStockType();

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

        foreach ($this->purchase_item_ids as $id_index => $purchase_item_id){
            $process = $_REQUEST["undelivered_select_".$purchase_item_id] ?? false;
            $purchase_item = $array_instance->query_in_array($undelivered_items,array(
                "id" => $purchase_item_id
            ));
            if ($process and $purchase_item){
                $quantity = $_REQUEST[$purchase_item_id."_quantity"] ?? 0;
                $remark = $_REQUEST[$purchase_item_id."_remarks"] ?? '';

                $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($purchase_item['branch_item_id'],"option"));

                $flat_quantity = $item_unit_instance->item_unit_quantity($quantity,$purchase_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                    "item_id" => $item_id
                )),$purchase_item['default_unit_id']);

                $this->items[] = array(
                    "branch_item_id" => $purchase_item['branch_item_id'],
                    "branch_item_size_id" => $purchase_item['branch_item_size_id'],
                    "branch_item_inventory_type_id" => $purchase_item['branch_item_inventory_type_id'],
                    "quantity" => $quantity,
                    "flat_quantity" => $flat_quantity,
                    "rate" => $purchase_item['rate'],
                    "name" => $purchase_item['name'],
                    "size" => '',
                    "inventory_type" => '',
                    "combined_stock_id" => '',
                    "remark" => $remark,
                    "unit_id" => $purchase_item['unit_id'],
                    "default_unit_id" => $purchase_item['default_unit_id'],
                    "item_id" => $purchase_item['item_id'],
                    "line_total" => $quantity * $purchase_item['rate'],
                );


                if ($quantity > $purchase_item['selected_unit_undelivered_quantity']){
                    throw new Exception("Too more cancel not allow in ".$purchase_item['name']);
                }
            }
        }

        foreach ($this->items as $index => $item){
            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'],
                "branch_item_id" => $item['branch_item_id'],
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );

            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $item['branch_item_id']
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['quantity'],false);
            foreach ($stock_validation as $key => $value){
                $this->items[$index][$key] = $value;
            }

        }


    }

    public function calculation(){
        $number_instance = new NumberAction();
        $this->total_amount = 0;
        foreach ($this->items as $index => $item){
            $this->total_amount += $number_instance->amount($item['rate'] * $item['quantity']);
        }
    }

    public function save_cancel_items(){
        $number_instance = new NumberAction();
        $cancel_item_instance = new PurchaseUndeliveredCancelItem($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);

        foreach ($this->items as $index => $item){
            $cancel_item_instance->document_id = $this->document_id;
            $cancel_item_instance->branch_item_id = $item['branch_item_id'];
            $cancel_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $cancel_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $cancel_item_instance->combined_stock_id = $item['combined_stock_id'];
            $cancel_item_instance->quantity = $item['quantity'];
            $cancel_item_instance->flat_quantity = $item['flat_quantity'];
            $cancel_item_instance->unit_id = $item['unit_id'];
            $cancel_item_instance->rate = $item['rate'];
            $cancel_item_instance->line_total = $item['line_total'];
            $cancel_item_instance->remarks = $item['remark'];

            $cancel_item_instance->create();

            /// purchase item canceled quantity update
            $purchase_item_instance->item_canceled_increment($number_instance->amount($cancel_item_instance->flat_quantity),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$this->purchase_document_id);

        }



    }

    public function generate_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);

        foreach ($this->items as $item){
            $advance_sources = array();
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

            // item amount account entry
            $accounts_manager_instance->add_registry(21,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Undelivered cancel Purchase item ".$description,join(',',$advance_sources),"",$item['flat_quantity']);
        }

        return $accounts_manager_instance->execute();
    }

    public function update_lc_shipment_status(){
        $this->settings->update_lc_shipment_property();
        if ($this->settings->lc_shipment){
            $sale_instance = new Purchase($this->assistant->crud->connection);
            $sale_instance->update_properties($this->purchase_document_id);
            if($sale_instance->drop_shipping_sale_id){

                $total_item = 0;
                $total_canceled = 0;

                $sale_item_instance = new PurchaseItem($this->assistant->crud->connection);
                $sale_items = $sale_item_instance->get_purchase_items($this->purchase_document_id);

                foreach ($sale_items as $item){
                    $total_item += $item['flat_quantity'];
                    $total_canceled += $item['canceled_quantity'];
                }
                if ($total_canceled == $total_item){
                    (new LCShipment($this->assistant->crud->connection))->update_fields($sale_instance->drop_shipping_sale_id,array(
                        "status_text" => "Canceled"
                    ));
                }


            }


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
            $this->form_data_item_collection();
            $this->calculation();

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;
                $purchase_instance = new Purchase($this->assistant->crud->connection);
                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->branch_id,$this->receiver_id);
                $this->document_id = $document_info->document_id;

                /// save canceled information
                $this->create();

                $this->save_cancel_items();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                /// save accounts entries
                $generate_accounts = $this->generate_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                $this->save_activity($this->document_id,"add");
                $debugger_instance->add_property('delivery_status',$purchase_instance->assign_delivered_status($this->purchase_document_id));

                $this->update_lc_shipment_status();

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
        return $this->assistant->crud->modifier("bill_undelivered_cancel_records","where document_id = :document_id",array(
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

                /// update invoice purchase information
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


    public function get_cancel_basic_records($purchase_document_id,$without_delete=true){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseUndeliveredCancel\Model\PurchaseUndeliveredCancelView());
        $sql = " left join documents on documents.document_id = bill_undelivered_cancel_records.document_id 
        where bill_undelivered_cancel_records.document_id_of = :purchase_document_id ";
        $data = array(
            ":purchase_document_id" => $purchase_document_id,
        );

        if ($without_delete){
            $sql .= " and documents.active != :delete ";
            $data[':delete'] = 2;
        }
        return $this->assistant->crud->retriever("bill_undelivered_cancel_records",$columns,$sql,$data,true);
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
                    $this->decrement_cancel_items($document_id);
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
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }
    public function decrement_cancel_items($document_id){
        $cancel_item_instance = new PurchaseUndeliveredCancelItem($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);

        $cancel_items = $cancel_item_instance->get_cancel_items($document_id);
        $purchase_document_ids = array();
        foreach ($cancel_items as $item){
            $item['flat_quantity'] = $this->assistant->number->negative_number($item['flat_quantity']);
            $purchase_item_instance->item_canceled_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['branch_item_size_id'],$item['branch_item_inventory_type_id'],$item['purchase_document_id']);
            $purchase_document_ids[] = $item['purchase_document_id'];
        }

        $purchase_document_ids = array_unique($purchase_document_ids);
        if ($purchase_document_ids){
            $purchase_instance = new Purchase($this->assistant->crud->connection);
            foreach ($purchase_document_ids as $purchase_document_id){
                $purchase_instance->assign_delivered_status($purchase_document_id);
            }
        }

    }


}