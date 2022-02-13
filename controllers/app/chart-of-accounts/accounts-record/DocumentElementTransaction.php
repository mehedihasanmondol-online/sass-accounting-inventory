<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 6:14 PM
 */

class DocumentElementTransaction
{
    public $model;
    public $assistant;

    use \App\DocumentElementTransaction\Model\DocumentElementTransactionTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\DocumentElementTransaction\Model\DocumentElementTransaction();
        $this->assistant = new CommonAssistant($connection);
    }


    public function create(){
        //save
        $this->assistant->crud->creator("document_element_transactions",$this->assistant->crud->prepare_insert_data($this->model,$this));

        return true;
    }
}