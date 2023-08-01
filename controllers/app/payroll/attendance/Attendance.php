<?php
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

    public $entry_date = "0000-00-00";
    public $entry_time = "0000-00-00 00:00:00";

    public $methods = array(
        "card","finger","pin","auto"
    );

    public $assigned = false;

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
        where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  DATE(attendance.time) = :date and event_type = :event_type ";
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


    public function get_attendance_data($requirement=array(),$count=false){

        $user_id = $requirement['user_id'] ?? '';
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $column = $requirement['column'] ?? '';
        $institute_id = $requirement['institute_id'] ?? '';
        $area_ids = $requirement['area_ids'] ?? '';
        $user_type = $requirement['user_type'] ?? '';
        $date_view = $requirement['date_view'] ?? '';
        $without_auto_generated = $requirement['without_auto_generated'] ?? '';

        $sql = "left join user_institutes on user_institutes.user_id = attendance.user_id 
        left join institutes on institutes.institute_id = user_institutes.institute_id 
        left join attendance_logs on attendance_logs.user_id = attendance.user_id and attendance_logs.time = attendance.present_time 
         where  attendance.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($user_id){
            $sql .= " and attendance.user_id = :user_id ";
            $data[':user_id'] = $user_id;

        }

        if ($column){
            $sql .= " and attendance.$column != :undefined_value  ";
            $data[':undefined_value'] = "0000-00-00 00:00:00";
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
            $sql .= ' and DATE(attendance.time)>=:start_date ';
            $data[':start_date'] = $start_date;
        }

        if ($end_date){
            $sql .= ' and DATE(attendance.time)<=:end_date ';
            $data[':end_date'] = $end_date;
        }

        if ($without_auto_generated){
            $sql .= " having log_exist = :log_exist ";
            $data[':log_exist'] = 1;
        }

        if ($count){
            return $this->assistant->crud->data_counter("attendance",$sql,$data,array((new \App\Attendance\Model\AttendanceReportView())->log_exist));
        }
        else{
            $columns = $this->assistant->crud->columns_by_model(new App\Attendance\Model\AttendanceReportView());

            return $this->assistant->crud->retriever("attendance",$columns,$sql,$data,true);
        }

    }
    function monthly_events_of_institute($institute_id,$year,$month,$requirement=array()){
        $debugger = new Debugger();

        $institute_instance = new Institute($this->assistant->crud->connection);
        $institute_instance->update_properties($institute_id);
        $event_type_instance = new CalendarEvent();
        $array_instance = new ArrayAction();
        $calendar_instance = new Calendar($this->assistant->crud->connection);

        $start_date = $this->assistant->time->first_date_of_date($year."-".$month."-"."01");
        $end_date = $this->assistant->time->last_date_of_date($year."-".$month."-"."01");

        $user_type = $requirement['user_type'] ?? '';
        $user_id = $requirement['user_id'] ?? '';
        $time_symbol_view = $requirement['time_symbol_view'] ?? '';

        $user_table_rows = array();
        $institute_users = (new UserInstitute($this->assistant->crud->connection))->get_user_institutes("",$institute_id,$user_type);

        if ($user_id){
            $profile_id = "";
            if ($user_type == "teacher"){
                $profile_id = (new Teacher($this->assistant->crud->connection))->teacher_reference_profile_id($user_id);
            }
            else{
                $profile_id = (new Student($this->assistant->crud->connection))->student_reference_profile_id($user_id);
            }
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($profile_id);
            $institute_users = array(
                array(
                    "name" => $profile_instance->name,
                    "user_id" => $user_id
                )
            );
        }

        $days_of_month = $this->assistant->time->text_date_time("t",$start_date." 00:00:00");

        foreach ($institute_users as $user){
            $attendance = $this->get_attendance_data(array(
                "start_date" => $start_date,
                "end_date" => $end_date,
                "institute_id" => $institute_id,
                "user_type" => $user_type,
                "user_id" => $user['user_id'],
                "date_view" => true,
            ));
            $calendar_events = $calendar_instance->get_calendar_data(array(
                "start_date" => $start_date,
                "end_date" => $end_date,
                "type" => $user_type,
                "source_id" => $user['user_id'],
                "force_source_id" => true,
            ))->data;

            $row = array(
                "name" => $user['name'],
//                "institute_name" => $institute_instance->name,
            );
            $user_all_event_symbols = array();

            for($i = 1; $i <= $days_of_month; $i++){
                $this_date = $year."-".$month."-".str_pad($i, 2, '0', STR_PAD_LEFT);


                $symbols = array();
                $symbols_with_time = array();
                $filter_attendance = $array_instance->query_in_array($attendance,array(
                    "date" => $this_date
                ));

                if ($filter_attendance){
                    foreach ($this->attendance_keys as $column_name => $event_type){
                        if ($filter_attendance[$column_name] != '0000-00-00 00:00:00'){
                            $event_info = $event_type_instance->event_info($event_type);
                            if ($event_info['label'] == 'present'){
                                if ($filter_attendance['log_exist']){
                                    $symbols[] = $event_info['short_name'];
                                    if ($time_symbol_view){
                                        $symbol_with_time = "In:".$this->assistant->time->text_date_time("g:iA",$filter_attendance['present_time']);
                                        if ($filter_attendance['exit_time'] != '0000-00-00 00:00:00'){
                                            $symbol_with_time .= " Out:".$this->assistant->time->text_date_time("g:iA",$filter_attendance['exit_time']);

                                        }
                                        $symbol_with_time .= " ".$event_info['short_name'];
                                        $symbols_with_time[] = $symbol_with_time;

                                    }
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
                }

                $filter_calendar_event = $array_instance->query_in_array($calendar_events,array(
                    "start_date" => $this_date
                ),true);

                foreach ($filter_calendar_event as $event){
                    $event_info = $event_type_instance->event_info($event['event_type']);
                    $symbols[] = $event_info['short_name'];
                    if ($time_symbol_view){
                        $symbols_with_time[] = $event_info['short_name'];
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
            $data_table->column_update("mode","attendance_logs.method");
            if ($data_table->is_column_exist('institute_name')){
                $data_table->column_update("institute_name","institutes.name");
            }
            if ($data_table->is_column_exist('designation')){
                $data_table->column_update("designation","designation_tag.tag");
            }


            if ($user_type == "teacher"){
                $data_table->column_update("mobile","profiles.mobile");
                $data_table->column_update("description","calendar.description");
            }
            else{
                $data_table->column_update("class","class_tag.tag");
                $data_table->column_update("guardian","guardian_profile.name");
                $data_table->column_update("mobile","guardian_profile.mobile");

            }

            $data_table->sql_generate();

        }catch (Exception $exception){
            echo $exception->getMessage();
            $debugger->add_error($exception->getMessage());
        }

        if ($debugger->issue_found()){
            return $debugger;
        }

        if ($user_type == "teacher"){
            $columns = $this->assistant->crud->columns_by_model(new \App\Attendance\Model\AttendanceDataTableTeacherView());
        }
        else{
            $columns = $this->assistant->crud->columns_by_model(new \App\Attendance\Model\AttendanceDataTableStudentView());
        }

        if ($user_type == "teacher"){
            $join_sql = "inner join teachers on teachers.user_id = attendance.user_id 
            left join tags as designation_tag on designation_tag.id = teachers.designation_id  
            left join profiles on profiles.user_id = teachers.profile_id 
            left join user_institutes on user_institutes.user_id = teachers.user_id 
            left join institutes on institutes.institute_id = user_institutes.institute_id 
            ";
        }
        else{
            $join_sql = "left join students on students.user_id = attendance.user_id 
            left join profiles on profiles.user_id = students.profile_id 
            left join tags as class_tag on class_tag.id = students.class_id  
            left join profiles as guardian_profile on guardian_profile.user_id = students.guardian_id 
            left join user_institutes on user_institutes.user_id = students.user_id 
            left join institutes on institutes.institute_id = user_institutes.institute_id 
            ";
        }


        $sql = "left join attendance_logs on attendance_logs.user_id = attendance.user_id and attendance_logs.time = attendance.present_time 
        left join calendar on calendar.source_id = attendance.user_id and date(calendar.start_time) = date(attendance.time)  and date(calendar.end_time) = date(attendance.time) 
        $join_sql
       
        where  (attendance.present_time != :empty_present_time or attendance.absent_time != :empty_absent_time) 
         ";
        $data = array(
            ":empty_present_time" => "0000-00-00 00:00:00",
            ":empty_absent_time" => "0000-00-00 00:00:00",
        );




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

        if ($user_id){
            $sql .= " and user_institutes.user_id = :user_id ";
            $data[':user_id'] = $user_id;
        }

        if ($user_type){
            $sql .= " and attendance.user_id like :user_type ";
            $data[':user_type'] = (new IdInformation())->id_type($user_type)."%";
        }

        if ($date){
            $sql .= " and date(attendance.time) = :date ";
            $data[':date'] = $date;
        }


        if ($event_type){
            if (
                strlen(
                    (new ArrayAction())->index_number_in_list(
                        array_keys($this->attendance_keys)
                        ,$event_type)
                )
            ){
                $sql .= " and attendance.$event_type != :undefined_value  ";
                $data[':undefined_value'] = "0000-00-00 00:00:00";
            }


        }


        if ($data_table->like_sql){
            $sql .= "  and $data_table->like_sql  ";
        }

        if ($event_type == "present_time"){
            $sql .= " having log_exist = :log_exist ";
            $data[':log_exist'] = 1;
        }

        if ($event_type){
            if (
            !strlen(
                (new ArrayAction())->index_number_in_list(
                    array_keys($this->attendance_keys)
                    ,$event_type)
            )
            ){
                $sql .= " having calendar_exist = :calendar_exist ";
                $data[':calendar_exist'] = 1;
            }

        }





        $sql .= "
         $data_table->order_sql ";

        $data = array_merge($data,$data_table->sql_bind_data);

        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns,
            array(
            (new \App\Attendance\Model\AttendanceDataTableTeacherView())->log_exist,
            (new \App\Attendance\Model\AttendanceDataTableTeacherView())->calendar_exist
            )
        );

        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['out_time'] = '';
            $debugger->data['data'][$index]['in_time'] = '';
            $debugger->data['data'][$index]['mobile'] = $this->assistant->number->accurate_mobile_number($item['mobile']);
            if (!$event_type){
                $item['status'] = $item['present_time'] !== '0000-00-00 00:00:00' ?  "Present" : "Absent";
                $debugger->data['data'][$index]['status'] = $item['status'] == 'Present' && $item['calendar_event_type'] ?  (new CalendarEvent())->event_info($item['calendar_event_type'])['name'] : $item['status'];
                $debugger->data['data'][$index]['in_time'] = $item['present_time'] !== '0000-00-00 00:00:00' ? $this->assistant->time->text_date_time("g:i A",$item['present_time']) : "";
                $debugger->data['data'][$index]['out_time'] = $item['exit_time'] !== '0000-00-00 00:00:00' ? $this->assistant->time->text_date_time("g:i A",$item['exit_time']) : "";

            }
            else{
                if ($item['calendar_event_type']){
                    $debugger->data['data'][$index]['status'] = (new CalendarEvent())->event_info($item['calendar_event_type'])['name'];
                    $debugger->data['data'][$index]['in_time'] = $this->assistant->time->text_date_time("g:i A",$item['time']);
                    $debugger->data['data'][$index]['out_time'] = '';
                }
                else{
                    $debugger->data['data'][$index]['status'] = (new CalendarEvent())->event_info($this->attendance_keys[$event_type])['name'];

                    if($event_type == "present_time"){
                        $debugger->data['data'][$index]['in_time'] = $this->assistant->time->text_date_time("g:i A",$item['present_time']);
                        $debugger->data['data'][$index]['out_time'] = $item['exit_time'] !== '0000-00-00 00:00:00' ? $this->assistant->time->text_date_time("g:i A",$item['exit_time']) : "";

                    }
                    else if($event_type == "absent_time"){
                        $debugger->data['data'][$index]['out_time'] = $this->assistant->time->text_date_time("g:i A",$item['time']);
                    }
                    else if($event_type == "early_time"){
                        $debugger->data['data'][$index]['in_time'] = $this->assistant->time->text_date_time("g:i A",$item['present_time']);
                        $debugger->data['data'][$index]['out_time'] = $this->assistant->time->text_date_time("g:i A",$item['early_time']);
                    }
                    else if($event_type == "late_time"){
                        $debugger->data['data'][$index]['in_time'] = $this->assistant->time->text_date_time("g:i A",$item['late_time']);
                    }
                    else if($event_type == "late_and_early_time"){
                        $debugger->data['data'][$index]['in_time'] = $this->assistant->time->text_date_time("g:i A",$item['late_time']);
                        $debugger->data['data'][$index]['out_time'] = $this->assistant->time->text_date_time("g:i A",$item['early_time']);
                    }
                }

            }


        }
        $debugger->status = 1;
        return $debugger;

    }





    public function create(){
        $this->active = 1;
        return $this->assistant->crud->creator("attendance",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function assign(){
        $response_type = 2;
        $this->update_properties($this->user_id,$this->shift_id,$this->entry_date,$this->event_type);

        if (!$this->assigned){
            $this->create();
            $this->id = $this->assistant->crud->last_insert_id();
            $response_type = 1;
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
    public function save_attendance(){
        if (!$this->user_id){
            return true;
        }

        $shift_setting_instance = new ShiftSetting($this->assistant->crud->connection);
        $shift_setting_instance->update_properties($this->shift_id,$this->assistant->time->text_date_time("w",$this->time));
        $check_type = "";///in or out
        if ($this->entry_time >= $this->entry_date." ".$shift_setting_instance->in_from_scan_time.":00" and $this->entry_time <= $this->entry_date." ".$shift_setting_instance->in_to_scan_time.":00"){
            $check_type = "in";
        }

        elseif ($this->entry_time >= $this->entry_date." ".$shift_setting_instance->out_from_scan_time.":00" and $this->entry_time <= $this->entry_date." ".$shift_setting_instance->out_to_scan_time.":00"){
            $check_type = "out";
        }

        $this->check_type = $check_type;

        if ($check_type){

            if ($check_type == "in"){
                $this->event_type = "present";
                $this->time = $this->entry_time;
                if ($this->assign() == 1){
//                $this->send_notification("in");
                }
                $this->assign_late_field($this->entry_date." ".$shift_setting_instance->in_time.":00",$shift_setting_instance->in_late);

            }
            elseif ($check_type == "out"){

                /// delete before out attendance entry
                $this->delete_attendance_by_check_type($this->user_id,$this->shift_id,$this->entry_date,"out");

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

                $this->update_properties($this->user_id,$this->shift_id,$this->entry_date,"late");
                $late_available = $this->assigned ? 1 : 0;

                $this->update_properties($this->user_id,$this->shift_id,$this->entry_date,"early");
                $early_available = $this->assigned ? 1 : 0;

                if ($late_available and $early_available){
                    $this->event_type = "late_and_early";
                    $this->time = $this->entry_time;
                    $this->assign();
                }


            }

        }

    }

    public function assign_late_field($in_date_time,$late_allow_minute){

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
        $max_date_time = $this->assistant->time->next_time(0,0,$this->assistant->number->negative_number($early_allow_minute),"Y-m-d H:i:s",$out_date_time);
        if ($max_date_time > $this->entry_time){
            $early_available = true;
            $this->event_type = "early";
            $this->time = $this->entry_time;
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
        $this->method = 'finger';/// it will be update in future. as send by machine
        $this->time = $_REQUEST['time'] ?? $this->time;
        $this->entry_time = $this->time;
        $this->entry_date = $this->assistant->time->text_date_time("Y-m-d",$this->time);

        $user_institute = (new UserInstitute($this->assistant->crud->connection))->user_institute($this->device_sn,$this->device_user_id);

        $this->user_id = $user_institute['user_id'] ?? '';
        $this->shift_id = $user_institute['shift_id'] ?? '';
        $this->institute_id = $user_institute['institute_id'] ?? '';


        return true;
    }


    public function delete_attendance_by_check_type($user_id,$shift_id,$entry_date,$check_type){
        return $this->assistant->crud->deleter("attendance","where attendance.user_id = :user_id and  attendance.shift_id = :shift_id and  DATE(attendance.time) = :date and check_type = :check_type "
        ,array(
            ":user_id" => $user_id,
            ":shift_id" => $shift_id,
            ":date" => $entry_date,
            ":check_type" => $check_type,
        ));
    }
}