<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/12/2021
 * Time: 1:44 PM
 */

namespace Record\Device\Model;

trait DeviceTrait{
    public $id = "";
    public $user_id = "";
    public $ip = "";
    public $device_info = "";
    public $time = "";
    public $active = "";
    public $name = "";
    public $brand_name = "";
    public $model_number = "";
    public $type = "";
    public $version = "";
    public $platform = "";
    public $client_type = "";
    public $client_name = "";
}
class Device{
    use DeviceTrait;
}
class DeviceSchema
{
    use DeviceTrait;


    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class DeviceView extends Device {
    public function __construct()
    {
        $this->id = "devices.id";
        $this->ip = "devices.ip";

    }
}

class LoggedDeviceReportView extends Device {
    public $user_name = "profiles.name as user_name";

    public $user_type = "profiles.type as user_type";

    public $admin_designation = "admin_tag.tag as admin_designation";
    public $doctor_designation = "doctor_tag.tag as doctor_designation";
    public $auditor_designation = "auditor_tag.tag as auditor_designation";
    public $system_designer_designation = "system_designer_tag.tag as system_designer_designation";

    public function __construct()
    {
        $this->ip = "devices.ip";
        $this->time = "devices.time";
        $this->name = "devices.name";
        $this->brand_name = "devices.brand_name";
        $this->model_number = "devices.model_number";
        $this->type = "devices.type";
        $this->type = "devices.type";
        $this->version = "devices.version";
        $this->platform = "devices.platform";
        $this->client_type = "devices.client_type";
        $this->client_name = "devices.client_name";

    }
}
