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
    public $second_contact = "";
    public $joining_date = "";
    public $basic_salary = "";
    public $designation = "";

    public $department = "";
    public $blood_group = "";
    public $address = "";
    public $active = "";
    public $maximum_device_allow = "";
    public $nid = "";
    public $signature = "";
    public $login_schedule_switch = "";
    public $signature_switch = "";
    public $time = "";
    public $login_schedule = "";
    public $last_active_time = "";
    public $last_latitude = "";
    public $last_longitude = "";
    public $division = "";
    public $district = "";
    public $pay_structure_template_id = "";
    public $proxy = "";
    public $proxy_user_id = "";
    public $location_entry_time = "";
    public $location_app_install_time = "";
    public $staff_type = "";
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
    public $department_id = "department_tag.tag as department";
    public $blood_group_id = "blood_group_tag.tag as blood_group";
    public $default_pay_structure = "pay_structure_templates.id as default_pay_structure";

    public $name = "profiles.name";
    public $image = "profiles.image";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $type = "profiles.type";
    public $password = "profiles.password";

    public function __construct($table_name="admins")
    {
        $this->user_id = "profiles.user_id";
        $this->second_contact = "$table_name.second_contact";
        $this->joining_date = "$table_name.joining_date";
        $this->basic_salary = "$table_name.basic_salary";
        $this->designation = "$table_name.designation as designation_id ";
        $this->department = "$table_name.department as department_id ";
        $this->blood_group = "$table_name.blood_group as blood_group_id";
        $this->address = "$table_name.address";
        $this->active = "$table_name.active";
        $this->maximum_device_allow = "$table_name.maximum_device_allow";
        $this->nid = "$table_name.nid";
        $this->signature = "$table_name.signature";
        $this->login_schedule_switch = "$table_name.login_schedule_switch";
        $this->signature_switch = "$table_name.signature_switch";
        $this->time = "$table_name.time";
        $this->login_schedule = "$table_name.login_schedule";
        $this->division = "$table_name.division";
        $this->district = "$table_name.district";
        $this->pay_structure_template_id = "$table_name.pay_structure_template_id";
        $this->proxy_user_id = "$table_name.proxy_user_id";
        $this->proxy = "$table_name.proxy";
        $this->staff_type = "$table_name.staff_type";


    }
}

class AdminPayStructureView extends Admin {
    public $default_pay_structure = "pay_structure_templates.id as default_pay_structure";

    public function __construct($table_name="admins")
    {
        $this->user_id = "$table_name.user_id";
        $this->pay_structure_template_id = "$table_name.pay_structure_template_id";

    }
}


class AdminPayrollView extends Admin {
    public function __construct($table_name="admins")
    {
        $this->proxy_user_id = "$table_name.proxy_user_id";
        $this->proxy = "$table_name.proxy";
    }
}


class AdminPropertyView extends AdminView {
    public $access_menus = true;
    public $access_branches = true;
    public $access_page_components = true;
    public $tag_names = true;
    public $tag_ids = true;

    public $permission_area_parent = true;
    public $permission_area_parent_name = true;
    public $permission_areas = true;
    public $permission_area_names = true;
    public $permission_area_ids = true;
    public $device_user_id = true;
    public $shift_id = true;
    public $institute_id = true;
    public $division_name = true;
    public $district_name = true;
}


class AdminListView extends Admin {
    public $name = "profiles.name";
    public $image = "profiles.image";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $designation_name = "designation_tag.tag as designation_name";
    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->proxy = "admins.proxy";
    }
}
class AdminCoverageDataTableView extends Admin {
    public $coverage_from = "admin_from.name as coverage_from";
    public $coverage_to = "admin_to.name as coverage_to";
    public $designation_from = "designation_tag.tag as designation_from";

    public function __construct()
    {
        $this->user_id = "admins.user_id";
        $this->proxy = "admins.proxy";
    }
}

class AdminSelectView extends Admin {

    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";

    }
}

class AdminDocumentCheckView {
    public $check_user_name = "profiles.name as check_user_name";
    public $check_user_signature = "admins.signature as check_user_signature";
    public $check_user_signature_switch = "admins.signature_switch as check_user_signature_switch";

}

class AdminDocumentCreatorView {
    public $creator_user_name = "profiles.name as creator_user_name";
    public $creator_user_mobile = "profiles.mobile as creator_user_mobile";
    public $creator_user_email = "profiles.email as creator_user_email";
    public $creator_user_signature = "admins.signature as creator_user_signature";
    public $creator_user_signature_switch = "admins.signature_switch as creator_user_signature_switch";

}

class AdminDocumentVerifierView {
    public $creator_user_name = "profiles.name as verifier_user_name";
    public $creator_user_mobile = "profiles.mobile as verifier_user_mobile";
    public $creator_user_signature = "admins.signature as verifier_user_signature";
    public $creator_user_signature_switch = "admins.signature_switch as verifier_user_signature_switch";

}

class AdminOnlineView extends Admin {
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";
    public $image = "case when  user_location_activity.image = '' then profiles.image else user_location_activity.image end as image";
    public $designation_name = "designation_tag.tag as designation_name";
    public function __construct()
    {
        $this->user_id = "admins.user_id";
        $this->address = "admins.address";
        $this->last_longitude = "admins.last_longitude";
        $this->last_latitude = "admins.last_latitude";
        $this->last_active_time = "user_location_activity.entry_time as last_active_time";
    }
}

class AdminDocumentView {
    public $receiver_company_name = "profiles.name as receiver_company_name";
    public $receiver_contact_person = "admins.second_contact as receiver_contact_person";
    public $receiver_mobile_number = "profiles.mobile as receiver_mobile_number";
    public $receiver_address = "admins.address as receiver_address";

}
class AdminDashboardCardView extends Admin {
    public $date = "date(admins.time) as date";
    public $amount = "1 as amount";

}

class AdminAttendanceTimeView extends Admin {
    public $in_time = "";
    public $out_time = "";

    public function __construct($date)
    {
        $this->in_time = "(select time from attendance as s_att where s_att.user_id = admins.user_id and s_att.event_date = '$date' and s_att.event_type = 'present' limit 1 ) as in_time";
        $this->out_time = "(select time from attendance as s_att where s_att.user_id = admins.user_id and s_att.event_date = '$date' and s_att.event_type = 'exit' limit 1 ) as out_time";
        $this->user_id = "admins.user_id";
    }
}

class AdminAccessReportView extends Admin {
    public $institute_name = "branches.name as institute_name";
    public $shift_name = "shifts.name as shift_name";
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $image = "profiles.image";
    public $member_id = "profiles.member_id";
    public $designation_name = "designation_tag.tag as designation";

    public $pay_structure_template_row_id = "case 
    when admins.pay_structure_template_id = 0 
        then 
            case when pay_structure_templates.id is null then 0 else 1 end 
        else 1 end 
        as pay_structure_exist ";
    public function __construct()
    {
        $this->user_id = "admins.user_id";
        $this->active = "admins.active";
        $this->maximum_device_allow = "admins.maximum_device_allow";
        $this->location_entry_time = "admins.location_entry_time";
        $this->location_app_install_time = "admins.location_app_install_time";

    }
}
