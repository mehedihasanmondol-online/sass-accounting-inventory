<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();
$limit = 500;

$last_sl = 0;

$debugger = new Debugger();
$continue = 1;
$search_date = $assistant->time->next_time(-1,0,0,"Y-m-d");
$current_time = $assistant->time->current_time_stamp();

$debugger->add_property('current_date',$current_time);
$debugger->add_property('search_date',$search_date);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = 'test';
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();


if ($debugger->status){
    echo "Test done";
}
?>
