<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 12:23 PM
 */

namespace App\Sale\Model;

trait SaleTrait{
    public $id = "";
    public $document_id = "";
    public $grand_total = "";
    public $actual_total_price = "";
    public $total_vat = "";
    public $total_labor_cost = "";
    public $total_transport_cost = "";
    public $total_commission = "";
    public $net_payable_amount = "";
    public $round_amount = "";
    public $issue_date = "";
    public $due_day = "";
    public $due_date = "";
    public $note = "";
    public $discount = "";
    public $discount_type = "";
    public $flat_discount = "";
    public $total_paid_amount = "";
    public $total_return_amount = "";
    public $payment_modes = "";
    public $bank_reconciliation = "";
    public $notify_date = "";
    public $total_purchase_price = "";
    public $withdrawal_paid_amount = "";
    public $net_withdrawal_amount = "";
    public $memo_number = "";
    public $sales_coordinator = "";
    public $change_total = "";
    public $change_delivered_total = "";
    public $change_balance = "";
    public $total_cancel_amount = "";
    public $deliverable = "";
    public $bonus_total = "";
}
class Sale
{
    use SaleTrait;
}

class SaleSchema implements \ModelInterface {
    use SaleTrait;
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

class SaleView extends Sale {
    public function __construct()
    {
        $this->document_id = "invoice_sales.document_id";
        $this->actual_total_price = "invoice_sales.actual_total_price";
        $this->bank_reconciliation = "invoice_sales.bank_reconciliation";
        $this->bonus_total = "invoice_sales.bonus_total";
        $this->discount = "invoice_sales.discount";
        $this->discount_type = "invoice_sales.discount_type";
        $this->flat_discount = "invoice_sales.flat_discount";
        $this->grand_total = "invoice_sales.grand_total";
        $this->issue_date = "invoice_sales.issue_date";
        $this->memo_number = "invoice_sales.memo_number";
        $this->net_payable_amount = "invoice_sales.net_payable_amount";
        $this->note = "invoice_sales.note";
        $this->round_amount = "invoice_sales.round_amount";
        $this->total_vat = "invoice_sales.total_vat";
        $this->total_paid_amount = "invoice_sales.total_paid_amount";
        $this->total_labor_cost = "invoice_sales.total_labor_cost";
        $this->total_transport_cost = "invoice_sales.total_transport_cost";
        $this->due_day = "invoice_sales.due_day";
    }
}



class SaleDocumentView extends SaleView {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $payment_status = "documents.payment_status";
    public $delivery_status = "documents.delivery_status";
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

class SaleDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $different_date = "";
    public $issue_date = "";
    public $coordinator_names = "";
    public $coordinator_ids = "";
    public $items = array();
    public $amount_as_words = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $stock_customization = 0;
    public $return_adjustment = 0;
    public $customization = 0;
    public $date_format_issue_date = "";
}

class UndeliveredSaleDocumentView extends Sale {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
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

    public $creator_user_name = "case when creator_profile.id is null then '' else creator_profile.name end as creator_user_name";
    public $creator_user_signature = "case when creator_profile.id is null then '' else creator_profile.signature end as creator_user_signature";
    public $creator_user_signature_switch = "case when creator_profile.id is null then 0 else creator_profile.signature_switch end as creator_user_signature_switch";

    public function __construct()
    {
        $this->document_id = "invoice_sales.document_id";
        $this->memo_number = "invoice_sales.memo_number";
    }

}

class UndeliveredSaleDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $different_date = "";
    public $issue_date = "";
    public $coordinator_names = "";
    public $coordinator_ids = "";
    public $items = array();
    public $amount_as_words = "";
    public $date_format_issue_date = "";
    public $sale_member_id = "";
}



class SaleBasicView extends Sale {
    public $company_name = "customers.company_name as receiver_name";
    public $sale_person_name = "sale_person_info.name as flag";
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $delivery_status = "documents.delivery_status";
    public $payment_status = "documents.payment_status";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "invoice_sales.document_id";
        $this->memo_number = "invoice_sales.memo_number";
    }
}

