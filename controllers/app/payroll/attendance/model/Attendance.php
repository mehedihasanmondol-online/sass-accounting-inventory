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
    public $reference = "";
    public $event_date = "";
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
    public $date = "attendance.event_date as date";
    public function __construct()
    {
        $this->id = "attendance.id";
        $this->user_id = "attendance.user_id";
        $this->shift_id = "attendance.shift_id";
        $this->institute_id = "attendance.institute_id";
        $this->time = "attendance.time";
        $this->event_type = "attendance.event_type";
        $this->event_date = "attendance.event_date";

    }
}

class AttendanceReportView extends Attendance {
    public $date = "attendance.event_date as date";
    public function __construct()
    {
        $this->id = "attendance.id";
        $this->user_id = "attendance.user_id";
        $this->shift_id = "attendance.shift_id";
        $this->event_type = "attendance.event_type";

    }
}
class AttendanceReportWithInOutTimeView extends AttendanceReportView {
    public $in_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'exit' limit 1 ) as out_time";

}
class AttendanceReportWithBreakInOutTimeView extends AttendanceReportView {
    public $in_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'exit' limit 1 ) as out_time";
    public $breaks = "
    (
    select 
        group_concat(
            concat(
                time,
                '*' ,
                (
                select 
                    brn.time
                        from attendance as brn 
                        where 
                            brn.id > br_att.id 
                            and brn.user_id = attendance.user_id 
                            and brn.event_date = attendance.event_date 
                            and brn.event_type = 'break_end' 
                    limit 1 
                )
            )
            SEPARATOR ','
        )
     from attendance as br_att 
     where br_att.user_id = attendance.user_id 
     and br_att.event_date = attendance.event_date 
     and br_att.event_type = 'break_start' 
     
    ) as breaks";
}

class AttendanceDataTableView extends Attendance {
    public $institute_name = "branches.name as institute_name";
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";
    public $mode = "case when attendance_logs.id is null then 'auto' else attendance_logs.method end as mode";
    public $description = "case when calendar.id is null then '' else calendar.title end as description";
    public $in_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'exit' limit 1 ) as out_time";
    public function __construct()
    {
        $this->time = "attendance.time";
        $this->event_type = "attendance.event_type";

    }
}


class AttendanceWorkingHourReportView extends Attendance {
    public $institute_name = "branches.name as institute_name";
    public $shift_name = "shifts.name as shift_name";
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";
    public $in_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'exit' limit 1 ) as out_time";

    public function __construct()
    {
        $this->time = "attendance.time";
        $this->event_type = "attendance.event_type";
        $this->user_id = "attendance.user_id";

    }
}

class AttendanceWorkingHourReportDetailView extends Attendance {
//    public $institute_name = "branches.name as institute_name";
//    public $shift_name = "shifts.name as shift_name";
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $member_id = "profiles.member_id";
    public $service_hour = "
        case 
            when admins.pay_structure_template_id = 0  
                then 
                (select service_hour from pay_structure_templates where pay_structure_templates.designation = admins.designation limit 1)
                else
                (select service_hour from pay_structure_templates where pay_structure_templates.id = admins.pay_structure_template_id limit 1)
        end
        as service_hour 
        
    ";
    public $designation = "designation_tag.tag as designation";
    public $manual_available = "0 as manual_available";
    public $in_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'exit' limit 1 ) as out_time";
    public $overtime_enable = "(
        select overtime from staff_movement 
        where 
            staff_movement.user_id = attendance.user_id 
            
            and attendance.event_date >= date(start_date_time) 
            and attendance.event_date <= date(end_date_time)
            
            and staff_movement.status = 'In' 
            
            limit 1 
        ) as overtime_enable";

     public $breaks = "
     (
     select
         group_concat(
             concat(
                 time,
                 '*' ,
                 (
                 select
                     brn.time
                         from attendance as brn
                         where
                             brn.id > br_att.id
                             and brn.user_id = attendance.user_id
                             and brn.event_date = attendance.event_date
                             and brn.event_type = 'break_end'
                     limit 1
                 )
             )
             SEPARATOR ','
         )
      from attendance as br_att
      where br_att.user_id = attendance.user_id
      and br_att.event_date = attendance.event_date
      and br_att.event_type = 'break_start'

     ) as breaks";

//    public $breaks = " '' as breaks";


    public function __construct()
    {
        $this->time = "attendance.time";
        $this->event_date = "attendance.event_date";
        $this->event_type = "attendance.event_type";
        $this->user_id = "attendance.user_id";

    }
}
class StaffMonitorReportDetailView extends Attendance {
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";
    public $mode = "attendance_logs.method as mode";
    public $is_present_exist = "(select id from attendance  where attendance.user_id = admins.user_id and attendance.event_date = :date and attendance.event_type = 'present' limit 1 ) as is_present_exist";
    public $is_absent_exist = "(select id from attendance  where attendance.user_id = admins.user_id and attendance.event_date = :date and attendance.event_type = 'absent' limit 1 ) as is_absent_exist";
    public $is_holiday_exist = "(select id from attendance  where attendance.user_id = admins.user_id and attendance.event_date = :date and attendance.event_type = 'holiday' limit 1 ) as is_holiday_exist";
    public $is_leave_application_exist = "(select id from attendance  where attendance.user_id = admins.user_id and attendance.event_date = :date and attendance.event_type = 'leave_application' limit 1 ) as is_leave_application_exist";
    public $last_log = "(select time from attendance_logs   where attendance_logs.user_id = admins.user_id and date(attendance_logs.time) = :date order by time desc limit 1 ) as last_log";
    public function __construct()
    {
        $this->user_id = "attendance.user_id";

    }
}

class StaffMonitorAbsentReportDetailView extends Attendance {
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";
    public $last_log = "(select time from attendance_logs   where attendance_logs.user_id = admins.user_id and date(attendance_logs.time) = :date order by time desc limit 1 ) as last_log";
    public function __construct()
    {
        $this->user_id = "admins.user_id";
        $this->event_type = "attendance.event_type";

    }
}


class DayOffReportDetailView extends Attendance {
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $member_id = "profiles.member_id";
    public $designation = "designation_tag.tag as designation";
    public $user_id = "admins.user_id";
    public $week_day = "day_off_configurations.week_day";

}


class AttendanceCoverageReportView extends Attendance {
    public $institute_name = "branches.name as institute_name";
    public $shift_name = "shifts.name as shift_name";
    public $name = "profiles.name";
    public $from_admin_name = "from_admin_profile.name as from_admin_name";
    public $mobile = "profiles.mobile";
    public $designation = "designation_tag.tag as designation";
    public $in_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'present' limit 1 ) as in_time";
    public $out_time = "(select time from attendance as s_att where s_att.user_id = attendance.user_id and s_att.event_date = attendance.event_date and s_att.event_type = 'exit' limit 1 ) as out_time";
    public function __construct()
    {
        $this->time = "attendance.time";
        $this->event_type = "attendance.event_type";
        $this->user_id = "attendance.user_id";

    }
}

