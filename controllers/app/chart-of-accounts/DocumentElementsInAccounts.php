<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/22/2021
 * Time: 2:03 PM
 */

class DocumentElementsInAccounts
{
    public $model;
    public $assistant;

    use \App\DocumentElementsInAccounts\Model\DocumentElementsInAccountsTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\DocumentElementsInAccounts\Model\DocumentElementsInAccounts();
        $this->assistant = new CommonAssistant($connection);
    }

    public function get_document_element_maps($business_type_id){
        $columns = $this->assistant->crud->columns_by_model(new App\DocumentElementsInAccounts\Model\DocumentElementsInAccountsView());
        $sql = "where business_type_id = :business_type_id ";
        $data = array(
            ":business_type_id" => $business_type_id,
        );
        return $this->assistant->crud->retriever("document_elements_in_accounts",$columns,$sql,$data,true);

    }

    public function clear_document_element_maps($business_type_id){
        $sql = "where business_type_id = :business_type_id ";
        return $this->assistant->crud->deleter("document_elements_in_accounts",$sql,array(
            ":business_type_id" => $business_type_id
        ));

    }
    public function add(){
        return $this->assistant->crud->creator("document_elements_in_accounts",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

}