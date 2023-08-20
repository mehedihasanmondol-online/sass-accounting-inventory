<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 11:10 AM
 */

class SalarySheet
{
    public $model;
    public $assistant;

    use \App\SalarySheet\Model\SalarySheetTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SalarySheet\Model\SalarySheet();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\SalarySheet\Model\SalarySheetView());
        $sql = "
        where salary_sheets.id = :id";
        $data = array(
            ":id" => $id,
        );

//        echo $columns;
        $result = $this->assistant->crud->retriever("salary_sheets",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }


        return true;

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $enrolment_data = $requirement['enrolment_data'] ?? 0;

        $data_table = new DataTable("salary_sheets");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\SalarySheet\Model\SalarySheetDataTableView());


        $sql = " 
    
        ";

        $sql .= "where  salary_sheets.active != :delete ";
        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }
        $sql .= " $data_table->order_sql ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        $SalarySheet_ids = array();
        foreach ($debugger->data['data'] as $SalarySheet){
            $SalarySheet_ids[] = $SalarySheet['id'];

        }

        $process_status_list = (new SalarySheetProcessStatus($this->assistant->crud->connection))->get_multiple_SalarySheet_process_status($SalarySheet_ids);
        
        foreach ($debugger->data['data'] as $index => $SalarySheet){
            $process_status_names = array();
            $filter = $array_instance->query_in_array($process_status_list, array(
                "SalarySheet_id" => $SalarySheet['id']
            ), true);
            foreach ($filter as $process_status) {
                $process_status_names[] = $process_status['process_status'];
            }
            if (!$process_status_names) {
                $process_status_names[] = "";
            }
            $process_status = join(", ", $process_status_names);
            $debugger->data['data'][$index]['process_status'] = $process_status;
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$SalarySheet['time']);
            $debugger->data['data'][$index]['cost'] = $this->assistant->number->amount($SalarySheet['cost'],2);


        }

        $debugger->status = 1;
        return $debugger;

    }

    public function report_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ];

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

    public function report_form_data_collection(){

        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;

        return true;
    }


    public function get_report($export=false){
        $debugger = new Debugger();

        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->report_form_data_validation();
            if (!$validation_result->status){
                $debugger->merge_issues_from_other($validation_result);
                return $debugger;
            }

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->report_form_data_collection();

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

            $report_info .= "<p>Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
            $report_info_array[] = "Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

            $debugger->add_property('report_info',$report_info);

            $footer_text = "";
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->assistant->client->logged_user_id());
            $footer_text .= "Generated by ".$profile_instance->name;
            $footer_text .= " - on ".date("M d,Y H:i:s A");
            $debugger->add_property('print_time',$footer_text);
            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));


            $columns = $this->assistant->crud->columns_by_model(new \App\SalarySheet\Model\SalarySheetReportView());
            $sql = "
            where salary_sheets.start_date >= :start_date and salary_sheets.end_date <= :end_date
            ";

            $sql_data = array(
                ":start_date" => $this->start_date,
                ":end_date" => $this->end_date,
            );

            if ($this->branch_id){
                $sql .= " and salary_sheets.branch_id = :branch_id";
                $sql_data[':branch_id'] = $this->branch_id;
            }


            $debugger->data = $this->assistant->crud->retriever("salary_sheets",$columns,$sql,$sql_data,true);

            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['date_range'] = $this->assistant->time->text_date_time("M d,Y",$item['start_date']." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$item['end_date']." 00:00:00");
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            }

            if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $excel_rows[] = array("simple_row" => "Salary sheet report");
                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }
                    $excel_rows[] = $debugger->data;

                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,"Salary sheet report");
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

    public function add($total_profile=1){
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

            $this->total_profiles = $total_profile;
            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);
                // make member id
                $member_id_maker_instance->create('salary_sheet',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->member_id = $member_id_maker_instance->generated_id;

                //save SalarySheet
                $this->assistant->crud->creator("salary_sheets",$this->assistant->crud->prepare_insert_data($this->model,$this));
                $debugger_instance->data['member_id'] = $this->member_id;
                $debugger_instance->data['id'] = $this->assistant->crud->last_insert_id();

                if (!$debugger_instance->issue_found()){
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

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'admin' => 'required',
            'designation' => 'required',
            'time_frame' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ];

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

        $this->active = 1;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->designation = $_REQUEST['designation'] ?? $this->designation;
        $this->admin = $_REQUEST['admin'] ?? $this->admin;
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->time_frame = $_REQUEST['time_frame'] ?? $this->time_frame;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->time = $this->assistant->time->current_time_stamp();




        if (!$this->branch_id and $this->admin){
            $user_institute = new UserInstitute($this->assistant->crud->connection);
            $user_institute->update_properties($this->admin);
            $this->branch_id = $user_institute->institute_id;
        }



        return true;
    }

    public function delete($SalarySheet_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($SalarySheet_id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("salary_sheets","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $SalarySheet_id
                    )
                ));
                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }
}