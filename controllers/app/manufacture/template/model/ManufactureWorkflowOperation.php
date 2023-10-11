<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:12 AM
 */

namespace App\ManufactureWorkflowOperation\Model;


trait ManufactureWorkflowOperationTrait
{
    public $id = "";
    public $template_id = "";
    public $operation_name = "";
    public $time = "";
    public $active = "";

}

class ManufactureWorkflowOperation
{
    use ManufactureWorkflowOperationTrait;
}

class ManufactureWorkflowOperationSchema implements \ModelInterface {
    use ManufactureWorkflowOperationTrait;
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


class ManufactureWorkflowOperationView extends ManufactureWorkflowOperation {
    public function __construct()
    {
        $this->id = "manufacture_workflow_operations.id";
        $this->template_id = "manufacture_workflow_operations.template_id";
        $this->operation_name = "manufacture_workflow_operations.operation_name";
        $this->time = "manufacture_workflow_operations.time";

    }
}


class ManufactureWorkflowOperationPropertyView extends ManufactureWorkflowOperationView {
    public $actions = true;

}

class ManufactureWorkflowOperationCopyView extends ManufactureWorkflowOperation {
    public function __construct()
    {
        $this->id = "manufacture_workflow_operations.id";
        $this->template_id = "manufacture_workflow_operations.template_id";
        $this->operation_name = "manufacture_workflow_operations.operation_name";
        $this->time = "manufacture_workflow_operations.time";
        $this->active = "manufacture_workflow_operations.active";
    }
}
