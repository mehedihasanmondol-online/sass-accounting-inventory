<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\UserInstitute\Model;

trait UserInstituteTrait{
    public $id = "";
    public $user_id = "";
    public $device_user_id = "";
    public $institute_id = "";
    public $shift_id = "";
    public $attendance_start_date = "";
    public $roaster_duty = "";
}

class UserInstitute{
    use UserInstituteTrait;
}
class UserInstituteSchema implements \ModelInterface
{
    use UserInstituteTrait;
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

class UserInstituteView extends UserInstitute {
    public function __construct()
    {
       $this->user_id = "user_institutes.user_id";
       $this->device_user_id = "user_institutes.device_user_id";
       $this->institute_id = "user_institutes.institute_id";
       $this->shift_id = "user_institutes.shift_id";
       $this->attendance_start_date = "user_institutes.attendance_start_date";
       $this->roaster_duty = "user_institutes.roaster_duty";

    }
}

class UserInstituteProfileView extends UserInstitute {
    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public function __construct()
    {
       $this->user_id = "user_institutes.user_id";
       $this->device_user_id = "user_institutes.device_user_id";
       $this->institute_id = "user_institutes.institute_id";
       $this->shift_id = "user_institutes.shift_id";
       $this->attendance_start_date = "user_institutes.attendance_start_date";
       $this->roaster_duty = "user_institutes.roaster_duty";

    }
}


