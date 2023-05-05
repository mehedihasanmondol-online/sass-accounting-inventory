<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:12 AM
 */

namespace App\PurchaseDraft\Model;


use App\Purchase\Model\PurchaseTrait;

class PurchaseDraft
{
    use PurchaseTrait;
}

class PurchaseDraftSchema implements \ModelInterface {
    use PurchaseTrait;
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


class PurchaseDraftView extends PurchaseDraft {
    public function __construct()
    {
        $this->document_id = "bill_draft_purchases.document_id";
        $this->actual_total_price = "bill_draft_purchases.actual_total_price";
        $this->bank_reconciliation = "bill_draft_purchases.bank_reconciliation";

        $this->discount = "bill_draft_purchases.discount";
        $this->discount_type = "bill_draft_purchases.discount_type";
        $this->flat_discount = "bill_draft_purchases.flat_discount";
        $this->grand_total = "bill_draft_purchases.grand_total";
        $this->issue_date = "bill_draft_purchases.issue_date";
        $this->memo_number = "bill_draft_purchases.memo_number";
        $this->net_payable_amount = "bill_draft_purchases.net_payable_amount";
        $this->note = "bill_draft_purchases.note";
        $this->round_amount = "bill_draft_purchases.round_amount";
        $this->total_vat = "bill_draft_purchases.total_vat";
        $this->total_paid_amount = "bill_draft_purchases.total_paid_amount";
        $this->total_labor_cost = "bill_draft_purchases.total_labor_cost";
        $this->total_transport_cost = "bill_draft_purchases.total_transport_cost";
        $this->due_day = "bill_draft_purchases.due_day";
        $this->lc_date = "bill_draft_purchases.lc_date";
        $this->lc_number = "bill_draft_purchases.lc_number";
        $this->ind_date = "bill_draft_purchases.ind_date";
        $this->ind_number = "bill_draft_purchases.ind_number";
        $this->exchange_rate = "bill_draft_purchases.exchange_rate";
        $this->exchange_currency = "bill_draft_purchases.exchange_currency";
        $this->customer_id = "bill_draft_purchases.customer_id";
    }
}

class PurchaseDraftCopyView extends PurchaseDraftView {
    public function __construct()
    {
        parent::__construct();
        $this->document_id = "";
    }
}




class PurchaseDraftDocumentView extends PurchaseDraftView {
    public $receiver_id = "documents.receiver_id";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option as document_type_option";


}

class PurchaseDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $coordinator_ids = "";
    public $items = array();
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_issue_date = "";
}

class PurchaseDraftBasicView extends PurchaseDraft {
    public $company_name = "customer_profile.name as receiver_name";
    public $flag = "creator_profile.name as flag";
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "bill_draft_purchases.document_id";
    }
}
