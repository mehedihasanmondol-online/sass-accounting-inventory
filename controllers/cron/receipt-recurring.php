<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant($setting_instance->assistant->crud->connection);
$limit = 500;

$debugger = new Debugger();

$search_date = date("Y-m-d");
$current_time = $assistant->time->current_time_stamp();
$recurring_instance = new RecurringIn($assistant->crud->connection);

while (true){

    $pending_recurring = $assistant->crud->retriever("receipt_recurring_records","receipt_recurring_records.document_id,documents.type_option,receipt_recurring_records.id,documents.branch_id",
        "left join documents on receipt_recurring_records.document_id = documents.document_id 
            where documents.active = :active and receipt_recurring_records.recurring_date = :recurring_date and receipt_recurring_records.installment_remain > :zero limit $limit"
        ,array(
            ":active" => 1,
            ":recurring_date" => $search_date,
            ":zero" => 0,
        ),true);


    try{
        foreach ($pending_recurring as $item){
            $assistant->client->set_logged_branch($item['branch_id']);
            $recurring_instance->document_type_option_id = $item['type_option'];
            $create = $recurring_instance->create_receipt($item['document_id']);
            if (!$create->status){
                $debugger->merge_issues_from_other($create);
            }

        }
    }catch (Exception $exception){
        $debugger->add_error($exception);
    }


    if ($debugger->issue_found()){
        break;
    }
    if (!$pending_recurring){
        break;
    }

}

$debugger->add_property('limit',$limit);
$debugger->add_property('search_date',$search_date);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = 'receipt_recurring';
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();

if ($debugger->status){
    echo "All recurring receipt created";
}

?>
