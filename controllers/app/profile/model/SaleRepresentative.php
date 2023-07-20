<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/12/2021
 * Time: 11:49 AM
 */

namespace App\SaleRepresentative\Model;

trait SaleRepresentativeTrait{
    public $id = "";
    public $user_id = "";
    public $second_contact = "";
    public $joining_date = "";
    public $basic_salary = "";
    public $designation = "";
    public $blood_group = "";
    public $address = "";
    public $active = "";
    public $nid = "";
    public $signature = "";
    public $login_schedule_switch = "";
    public $signature_switch = "";
    public $time = "";
    public $login_schedule = "";
    public $last_latitude = "";
    public $last_longitude = "";
    public $area_id = "";
    public $cluster_id = "";
}
class SaleRepresentative{
    use SaleRepresentativeTrait;
}
class sale_representativeschema implements \ModelInterface
{

    use SaleRepresentativeTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class SaleRepresentativeView extends SaleRepresentative {
    public $designation_id = "designation_tag.tag as designation";
    public $blood_group_id = "blood_group_tag.tag as blood_group";

    public $cluster_name = "cluster_info.name as cluster_name";
    public $area_name = "area_info.name as area_name";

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
        $this->second_contact = "sale_representatives.second_contact";
        $this->joining_date = "sale_representatives.joining_date";
        $this->basic_salary = "sale_representatives.basic_salary";
        $this->designation = "sale_representatives.designation as designation_id ";
        $this->blood_group = "sale_representatives.blood_group as blood_group_id";
        $this->address = "sale_representatives.address";
        $this->active = "sale_representatives.active";
        $this->nid = "sale_representatives.nid";
        $this->signature = "sale_representatives.signature";
        $this->login_schedule_switch = "sale_representatives.login_schedule_switch";
        $this->signature_switch = "sale_representatives.signature_switch";
        $this->signature_switch = "sale_representatives.signature_switch";
        $this->time = "sale_representatives.time";
        $this->login_schedule = "sale_representatives.login_schedule";
        $this->area_id = "sale_representatives.area_id";
        $this->cluster_id = "sale_representatives.cluster_id";

    }
}

class SaleRepresentativeListView extends SaleRepresentative {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $name = "profiles.name";
    public $image = "profiles.image";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
    }
}

class SaleRepresentativeOnlineView extends SaleRepresentative {
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";
    public $image = "profiles.image";
    public $distributor_name = "distributor_profile.name as distributor_name";
    public function __construct()
    {
        $this->user_id = "sale_representatives.user_id";
        $this->address = "sale_representatives.address";
        $this->last_longitude = "sale_representatives.last_longitude";
        $this->last_latitude = "sale_representatives.last_latitude";
    }
}

class SaleRepresentativePropertyView extends SaleRepresentativeView {
    public $distributor_id = true;
}


class SaleRepresentativeDocumentCheckView {
    public $check_user_name = "profiles.name as check_user_name";
    public $check_user_signature = "sale_representatives.signature as check_user_signature";
    public $check_user_signature_switch = "sale_representatives.signature_switch as check_user_signature_switch";

}

class SaleRepresentativeDocumentCreatorView {
    public $creator_user_name = "profiles.name as creator_user_name";
    public $creator_user_mobile = "profiles.mobile as creator_user_mobile";
    public $creator_user_signature = "sale_representatives.signature as creator_user_signature";
    public $creator_user_signature_switch = "sale_representatives.signature_switch as creator_user_signature_switch";

}

class sale_representativeselectView extends SaleRepresentative {

    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $user_type = "profiles.type as user_type";
    public $distributor_name = "distributor_profile.name as distributor_name";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";

    }
}