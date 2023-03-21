<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 5:01 PM
 */

class PurchaseUndeliveredCancelItem
{
    public $model;
    public $assistant;

    use \App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItemTrait;


    public function __construct($connection = null)
    {
        $this->model = new App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("bill_undelivered_cancel_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_cancel_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_undelivered_cancel_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_undelivered_cancel_items.unit_id  
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_undelivered_cancel_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_undelivered_cancel_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join bill_undelivered_cancel_records on bill_undelivered_cancel_records.document_id = bill_undelivered_cancel_items.document_id 
        where bill_undelivered_cancel_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("bill_undelivered_cancel_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $cancel_document_item = new \App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItemDocumentView();
            foreach ($item as $key => $value){
                $cancel_document_item->$key = $value;
            }
            $cancel_document_item->line_total = $this->assistant->number->amount($cancel_document_item->line_total,2);
            $cancel_document_item->rate = $this->assistant->number->amount($cancel_document_item->rate,2);

            $cancel_document_item->quantity = $this->assistant->number->amount($cancel_document_item->quantity);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItemDocumentView(),$cancel_document_item));

        }
        
        return $result;

    }

    public function get_purchase_cancel_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItemPurchaseDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_undelivered_cancel_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_undelivered_cancel_items.unit_id  
        
        left join bill_undelivered_cancel_records on bill_undelivered_cancel_records.document_id = bill_undelivered_cancel_items.document_id 
        left join bill_purchases on bill_undelivered_cancel_records.document_id_of = bill_purchases.document_id  
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_undelivered_cancel_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_undelivered_cancel_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        
        left join documents on documents.document_id = bill_undelivered_cancel_items.document_id 
        where bill_purchases.document_id = :document_id and documents.active != :delete ";
        $data = array(
            ":document_id" => $document_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("bill_undelivered_cancel_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $cancel_document_item = new \App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItemPurchaseDocumentView();
            foreach ($item as $key => $value){
                $cancel_document_item->$key = $value;
            }
            $cancel_document_item->time = $this->assistant->time->text_date_time(TIME_FORMAT,$cancel_document_item->time);
            $cancel_document_item->line_total = $this->assistant->number->amount($cancel_document_item->line_total,2);
            $cancel_document_item->rate = $this->assistant->number->amount($cancel_document_item->rate,2);

            $cancel_document_item->quantity = $this->assistant->number->amount($cancel_document_item->quantity);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseUndeliveredCancelItem\Model\PurchaseUndeliveredCancelItemPurchaseDocumentView(),$cancel_document_item));

        }

        return $result;

    }

}