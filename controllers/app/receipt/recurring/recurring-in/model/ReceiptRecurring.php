<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:20 PM
 */

namespace App\ReceiptRecurring\Model;


trait ReceiptRecurringTrait{
    public $id = "";
    public $document_id = "";
    public $net_payable_amount = "";
    public $grand_total = "";
    public $total_paid_amount = "";
    public $bank_reconciliation = "";
    public $issue_date = "";
    public $note = "";
    public $memo_number = "";
    public $reference_document_id = "";
    public $recurring_type = "";
    public $installment_time = "";
    public $installment_date = "";
    public $bank_id = "";
    public $installment_remain = "";
    public $recurring_date = "";
}

class ReceiptRecurring
{
    use ReceiptRecurringTrait;
}

class ReceiptRecurringSchema implements \ModelInterface {
    use ReceiptRecurringTrait;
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


class ReceiptRecurringView extends ReceiptRecurring {
    public function __construct()
    {
        $this->document_id = "receipt_recurring_records.document_id";

        $this->issue_date = "receipt_recurring_records.issue_date";
        $this->memo_number = "receipt_recurring_records.memo_number";
        $this->net_payable_amount = "receipt_recurring_records.net_payable_amount";
        $this->bank_reconciliation = "receipt_recurring_records.bank_reconciliation";
        $this->grand_total = "receipt_recurring_records.grand_total";
        $this->total_paid_amount = "receipt_recurring_records.total_paid_amount";
        $this->note = "receipt_recurring_records.note";
        $this->reference_document_id = "receipt_recurring_records.reference_document_id";
        $this->recurring_date = "receipt_recurring_records.recurring_date";
        $this->recurring_type = "receipt_recurring_records.recurring_type";
        $this->bank_id = "receipt_recurring_records.bank_id";
        $this->installment_remain = "receipt_recurring_records.installment_remain";
        $this->installment_time = "receipt_recurring_records.installment_time";


    }
}

class ReceiptRecurringDocumentView extends ReceiptRecurringView {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $payment_status = "documents.payment_status";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option document_type_option";

    public $creator_id = "documents.creator_id";
    public $receiver_id = "documents.receiver_id";
    public $branch_id = "documents.branch_id";
    public $check_user_id = "checked_documents.user_id as check_user_id";

    public $check_status_text = "case when checked_documents.id is null then 0 else checked_documents.status end as check_status_text";


    public function __construct()
    {
        parent::__construct();
    }
}

class ReceiptRecurringDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $different_date = "";
    public $issue_date = "";
    public $items = array();
    public $amount_as_words = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_issue_date = "";
    public $activities = array();
    public $remain_adjustment_amount = 0;
    public $payment_amount = 0;
    public $payment_switch = 0;
    public $payment_button_text = 'Collection';
    public $payments = array();
}

class ReceiptRecurringBasicView extends ReceiptRecurring {
    public $member_id = "documents.member_id";
    public $receiver_name = "profiles.name as receiver_name";
    public $flag = "creator_profile.name as flag";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $payment_status = "documents.payment_status";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "receipt_recurring_records.document_id";
        $this->memo_number = "receipt_recurring_records.memo_number";
    }
}

class ReceiptRecurringDashboardView extends ReceiptRecurring {
    public $date = "HOUR(documents.time) as date";
    public function __construct()
    {
        $this->net_payable_amount = "receipt_recurring_records.net_payable_amount as amount";
    }
}
