<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 12:23 PM
 */

namespace App\SaleOrder\Model;

trait SaleOrderTrait{
    public $id = "";
    public $document_id = "";
    public $grand_total = "";
    public $actual_total_price = "";
    public $vat = "";
    public $vat_type = "";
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
    public $adjustment_discount = "";
    public $service_total = "";
}
class SaleOrder
{
    use SaleOrderTrait;
}

class SaleOrderSchema implements \ModelInterface {
    use SaleOrderTrait;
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

class SaleOrderView extends SaleOrder {
    public function __construct()
    {
        $this->document_id = "invoice_sale_orders.document_id";
        $this->actual_total_price = "invoice_sale_orders.actual_total_price";
        $this->bank_reconciliation = "invoice_sale_orders.bank_reconciliation";
        $this->bonus_total = "invoice_sale_orders.bonus_total";
        $this->discount = "invoice_sale_orders.discount";
        $this->discount_type = "invoice_sale_orders.discount_type";
        $this->flat_discount = "invoice_sale_orders.flat_discount";
        $this->grand_total = "invoice_sale_orders.grand_total";
        $this->issue_date = "invoice_sale_orders.issue_date";
        $this->memo_number = "invoice_sale_orders.memo_number";
        $this->net_payable_amount = "invoice_sale_orders.net_payable_amount";
        $this->note = "invoice_sale_orders.note";
        $this->round_amount = "invoice_sale_orders.round_amount";
        $this->vat = "invoice_sale_orders.vat";
        $this->vat_type = "invoice_sale_orders.vat_type";
        $this->total_vat = "invoice_sale_orders.total_vat";
        $this->total_paid_amount = "invoice_sale_orders.total_paid_amount";
        $this->total_cancel_amount = "invoice_sale_orders.total_cancel_amount";
        $this->total_return_amount = "invoice_sale_orders.total_return_amount";
        $this->total_labor_cost = "invoice_sale_orders.total_labor_cost";
        $this->total_transport_cost = "invoice_sale_orders.total_transport_cost";
        $this->adjustment_discount = "invoice_sale_orders.adjustment_discount";
        $this->service_total = "invoice_sale_orders.service_total";
        $this->due_day = "invoice_sale_orders.due_day";
    }
}



class SaleOrderDocumentView extends SaleOrderView {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $payment_status = "documents.payment_status";
    public $delivery_status = "documents.delivery_status";
    public $check_status = "documents.check_status";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option document_type_option";

    public $creator_id = "documents.creator_id";
    public $receiver_id = "documents.receiver_id";
    public $check_user_id = "checked_documents.user_id as check_user_id";
    public $branch_id = "documents.branch_id";
    public $check_status_text = "case when checked_documents.id is null then 0 else checked_documents.status end as check_status_text";


    public function __construct()
    {
        parent::__construct();
    }
}

class SaleOrderOverDueView extends SaleOrder {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $receiver_id = "documents.receiver_id";
    public $payment_status = "documents.payment_status";
    public $customer_name = "customer_profile.name as customer_name";
    public function __construct()
    {
        $this->net_payable_amount = "invoice_sale_orders.net_payable_amount";
        $this->total_paid_amount = "invoice_sale_orders.total_paid_amount";
        $this->total_cancel_amount = "invoice_sale_orders.total_cancel_amount";
        $this->total_return_amount = "invoice_sale_orders.total_return_amount";
        $this->issue_date = "invoice_sale_orders.issue_date";
        $this->document_id = "invoice_sale_orders.document_id";
    }
}

class SaleOrderDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $different_date = "";
    public $issue_date = "";
    public $coordinator_names = "";
    public $coordinator_ids = "";
    public $items = array();
    public $services = array();
    public $amount_as_words = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $stock_customization = 0;
    public $return_adjustment = 0;
    public $customization = 0;
    public $date_format_issue_date = "";
    public $activities = array();
    public $payment_amount = 0;
    public $payment_switch = 0;
    public $payment_button_text = 'Collection';
}

class UndeliveredSaleOrderDocumentView extends SaleOrder {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option document_type_option";

    public $creator_id = "documents.creator_id";
    public $receiver_id = "documents.receiver_id";
    public $branch_id = "documents.branch_id";
    public $check_user_id = "";

    public function __construct()
    {
        $this->document_id = "invoice_sale_orders.document_id";
        $this->memo_number = "invoice_sale_orders.memo_number";
    }

}

class UndeliveredSaleOrderDocumentCustomPropertyView{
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
    public $saleOrder_member_id = "";
}



class SaleOrderBasicView extends SaleOrder {
    public $company_name = "customer_profile.name as receiver_name";
    public $receiver_image = "customer_profile.image as receiver_image";
    public $flag = "creator_profile.name as flag";
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $delivery_status = "documents.delivery_status";
    public $payment_status = "documents.payment_status";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "invoice_sale_orders.document_id";
        $this->memo_number = "invoice_sale_orders.memo_number";
    }
}

class SaleOrderDashboardView extends SaleOrder {
    public $date = "HOUR(documents.time) as date";
    public function __construct()
    {
        $this->net_payable_amount = "invoice_sale_orders.net_payable_amount as amount";
    }
}


class UserDocumentView extends SaleOrder {
    public $member_id = "documents.member_id";
    public $type_option = "documents.type_option";
    public $type = "documents.type";
    public function __construct()
    {
        $this->document_id = "documents.document_id";
    }
}

class SaleOrderReportView extends SaleOrder {
    public $member_id = "documents.member_id";
    public $type_option = "documents.type_option";
    public $type = "documents.type";
    public $net_invoice_amount = "documents.type";
    public $customer_name = "profiles.name as customer_name";
    public $customer_id = "profiles.member_id as customer_id";
    public $time = "documents.time";
    public function __construct()
    {
        $this->net_payable_amount = "invoice_sale_orders.net_payable_amount";
        $this->total_paid_amount = "invoice_sale_orders.total_paid_amount + invoice_sale_orders.total_return_amount + invoice_sale_orders.change_total as total_paid_amount ";
        $this->issue_date = "invoice_sale_orders.issue_date";
        $this->document_id = "invoice_sale_orders.document_id";
    }
}

