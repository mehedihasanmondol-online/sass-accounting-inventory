<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:02 PM
 */

class StockRequisitionAuthorizer
{
    public $model;
    public $assistant;

    use \Record\StockRequisitionAuthorizer\Model\StockRequisitionAuthorizerTrait;

    public function __construct($connection=null)
    {
        $this->model = new Record\StockRequisitionAuthorizer\Model\StockRequisitionAuthorizer();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new Record\StockRequisitionAuthorizer\Model\StockRequisitionAuthorizerView());
        $sql = "
        where stock_requisition_authorizers.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("stock_requisition_authorizers",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function create(){
        $this->assistant->crud->creator("stock_requisition_authorizers",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_images($support_id){
        $columns = $this->assistant->crud->columns_by_model(new Record\StockRequisitionAuthorizer\Model\StockRequisitionAuthorizerView());
        $sql = "where stock_requisition_authorizers.document_id = :support_id";
        $data = array(
            ":support_id" => $support_id,
        );

        return $this->assistant->crud->retriever("stock_requisition_authorizers",$columns,$sql,$data,true);
    }



}