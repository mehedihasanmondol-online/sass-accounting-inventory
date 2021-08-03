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
    }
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

