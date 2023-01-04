<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class DeliveryChallanItemWarrantySerial
{
    public $model;
    public $assistant;

    use \App\DeliveryChallanItemWarrantySerial\Model\DeliveryChallanItemWarrantySerialTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\DeliveryChallanItemWarrantySerial\Model\DeliveryChallanItemWarrantySerial();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $create = $this->assistant->crud->creator("invoice_delivery_challan_item_warranty_serials",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function get_multiple_invoice_delivery_challan_item_warranty_serials($document_item_row_ids){
        $columns = $this->assistant->crud->columns_by_model(new \App\DeliveryChallanItemWarrantySerial\Model\DeliveryChallanItemWarrantySerialDocumentView());
        $join_ids = $this->assistant->crud->sql_in_maker($document_item_row_ids);
        $sql = "left join item_warranty_serials on  item_warranty_serials.id = invoice_delivery_challan_item_warranty_serials.warranty_serial 
        where invoice_delivery_challan_item_warranty_serials.document_item_row_id in($join_ids) ";
        $data = array(
        );

        return $this->assistant->crud->retriever("invoice_delivery_challan_item_warranty_serials",$columns,$sql,$data,true);
    }

    public function item_adjusted($document_item_row_id,$warranty_serial,$adjustment=1){
        return $this->assistant->crud->modifier("invoice_delivery_challan_item_warranty_serials",
            "adjusted = :adjusted 
            where document_item_row_id = :document_item_row_id 
            and warranty_serial = :warranty_serial
            "
            ,array(
                ":adjusted" => $adjustment,
                ":warranty_serial" => $warranty_serial,
                ":document_item_row_id" => $document_item_row_id
            ));

    }


}