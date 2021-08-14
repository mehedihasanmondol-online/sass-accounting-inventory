<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 5:01 PM
 */

class UndeliveredCancelItem
{
    public $model;
    public $assistant;

    use \App\SaleUndeliveredCancelItem\Model\SaleUndeliveredCancelItemTrait;


    public function __construct($connection = null)
    {
        $this->model = new App\SaleUndeliveredCancelItem\Model\SaleUndeliveredCancelItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_undelivered_cancel_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_delivery_challan_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\DeliveryChallanItem\Model\DeliveryChallanItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_undelivered_cancel_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_undelivered_cancel_items.unit_id  
        where invoice_undelivered_cancel_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_undelivered_cancel_items",$columns,$sql,$data,true);

        return $result;

    }
}