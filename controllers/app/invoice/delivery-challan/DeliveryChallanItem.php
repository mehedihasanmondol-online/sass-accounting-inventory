<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/8/2021
 * Time: 1:43 PM
 */

class DeliveryChallanItem
{
    public $model;
    public $assistant;

    use \App\DeliveryChallanItem\Model\DeliveryChallanItemTrait;


    public function __construct($connection = null)
    {
        $this->model = new App\DeliveryChallanItem\Model\DeliveryChallanItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_delivery_challan_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_delivery_challan_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\DeliveryChallanItem\Model\DeliveryChallanItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_delivery_challan_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_delivery_challan_items.unit_id  
        where invoice_delivery_challan_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_delivery_challan_items",$columns,$sql,$data,true);
        foreach ($result as $index => $item){
            $result[$index]['return_possibility'] = 0;
            $result[$index]['line_action'] = 0;
            $result[$index]['adjustable_quantity'] = $item['flat_quantity'] - ($item['change_in_quantity'] + $item['return_quantity']);

            if ($result[$index]['adjustable_quantity']){
                $result[$index]['line_action'] = 1;
            }
            if ($result[$index]['invoice_bonus_quantity_avilable']){
                $result[$index]['line_action'] = 0;
            }
        }
        return $result;

    }
}