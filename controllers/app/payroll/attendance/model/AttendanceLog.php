<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\AttendanceLog\Model;

trait AttendanceLogTrait{
    public $id = "";
    public $user_id = "";
    public $method = "";
    public $device_sn = "";
    public $device_user_id = "";
    public $time = "";
    public $proxy_from_user_id = "";
}

class AttendanceLog{
    use AttendanceLogTrait;
}
class AttendanceLogSchema implements \ModelInterface
{
    use AttendanceLogTrait;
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

class AttendanceLogView extends AttendanceLog {
    public function __construct()
    {
        $this->id = "attendance_logs.id";
        $this->user_id = "attendance_logs.user_id";
        $this->method = "attendance_logs.method";
        $this->device_sn = "attendance_logs.device_sn";
        $this->device_user_id = "attendance_logs.device_user_id";
        $this->time = "attendance_logs.time";

    }
}

class AttendanceLogListView extends AttendanceLog {
    public function __construct()
    {
        $this->id = "attendance_logs.id";
        $this->user_id = "attendance_logs.user_id";
        $this->method = "attendance_logs.method";
        $this->device_sn = "attendance_logs.device_sn";
        $this->device_user_id = "attendance_logs.device_user_id";
        $this->time = "attendance_logs.time";

    }
}

class AttendanceLogDataTableView extends AttendanceLog {
    public $name = "profiles.name";
    public function __construct()
    {
        $this->method = "attendance_logs.method";
        $this->device_sn = "attendance_logs.device_sn";
        $this->device_user_id = "attendance_logs.device_user_id";
        $this->time = "attendance_logs.time";
        $this->id = "attendance_logs.id";

    }
}


class AttendanceLogReportView extends AttendanceLog {
    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";
    public function __construct()
    {
        $this->time = "attendance_logs.time";

    }
}



