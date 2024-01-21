<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Branch\Model;

trait BranchTrait{
    public $id = "";
    public $branch_id = "";
    public $member_id = "";
    public $name = "";
    public $contact_number = "";
    public $country = "";
    public $post_code = "";
    public $email = "";
    public $web_address = "";
    public $address = "";
    public $since = "";
    public $number_of_employee = "";
    public $banner = "";
    public $footer_banner = "";
    public $logo = "";
    public $time = "";
    public $active = "";
    public $recurring_service_cron_date = "";
    public $service_notification_cron_date = "";
    public $due_notification_cron_date = "";
    public $incharge_person = "";
    public $type = "";
    public $banner_switch = "";
    public $footer_banner_switch = "";
    public $map_switch = "";
    public $latitude = "";
    public $longitude = "";
    public $division = "";
    public $district = "";
    public $code = "";
    public $contact_email_1 = "";
    public $contact_email_2 = "";
    public $contact_email_1_switch = "";
    public $contact_email_2_switch = "";
}

class Branch{
    use BranchTrait;
}
class BranchSchema implements \ModelInterface
{
    use BranchTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class BranchView extends Branch {
    public $incharge_person_id = "branches.incharge_person as incharge_person_id";
    public function __construct()
    {
       $this->branch_id = "branches.branch_id";
       $this->member_id = "branches.member_id";
       $this->name = "branches.name";
       $this->address = "branches.address";
       $this->contact_number = "branches.contact_number";
       $this->banner = "branches.banner";
       $this->footer_banner = "branches.footer_banner";
       $this->logo = "branches.logo";
       $this->active = "branches.active";
       $this->banner_switch = "branches.banner_switch";
       $this->footer_banner_switch = "branches.footer_banner_switch";
       $this->type = "branches.type";
       $this->map_switch = "branches.map_switch";
       $this->longitude = "branches.longitude";
       $this->latitude = "branches.latitude";
       $this->division = "branches.division";
       $this->district = "branches.district";
       $this->code = "branches.code";
       $this->contact_email_1 = "branches.contact_email_1";
       $this->contact_email_2 = "branches.contact_email_2";
       $this->contact_email_1_switch = "branches.contact_email_1_switch";
       $this->contact_email_2_switch = "branches.contact_email_2_switch";

    }
}

class BranchListView extends Branch {
    public $incharge_person_id = "branches.incharge_person as incharge_person_id";
    public function __construct()
    {
       $this->branch_id = "branches.branch_id";
       $this->member_id = "branches.member_id";
       $this->name = "branches.name";
       $this->logo = "branches.logo";
       $this->type = "branches.type";
       $this->active = "branches.active";
       $this->address = "branches.address";
       $this->code = "branches.code";
       $this->contact_email_1 = "branches.contact_email_1";
       $this->contact_email_2 = "branches.contact_email_2";
       $this->contact_email_1_switch = "branches.contact_email_1_switch";
       $this->contact_email_2_switch = "branches.contact_email_2_switch";

    }
}
class BranchListWithGeoView extends BranchListView {
    public $district_name = "districts.name as district_name";
    public $division_name = "divisions.name as division_name";

}


class BranchDocumentView extends Branch {
    public $banner_image = "branches.banner as banner_image";
    public $footer_banner_image = "branches.footer_banner as footer_banner_image";
    public function __construct()
    {
       $this->name = "branches.name as branch_name";
       $this->banner_switch = "branches.banner_switch as branch_banner_switch";
       $this->footer_banner_switch = "branches.footer_banner_switch as branch_footer_banner_switch";
       $this->address = "branches.address as branch_address";

    }
}


class InstituteCustomPropertyView extends BranchView {
    public $devices = true;
    public $shift_names = true;
    public $device_serials = true;
    public $shifts = true;
    public $division_name = true;
    public $district_name = true;

}