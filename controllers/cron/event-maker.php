<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");



$assistant = new CommonAssistant();
$limit = 1;

$debugger = new Debugger();



$current_time = $assistant->time->current_time_stamp();
$assign = (new DailyEventMaker($assistant->crud->connection,$current_time))->execute();
if (!$assign->status){
    $debugger->merge_issues_from_other($assign);
}

$debugger->add_property('limit',$assign->data['limit']);
$debugger->add_property('last_sl',$assign->data['last_sl']);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = "event_maker";
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();


if ($debugger->status){
    echo "Calendar event maker done";
}
?>
