<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:25 AM
 */

namespace App\ManufactureWorkflowOperationActionNote\Model;


trait ManufactureWorkflowOperationActionNoteTrait{
    public $id = "";
    public $note = "";
    public $time = "";
    public $action_id = "";
    public $operation_id = "";
}

class ManufactureWorkflowOperationActionNote
{
    use ManufactureWorkflowOperationActionNoteTrait;
}
class ManufactureWorkflowOperationActionNoteSchema implements \ModelInterface {
    use ManufactureWorkflowOperationActionNoteTrait;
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

class ManufactureWorkflowOperationActionNoteView extends ManufactureWorkflowOperationActionNote {
    public function __construct()
    {
        $this->id = "manufacture_workflow_operation_action_notes.id";
        $this->note = "manufacture_workflow_operation_action_notes.note";
        $this->time = "manufacture_workflow_operation_action_notes.time";
        $this->action_id = "manufacture_workflow_operation_action_notes.action_id";
    }
}


