<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class PurchaseDraftItem
{
    public $model;
    public $assistant;

    use \App\PurchaseItem\Model\PurchaseItemTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\PurchaseDraftItem\Model\PurchaseDraftItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("bill_draft_purchase_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }
    public function get_copy_purchase_draft_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseDraftItem\Model\PurchaseDraftCopyItemView());
        $sql = " 
        where bill_draft_purchase_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        return $result = $this->assistant->crud->retriever("bill_draft_purchase_items",$columns,$sql,$data,true);
    }
    public function get_draft_purchase_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseDraftItem\Model\PurchaseItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_draft_purchase_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_draft_purchase_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join documents on documents.document_id = bill_draft_purchase_items.document_id 
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_draft_purchase_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_draft_purchase_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join lc_shipment_items on lc_shipment_items.id = bill_draft_purchase_items.shipment_item_row_id 
        
       
        where bill_draft_purchase_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_draft_purchase_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item) {
            $purchase_draft_document_item = new \App\PurchaseDraftItem\Model\PurchaseItemDocumentView();
            foreach ($item as $key => $value) {
                $purchase_draft_document_item->$key = $value;
            }

            $purchase_draft_document_item->quantity = $this->assistant->number->amount($purchase_draft_document_item->quantity);

            $purchase_draft_document_item->rate = $this->assistant->number->amount($purchase_draft_document_item->rate, 2);

            $result[$index] = $this->assistant->crud->object_vars_by_model(new \App\PurchaseDraftItem\Model\PurchaseItemDocumentView(),$purchase_draft_document_item);
        }



        return $result;
    }
    public function remove_draft_purchase_items($document_id){
        return $this->assistant->crud->deleter("bill_draft_purchase_items","where document_id = :document_id",array(
            ":document_id" => $document_id
        ));
    }

}