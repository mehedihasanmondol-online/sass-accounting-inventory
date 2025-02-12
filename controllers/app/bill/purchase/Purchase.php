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
    use \App\PurchaseCustomField\Model\PurchaseCustomFieldTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;
    use DocumentDuplicateItemRemover;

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
    public $manufacture = 0;
    public $lc = 0;
    public $ind_raw_date = "";
    public $lc_raw_date = "";

    public $assigned = 0;

    public function __construct($connection = null)
    {
        $this->model = new App\Purchase\Model\Purchase();
        $this->assistant = new CommonAssistant($connection);

        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseView());
        $sql = "left join item_batches on item_batches.id = bill_purchases.batch 
        where bill_purchases.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        return true;

    }

    public function update_properties_by_lc_shipment($shipment_row_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseView());
        $sql = "
        where bill_purchases.drop_shipping_sale_id = :drop_shipping_sale_id";
        $data = array(
            ":drop_shipping_sale_id" => $shipment_row_id,
        );

        $result = $this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }

        return true;

    }


    public function get_purchase(){
        return $this->assistant->crud->object_vars_by_model(new App\Purchase\Model\PurchaseView(),$this);
    }

    public function get_net_payable_amount(){
        return $this->assistant->number->amount($this->net_payable_amount - ($this->total_paid_amount + $this->total_return_amount));
    }

    public function get_activities($document_id){
        $returns = (new PurchaseReturn($this->assistant->crud->connection))->get_return_basic_records($document_id);
        $payment_records = (new Payment($this->assistant->crud->connection))->get_payments_basic($document_id);
        $affected_ids = array($document_id);
        foreach ($returns as $item){
            $affected_ids[] = $item['document_id'];
        }

        foreach ($payment_records as $item){
            $affected_ids[] = $item['document_id'];
        }

        $affected_ids = array_unique($affected_ids);

        return (new Activity($this->assistant->crud->connection))->get_list(array('affected_ids'=>$affected_ids))->data;


    }

    public function lc_price($amount,$exchange_rate){
        $price = 0;
        if ($this->assistant->number->is_divisional($amount,$exchange_rate)){
            $price = $this->assistant->number->amount($amount / $exchange_rate,2);
        }
        return $price;
    }

    public function get_purchase_stickers($document_id){
        $debugger = new Debugger();
        try{
            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($document_id);
            $sale_items = (new PurchaseItem($this->assistant->crud->connection))->get_purchase_items($document_id);
            $encrypt_instance = new EncryptAction();
            $images = array();

            $file_folder = "uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id();

            if (file_exists(PROJECT_ROOT.$file_folder)){
                (new FileAction())->deleteDirectory(PROJECT_ROOT.$file_folder);
            }
            $time = $this->assistant->time->current_time_stamp();

            foreach ($sale_items as $item){
                $images[] = array(
                    "blob" => $encrypt_instance->qrcode_generator($item['qrcode'],true,300,10,true,0),
                    "name" => $item['name'],
                    "quantity" => $item['quantity']." ".$item['unit_name'],
                    "price" => $item['rate'],
                    "line_total" => $item['grand_line_total'],
                    "parts_number" => $item['parts_number'],
                    "title" => $this->settings->company_name,
                );
//                break;
            }

            $debugger->data = array(
                "images" => $images,
                "member_id" => $document_instance->member_id
            );
            $debugger->status = 1;

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }

    public function get_purchase_document($document_id,$only_calculation_fields=false){
        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseDocumentView());
        $sql = " left join documents on documents.document_id = bill_purchases.document_id 
        left join item_batches on item_batches.id = bill_purchases.batch 
        left join checked_documents on checked_documents.document_id = bill_purchases.document_id 
       
        where bill_purchases.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $purchase_document = new \App\Purchase\Model\PurchaseDocumentView();

        $this->update_properties($document_id);
        $this->settings->update_sale_sticker_print_property();

        $this->settings->update_lc_shipment_property();

        foreach ($this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data) as $key => $value){
            $purchase_document->$key = $value;
        }

        $purchase_document->exchange_rate = $this->assistant->number->amount($purchase_document->exchange_rate);




//        $this->assistant->print_array($_REQUEST);
        $lc = $_REQUEST['lc'] ?? false;

        if ($only_calculation_fields){
            $lc = false;
        }

        if ($lc){
            $purchase_document->net_payable_amount = $this->lc_price($purchase_document->net_payable_amount,$purchase_document->exchange_rate);
            $purchase_document->total_paid_amount = $this->lc_price($purchase_document->total_paid_amount,$purchase_document->exchange_rate);
            $purchase_document->grand_total = $this->lc_price($purchase_document->grand_total,$purchase_document->exchange_rate);
            $purchase_document->round_amount = $this->lc_price($purchase_document->round_amount,$purchase_document->exchange_rate);
            $purchase_document->flat_discount = $this->lc_price($purchase_document->flat_discount,$purchase_document->exchange_rate);
            $purchase_document->actual_total_price = $this->lc_price($purchase_document->actual_total_price,$purchase_document->exchange_rate);
            $purchase_document->total_vat = $this->lc_price($purchase_document->total_vat,$purchase_document->exchange_rate);
            $purchase_document->total_transport_cost = $this->lc_price($purchase_document->total_transport_cost,$purchase_document->exchange_rate);
            $purchase_document->total_labor_cost = $this->lc_price($purchase_document->total_labor_cost,$purchase_document->exchange_rate);
        }



        $purchase_document->net_payable_amount = $this->assistant->number->amount($purchase_document->net_payable_amount);


        $purchase_document->total_paid_amount = $this->assistant->number->amount($purchase_document->total_paid_amount,2);
        $purchase_document->grand_total = $this->assistant->number->amount($purchase_document->grand_total,2);
        $purchase_document->round_amount= $this->assistant->number->amount($purchase_document->round_amount,2);
        $purchase_document->flat_discount= $this->assistant->number->amount($purchase_document->flat_discount + $purchase_document->adjustment_discount,2);
        $purchase_document->actual_total_price= $this->assistant->number->amount($purchase_document->actual_total_price,2);
        $purchase_document->total_vat= $this->assistant->number->amount($purchase_document->total_vat,2);
        $purchase_document->total_transport_cost= $this->assistant->number->amount($purchase_document->total_transport_cost,2);
        $purchase_document->total_labor_cost= $this->assistant->number->amount($purchase_document->total_labor_cost,2);
        $purchase_document->adjustment_discount= $this->assistant->number->amount($purchase_document->adjustment_discount,2);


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

        $document_action_permissions = array();

        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();

        $purchase_document->lc_date = $purchase_document->lc_date == "0000-00-00" ? '' : $purchase_document->lc_date;
        $purchase_document->ind_date = $purchase_document->ind_date == "0000-00-00" ? '' : $purchase_document->ind_date;
        $purchase_document_custom_property_view->ind_raw_date = $purchase_document->ind_date == "0000-00-00" ? '' : $purchase_document->ind_date;
        $purchase_document_custom_property_view->lc_raw_date = $purchase_document->lc_date == "0000-00-00" ? '' : $purchase_document->lc_date;

        if ($purchase_document->lc_date){
            $purchase_document->lc_date = $this->assistant->time->text_date_time("j M, Y ",$purchase_document->lc_date." 00:00:00");

        }
        if ($purchase_document->ind_date){
            $purchase_document->ind_date = $this->assistant->time->text_date_time("j M, Y ",$purchase_document->ind_date." 00:00:00");
        }


        if (!$only_calculation_fields){
            $purchase_document_custom_property_view->different_date = 0;
            $purchase_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$purchase_document->time);
            $purchase_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$purchase_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$purchase_document->time) != $this->assistant->time->text_date_time("Y-m-d",$purchase_document->issue_date)){
                $purchase_document_custom_property_view->different_date = 1;
                $purchase_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$purchase_document->time);

            }
            $purchase_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $purchase_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$purchase_document->issue_date);
            $purchase_document_custom_property_view->due_date_string = $this->assistant->time->text_date_time(TIME_FORMAT,$purchase_document->due_date." 00:00:00");

            if ($purchase_document->check_status_text){
                $purchase_document->check_status_text = $string_instance->readable_text($purchase_document->check_status_text);
            }
            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $purchase_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $purchase_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);
            $purchase_document_custom_property_view->items = $purchase_item_instance->get_purchase_items($document_id);
            if ($lc){
                foreach ($purchase_document_custom_property_view->items as $index => $item){
                    $purchase_document_custom_property_view->items[$index]['rate'] = $this->lc_price($item['rate'],$purchase_document->exchange_rate);
                    $purchase_document_custom_property_view->items[$index]['line_total'] = $this->lc_price($item['line_total'],$purchase_document->exchange_rate);
                    $purchase_document_custom_property_view->items[$index]['grand_line_total'] = $this->lc_price($item['grand_line_total'],$purchase_document->exchange_rate);
                }

            }
            $purchase_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($purchase_document->net_payable_amount);
            $purchase_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($purchase_document_custom_property_view->support_images){
                $purchase_document_custom_property_view->support_image_available = 1;
            }

            if ($array_instance->query_in_array($purchase_document_custom_property_view->items,array("returnable_quantity" => 0),false,">")){
                $purchase_document_custom_property_view->return_adjustment = 1;
            }

            if ($this->settings->purchase_stock_reconciliation){
                if ($array_instance->query_in_array($purchase_document_custom_property_view->items,array("receivable_quantity" => 0),false,">")){
                    $purchase_document_custom_property_view->stock_receive_adjustment = 1;
                }
            }

            if ($array_instance->query_in_array($purchase_document_custom_property_view->items,array("adjustable_quantity" => 0),false,">")){
                $purchase_document_custom_property_view->cancel_adjustment = 1;
            }


            if ($purchase_document_custom_property_view->return_adjustment || $purchase_document_custom_property_view->stock_receive_adjustment){
                $purchase_document_custom_property_view->customization = 1;
            }

            $purchase_document_custom_property_view->payments = (new Payment($this->assistant->crud->connection))->get_payment_records($document_id);

            if ($this->assistant->client->logged_user_type() != "vendor" and $this->assistant->client->logged_user_id()){
                $purchase_document_custom_property_view->activities = $this->get_activities($document_id);
            }

            $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


            if (!$this->settings->sale_sticker_print ){
                $document_action_permissions['sticker_print'] = 0;
            }
            else if (!$this->assistant->client->logged_user_id() ){
                $document_action_permissions['sticker_print'] = 0;
            }


            foreach ($document_action_permissions as $action => $value){
                $document_action_instance->$action = $value;
            }


            if ($this->assistant->number->amount($purchase_document->exchange_rate) and $document_action_permissions['lc']){
                $purchase_document_custom_property_view->lc_available = 1;
            }
            else{
                $purchase_document_custom_property_view->lc_available = 0;
            }

            if ($lc){
                $purchase_document_custom_property_view->lc_view = 1;
            }



            $document_action_instance->payment = 0;
            $document_action_instance->return = 0;

        }

        if (!$this->settings->drop_shipping){
            $document_action_instance->drop_shipping = 0;
            $document_action_permissions['drop_shipping'] = 0;
        }
        if ($purchase_document->drop_shipping_sale_id){
            $document_action_instance->drop_shipping = 0;
            $document_action_permissions['drop_shipping'] = 0;
        }
        if ($purchase_document->drop_shipping_sale_id and $this->settings->lc_shipment){
            $purchase_document_custom_property_view->lc_shipment_view = 1;
        }



        $purchase_document_custom_property_view->payment_amount = $this->assistant->number->amount($this->get_net_payable_amount());
        $purchase_document_custom_property_view->payment_switch = 1;
        if ($purchase_document_custom_property_view->payment_amount <= 0){
            $purchase_document_custom_property_view->payment_switch = 0;
        }
        else{
            if ($purchase_document->due_date !== "0000-00-00"){
                $purchase_document_custom_property_view->due_date_viewable = 1;
            }

        }

        if ($lc){
            $purchase_document_custom_property_view->payment_switch = 0;
            $purchase_document_custom_property_view->return_adjustment = 0;
            $purchase_document_custom_property_view->payments = array();
        }



        /*এখানে action permission গুলো pagecomponent permission থেকে নিবো।
        আর dropdown available calculation এর জন্য document action switch ব্যবহার করব, যেহেতু pagecomponent permission দিয়ে
        document action switch update করছি। তাই dropdown এর জন্য যা প্রয়োজন তাছাড়াও অতিরিক্ত switch on হয়ে যাচ্ছে, তাই
         যে switch গুলো প্রয়োজন নেই সেগুলো manually off করে দিচ্ছি।
        */

        if (!($document_action_permissions['payment'] ?? 0)){
            $purchase_document_custom_property_view->payment_switch = 0;
        }

        $result = array();
        if ($only_calculation_fields){
            $result = array_merge($this->assistant->crud->object_vars_by_model(new \App\purchase\Model\purchaseDocumentView(), $purchase_document),
                get_object_vars($purchase_document_custom_property_view));
        }
        else{
            if ($this->assistant->client->logged_user_type() == "vendor"){
                $document_action_permissions['sticker_print'] = 0;
            }
            $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($purchase_document->receiver_id,$purchase_document->creator_id,$purchase_document->check_user_id,"",$purchase_document->branch_id);


            $extra_fields = array(
                "ctn_number" => "",
                "shipping_mark" => "",
                "weight" => "",
                "cmb" => "",
                "tracking_number" => "",
                "cnf_cost" => 0,
                "customs_duty_cost" => 0,
                "air_freight_cost" => 0,
                "lc_charge" => 0,
                "lc_value" => 0,
                "international_transport_cost" => 0,
                "international_warehouse_cost" => 0,
                "local_transport_cost" => 0,
                "local_office_cost" => 0,
                "local_labor_cost" => 0,
                "other_cost" => 0,
            );
            if ($this->settings->purchase_tracking_report || $this->settings->drop_shipping){
                $extra_fields = array_merge($extra_fields,(new PurchaseCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($document_id));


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
            if ($lc) {
                $extra_fields['cnf_cost'] = $this->lc_price($extra_fields['cnf_cost'], $purchase_document->exchange_rate);
                $extra_fields['customs_duty_cost'] = $this->lc_price($extra_fields['customs_duty_cost'], $purchase_document->exchange_rate);
                $extra_fields['air_freight_cost'] = $this->lc_price($extra_fields['air_freight_cost'], $purchase_document->exchange_rate);
                $extra_fields['lc_charge'] = $this->lc_price($extra_fields['lc_charge'], $purchase_document->exchange_rate);
                $extra_fields['lc_value'] = $this->lc_price($extra_fields['lc_value'], $purchase_document->exchange_rate);
                $extra_fields['international_transport_cost'] = $this->lc_price($extra_fields['international_transport_cost'], $purchase_document->exchange_rate);
                $extra_fields['international_warehouse_cost'] = $this->lc_price($extra_fields['international_warehouse_cost'], $purchase_document->exchange_rate);
                $extra_fields['local_transport_cost'] = $this->lc_price($extra_fields['local_transport_cost'], $purchase_document->exchange_rate);
                $extra_fields['local_office_cost'] = $this->lc_price($extra_fields['local_office_cost'], $purchase_document->exchange_rate);
                $extra_fields['local_labor_cost'] = $this->lc_price($extra_fields['local_labor_cost'], $purchase_document->exchange_rate);
                $extra_fields['other_cost'] = $this->lc_price($extra_fields['other_cost'], $purchase_document->exchange_rate);
            }

            if ($purchase_document->customer_id){
                $extra_fields = array_merge($extra_fields,(new Customer($this->assistant->crud->connection))->customer_document_data($purchase_document->customer_id));

            }
            if ($purchase_document->drop_shipping_sale_id and $this->settings->drop_shipping){
                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($purchase_document->drop_shipping_sale_id);
                $extra_fields['drop_shipping_sale_id'] = $purchase_document->drop_shipping_sale_id;
                $extra_fields['drop_shipping_sale_member_id'] = $document_instance->member_id;
            }

            $extra_fields = array_merge($extra_fields, array(
                "approver_1_user_name" => "",
                "approver_1_user_signature_switch" => 0,
                "approver_1_user_signature" => "",
                
                "approver_2_user_name" => "",
                "approver_2_user_signature_switch" => 0,
                "approver_2_user_signature" => "",
                "requisition_status" => 0,
                
            ));

            if($purchase_document->requisition_status)//requisition
            {
                foreach((new DocumentApprover($this->assistant->crud->connection))->get_approvers($document_id) as $ind => $user){
                    $extra_fields['approver_'.$ind.'_user_name'] = $user['user_name'];
                    $extra_fields['approver_'.$ind.'_user_signature'] = $user['user_signature'];
                    $extra_fields['approver_'.$ind.'_user_signature_switch'] = $user['user_signature_switch'];
                }
                $extra_fields['requisition_status'] = 1;
            }


            $result = array_merge($this->assistant->crud->object_vars_by_model(new \App\purchase\Model\purchaseDocumentView(),
                $purchase_document),
                get_object_vars($purchase_document_custom_property_view),
                $maintainer_info,
                $this->document_change_view_data($document_id),
                $document_action_instance->get_action_data(),
                $document_action_permissions,$extra_fields);
        }

        return $result;
    }

    public function get_seo_information($document_id){
        $seo_data = array(
            "image" => "",
            "description" => "",
            "title" => ""
        );
        $sale_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_properties_by_member_id($document_id);
        $this->update_properties($document_instance->document_id);

        $this->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$this->issue_date);

        $this->items = $sale_item_instance->get_purchase_items($document_instance->document_id);

        $invoice_instance = new BillType();

        $filter = (new ArrayAction())->query_in_array($invoice_instance->options,array(
            "id" => $this->document_type_option_id
        ));
        $seo_data['title'] = $filter['name']." | ".$document_instance->member_id." from ".$this->settings->company_name." at ".$this->issue_date;

        $item_lines = array();

        foreach ($this->items as $item){
            $line_params = array();
            if ($this->settings->item_additional_fields['size']['active']){
                $line_params[] = $item['size'];
            }
            if ($this->settings->item_additional_fields['inventory_type']['active']){
                $line_params[] = $item['inventory_type'];
            }
            if ($this->settings->item_additional_fields['brand']['active']){
                $line_params[] = $item['brand'];
            }
            if ($this->settings->item_additional_fields['brand']['active']){
                $line_params[] = $item['brand'];
            }
            $item_lines[] = $item['name']." ".join("-",$line_params). " = ".$item['quantity'].$item['unit_name'];

        }

        $seo_data['description'] = join(" , ",$item_lines);

        $seo_data['image'] = (new FileAction())->file_url($this->settings->logo)."?version=".$this->settings->appVersion;
        $ecommerce_instance = new EcommerceOtherSetting($this->assistant->crud->connection);
        $ecommerce_instance->update_ecommerce_property();
        if ($ecommerce_instance->ecommerce_seo['image']){
            $seo_data['image'] = (new FileAction())->file_url($ecommerce_instance->ecommerce_seo['image'])."?version=".$this->settings->appVersion;
        }
        return $seo_data;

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

        $columns = $this->assistant->crud->columns_by_model(new App\Purchase\Model\PurchaseBasicView());
        $sql = "left join documents on documents.document_id = bill_purchases.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        left join profiles as vendor_profile on vendor_profile.user_id = documents.receiver_id 
        where documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );
        if ($receiver_id){
            $sql .= ' and documents.receiver_id = :receiver_id ';
            $data[':receiver_id'] = $receiver_id;
        }
        if ($document_id){
            $sql .= ' and (bill_purchases.document_id = :document_id or documents.member_id = :document_id ) ';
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
            bill_purchases.memo_number like :memo_keyword or 
            bill_purchases.lc_number like :lc_number_keyword or 
            bill_purchases.ind_number like :ind_number_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":vendor_keyword" => "%$search_keyword%",
                ":vendor_mobile_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":lc_number_keyword" => "%$search_keyword%",
                ":ind_number_keyword" => "%$search_keyword%",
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
                $debugger->data[$index]['receive_status_switch'] = $this->settings->purchase_stock_reconciliation ? 1 : 0;
                $debugger->data[$index]['drop_shipping_available'] = ($this->settings->drop_shipping and $item['customer_id']) ? 1 : 0;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
            $debugger->data['payment_status_switch'] = 1;
            $debugger->data['receive_status_switch'] = $this->settings->purchase_stock_reconciliation ? 1 : 0;
            $debugger->data['drop_shipping_available'] = ($this->settings->drop_shipping and $debugger->data['customer_id']) ? 1 : 0;
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }

    public function document_change_view_data($document_id){

        $change_view = new PurchaseChangeViewMeta();
        if ($this->assistant->client->logged_user_id()) {
            $return_item_instance = new PurchaseReturnItem($this->assistant->crud->connection);
            if ($this->settings->purchase_stock_reconciliation){
                $change_view->return_items = $return_item_instance->get_purchase_receive_return_items($document_id);
            }
            else{
                $change_view->return_items = $return_item_instance->get_purchase_return_items($document_id);

            }
            $change_view->cancel_items = (new PurchaseUndeliveredCancelItem())->get_purchase_cancel_items($document_id);
            $change_view->receive_items = (new PurchaseReceiveItem())->get_purchase_receive_items($document_id);

            if ($change_view->return_items or $change_view->cancel_items or $change_view->receive_items) {
                $change_view->all_change_available = 1;
            }
        }

        return get_object_vars($change_view);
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

    public function get_document_id_by_drop_shipping_sale_id($sale_document_id){
        $sql = " where drop_shipping_sale_id = :drop_shipping_sale_id 
         ";
        $result = $this->assistant->crud->retriever("bill_purchases","document_id",$sql,array(
            ":drop_shipping_sale_id" => $sale_document_id
        ));
        return $result['document_id'] ?? '';
    }
    public function get_first_entry_date(){
        $sql = " order by issue_date asc 
         limit 1";
        $result = $this->assistant->crud->retriever("bill_purchases","date(issue_date) as date",$sql,array(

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
            'customer_id' => 'required',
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
            "item_inventory_type" => "array",
            "item_inventory_type.*" => "required",
            "expire_date" => "required",
            "expire_date.*" => "required",

        ];

        if (!$this->settings->item_additional_fields['size']['active']){
            unset($rules['item_size']);
            unset($rules['item_size.*']);
        }
        if (!$this->settings->item_additional_fields['batch']['required']){
            unset($rules['expire_date']);
            unset($rules['expire_date.*']);
        }

        if (!$this->manufacture){
            unset($rules['item_inventory_type']);
            unset($rules['item_inventory_type.*']);
        }

        if (!isset($_REQUEST['drop_shipping'])){
            unset($rules['customer_id']);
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
        $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
        $item_extra_costs = $_REQUEST['extra_cost'] ?? array();
        $shipment_item_row_ids = $_REQUEST['shipment_item_row_id'] ?? array();


        $warranty_days = $_REQUEST['warranty_day'] ?? array();

        $stock_type_instance = new ItemStockType();

        $branch_item_sizes = array();
        if ($this->settings->item_additional_fields['size']['active']) {
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_branch_item_size_details($item_sizes);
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


        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);

        foreach ($this->branch_item_ids as $index => $branch_item_id){
            //filter branch item
            $filter = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$filter){
                throw new Exception("Branch item not found");
            }

            $rate = $item_rates[$index];
            if ($this->lc){
                if (!$this->exchange_rate){
                    throw new Exception("Please enter exchange rate");
                }
                else{
                    $rate = $rate * $this->exchange_rate;
                }
            }



            $item = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index],
                "rate" => $rate,
                "branch_item_size_id" => $item_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "warranty_day" => $warranty_days[$index] ?? 0,
                "unit_id" => $item_units[$index],
                "extra_cost" => $item_extra_costs[$index],
                "shipment_item_row_id" => $shipment_item_row_ids[$index],

                "warranty_switch" => $filter['warranty_switch'],
                "default_unit_id" => $filter['default_unit_id'],
                "name" => $filter['name'],
                "size" => '',
                "inventory_type" => '',
                "combined_stock_id" => '',
                "warranty_serial_ids" => array(),
                "warranty_serial" => 0,
                "promotion_status" => $filter['promotion_status'],
                "expire_date" =>
                    (($filter['expire_day'] or $_REQUEST['expire_date'][$index]) and $this->settings->item_additional_fields['batch']['active'])
                        ? ($_REQUEST['expire_date'][$index] ? $_REQUEST['expire_date'][$index] :  $this->assistant->time->next_time($filter['expire_day'],0,0,"Y-m-d",$this->assistant->time->current_time_stamp()))
                        : "0000-00-00",

                "promotion_category" => $filter['promotion_category'],
                "item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"))
            ); /// flat quantity,line total,grand total,offer total etc added in calculation function




            $this->items[] = $item;




            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);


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

    public function warranty_serial_generate(){
        $warranty_serials = $_REQUEST['warranty_serial'] ?? array();
        $warranty_serials_tags = $_REQUEST['warranty_serials'] ?? array();
        $array_instance = new ArrayAction();
        foreach ($this->items as $index => $item){
            if ($this->settings->item_warranty){
                $warranty_serial_instance = new ItemWarrantySerial($this->assistant->crud->connection);
                $warranty_serial_tags = $array_instance->remove_empty_elements(explode(",",$warranty_serials_tags[$index] ?? ''));


                if ($warranty_serial_tags and count($warranty_serial_tags) != $item['quantity']){
                    throw new Exception("Serials and quantity must be equal of ".($index+1)." no. item");
                }
                elseif ((!$warranty_serial_tags and !($warranty_serials[$index] ?? '')) and $item['warranty_switch']){
                    throw new Exception("Serial required of ".($index+1)." no. item");
                }

                $serial_ids = array();

                if ($warranty_serial_tags){
                    foreach ($warranty_serial_tags as $warranty_serial_tag){
                        $serial_ids[] = $warranty_serial_instance->get_next_warranty_serial($warranty_serial_tag,$item['warranty_day']);
                    }
                }
                elseif(($warranty_serials[$index] ?? '') and $item['quantity'] == 1){
                    $serial_ids[] = $warranty_serial_instance->get_next_warranty_serial($warranty_serials[$index] ?? '',$item['warranty_day']);
                }
                elseif(($warranty_serials[$index] ?? '') and $item['quantity'] !== 1){
                    throw new Exception("Quantity must be 1 when serial number available of ".($index+1)." no. item");
                }
                $this->items[$index]['warranty_serial_ids'] = $serial_ids;
            }
        }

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
            $this->items[$index]['line_total'] = $line_calculation['line_total'];
            $this->items[$index]['grand_total'] = $line_calculation['grand_total'];
            $this->items[$index]['vat'] = $line_calculation['vat'];


        }

        $this->grand_total = $calculated_data['grand_total'] + $this->total_transport_cost + $this->total_labor_cost;
        if (isset($_REQUEST['drop_shipping'])){
            $this->grand_total += $this->cnf_cost + $this->customs_duty_cost + $this->air_freight_cost + $this->lc_charge + $this->international_transport_cost + $this->international_warehouse_cost + $this->local_transport_cost + $this->local_office_cost + $this->local_labor_cost + $this->other_cost;
        }
        $this->actual_total_price = $calculated_data['actual_total'];
        $this->flat_discount = $number_instance->percent_or_flat_amount($this->discount,$this->grand_total,$this->discount_type);

        $this->net_payable_amount = $this->grand_total - $this->flat_discount;
        $round_figure = $number_instance->round($this->net_payable_amount);
        $this->round_amount = $round_figure['round_amount'];
        $this->net_payable_amount = $round_figure['amount'];


        return $calculated_data;
    }

    public function line_calculation($item){
        $number_action = new NumberAction();
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "quantity" => 0,
            "labor_cost" => 0,
            "commission" => 0,
            "vat" => 0,
            "grand_total" => 0,
            "discount" => 0,
            "name" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];
        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);

        $line_total_data['grand_total'] = $line_total_data['line_total'];



        return $line_total_data;
    }

    public function form_data_collection(){
        $this->duplication_remove_of_request_items();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->due_day = $_REQUEST['due_day'] ?? $this->due_day;
        $this->due_day = empty($this->due_day) ? 0 : $this->due_day;
        $this->due_date = $this->assistant->time->due_date($this->issue_date,$this->due_day);

        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->customer_id = $_REQUEST['customer_id'] ?? $this->customer_id;
        if (!isset($_REQUEST['drop_shipping'])){
            $this->customer_id = "";
        }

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
        $this->ind_number = $_REQUEST['ind_number'] ?? $this->ind_number;
        $this->ind_date = $_REQUEST['ind_date'] ?? $this->ind_date;
        $this->lc_number = $_REQUEST['lc_number'] ?? $this->lc_number;
        $this->lc_date = $_REQUEST['lc_date'] ?? $this->lc_date;

        $this->deliverable = 1;

        $this->exchange_currency = $_REQUEST['exchange_currency'] ?? $this->exchange_currency;
        $this->exchange_rate = $_REQUEST['exchange_rate'] ?? $this->exchange_rate;
        $this->exchange_rate = !$this->exchange_rate ? 0 : $this->exchange_rate;
        $this->exchange_currency = !$this->exchange_currency ? '$' : $this->exchange_currency;

        $this->cnf_cost = $_REQUEST['cnf_cost'] ?? $this->cnf_cost;
        $this->customs_duty_cost = $_REQUEST['customs_duty_cost'] ?? $this->customs_duty_cost;
        $this->air_freight_cost = $_REQUEST['air_freight_cost'] ?? $this->air_freight_cost;
        $this->lc_charge = $_REQUEST['lc_charge'] ?? $this->lc_charge;
        $this->lc_value = $_REQUEST['lc_value'] ?? $this->lc_value;
        $this->international_transport_cost = $_REQUEST['international_transport_cost'] ?? $this->international_transport_cost;
        $this->international_warehouse_cost = $_REQUEST['international_warehouse_cost'] ?? $this->international_warehouse_cost;
        $this->local_transport_cost = $_REQUEST['local_transport_cost'] ?? $this->local_transport_cost;
        $this->local_office_cost = $_REQUEST['local_office_cost'] ?? $this->local_office_cost;
        $this->local_labor_cost = $_REQUEST['local_labor_cost'] ?? $this->local_labor_cost;
        $this->other_cost = $_REQUEST['other_cost'] ?? $this->other_cost;


        //// default value 0 assign
        foreach (array("cnf_cost"
                 ,"customs_duty_cost"
                 ,"air_freight_cost"
                 ,"lc_charge"
                 ,"lc_value"
                 ,"international_transport_cost"
                 ,"international_warehouse_cost"
                 ,"local_transport_cost"
                 ,"local_office_cost"
                 ,"local_labor_cost"
                 ,"other_cost"
                 ) as $key){

            if (!$this->$key){
                $this->$key = 0;
            }
        }


        $this->lc = $_REQUEST['lc'] ?? $this->lc;
        if (!$this->lc){
            $this->ind_number = "";
            $this->ind_date = "";
            $this->lc_number = "";
            $this->lc_date = "";
            $this->exchange_currency = "";
            $this->exchange_rate = "";
        }

        return true;
    }

    public function generate_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);

        foreach ($this->items as $item){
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

            // item account entry
            $accounts_manager_instance->add_registry(26,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Purchase item ".$description,join(',',$advance_sources),join(",",$this->sales_coordinator_ids),$item['flat_quantity']);

            if (!$this->settings->purchase_stock_reconciliation){
                //inventory value
                $accounts_manager_instance->add_registry(101,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Purchase item ".$description,join(',',$advance_sources),join(",",$this->sales_coordinator_ids));

            }
            // vat
            $accounts_manager_instance->add_registry(25,$this->receiver_id,$item['branch_item_id'],$item['vat'],"Purchase item vat ".$description,join(',',$advance_sources),join(",",$this->sales_coordinator_ids));
        }

        //labor cost account entry
        $accounts_manager_instance->add_registry(64,$this->receiver_id,'',$this->total_labor_cost,"Labor cost ",'',join(",",$this->sales_coordinator_ids));
        // transport cost
        $accounts_manager_instance->add_registry(23,$this->receiver_id,'',$this->total_transport_cost,"Transport cost ",'',join(",",$this->sales_coordinator_ids));
        // round amount account entry
        $accounts_manager_instance->add_registry(29,$this->receiver_id,'',$this->round_amount,"Purchase Round amount ",'',join(",",$this->sales_coordinator_ids));
        //discount account entry
        $accounts_manager_instance->add_registry(24,$this->receiver_id,'',$this->flat_discount,"Purchase discount ",'',join(",",$this->sales_coordinator_ids));

        if (isset($_REQUEST['drop_shipping'])) {
            //cnf_cost
            $accounts_manager_instance->add_registry(150, $this->receiver_id, '', $this->cnf_cost, "CNF cost", '', join(",", $this->sales_coordinator_ids));
            //customs_duty_cost
            $accounts_manager_instance->add_registry(151, $this->receiver_id, '', $this->customs_duty_cost, "Customs duty cost", '', join(",", $this->sales_coordinator_ids));
            //air_freight_cost
            $accounts_manager_instance->add_registry(152, $this->receiver_id, '', $this->air_freight_cost, "Air freight cost", '', join(",", $this->sales_coordinator_ids));
            //lc_charge
            $accounts_manager_instance->add_registry(153, $this->receiver_id, '', $this->lc_charge, "LC charge", '', join(",", $this->sales_coordinator_ids));
            //international_transport_cost
            $accounts_manager_instance->add_registry(154, $this->receiver_id, '', $this->international_transport_cost, "International transport cost", '', join(",", $this->sales_coordinator_ids));
            //international_warehouse_cost
            $accounts_manager_instance->add_registry(155, $this->receiver_id, '', $this->international_warehouse_cost, "International warehouse cost", '', join(",", $this->sales_coordinator_ids));
            //local_transport_cost
            $accounts_manager_instance->add_registry(156, $this->receiver_id, '', $this->local_transport_cost, "Local transport cost", '', join(",", $this->sales_coordinator_ids));
            //local_office_cost
            $accounts_manager_instance->add_registry(157, $this->receiver_id, '', $this->local_office_cost, "Localhost office cost", '', join(",", $this->sales_coordinator_ids));
            //local_labor_cost
            $accounts_manager_instance->add_registry(158, $this->receiver_id, '', $this->local_labor_cost, "Local labor cost", '', join(",", $this->sales_coordinator_ids));
            //other_cost
            $accounts_manager_instance->add_registry(159, $this->receiver_id, '', $this->other_cost, "Other cost", '', join(",", $this->sales_coordinator_ids));
        }
        return $accounts_manager_instance->execute();
    }

    public function generate_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        foreach ($this->items as $item){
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

            if ($item['warranty_serial_ids']){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    // item stock account entry
                    $accounts_manager_instance->add_registry(27,$this->receiver_id,$item['branch_item_id'],1,"Purchase item ".$description,join(',',$advance_sources),join(",",$this->sales_coordinator_ids),$item['flat_rate'],0,"",$item['expire_date'],$this->batch,$warranty_serial_id);

                }

            }
            else{
                // item stock account entry
                $accounts_manager_instance->add_registry(27,$this->receiver_id,$item['branch_item_id'],$item['flat_quantity'],"Purchase item ".$description,join(',',$advance_sources),join(",",$this->sales_coordinator_ids),$item['flat_rate'],0,"",$item['expire_date'],$this->batch,$item['warranty_serial']);

            }



        }

        return $accounts_manager_instance->execute();
    }

    public function save_purchase_items(){
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_item_instance_warranty_serial = new PurchaseItemWarrantySerial($this->assistant->crud->connection);
        $purchase_item_instance->document_id = $this->document_id;

        foreach ($this->items as $item){
            $purchase_item_instance->branch_item_id = $item['branch_item_id'];
            $purchase_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $purchase_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $purchase_item_instance->combined_stock_id = $item['combined_stock_id'];
            $purchase_item_instance->quantity = $item['quantity'];
            $purchase_item_instance->flat_quantity = $item['flat_quantity'];
            $purchase_item_instance->rate = $item['rate'];
            $purchase_item_instance->line_total = $item['line_total'];
            $purchase_item_instance->grand_line_total = $item['grand_total'];
            $purchase_item_instance->unit_id = $item['unit_id'];
            $purchase_item_instance->vat_type = 'flat';
            $purchase_item_instance->expire_date = $item['expire_date'];
            $purchase_item_instance->batch = $this->batch;
            $purchase_item_instance->warranty_day = $item['warranty_day'];
            $purchase_item_instance->shipment_item_row_id = $item['shipment_item_row_id'];
            if (!$this->settings->purchase_stock_reconciliation){
                $purchase_item_instance->delivered_quantity = $purchase_item_instance->flat_quantity;
            }

            $purchase_item_instance->create();

            $purchase_item_instance->id = $this->assistant->crud->last_insert_id();

            if ($this->settings->item_warranty){
                foreach ($item['warranty_serial_ids'] as $warranty_serial_id){
                    $purchase_item_instance_warranty_serial->warranty_serial = $warranty_serial_id;
                    $purchase_item_instance_warranty_serial->document_item_row_id = $purchase_item_instance->id;
                    $purchase_item_instance_warranty_serial->create();
                }

            }

            if ($this->settings->invoice_optional_inputs['last_purchase_cost']){
                $last_purchase_extra_cost = 0;
                if ($item['extra_cost']){
                    $last_purchase_extra_cost = $this->assistant->number->is_divisional($item['extra_cost'],$item['quantity']) ? $item['extra_cost'] / $item['quantity'] : 0;

                }

                (new Item($this->assistant->crud->connection))->update_item($item['item_id'],array(
                    "last_purchase_rate" => $item['rate'],
                    "last_purchase_extra_cost" => $last_purchase_extra_cost,
                ));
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

    public function save_custom_fields(){
        $custom_field_instance = new PurchaseCustomField($this->assistant->crud->connection);
        $custom_field_instance->ctn_number = $_REQUEST['ctn_number'] ?? '';
        $custom_field_instance->shipping_mark = $_REQUEST['shipping_mark'] ?? '';
        $custom_field_instance->weight = $_REQUEST['weight'] ?? '';
        $custom_field_instance->cmb = $_REQUEST['cmb'] ?? '';
        $custom_field_instance->tracking_number = $_REQUEST['tracking_number'] ?? '';
        $custom_field_instance->cnf_cost = $this->cnf_cost;
        $custom_field_instance->customs_duty_cost = $this->customs_duty_cost;
        $custom_field_instance->air_freight_cost = $this->air_freight_cost;
        $custom_field_instance->lc_charge = $this->lc_charge;
        $custom_field_instance->lc_value = $this->lc_value;
        $custom_field_instance->international_transport_cost = $this->international_transport_cost;
        $custom_field_instance->international_warehouse_cost = $this->international_warehouse_cost;
        $custom_field_instance->local_transport_cost = $this->local_transport_cost;
        $custom_field_instance->local_office_cost = $this->local_office_cost;
        $custom_field_instance->local_labor_cost = $this->local_labor_cost;
        $custom_field_instance->other_cost = $this->other_cost;
        $custom_field_instance->document_id = $this->document_id;
        $custom_field_instance->create();

    }

    public function lc_last_update(){

        if ($this->exchange_rate == ''){
            return true;
        }

        $last_update_instance = new LastUpdate($this->assistant->crud->connection);
        $last_update_instance->update_properties("lc",'bill');
        $last_update_instance->value = json_encode(array(
            "exchange_rate" => $this->exchange_rate,
            "exchange_currency" => $this->exchange_currency,
        ));

        return $last_update_instance->assign();
    }

    public function update_deliverable_status($document_id,$status){
        return $this->assistant->crud->modifier("bill_purchases","where document_id = :document_id",array(
            "updates" => array(
                "deliverable" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }

    public function assign_delivered_status($document_id){
        $sale_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $sale_items = $sale_item_instance->get_purchase_items($document_id);

        $total_item = 0;
        $total_delivered = 0;
        $total_canceled = 0;

        foreach ($sale_items as $item){
            $total_item += $item['flat_quantity'];
            $total_delivered += $item['delivered_quantity'];
            $total_canceled += $item['canceled_quantity'];
        }

        $status = 0;

        if ($total_delivered == 0){
            $status = 0;
        }
        elseif ($total_delivered + $total_canceled == $total_item){
            $status = 1;
        }
        elseif ($total_item > $total_delivered){
            $status = 2;
        }


        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_delivery_status($document_id,$status);


        if ($total_canceled == $total_item or $status == 1){
            $this->update_deliverable_status($document_id,0);
        }
        return $status;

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


            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $this->warranty_serial_generate();


                $this->calculation();


                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_branch_id(),$this->receiver_id);
                $this->document_id = $document_info->document_id;

                if ($this->settings->item_additional_fields['batch']['active'] and !$this->settings->purchase_stock_reconciliation){
                    $this->batch = (new ItemBatch($this->assistant->crud->connection))->get_next_batch($this->document_type_id,$this->document_type_option_id);

                }

                /// save bill purchase information
                $this->create();

                if($this->settings->purchase_tracking_report){
                    $this->save_custom_fields();
                }

                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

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

                if (!$this->settings->purchase_stock_reconciliation){
                    /// save stock accounts entries
                    $generate_accounts = $this->generate_stock_accounts();
                    if (!$generate_accounts->status){
                        $debugger_instance->merge_issues_from_other($generate_accounts);
                    }
                }



                $this->save_activity($this->document_id,"add");

                $this->lc_last_update();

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

        $this->adjustment_discount = $_REQUEST['adjustment_discount'] ?? $this->adjustment_discount;
        $this->adjustment_discount = empty($this->adjustment_discount) ? 0 : $this->adjustment_discount;


        $this->ind_number = $_REQUEST['ind_number'] ?? $this->ind_number;
        $this->ind_date = $_REQUEST['ind_date'] ?? $this->ind_date;
        $this->lc_number = $_REQUEST['lc_number'] ?? $this->lc_number;
        $this->lc_date = $_REQUEST['lc_date'] ?? $this->lc_date;
        $this->exchange_currency = $_REQUEST['exchange_currency'] ?? $this->exchange_currency;
        $this->exchange_rate = $_REQUEST['exchange_rate'] ?? $this->exchange_rate;
        $this->exchange_rate = !$this->exchange_rate ? 0 : $this->exchange_rate;
        $this->exchange_currency = !$this->exchange_currency ? '$' : $this->exchange_currency;


        $this->cnf_cost = $_REQUEST['cnf_cost'] ?? $this->cnf_cost;
        $this->customs_duty_cost = $_REQUEST['customs_duty_cost'] ?? $this->customs_duty_cost;
        $this->air_freight_cost = $_REQUEST['air_freight_cost'] ?? $this->air_freight_cost;
        $this->lc_charge = $_REQUEST['lc_charge'] ?? $this->lc_charge;
        $this->lc_value = $_REQUEST['lc_value'] ?? $this->lc_value;
        $this->international_transport_cost = $_REQUEST['international_transport_cost'] ?? $this->international_transport_cost;
        $this->international_warehouse_cost = $_REQUEST['international_warehouse_cost'] ?? $this->international_warehouse_cost;
        $this->local_transport_cost = $_REQUEST['local_transport_cost'] ?? $this->local_transport_cost;
        $this->local_office_cost = $_REQUEST['local_office_cost'] ?? $this->local_office_cost;
        $this->local_labor_cost = $_REQUEST['local_labor_cost'] ?? $this->local_labor_cost;
        $this->other_cost = $_REQUEST['other_cost'] ?? $this->other_cost;


        //// default value 0 assign
        foreach (array("cnf_cost"
                 ,"customs_duty_cost"
                 ,"air_freight_cost"
                 ,"lc_charge"
                 ,"lc_value"
                 ,"international_transport_cost"
                 ,"international_warehouse_cost"
                 ,"local_transport_cost"
                 ,"local_office_cost"
                 ,"local_labor_cost"
                 ,"other_cost"
                 ) as $key){

            if (!$this->$key){
                $this->$key = 0;
            }
        }



        return true;
    }

    public function edit_calculation(){
        /// purchase instance নতুন করে নিতে হবে। কারন update properties করলে form থেকে যে ডাটা পেয়েছি তা হারিয়ে যাবে।
        $purchase_instance = new Purchase($this->assistant->crud->connection);
        $purchase_instance->update_properties($this->document_id);
        $this->edit_purchase_info = $purchase_instance->get_purchase();
        $this->edit_purchase_info['total_labor_cost'] = $this->assistant->number->amount($this->edit_purchase_info['total_labor_cost']);
        $this->edit_purchase_info['total_transport_cost'] = $this->assistant->number->amount($this->edit_purchase_info['total_transport_cost']);
        if ($this->document_id){
            $this->grand_total = $purchase_instance->grand_total - ($purchase_instance->total_labor_cost + $purchase_instance->total_transport_cost) + ($this->total_transport_cost + $this->total_labor_cost);

            if ($purchase_instance->customer_id){
                $custom_fields = (new PurchaseCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($this->document_id);
                $this->grand_total -= $custom_fields['cnf_cost'] + $custom_fields['customs_duty_cost'] + $custom_fields['air_freight_cost'] + $custom_fields['lc_charge'] + $custom_fields['international_transport_cost'] + $custom_fields['international_warehouse_cost'] + $custom_fields['local_transport_cost'] + $custom_fields['local_office_cost'] + $custom_fields['local_labor_cost'] + $custom_fields['other_cost'] ;

                $this->grand_total += $this->cnf_cost + $this->customs_duty_cost + $this->air_freight_cost + $this->lc_charge + $this->international_transport_cost + $this->international_warehouse_cost + $this->local_transport_cost + $this->local_office_cost + $this->local_labor_cost + $this->other_cost;
            }

            $this->net_payable_amount = $this->grand_total - $purchase_instance->flat_discount;

            if ($this->net_payable_amount < $this->adjustment_discount){
                throw new Exception("Rounding discount not more that ".$this->net_payable_amount);
            }
            $this->net_payable_amount -= $this->adjustment_discount;

            $round_figure = $this->assistant->number->round($this->net_payable_amount);
            $this->round_amount = $round_figure['round_amount'];
            $this->net_payable_amount = $round_figure['amount'];

        }
        else{
            throw new Exception("Document information not found");
        }


    }
    public function generate_edit_accounts(){
        $number_instance = $this->assistant->number;
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);

        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_properties($this->document_id);

        if ($this->edit_purchase_info['total_labor_cost']){
            //reverse accounts entry for labor cost
            $accounts_manager_instance->add_registry(64,$document_instance->receiver_id,'',$number_instance->negative_number($this->edit_purchase_info['total_labor_cost']),"Labor cost reverse");
        }
        if ($this->edit_purchase_info['total_transport_cost']){
            //reverse accounts entry for transport cost
            $accounts_manager_instance->add_registry(23,$document_instance->receiver_id,'',$number_instance->negative_number($this->edit_purchase_info['total_transport_cost']),"Transport cost reverse");
        }

        if ($this->edit_purchase_info['round_amount']){
            //reverse accounts entry for round amount
            $accounts_manager_instance->add_registry(29,$document_instance->receiver_id,'',$number_instance->negative_number($this->edit_purchase_info['round_amount']),"Purchase Round amount reverse");
        }

        if ($this->edit_purchase_info['adjustment_discount']){
            //reverse accounts entry for adjustment_discount
            $accounts_manager_instance->add_registry(24,$document_instance->receiver_id,'',$number_instance->negative_number($this->edit_purchase_info['adjustment_discount']),"Adjustment discount reverse");
        }

        // new account entry for labor cost
        $accounts_manager_instance->add_registry(64,$document_instance->receiver_id,'',$this->total_labor_cost,"Labor cost ");
        // new account entry for transport cost
        $accounts_manager_instance->add_registry(23,$document_instance->receiver_id,'',$this->total_transport_cost,"Transport cost ");
        // new account entry for round amount
        $accounts_manager_instance->add_registry(29,$document_instance->receiver_id,'',$this->round_amount,"Purchase Round amount ");

        // new account entry for adjustment_discount
        $accounts_manager_instance->add_registry(24,$document_instance->receiver_id,'',$this->adjustment_discount,"Adjustment discount amount ");


        if ($this->edit_purchase_info['customer_id']) {

            $custom_fields = (new PurchaseCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($this->document_id);

            if ($custom_fields['cnf_cost']){
                //reverse accounts entry for cnf_cost
                $accounts_manager_instance->add_registry(150,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['cnf_cost']),"CNF cost");

            }
            if ($custom_fields['customs_duty_cost']){
                //reverse accounts entry for customs_duty_cost
                $accounts_manager_instance->add_registry(151,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['customs_duty_cost']),"Customs duty cost");

            }
            if ($custom_fields['air_freight_cost']){
                //reverse accounts entry for air_freight_cost
                $accounts_manager_instance->add_registry(152,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['air_freight_cost']),"Air freight cost");

            }
            if ($custom_fields['lc_charge']){
                //reverse accounts entry for lc_charge
                $accounts_manager_instance->add_registry(153,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['lc_charge']),"LC charge");

            }
            if ($custom_fields['international_transport_cost']){
                //reverse accounts entry for international_transport_cost
                $accounts_manager_instance->add_registry(154,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['international_transport_cost']),"International transport cost");

            }
            if ($custom_fields['international_warehouse_cost']){
                //reverse accounts entry for international_warehouse_cost
                $accounts_manager_instance->add_registry(155,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['international_warehouse_cost']),"International warehouse cost");

            }
            if ($custom_fields['local_transport_cost']){
                //reverse accounts entry for local_transport_cost
                $accounts_manager_instance->add_registry(156,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['local_transport_cost']),"Local transport cost");

            }
            if ($custom_fields['local_office_cost']){
                //reverse accounts entry for local_office_cost
                $accounts_manager_instance->add_registry(157,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['local_office_cost']),"Localhost office cost");

            }
            if ($custom_fields['local_labor_cost']){
                //reverse accounts entry for local_labor_cost
                $accounts_manager_instance->add_registry(158,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['local_labor_cost']),"Local labor cost");

            }
            if ($custom_fields['other_cost']){
                //reverse accounts entry for other_cost
                $accounts_manager_instance->add_registry(159,$document_instance->receiver_id,'',$number_instance->negative_number($custom_fields['other_cost']),"Other cost");

            }


            //cnf_cost
            $accounts_manager_instance->add_registry(150, $document_instance->receiver_id, '', $this->cnf_cost, "CNF cost" );
            //customs_duty_cost
            $accounts_manager_instance->add_registry(151, $document_instance->receiver_id, '', $this->customs_duty_cost, "Customs duty cost");
            //air_freight_cost
            $accounts_manager_instance->add_registry(152, $document_instance->receiver_id, '', $this->air_freight_cost, "Air freight cost");
            //lc_charge
            $accounts_manager_instance->add_registry(153, $document_instance->receiver_id, '', $this->lc_charge, "LC charge");
            //international_transport_cost
            $accounts_manager_instance->add_registry(154, $document_instance->receiver_id, '', $this->international_transport_cost, "International transport cost");
            //international_warehouse_cost
            $accounts_manager_instance->add_registry(155, $document_instance->receiver_id, '', $this->international_warehouse_cost, "International warehouse cost");
            //local_transport_cost
            $accounts_manager_instance->add_registry(156, $document_instance->receiver_id, '', $this->local_transport_cost, "Local transport cost");
            //local_office_cost
            $accounts_manager_instance->add_registry(157, $document_instance->receiver_id, '', $this->local_office_cost, "Localhost office cost");
            //local_labor_cost
            $accounts_manager_instance->add_registry(158, $document_instance->receiver_id, '', $this->local_labor_cost, "Local labor cost");
            //other_cost
            $accounts_manager_instance->add_registry(159, $document_instance->receiver_id, '', $this->other_cost, "Other cost");
        }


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
                "adjustment_discount" => $this->adjustment_discount,
                "note" => $this->note,
                "memo_number" => $this->memo_number,
                "ind_number" => $this->ind_number,
                "ind_date" => $this->ind_date,
                "lc_number" => $this->lc_number,
                "lc_date" => $this->lc_date
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit_custom_fields(){
        return $this->assistant->crud->modifier("bill_purchase_custom_fields","where document_id = :document_id",array(
            "updates" => array(
                "ctn_number" => $_REQUEST['ctn_number'] ?? '',
                "shipping_mark" => $_REQUEST['shipping_mark'] ?? '',
                "weight" => $_REQUEST['weight'] ?? '',
                "cmb" => $_REQUEST['cmb'] ?? '',
                "tracking_number" => $_REQUEST['tracking_number'] ?? '',
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit_drop_shipping_custom_fields(){
        return $this->assistant->crud->modifier("bill_purchase_custom_fields","where document_id = :document_id",array(
            "updates" => array(
                "cnf_cost" => $this->cnf_cost,
                "customs_duty_cost" => $this->customs_duty_cost,
                "air_freight_cost" => $this->air_freight_cost,
                "lc_charge" => $this->lc_charge,
                "lc_value" => $this->lc_value,
                "international_transport_cost" => $this->international_transport_cost,
                "international_warehouse_cost" => $this->international_warehouse_cost,
                "local_transport_cost" => $this->local_transport_cost,
                "local_office_cost" => $this->local_office_cost,
                "local_labor_cost" => $this->local_labor_cost,
                "other_cost" => $this->other_cost,

            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function update_drop_shipping_sale_id($document_id,$sale_id){
        return $this->assistant->crud->modifier("bill_purchases","where document_id = :document_id",array(
            "updates" => array(
                "drop_shipping_sale_id" => $sale_id,
            ),
            "condition_data" => array(
                ":document_id" => $document_id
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
                if ($this->settings->purchase_tracking_report and (
                    $_REQUEST['ctn_number']
                    or $_REQUEST['shipping_mark']
                    or $_REQUEST['cmb']
                    or $_REQUEST['weight']
                    or $_REQUEST['tracking_number']
                    ) ){

                    if ((new PurchaseCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($this->document_id)){
                        $this->edit_custom_fields();
                    }
                    else{
                        $this->save_custom_fields();
                    }

                }

                if ($this->settings->drop_shipping and $this->edit_purchase_info['customer_id']){

                    if ((new PurchaseCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($this->document_id)){
                        $this->edit_drop_shipping_custom_fields();
                    }
                    else{
                        $this->save_custom_fields();
                    }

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

                /// save accounts entries
                $generate_accounts = $this->generate_edit_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                $this->lc_last_update();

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


    public function release_warranty_serials($document_id){
        $purchase_items = (new PurchaseItem($this->assistant->crud->connection))->get_purchase_items($document_id);
        $document_item_row_ids = array();
        foreach ($purchase_items as $item){
            $document_item_row_ids[] = $item['id'];
        }
        $warranty_serials = (new PurchaseItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_purchase_item_warranty_serials($document_item_row_ids);

        $warranty_serial_instance = new ItemWarrantySerial($this->assistant->crud->connection);
        foreach ($warranty_serials as $serial){
            $warranty_serial_instance->delete_serial($serial['warranty_serial']);
        }
        return true;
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

                $this->release_warranty_serials($document_id);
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
        $purchase_instance = new PurchaseReturn($this->assistant->crud->connection);
        if ($this->settings->drop_shipping and $this->drop_shipping_sale_id){
            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($this->drop_shipping_sale_id);
            if ($document_instance->active != 2){
                throw new Exception("Not allow for drop shipping available");
            }

        }
        $get_return_records = $purchase_instance->get_return_basic_records($document_id);

        if ($get_return_records){
            throw new Exception("Not allow for return available");
        }

        $get_return_records = $purchase_instance->get_receive_basic_records($document_id);

        if ($get_return_records){
            throw new Exception("Not allow for stock receive available");
        }


    }


}