<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class AttendanceLogReGenerate
{
    public $assistant;

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);

    }
    public function clear(){
        $debugger = new Debugger();
        try{
            $this->assistant->crud->deleter("attendance","",array());
            $debugger->status = 1;

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;



    }


    public function send_attendance(){
        $debugger = new Debugger();
        $limit = 1000;
        $last_id = 0;
        try{
            $attendance_instance = new Attendance($this->assistant->crud->connection);
            while (true) {
                $columns = "*";
                $sql = "where 
                  attendance_logs.id > :last_id limit $limit
                 ";
                $logs = $this->assistant->crud->retriever("attendance_logs", $columns, $sql, array(
                    ":last_id" => $last_id,
                ), true);

                if ($logs) {
                    foreach ($logs as $log) {
                        $last_id = $log['id'];

                        $_REQUEST['device_sn'] = $log['device_sn'];
                        $_REQUEST['method'] = $log['method'];
                        $_REQUEST['device_user_id'] = $log['device_user_id'];
                        $_REQUEST['time'] = $log['time'];

                        $save_attendance = $attendance_instance->add();
                        if (!$save_attendance->status) {
                            $debugger->merge_issues_from_other($save_attendance);
                            break;
                        }

                    }



                    if ($debugger->issue_found()) {
                        break;
                    }


                }
                else{
                    break;
                }

                echo "Last id: " .$last_id . " \n";


            }


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }

    public function execute(){
        $debugger = new Debugger();
        try{
            $debugger = $this->send_attendance();
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }


}