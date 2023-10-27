<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

class RoasterDutyPlan
{
    public $assistant;
    public $model;

    use \App\RoasterDutyPlan\Model\RoasterDutyPlanTrait;

    public $user_ids = array();
    public $plans = array();


    public function __construct($connection = null)
    {
        $this->model = new App\RoasterDutyPlan\Model\RoasterDutyPlan();
        $this->assistant = new CommonAssistant($connection);
    }


    public function get_roaster_duty($user_id,$date){
        $columns = $this->assistant->crud->columns_by_model(new App\RoasterDutyPlan\Model\RoasterDutyPlanView());
        $sql = "  
        where :date >= start_date
             and :date <= end_date
             and user_id = user_id
             ";
        $data = array(
            ":date" => $date,
            ":user_id" => $user_id,
        );

        return $this->assistant->crud->retriever("roaster_duty_plans",$columns,$sql,$data);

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
        $this->user_ids = $_REQUEST['user_id'] ?? $this->user_ids;
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->active = 1;
        $this->time = $this->assistant->time->current_time_stamp();

        foreach ($this->user_ids as $index => $user_id){
            $columns = array();
            for($i=0; $i<7;$i++){
                $columns[$i] = $_REQUEST[$user_id."_week_day_".$i];
            }

            $this->plans[] = array(
                "user_id" => $user_id,
                "columns" => $columns
            );

        }

        return true;
    }

    
    public function save_duty_sheet(){
        $debugger = new Debugger();
        $days = array(
            "Sunday",
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday",
            "Saturday"
        );
        $user_institute = new UserInstitute($this->assistant->crud->connection);
        foreach ($this->plans as $index => $plan){

            $this->user_id = $plan['user_id'];
            $unfilled_days = array();
            foreach ($plan['columns'] as $day => $shift){
                if (!strlen($shift)){
                    $unfilled_days[] = $days[$day];
                }

                $var = "day_".$day;
                $this->$var = $shift;

            }

            if ($unfilled_days){
                $debugger->add_message('Row '.($index + 1).' '.join(", ",$unfilled_days).' required');
                return $debugger;
            }

            $this->assistant->crud->deleter("roaster_duty_plans","where start_date = :start_date and end_date = :end_date and user_id = :user_id",
                array(
                    ":start_date" => $this->start_date,
                    ":end_date" => $this->end_date,
                    ":user_id" => $this->user_id
                ));

            //save plan
            $this->assistant->crud->creator("roaster_duty_plans",$this->assistant->crud->prepare_insert_data($this->model,$this));
            $user_institute->set_roaster_duty(1,$this->user_id);

        }

        $debugger->status = 1;

        return $debugger;

    }
    public function save_events(){
        $debugger = new Debugger();
        $user_institute = new UserInstitute($this->assistant->crud->connection);
        $attendance = new Attendance($this->assistant->crud->connection);
        $calendar_instance = new Calendar($this->assistant->crud->connection);
        $event_types = array("holiday","leave_application");
        $event_info = (new CalendarEvent())->event_info('leave_application');
        $current_time = $this->assistant->time->current_time_stamp();
        foreach ($this->plans as $index => $plan){
            $user_institute->update_properties($plan['user_id']);

            if (!$user_institute->assigned){
                $debugger->add_message('Row '.($index + 1).' shift data not set');
                return $debugger;
            }

            $this->assistant->crud->deleter("attendance","where event_date >= :start_date
             and event_date <= :end_date
             and user_id = :user_id 
             and reference = :reference 
             and event_type in(".$this->assistant->crud->sql_in_maker($event_types).")",
                array(
                    ":start_date" => $this->start_date,
                    ":end_date" => $this->end_date,
                    ":reference" => 'roaster_plan',
                    ":user_id" => $this->user_id
                ));

            $this->assistant->crud->deleter("calendar",
                "where date(start_time) >= :start_date 
                and date(end_time) <= :end_date 
                and source_id = :user_id 
                and event_type = :event_type
                and reference_id = :reference_id
                and type = :type
                ",

                array(
                    ":start_date" => $this->start_date,
                    ":end_date" => $this->end_date,
                    ":event_type" => 'leave_application',
                    ":reference_id" => 'roaster_plan',
                    ":type" => 'admin',
                    ":user_id" => $this->user_id
                ));

            foreach ($plan['columns'] as $day => $shift){
                $line_date = $this->assistant->time->next_time($day,0,0,"Y-m-d",$this->start_date." 00:00:00");

                /// attendance records save
                if (strlen(array_search($shift,$event_types))){

                    if ($user_institute->assigned){
                        $attendance->shift_id = $user_institute->shift_id;
                        $attendance->user_id = $plan['user_id'];
                        $attendance->entry_date = $line_date;
                        $attendance->event_date = $line_date;
                        $attendance->event_type = $shift;
                        $attendance->time = $current_time;
                        $attendance->reference = 'roaster_plan';
                        $attendance->institute_id = $user_institute->institute_id;
                        $attendance->assign();


                    }
                }

                if ($shift == "leave_application"){
                    $calendar_instance->title = $event_info['name'];
                    $calendar_instance->type = 'admin';
                    $calendar_instance->source_id = $plan['user_id'];
                    $calendar_instance->event_type = $shift;
                    $calendar_instance->start_time = $line_date." 00:00:00";
                    $calendar_instance->end_time = $line_date." 00:00:00";
                    $calendar_instance->color = $event_info['color'];
                    $calendar_instance->active = 1;

                    $calendar_instance->reference_id = 'roaster_plan';
                    $calendar_instance->time = $current_time;
                    $calendar_instance->create();
                }

            }


        }

        return $debugger;
    }


    public function bulk_generate(){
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

                $save = $this->save_duty_sheet();
                if (!$save->status){
                    $debugger_instance->merge_issues_from_other($save);
                }

                $save = $this->save_events();
                if (!$save->status){
                    $debugger_instance->merge_issues_from_other($save);
                }


                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message("Plan saved");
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