<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 4:58 PM
 */

class Accounts
{
    public $model;
    public $assistant;

    use \App\Accounts\Model\AccountsTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\Accounts\Model\Accounts();
        $this->assistant = new CommonAssistant($connection);
    }



    public function create(){
        //save accounts
        $this->assistant->crud->creator("accounts",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
    }

    public function get_document_accounts($document_id,$business_type_id=null){
        $columns = $this->assistant->crud->columns_by_model(new App\Accounts\Model\AccountsDocumentView());
        $sql = "left join accounts_heads on accounts_heads.id = accounts.account_id 
        where document_id = :document_id ";
        $data = array(
            ":document_id" => $document_id,
        );
        if ($business_type_id){
            $sql .= " and accounts_heads.business_type_id = :business_type_id ";
            $data[':business_type_id'] = $business_type_id;
        }
        return $this->assistant->crud->retriever("accounts",$columns,$sql,$data,true);
    }



}