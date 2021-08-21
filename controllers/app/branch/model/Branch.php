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
    public $logo = "";
    public $time = "";
    public $active = "";
    public $recurring_service_cron_date = "";
    public $service_notification_cron_date = "";
    public $due_notification_cron_date = "";
    public $incharge_person = "";
    public $type="";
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
       $this->logo = "branches.logo";
       $this->active = "branches.active";
       $this->type = "branches.type";
       $this->incharge_person = "incharge_person_profile.name as incharge_person";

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
       $this->address = "branches.address";
       $this->incharge_person = "incharge_person_profile.name as incharge_person";

    }
}

