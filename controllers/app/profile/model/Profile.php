<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 5:11 PM
 */

namespace App\Profile\Model;

trait ProfileTrait{
    public $id = "";
    public $user_id = "";
    public $member_id = "";
    public $mobile = "";
    public $email = "";
    public $password = "";
    public $type = "";
    public $active = "";
    public $image = "";
    public $name = "";
}

class Profile{
    use ProfileTrait;
}
class ProfileSchema implements \ModelInterface
{
    use ProfileTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ProfileView extends Profile {
    public function __construct()
    {
        $this->member_id = "profiles.member_id";
        $this->user_id = "profiles.user_id";
        $this->type = "profiles.type";
        $this->email = "profiles.email";
        $this->name = "profiles.name";
        $this->image = "profiles.image";
        $this->mobile = "profiles.mobile";
        $this->active = "profiles.active";
    }
}

class ProfileListSelectizeView extends Profile {

    public $user_type = "profiles.type as user_type";
    public $admin_designation = "admin_tag.tag as admin_designation";
    public $doctor_designation = "doctor_tag.tag as doctor_designation";
    public $auditor_designation = "auditor_tag.tag as auditor_designation";
    public $system_designer_designation = "system_designer_tag.tag as system_designer_designation";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->member_id = "profiles.member_id";
        $this->name = "profiles.name";
        $this->mobile = "profiles.mobile";

    }
}

class ProfileListWithImageSelectizeView extends ProfileListSelectizeView {
    public function __construct()
    {
        parent::__construct();
        $this->image = "profiles.image";

    }
}

class ProfileListSaleReferenceSelectizeView extends Profile {

    public $user_type = "profiles.type as user_type";
    public $admin_designation = "admin_designation_tag.tag as admin_designation";
    public $doctor_designation = "doctor_designation_tag.tag as doctor_designation";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->member_id = "profiles.member_id";
        $this->name = "profiles.name";
        $this->mobile = "profiles.mobile";

    }
}
class ProfileListSaleReferenceSelectizeWithImageView extends ProfileListSaleReferenceSelectizeView {


    public function __construct()
    {
        parent::__construct();
        $this->image = "profiles.image";

    }
}

class ProfileListTextMessageView extends Profile {

    public function __construct()
    {
        $this->mobile = "profiles.mobile";
    }
}


class ProfileWithPasswordView extends ProfileView {
    public function __construct()
    {
        parent::__construct();
        $this->password = "profiles.password";
    }
}

class ProfileDocumentSalePersonView {
    public $sale_person_name = "profiles.name as sale_person_name";
    public $sale_person_mobile = "profiles.mobile as sale_person_mobile";

}

class ControllerSettingPropertyView{
    public $pos_layout_type = true;
    public $payment_method = true;
    public $pos_print = true;
    public $store_locator_scan_range = true;
}