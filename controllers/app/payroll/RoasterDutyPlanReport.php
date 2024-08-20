<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

class RoasterDutyPlanReport
{
    public $assistant;

    public $receiver_id = "";
    public $start_date = "";
    public $end_date = "";
    public $designation_id = "";
    public $branch_id = "";
    public $member_id = "";
    public $status = "";
    public $time_frame = "";
    public $user_ids = array();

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
        $this->designation_id = $_REQUEST['designation'] ?? $this->designation_id;
        $this->status = $_REQUEST['status'] ?? $this->status;
        $this->user_ids = $_REQUEST['admin_user_id'] ?? $this->user_ids;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->assistant->client->logged_branch_id();
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->member_id = $_REQUEST['member_id'] ?? $this->member_id;
        $this->time_frame = $_REQUEST['time_frame'] ?? $this->time_frame;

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

            if ($this->assistant->time->date_difference($this->start_date,$this->end_date,"%d") != 6){
                $debugger->add_message('Date difference must be 7 day');
                return $debugger;
            }

            $days = array();

            $line_date = $this->start_date;
            for ($i = 0; $i < 7; $i++){
                $days[] = array(
                    "day" => $this->assistant->time->next_time($i,0,0,"w",$line_date." 00:00:00"),
                    "day_name" => $this->assistant->time->next_time($i,0,0,"l",$line_date." 00:00:00"),
                );

            }

            $debugger->add_property('columns',$days);

            $string_instance = new StringAction();
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_property();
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


            if ($this->status){
                $report_info .= "<p>Status: ".(new StringAction())->readable_text($this->status);
                $report_info_array[] = "status: ".(new StringAction())->readable_text($this->status);
            }

            $report_info .= "<p>".$this->time_frame.": ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
            $report_info_array[] = $this->time_frame.": ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");


            $tag_ids = array($this->designation_id);
            $tags = (new Tag($this->assistant->crud->connection))->get_list_by_tag_ids($tag_ids);
            foreach ($tags as $tag_info){
                $report_info .= "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
                $report_info_array[] = "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
            }

            $debugger->add_property('report_info',$report_info);

            $footer_text = "";
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->assistant->client->logged_user_id());
            $footer_text .= "Generated by ".$profile_instance->name;
            $footer_text .= " - on ".date("M d,Y H:i:s A");
            $debugger->add_property('print_time',$footer_text);

            $columns = $this->assistant->crud->columns_by_model(new \App\RoasterDutyPlan\Model\RoasterDutyPlanReportView());
            $sql = "
            left join user_institutes on user_institutes.user_id = admins.user_id 
            left join shifts on shifts.id = user_institutes.shift_id 
            left join roaster_duty_plans on roaster_duty_plans.user_id = admins.user_id and 
            roaster_duty_plans.start_date = :start_date 
            and roaster_duty_plans.end_date = :end_date 
            
            left join profiles on profiles.user_id = admins.user_id 
            left join tags as designation_tag on designation_tag.id = admins.designation 
           
            where admins.active != :delete
            ";

            $sql_data = array(
                ":delete" => 2,
                ":start_date" => $this->start_date,
                ":end_date" => $this->end_date,
            );

            if ($this->designation_id){
                $sql .= " and admins.designation = :designation";
                $sql_data[':designation'] = $this->designation_id;
            }

            if ($this->receiver_id){
                $sql .= " and admins.user_id = :user_id";
                $sql_data[':user_id'] = $this->receiver_id;
            }

            if ($this->member_id){
                $sql .= " and profiles.member_id like :member_id";
                $sql_data[':member_id'] = "%".$this->member_id."%";
            }


            if ($this->branch_id){
                $sql .= " and user_institutes.institute_id = :branch_id";
                $sql_data[':branch_id'] = $this->branch_id;
            }

            $sql .= " group by admins.id ";

            $sql .= " having shift_assigned = 1 ";
//
            if ($this->status == "Set"){
                $sql .= " and plan_generated = :done ";
                $sql_data[':done'] = 1;
            }
            elseif ($this->status == "Not set"){
                $sql .= " and plan_generated = :done ";
                $sql_data[':done'] = 0;
            }


            $debugger->data = $this->assistant->crud->retriever("admins",$columns,$sql,$sql_data,true);

            $current_date = date("Y-m-d");
            foreach ($debugger->data as $index => $item){

                for ($i=0; $i <= 6; $i++){
                    $debugger->data[$index]['day_'.$i.'_editable'] = 1;
                    if ($item['plan_generated']){
                        $i_date = $this->assistant->time->next_time($i,0,0,"Y-m-d",$item['start_date']." 00:00:00");
                        $debugger->data[$index]['day_'.$i.'_editable'] = $i_date >= $current_date ? 1 : 0 ;
                    }
                    else{
                        $i_date = $this->assistant->time->next_time($i,0,0,"Y-m-d",$this->start_date." 00:00:00");
                        $debugger->data[$index]['day_'.$i.''] = $i_date >= $current_date ? null : 'not_assigned' ;
                        $debugger->data[$index]['day_'.$i.'_editable'] = $i_date >= $current_date ? 1 : 0 ;
                    }

                }

            }

            if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $excel_rows[] = array("simple_row" => "Roaster duty plan report");
                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }
                    $excel_rows[] = $debugger->data;

                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,"Roaster duty plan report");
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