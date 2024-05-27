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
    public $event_time = "";
    public $institute_id = "";
    public $creator_id = "";
    public $note = "";
    public $document_id = "";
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
        $this->event_time = "manual_attendance.event_time";
        $this->note = "manual_attendance.note";
        $this->date = "manual_attendance.date";

    }
}

class ManualAttendanceDocumentView extends ManualAttendance {
    public $designation_id = "designation_tag.tag as designation";
    public $name = "profiles.name";
    public $image = "profiles.image";
    public function __construct()
    {
        $this->id = "manual_attendance.id";
        $this->user_id = "manual_attendance.user_id";
        $this->event_time = "manual_attendance.event_time";
        $this->note = "manual_attendance.note";
        $this->date = "manual_attendance.date";

    }
}

