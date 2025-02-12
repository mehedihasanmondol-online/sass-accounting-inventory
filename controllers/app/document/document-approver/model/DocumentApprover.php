<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 10:00 AM
 */

namespace App\Approver\Model;

trait ApproverTrait{
    public $id = "";
    public $document_id = "";
    public $user_id = "";
    public $active = "";
    public $time = "";
}

class Approver
{
    use ApproverTrait;
}

class ApproverSchema implements \ModelInterface {
    use ApproverTrait;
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

class ApproverView extends Approver {
    public $name = "approver_profile.name as user_name";
    public $signature = "admins.signature as user_signature";
    public $signature_switch = "admins.signature_switch as user_signature_switch";

    public function __construct()
    {
        $this->user_id = "stock_requisition_authorizers.user_id";
        $this->time = "stock_requisition_authorizers.time";
    }
}
