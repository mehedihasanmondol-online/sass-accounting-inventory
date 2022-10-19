<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 12:44 PM
 */

class SaleRequisition extends SaleDraft

{
//    public function form_item_data_collection(){
//        parent::form_item_data_collection();
//        foreach ($this->items as $index => $item){
//
//            if (!isset($_REQUEST[$item['branch_item_id'].'_select'])){
//                unset($this->items[$index]);
//            }
//        }
//
//        $this->items = array_values($this->items);
//        if (!$this->items){
//            throw new Exception("Minimum 1 item required");
//        }
//    }

    public function save_draft_items(){
        $sale_order_item_instance = new SaleOrderItem($this->assistant->crud->connection);

        $requisition_data = $sale_order_item_instance->get_requisition_data($this->assistant->client->logged_user_id());

        if ($requisition_data){
            foreach ($this->items as $index => $item) {
                $requisition_item = $requisition_data[$index];
                $this->items[$index]['id'] = $requisition_item['id'];
                if (!isset($_REQUEST[$requisition_item['id'] . '_select'])) {
                    unset($this->items[$index]);
                }
            }
        }


        $this->items = array_values($this->items);
        if (!$this->items){
            throw new Exception("Minimum 1 item required");
        }

        parent::save_draft_items();

        if ($requisition_data){
            foreach ($this->items as $item){
                $ids = explode(",",$_REQUEST['sale_order_item_ids'][$item['id']] ?? '');
                foreach ($ids as $id){
                    $sale_order_item_instance->item_delivered_update($id);
                }
            }
        }


    }

    public function get_draft_document($document_id){

        $columns = $this->assistant->crud->columns_by_model(new App\SaleDraft\Model\SaleDraftRequisitionDocumentView());
        $sql = " left join documents on documents.document_id = invoice_draft_sales.document_id 
        
        where invoice_draft_sales.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $draft_document = new \App\SaleDraft\Model\SaleDraftRequisitionDocumentView();


        foreach ($this->assistant->crud->retriever("invoice_draft_sales",$columns,$sql,$data) as $key => $value){
            $draft_document->$key = $value;
        }



        $draft_document_custom_property_view = new \App\SaleDraft\Model\SaleDocumentDraftRequisitionCustomPropertyView();
        $array_instance = new ArrayAction();
        $invoice_instance = new InvoiceType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $draft_item_instance = new SaleDraftItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => $this->document_type_option_id
        ));

        if ($filter){
            $draft_document_custom_property_view->document_type_option_name = $filter['name'];
        }

        if ($draft_document->document_id){
            $draft_document_custom_property_view->items = $draft_item_instance->get_requisition_items($document_id);

            $draft_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id);

            $draft_document->total_paid_amount = $this->assistant->number->amount($draft_document->total_paid_amount,2);
            $draft_document->grand_total = $this->assistant->number->amount($draft_document->grand_total,2);
            $draft_document->round_amount= $this->assistant->number->amount($draft_document->round_amount,2);
            $draft_document->bonus_total= $this->assistant->number->amount($draft_document->bonus_total,2);
            $draft_document->actual_total_price= $this->assistant->number->amount($draft_document->actual_total_price,2);
            $draft_document->flat_discount= $this->assistant->number->amount($draft_document->flat_discount,2);
            $draft_document->total_vat= $this->assistant->number->amount($draft_document->total_vat,2);
            $draft_document->total_transport_cost= $this->assistant->number->amount($draft_document->total_transport_cost,2);
            $draft_document->total_labor_cost= $this->assistant->number->amount($draft_document->total_labor_cost,2);

            $draft_document_custom_property_view->different_date = 0;
            $draft_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$draft_document->time);
            $draft_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$draft_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$draft_document->time) != $this->assistant->time->text_date_time("Y-m-d",$draft_document->issue_date)){
                $draft_document_custom_property_view->different_date = 1;
                $draft_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$draft_document->time);

            }
            $draft_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $draft_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$draft_document->issue_date);

            $draft_document_custom_property_view->amount_as_words = $this->assistant->number->convertNumberToWordEn($draft_document->net_payable_amount);





            $draft_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);

            if ($draft_document_custom_property_view->support_images){
                $draft_document_custom_property_view->support_image_available = 1;
            }
            $draft_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$draft_document->issue_date);


        }
        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($draft_document->receiver_id,'','','',$draft_document->branch_id);


        return array_merge(
            $this->assistant->crud->object_vars_by_model(new \App\SaleDraft\Model\SaleDraftRequisitionDocumentView(),$draft_document)
            ,get_object_vars($draft_document_custom_property_view)
            ,$document_action_permissions,
            $maintainer_info);


    }




}