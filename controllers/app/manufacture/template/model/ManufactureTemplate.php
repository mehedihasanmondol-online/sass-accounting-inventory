<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:12 AM
 */

namespace App\ManufactureTemplate\Model;


trait ManufactureTemplateTrait
{
    public $id = "";
    public $job_title = "";
    public $template_id = "";
    public $pipeline_processing = "";
    public $note = "";
    public $active = "";
    public $time = "";
    public $labor_cost = "";
    public $transport_cost = "";
    public $other_cost = "";
    public $set_number = "";
    public $customer_id = "";
    public $workflow_id = "";
    public $workflow_start_date = "";
    public $workflow_end_date = "";

}

class ManufactureTemplate
{
    use ManufactureTemplateTrait;

}

class ManufactureTemplateSchema implements \ModelInterface {
    use ManufactureTemplateTrait;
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


class ManufactureTemplateView extends ManufactureTemplate {
    public function __construct()
    {
        $this->id = "manufacture_templates.id";
        $this->job_title = "manufacture_templates.job_title";
        $this->template_id = "manufacture_templates.template_id";
        $this->pipeline_processing = "manufacture_templates.pipeline_processing";
        $this->note = "manufacture_templates.note";
        $this->active = "manufacture_templates.active";
        $this->time = "manufacture_templates.time";
        $this->labor_cost = "manufacture_templates.labor_cost";
        $this->transport_cost = "manufacture_templates.transport_cost";
        $this->other_cost = "manufacture_templates.other_cost";
        $this->set_number = "manufacture_templates.set_number";
        $this->customer_id = "manufacture_templates.customer_id";
        $this->workflow_id = "manufacture_templates.workflow_id";
        $this->workflow_start_date = "manufacture_templates.workflow_start_date";
        $this->workflow_end_date = "manufacture_templates.workflow_end_date";

    }
}

class ManufactureTemplateSelectizeView extends ManufactureTemplate {
    public function __construct()
    {
        $this->id = "manufacture_templates.id";
        $this->job_title = "manufacture_templates.job_title";
        $this->template_id = "manufacture_templates.template_id";

    }
}

class ManufactureTemplatePropertyView extends ManufactureTemplateView {
    public $raw_materials = true;
    public $finish_goods = true;
    public $pipeline_items = true;
    public $calculation = true;


}
