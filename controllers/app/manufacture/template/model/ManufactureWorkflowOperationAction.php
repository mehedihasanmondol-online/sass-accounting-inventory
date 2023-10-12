<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:25 AM
 */

namespace App\ManufactureWorkflowOperationAction\Model;


trait ManufactureWorkflowOperationActionTrait{
    public $id = "";
    public $operation_id = "";
    public $action_name = "";
    public $admin_id = "";
    public $start_date = "";
    public $end_date = "";
    public $status = "";
    public $comment = "";
}

class ManufactureWorkflowOperationAction
{
    use ManufactureWorkflowOperationActionTrait;
}
class ManufactureWorkflowOperationActionSchema implements \ModelInterface {
    use ManufactureWorkflowOperationActionTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ManufactureWorkflowOperationActionView extends ManufactureWorkflowOperationAction {
    public function __construct()
    {
        $this->id = "manufacture_workflow_operation_actions.id";
        $this->operation_id = "manufacture_workflow_operation_actions.operation_id";
        $this->action_name = "manufacture_workflow_operation_actions.action_name";
        $this->admin_id = "manufacture_workflow_operation_actions.admin_id";
        $this->start_date = "manufacture_workflow_operation_actions.start_date";
        $this->end_date = "manufacture_workflow_operation_actions.end_date";
    }
}


class ManufactureWorkflowOperationActionListView extends ManufactureWorkflowOperationAction {
    public $admin_name = "profiles.name as admin_name";
    public $admin_image = "profiles.image as admin_image";
    public $designation = "designation_tag.tag as designation";
    public $notes = "(select GROUP_CONCAT(manufacture_workflow_operation_action_notes.note) as notes from manufacture_workflow_operation_action_notes where action_id = manufacture_workflow_operation_actions.id group by manufacture_workflow_operation_action_notes.action_id ) as notes";

    public function __construct()
    {
        $this->id = "manufacture_workflow_operation_actions.id";
        $this->operation_id = "manufacture_workflow_operation_actions.operation_id";
        $this->action_name = "manufacture_workflow_operation_actions.action_name";
        $this->admin_id = "manufacture_workflow_operation_actions.admin_id";
        $this->start_date = "manufacture_workflow_operation_actions.start_date";
        $this->end_date = "manufacture_workflow_operation_actions.end_date";
        $this->status = "manufacture_workflow_operation_actions.status";
        $this->comment = "manufacture_workflow_operation_actions.comment";
    }
}


class ManufactureWorkflowOperationActionCopyView extends ManufactureWorkflowOperationAction {
    public function __construct()
    {
        $this->id = "manufacture_workflow_operation_actions.id";
        $this->operation_id = "manufacture_workflow_operation_actions.operation_id";
        $this->action_name = "manufacture_workflow_operation_actions.action_name";
        $this->admin_id = "manufacture_workflow_operation_actions.admin_id";
        $this->start_date = "manufacture_workflow_operation_actions.start_date";
        $this->end_date = "manufacture_workflow_operation_actions.end_date";
    }
}



