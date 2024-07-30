<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');
require_once(PROJECT_ROOT . "controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();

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

print_r($debugger->conclusion());

?>
