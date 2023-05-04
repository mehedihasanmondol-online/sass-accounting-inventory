<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class PurchaseCustomField
{
    public $model;
    public $assistant;
    public $assigned = 0;

    use \App\PurchaseCustomField\Model\PurchaseCustomFieldTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\PurchaseCustomField\Model\PurchaseCustomField();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseCustomField\Model\PurchaseCustomFieldView());
        $sql = "
        where bill_purchase_custom_fields.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_purchase_custom_fields",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }

        return true;

    }

    public function create(){
        $create = $this->assistant->crud->creator("bill_purchase_custom_fields",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function get_purchase_custom_fields($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseCustomField\Model\PurchaseCustomFieldView());

        $sql = "
        where bill_purchase_custom_fields.document_id = :document_id ";
        $data = array(
            ":document_id" => $document_id
        );

        $result = $this->assistant->crud->retriever("bill_purchase_custom_fields",$columns,$sql,$data);

        if ($result){
            $result['cnf_cost'] = $this->assistant->number->amount($result['cnf_cost']);
            $result['customs_duty_cost'] = $this->assistant->number->amount($result['customs_duty_cost']);
            $result['air_freight_cost'] = $this->assistant->number->amount($result['air_freight_cost']);
            $result['lc_charge'] = $this->assistant->number->amount($result['lc_charge']);
            $result['international_transport_cost'] = $this->assistant->number->amount($result['international_transport_cost']);
            $result['international_warehouse_cost'] = $this->assistant->number->amount($result['international_warehouse_cost']);
            $result['local_transport_cost'] = $this->assistant->number->amount($result['local_transport_cost']);
            $result['local_office_cost'] = $this->assistant->number->amount($result['local_office_cost']);
            $result['local_labor_cost'] = $this->assistant->number->amount($result['local_labor_cost']);
            $result['other_cost'] = $this->assistant->number->amount($result['other_cost']);
        }
        return $result;
    }

}