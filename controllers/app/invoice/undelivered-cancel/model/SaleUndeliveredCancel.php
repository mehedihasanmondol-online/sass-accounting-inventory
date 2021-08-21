<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 11:50 AM
 */

namespace App\SaleUndeliveredCancel\Model;

trait SaleUndeliveredCancelTrait{
    public $id = "";
    public $document_id = "";
    public $document_id_of = "";
    public $total_amount = "";
    public $note = "";

}

class SaleUndeliveredCancel
{
    use SaleUndeliveredCancelTrait;
}

class SaleUndeliveredCancelSchema implements \ModelInterface {
    use SaleUndeliveredCancelTrait;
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

class SaleUndeliveredCancelView extends SaleUndeliveredCancel {
    public function __construct()
    {
        $this->document_id = "invoice_undelivered_cancel_records.document_id";
        $this->total_amount = "invoice_undelivered_cancel_records.total_amount";
        $this->note = "invoice_undelivered_cancel_records.note";

    }
}

class SaleUndeliveredCancelBasicView extends SaleUndeliveredCancel {
    public $company_name = "customers.company_name as receiver_name";
    public $sale_person_name = "sale_person_info.name as flag";
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "invoice_undelivered_cancel_records.document_id";
    }
}

class SaleUndeliveredCancelDocumentView extends SaleUndeliveredCancelView {
    public $member_id = "documents.member_id";
    public $sale_member_id = "invoice_document.member_id as sale_member_id";
    public $memo_number = "invoice_sales.memo_number";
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

    public $sale_person_name = "sale_person_info.name as sale_person_name";
    public $sale_person_mobile = "sale_person_profile.mobile as sale_person_mobile";

    public $check_user_name = "case when checked_profile.id is null then '' else checked_profile.name end as check_user_name";
    public $check_user_signature = "case when checked_profile.id is null then '' else checked_profile.signature end as check_user_signature";
    public $check_user_signature_switch = "case when checked_profile.id is null then 0 else checked_profile.signature_switch end as check_user_signature_switch";
    public $check_status_text = "case when checked_documents.id is null then 0 else checked_documents.status end as check_status_text";


    public $creator_user_name = "case when creator_profile.id is null then '' else creator_profile.name end as creator_user_name";
    public $creator_user_signature = "case when creator_profile.id is null then '' else creator_profile.signature end as creator_user_signature";
    public $creator_user_signature_switch = "case when creator_profile.id is null then 0 else creator_profile.signature_switch end as creator_user_signature_switch";

    public function __construct()
    {
        parent::__construct();
    }
}

class SaleUndeliveredCancelCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $coordinator_names = "";
    public $items = array();
    public $amount_as_words = "";
    public $support_images = "";
    public $support_image_available = 0;
}
