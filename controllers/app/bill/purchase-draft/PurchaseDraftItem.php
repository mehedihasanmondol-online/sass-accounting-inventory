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

    public function get_draft_purchase_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseDraftItem\Model\PurchaseDraftCopyItemView());
        $sql = " 
        where bill_draft_purchase_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_draft_purchase_items",$columns,$sql,$data,true);
        foreach ($result as $index => $item) {
            $purchase_draft_document_item = new \App\PurchaseDraftItem\Model\PurchaseDraftCopyItemView();
            foreach ($item as $key => $value) {
                $purchase_draft_document_item->$key = $value;
            }

            $purchase_draft_document_item->quantity = $this->assistant->number->amount($purchase_draft_document_item->quantity);

            $purchase_draft_document_item->rate = $this->assistant->number->amount($purchase_draft_document_item->rate, 2);

            $result[$index] = $this->assistant->crud->object_vars_by_model(new \App\PurchaseDraftItem\Model\PurchaseDraftCopyItemView(),$purchase_draft_document_item);
        }
        return $result;
    }
    public function remove_draft_purchase_items($document_id){
        return $this->assistant->crud->deleter("bill_draft_purchase_items","where document_id = :document_id",array(
            ":document_id" => $document_id
        ));
    }

}