<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 10:15 AM
 */

namespace App\Document\Model;

trait DocumentTrait{
    public $id = "";
    public $branch_id = "";
    public $document_id = "";
    public $type = "";
    public $type_option = "";
    public $member_id = "";
    public $receiver_id = "";
    public $creator_id = "";
    public $authorization_status = "";
    public $payment_status = "";
    public $delivery_status = "";
    public $recognition_status = "";
    public $check_status = "";
    public $active = "";
    public $time = "";
}

class Document
{
    use DocumentTrait;
}

class DocumentSchema implements \ModelInterface {
    use DocumentTrait;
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

class DocumentView extends Document {
    public function __construct()
    {
        $this->document_id = "documents.document_id";
        $this->branch_id = "documents.branch_id";
        $this->creator_id = "documents.creator_id";
        $this->receiver_id = "documents.receiver_id";
        $this->member_id = "documents.member_id";
        $this->active = "documents.active";
        $this->type_option = "documents.type_option";
        $this->payment_status = "documents.payment_status";
    }
}
