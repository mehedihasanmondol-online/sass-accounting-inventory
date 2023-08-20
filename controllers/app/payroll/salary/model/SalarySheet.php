<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 10:48 AM
 */

namespace App\SalarySheet\Model;


trait SalarySheetTrait
{
    public $id = "";
    public $member_id = "";
    public $start_date = "";
    public $end_date = "";
    public $total_profiles = "";
    public $time_frame = "";
    public $admin = "";
    public $designation = "";
    public $time = "";
    public $active = "";
    public $process_status = "";
    public $branch_id = "";

}

class SalarySheet{
    use SalarySheetTrait;
}

class SalarySheetSchema implements \ModelInterface{
    use SalarySheetTrait;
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

class SalarySheetView extends SalarySheet {
    public function __construct()
    {
        $this->id = "salary_sheets.id";
        $this->member_id = "salary_sheets.name";
        $this->start_date = "salary_sheets.start_date";
        $this->end_date = "salary_sheets.end_date";
        $this->admin = "salary_sheets.admin";
        $this->designation = "salary_sheets.designation";
        $this->total_profiles = "salary_sheets.total_profiles";
        $this->time_frame = "salary_sheets.time_frame";
        $this->time = "salary_sheets.time";
        $this->process_status = "salary_sheets.process_status";


    }
}

class SalarySheetDataTableView extends SalarySheet {
    public function __construct()
    {
        $this->name = "salary_sheets.name";
        $this->id = "salary_sheets.id";
        $this->cost = "salary_sheets.cost";
        $this->active = "salary_sheets.active";
        $this->time = "salary_sheets.time";
    }
}

class SalarySheetReportView extends SalarySheet {

    public function __construct()
    {
        $this->start_date = "salary_sheets.start_date";
        $this->end_date = "salary_sheets.end_date";
        $this->time = "salary_sheets.time";
        $this->time_frame = "salary_sheets.time_frame";
        $this->total_profiles = "salary_sheets.total_profiles";
        $this->member_id = "salary_sheets.member_id";
    }

}