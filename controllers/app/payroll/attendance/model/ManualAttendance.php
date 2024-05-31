<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\ManualAttendance\Model;

trait ManualAttendanceTrait{
    public $id = "";
    public $user_id = "";
    public $date = "";
    public $event_in_time = "";
    public $event_out_time = "";
    public $institute_id = "";
    public $creator_id = "";
    public $note = "";
    public $device_sn = "";
    public $status = "";
}

class ManualAttendance{
    use ManualAttendanceTrait;
}
class ManualAttendanceSchema implements \ModelInterface
{
    use ManualAttendanceTrait;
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

class ManualAttendanceView extends ManualAttendance {

    public function __construct()
    {
        $this->id = "manual_attendance.id";
        $this->user_id = "manual_attendance.user_id";
        $this->event_in_time = "manual_attendance.event_in_time";
        $this->event_out_time = "manual_attendance.event_out_time";
        $this->note = "manual_attendance.note";
        $this->date = "manual_attendance.date";
        $this->status = "manual_attendance.status";
        $this->device_sn = "manual_attendance.device_sn";

    }
}

class ManualAttendanceDocumentView extends ManualAttendanceView {
    public $designation_id = "designation_tag.tag as designation";
    public $name = "profiles.name";
    public $image = "profiles.image";

    public $in_time = "(select time from attendance as s_att where s_att.user_id = manual_attendance.user_id and s_att.event_date = manual_attendance.date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = manual_attendance.user_id and s_att.event_date = manual_attendance.date and s_att.event_type = 'exit' limit 1 ) as out_time";


}


class ManualAttendanceReportView extends  ManualAttendanceView{
    public $image = "profiles.image";
    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";

    public $in_time = "";
    public $out_time = "";

    public $other_event = "(select 1 from attendance as s_att where s_att.user_id = admins.user_id and s_att.event_date = :date and s_att.reference not in ('in','out','break') limit 1 ) as other_event";



    public function __construct()
    {
        parent::__construct();
        $this->in_time = "(select time from attendance as s_att where s_att.user_id = admins.user_id and s_att.event_date = :date and s_att.event_type = 'present' limit 1 ) as in_time";
        $this->out_time = "(select time from attendance as s_att where s_att.user_id = admins.user_id and s_att.event_date = :date and s_att.event_type = 'exit' limit 1 ) as out_time";

        $this->user_id = "admins.user_id";
        $this->institute_id = "user_institutes.institute_id";

    }
}