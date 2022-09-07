<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:31 PM
 */

namespace App\Distributor\Model;

trait DistributorTrait{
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
}
class Distributor{
    use DistributorTrait;
}
class DistributorSchema implements \ModelInterface
{
    use DistributorTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class DistributorView extends Distributor {
    public $location_id = "Distributors.location as location_id";
    public $member_id = "profiles.member_id";
    public $name = "profiles.name";
    public $image = "profiles.image";
    public $mobile = "profiles.mobile";
    public $sale_person_id = "Distributors.sale_person as sale_person_id";
    public $doctor_name = "doctor_profile.name as doctor_name";
    public $chamber = "chamber_tag.tag as chamber";
    public $password = "profiles.password";
    public $age = "0 as age";
    public function __construct()
    {
        $this->user_id = "Distributors.user_id";
        $this->bangla_name = "Distributors.bangla_name";
        $this->address = "Distributors.address";
        $this->contact_person = "Distributors.contact_person";
        $this->second_contact = "Distributors.second_contact";
        $this->birth_date = "Distributors.birth_date";
        $this->death_date = "Distributors.death_date";
        $this->gender = "Distributors.gender";
        $this->active = "Distributors.active";
        $this->patient = "Distributors.patient";
        $this->doctor = "Distributors.doctor";
        $this->doctor_institute = "Distributors.doctor_institute";
        $this->location = 'location_tag.tag as location';
        $this->sale_person = "sale_person_profile.name as sale_person";
        $this->address_in_english = "Distributors.address_in_english";
        $this->balance = "balance_update.accural_balance as balance";

    }
}

class DistributorPropertyView extends DistributorView {
    public $therapy_schedule_date_string = true;
    public $therapy_schedule_dates = true;
}

class DistributorListView extends Distributor {

}

class DistributorConfigView extends Distributor {
    public function __construct()
    {
        $this->sale_person = "Distributors.sale_person";
    }
}
class DistributorListSelectizeView extends Distributor {
    public $member_id = "profiles.member_id";
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $user_type = "profiles.type as user_type";
    public $sale_person_id = "Distributors.sale_person as sale_person_id";
    public $doctor_name = "doctor_profile.name as doctor_name";
    public $chamber = "chamber_tag.tag as chamber";
    public $age = "0 as age";

    public function __construct()
    {
        $this->user_id = "Distributors.user_id";
        $this->contact_person = "Distributors.contact_person";
        $this->location = "location_tag.tag as location";
        $this->address = "Distributors.address";
        $this->sale_person = "sale_person_info.name as sale_person_name";
        $this->birth_date = "Distributors.birth_date";
        $this->gender = "Distributors.gender";
        $this->patient = "Distributors.patient";

    }
}

class DistributorListDataTableView extends Distributor {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";

    public function __construct()
    {
        $this->user_id = "Distributors.user_id";
        $this->contact_person = "Distributors.contact_person";
        $this->active = "Distributors.active";
        $this->time = "Distributors.time";
        $this->location = 'location_tag.tag as location';
        $this->sale_person = "sale_person_profile.name as sale_person";

    }
}

class PatientListView extends Distributor {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";
    public $doctor_name = "doctor_profile.name as doctor_name";
    public $doctor_institute_name = "institute_tag.tag as doctor_institute_name";

    public function __construct()
    {

        $this->user_id = "Distributors.user_id";
        $this->contact_person = "Distributors.contact_person";
        $this->active = "Distributors.active";
        $this->gender = "Distributors.gender";
        $this->address = "Distributors.address";
        $this->birth_date = "Distributors.birth_date";
        $this->death_date = "Distributors.death_date";
        $this->time = "Distributors.time";

    }
}

class DistributorBalanceReportView extends Distributor {
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";

    public function __construct()
    {

        $this->balance = "balance_update.accural_balance as balance";
        $this->contact_person = "Distributors.contact_person";
        $this->address = "Distributors.address";

    }
}

class DistributorDocumentView extends Distributor {

    public $receiver_company_name = "profiles.name as receiver_company_name";
    public $receiver_company_bangla_name = "Distributors.bangla_name as receiver_company_bangla_name";
    public $receiver_contact_person = "Distributors.contact_person as receiver_contact_person";
    public $receiver_mobile_number = "profiles.mobile as receiver_mobile_number";
    public $receiver_address = "Distributors.address as receiver_address";
    public $receiver_email = "Distributors.address as receiver_email";
    public $receiver_id = "profiles.member_id as receiver_id";
    public $receiver_address_in_english = "Distributors.address_in_english as receiver_address_in_english";

}
