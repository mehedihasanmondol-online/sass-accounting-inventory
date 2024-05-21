<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 10:48 AM
 */

namespace App\PayStructure\Model;


trait PayStructureTrait
{
    public $id = "";
    public $title = "";
    public $designation = "";
    public $basic_amount = "";
    public $service_hour = "";
    public $time = "";
    public $active = "";
    public $late_pay_off_rule_category = "";
    public $late_pay_off_rule_status = "";
    public $early_out_pay_off_rule_status = "";
    public $early_out_pay_off_rule_category = "";
    public $over_time_pay_off_rule_category = "";
    public $over_time_pay_off_rule_status = "";
    public $user_id = "";
    public $visibility = "";
    public $attendance_bonus_status = "";
    public $attendance_bonus_day = "";
    public $attendance_bonus_amount = "";
    public $extra_benefit_status = "";
    public $extra_benefit_hour = "";
    public $extra_benefit_amount = "";

}

class PayStructure{
    use PayStructureTrait;
}

class PayStructureSchema implements \ModelInterface{
    use PayStructureTrait;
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

class PayStructureView extends PayStructure {
    public $designation_name = "designation_tag.tag as designation_name";
    public function __construct()
    {
        $this->id = "pay_structure_templates.id";
        $this->title = "pay_structure_templates.title";
        $this->designation = "pay_structure_templates.designation";
        $this->basic_amount = "pay_structure_templates.basic_amount";
        $this->service_hour = "pay_structure_templates.service_hour";
        $this->active = "pay_structure_templates.active";
        $this->late_pay_off_rule_category = "pay_structure_templates.late_pay_off_rule_category";
        $this->late_pay_off_rule_status = "pay_structure_templates.late_pay_off_rule_status";
        $this->early_out_pay_off_rule_category = "pay_structure_templates.early_out_pay_off_rule_category";
        $this->early_out_pay_off_rule_status = "pay_structure_templates.early_out_pay_off_rule_status";
        $this->over_time_pay_off_rule_status = "pay_structure_templates.over_time_pay_off_rule_status";
        $this->over_time_pay_off_rule_category = "pay_structure_templates.over_time_pay_off_rule_category";
        $this->user_id = "pay_structure_templates.user_id";
        $this->attendance_bonus_status = "pay_structure_templates.attendance_bonus_status";
        $this->attendance_bonus_day = "pay_structure_templates.attendance_bonus_day";
        $this->attendance_bonus_amount = "pay_structure_templates.attendance_bonus_amount";
        $this->extra_benefit_status = "pay_structure_templates.extra_benefit_status";
        $this->extra_benefit_hour = "pay_structure_templates.extra_benefit_hour";
        $this->extra_benefit_amount = "pay_structure_templates.extra_benefit_amount";


    }
}

class PayStructureDataTableView extends PayStructure {
    public function __construct()
    {
        $this->id = "pay_structure_templates.id";
        $this->title = "pay_structure_templates.title";
        $this->designation = "pay_structure_templates.designation";
        $this->basic_amount = "pay_structure_templates.basic_amount";
        $this->service_hour = "pay_structure_templates.service_hour";
        $this->active = "pay_structure_templates.active";
        $this->time = "pay_structure_templates.time";



    }
}

class PayStructurePropertyView extends PayStructureView {
    public $items = true;
    public $late_pay_off_rules = true;
    public $early_out_pay_off_rules = true;
    public $over_time_pay_off_rules = true;


}
