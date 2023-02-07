<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant($setting_instance->assistant->crud->connection);
$debugger = new Debugger();
$current_time = $assistant->time->current_time_stamp();

try{
    $upload = (new GoogleDriveBackup())->upload();
    if (!$upload->status){
        $debugger->merge_issues_from_other($upload);
    }
}catch (Exception $exception){
    $debugger->add_error($exception->getMessage());
}



$debugger->add_property('current_date',$current_time);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = 'database_backup';
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();


if ($debugger->status){
    echo "Database backup done";
}
?>
