<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 8/11/2022
 * Time: 3:14 PM
 */


class DailyEventMaker{
    public $assistant;
    public $limit = 1;
    public $skip = 0;
    public $date = "0000-00-00";
    public $current_time = "0000-00-00 00:00:00";

    public function __construct($connection = null,$current_time)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->current_time = $current_time;
        $this->date = $this->assistant->time->text_date_time("Y-m-d",$current_time);
    }

    public function admin_event_assign($user_id)
    {
        return $this->institute_event_assign("",$user_id);
    }
    public function institute_event_assign($institute_id,$user_id=""){
        $debugger = new Debugger();

        try{
            $institute_users = (new UserInstitute($this->assistant->crud->connection))->get_user_institutes('',$institute_id,"",$user_id);
//            $this->assistant->print_array($institute_users);
            $attendance_instance = (new Attendance($this->assistant->crud->connection));
            $calendar_instance = (new Calendar($this->assistant->crud->connection));



            foreach ($institute_users as $user){

                ///  event assign allow which is between attendance start date and current date
                if ($user['attendance_start_date'] <= $this->date){
                    $calendar_events = $calendar_instance->get_calendar_data(array(
                        "source_id" => $user['user_id'],
                        "date" => $this->date
                    ));

                    foreach ($calendar_events->data as $event){

                        $attendance_instance->shift_id = $user['shift_id'];
                        $attendance_instance->user_id = $user['user_id'];
                        $attendance_instance->entry_date = $this->date;
                        $attendance_instance->event_date = $this->date;
                        $attendance_instance->time = $this->current_time;
                        $attendance_instance->event_type = $event['event_type'];
                        $attendance_instance->reference = $event['reference_id'] ? $event['reference_id'] : $event['id'];
                        $attendance_instance->institute_id = $user['institute_id'];
                        $attendance_instance->assign();

                        $attendance_instance->delete_absent_attendance($user['user_id'],$user['shift_id'],$this->date);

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
                $institutes = $this->assistant->crud->retriever("branches","id,branch_id","where id > :last_id limit $this->limit",array(
                    ":last_id" => $this->skip
                ),true);

                if (!$institutes){
                    break;
                }
                else{
                    foreach ($institutes as $institute){
                        $this->skip = $institute['id'];
                        $assign_absent = $this->institute_event_assign($institute['branch_id']);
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