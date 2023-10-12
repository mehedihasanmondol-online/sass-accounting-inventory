<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class ManufactureWorkflowOperationAction
{
    public $model;
    public $assistant;

    use \App\ManufactureWorkflowOperationAction\Model\ManufactureWorkflowOperationActionTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\ManufactureWorkflowOperationAction\Model\ManufactureWorkflowOperationAction();
        $this->assistant = new CommonAssistant($connection);

    }
    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new \App\ManufactureWorkflowOperationAction\Model\ManufactureWorkflowOperationActionView());
        $sql = "
        where manufacture_workflow_operation_actions.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("manufacture_workflow_operation_actions",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }


    public function create(){
        return $this->assistant->crud->creator("manufacture_workflow_operation_actions",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_manufacture_workflow_operation_actions($operation_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ManufactureWorkflowOperationAction\Model\ManufactureWorkflowOperationActionListView());
        $sql = " 
        left join admins on admins.user_id = manufacture_workflow_operation_actions.admin_id 
        left join profiles on profiles.user_id = manufacture_workflow_operation_actions.admin_id  
        left join tags as designation_tag on designation_tag.id = admins.designation 
        where manufacture_workflow_operation_actions.operation_id = :operation_id";
        $data = array(
            ":operation_id" => $operation_id,
        );

        return $this->assistant->crud->retriever("manufacture_workflow_operation_actions",$columns,$sql,$data,true);

    }

    public function remove_manufacture_workflow_operation_actions($operation_id){
        return $this->assistant->crud->deleter("manufacture_workflow_operation_actions","where operation_id = :operation_id",array(
            ":operation_id" => $operation_id
        ));
    }
    public function get_copy_operation_actions($operation_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ManufactureWorkflowOperationAction\Model\ManufactureWorkflowOperationActionCopyView());
        $sql = " 
        where manufacture_workflow_operation_actions.operation_id = :operation_id";
        $data = array(
            ":operation_id" => $operation_id,
        );
        return $result = $this->assistant->crud->retriever("manufacture_workflow_operation_actions",$columns,$sql,$data,true);
    }

    public function update($id,$fields){
        $sql = "where id = :id ";
        return $this->assistant->crud->modifier("manufacture_workflow_operation_actions",$sql,array(
            'updates' => $fields,
            "condition_data" => array(
                ":id" => $id,
            )
        ));
    }

}