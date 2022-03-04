<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:23 AM
 */

class AdvancePaymentAdjustment
{
    private $model;
    public $assistant;

    use \App\AdvancePaymentAdjustment\Model\AdvancePaymentAdjustmentTrait;
    use ActivityActionTrait;
    

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\AdvancePaymentAdjustment\Model\AdvancePaymentAdjustment();

    }
    

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\AdvancePaymentAdjustment\Model\AdvancePaymentAdjustmentView());
        $sql = "
        where advance_payment_adjustments.document_id = :document_id ";
        $result = $this->assistant->crud->retriever("advance_payment_adjustments",$columns,$sql,array(
            ":document_id" => $document_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        return true;
    }



    public function create(){
        //save AdvancePaymentAdjustment
        $this->assistant->crud->creator("advance_payment_adjustments",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }


    public function update_status($document_id,$status){
        return $this->assistant->crud->modifier("advance_payment_adjustments","where document_id = :document_id",array(
            "updates" => array(
                "active" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }

    public function update_remain($document_id,$amount,$status){
        return $this->assistant->crud->modifier("advance_payment_adjustments","where document_id = :document_id",array(
            "updates" => array(
                "active" => $status,
                "remain_amount" => $amount,
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }


}