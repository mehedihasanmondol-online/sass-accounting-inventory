<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 8/12/2022
 * Time: 8:36 AM
 */

class ShiftTimeScheduler{
    public $assistant;
    public $limit = 1;
    public $skip = 0;
    public $shift_id = 0;
    public $date = "0000-00-00";
    public $current_time = "0000-00-00 00:00:00";


    public function __construct($connection = null,$shift_id,$current_time)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->shift_id = $shift_id;
        $this->current_time = $current_time;
        $this->date = $this->assistant->time->text_date_time("Y-m-d",$current_time);
    }

    public function institute_absent_assign($institute_id){
        $debugger = new Debugger();
        try{
            $shift_instance = new Shift($this->assistant->crud->connection);
            $shift_instance->update_basic_properties($this->shift_id);

            $institute_users = (new UserInstitute($this->assistant->crud->connection))->get_user_institutes($this->shift_id,$institute_id);

            foreach ($institute_users as $user){
                if ($user['attendance_start_date'] <= $this->date){
                    $attendance_instance = (new Attendance($this->assistant->crud->connection));
                    $attendance_instance->event_date = $shift_instance->with_next_day ? $this->assistant->time->next_time(-1,0,0,"Y-m-d",$this->date." 00:00:00") : $this->date;
                    $searchable_date = $attendance_instance->event_date;
                    $attendance_instance->update_properties($user['user_id'],$this->shift_id,$attendance_instance->event_date,"present");

                    $present_exist = $attendance_instance->assigned;
                    $attendance_instance->update_properties($user['user_id'],$this->shift_id,$attendance_instance->event_date,"absent");
                    $absent_exist = $attendance_instance->assigned;
                    if (!$present_exist && !$absent_exist){
                        $attendance_instance->shift_id = $this->shift_id;
                        $attendance_instance->user_id = $user['user_id'];
                        $attendance_instance->time = $this->current_time;
                        $attendance_instance->institute_id = $institute_id;
                        $attendance_instance->event_type = "absent";
                        $attendance_instance->event_date = $searchable_date;
                        $attendance_instance->reference = "auto";
                        $response_type = $attendance_instance->assign();

                        if ($response_type == 1){
                            $attendance_instance->send_notification("absent");
                        }
                    }




                }

            }
            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;


    }

    public function execute(){
        $debugger = new Debugger();

        try{
            while (true){
                $institutes = $this->assistant->crud->retriever("institute_shifts","id,institute_id","where shift_id = :shift_id  and id > :last_id limit $this->limit",array(
                    ":last_id" => $this->skip,
                    ":shift_id" => $this->shift_id,
                ),true);
                if (!$institutes){
                    break;
                }
                else{
                    foreach ($institutes as $institute){
                        $this->skip = $institute['id'];
                        $assign_absent = $this->institute_absent_assign($institute['institute_id']);
                        if (!$assign_absent->status){
                            $debugger->merge_issues_from_other($assign_absent);
                            break;
                        }
                    }
                }
            }
            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $debugger->data['limit'] = $this->limit;
        $debugger->data['last_sl'] = $this->skip;
        return $debugger;
    }

}
