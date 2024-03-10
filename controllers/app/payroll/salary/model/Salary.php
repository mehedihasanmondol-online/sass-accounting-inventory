<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:20 PM
 */

namespace App\Salary\Model;


trait SalaryTrait{
    public $id = "";
    public $document_id = "";
    public $net_payable_amount = "";
    public $grand_total = "";
    public $total_paid_amount = "";
    public $bank_reconciliation = "";
    public $bank_reconciliation_type = "";
    public $payment_modes = "";
    public $issue_date = "";
    public $note = "";
    public $memo_number = "";
    public $reference_document_id = "";
    public $late_pay = "";
    public $early_out_pay = "";
    public $overtime = "";
}

class Salary
{
    use SalaryTrait;
}

class SalarySchema implements \ModelInterface {
    use SalaryTrait;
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


class SalaryView extends Salary {
    public function __construct()
    {
        $this->document_id = "salaries.document_id";

        $this->issue_date = "salaries.issue_date";
        $this->memo_number = "salaries.memo_number";
        $this->net_payable_amount = "salaries.net_payable_amount";
        $this->bank_reconciliation = "salaries.bank_reconciliation";
        $this->grand_total = "salaries.grand_total";
        $this->total_paid_amount = "salaries.total_paid_amount";
        $this->late_pay = "salaries.late_pay";
        $this->early_out_pay = "salaries.early_out_pay";
        $this->overtime = "salaries.overtime";
        $this->note = "salaries.note";


    }
}

class SalaryDocumentView extends SalaryView {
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
    public $start_date = "salary_sheets.start_date";
    public $end_date = "salary_sheets.end_date";

    public $check_status_text = "case when checked_documents.id is null then 0 else checked_documents.status end as check_status_text";


    public function __construct()
    {
        parent::__construct();
    }
}

class SalaryDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $different_date = "";
    public $issue_date = "";
    public $start_date = "";
    public $end_date = "";
    public $items = array();
    public $amount_as_words = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_issue_date = "";
    public $activities = array();
    public $remain_adjustment_amount = 0;
    public $payment_amount = 0;
    public $payment_switch = 0;
    public $public_payment_switch = 0;
    public $payment_button_text = 'Collection';
    public $payments = array();
}

class SalaryBasicView extends Salary {
    public $member_id = "documents.member_id";
    public $receiver_name = "profiles.name as receiver_name";
    public $flag = "creator_profile.name as flag";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $payment_status = "documents.payment_status";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "salaries.document_id";
        $this->memo_number = "salaries.memo_number";
    }
}

class SalaryDashboardView extends Salary {
    public $date = "HOUR(documents.time) as date";
    public function __construct()
    {
        $this->net_payable_amount = "salaries.net_payable_amount as amount";
    }
}

class SalaryGenerateListView extends Salary {
    public $designation_id = "designation_tag.tag as designation";
    public $name = "profiles.name as user_name";
//    public $image = "profiles.image";
//    public $mobile = "profiles.mobile";
    public $user_id = "profiles.user_id";
    public $start_date = "salary_sheets.start_date";
    public $end_date = "salary_sheets.end_date";
    public $salary_generated = "case when salary_sheets.id is null then 0 else 1 end as salary_generated";

}


class SalaryReportListView extends Salary {
    public $designation_id = "designation_tag.tag as designation";
    public $name = "profiles.name as user_name";
    public $user_id = "profiles.user_id";
    public $start_date = "salary_sheets.start_date";
    public $end_date = "salary_sheets.end_date";
    public $salary_sheet_id = "salary_sheets.member_id as salary_sheet_id";
    public $payment_status = "documents.payment_status";
    public $time = "documents.time";
    public function __construct()
    {
        $this->document_id = "salaries.document_id";
        $this->net_payable_amount = "salaries.net_payable_amount";
        $this->total_paid_amount = "salaries.total_paid_amount";
    }
}


class SalaryExistView extends Salary {
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $start_date = "salary_sheets.start_date";
    public $end_date = "salary_sheets.end_date";

}

