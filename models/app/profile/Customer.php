<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:31 PM
 */

namespace App\Customer\Model;

trait CustomerTrait{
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
    public $sale_person =  "";
    public $image =  "";
    public $time =  "";
}
class Customer{
    use CustomerTrait;
}
class CustomerSchema implements \ModelInterface
{
    use CustomerTrait;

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
    public $location_id = "customers.location as location_id";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $sale_person_id = "customers.sale_person as sale_person_id";
    public $password = "profiles.password";
    public function __construct()
    {
        $this->user_id = "customers.user_id";
        $this->company_name = "customers.company_name";
        $this->company_bangla_name = "customers.company_bangla_name";
        $this->address = "customers.address";
        $this->contact_person = "customers.contact_person";
        $this->second_contact = "customers.second_contact";
        $this->active = "customers.active";
        $this->image = "customers.image";
        $this->location = 'location_tag.tag as location';
        $this->sale_person = "sale_person_profile.name as sale_person";
        $this->address_in_english = "customers.address_in_english";

    }
}

class CustomerListView extends Customer {
//    public $designation_id = "vendor_type_tag.tag as vendor_type";
//    public $member_id = "profiles.member_id";
//    public $mobile = "profiles.mobile";
//    public $email = "profiles.email";
//
//    public function __construct()
//    {
//        $this->user_id = "vendors.user_id";
//        $this->company_name = "vendors.company_name";
//        $this->contact_person = "vendors.contact_person";
//        $this->active = "vendors.active";
//        $this->vendor_type = "vendors.vendor_type as vendor_type_id";
//
//    }
}
class CustomerListSelectizeView extends Customer {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";

    public function __construct()
    {
        $this->user_id = "customers.user_id";
        $this->company_name = "customers.company_name";
        $this->contact_person = "customers.contact_person";
        $this->location = "location_tag.tag as location";
        $this->sale_person = "sale_person_info.name as sale_person_name";

    }
}

class CustomerListDataTableView extends Customer {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";

    public function __construct()
    {
        $this->user_id = "customers.user_id";
        $this->company_name = "customers.company_name";
        $this->contact_person = "customers.contact_person";
        $this->active = "customers.active";
        $this->time = "customers.time";
        $this->location = 'location_tag.tag as location';
        $this->sale_person = "sale_person_profile.name as sale_person";

    }
}
