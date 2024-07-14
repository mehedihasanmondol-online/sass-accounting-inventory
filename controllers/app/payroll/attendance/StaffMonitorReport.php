<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

use Dompdf\Dompdf;
class StaffMonitorReport
{
    public $assistant;

    public $date = "";
    public $end_date = "";
    public $receiver_id = "";
    public $designation_id = "";
    public $department_id = "";
    public $branch_id = "";
    public $status = "";
    public $user_ids = array();
    public $salary_sheet_id = "";
    public $member_id = "";
    public $data_source = "";
    public $staff_type = "";

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'date' => 'required|date',
        ];
        $rules = array_merge($rules,$update_rules);

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){

        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->date = $_REQUEST['date'] ?? $this->date;
        $this->designation_id = $_REQUEST['designation'] ?? $this->designation_id;
        $this->department_id = $_REQUEST['department'] ?? $this->department_id;
        $this->status = $_REQUEST['status'] ?? $this->status;
        $this->user_ids = $_REQUEST['admin_user_id'] ?? $this->user_ids;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->salary_sheet_id = $_REQUEST['salary_sheet_id'] ?? $this->salary_sheet_id;
        $this->member_id = $_REQUEST['member_id'] ?? $this->member_id;
        $this->data_source = $_REQUEST['data_source'] ?? $this->data_source;
        $this->staff_type = $_REQUEST['staff_type'] ?? $this->staff_type;
        return true;
    }


    public function get_query_rows($user_id)
    {
        $columns = $this->assistant->crud->columns_by_model(new \App\Attendance\Model\StaffMonitorReportDetailView());
        $sql = "
            left join tags as designation_tag on designation_tag.id = admins.designation 
            left join profiles on profiles.user_id = admins.user_id 
      
            where admins.user_id = :attr_user_id
            ";

        $sql_data = array(
            ":attr_user_id" => $user_id,
            ":date" => $this->date,
        );


        if ($this->data_source == 'On map'){
            $sql .= " having mode = 'selfie' ";
        }
        elseif ($this->data_source == 'Leave'){
            $sql .= " having is_leave_application_exist is not null ";
        }
        elseif ($this->data_source == 'Day off'){
            $sql .= " having is_holiday_exist is not null ";
        }
        elseif ($this->data_source == 'On device'){
            $sql .= " having is_present_exist is not null ";
        }




        return $this->assistant->crud->retriever("admins",$columns,$sql,$sql_data);

    }

    public function get_total_staff()
    {
        $sql = "
            left join user_institutes on user_institutes.user_id = admins.user_id 
      
            where admins.active = :active
            ";

        $sql_data = array(
            ":active" => 1
        );

        if ($this->designation_id){
            $sql .= " and admins.designation = :designation";
            $sql_data[':designation'] = $this->designation_id;
        }
        if ($this->department_id){
            $sql .= " and admins.department = :department_id";
            $sql_data[':department_id'] = $this->department_id;
        }


        if ($this->branch_id){
            $sql .= " and user_institutes.institute_id = :branch_id";
            $sql_data[':branch_id'] = $this->branch_id;
        }


        if ($this->receiver_id){

            $sql .= " and admins.user_id = :user_id";
            $sql_data[':user_id'] = $this->receiver_id;
        }

        if ($this->staff_type){
            if ($this->staff_type == 'Without permanent'){
                $sql .= " and admins.staff_type != :without_permanent";
                $sql_data[':without_permanent'] = "Permanent";
            }
            else{
                $sql .= " and admins.staff_type = :staff_type";
                $sql_data[':staff_type'] = $this->staff_type;
            }
        }

        $sql .= " group by admins.user_id  ";

        return $this->assistant->crud->data_counter("admins",$sql,$sql_data);

    }


    public function get_report($export=false){
        $debugger = new Debugger();

        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger->merge_issues_from_other($validation_result);
                return $debugger;
            }

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();


            if ($this->assistant->time->date_difference($this->date,$this->end_date,"%a") > 30){
                $debugger->add_message("Date range not allow more than 31 days");
                return $debugger;
            }

            $string_instance = new StringAction();
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_property();
            $setting_instance->update_payroll_extra_benefit_property();
            $company_name = $setting_instance->company_name;
            $report_info = "<h4>$company_name</h4>";
            $report_info_array = array($company_name);
            if ($this->branch_id){
                $branch_instance = new Branch($this->assistant->crud->connection);
                $branch_instance->update_properties($this->branch_id);
                $report_info .= "<p>".$string_instance->readable_text($branch_instance->type).": ".$branch_instance->name;
                $report_info_array[] = $string_instance->readable_text($branch_instance->type).": ".$branch_instance->name;
            }
            else{
                $report_info .= "<p>Branch: All";
                $report_info_array[] = "Branch: All";
            }
            $profile = new Profile($this->assistant->crud->connection);
            if ($this->receiver_id){
                $profile->update_properties($this->receiver_id);

                $report_info .= "<p>Admin: ".$profile->name;
                $report_info_array[] = "Admin: ".$profile->name;
            }

            if ($this->staff_type){
                $report_info .= "<p>Staff type: ".$this->staff_type;
                $report_info_array[] = "Staff type: ".$this->staff_type;
            }


            if ($this->data_source){
                $report_info .= "<p>Date source: ".(new StringAction())->readable_text($this->data_source);
                $report_info_array[] = "Data source: ".(new StringAction())->readable_text($this->data_source);
            }

                $report_info .= "<p>Date: ".$this->assistant->time->text_date_time("M d,Y",$this->date." 00:00:00");
                $report_info_array[] = "Date: ".$this->assistant->time->text_date_time("M d,Y",$this->date." 00:00:00");


            $tag_ids = array($this->designation_id,$this->department_id);
            $tags = (new Tag($this->assistant->crud->connection))->get_list_by_tag_ids($tag_ids);
            foreach ($tags as $tag_info){
                $report_info .= "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
                $report_info_array[] = "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
            }

            $debugger->add_property('report_info',$report_info);

            $footer_text = "";
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->assistant->client->logged_user_id());
            if ($this->assistant->client->logged_user_id()){
                $footer_text .= "Generated by ".$profile_instance->name;
            }
            else{
                $footer_text .= "Generated by system ";
            }

            $footer_text .= " - on ".date("M d,Y H:i:s A");
            $debugger->add_property('print_time',$footer_text);
            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));


            $check_event_types = $this->assistant->crud->sql_in_maker(array("present","absent","leave_application","holiday"));

            $sql = "left join admins on attendance.user_id = admins.user_id 
                left join attendance_logs on attendance_logs.user_id = attendance.user_id and attendance.time = attendance_logs.time 
                
                left join tags as designation_tag on designation_tag.id = admins.designation 
                left join profiles on profiles.user_id = admins.user_id 
                
                where attendance.event_type in($check_event_types) 
                ";

            $sql_data = array(
            );

            if ($this->designation_id){
                $sql .= " and admins.designation = :designation";
                $sql_data[':designation'] = $this->designation_id;
            }
            if ($this->department_id){
                $sql .= " and admins.department = :department_id";
                $sql_data[':department_id'] = $this->department_id;
            }


            if ($this->branch_id){
                $sql .= " and attendance.institute_id = :branch_id";
                $sql_data[':branch_id'] = $this->branch_id;
            }

            if ($this->date){
                $sql .= " and attendance.event_date=:date ";
                $sql_data[':date'] = $this->date;

            }



            if ($this->receiver_id){

                $sql .= " and admins.user_id = :user_id";
                $sql_data[':user_id'] = $this->receiver_id;
            }

            if ($this->staff_type){
                if ($this->staff_type == 'Without permanent'){
                    $sql .= " and admins.staff_type != :without_permanent";
                    $sql_data[':without_permanent'] = "Permanent";
                }
                else{
                    $sql .= " and admins.staff_type = :staff_type";
                    $sql_data[':staff_type'] = $this->staff_type;
                }
            }

            $sql .= " group by attendance.user_id  ";

            if ($this->data_source == 'On map'){
                $sql .= " having mode = 'selfie' ";
            }
            elseif ($this->data_source == 'Leave'){
                $sql .= " having is_leave_application_exist is not null ";
            }
            elseif ($this->data_source == 'Day off'){
                $sql .= " having is_holiday_exist is not null ";
            }
            elseif ($this->data_source == 'On device'){
                $sql .= " having is_present_exist is not null ";
            }

            $columns = $this->assistant->crud->columns_by_model(new \App\Attendance\Model\StaffMonitorReportDetailView());

            $available_attendance_users = $this->assistant->crud->retriever("attendance",$columns,$sql,$sql_data,true);

            $summery_view = 1;

            $array_instance = new ArrayAction();
            $total_on_map = 0;
            $total_on_leave = 0;
            $total_on_day_off = 0;
            $total_on_device = 0;
            $total_on_absent = 0;
            $total_staff = $this->get_total_staff();

            foreach ($available_attendance_users as $index => $available_user){


                if ($available_user['last_log']){
                    $available_user['last_log'] = $this->assistant->time->text_date_time("",$available_user['last_log']);

                }


                $data_source = "";

                if ($available_user['mode'] == "selfie"){
                    $data_source = "On map";
                    $total_on_map++;
                }
                elseif ($available_user['is_leave_application_exist']){
                    $data_source = "Leave";
                    $total_on_leave++;
                }
                elseif ($available_user['is_holiday_exist']){
                    $data_source = "Day off";
                    $total_on_day_off++;
                }
                elseif ($available_user['is_absent_exist']){
                    $data_source = "Absent";
                    $total_on_absent++;
                }
                elseif ($available_user['is_present_exist']){
                    $data_source = "On device";
                    $total_on_device++;
                }



                $available_user['data_source'] = $data_source;


                $debugger->data[] = $available_user;

            }

            $debugger->add_property('total_absent',$total_on_absent);
            $debugger->add_property('total_on_device',$total_on_device);
            $debugger->add_property('total_on_map',$total_on_map);
            $debugger->add_property('total_on_day_off',$total_on_day_off);
            $debugger->add_property('total_on_leave',$total_on_leave);
            $debugger->add_property('total_on_absent',$total_on_absent + $total_staff - ($total_on_device + $total_on_map + $total_on_day_off + $total_on_leave + $total_on_absent));
            $debugger->add_property('total_staff',$total_staff);

            $debugger->add_property('record_exist',0);
            if ($debugger->data){
                $debugger->add_property('record_exist',1);
            }

            if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $excel_rows[] = array("simple_row" => "Staff monitor report");
                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }
                    $excel_rows[] = $debugger->data;

                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,"Working hour report");
                        if ($result->status){
                            $debugger = $result;

                        }

                    }catch (Exception $exception){
                        $debugger->add_error($exception->getMessage());
                    }
                }
                else{
                    $debugger->add_message("Data not found");
                }
            }


            if (!$debugger->issue_found()){
                $debugger->status = 1;
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        return $debugger;
    }

    public function save_salary_sheet(){
        $_REQUEST['active'] = 1;
        if (!$this->designation_id){
            $_REQUEST['designation'] = 0;
        }
        if (!$this->receiver_id){
            $_REQUEST['admin'] = 0;
        }


        return (new SalarySheet($this->assistant->crud->connection))->add(count($this->user_ids));
    }

    public function generate_salaries(){
        $debugger =  new Debugger();
        $_REQUEST['active'] = 1;
        $_REQUEST['reference_document_id'] = $this->salary_sheet_id;

        foreach ($this->user_ids as $user_id){
            $_REQUEST['receiver_id'] = $user_id;
            $add_salary = (new Salary($this->assistant->crud->connection))->add();
            if (!$add_salary->status){
                $debugger->merge_issues_from_other($add_salary);
            }
        }
        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;

    }


    public function bulk_salary_generate(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if (!$this->user_ids){
                $debugger_instance->add_message("At least 1 admin required");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                $save_salary_sheet = $this->save_salary_sheet();
                if (!$save_salary_sheet->status){
                    $debugger_instance->merge_issues_from_other($save_salary_sheet);
                }
                else{
                    $this->salary_sheet_id = $save_salary_sheet->data['id'];
                }

                $save_salary = $this->generate_salaries();
                if (!$save_salary->status){
                    $debugger_instance->merge_issues_from_other($save_salary);
                }

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message("Salary generated");
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
}