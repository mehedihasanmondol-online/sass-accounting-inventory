<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:36 PM
 */

class AbsentReGenerate
{
    public $assistant;


    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }
    public function clear_generated_absent(){
        $debugger = new Debugger();
        try{

            $this->assistant->print_cli("Auto generated absent attendance clearing...");
            $sql = "
            where absent_time != :empty_absent_time ";
            $this->assistant->crud->deleter("attendance",$sql,array(
                ":empty_absent_time" => "0000-00-00 00:00:00"
            ));

            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;

    }

    public function clear_generated_absent_from_date($date){
        $debugger = new Debugger();
        try{

            $this->assistant->print_cli("Auto generated absent from $date attendance clearing...");
            $sql = "
            where absent_time != :empty_absent_time and date(absent_time) >= :date ";
            $this->assistant->crud->deleter("attendance",$sql,array(
                ":empty_absent_time" => "0000-00-00 00:00:00",
                ":date" => $date,
            ));

            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;

    }

    public function execute($start_date=null){
        $debugger = new Debugger();

        try{
            global $argv;

            if (isset($argv)){
                parse_str($argv[1] ?? '',$params);
                $start_date=$params['start_date'] ?? '';
            }
            if (!$start_date){
                $start_date = (new Setting($this->assistant->crud->connection))->edukit_registration_date;
            }

            if ($start_date){
                $this->clear_generated_absent_from_date($start_date);
                $shift_settings_instance = new ShiftSetting($this->assistant->crud->connection);
                $shifts = (new Shift($this->assistant->crud->connection))->get_shifts()->data;

                    while ($start_date <= date("Y-m-d")){
                        $this->assistant->print_cli('start date ' . $start_date);
                        foreach ($shifts as $shift) {

                            $this->assistant->print_cli('Shift: ' . $shift['name']);

                            $current_day_of_week = $this->assistant->time->text_date_time("w",$start_date." 01:01:01");
                            $shift_settings_instance->update_properties($shift['id'],$current_day_of_week);

                            if ($shift_settings_instance->assigned){

                                $current_time = $start_date . " " . $shift_settings_instance->out_to_scan_time . ":00";
                                $this->assistant->print_cli('shift time execute: ' . $current_time);
                                $absent_maker_instance = new ShiftTimeScheduler($this->assistant->crud->connection, $shift['id'], $current_time);
                                $absent_make = $absent_maker_instance->execute();
                                if (!$absent_make->status) {
                                    $debugger->merge_issues_from_other($absent_make);
                                    break;
                                }
                            }


                        }

                        if ($debugger->issue_found()){
                            break;
                        }

                        $start_date = $this->assistant->time->next_time(1,0,0,"Y-m-d",$start_date." 00:00:00");

                    }

            }
            else{
                $debugger->add_message(" Start date required");
            }


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }

    public function duplicate_absent_remove(){
        $assistant = $this->assistant;

        $debugger = new Debugger();

        $duplicate_absents = $assistant->crud->retriever("attendance","*,count(id) as total_duplicate",
            "
        where event_type = 'absent' group by user_id,shift_id,institute_id,event_date having count(id) > 1
        ",array(),true);

        $debugger->add_property('total_duplicate',count($duplicate_absents));
        try{
            /// delete query
            foreach ($duplicate_absents as $duplicate_absent){
                $delete = $assistant->crud->deleter("attendance","
                    where 
                    user_id = :user_id 
                    and institute_id = :institute_id 
                    and shift_id = :shift_id 
                    and event_date = :event_date 
                    and event_type = :event_type 
                    and id != :current_id 
                    "
                    ,array(
                        ":user_id" => $duplicate_absent['user_id'],
                        ":institute_id" => $duplicate_absent['institute_id'],
                        ":shift_id" => $duplicate_absent['shift_id'],
                        ":event_date" => $duplicate_absent['event_date'],
                        ":event_type" => $duplicate_absent['event_type'],
                        ":current_id" => $duplicate_absent['id'],
                    ));

            }

            $debugger->status = 1;

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;

    }

    public function remove_absent_if_calendar_event_exist(){
        $assistant = $this->assistant;

        $debugger = new Debugger();

        $join_event_types = $assistant->crud->sql_in_maker((new CalendarEvent())->actionable_event_types);

        $duplicate_absents = $assistant->crud->retriever("attendance",
            "attendance.id,
            (select absent_attr.id from attendance as absent_attr 
            where absent_attr.user_id = attendance.user_id 
            and  absent_attr.event_date = attendance.event_date
            and  absent_attr.institute_id = attendance.institute_id
            and  absent_attr.shift_id = attendance.shift_id
            and  absent_attr.event_type = 'absent' 
            limit 1
            
            ) as absent_id
            ",
            "
        where event_type in($join_event_types) group by attendance.user_id,attendance.institute_id,attendance.shift_id,attendance.event_date having absent_id is not null
        ",array(),true);

//        $debugger->data = $duplicate_absents;

        $debugger->add_property('total_unwanted',count($duplicate_absents));
        try{
            /// delete query
            foreach ($duplicate_absents as $duplicate_absent){
                $delete = $assistant->crud->deleter("attendance","
                    where 
                    id = :absent_id
                    "
                    ,array(
                        ":absent_id" => $duplicate_absent['absent_id'],
                    ));

            }

            $debugger->status = 1;

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;

    }


}