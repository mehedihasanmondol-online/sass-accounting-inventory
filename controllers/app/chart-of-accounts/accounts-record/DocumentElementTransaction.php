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

    public function get_transactions_by_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\DocumentElementTransaction\Model\DocumentElementTransactionView());
        $sql = "  where document_element_transactions.document_id = :document_id ";
        $data = array(
            ":document_id" => $document_id,
        );

        return $this->assistant->crud->retriever("document_element_transactions",$columns,$sql,$data,true);


    }
}