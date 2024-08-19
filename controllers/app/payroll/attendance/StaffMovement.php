<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class StaffMovement
{
    public $model;
    public $assistant;

    use \App\StaffMovement\Model\StaffMovementTrait;

    public $institute_device = '';
    public $assigned = 0;
    public $time = "";
    public $date = "";
    public $before_rest_date = "";
    public $rest_date_calender_label = "rest_date";

    public function __construct($connection = null)
    {

        $this->model = new App\StaffMovement\Model\StaffMovement();
        $this->assistant = new CommonAssistant($connection);

    }

    public function is_exist($institute_id,$user_id,$date){
        $columns = $this->assistant->crud->columns_by_model(new App\StaffMovement\Model\StaffMovementView());
        $sql = " where 
        institute_id = :institute_id 
        and user_id = :user_id  
        and :date >= date(start_date_time) 
        and :date <= date(end_date_time)
        ";
        $data = array(
            ":institute_id" => $institute_id,
            ":user_id" => $user_id,
            ":date" => $date,
        );
        return $this->assistant->crud->retriever("staff_movement",$columns,$sql,$data);

    }

    
    public function have_pending($institute_id,$user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\StaffMovement\Model\StaffMovementView());
        $sql = " where 
        institute_id = :institute_id 
        and user_id = :user_id  
        and status = :status
        ";
        $data = array(
            ":institute_id" => $institute_id,
            ":user_id" => $user_id,
            ":status" => "Out",
        );
        return $this->assistant->crud->retriever("staff_movement",$columns,$sql,$data);

    }




    public function create(){
        $result = $this->assistant->crud->creator("staff_movement",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
    }

    public function save_and_apporve_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'institute_id'                  => 'required',
            'date'           => 'required',
            'user_id'           => 'required',
            'place'           => 'required',
            'status'           => 'required',
            'time'           => 'required',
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

        $this->institute_id = $_REQUEST['institute_id'] ?? $this->institute_id;
        $this->date = $_REQUEST['date'] ?? $this->date;
        $this->creator_id = $this->assistant->client->logged_user_id();
        $this->active = 0;

        return true;
    }

    public function save_and_apporve_form_data_collection(){

        $this->form_data_collection();
        $this->time = $_REQUEST['time'] ?? $this->time;
        $this->user_id = $_REQUEST['user_id'] ?? $this->user_id;
        $this->place = $_REQUEST['place'] ?? $this->place;
        $this->status = $_REQUEST['status'] ?? $this->status;
        $this->id = $_REQUEST['movement_id'] ?? $this->id;
        $this->rest_date = $_REQUEST['rest_date'] ?? $this->rest_date;

        $this->overtime = 1;

        $record = $this->is_exist($this->institute_id,$this->user_id,$this->date);

        $this->before_rest_date = $record['rest_date'] ?? '';

        if ($this->status == "In"){


            $designation = (new Admin($this->assistant->crud->connection))->get_designation($this->user_id);

            $this->end_date_time = $this->date." ".$this->time;
            if (strtolower($designation) == "delivery man" and $this->place == 'Outside dhaka'){
                $this->overtime = 0;
            }
        }
        else{
            $this->start_date_time = $this->date." ".$this->time;
        }



        return true;
    }


    public function approve()
    {
        $this->update_fields($this->id,array(
            "active" => 1
        ));

    }

    public function set_rest()
    {
        $debugger = new Debugger();
        try {
            $attendance = new Attendance($this->assistant->crud->connection);
            $calendar_instance = new Calendar($this->assistant->crud->connection);
            $calendar_instance->reference_id = "rest_date_".$this->user_id;
            $calendar_instance->clear_events($calendar_instance->reference_id);

            $user_institute = new UserInstitute($this->assistant->crud->connection);
            $user_institute->update_properties($this->user_id);


            $attendance->delete_attendance_by_reference(
                $this->user_id
                ,$user_institute->shift_id
                ,$this->before_rest_date
                ,$calendar_instance->reference_id
            );

            if ($this->rest_date and $this->status == "In"){

                $event_type = (new CalendarEvent())->event_info($this->rest_date_calender_label);

                $calendar_instance->source_id = $this->user_id;
                $calendar_instance->time = $this->assistant->time->current_time_stamp();
                $calendar_instance->auto_generated = 0 ;
                $calendar_instance->title = $event_type['name'] ;
                $calendar_instance->color = $event_type['color'] ;
                $calendar_instance->type = "admin";
                $calendar_instance->event_type = $this->rest_date_calender_label;
                $calendar_instance->start_time = $this->rest_date." 01:01:10";
                $calendar_instance->end_time = $calendar_instance->start_time;

                $calendar_instance->create();


                if ($user_institute->assigned){
                    $attendance->shift_id = $user_institute->shift_id;
                    $attendance->user_id = $this->user_id;
                    $attendance->entry_date = $this->rest_date;
                    $attendance->event_date = $this->rest_date;
                    $attendance->event_type = $this->rest_date_calender_label;
                    $attendance->time = $this->assistant->time->current_time_stamp();
                    $attendance->reference = $calendar_instance->reference_id;
                    $attendance->institute_id = $user_institute->institute_id;
                    $attendance->assign();

                }
            }

            $debugger->status = 1;


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;

    }


    public function save_and_approve($approve=0){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->save_and_apporve_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->save_and_apporve_form_data_collection();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$approve){
                $this->assistant->crud->connection = $transaction->connection;

//                $record = $this->is_exist($this->institute_id,$this->user_id,$this->date);
//                $this->assistant->print_array($record);
                if($this->status == "In" and !$this->id){
                    $debugger_instance->add_message("Out entry required first!");
                    return $debugger_instance;
                }

                elseif($this->status == "Out" and !$this->id){
                    $record = $this->is_exist($this->institute_id,$this->user_id,$this->date);
                    $this->id = $record['id'] ?? '';
                }
                
            


//                $this->assistant->print_array($this->id);

                if ($this->id){
                    if ($this->status == "In"){
                        $this->update_fields($this->id,array(
                            "end_date_time" => $this->end_date_time,
                            "overtime" => $this->overtime,
                            "status" => $this->status,
                            "active" => 0,
                            "rest_date" => $this->rest_date,
                        ));
                    }
                    else{
                        $this->update_fields($this->id,array(
                            "start_date_time" => $this->start_date_time,
                            "end_date_time" => $this->start_date_time,
                            "overtime" => $this->overtime,
                            "status" => $this->status,
                            "place" => $this->place,
                            "active" => 0,
                            "rest_date" => $this->rest_date,
                        ));
                    }

                }
                else{
                    if($pending = $this->have_pending($this->institute_id,$this->user_id)){
                        $debugger_instance->add_message("Pending movement exist at ".$this->assistant->time->text_date_time("",$pending['start_date_time']));
                        return $debugger_instance;
                    }
                    $this->end_date_time = $this->start_date_time;
                    $this->create();
                }


                if ($approve){
                    $this->approve();
                    $rest = $this->set_rest();
                    if (!$rest->status){
                        $debugger_instance->merge_issues_from_other($rest);
                    }
                }

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $debugger_instance->data = $this->id;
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


    public function update_fields($id,$updates){
        $result = $this->assistant->crud->modifier("staff_movement","where id = :id",array(
            "updates" => $updates,
            "condition_data" => array(
                ":id" => $id
            )
        ));
        return $result;
    }


}