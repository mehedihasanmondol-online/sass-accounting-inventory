<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class ManufactureWorkflowOperationActionNote
{
    public $model;
    public $assistant;

    use \App\ManufactureWorkflowOperationActionNote\Model\ManufactureWorkflowOperationActionNoteTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\ManufactureWorkflowOperationActionNote\Model\ManufactureWorkflowOperationActionNote();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("manufacture_workflow_operation_action_notes",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_manufacture_workflow_operation_action_notes($operation_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ManufactureWorkflowOperationActionNote\Model\ManufactureWorkflowOperationActionNoteView());
        $sql = " 
        left join profiles on profiles.user_id = manufacture_workflow_operation_action_notes.admin_id  
        where manufacture_workflow_operation_action_notes.operation_id = :operation_id";
        $data = array(
            ":operation_id" => $operation_id,
        );

        return $this->assistant->crud->retriever("manufacture_workflow_operation_action_notes",$columns,$sql,$data,true);

    }

    public function remove_manufacture_workflow_operation_action_notes($operation_id){
        return $this->assistant->crud->deleter("manufacture_workflow_operation_action_notes","where operation_id = :operation_id",array(
            ":operation_id" => $operation_id
        ));
    }
    
}