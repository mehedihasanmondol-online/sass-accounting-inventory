<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\InstituteDevice\Model;

trait InstituteDeviceTrait{
    public $id = "";
    public $institute_id = "";
    public $serial_number = "";
    public $name = "";
}

class InstituteDevice{
    use InstituteDeviceTrait;
}
class InstituteDeviceSchema implements \ModelInterface
{
    use InstituteDeviceTrait;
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

class InstituteDeviceView extends InstituteDevice {
    public function __construct()
    {
       $this->institute_id = "institute_devices.institute_id";
       $this->serial_number = "institute_devices.serial_number";
       $this->name = "institute_devices.name";

    }
}

class InstituteDataTableView extends InstituteDevice {
    public $institute_name = "institutes.name as institute_name";
    public $member_id = "institutes.member_id";
    public function __construct()
    {
        $this->institute_id = "institute_devices.institute_id";
        $this->serial_number = "institute_devices.serial_number";
        $this->name = "institute_devices.name";
        $this->id = "institute_devices.id";

    }
}
