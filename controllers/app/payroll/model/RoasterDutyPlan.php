<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 10:48 AM
 */

namespace App\RoasterDutyPlan\Model;


trait RoasterDutyPlanTrait
{
    public $id = "";
    public $day_0 = "";
    public $day_1 = "";
    public $day_2 = "";
    public $day_3 = "";
    public $day_4 = "";
    public $day_5 = "";
    public $day_6 = "";
    public $user_id = "";
    public $time = "";
    public $active = "";
    public $start_date = "";
    public $end_date = "";

}

class RoasterDutyPlan{
    use RoasterDutyPlanTrait;
}

class RoasterDutyPlanSchema implements \ModelInterface{
    use RoasterDutyPlanTrait;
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

class RoasterDutyPlanView extends RoasterDutyPlan {
    public function __construct()
    {
        $this->id = "roaster_duty_plans.id";
        $this->user_id = "roaster_duty_plans.user_id";
        $this->active = "roaster_duty_plans.active";
        $this->day_0 = "roaster_duty_plans.day_0";
        $this->day_1 = "roaster_duty_plans.day_1";
        $this->day_2 = "roaster_duty_plans.day_2";
        $this->day_3 = "roaster_duty_plans.day_3";
        $this->day_4 = "roaster_duty_plans.day_4";
        $this->day_5 = "roaster_duty_plans.day_5";
        $this->day_6 = "roaster_duty_plans.day_6";
        $this->start_date = "roaster_duty_plans.start_date";
        $this->end_date = "roaster_duty_plans.end_date";
    }
}

class RoasterDutyPlanReportView extends RoasterDutyPlan {
    public $designation_id = "designation_tag.tag as designation";
    public $name = "profiles.name as user_name";
    public $member_id = "profiles.member_id as member_id";
    public $plan_generated = "case when roaster_duty_plans.id is null then 0 else 1 end as plan_generated";
    public $shift_assigned = "case when shifts.id is null then 0 else 1 end as shift_assigned";

    public function __construct()
    {
        $this->id = "roaster_duty_plans.id";
        $this->user_id = "admins.user_id";
        $this->active = "roaster_duty_plans.active";
        $this->day_0 = "roaster_duty_plans.day_0";
        $this->day_1 = "roaster_duty_plans.day_1";
        $this->day_2 = "roaster_duty_plans.day_2";
        $this->day_3 = "roaster_duty_plans.day_3";
        $this->day_4 = "roaster_duty_plans.day_4";
        $this->day_5 = "roaster_duty_plans.day_5";
        $this->day_6 = "roaster_duty_plans.day_6";
        $this->start_date = "roaster_duty_plans.start_date";
        $this->end_date = "roaster_duty_plans.end_date";
    }

}

