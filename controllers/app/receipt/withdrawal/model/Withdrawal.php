<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/3/2021
 * Time: 11:18 AM
 */

namespace App\Withdrawal\Model;

trait WithdrawalTrait{
    public $id = "";
    public $document_id = "";
    public $amount = "";
    public $issue_date = "";
    public $note = "";
    public $bank_id = "";
    public $active = "";
    public $total_paid_amount = "";
    public $bank_reconciliation = "";
    public $bank_reconciliation_type = "";
}


class Withdrawal
{
    use WithdrawalTrait;
}

class WithdrawalSchema implements \ModelInterface {
    use WithdrawalTrait;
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

class WithdrawalView extends Withdrawal {
    public function __construct()
    {
        $this->document_id = "withdrawals.document_id";
        $this->issue_date = "withdrawals.issue_date";
        $this->note = "withdrawals.note";
        $this->amount = "withdrawals.amount";
        $this->total_paid_amount = "withdrawals.total_paid_amount";
        $this->bank_reconciliation_type = "withdrawals.bank_reconciliation_type";
        $this->bank_reconciliation = "withdrawals.bank_reconciliation";
        $this->active = "withdrawals.active";


    }
}
class WithdrawalPendingView extends Withdrawal {
    public $bank_account_name = "referrer_payment_methods.account_name as bank_account_name";
    public $bank_account_number = "referrer_payment_methods.account_number as bank_account_number";
    public function __construct()
    {
        $this->document_id = "withdrawals.document_id";
        $this->issue_date = "withdrawals.issue_date";
        $this->note = "withdrawals.note";
        $this->amount = "withdrawals.amount";
        $this->active = "withdrawals.active";

    }
}

class WithdrawalDocumentView extends WithdrawalView {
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
    public $bank_name = "bank_info.account_name as bank_name";
    public $account_number = "bank_info.account_number as account_number";

    public $check_status_text = "case when checked_documents.id is null then 0 else checked_documents.status end as check_status_text";


    public function __construct()
    {
        parent::__construct();
    }
}

class WithdrawalDocumentCustomPropertyView{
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
    public $date_format_issue_date = "";
    public $activities = array();
    public $payment_amount = 0;
    public $payment_switch = 0;
    public $payment_button_text = 'Collection';
    public $payments = array();
}


class WithdrawalBasicView extends Withdrawal {
    public $member_id = "documents.member_id";
    public $flag = "creator_profile.name as flag";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $payment_status = "documents.payment_status";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "withdrawals.document_id";
        $this->active = "withdrawals.active";
    }
}

class WithdrawalReportView extends Withdrawal {
    public $from_branch_name = "from_branch.name as from_branch_name";
    public $from_bank_name = "from_bank.name as from_bank_name";
    public $to_bank_name = "to_bank.name as to_bank_name";
    public $to_branch_name = "to_branch.name as to_branch_name";
    public $member_id = "from_document.member_id";
    public $flag = "profiles.name as creator_name";
    public $time = "from_document.time";
    public function __construct()
    {
        $this->document_id = "withdrawals.document_id";
        $this->amount = "withdrawals.amount";
    }
}


class ContraReceiveBasicView extends WithdrawalBasicView {
    public $receiver_name = "branches.name as receiver_name";

}

class WithdrawalDataTableView extends Withdrawal {
    public $bank_account_name = "referrer_payment_methods.account_name as bank_account_name";
    public $bank_account_number = "referrer_payment_methods.account_number as bank_account_number";
    public $time = "documents.time";
    public $member_id = "documents.member_id";
    public function __construct()
    {
        $this->document_id = "withdrawals.document_id";
        $this->note = "withdrawals.note";
        $this->amount = "withdrawals.amount";
        $this->total_paid_amount = "withdrawals.total_paid_amount";
        $this->active = "withdrawals.active";

    }
}
