<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\StaffMovement\Model;

trait StaffMovementTrait{
    public $id = "";
    public $user_id = "";
    public $start_date_time = "";
    public $end_date_time = "";

    public $institute_id = "";
    public $creator_id = "";
    public $overtime = "";
    public $status = "";
    public $active = "";
    public $place = "";
    public $rest_date = "";
}

class StaffMovement{
    use StaffMovementTrait;
}
class StaffMovementSchema implements \ModelInterface
{
    use StaffMovementTrait;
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

class StaffMovementView extends StaffMovement {

    public function __construct()
    {
        $this->id = "staff_movement.id";
        $this->user_id = "staff_movement.user_id";
        $this->start_date_time = "staff_movement.start_date_time";
        $this->end_date_time = "staff_movement.end_date_time";
        $this->overtime = "staff_movement.overtime";
        $this->status = "staff_movement.status";
        $this->active = "staff_movement.active";
        $this->rest_date = "staff_movement.rest_date";

    }
}

class StaffMovementDocumentView extends StaffMovementView {
    public $designation_id = "designation_tag.tag as designation";
    public $name = "profiles.name";
    public $image = "profiles.image";

    public $in_time = "(select time from attendance as s_att where s_att.user_id = manual_attendance.user_id and s_att.event_date = manual_attendance.date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = manual_attendance.user_id and s_att.event_date = manual_attendance.date and s_att.event_type = 'exit' limit 1 ) as out_time";


}


class StaffMovementRegisterView extends  StaffMovementView{
    public $image = "profiles.image";
    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";

    public function __construct()
    {
        parent::__construct();
        $this->id = "staff_movement.id";
        $this->user_id = "admins.user_id";
        $this->start_date_time = "staff_movement.start_date_time";
        $this->end_date_time = "staff_movement.end_date_time";
        $this->institute_id = "user_institutes.institute_id";
        $this->place = "staff_movement.place";
        $this->status = "staff_movement.status";
        $this->rest_date = "staff_movement.rest_date";

    }
}


class StaffMovementReportView extends  StaffMovementView{
    public $image = "profiles.image";
    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";

    public function __construct()
    {
        parent::__construct();
        $this->user_id = "admins.user_id";
        $this->start_date_time = "staff_movement.start_date_time";
        $this->end_date_time = "staff_movement.end_date_time";
        $this->place = "staff_movement.place";
        $this->status = "staff_movement.status";
        $this->rest_date = "staff_movement.rest_date";

    }
}

