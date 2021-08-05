<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:23 PM
 */

class SaleItem
{
    public $model;
    public $assistant;

    use \App\SaleItem\Model\SaleItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleItem\Model\SaleItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_sale_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_sale_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleItem\Model\SaleItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_sale_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_sale_items.unit_id  
        where invoice_sale_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        return $this->assistant->crud->retriever("invoice_sale_items",$columns,$sql,$data,true);

    }

}