<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class DayOffConfiguration
{
    public $model;
    public $assistant;

    use \App\DayOffConfiguration\Model\DayOffConfigurationTrait;

    public $assigned = 0;
    public $day_off_label = "holiday";

    public function __construct($connection = null)
    {

        $this->model = new \App\DayOffConfiguration\Model\DayOffConfiguration();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($user_id,$year){
        $columns = $this->assistant->crud->columns_by_model(new \App\DayOffConfiguration\Model\DayOffConfigurationView());
        $sql = "where user_id = :user_id  and year = :year ";
        $data = array(
            ":user_id" => $user_id,
            ":year" => $year,
        );
        $result = $this->assistant->crud->retriever("day_off_configurations",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }
        return true;

    }
    public function is_exist($user_id,$year){
        $columns = $this->assistant->crud->columns_by_model(new \App\DayOffConfiguration\Model\DayOffConfigurationView());
        $sql = "where user_id = :user_id  and year = :year ";
        $data = array(
            ":user_id" => $user_id,
            ":year" => $year,
        );
        return $this->assistant->crud->retriever("day_off_configurations",$columns,$sql,$data);


    }



    public function get_day_off_configuration(){
        return $this->assistant->crud->object_vars_by_model(new App\ManualAttendance\Model\ManualAttendanceView(),$this);
    }

    public function get_day_off_configurations($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $institute_id = $requirement['institute_id'] ?? '';
        $date = $requirement['date'] ?? '';
        $action = $requirement['action'] ?? 'save';

        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendance\Model\ManualAttendanceView());
        $sql = " where  day_off_configurations.id > :initial ";
        $data = array(
            ":initial" => 0,
        );

        if ($institute_id){
            $sql .= " and day_off_configurations.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }

        if ($date){
            $sql .= " and day_off_configurations.date = :date ";
            $data[':date'] = $date;
        }
        if ($action != 'save'){
            $sql .= " and day_off_configurations.status = :pending ";
            $data[':pending'] = 0;
        }


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("day_off_configurations",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['event_in_time_string'] = "N/A";
            $debugger->data[$index]['event_out_time_string'] = "N/A";

            if ($item['event_in_time']){
                $debugger->data[$index]['event_in_time_string'] = date("h:i A", strtotime($item['event_in_time']));

            }
            if ($item['event_out_time']){
                $debugger->data[$index]['event_out_time_string'] = date("h:i A", strtotime($item['event_out_time']));

            }

        }
        $debugger->status = 1;


        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0);
        return $debugger;

    }


    public function save_day_off_configuration()
    {
        $debugger = new Debugger();

        if ($conf = $this->is_exist($this->user_id,$this->year)){
            $this->update_fields($conf['id'],array(
                "week_day" => $this->week_day
            ));
        }
        else{
            $this->create();
        }



        $calendar_instance = new Calendar($this->assistant->crud->connection);
        $calendar_instance->reference_id = "conf_".$this->user_id."_".$this->year;
        $calendar_instance->clear_events($calendar_instance->reference_id);

        $current_date = date($this->year."-m-d");
        if ($this->year != date("Y")){
            $current_date = $this->year."-01-01";
        }

        $last_date_of_this_year = $this->year."-12-31";
        $current_time = $this->assistant->time->current_time_stamp();
        $event_type = (new CalendarEvent())->event_info($this->day_off_label);

        while ($last_date_of_this_year > $current_date){
            $DateObject = new DateTime($current_date);

            // Modify the date to the next Sunday
            $DateObject->modify('next '.$this->week_day);

            // Format the date as desired, for example, Y-m-d
            $next_week_date = $DateObject->format('Y-m-d');

            if ($next_week_date <= $last_date_of_this_year){
                $calendar_instance->source_id = $this->user_id;
                $calendar_instance->time = $current_time;
                $calendar_instance->auto_generated = 0 ;
                $calendar_instance->title = "Off day" ;
                $calendar_instance->color = $event_type['color'] ;
                $calendar_instance->type = "admin";
                $calendar_instance->event_type = $this->day_off_label;
                $calendar_instance->start_time = $next_week_date." 00:00:00";
                $calendar_instance->end_time = $calendar_instance->start_time;

                $calendar_instance->create();
            }


            $current_date = $next_week_date;

        }
        



        $debugger->status = 1;


        return $debugger;
    }


    public function create(){
        $result = $this->assistant->crud->creator("day_off_configurations",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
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

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
             
                $saved = $this->save_day_off_configuration();
                if (!$saved->status){
                    $debugger_instance->merge_issues_from_other($saved);
                }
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
            'year'                  => 'required',
            'user_id'                  => 'required',
            'week_day'           => 'required',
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

        $this->year = $_REQUEST['year'] ?? $this->year;
        $this->user_id = $_REQUEST['user_id'] ?? $this->user_id;
        $this->week_day = $_REQUEST['week_day'] ?? $this->week_day;

        $this->active = 1;

        return true;
    }





    public function update_fields($id,$updates){
        $result = $this->assistant->crud->modifier("day_off_configurations","where id = :id",array(
            "updates" => $updates,
            "condition_data" => array(
                ":id" => $id
            )
        ));
        return $result;
    }


}