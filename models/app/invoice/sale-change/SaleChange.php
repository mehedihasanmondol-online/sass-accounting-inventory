<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/19/2021
 * Time: 8:29 AM
 */

namespace App\SaleChange\Model;

trait SaleChangeTrait{
    public $id = "";
    public $document_id = "";
    public $change_in_total = "";
    public $change_out_total = "";
    public $grand_total = "";
    public $net_payable_amount = "";
    public $round_amount = "";
    public $note = "";
    public $total_paid_amount = "";
    public $issue_date = "";

}


class SaleChange
{
    use SaleChangeTrait;
}

class SaleChangeSchema implements \ModelInterface {
    use SaleChangeTrait;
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

class SaleChangeView extends SaleChange {
    public function __construct()
    {
        $this->document_id = "invoice_delivery_changes.document_id";
        $this->net_payable_amount = "invoice_delivery_changes.net_payable_amount";
        $this->issue_date = "invoice_delivery_changes.issue_date";
        $this->change_in_total = "invoice_delivery_changes.change_in_total";
        $this->change_out_total = "invoice_delivery_changes.change_out_total";
        $this->grand_total = "invoice_delivery_changes.grand_total";
        $this->net_payable_amount = "invoice_delivery_changes.net_payable_amount";
        $this->round_amount = "invoice_delivery_changes.round_amount";
        $this->note = "invoice_delivery_changes.note";

    }
}

class SaleChangeDocumentView extends SaleChangeView {
    public $member_id = "documents.member_id";
    public $branch_name = "branches.name as branch_name";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option document_type_option";
    public $receiver_company_name = "customers.company_name as receiver_company_name";
    public $receiver_company_bangla_name = "customers.company_bangla_name as receiver_company_bangla_name";
    public $receiver_contact_person = "customers.contact_person as receiver_contact_person";
    public $receiver_mobile_number = "customer_profile.mobile as receiver_mobile_number";
    public $receiver_address = "customers.address as receiver_address";
    public $receiver_address_in_english = "customers.address_in_english as receiver_address_in_english";

    public $check_user_name = "case when checked_profile.id is null then '' else checked_profile.name end as check_user_name";
    public $check_user_signature = "case when checked_profile.id is null then '' else checked_profile.signature end as check_user_signature";
    public $check_user_signature_switch = "case when checked_profile.id is null then 0 else checked_profile.signature_switch end as check_user_signature_switch";
    public $check_status_text = "case when checked_documents.id is null then 0 else checked_documents.status end as check_status_text";


    public $creator_user_name = "case when creator_profile.id is null then '' else creator_profile.name end as creator_user_name";
    public $creator_user_signature = "case when creator_profile.id is null then '' else creator_profile.signature end as creator_user_signature";
    public $creator_user_signature_switch = "case when creator_profile.id is null then 0 else creator_profile.signature_switch end as creator_user_signature_switch";

}


class SaleChangeCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $different_date = "";
    public $issue_date = "";
    public $change_in_items = array();
    public $change_out_items = array();
    public $amount_as_words = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_issue_date = "";
}

class SaleChangeBasicView extends SaleChange {
    public $company_name = "customers.company_name as receiver_name";
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $payment_status = "documents.payment_status";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "invoice_delivery_changes.document_id";
    }
}