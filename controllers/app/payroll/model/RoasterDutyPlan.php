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
    public $date_0 = "";
    public $date_1 = "";
    public $date_2 = "";
    public $date_3 = "";
    public $date_4 = "";
    public $date_5 = "";
    public $date_6 = "";
    public $user_id = "";
    public $time = "";
    public $active = "";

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
        $this->date_0 = "roaster_duty_plans.date_0";
        $this->date_1 = "roaster_duty_plans.date_1";
        $this->date_2 = "roaster_duty_plans.date_2";
        $this->date_3 = "roaster_duty_plans.date_3";
        $this->date_4 = "roaster_duty_plans.date_4";
        $this->date_5 = "roaster_duty_plans.date_5";
        $this->date_6 = "roaster_duty_plans.date_6";
    }
}

class RoasterDutyPlanReportView extends RoasterDutyPlan {
    public $designation_id = "designation_tag.tag as designation";
    public $name = "profiles.name as user_name";
    public $member_id = "profiles.member_id as member_id";
    public $plan_generated = "case when roaster_duty_plans.id is null then 0 else 1 end as plan_generated";

    public function __construct()
    {
        $this->id = "roaster_duty_plans.id";
        $this->user_id = "roaster_duty_plans.user_id";
        $this->active = "roaster_duty_plans.active";
        $this->date_0 = "roaster_duty_plans.date_0";
        $this->date_1 = "roaster_duty_plans.date_1";
        $this->date_2 = "roaster_duty_plans.date_2";
        $this->date_3 = "roaster_duty_plans.date_3";
        $this->date_4 = "roaster_duty_plans.date_4";
        $this->date_5 = "roaster_duty_plans.date_5";
        $this->date_6 = "roaster_duty_plans.date_6";
    }

}

