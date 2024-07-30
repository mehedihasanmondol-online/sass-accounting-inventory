<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:36 PM
 */

class ClearDataBeforeImportantMonth
{
    public $assistant;


    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }


    public function clear_data_before_month($month,$table_name){
        $debugger = new Debugger();
        try{

            $date = $this->assistant->time->first_date_of_date(date('Y-m-d',strtotime("-$month months")));

//            $this->assistant->print_cli("$table_name from $date clearing...");
            $sql = "
            where date(time) < :date ";
            $this->assistant->crud->deleter($table_name,$sql,array(
                ":date" => $date,
            ));

            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;

    }

    public function execute(){
        $debugger = new Debugger();

        try{
            foreach (array(
                         "attendance",
                         "attendance_logs",
                         "calendar",
                         "message_queue",
                         "notifications",
                         "routed_history",
                     ) as $table_name){

                $this->clear_data_before_month(3,$table_name);
                if ($debugger->issue_found()){
                    break;
                }

            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Clear done");
        }
        return $debugger;
    }


}