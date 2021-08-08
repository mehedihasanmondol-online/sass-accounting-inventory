<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/8/2021
 * Time: 10:54 AM
 */

namespace App\DeliveryChallan\Model;

trait DeliveryChallanTrait{
    public $id = "";
    public $document_id = "";
    public $document_id_of = "";
    public $change_in_total = "";
    public $change_out_total = "";
    public $change_balance = "";
    public $issue_date = "";
    public $total_amount = "";

}

class DeliveryChallan
{
    use DeliveryChallanTrait;
}

class DeliveryChallanSchema implements \ModelInterface {
    use DeliveryChallanTrait;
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
class DeliveryChallanView extends DeliveryChallan {
    public function __construct()
    {
        $this->change_balance = "invoice_delivery_challans.change_balance";
        $this->change_in_total = "invoice_delivery_challans.change_in_total";
        $this->change_out_total = "invoice_delivery_challans.change_out_total";
        $this->change_balance = "invoice_delivery_challans.change_balance";
        $this->issue_date = "invoice_delivery_challans.issue_date";
    }
}

class DeliveryChallanDocumentView extends DeliveryChallanView {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option document_type_option";

    public $creator_user_name = "case when creator_profile.id is null then '' else creator_profile.name end as creator_user_name";
    public $creator_user_signature = "case when creator_profile.id is null then '' else creator_profile.signature end as creator_user_signature";
    public $creator_user_signature_switch = "case when creator_profile.id is null then 0 else creator_profile.signature_switch end as creator_user_signature_switch";

    public function __construct()
    {
        parent::__construct();
    }
}

