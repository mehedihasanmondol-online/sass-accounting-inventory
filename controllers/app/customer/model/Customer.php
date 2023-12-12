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
    public $bangla_name= "";
    public $address =  "";
    public $address_in_english =  "";
    public $contact_person =  "";
    public $location =  "";
    public $second_contact =  "";
    public $active =  "";
    public $sale_person =  "";
    public $time =  "";
    public $balance =  "";

    public $death_date =  "";
    public $birth_date =  "";
    public $gender =  "";
    public $doctor =  "";
    public $doctor_institute =  "";
    public $patient =  "";
    public $status_type =  "";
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
    public $name = "profiles.name";
    public $image = "profiles.image";
    public $mobile = "profiles.mobile";
    public $sale_person_id = "customers.sale_person as sale_person_id";
    public $doctor_name = "doctor_profile.name as doctor_name";
    public $chamber = "chamber_tag.tag as chamber";
    public $password = "profiles.password";
    public $age = "0 as age";
    public function __construct()
    {
        $this->user_id = "customers.user_id";
        $this->bangla_name = "customers.bangla_name";
        $this->address = "customers.address";
        $this->contact_person = "customers.contact_person";
        $this->second_contact = "customers.second_contact";
        $this->birth_date = "customers.birth_date";
        $this->death_date = "customers.death_date";
        $this->gender = "customers.gender";
        $this->active = "customers.active";
        $this->patient = "customers.patient";
        $this->doctor = "customers.doctor";
        $this->doctor_institute = "customers.doctor_institute";
        $this->status_type = "customers.status_type";
        $this->location = 'location_tag.tag as location';
        $this->sale_person = "sale_person_profile.name as sale_person";
        $this->address_in_english = "customers.address_in_english";
        $this->balance = "balance_update.accural_balance as balance";

    }
}
class CustomerBalanceView extends Customer {
    public function __construct()
    {
        $this->balance = "balance_update.accural_balance as balance";
    }
}

class CustomerPropertyView extends CustomerView {
    public $therapy_schedule_date_string = true;
    public $therapy_schedule_dates = true;
    public $last_courier = true;
    public $last_courier_area = true;
    public $last_shipping_address = true;
}

class CustomerListView extends Customer {

}

class CustomerConfigView extends Customer {
    public function __construct()
    {
        $this->sale_person = "customers.sale_person";
    }
}
class CustomerListSelectizeView extends Customer {
    public $member_id = "profiles.member_id";
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $user_type = "profiles.type as user_type";
    public $sale_person_id = "customers.sale_person as sale_person_id";
    public $doctor_name = "doctor_profile.name as doctor_name";
    public $chamber = "chamber_tag.tag as chamber";
    public $age = "0 as age";

    public function __construct()
    {
        $this->user_id = "customers.user_id";
        $this->contact_person = "customers.contact_person";
        $this->location = "location_tag.tag as location";
        $this->address = "customers.address";
        $this->sale_person = "sale_person_info.name as sale_person_name";
        $this->birth_date = "customers.birth_date";
        $this->gender = "customers.gender";
        $this->patient = "customers.patient";

    }
}

class CustomerListDataTableView extends Customer {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";

    public function __construct()
    {
        $this->user_id = "customers.user_id";
        $this->contact_person = "customers.contact_person";
        $this->active = "customers.active";
        $this->time = "customers.time";
        $this->location = 'location_tag.tag as location';
        $this->sale_person = "sale_person_profile.name as sale_person";

    }
}

class CustomerReferrerListDataTableView extends Customer {
    public $name = "profiles.name";
    public function __construct()
    {
        $this->contact_person = "customers.contact_person";
        $this->time = "customers.time";
    }
}

class PatientListView extends Customer {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";
    public $doctor_name = "doctor_profile.name as doctor_name";
    public $doctor_institute_name = "institute_tag.tag as doctor_institute_name";

    public function __construct()
    {

        $this->user_id = "customers.user_id";
        $this->contact_person = "customers.contact_person";
        $this->active = "customers.active";
        $this->gender = "customers.gender";
        $this->address = "customers.address";
        $this->birth_date = "customers.birth_date";
        $this->death_date = "customers.death_date";
        $this->time = "customers.time";
        $this->status_type = "customers.status_type";

    }
}

class CustomerBalanceReportView extends Customer {
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";

    public function __construct()
    {

        $this->balance = "balance_update.accural_balance as balance";
        $this->contact_person = "customers.contact_person";
        $this->address = "customers.address";

    }
}

class CustomerBalanceAdvanceDueView extends Customer {
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $member_id = "profiles.member_id";
    public $total_amount = "balance_update.total_accural_balance_debit as total_amount";
    public $due_found = " case when date(payments.time) > :before_week_date then 0 else 1 end as due_found ";
    public function __construct()
    {
        $this->balance = "balance_update.accural_balance as balance";
        $this->user_id = "customers.user_id";
    }
}

class CustomerDocumentView extends Customer {

    public $receiver_company_name = "profiles.name as receiver_company_name";
    public $receiver_company_bangla_name = "customers.bangla_name as receiver_company_bangla_name";
    public $receiver_contact_person = "customers.contact_person as receiver_contact_person";
    public $receiver_mobile_number = "profiles.mobile as receiver_mobile_number";
    public $receiver_address = "customers.address as receiver_address";
    public $receiver_email = "profiles.email as receiver_email";
    public $receiver_member_id = "profiles.member_id as receiver_member_id";
    public $receiver_address_in_english = "customers.address_in_english as receiver_address_in_english";

}

class CustomerDocumentCreatorView {
    public $creator_user_name = "profiles.name as creator_user_name";
    public $creator_user_mobile = "profiles.mobile as creator_user_mobile";
    public $creator_user_email = "profiles.email as creator_user_email";
    public $creator_user_signature = "'' as creator_user_signature";
    public $creator_user_signature_switch = "0 as creator_user_signature_switch";

}
