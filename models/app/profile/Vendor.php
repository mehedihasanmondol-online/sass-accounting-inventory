<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:35 PM
 */

namespace App\Vendor\Model;

trait VendorTrait{
    public $id = "";
    public $user_id = "";
    public $company_name = "";
    public $company_bangla_name= "";
    public $address =  "";
    public $contact_person =  "";
    public $second_contact =  "";
    public $active =  "";
    public $vendor_type =  "";
    public $image =  "";
    public $time =  "";
}
class Vendor{
    use VendorTrait;
}
class VendorSchema
{
    use VendorTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class VendorView extends Vendor {
    public $vendor_type_id = "vendors.vendor_type as vendor_type_id";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $password = "profiles.password";

    public function __construct()
    {
        $this->user_id = "vendors.user_id";
        $this->company_name = "vendors.company_name";
        $this->company_bangla_name = "vendors.company_bangla_name";
        $this->address = "vendors.address";
        $this->contact_person = "vendors.contact_person";
        $this->second_contact = "vendors.second_contact";
        $this->active = "vendors.active";
        $this->vendor_type = "vendor_type_tag.tag as vendor_type";
        $this->image = "vendors.image";

    }
}

class VendorListView extends Vendor {
    public $vendor_type_id = "vendors.vendor_type as vendor_type_id";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";

    public function __construct()
    {
        $this->user_id = "vendors.user_id";
        $this->company_name = "vendors.company_name";
        $this->contact_person = "vendors.contact_person";
        $this->active = "vendors.active";
        $this->vendor_type = "vendor_type_tag.tag as vendor_type";

    }
}
class VendorListDataTableView extends Vendor {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";

    public function __construct()
    {
        $this->user_id = "vendors.user_id";
        $this->company_name = "vendors.company_name";
        $this->contact_person = "vendors.contact_person";
        $this->active = "vendors.active";
        $this->time = "vendors.time";
        $this->vendor_type = "vendor_type_tag.tag as vendor_type";


    }
}
