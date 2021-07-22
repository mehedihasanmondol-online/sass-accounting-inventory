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

    public $request_list = array();
    public $element_ids = array();
    public $account_ids = array();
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
    public function create(){
        return $this->assistant->crud->creator("document_elements_in_accounts",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function add(){

    }
    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_element_ids' => 'array',
            'document_element_ids.*' => 'required',
            'account_ids' => 'array',
            'account_ids.*' => 'required',
            'business_type_id' => 'required',
        ];
        $validation = $validation_instance->validate($rules);
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){

        $this->element_ids = $_REQUEST['document_element_ids'] ?? $this->element_ids;
        $this->account_ids = $_REQUEST['account_ids'] ?? $this->account_ids;
        $this->business_type_id = $_REQUEST['business_type_id'] ?? $this->business_type_id;

        return true;
    }

}