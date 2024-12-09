<?php

use Sabberworm\CSS\Settings;

/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Attendance
{
    public $model;
    public $assistant;

    use \App\Attendance\Model\AttendanceTrait;


    public $method = "";
    public $device_sn = "";
    public $device_user_id = "";
    public $proxy_from_user_id = "";

    public $entry_date = "0000-00-00";
    public $entry_time = "0000-00-00 00:00:00";

    public $methods = array(
        "card","finger","pin","auto"
    );

    public $assigned = false;
    public $morning_to_morning = 0;

    public $attendance_keys = array(
        "present_time" => "present",
        "absent_time" => "absent",
        "late_time" => "late",
        "early_time" => "early",
        "late_and_early_time" => "late_and_early",
    );


    public function __construct($connection = null)
    {

        $this->model = new App\Attendance\Model\Attendance();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($user_id,$shift_id,$date,$event_type){
        $columns = $this->assistant->crud->columns_by_model(new App\Attendance\Model\AttendanceView());
        $sql = "
        where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  attendance.event_date = :date and event_type = :event_type ";
        $data = array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $date,
            ":event_type" => $event_type,
        );

        $result = $this->assistant->crud->retriever("attendance",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = true;
        }
        else{
            $this->assigned = false;
        }

        return true;

    }

    public function get_attendance(){
        return $this->assistant->crud->object_vars_by_model(new \App\Attendance\Model\AttendanceView(),$this);
    }

    public function get_user_attendance_by_calendar_types($user_id,$shift_id,$date,$event_types=array()){
        if (!$event_types){
            $event_types = (new CalendarEvent())->actionable_event_types;
        }
        $join_event_types = $this->assistant->crud->sql_in_maker($event_types);
        $columns = $this->assistant->crud->columns_by_model(new App\Attendance\Model\AttendanceView());
        $sql = "
        where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  attendance.event_date = :date and event_type in($join_event_types) ";
        $data = array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $date,
        );

        return $this->assistant->crud->retriever("attendance",$columns,$sql,$data,true);

    }


    public function get_attendance_by_reference($user_id,$shift_id,$entry_date,$reference){
        $columns = $this->assistant->crud->columns_by_model(new App\Attendance\Model\AttendanceView());

        return $this->assistant->crud->retriever("attendance",$columns,
            "where attendance.user_id = :user_id 
            and  attendance.shift_id = :shift_id 
            and  attendance.event_date = :date 
            and reference = :reference 
            order by attendance.id desc 
            "
            ,array(
                ":user_id" => $user_id,
                ":shift_id" => $shift_id,
                ":date" => $entry_date,
                ":reference" => $reference,
            ));
    }

    public function get_attendance_data($requirement=array(),$count=false){

        $user_id = $requirement['user_id'] ?? '';
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $event_type = $requirement['event_type'] ?? '';
        $in_out_time = $requirement['in_out_time'] ?? 1;
        $break_time = $requirement['break_time'] ?? 0;
        $institute_id = $requirement['institute_id'] ?? '';
        $area_ids = $requirement['area_ids'] ?? '';
        $user_type = $requirement['user_type'] ?? '';
        $date_view = $requirement['date_view'] ?? '';
        $without_auto_generated = $requirement['without_auto_generated'] ?? '';
        $exclude_event_types = $requirement['exclude_event_types'] ?? array("exit");
        $include_event_types = $requirement['include_event_types'] ?? array();

        $sql = "left join user_institutes on user_institutes.user_id = attendance.user_id 
        left join admins on admins.user_id = attendance.user_id 
        left join branches on branches.branch_id = user_institutes.institute_id 
        left join attendance_logs on attendance_logs.user_id = attendance.user_id and attendance_logs.time = attendance.time 
         where  attendance.active != :delete and admins.active != :admin_delete ";
        $data = array(
            ":delete" => 2,
            ":admin_delete" => 2,
        );

        if ($user_id){
            $sql .= " and attendance.user_id = :user_id ";
            $data[':user_id'] = $user_id;

        }

        if ($event_type){
            $sql .= " and attendance.event_type = :event_type  ";
            $data[':event_type'] = $event_type;
        }



        if ($user_type){
            $sql .= " and attendance.user_id like :user_id_type ";
            $data[':user_id_type'] = (new IdInformation())->id_type($user_type)."%";
        }


        if ($institute_id){
            $sql .= " and user_institutes.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }
        else{
            if ($this->assistant->client->logged_user_type() == "monitoring_authority" and !$area_ids){
                $area_ids = (new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id());

            }
        }

        if ($area_ids){
            $join_area_ids = $this->assistant->crud->sql_in_maker($area_ids);
            $sql .= " and institutes.cluster_id in($join_area_ids) ";
        }


        if ($start_date){
            $sql .= ' and attendance.event_date>=:start_date ';
            $data[':start_date'] = $start_date;
        }

        if ($end_date){
            $sql .= ' and attendance.event_date<=:end_date ';
            $data[':end_date'] = $end_date;
        }

        if ($exclude_event_types){
            $join_exclude_event_types = $this->assistant->crud->sql_in_maker($exclude_event_types);
            $sql .= " and attendance.event_type not in($join_exclude_event_types) ";
        }

        if ($include_event_types){
            $join_include_event_types = $this->assistant->crud->sql_in_maker($include_event_types);
            $sql .= " and attendance.event_type in($join_include_event_types) ";
        }


        if ($count){
            return $this->assistant->crud->data_counter("attendance",$sql,$data);
        }
        else{
            if ($break_time){
                $columns = $this->assistant->crud->columns_by_model(new App\Attendance\Model\AttendanceReportWithBreakInOutTimeView());
            }
            elseif ($in_out_time){
                $columns = $this->assistant->crud->columns_by_model(new App\Attendance\Model\AttendanceReportWithInOutTimeView());
            }

            else{
                $columns = $this->assistant->crud->columns_by_model(new App\Attendance\Model\AttendanceReportView());

            }

            return $this->assistant->crud->retriever("attendance",$columns,$sql,$data,true);
        }

    }


    function monthly_events_of_institute($institute_id,$year,$month,$requirement=array()){
        $debugger = new Debugger();

        $institute_instance = new Branch($this->assistant->crud->connection);
        $institute_instance->update_properties($institute_id);

        $event_type_pairs = (new CalendarEvent())->key_value_pairs();
        $array_instance = new ArrayAction();
        $calendar_instance = new Calendar($this->assistant->crud->connection);

        $start_date = $this->assistant->time->first_date_of_date($year."-".$month."-"."01");
        $end_date = $this->assistant->time->last_date_of_date($year."-".$month."-"."01");

        $user_type = $requirement['user_type'] ?? '';
        $user_id = $requirement['user_id'] ?? '';
        $time_symbol_view = $requirement['time_symbol_view'] ?? '';

        $user_table_rows = array();
        $institute_users = (new UserInstitute($this->assistant->crud->connection))->get_user_institutes("",$institute_id,$user_type);

//        (new AbsentReGenerate())->duplicate_absent_remove();

        if ($user_id){
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($user_id);
            $institute_users = array(
                array(
                    "name" => $profile_instance->name,
                    "user_id" => $user_id
                )
            );
        }

        $days_of_month = $this->assistant->time->text_date_time("t",$start_date." 00:00:00");

        foreach ($institute_users as $user){
            $attendance_records = $this->get_attendance_data(array(
                "start_date" => $start_date,
                "end_date" => $end_date,
                "institute_id" => $institute_id,
                "user_type" => $user_type,
                "user_id" => $user['user_id'],
                "date_view" => true,
                "exclude_event_types" => array("break_start","break_end","exit")
            ));
//
//            $this->assistant->print_array($attendance_records);
//            break;

            $row = array(
                "name" => $user['name']." <br>".$user['member_id'],
//                "institute_name" => $institute_instance->name,
            );
            $user_all_event_symbols = array();

            for($i = 1; $i <= $days_of_month; $i++){
                $this_date = $year."-".$month."-".str_pad($i, 2, '0', STR_PAD_LEFT);


                $symbols = array();
                $symbols_with_time = array();
                $filter_attendance = $array_instance->query_in_array($attendance_records,array(
                    "date" => $this_date
                ),true);



                if ($filter_attendance){
                    $time_string = "";
                    foreach ($filter_attendance as $attendance){
                        $event_info = $event_type_pairs[$attendance['event_type']];
                        if ($attendance['in_time']){
                            $symbols[] = $event_info['short_name'];

                            if ($time_symbol_view){

                                if (!$time_string){
                                    $symbol_with_time = $this->assistant->time->text_date_time("g:iA",$attendance['in_time']);
                                    if ($attendance['out_time']){
                                        $symbol_with_time .= "<br>".$this->assistant->time->text_date_time("g:iA",$attendance['out_time']);
                                    }
                                    else{
                                        $symbol_with_time .= "<br>N/A";
                                    }

                                    $symbol_with_time = str_replace("AM","",$symbol_with_time);
                                    $symbol_with_time = str_replace("PM","p",$symbol_with_time);

                                    $symbols_with_time[] = $symbol_with_time;
                                    $time_string = $symbol_with_time;
                                }
//                                else{
//                                    $symbols_with_time[] = '';
//                                }

                            }

                        }
                        else{
                            $symbols[] = $event_info['short_name'];
                            if ($time_symbol_view) {
                                $symbols_with_time[] = $event_info['short_name'];
                            }
                        }

                    }
                }



                if ($time_symbol_view) {
                    $row[$i] = join(", ", $symbols_with_time);
                }
                else{
                    $row[$i] = join(", ", $symbols);
                }
                $user_all_event_symbols = array_merge($user_all_event_symbols,$symbols);

            }

            $symbol_counts = array();
            foreach (array_unique($user_all_event_symbols) as $symbol){

                $symbol_counts[] = $symbol."(".count(
                        array_filter($user_all_event_symbols,
                            function ($item) use($symbol){
                                return ($item == $symbol);
                            }
                        )
                    )
                    .")";
            }
            $row['total_symbols'] = join(", ",$symbol_counts);


            $user_table_rows[] = $row;

        }

        $debugger->data = $user_table_rows;
        $headers = array(
            array(
                "label" => "name",
                "name" => (new StringAction())->readable_text($user_type)." name"
            ),
//            array(
//                "label" => "institute_name",
//                "name" => "Institute name"
//            ),

        );
        for ($i = 1; $i <= $days_of_month;$i++){
            $headers[] = array(
                "label" => $i,
                "name" => $i
            );
        }
        $headers[] = array(
            "label" => "total_symbols",
            "name" => "Total"
        );

        $debugger->add_property('headers',$headers);
        $debugger->add_property('days_of_month',$days_of_month);
        $debugger->add_property('report_date_string',$this->assistant->time->text_date_time("M, Y","$year-$month-01 01:01:01"));
        $debugger->add_property('date_string',$this->assistant->time->text_date_time());
        $debugger->status = 1;

        return $debugger;
    }

    public function get_attendance_count_data($requirement=array()){
        return $this->get_attendance_data($requirement,true);

    }


    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $user_id = $requirement['user_id'] ?? '';
        $institute_id = $requirement['institute_id'] ?? '';
        $user_type = $requirement['user_type'] ?? '';
        $date = $requirement['date'] ?? '';
        $event_type = $requirement['event_type'] ?? '';
        $area_ids = array();

        $data_table = new DataTable("attendance");
        try{
            $data_table->column_update("name","profiles.name");
            $data_table->column_update("member_id","profiles.member_id");
            $data_table->column_update("mode","attendance_logs.method");
            if ($data_table->is_column_exist('institute_name')){
                $data_table->column_update("institute_name","branches.name");
            }
            if ($data_table->is_column_exist('designation')){
                $data_table->column_update("designation","designation_tag.tag");
            }

            $data_table->column_update("mobile","profiles.mobile");
//            $data_table->column_update("description","calendar.description");

            $data_table->sql_generate();

        }catch (Exception $exception){
            echo $exception->getMessage();
            $debugger->add_error($exception->getMessage());
        }

        if ($debugger->issue_found()){
            return $debugger;
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\Attendance\Model\AttendanceDataTableView());

        $sql = "inner join admins on admins.user_id = attendance.user_id 
            left join tags as designation_tag on designation_tag.id = admins.designation  
            left join profiles on profiles.user_id = admins.user_id 
            left join user_institutes on user_institutes.user_id = admins.user_id 
            left join branches on branches.branch_id = user_institutes.institute_id 
            left join attendance_logs on attendance_logs.user_id = attendance.user_id and attendance_logs.time = attendance.time 
            left join calendar on calendar.id = attendance.reference  
           where  admins.active != :delete
         ";

        $data = array(
            ":delete" => 2
        );

        if ($event_type){
            $sql .= " and attendance.event_type = :event_type ";
            $data[':event_type'] = $event_type;
        }

        if ($institute_id){
            $sql .= " and user_institutes.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }

//        else{
//            if ($this->assistant->client->logged_user_type() == "monitoring_authority" and !$area_ids){
//                $area_ids = (new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id());
//
//            }
//        }

        if ($area_ids){
            $join_area_ids = $this->assistant->crud->sql_in_maker($area_ids);
            $sql .= " and institutes.cluster_id in($join_area_ids) ";
        }

        if ($user_id){
            $sql .= " and user_institutes.user_id = :user_id ";
            $data[':user_id'] = $user_id;
        }

        if ($user_type){
            $sql .= " and attendance.user_id like :user_type ";
            $data[':user_type'] = (new IdInformation())->id_type($user_type)."%";
        }

        if ($date){
            $sql .= " and attendance.event_date = :date ";
            $data[':date'] = $date;
        }


        if ($data_table->like_sql){
            $sql .= "  and $data_table->like_sql  ";
        }


        $sql .= " group by admins.id";
        $sql .= "
         $data_table->order_sql ";

        $data = array_merge($data,$data_table->sql_bind_data);

        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        foreach ($debugger->data['data'] as $index => $item){
            if ($item['in_time']){
                $debugger->data['data'][$index]['in_time'] = $this->assistant->time->text_date_time("g:i A",$item['in_time']);
            }

            if ($item['out_time']){
                $debugger->data['data'][$index]['out_time'] = $this->assistant->time->text_date_time("g:i A",$item['out_time']);

            }

            $debugger->data['data'][$index]['mobile'] = $this->assistant->number->accurate_mobile_number($item['mobile']);
            $debugger->data['data'][$index]['status'] = (new StringAction())->readable_text($item['event_type']);
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$item['time']);

        }
        $debugger->status = 1;
        return $debugger;

    }



    public function working_hour_calculator($query_row){
        $calculation = array(
            "working_hours" => "",
            "breaks" => "",
            "break_hour" => "",
            "total_hours" => "",
        );

        $calculation['working_hours'] = $this->assistant->time->hour_difference($query_row['in_time'],$query_row['out_time']);

        $breaks = explode(",",$query_row['breaks']);
        $breaks_data = array();
        $break_hours = array();


        foreach ($breaks as $b_index => $break){
            if ($break){
                $break_data = array(
                    "start" => explode("*",$break)[0],
                    "end" => explode("*",$break)[1],
                );
                $break_data['hour'] = $this->assistant->time->hour_difference($break_data['start'],$break_data['end']);
                $breaks_data[] = $break_data;
                $break_hours[] = $break_data['hour'];
            }


        }
        $calculation['breaks'] = $breaks_data;
        $calculation['break_hour'] = $this->assistant->time->hours_calculator($break_hours);
        $calculation['total_hours'] = $this->assistant->time->hours_subtraction($calculation['working_hours'], $calculation['break_hour']);

        return $calculation;
    }


    public function create(){
        $this->active = 1;
        return $this->assistant->crud->creator("attendance",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function assign($time_change=false){
        $new_time = $this->time;
        $response_type = 2;
        $this->update_properties($this->user_id,$this->shift_id,$this->event_date,$this->event_type);

        if (!$this->assigned){
            $this->create();
            $this->id = $this->assistant->crud->last_insert_id();
            $response_type = 1;
        }
        else{
//            $this->assistant->print_array($this->id);
            $this->assistant->crud->modifier("attendance"," where  id = :id ",array(
                "updates" => array(
                    "time" => $time_change ? $new_time : $this->time
                ),
                "condition_data" => array(
                    ":id" => $this->id
                )
            ));
        }
        return $response_type;

    }

    public function send_notification($check_type){/// is in/out/absent
        /// message send not need if the attendance created as migration
        if ($this->entry_date == date("Y-m-d")){
//            $institute_instance = new Branch($this->assistant->crud->connection);
//            $institute_instance->update_properties($this->institute_id);

//            if ($institute_instance->sms_balance <= 0){
//                return false;
//            }
//            if (($institute_instance->in_sms_switch and $check_type == "in") or ($institute_instance->out_sms_switch and $check_type == "out") or ($institute_instance->absent_sms_switch and $check_type == "absent")){
//                $settings = new Setting($this->assistant->crud->connection);
//                $settings->update_property();
//                $settings->update_customer_bulk_message_template_property();
//
//                $user_id_type_name = (new IdInformation())->id_type_name($this->user_id);
//                $template = $settings->customer_bulk_message_templates[$user_id_type_name."_".$check_type];
//                $template_params = array(
//                    "company_name" => $settings->company_name,
//                    "institute_name" => $institute_instance->name,
//                    "time" => $this->assistant->time->text_date_time("",$this->time),
//                    "check_type" => $check_type,
//                    "user_name" => '',
//                    "mobile" => '',
//                );
//
//
//                if ($user_id_type_name == "teacher"){
//                    $user_instance = new Teacher($this->assistant->crud->connection);
//                    $user_instance->update_properties($this->user_id);
//                    $template_params['user_name'] = $user_instance->name;
//                    $template_params['mobile'] = $this->assistant->number->accurate_mobile_number($user_instance->mobile);
//                }
//                else if ($user_id_type_name == "student"){
//                    $user_instance = new Student($this->assistant->crud->connection);
//                    $user_instance->update_properties($this->user_id);
//                    $template_params['user_name'] = $user_instance->name;
//                    $template_params['mobile'] = $this->assistant->number->accurate_mobile_number($user_instance->guardian_mobile);
//                }
//
//                $message_instance = new Message();
//                $message_instance->send_message($message_instance->template_render($template,$template_params),$template_params['mobile'],array(
//                    "institute_id" => $institute_instance->institute_id
//                ));
//
//
//            }
        }


    }


    public function save_break(){
        $attendance = new Attendance($this->assistant->crud->connection);

        $attendance->update_properties($this->user_id,$this->shift_id,$this->event_date,"present");
        if ($attendance->assigned and $attendance->time != $this->entry_time){

            $last_break = $this->get_attendance_by_reference($this->user_id,$this->shift_id,$this->event_date,"break");
            $last_break_type = $last_break['event_type'] ?? 'break_end';
            $last_time = $last_break['time'] ?? $this->assistant->time->current_time_stamp();

            $min_minute = $this->assistant->time->next_time(0,0,1,"Y-m-d H:i:s",$last_time);

            $creatable = false;
            if (!$last_break){
                $creatable = true;
            }
            elseif ($min_minute < $this->entry_time){
                $creatable = true;
            }



            if ($creatable){
                $break_types = array(
                    "break_start" => "break_end",
                    "break_end" => "break_start",
                );
                $attendance->event_type = $break_types[$last_break_type];
                $attendance->time = $this->entry_time;
                $attendance->reference = "break";
                $attendance->create();

                if ($attendance->event_type == "break_end"){
//                    $this->delete_attendance_by_event_type($this->user_id,$this->shift_id,$this->event_date,"exit");
                }
                else{
//                    $this->assistant->print_array($this->time);
                    $this->event_type = "exit";
                    $this->time = $this->entry_time;
                    $this->assign(true);
                }



            }


        }
    }
    public function save_attendance(){
        if (!$this->user_id){
            return true;
        }


        $shift_instance = new Shift($this->assistant->crud->connection);
        $shift_instance->update_basic_properties($this->shift_id);

        $shift_setting_instance = new ShiftSetting($this->assistant->crud->connection);
        $shift_setting_instance->update_properties($this->shift_id,$this->assistant->time->text_date_time("w",$this->time));
        $check_type = "";///in or out

        $previous_date = $this->assistant->time->next_time(-1,0,0,"Y-m-d",$this->entry_date." 01:01:01");

        if ($this->entry_time >= $this->entry_date." ".$shift_setting_instance->in_from_scan_time.":00" and $this->entry_time <= $this->entry_date." ".$shift_setting_instance->in_to_scan_time.":00"){
            $check_type = "in";
        }
        
        
        elseif ($this->entry_time >= $this->entry_date." ".$shift_setting_instance->out_from_scan_time.":00" and $this->entry_time <= $this->entry_date." ".$shift_setting_instance->out_to_scan_time.":00"){
            $check_type = "out";
            
            
            
            if ($shift_instance->with_next_day){
                $this->event_date = $previous_date;
                
                
            }
        }
        /// morning to morning case
        elseif (
            $shift_instance->with_next_day 
            and $this->entry_time >= $previous_date." ".$shift_setting_instance->out_from_scan_time.":00" 
            and $this->entry_time <= $this->entry_date." ".$shift_setting_instance->out_to_scan_time.":00"
            ){
            // $this->assistant->print_array(
            //     array(
            //         "previous_date" => $previous_date,
            //         "previous_from_time" => $previous_date." ".$shift_setting_instance->out_from_scan_time.":00",
            //         "entry_time" => $this->entry_time,
            //         "entry_date" => $this->entry_date,
            //         "entry_date_to_time" => $this->entry_date." ".$shift_setting_instance->out_to_scan_time.":00"
            //     )
            // );
            $check_type = "out";
            $this->morning_to_morning = 1;
            $this->event_date = $previous_date;
        }
        
        /// morning to morning case if upto 12pm
        elseif (
            $shift_instance->with_next_day 
            and $this->entry_time >= $this->entry_date." ".$shift_setting_instance->out_from_scan_time.":00" 
            and $this->entry_time <= $this->entry_date." 23:59:59"
            ){
            // $this->assistant->print_array(
            //     array(
            //         "previous_date" => $previous_date,
            //         "entry_date_from_time" => $this->entry_date." ".$shift_setting_instance->out_from_scan_time.":00",
            //         "entry_time" => $this->entry_time,
            //         "entry_date" => $this->entry_date,
            //         "event_date" => $this->event_date,
            //         "entry_date_to_time" => $this->entry_date." 23:59:59"
            //     )
            // );
            $check_type = "out";
            // $this->morning_to_morning = 1;
            // $this->event_date = $previous_date;
        }




        if ($this->method == "manual"){
            $this->delete_attendance_by_reference($this->user_id,$this->shift_id,$this->event_date,$check_type);
        }


        
        
        $this->reference = $check_type;
        
        if ($check_type){
            /// delete absent attendance entry
            $this->delete_absent_attendance($this->user_id,$this->shift_id,$this->event_date);
            /// delete before holiday,leave_application,training_applcation,tour_applcation attendance entry
            $this->delete_calendar_attendance($this->user_id,$this->shift_id,$this->event_date);
            
            if ($check_type == "in"){
                /// delete before present data out attendance entry
                $this->delete_attendance_by_event_type($this->user_id,$this->shift_id,$this->event_date,"present");
                $this->delete_attendance_by_event_type($this->user_id,$this->shift_id,$this->event_date,"late");
                   
                $this->event_type = "present";
                $this->time = $this->entry_time;
                if ($this->assign() == 1){
                    //                $this->send_notification("in");
                }
                $this->assign_late_field($this->entry_date." ".$shift_setting_instance->in_time.":00",$shift_setting_instance->in_late);
                
            }
            
            elseif ($check_type == "out"){


                /// delete before out attendance entry
                $this->delete_attendance_by_reference($this->user_id,$this->shift_id,$this->event_date,"out");
                
                $this->event_type = "present";
                $this->time = $this->entry_time;
                $this->assign();
                $present_time = $this->time;
                
                $this->event_type = "exit";
                $this->time = $this->entry_time;
                if ($this->assign() == 1){
                    //                    $this->send_notification("out");
                }
                if ($present_time == $this->entry_time){
                    $this->event_type = "late";
                    $this->time = $this->entry_time;
                    $this->assign();
                }

                $this->assign_early_field($this->entry_date." ".$shift_setting_instance->out_time.":00",$shift_setting_instance->out_early);

                $this->update_properties($this->user_id,$this->shift_id,$this->event_date,"late");
                $late_available = $this->assigned ? 1 : 0;

                $this->update_properties($this->user_id,$this->shift_id,$this->event_date,"early");
                $early_available = $this->assigned ? 1 : 0;
                
                if ($late_available and $early_available){
                    $this->event_type = "late_and_early";
                    $this->time = $this->entry_time;
                    $this->reference = $check_type;
                    $this->assign();
                }

                if ($this->proxy_from_user_id){
                    (new Admin($this->assistant->crud->connection))->deactivate_proxy_attendance($this->proxy_from_user_id);
                }
                
                
            }
            
            
        }
        // throw new Exception("test case ".$check_type);
        
        if ($this->method != "manual" and $this->method != 'selfie'){
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_payroll_property();

            if($setting_instance->payroll_break_time){
                $this->save_break();
            }
        }



    }

    public function assign_late_field($in_date_time,$late_allow_minute){
        $attendance = new Attendance($this->assistant->crud->connection);
        $attendance->update_properties($this->user_id,$this->shift_id,$this->event_date,"present");
        if ($attendance->assigned){
            if ($attendance->time != $this->entry_time){
                return false;
            }
        }


        $late_available = false;
        $max_date_time = $this->assistant->time->next_time(0,0,$late_allow_minute,"Y-m-d H:i:s",$in_date_time);
        if ($max_date_time < $this->entry_time){
            $late_available = true;
            $this->event_type = "late";
            $this->time = $this->entry_time;
            $this->assign();
        }

        return $late_available;
    }


    public function assign_early_field($out_date_time,$early_allow_minute){

        $early_available = false;
        $max_date_time = $this->assistant->time->next_time($this->morning_to_morning ? -1 : 0,0,$this->assistant->number->negative_number($early_allow_minute),"Y-m-d H:i:s",$out_date_time);
        
        
        if ($max_date_time > $this->entry_time){

            $early_available = true;
            $this->event_type = "early";
            $this->time = $this->entry_time;
            $this->reference = 'out';
            $this->assign();
        }

        return $early_available;
    }


    public function save_log(){
        $log_instance = new AttendanceLog($this->assistant->crud->connection);
        $log_instance->update_properties($this->device_sn,$this->device_user_id,$this->time);

        $assigned_user_id = $log_instance->user_id;
        $log_instance->time = $this->entry_time;
        $log_instance->method = $this->method;
        $log_instance->device_sn = $this->device_sn;
        $log_instance->device_user_id = $this->device_user_id;
        $log_instance->user_id = $this->user_id;
        $log_instance->proxy_from_user_id = $this->proxy_from_user_id;

        if (!$log_instance->assigned){
            $log_instance->create();
        }
        elseif(!$assigned_user_id){
            $log_instance->update_user_id($this->user_id,$log_instance->id);
        }

        return true;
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

            //যদি ২ মিনিটের মধ্যে হয় তাহলে এই লগকে বাদ দিতে হবে।
            $last_log = (new AttendanceLog($this->assistant->crud->connection))->last_log($this->user_id);
            if ($last_log){
                $time_diff = $this->assistant->time->minute_difference($last_log['time'],$this->entry_time);
//                $this->assistant->print_array(array(
//                    "last_time" => $last_log['time'],
//                    "entry_time" => $this->entry_time,
//                    "diff" => $time_diff
//                ));
                if ($time_diff <= 2){
                    $debugger_instance->status = 1;
                    $debugger_instance->add_message('Not calculated.Cause in 2 minute gap');
                    return $debugger_instance;
                }
            }


            //প্রথমে সেভ করেছি লগ। কারন মেশিন থেকে যে ডাটায় আসুকনা কেন তা রাখতেই হবে।
            //কারন রেকর্ড থাকলে পরে ডাটার সাথে যা খুশি করা যাবে।
            $this->save_log();


            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

//                $this->is_request_data_valid();
                //save Attendance
                $this->save_attendance();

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
            'method'                  => 'required',
            'device_sn'           => 'required',
            'device_user_id'           => 'required',
            'time'           => 'required',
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

    public function is_request_data_valid(){
        if (!$this->user_id){
            throw new Exception("User institute not set of device_sn: $this->device_sn and device_user_id: $this->device_user_id");
        }

    }

    public function form_data_collection(){

        foreach (get_object_vars($this->model) as $key => $value){
            $this->$key = $value;
        }

        $this->device_sn = $_REQUEST['device_sn'] ?? $this->device_sn;
        $this->device_user_id = $_REQUEST['device_user_id'] ?? $this->device_user_id;
        $this->method = $_REQUEST['method'] ?? 'finger';/// it will be update in future. as send by machine
        $this->time = $_REQUEST['time'] ?? $this->time;
        $this->entry_time = $this->time;
        $this->entry_date = $this->assistant->time->text_date_time("Y-m-d",$this->time);
        $this->event_date = $this->entry_date;

        $user_institute = (new UserInstitute($this->assistant->crud->connection))->user_institute($this->device_sn,$this->device_user_id);

        if ($user_institute){
            if ($user_institute['roaster_duty'] == 1){
                $roaster_plan = (new RoasterDutyPlan($this->assistant->crud->connection))->get_roaster_duty($user_institute['user_id'],$this->entry_date);

                if ($roaster_plan){
                    $event_types = array("holiday","leave_application","not_assigned");

                    $roaster_shift = 0;

                    for($i=0; $i <= 6 ; $i++){
                        $expected_date = $this->assistant->time->next_time($i,0,0,"Y-m-d",$roaster_plan['start_date']." 00:00:00");

                        if ($expected_date == $this->entry_date){
                            $roaster_shift = $roaster_plan['day_'.$i];


                            break;
                        }
                    }

                    if (!strlen(array_search($roaster_shift,$event_types)) and $roaster_shift){
                        $user_institute['shift_id'] = $roaster_shift;
                    }


                }

            }

            $admin_payroll_instance = new Admin($this->assistant->crud->connection);
            $admin_payroll_instance->payroll_update_properties($user_institute['user_id']);
            if ($admin_payroll_instance->proxy and $admin_payroll_instance->proxy_user_id){
                $user_institute_instance = new UserInstitute($this->assistant->crud->connection);
                $user_institute_instance->update_properties($admin_payroll_instance->proxy_user_id);
                if ($user_institute_instance->assigned){
                    $this->device_user_id = $user_institute_instance->device_user_id;
                    $this->proxy_from_user_id = $user_institute['user_id'];

                    $user_institute = (new UserInstitute($this->assistant->crud->connection))->user_institute($this->device_sn,$this->device_user_id);

                }

            }
        }




        $this->user_id = $user_institute['user_id'] ?? '';
        $this->shift_id = $user_institute['shift_id'] ?? '';
        $this->institute_id = $user_institute['institute_id'] ?? '';


        return true;
    }

    function send_attendance_to_api($logs,$machine_sn)
    {
//        $logs[] = array(
//            "user_id" => $user['device_user_id'],
//            "method" => "manual",
//            "check_time" => "2024-02-19 01:03:05"
//        );

        if ($logs){
            // Prepare POST query
            $postvars = array_merge(array(
                'request_type' => 'attendance',
                'machine_sn' => $machine_sn,
                'data' => json_encode($logs)
            ));

            $postdata = http_build_query($postvars);

            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, 'http://'.$this->assistant->client->main_domain().'/api/record/setAttendance.php');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;
            if (!$status){
                throw new Exception($raw_response);
            }
        }
        else{
            throw new Exception("Empty logs");
        }
    }

    public function delete_attendance_by_reference($user_id,$shift_id,$entry_date,$reference){
        return $this->assistant->crud->deleter("attendance","where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  attendance.event_date = :date and reference = :reference "
        ,array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $entry_date,
            ":reference" => $reference,
        ));
    }

    public function delete_attendance_by_calendar_reference($entry_date,$reference){
        return $this->assistant->crud->deleter("attendance","where attendance.event_date = :date and reference = :reference "
        ,array(
            ":date" => $entry_date,
            ":reference" => $reference,
        ));
    }

    public function delete_holiday_attendance($user_id,$shift_id,$entry_date){
        return $this->assistant->crud->deleter("attendance","where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  attendance.event_date = :date and attendance.event_type = :event_type "
        ,array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $entry_date,
            ":event_type" => 'holiday',
        ));
    }
    public function delete_calendar_attendance($user_id,$shift_id,$entry_date){
        $join_event_types = $this->assistant->crud->sql_in_maker((new CalendarEvent())->actionable_event_types);
        return $this->assistant->crud->deleter("attendance","where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  attendance.event_date = :date and attendance.event_type in($join_event_types) "
        ,array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $entry_date,
        ));
    }


    public function delete_attendance_by_event_type($user_id,$shift_id,$entry_date,$event_type){
        return $this->assistant->crud->deleter("attendance","where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  attendance.event_date = :date and attendance.event_type = :event_type "
        ,array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $entry_date,
            ":event_type" => $event_type,
        ));
    }
    public function delete_attendance_by_for_manual($user_id,$entry_date,$event_types){
        $join_types = $this->assistant->crud->sql_in_maker($event_types);
        return $this->assistant->crud->deleter("attendance","where attendance.user_id = :user_id and  attendance.event_date = :date and attendance.event_type in($join_types) "
        ,array(
            ":user_id" => $user_id,
            ":date" => $entry_date
        ));
    }



    public function delete_absent_attendance($user_id,$shift_id,$entry_date){
        return $this->assistant->crud->deleter("attendance","where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  attendance.event_date = :date and attendance.event_type = :event_type "
        ,array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $entry_date,
            ":event_type" => 'absent',
        ));
    }


}