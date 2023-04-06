<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class PurchaseDraftCustomField
{
    public $model;
    public $assistant;
    public $assigned = 0;

    use \App\PurchaseCustomField\Model\PurchaseCustomFieldTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\PurchaseDraftCustomField\Model\PurchaseDraftCustomField();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseDraftCustomField\Model\PurchaseDraftCustomFieldView());
        $sql = "
        where bill_draft_purchase_custom_fields.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_draft_purchase_custom_fields",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }

        return true;

    }

    public function create(){
        $create = $this->assistant->crud->creator("bill_draft_purchase_custom_fields",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function get_purchase_custom_fields($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseDraftCustomField\Model\PurchaseDraftCustomFieldView());

        $sql = "
        where bill_draft_purchase_custom_fields.document_id = :document_id ";
        $data = array(
            ":document_id" => $document_id
        );

        return $this->assistant->crud->retriever("bill_draft_purchase_custom_fields",$columns,$sql,$data);
    }

}