<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/19/2021
 * Time: 12:07 PM
 */

class SaleChangeOutItem
{
    public $model;
    public $assistant;

    use \App\SaleChangeOutItem\Model\SaleChangeOutItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleChangeOutItem\Model\SaleChangeOutItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_delivery_change_out_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_change_out_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\SaleChangeOutItem\Model\SaleChangeOutItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_delivery_change_out_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_delivery_change_out_items.unit_id  
        left join documents as challan_document on challan_document.document_id = invoice_delivery_change_out_items.challan_id 
        where invoice_delivery_change_out_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_delivery_change_out_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $change_out_document_item = new \App\SaleChangeOutItem\Model\SaleChangeOutItemDocumentView();
            foreach ($item as $key => $value){
                $change_out_document_item->$key = $value;
            }
            $change_out_document_item->line_total = $this->assistant->number->amount($change_out_document_item->line_total,2);
            $change_out_document_item->rate = $this->assistant->number->amount($change_out_document_item->rate,2);
            $change_out_document_item->quantity = $this->assistant->number->amount($change_out_document_item->quantity);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleChangeOutItem\Model\SaleChangeOutItemDocumentView(),$change_out_document_item));

        }

        return $result;

    }
}