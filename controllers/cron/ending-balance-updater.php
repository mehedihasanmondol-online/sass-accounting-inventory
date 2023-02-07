<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant($setting_instance->assistant->crud->connection);
$limit = 500;

$last_sl = 0;
$ending_balance_instance = new AccountsEndingBalance($assistant->crud->connection);
$debugger = new Debugger();
$continue = 1;
$search_date = $assistant->time->next_time(-1,0,0,"Y-m-d");
$current_time = $assistant->time->current_time_stamp();
$setting_instance = new Setting($assistant->crud->connection);
$construction_value = array(
    "date" => $assistant->time->next_time(20,0,0,"Y-m-d"),
    "time" => "20:00",
    "active" => 1,
);

$construction_type = 'software_construction_mode';

$setting_instance->update_properties($construction_type,'','','');

$setting_instance->type = $construction_type;
$setting_instance->value = json_encode($construction_value);

$setting_instance->assign();

$ending_balance_update = $ending_balance_instance->ending_balance_updater($limit,$search_date);

if (!$ending_balance_update->status){
    $debugger->merge_issues_from_other($ending_balance_update);
}
$debugger->add_property('limit',$limit);
$debugger->add_property('last_sl',$last_sl);
$debugger->add_property('current_date',$current_time);
$debugger->add_property('search_date',$search_date);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = 'ending_balance_update';
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();

if ($debugger->status){
    $construction_value['active'] = 0;
    $setting_instance->value = json_encode($construction_value);
    $setting_instance->assign();

}
if ($debugger->status){
    echo "Ending balance update done";
}
?>
