<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class DamageItemWarrantySerial
{
    public $model;
    public $assistant;

    use \App\DamageItemWarrantySerial\Model\DamageItemWarrantySerialTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\DamageItemWarrantySerial\Model\DamageItemWarrantySerial();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $create = $this->assistant->crud->creator("bill_damage_out_item_warranty_serials",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function get_multiple_bill_damage_out_item_warranty_serials($document_item_row_ids){
        $columns = $this->assistant->crud->columns_by_model(new \App\DamageItemWarrantySerial\Model\DamageItemWarrantySerialDocumentView());
        $join_ids = $this->assistant->crud->sql_in_maker($document_item_row_ids);
        $sql = "left join item_warranty_serials on  item_warranty_serials.id = bill_damage_out_item_warranty_serials.warranty_serial 
        where bill_damage_out_item_warranty_serials.document_item_row_id in($join_ids) ";
        $data = array(
        );

        return $this->assistant->crud->retriever("bill_damage_out_item_warranty_serials",$columns,$sql,$data,true);
    }

    public function item_adjusted($document_item_row_id,$warranty_serial){
        return $this->assistant->crud->modifier("bill_damage_out_item_warranty_serials",
            "adjusted = :adjusted 
            where document_item_row_id = :document_item_row_id 
            and warranty_serial = :warranty_serial
            "
            ,array(
                ":adjusted" => 1,
                ":warranty_serial" => $warranty_serial,
                ":document_item_row_id" => $document_item_row_id
            ));

    }


}