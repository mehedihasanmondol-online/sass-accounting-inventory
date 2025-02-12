<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 10:05 AM
 */

class DocumentApprover
{
    public $model;
    public $assistant;

    use \App\Approver\Model\ApproverTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\Approver\Model\Approver();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $this->assistant->crud->creator("stock_requisition_authorizers",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_approvers($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Approver\Model\ApproverView());
        $sql = "left join profiles as approver_profile on approver_profile.user_id = stock_requisition_authorizers.user_id 
        left join admins on admins.user_id = stock_requisition_authorizers.user_id 
        where stock_requisition_authorizers.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        return $this->assistant->crud->retriever("stock_requisition_authorizers",$columns,$sql,$data,true);
    }

    public function is_approver_exist($document_id,$user_id){
        return $this->assistant->crud->retriever("stock_requisition_authorizers",
        "id",
        "where user_id = :user_id and document_id = :document_id and active = 1",
        array(
            ':user_id' => $user_id,
            ':document_id' => $document_id,
        )
        );
    }

    public function get_approver_names($document_id,$approvers=array()){
        $approver_names = array();
        if (!$approvers){
            $approvers = $this->get_approvers($document_id);
        }

        foreach ($approvers as $approver){
            $approver_names[] = $approver['approver_name'];
        }
        return join(", ",$approver_names);
    }

    public function get_approver_ids($document_id,$approvers=array()){
        $approver_ids = array();
        if (!$approvers){
            $approvers = $this->get_approvers($document_id);
        }

        foreach ($approvers as $approver){
            $approver_ids[] = $approver['approver'];
        }
        return join(",",$approver_ids);
    }
    public function remove_approvers($document_id){
        return $this->assistant->crud->deleter("stock_requisition_authorizers","where document_id = :document_id",array(
            ":document_id" => $document_id
        ));
    }

}