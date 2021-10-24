<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/5/2021
 * Time: 2:35 PM
 */

class SaleRecord
{
    public $model;
    public $assistant;

    use \App\SaleRecord\Model\SaleRecordTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\SaleRecord\Model\SaleRecord();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $this->assistant->crud->creator("user_sales_records",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }
    public function update(){
        return $this->assistant->crud->modifier("user_sales_records","where document_id = :document_id",array(
            "updates" => array(
                "user_id" => $this->user_id
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

}