<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 12:19 PM
 */

class PayrollType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Payroll",9,"payroll");

//        $this->add_document_option("Leave",61,"leave_application",( new PayrollApplicationOption())->options,(new PayrollApplicationOptionSwitch())->switch_list());
//        $this->add_document_option("Training",62,"training_application",( new PayrollApplicationOption())->options,(new PayrollApplicationOptionSwitch())->switch_list());
        $this->add_document_option("Application",65,"application",( new PayrollApplicationOption())->options,(new PayrollApplicationOptionSwitch())->switch_list());
        $this->add_document_option("Attendance Request",66,"attendance_request",array(),(new PayrollAttendanceRequestOptionSwitch())->switch_list());
        $this->add_document_option("Salary",63,"salary",( new PayrollSalaryOption())->options,(new PayrollSalaryOptionSwitch())->switch_list());
        $this->add_document_option("Salary money receipt",64,"salary_money_receipt");

    }

    function set_document_meta($name, $id,$label)
    {
        // TODO: Implement set_document_meta() method.
        $this->set_meta($name,$id,$label);
    }
    function add_document_option($name, $id,$label,$options=array(),$switches=array())
    {
        // TODO: Implement add_document_option() method.
        $this->add_option($name,$id,$label,$options,$switches);
    }
}
