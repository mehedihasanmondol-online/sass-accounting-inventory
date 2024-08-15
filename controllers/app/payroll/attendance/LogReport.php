<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

use Dompdf\Dompdf;
class LogReport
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
    public $device_sn = "";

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
        $this->device_sn = $_REQUEST['institute_device'] ?? $this->device_sn;
        return true;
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


            if ($this->assistant->time->date_difference($this->start_date,$this->end_date,"%a") > 30){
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
            if ($this->device_sn){
                $report_info .= "<p>Device: ".$this->device_sn;
                $report_info_array[] = "Device: ".$this->device_sn;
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



            $columns = $this->assistant->crud->columns_by_model( new \App\AttendanceLog\Model\AttendanceLogReportView());
            $sql = "
            left join admins on attendance_logs.user_id = admins.user_id 
            left join profiles on profiles.user_id = admins.user_id 
            left join tags as designation_tag on designation_tag.id = admins.designation 
            
            left join user_institutes on user_institutes.user_id = admins.user_id 

         
            where attendance_logs.id > '0' 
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
            if ($this->device_sn){
                $sql .= " and attendance_logs.device_sn = :device_sn";
                $sql_data[':device_sn'] = $this->device_sn;
            }



            if ($this->branch_id){
                $sql .= " and user_institutes.institute_id = :branch_id";
                $sql_data[':branch_id'] = $this->branch_id;
            }

            if ($this->start_date){
                $sql .= " and date(attendance_logs.time)>=:start_date ";
                $sql_data[':start_date'] = $this->start_date;

            }

            if ($this->end_date){
                $sql .= " and date(attendance_logs.time)<=:end_date ";
                $sql_data[':end_date'] = $this->end_date;

            }

            if ($this->receiver_id){

                $sql .= " and attendance_logs.user_id = :user_id";
                $sql_data[':user_id'] = $this->receiver_id;
            }

            $sql .= "  order by attendance_logs.time desc ";


            $debugger->data = $this->assistant->crud->retriever("attendance_logs",$columns,$sql,$sql_data,true);
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("d-m-Y g:i A",$item['time']);
            }
            if ($export === "pdf"){
                if ($debugger->data){
                    try{
                        $output = '';
                        $file_instance = new FileAction();
                        $folder = 'uploads/export/report/pdf';
                        $file_url = $file_instance->folder_maker($folder).(new Client())->main_domain().'attendance_log.pdf';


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

                        $output = $template_maker->render(file_get_contents(PROJECT_ROOT."controllers/app/payroll/attendance/template/log-report-pdf.html"),$debugger->conclusion());

                        unset($debugger->scripts);
//                        $debugger->add_property('html',$output);

                        $dompdf->loadHtml($output);

                        // (Optional) Setup the paper size and orientation
                        $dompdf->setPaper('A4', 'portrait');

                        $dompdf->render();
//                         Render the HTML as PDF
                        $output = $dompdf->output();

                        $upload_stream = $file_instance->stream_uploader("log-report.pdf",$output,"uploads/export/report/pdf/".date("Y/m/d"));
                        if (!$upload_stream->status){
                            $debugger->merge_issues_from_other($upload_stream);
                        }


                        $debugger->add_property('file_path',$upload_stream->data['file_path']);
                        $debugger->add_property('file_name','log_report.pdf');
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
                    $excel_rows[] = array("simple_row" => "Log report");
                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }
                    $excel_rows[] = $debugger->data;

                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,"Log report");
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



}