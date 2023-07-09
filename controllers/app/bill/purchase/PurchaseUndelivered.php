<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 11:06 AM
 */

class PurchaseUndelivered
{

    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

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

        $columns = $this->assistant->crud->columns_by_model(new \App\Purchase\Model\PurchaseBasicView());
        $sql = "left join documents on documents.document_id = bill_purchases.document_id 
        left join profiles as customer_profile on customer_profile.user_id = documents.receiver_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        where documents.active != :delete  and bill_purchases.deliverable = :deliverable_status and documents.branch_id = :branch_id ";
        $data = array(
            ":delete" => 2,
            ":branch_id" => $this->assistant->client->logged_branch_id(),
            ":deliverable_status" => 1,
        );
        if ($document_id){
            $sql .= ' and bill_purchases.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }

        if ($receiver_id){
            $sql .= ' and documents.receiver_id = :receiver_id ';
            $data[':receiver_id'] = $receiver_id;
        }
        
        if ($search_keyword){
            $sql .= " and 
            ( 
            creator_profile.name like :purchase_person_keyword or 
            customer_profile.name like :customer_keyword or 
            customer_profile.mobile like :customer_mobile_keyword or 
            bill_purchases.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":purchase_person_keyword" => "%$search_keyword%",
                ":customer_keyword" => "%$search_keyword%",
                ":customer_mobile_keyword" => "%$search_keyword%",
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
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
                $debugger->data[$index]['delivery_status_switch'] = 0;
                $debugger->data[$index]['document_check_switch'] = 0;
                $debugger->data[$index]['member_id'] = "U".$item['member_id'];
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['delivery_status_switch'] = 0;
            $debugger->data['document_check_switch'] = 0;
            $debugger->data['member_id'] = "U".$debugger->data['member_id'];
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_undelivered_purchase_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\Purchase\Model\UndeliveredPurchaseDocumentView());
        $sql = " left join documents on documents.document_id = bill_purchases.document_id 
     
        where bill_purchases.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );


        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $purchase_document = new \App\Purchase\Model\UndeliveredPurchaseDocumentView();

        foreach ($this->assistant->crud->retriever("bill_purchases",$columns,$sql,$data) as $key => $value){
            $purchase_document->$key = $value;
        }

        $purchase_document_custom_property_view = new \App\Purchase\Model\UndeliveredPurchaseDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $invoice_instance = new InvoiceType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => 20 /// 1 = purchase
        ));

        if ($filter){
            $purchase_document_custom_property_view->document_type_option_name = $filter['name'];
        }

        if ($purchase_document->document_id){
            $purchase_document_custom_property_view->different_date = 0;
            $purchase_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$purchase_document->time);
            $purchase_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$purchase_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$purchase_document->time) != $this->assistant->time->text_date_time("Y-m-d",$purchase_document->issue_date)){
                $purchase_document_custom_property_view->different_date = 1;
                $purchase_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$purchase_document->time);

            }
            $purchase_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $purchase_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$purchase_document->issue_date);

            $coordinators = $coordinator_instance->get_coordinators($document_id);
            $purchase_document_custom_property_view->coordinator_names = $coordinator_instance->get_coordinator_names($document_id,$coordinators);
            $purchase_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id,$coordinators);
            $purchase_document_custom_property_view->items = $this->get_undelivered_purchase_items($document_id);
            $purchase_document_custom_property_view->purchase_member_id = $purchase_document->member_id;
            $purchase_document->member_id = "U".$purchase_document->member_id;

        }
        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($purchase_document->receiver_id,$purchase_document->creator_id,$purchase_document->check_user_id,"",$purchase_document->branch_id);

        return array_merge($this->assistant->crud->object_vars_by_model(new \App\Purchase\Model\UndeliveredPurchaseDocumentView(),$purchase_document),get_object_vars($purchase_document_custom_property_view),$maintainer_info);
    }

    public function get_undelivered_purchase_items($document_id){
        $items = array();
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_items = $purchase_item_instance->get_purchase_items($document_id);
        $item_ids = array();
        foreach ($purchase_items as $item){
            $item_ids[] = $item['item_id'];
        }
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $items_units = $unit_instance->get_multiple_item_units($item_ids);
        $number_instance = new NumberAction();
        foreach ($purchase_items as $item){
            if ($item['adjustable_quantity']){
                $new_item = array(
                    "undelivered_quantity" => $number_instance->amount($item['adjustable_quantity']),
                    "name" => $item['name'],
                    "code" => $item['code'],
                    "id" => $item['id'],
                    "model_number" => $item['model_number'],
                    "bag_size" => $item['bag_size'],
                    "bangla_item_name" => $item['bangla_item_name'],
                    "size" => $item['size'],
                    "inventory_type" => $item['inventory_type'],
                    "unit_id" => $item['unit_id'],
                    "default_unit_id" => $item['default_unit_id'],
                    "rate" => $item['rate'],
                    "branch_item_id" => $item['branch_item_id'],
                    "branch_item_size_id" => $item['branch_item_size_id'],
                    "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
                    "item_id" => $item['item_id'],
                    "brand" => $item['brand'],
                    "default_unit_name" => $item['default_unit_name'],
                    "unit_name" => $item['unit_name'],
                    "document_member_id" => $item['document_member_id'],
                    "document_id" => $item['document_id'],
                    "line_action" => $number_instance->amount($item['adjustable_quantity']) ? 1 : 0
                );
                $new_item['line_action'] = $new_item['undelivered_quantity'] ? 1 : 0;

                //// flat quantities value will be an copy by selected unit
                $new_item['selected_unit_undelivered_quantity'] = $unit_instance->item_unit_quantity($new_item['undelivered_quantity'],$item['default_unit_id'],$item['unit_id'],$array_instance->query_in_array(
                    $items_units,array(
                    "item_id" => $item['item_id']
                ),true
                ),$item['default_unit_id']);


                $items[] = $new_item;
            }
        }
        return $items;
    }

}