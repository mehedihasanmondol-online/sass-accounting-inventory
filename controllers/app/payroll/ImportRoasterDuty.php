<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/2/2021
 * Time: 2:24 PM
 */

class ImportRoasterDuty
{
    public $assistant;

    public $file = "";
    public $records = array();
    public $member_ids = array();
    public $branch_ids = array();
    public $weeks = array();

    public $days = array();
    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->days = (new RoasterDutyPlan($this->assistant->crud->connection))->days;
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'file' => 'required|uploaded_file:0,100M,xlsx'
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
        $this->file = $_FILES['file']['tmp_name'];
        return true;
    }

    public function file_parse(){
        $xlsx = SimpleXLSX::parse($this->file);
        if ($xlsx){
            $rows = $xlsx->rows();

            // first row as columns names
            $first_row = $rows[0];
            $columns = array_flip($first_row);

            // delete first row
            unset($rows[0]);

            $debugger = new Debugger();
            foreach ($rows as $index => $row){
                $record = array(
                    "user_id" => $row[$columns['Employee ID']],
                    "branch_id" => $row[$columns['Branch ID']],
                    "week" => $row[$columns['Week']],
                );

                foreach ($this->days as $d_i => $day){
                    if (isset($columns[$day])){
                        $record["day_".$d_i] = $row[$columns[$day]];
                    }
                    else{
                        $debugger->add_message($day." heading not found !");
                    }
                }

                if ($debugger->issue_found()){
                    $debugger->create_server_response();
                }


                $this->records[] = $record;
            }

        }

    }

    public function data_set(){
        $debugger = new Debugger();
        $branch_instance = new Branch($this->assistant->crud->connection);
        $profile_instance = new Profile($this->assistant->crud->connection);
        $shift_instance = new Shift($this->assistant->crud->connection);
        $user_institute_instance = new UserInstitute($this->assistant->crud->connection);

        foreach ($this->records as $index => $record_data){

            $this->member_ids[] = $record_data['user_id'];
            $this->weeks[] = $record_data['week'];

            $not_found_fields = array();

            $branch_instance->update_basic_properties_by_code($record_data['branch_id'],"","",1);
            if ($branch_instance->assigned){
                $record_data['branch_id'] = $branch_instance->branch_id;
                $this->branch_ids[] = $record_data['branch_id'];
            }
            else{
                $not_found_fields[] = "branch (".$record_data['branch_id'].")";
            }




            $profile_instance->update_properties_by_member_id($record_data['user_id'],1);
            if ($profile_instance->assigned){

                $user_institute_instance->update_properties($profile_instance->user_id);
                if ($user_institute_instance->assigned){
                    if ($user_institute_instance->institute_id !== $record_data['branch_id']){
                        $debugger->add_message($record_data['user_id']." Not found into entered branch");
                    }
                    else{
                        $record_data['user_id'] = $profile_instance->user_id;
                    }
                }
                else{
                    $debugger->add_message($record_data['user_id'].' not registered any branch');
                }


            }
            else{
                $not_found_fields[] = "employee (".$record_data['user_id'].")";
            }


            foreach ($this->days as $d_i => $day){

                if (strtolower(trim($record_data['day_'.$d_i])) == "day off"){
                    $record_data['day_'.$d_i] = "holiday";

                }
                elseif (strtolower(trim($record_data['day_'.$d_i])) == "leave"){
                    $record_data['day_'.$d_i] = "leave_application";
                }
                else{
                    $shift_instance->update_basic_properties_by_name($record_data['day_'.$d_i]);
                    if ($shift_instance->assigned){
                        $record_data['day_'.$d_i] = $shift_instance->id;
                    }
                    else{
                        $not_found_fields[] = $day." shift (".$record_data['day_'.$d_i].")";
                    }
                }

            }


            if ($not_found_fields){
                $debugger->add_message(($index + 1).' Row '.join(", ",$not_found_fields).' not found');
            }

            $this->records[$index] = $record_data;

        }

        $this->branch_ids = array_unique($this->branch_ids);

        if (!$this->branch_ids){
            $debugger->add_message("Branch id required");
        }

        if (count($this->branch_ids) > 1){
            $debugger->add_message("Only one branch data allow at a time!");
        }
        elseif(count($this->branch_ids) == 1){
            if ($this->assistant->client->logged_branch_id() != $this->branch_ids[0]){
                $debugger->add_message("Data allow only current logged branch!");
            }
        }



        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;

    }


    public function add(){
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

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }
            $this->file_parse();

            $data_set = $this->data_set();
            if (!$data_set->status){
                $debugger_instance->merge_issues_from_other($data_set);
            }


            if (!$this->records){
                $debugger_instance->add_message("Empty sheet");
            }
            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            $years_weeks_data = $this->assistant->time->get_current_years_weeks_data();
            foreach ($this->weeks as $week){

                if ($debugger_instance->issue_found()){
                    return $debugger_instance;
                }

                new MysqlTransaction(function ($transaction) use(&$debugger_instance,$week,&$total_done,$years_weeks_data){
                    $this->assistant->crud->connection = $transaction->connection;


                    $week_data = (new ArrayAction())->query_in_array($years_weeks_data,array(
                        "week_number" => $week
                    ));

                    if (!$week_data){
                        $debugger_instance->add_message($week." week data not found");
                    }
                    else{

                        $_REQUEST['user_id'] = array();
                        $_REQUEST['start_date'] = $week_data['start_date'];
                        $_REQUEST['end_date'] = $week_data['end_date'];

                        $week_records = (new ArrayAction())->query_in_array($this->records,array("week" => $week),true);
                        foreach ($week_records as $record){
                            $_REQUEST['user_id'][] = $record['user_id'];
                            foreach ($this->days as $d_i => $day){
                                $_REQUEST[$record['user_id'].'_week_day_'.$d_i] = $record["day_".$d_i];
                            }

                        }


                        $duty_add = (new RoasterDutyPlan($this->assistant->crud->connection))->bulk_generate();
                        if (!$duty_add->status){
                            $debugger_instance->add_message('<span class="uk-text-bold">Issue found week is '.$week.'</span>');
                            $debugger_instance->merge_issues_from_other($duty_add);
                        }
                        else{
                            $transaction->status = 1;
                        }
                    }


                },function ($transaction) use(&$debugger_instance){/// on error call back
                    $debugger_instance->add_error($transaction->error);
                });

            }

            if (!$debugger_instance->issue_found()){
                $debugger_instance->add_message('import done');
                $debugger_instance->status = 1;

            }




        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
}