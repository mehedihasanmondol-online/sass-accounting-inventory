<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

use Dompdf\Dompdf;
class WorkingHourReport
{
    public $assistant;

    public $start_date = "";
    public $end_date = "";
    public $receiver_id = "";
    public $designation_id = "";
    public $department_id = "";
    public $branch_id = "";
    public $status = "";
    public $user_ids = array();
    public $salary_sheet_id = "";
    public $member_id = "";
    public $template = "";
    public $staff_type = "";

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'start_date' => 'required|date',
            'end_date' => 'required|date',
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
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->designation_id = $_REQUEST['designation'] ?? $this->designation_id;
        $this->department_id = $_REQUEST['department'] ?? $this->department_id;
        $this->status = $_REQUEST['status'] ?? $this->status;
        $this->user_ids = $_REQUEST['admin_user_id'] ?? $this->user_ids;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->salary_sheet_id = $_REQUEST['salary_sheet_id'] ?? $this->salary_sheet_id;
        $this->member_id = $_REQUEST['member_id'] ?? $this->member_id;
        $this->template = $_REQUEST['template'] ?? $this->template;
        $this->staff_type = $_REQUEST['staff_type'] ?? $this->staff_type;
        return true;
    }


    public function get_query_rows($user_id="")
    {
        $columns = $this->assistant->crud->columns_by_model(new \App\Attendance\Model\AttendanceWorkingHourReportDetailView());
        $sql = "left join admins on attendance.user_id = admins.user_id 
            left join tags as designation_tag on designation_tag.id = admins.designation 
            left join profiles on profiles.user_id = admins.user_id 
            left join pay_structure_templates on pay_structure_templates.id = admins.pay_structure_template_id or pay_structure_templates.designation = admins.designation 
            
            
                
            where 
            ";

        $sql_data = array(
        );

        if ($this->template == "salary"){
            $join_event_types = $this->assistant->crud->sql_in_maker(
                array_merge(
                    array("present"),
                    (new CalendarEvent())->actionable_event_types
                )
            );
            $sql .= " attendance.event_type in($join_event_types)  ";
        }
        else{
            $sql .= " attendance.event_type = :event_type  ";
            $sql_data[':event_type'] = "present";
        }

        if ($this->member_id){
            $sql .= " and profiles.member_id like :member_id";
            $sql_data[':member_id'] = "%".$this->member_id."%";
        }
        if ($this->designation_id){
            $sql .= " and admins.designation = :designation";
            $sql_data[':designation'] = $this->designation_id;
        }
        if ($this->department_id){
            $sql .= " and admins.department = :department_id";
            $sql_data[':department_id'] = $this->department_id;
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



        if ($this->branch_id){
            $sql .= " and attendance.institute_id = :branch_id";
            $sql_data[':branch_id'] = $this->branch_id;
        }

        if ($this->start_date){
            $sql .= " and attendance.event_date>=:start_date ";
            $sql_data[':start_date'] = $this->start_date;

        }

        if ($this->end_date){
            $sql .= " and attendance.event_date<=:end_date ";
            $sql_data[':end_date'] = $this->end_date;

        }

        if ($this->receiver_id){

            $sql .= " and admins.user_id = :user_id";
            $sql_data[':user_id'] = $this->receiver_id;
        }

        if ($user_id){
            $sql .= " and attendance.user_id = :attr_user_id";
            $sql_data[':attr_user_id'] = $user_id;
        }

        $sql .= " group by attendance.event_date,attendance.user_id,attendance.event_type order by attendance.time desc ";

        return $this->assistant->crud->retriever("attendance",$columns,$sql,$sql_data,true);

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

            $date_difference = $this->assistant->time->date_difference($this->start_date,$this->end_date,"%a") + 1;

            if ($date_difference > 31){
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


            if ($this->template and $export !== 'pdf'){
                $report_info .= "<p>Report type: ".(new StringAction())->readable_text($this->template);
                $report_info_array[] = "Report type: ".(new StringAction())->readable_text($this->template);
            }

            if ($export === 'pdf'){
                $report_info .= "<p>Date: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00");
                $report_info_array[] = "Date: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00");

            }
            else{
                $report_info .= "<p>Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
                $report_info_array[] = "Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

            }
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
            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));


            $days_in_this_month = $this->assistant->time->text_date_time(
                "d",
                $this->assistant->time->last_date_of_date($this->start_date)." 00:00:00"
            );

            $attendance_instance = new Attendance($this->assistant->crud->connection);
            $total_benefit = 0;
            $summery_view = 0;
            $total_working_hour = 0;
            $salary_report = 0;
            $hours_array = array();
            $over_time_arrays = array();

            $total_basic_salary = 0;
            $total_over_time_salary = 0;

            if ($date_difference > $days_in_this_month and  $this->template == "salary"){
                throw new Exception("Salary not allow upto $days_in_this_month days at a time! As per date range.");
            }

            if ($this->template == "summary" or $this->template == "salary"){
                $sql = "left join admins on attendance.user_id = admins.user_id 
           
                where 
                ";


                $sql_data = array(
                );

                if ($this->template == "salary"){
                    $join_event_types = $this->assistant->crud->sql_in_maker(
                        array_merge(
                            array("present"),
                            (new CalendarEvent())->actionable_event_types
                        )
                    );
                    $sql .= " attendance.event_type in($join_event_types)  ";
                }
                else{
                    $sql .= " attendance.event_type = :event_type  ";
                    $sql_data[':event_type'] = "present";
                }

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

                if ($this->start_date){
                    $sql .= " and attendance.event_date>=:start_date ";
                    $sql_data[':start_date'] = $this->start_date;

                }

                if ($this->end_date){
                    $sql .= " and attendance.event_date<=:end_date ";
                    $sql_data[':end_date'] = $this->end_date;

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

                $available_attendance_users = $this->assistant->crud->retriever("attendance","attendance.user_id",$sql,$sql_data,true);
                $data = array();

                $summery_view = 1;

                $array_instance = new ArrayAction();
                foreach ($available_attendance_users as $index => $available_user){
                    $user_id = $available_user['user_id'];
                    $logs = $this->get_query_rows($available_user['user_id']);

                    if ($logs){
                        $hours = array();
                        $over_times = array();
                        foreach ($logs as $li_index => $log){

                            /// set default structure
                            $logs[$li_index] = array_merge(
                                $log,
                                array(
                                    "basic" => 0,
                                    "working_days" => 0,
                                    "over_time" => 0,
                                    "over_time_amount" => 0,
                                    "total_hours" => 0,
                                    "extra_benefit" => 0,
                                    "break_string" => 0,
                                    "salary" => 0
                                )
                            );
                            $log = $logs[$li_index];

                            if ($log['in_time'] and $log['out_time']
                            ){
                                $working_hour_calculation = $attendance_instance->working_hour_calculator($log);
                                $hours[] = $working_hour_calculation['total_hours'];

                                if (
                                    ($this->template == 'summary' or $this->template == 'salary')

                                    and ($log['overtime_enable'] === null or $log['overtime_enable'] == 1)
                                ){

                                    $total_decimal_hours = $this->assistant->time->time_to_decimal($working_hour_calculation['total_hours']);
                                    if ($total_decimal_hours and $logs[0]['service_hour'] < $total_decimal_hours){
                                        $over_times[] = $this->assistant->time->decimal_to_time($total_decimal_hours - $logs[0]['service_hour']);
                                    }




                                }

                            }
                        }


                        $salary_data = array(
                            "basic" => 0,
                            "working_days" => 0,
                            "over_time" => $this->assistant->time->hours_calculator($over_times),
                            "over_time_amount" => 0,
                            "salary" => 0
                        );
//                        $this->assistant->print_array($salary_data['over_time']);
                        if ($this->template == 'salary'){
                            $salary_report = 1;
                            try{

                                $total_working_days = count($logs);
                                // only present,holiday,leave,training,tour days salary
                                $salary_instance = new Salary($this->assistant->crud->connection);
                                $salary_instance->form_data_collection(array(
                                    "receiver_id" => $user_id
                                ));
                                $pay_structure = new PayStructure($this->assistant->crud->connection);
                                $pay_structure->update_properties($salary_instance->pay_structure_id);

                                if ($pay_structure->assigned){
                                    $salary_instance->service_hour = $pay_structure->service_hour;

                                    $salary_per_day = $pay_structure->basic_amount / $days_in_this_month;

                                    $over_time = "00:00";
                                    $over_time_pay_off = 0;

                                    if ($pay_structure->over_time_pay_off_rule_status
                                        and $this->assistant->time->time_to_decimal($salary_data['over_time']) > 0
                                    ) {
                                        // early out pay off
                                        $over_time_pay_off_rules = (new OverTimePayOffRule($this->assistant->crud->connection))->get_promotion_rules($salary_instance->pay_structure_id);
                                        $over_time_pay_off_calculation = $salary_instance->over_time_calculation(
                                            $over_time_pay_off_rules
                                            , $pay_structure->over_time_pay_off_rule_category
                                            , $pay_structure->basic_amount
                                            , $salary_per_day
                                            , $this->assistant->time->time_to_decimal($salary_data['over_time'])
                                        );

                                        $over_time_pay_off = $over_time_pay_off_calculation['bonus_amount'];
                                        $over_time = $this->assistant->time->decimal_to_time($over_time_pay_off_calculation['total_over_time']);

                                        $total_over_time_salary += $over_time_pay_off;


                                    }


                                    $basic_salary = $total_working_days * $salary_per_day;

                                    $salary_data = array(
                                        "working_days" => $total_working_days,
                                        "basic" => $this->assistant->number->amount($basic_salary),
                                        "over_time" => $over_time,
                                        "over_time_amount" => $this->assistant->number->amount($over_time_pay_off),
                                        "salary" => $this->assistant->number->amount($basic_salary + $over_time_pay_off)
                                    );


                                    $total_basic_salary += $basic_salary;
                                }



                            }catch (Exception $e){

                            }



                        }



                        $data[$index] = array_merge($logs[0],array(
                            "total_hours" => $this->assistant->time->hours_calculator($hours),
                            "date" => $debugger->date_range_string,
                            "in_time" => "",
                            "out_time" => "",
                            "salary_report" => $salary_report,
                            "summery_view" => $summery_view,
                        ),$salary_data);



                    }

                }

                $debugger->data = array_values($data);
            }
             else{

                 $query_rows = $this->get_query_rows();
                 //                $this->assistant->print_array($query_rows);
                 foreach ($query_rows as $index => $query_row){

                     /// set default structure
                     $query_rows[$index] = array_merge(
                         $query_row,
                         array(
                             "basic" => 0,
                             "working_days" => 0,
                             "over_time" => 0,
                             "over_time_amount" => '',
                             "total_hours" => 0,
                             "extra_benefit" => 0,
                             "break_string" => '',
                             "salary" => 0
                         )
                     );

                     $query_row = $query_rows[$index];


                     if ($query_row['in_time'] and $query_row['out_time']){
 //                        $this->assistant->print_array($query_row);
                         $query_rows[$index] = array_merge($query_row,$attendance_instance->working_hour_calculator($query_row));
                         $query_rows[$index]['out_time'] = $this->assistant->time->text_date_time("g:i A",$query_row['out_time']);

 //                        $this->assistant->print_array($query_rows[$index]);
                         $breaks_string = array();

                         foreach ($query_rows[$index]['breaks'] as $in => $break){
                             $breaks_string[] = "B".($in + 1)."(".$break['hour'].")";
                         }



                         if ($this->template == "extra_benefit"){
                             $decimal_hour = $this->assistant->time->time_to_decimal($query_rows[$index]['total_hours']);
                             $user_pay_structure = (new Admin($this->assistant->crud->connection))->get_basic_pay_structure($query_row['user_id']);
                             if ($user_pay_structure){
                                 if ($decimal_hour >= $user_pay_structure['extra_benefit_hour'] ){
                                     $total_benefit += $user_pay_structure['extra_benefit_amount'];
                                     $query_rows[$index]['extra_benefit'] = $user_pay_structure['extra_benefit_amount'];
                                 }
                                 else{
                                     unset($query_rows[$index]);
                                 }

                             }

                             else{
                                 unset($query_rows[$index]);
                             }
                         }
                         elseif ($this->template == "details"){
                             $hours_array[] = $query_rows[$index]['total_hours'];

 //                            $this->assistant->print_array($query_rows[$index]['total_hours']);
                             $decimal_total_hours = $this->assistant->time->time_to_decimal($query_rows[$index]['total_hours']);

                             if ($query_rows[$index]['service_hour'] and $query_rows[$index]['service_hour'] < $decimal_total_hours){
                                 if ($query_row['overtime_enable'] === null or $query_row['overtime_enable'] == 1){
                                    $breaks_string[] = "O(".$this->assistant->time->decimal_to_time($decimal_total_hours - $query_rows[$index]['service_hour']).")";
                                    $over_time_arrays[] = $this->assistant->time->decimal_to_time($decimal_total_hours - $query_rows[$index]['service_hour']);

                                 }

                             }
                         }

                         if (isset($query_rows[$index])){
                             $query_rows[$index]['break_string'] = join(", ",$breaks_string);
                         }



                        
                     }
                     elseif ($this->template == "extra_benefit"){
                         unset($query_rows[$index]);
                     }

                     if (isset($query_rows[$index])) {
                         $query_rows[$index]['date'] = $this->assistant->time->text_date_time("j M, Y ", $query_row['time']);
                         $query_rows[$index]['in_time'] = $this->assistant->time->text_date_time("g:i A", $query_row['in_time']);
                     }

                 }

                 $debugger->data = array_values($query_rows);
             }

//            $this->assistant->print_array($hours_array);
//            $this->assistant->print_array($this->assistant->time->hours_calculator($hours_array));
            $debugger->add_property('total_basic_salary',$this->assistant->number->amount($total_basic_salary));
            $debugger->add_property('total_over_time_salary',$this->assistant->number->amount($total_over_time_salary));
            $debugger->add_property('total_salary',$this->assistant->number->amount($total_basic_salary + $total_over_time_salary));
            $debugger->add_property('summery_view',$summery_view);
            $debugger->add_property('salary_report',$salary_report);
            $debugger->add_property('total_benefit',$total_benefit);
            $debugger->add_property('total_working_hour',$this->assistant->time->hours_calculator($hours_array));
            $debugger->add_property('total_over_time',$this->assistant->time->hours_calculator($over_time_arrays));
            if (!$hours_array){
                $debugger->add_property('total_working_hour',0);
            }
            if (!$over_time_arrays){
                $debugger->add_property('total_over_time',0);
            }

            $debugger->add_property('record_exist',0);
            if ($debugger->data){
                $debugger->add_property('record_exist',1);
            }



            if ($export === "pdf"){
                if ($debugger->data){
                    try{
                        $output = '';
                        $file_instance = new FileAction();
                        $folder = 'uploads/export/report/pdf';
                        $file_url = $file_instance->folder_maker($folder).(new Client())->main_domain().'working_hour.pdf';


                        // instantiate and use the dompdf class
                        $dompdf = new Dompdf();
                        $template_maker = new Mustache_Engine(array(
                            'escape' => function($value) {
                                return $value;
                            }
                        ));

                        $debugger->add_property('scripts',array(
                            file_get_contents(PROJECT_ROOT.'static/app/bower_components/uikit/css/uikit.almost-flat.min.css'),
                            file_get_contents(PROJECT_ROOT.'static/app/assets/css/main.css'),
//                            file_get_contents(PROJECT_ROOT.'static/app/assets/css/themes/themes_combined.min.css'),
//                            file_get_contents(PROJECT_ROOT.'static/app/assets/css/login_page.min.css'),
                            file_get_contents(PROJECT_ROOT.'static/app/assets/css/style.css'),
                        ));

                        $output = $template_maker->render(file_get_contents(PROJECT_ROOT."controllers/app/payroll/attendance/template/working-hour-report-pdf.html"),$debugger->conclusion());

                        unset($debugger->scripts);
//                        $debugger->add_property('html',$output);

                        $dompdf->loadHtml($output);

                        // (Optional) Setup the paper size and orientation
                        $dompdf->setPaper('A4', 'portrait');

                        $dompdf->render();
//                         Render the HTML as PDF
                        $output = $dompdf->output();

                        $upload_stream = $file_instance->stream_uploader("working-hour-report.pdf",$output,"uploads/export/report/pdf/".date("Y/m/d"));
                        if (!$upload_stream->status){
                            $debugger->merge_issues_from_other($upload_stream);
                        }


                        $debugger->add_property('file_path',$upload_stream->data['file_path']);
                        $debugger->add_property('file_name','working_hour_report.pdf');
                        $debugger->data = array();



                    }catch (Exception $exception){
                        $debugger->add_error($exception->getMessage());
                    }
                }
                else{
                    $debugger->add_message("Data not found");
                }
            }
            else if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $excel_rows[] = array("simple_row" => "Working hour report");
                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }

                    $excel_rows[] = array("simple_row" => '');


                    $debugger->add_property('total_basic_salary',$this->assistant->number->amount($total_basic_salary));
                    $debugger->add_property('total_over_time_salary',$this->assistant->number->amount($total_over_time_salary));
                    $debugger->add_property('total_salary',$this->assistant->number->amount($total_basic_salary + $total_over_time_salary));
                    $debugger->add_property('summery_view',$summery_view);
                    $debugger->add_property('salary_report',$salary_report);
                    $debugger->add_property('total_benefit',$total_benefit);
                    $debugger->add_property('total_working_hour',$this->assistant->time->hours_calculator($hours_array));
                    $debugger->add_property('total_over_time',$this->assistant->time->hours_calculator($over_time_arrays));


                    $total_labels = array(
                        "total_basic_salary"
                        ,"total_over_time_salary"
                        ,"total_salary"
                        ,"total_benefit"
                        ,"total_working_hour"
                        ,"total_over_time"
                    );
                    foreach ($total_labels as $label){
                        $excel_rows[] = array("general_row" => array(
                            (new StringAction())->readable_text($label),
                            $debugger->$label
                        ));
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