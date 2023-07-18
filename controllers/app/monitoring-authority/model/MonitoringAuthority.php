<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/12/2021
 * Time: 11:49 AM
 */

namespace App\MonitoringAuthority\Model;

trait MonitoringAuthorityTrait{
    public $id = "";
    public $user_id = "";
    public $second_contact = "";
    public $joining_date = "";
    public $designation = "";
    public $blood_group = "";
    public $address = "";
    public $active = "";
    public $signature = "";
    public $login_schedule_switch = "";
    public $signature_switch = "";
    public $time = "";
    public $login_schedule = "";
    public $nid = "";
}
class MonitoringAuthority{
    use MonitoringAuthorityTrait;
}
class MonitoringAuthoritySchema implements \ModelInterface
{

    use MonitoringAuthorityTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class MonitoringAuthorityView extends MonitoringAuthority {
    public $designation_id = "designation_tag.tag as designation";
    public $blood_group_id = "blood_group_tag.tag as blood_group";

    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $type = "profiles.type";
    public $name = "profiles.name";
    public $image = "profiles.image";
    public $password = "profiles.password";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->second_contact = "monitoring_authorities.second_contact";
        $this->joining_date = "monitoring_authorities.joining_date";
        $this->designation = "monitoring_authorities.designation as designation_id ";
        $this->blood_group = "monitoring_authorities.blood_group as blood_group_id";
        $this->address = "monitoring_authorities.address";
        $this->active = "monitoring_authorities.active";
        $this->signature = "monitoring_authorities.signature";
        $this->login_schedule_switch = "monitoring_authorities.login_schedule_switch";
        $this->signature_switch = "monitoring_authorities.signature_switch";
        $this->signature_switch = "monitoring_authorities.signature_switch";
        $this->time = "monitoring_authorities.time";
        $this->login_schedule = "monitoring_authorities.login_schedule";
        $this->nid = "monitoring_authorities.nid";

    }
}

class MonitoringAuthorityListView extends MonitoringAuthority {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $name = "profiles.name";
    public $image = "profiles.image";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->designation = "designation_tag.tag as designation";
    }
}


class MonitoringAuthorityCustomPropertyView extends MonitoringAuthorityView {
    public $permission_area_parent = true;
    public $permission_area_parent_name = true;
    public $permission_areas = true;
    public $permission_area_names = true;
    public $permission_area_ids = true;

}
