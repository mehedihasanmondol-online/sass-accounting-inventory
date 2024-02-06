<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

class SalaryReport
{
    public $assistant;

    public $start_date = "";
    public $end_date = "";
    public $receiver_id = "";
    public $designation_id = "";
    public $branch_id = "";
    public $status = "";
    public $user_ids = array();
    public $salary_sheet_id = "";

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
        $this->status = $_REQUEST['status'] ?? $this->status;
        $this->user_ids = $_REQUEST['admin_user_id'] ?? $this->user_ids;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->salary_sheet_id = $_REQUEST['salary_sheet_id'] ?? $this->salary_sheet_id;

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
            if ($this->salary_sheet_id){
                $report_info .= "<p>SS ID: ".$this->salary_sheet_id."</p>";
                $report_info_array[] = "SS ID: ".$this->salary_sheet_id;
            }



            $report_info .= "<p>Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
            $report_info_array[] = "Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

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
            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));


            $columns = $this->assistant->crud->columns_by_model(new \App\Salary\Model\SalaryReportListView());
            $sql = "
            left join documents on documents.document_id = salaries.document_id 
          
            left join admins on admins.user_id = documents.receiver_id 
            left join salary_sheets on salary_sheets.id = salaries.reference_document_id 
            left join tags as designation_tag on designation_tag.id = admins.designation 
            
            left join profiles on profiles.user_id = admins.user_id 
            where documents.active != :delete
            ";

            $sql_data = array(
                ":delete" => 2,
            );

            if ($this->designation_id){
                $sql .= " and admins.designation = :designation";
                $sql_data[':designation'] = $this->designation_id;
            }
            if ($this->salary_sheet_id){
                $sql .= " and salary_sheets.member_id = :salary_sheet_id";
                $sql_data[':salary_sheet_id'] = $this->salary_sheet_id;
            }


            if ($this->branch_id){
                $sql .= " and documents.branch_id = :branch_id";
                $sql_data[':branch_id'] = $this->branch_id;
            }

            if ($this->start_date){
                $sql .= " and DATE(documents.time)>=:start_date ";
                $sql_data[':start_date'] = $this->start_date;

            }

            if ($this->end_date){
                $sql .= " and DATE(documents.time)<=:end_date ";
                $sql_data[':end_date'] = $this->end_date;

            }

            if ($this->receiver_id){
                $sql .= " and admins.user_id = :user_id";
                $sql_data[':user_id'] = $this->receiver_id;
            }

            if ($this->status != "") {
                $sql .= " and documents.payment_status = :payment_status ";
                $sql_data[':payment_status'] = $this->status;
            }


            $debugger->data = $this->assistant->crud->retriever("salaries",$columns,$sql,$sql_data,true);

            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['payable'] = 0;
                $debugger->data[$index]['date_range'] = $this->assistant->time->text_date_time("M d,Y",$item['start_date']." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$item['end_date']." 00:00:00");
                $debugger->data[$index]['net_payable_amount'] = $this->assistant->number->amount($item['net_payable_amount'] - $item['total_paid_amount'],2);

                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
                if ($item['payment_status'] == 0 or $item['payment_status'] == 2){
                    $debugger->data[$index]['payable'] = 1;
                }

            }

            if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $excel_rows[] = array("simple_row" => "Salary report");
                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }
                    $excel_rows[] = $debugger->data;

                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,"Salary report");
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