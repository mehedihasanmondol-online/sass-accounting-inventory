<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 5:27 PM
 */

namespace App\Admin\Model;


trait AdminTrait{
    public $id = "";
    public $user_id = "";
    public $name = "";
    public $second_contact = "";
    public $joining_date = "";
    public $basic_salary = "";
    public $designation = "";
    public $blood_group = "";
    public $address = "";
    public $active = "";
    public $maximum_device_allow = "";
    public $nid = "";
    public $signature = "";
    public $login_schedule_switch = "";
    public $signature_switch = "";
    public $time = "";
    public $image = "";
    public $login_schedule = "";
}
class Admin{
    use AdminTrait;
}
class AdminSchema implements \ModelInterface
{

    use AdminTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class AdminView extends Admin {
    public $designation_id = "designation_tag.tag as designation";
    public $blood_group_id = "blood_group_tag.tag as blood_group";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->name = "admins.name";
        $this->second_contact = "admins.second_contact";
        $this->joining_date = "admins.joining_date";
        $this->basic_salary = "admins.basic_salary";
        $this->designation = "admins.designation as designation_id ";
        $this->blood_group = "admins.blood_group as blood_group_id";
        $this->address = "admins.address";
        $this->active = "admins.active";
        $this->maximum_device_allow = "admins.maximum_device_allow";
        $this->nid = "admins.nid";
        $this->signature = "admins.signature";
        $this->login_schedule_switch = "admins.login_schedule_switch";
        $this->signature_switch = "admins.signature_switch";
        $this->signature_switch = "admins.signature_switch";
        $this->time = "admins.time";
        $this->image = "admins.image";
        $this->login_schedule = "admins.login_schedule";

        $this->member_id = "profiles.member_id";
        $this->mobile = "profiles.mobile";
        $this->email = "profiles.email";
        $this->type = "profiles.type";
        $this->password = "profiles.password";
    }
}

class AdminPropertyView extends AdminView {
    public $access_menus = true;
    public $access_branches = true;
    public $access_page_components = true;
}

class AdminListView extends Admin {

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->name = "admins.name";
        $this->image = "admins.image";
        $this->member_id = "profiles.member_id";
        $this->mobile = "profiles.mobile";
        $this->email = "profiles.email";
    }
}
class AdminSelectView extends Admin {


    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->name = "admins.name";
        $this->member_id = "profiles.member_id";
        $this->mobile = "profiles.mobile";
    }
}
