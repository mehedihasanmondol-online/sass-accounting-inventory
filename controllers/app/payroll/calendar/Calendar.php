<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Calendar
{
    public $model;
    public $assistant;

    use \App\Calendar\Model\CalendarTrait;

    public $start;
    public $end;

    public $assigned = false;

    public function __construct($connection = null)
    {

        $this->model = new App\Calendar\Model\Calendar();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\Calendar\Model\CalendarView());
        $sql = "
        where calendar.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("calendar",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function update_properties_by_source($source_id,$type="",$event_type="",$date){
        $columns = $this->assistant->crud->columns_by_model(new App\Calendar\Model\CalendarView());
        $sql = "
        where source_id = :source_id and date(start_time) = :start_date and date(end_time) = :end_date ";
        $data = array(
            ":source_id" => $source_id,
            ":start_date" => $date,
            ":end_date" => $date,
        );

        if ($type){
            $sql .= " and type = :type ";
            $data[':type'] = $type;
        }

        if ($event_type){
            $sql .= " and event_type = :event_type ";
            $data[':event_type'] = $event_type;
        }


        $result = $this->assistant->crud->retriever("calendar",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = true;
        }
        else{
            $this->assigned = false;
            $this->source_id = $source_id;
            $this->type = $type;
            $this->event_type = $event_type;
            $this->start_time = $date." 00:00:00";
            $this->end_time = $date." 00:00:00";
        }

        return true;

    }

    public function get_calendar(){
        return $this->assistant->crud->object_vars_by_model(new \App\Calendar\Model\CalendarView(),$this);
    }
    
    
    public function get_calendar_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();

        $type = $requirement['type'] ?? '';
        $source_id = $requirement['source_id'] ?? '';
        $force_source_id = $requirement['force_source_id'] ?? '';
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $date = $requirement['date'] ?? '';
        $not_auto_generated = $requirement['not_auto_generated'] ?? '';


        $columns = $this->assistant->crud->columns_by_model(new App\Calendar\Model\CalendarListView());
        $sql = " where  calendar.active != :delete ";
        $data = array(
            ":delete" => 2,
        );


        if ($force_source_id){
            $sql .= " and calendar.source_id = :source_id ";
            $data[':source_id'] = $source_id;
        }
        else{
            if ($source_id){
                $id_type_name = (new IdInformation())->id_type_name($source_id);

                if ($id_type_name == "admin"){
                    $user_institute_instance = new UserInstitute($this->assistant->crud->connection);
                    $user_institute_instance->update_properties($source_id);

                    $sql .= " and (calendar.source_id = :source_id or calendar.source_id = :institute_source_id or calendar.source_id = :default_source_id) ";
                    $data[':source_id'] = $source_id;
                    $data[':institute_source_id'] = $user_institute_instance->institute_id;
                    $data[':default_source_id'] = 0;

                    $type = "";
                }
                elseif ((new Branch($this->assistant->crud->connection))->is_branch_type_id($source_id)){

                    $sql .= " and (calendar.source_id = :source_id or calendar.source_id = :default_source_id) ";
                    $data[':source_id'] = $source_id;
                    $data[':default_source_id'] = 0;

                    $type = "";
                }

                else{
                    $sql .= " and calendar.source_id = :source_id ";
                    $data[':source_id'] = $source_id;
                }

            }



            if ($source_id == 0){
                $sql .= " and calendar.source_id = :source_id ";
                $data[':source_id'] = $source_id;
            }
        }

        if ($type){
            $sql .= " and calendar.type = :type ";
            $data[':type'] = $type;
        }
        if ($not_auto_generated){
            $sql .= " and calendar.auto_generated != :auto_generated ";
            $data[':auto_generated'] = 1;
        }



        if ($date){
            $sql .= ' and :date BETWEEN date(calendar.start_time) and date(calendar.end_time) ';
            $data[':date'] = $date;
        }
        else{
            if ($start_date){
                $sql .= ' and DATE(calendar.start_time)>=:start_date ';
                $data[':start_date'] = $start_date;
            }

            if ($end_date){
                $sql .= ' and DATE(calendar.end_time)<=:end_date ';
                $data[':end_date'] = $end_date;
            }
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("calendar",$columns,$sql,$data,true);
        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", array() ? 0 : 1);
        return $debugger;

    }
    public function total_event($type,$event_type,$source_id,$date,$institute_ids=array(),$area_ids = array()){

        $sql = "left join user_institutes on user_institutes.user_id = calendar.source_id 
        left join institutes on institutes.institute_id = user_institutes.institute_id 
         where  calendar.active != :delete ";
        $data = array(
            ":delete" => 2,
        );


        if ($source_id){
            $sql .= " and calendar.source_id = :source_id ";
            $data[':source_id'] = $source_id;

        }

        if ($type){
            $sql .= " and calendar.type = :type ";
            $data[':type'] = $type;
        }

        if ($event_type){
            $sql .= " and calendar.event_type = :event_type ";
            $data[':event_type'] = $event_type;
        }

        if ($institute_ids){
            $join_institute_ids = $this->assistant->crud->sql_in_maker($institute_ids);
            $sql .= " and  user_institutes.institute_id in($join_institute_ids) ";
        }
        else{
            $logged_user_type = $this->assistant->client->logged_user_type();
            if ($logged_user_type == "monitoring_authority"){
                if (!$area_ids){
                    $area_ids = (new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id());
                }
            }
        }

        if ($area_ids){
            $join_area_ids = $this->assistant->crud->sql_in_maker($area_ids);
            $sql .= " and institutes.cluster_id in($join_area_ids) ";
        }


        if ($date){
            $sql .= ' and date(start_time) = :start_date  and date(end_time) = :end_date ';
            $data[':start_date'] = $date;
            $data[':end_date'] = $date;
        }

        return $this->assistant->crud->data_counter("calendar",$sql,$data);

    }

    public function total_day_off_configuration($user_id,$year){

        $reference = "conf_".$user_id."_".$year;

        $sql = "
         where  calendar.source_id = :source_id and reference_id = :reference_id";
        $data = array(
            ":reference_id" => $reference,
            ":source_id" => $user_id,
        );


        return $this->assistant->crud->data_counter("calendar",$sql,$data);

    }




    public function create(){
        //save Calendar
        $this->assistant->crud->creator("calendar",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }


    public function execute_non_schedule_events()
    {
        $debugger = new Debugger();


        $event_date = $this->assistant->time->text_date_time("Y-m-d",$this->start_time);
        while($event_date <= $this->assistant->time->text_date_time("Y-m-d",$this->end_time)){
            $daily_event_maker = new DailyEventMaker($this->assistant->crud->connection,$event_date." ".date("H:i:s"));
            if ($this->type == "institute"){
                $event_create = $daily_event_maker->institute_event_assign($this->source_id);
                if (!$event_create->status){
                    $debugger->merge_issues_from_other($event_create);
                }
            }
            elseif ($this->type == "admin"){
                $event_create = $daily_event_maker->admin_event_assign($this->source_id);
                if (!$event_create->status){
                    $debugger->merge_issues_from_other($event_create);
                }
            }
            elseif ($this->type == "default"){
                $event_create = $daily_event_maker->execute();
                if (!$event_create->status){
                    $debugger->merge_issues_from_other($event_create);
                }
            }


            $event_date = $this->assistant->time->next_time(1,0,0,"Y-m-d",$event_date." ".date("H:i:s"));
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;

    }
    public function attendance_clear_by_calendar()
    {

        $event_date = $this->assistant->time->text_date_time("Y-m-d",$this->start_time);
        while($event_date <= $this->assistant->time->text_date_time("Y-m-d",$this->end_time)){
            (new Attendance($this->assistant->crud->connection))->delete_attendance_by_calendar_reference($event_date,$this->id);

            $event_date = $this->assistant->time->next_time(1,0,0,"Y-m-d",$event_date." ".date("H:i:s"));
        }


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
                $this->create();

                $this->id = $this->assistant->crud->last_insert_id();
                $this->update_properties($this->id);
                $debugger_instance->data = $this->get_calendar();


                if (!$this->scheduled){
                    $create_event = $this->execute_non_schedule_events();
                    if (!$create_event->status){
                        $debugger_instance->merge_issues_from_other($create_event);
                    }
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

        if ($debugger_instance->status){
            (new EventMakerFileExecutor())->execute();
        }

        return $debugger_instance;
    }
    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে Calendar_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update Calendar
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("calendar",$sql,array(
                    "updates" => array(
                        "title" => $this->title,
                        "scheduled" => $this->scheduled,
                        "event_type" => $this->event_type
                    ),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));


                $this->attendance_clear_by_calendar();

                if (!$this->scheduled){
                    $create_event = $this->execute_non_schedule_events();
                    if (!$create_event->status){
                        $debugger_instance->merge_issues_from_other($create_event);
                    }
                }

                $debugger_instance->data = $this->get_calendar();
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

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'title'                  => 'required',
            'start_time'           => 'required',
            'end_time'           => 'required',
            'event_type'           => 'required',
            'type'           => 'required',
            'source_id'           => 'required',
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

        $this->active = 1;

        $this->scheduled = $_REQUEST['schedule'] ?? $this->scheduled;
        $this->source_id = $_REQUEST['source_id'] ?? $this->source_id;
        $this->title = $_REQUEST['title'] ?? $this->title;
        $this->type = $_REQUEST['type'] ?? $this->type;
        $this->event_type = $_REQUEST['event_type'] ?? $this->event_type;
        $this->start_time = $_REQUEST['start_time'] ?? $this->start_time;
        $this->end_time = $_REQUEST['end_time'] ?? $this->end_time;

        $event_info = (new CalendarEvent())->event_info($this->event_type);
        $this->color = $event_info['color'] ?? $this->color;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }
    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("calendar","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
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

    public function clear_events($reference_id){
        $sql = "where reference_id = :reference_id ";
        return $this->assistant->crud->deleter("calendar",$sql,array(
            ":reference_id" => $reference_id
        ));

    }

}