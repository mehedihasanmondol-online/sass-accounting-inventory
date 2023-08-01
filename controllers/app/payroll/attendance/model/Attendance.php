<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Attendance\Model;

trait AttendanceTrait{
    public $id = "";
    public $user_id = "";
    public $shift_id = "";
    public $institute_id = "";
    public $event_type = "";
    public $time = "";
    public $active = "";
    public $check_type = "";
}

class Attendance{
    use AttendanceTrait;
}
class AttendanceSchema implements \ModelInterface
{
    use AttendanceTrait;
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

class AttendanceView extends Attendance {
    public $date = "date(attendance.time) as date";
    public function __construct()
    {
        $this->id = "attendance.id";
        $this->user_id = "attendance.user_id";
        $this->shift_id = "attendance.shift_id";
        $this->institute_id = "attendance.institute_id";
        $this->time = "attendance.time";
        $this->event_type = "attendance.event_type";

    }
}

class AttendanceReportView extends Attendance {
    public $date = "date(attendance.time) as date";
    public $log_exist = "case when attendance_logs.id is null then 0 else 1 end as log_exist";
    public function __construct()
    {
        $this->id = "attendance.id";
        $this->user_id = "attendance.user_id";
        $this->shift_id = "attendance.shift_id";

    }
}

class AttendanceDataTableTeacherView extends Attendance {
    public $institute_name = "institutes.name as institute_name";
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $designation = "designation_tag.tag as designation";
    public $mode = "case when attendance_logs.id is null then 'auto' else attendance_logs.method end as mode";
    public $calendar_event_type = "calendar.event_type as calendar_event_type";
    public $log_exist = "case when attendance_logs.id is null then 0 else 1 end as log_exist";
    public $calendar_exist = "case when calendar.id is null then 0 else 1 end as calendar_exist";
    public $description = "case when calendar.id is null then '' else calendar.description end as description";
    public function __construct()
    {

        $this->present_time = "attendance.present_time";
        $this->absent_time = "attendance.absent_time";
        $this->exit_time = "attendance.exit_time";
        $this->late_time = "attendance.late_time";
        $this->late_and_early_time = "attendance.late_and_early_time";
        $this->early_time = "attendance.early_time";
        $this->time = "attendance.time";

    }
}

class AttendanceDataTableStudentView extends Attendance {
    public $institute_name = "institutes.name as institute_name";
    public $name = "profiles.name";
    public $mobile = "guardian_profile.mobile";
    public $class = "class_tag.tag as class";
    public $guardian = "guardian_profile.name as guardian";
    public $mode = "case when attendance_logs.id is null then 'auto' else attendance_logs.method end as mode";
    public $calendar_event_type = "calendar.event_type as calendar_event_type";
    public $log_exist = "case when attendance_logs.id is null then 0 else 1 end as log_exist";
    public $calendar_exist = "case when calendar.id is null then 0 else 1 end as calendar_exist";
    public $description = "case when calendar.id is null then '' else calendar.description end as description";
    public function __construct()
    {
        $this->user_id = "attendance.user_id";
        $this->present_time = "attendance.present_time";
        $this->absent_time = "attendance.absent_time";
        $this->exit_time = "attendance.exit_time";
        $this->late_time = "attendance.late_time";
        $this->late_and_early_time = "attendance.late_and_early_time";
        $this->early_time = "attendance.early_time";
        $this->time = "attendance.time";

    }
}
