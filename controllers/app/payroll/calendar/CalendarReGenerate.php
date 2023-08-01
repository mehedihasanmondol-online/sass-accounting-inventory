<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:36 PM
 */

class CalendarReGenerate
{
    public $assistant;


    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }
    public function clear_generated_events(){

        $debugger = new Debugger();
        try{

            $this->assistant->print_cli("Auto generated calendar event clearing...");
            $sql = "
            where auto_generated = :auto_generated ";
            $this->assistant->crud->deleter("calendar",$sql,array(
                ":auto_generated" => 1
            ));

            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;

    }

    public function clear_generated_events_from_date($date){

        $debugger = new Debugger();
        try{

            $this->assistant->print_cli("Auto generated calendar event from $date clearing...");
            $sql = "
            where auto_generated = :auto_generated and date(start_time) >= :date ";
            $this->assistant->crud->deleter("calendar",$sql,array(
                ":auto_generated" => 1,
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
                $this->clear_generated_events_from_date($start_date);
                while ($start_date <= date("Y-m-d")){
                    echo 'start date '.$start_date."<br>\n";
                    $current_time = $start_date." 00:00:00";
                    $event_maker_instance = new DailyEventMaker($this->assistant->crud->connection,$current_time);
                    $event_make = $event_maker_instance->execute();
                    if (!$event_make->status){
                        $debugger->merge_issues_from_other($event_make);
                        break;
                    }
                    $start_date = $this->assistant->time->next_time(1,0,0,"Y-m-d",$current_time);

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


}