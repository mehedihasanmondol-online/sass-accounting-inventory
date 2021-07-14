<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:31 PM
 */

namespace App\Customer\Model;


class Customer implements \ModelInterface
{
    public $id = "";
    public $user_id = "";
    public $company_name = "";
    public $company_bangla_name= "";
    public $address =  "";
    public $address_in_english =  "";
    public $contact_person =  "";
    public $location =  "";
    public $second_contact =  "";
    public $active =  "";
    public $sales_person =  "";
    public $image =  "";
    public $time =  "";

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class CustomerView extends Customer {
    public $designation_id = "designation_tag.tag as designation";
    public $blood_group_id = "blood_group_tag.tag as blood_group";

    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $type = "profiles.type";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->name = "system_designers.name";
        $this->second_contact = "system_designers.second_contact";
        $this->joining_date = "system_designers.joining_date";
        $this->basic_salary = "system_designers.basic_salary";
        $this->designation = "system_designers.designation as designation_id ";
        $this->blood_group = "system_designers.blood_group as blood_group_id";
        $this->address = "system_designers.address";
        $this->active = "system_designers.active";
        $this->maximum_device_allow = "system_designers.maximum_device_allow";
        $this->nid = "system_designers.nid";
        $this->signature = "system_designers.signature";
        $this->login_schedule_switch = "system_designers.login_schedule_switch";
        $this->signature_switch = "system_designers.signature_switch";
        $this->signature_switch = "system_designers.signature_switch";
        $this->time = "system_designers.time";
        $this->image = "system_designers.image";
        $this->login_schedule = "system_designers.login_schedule";
    }
}
