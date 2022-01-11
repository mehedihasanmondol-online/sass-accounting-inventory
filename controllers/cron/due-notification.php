<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();
$limit = 500;

$ending_balance_instance = new AccountsEndingBalance($assistant->crud->connection);
$debugger = new Debugger();

$search_date = date("Y-m-d");
$current_time = $assistant->time->current_time_stamp();
$setting_instance = new Setting($assistant->crud->connection);
$sale_instance = new Sale($assistant->crud->connection);
$setting_instance->update_customer_bulk_message_template_property();
$setting_instance->update_property();
$send_message_instance = new SendCustomerMessageAndNotification($assistant->crud->connection);

$template_params_instance = new SystemNotificationTemplateParams();
while (true){
    $overdue_sales = $sale_instance->get_overdue_sales(array(
        "due_date" => $search_date
    ),$limit);

    try{
        foreach ($overdue_sales->data as $item){
            $send_message_instance->message_title = $item['member_id'];
            $send_message_instance->notification_title = "Invoice Over Notice";
            $send_message_instance->message = $setting_instance->customer_bulk_message_templates['invoice_over_notice'];
            $send_message_instance->sender = $item['document_id'];
            $send_message_instance->receiver = $item['receiver_id'];
            $send_message_instance->message_category = "notify";
            $send_message_instance->icon = $setting_instance->favicon;


            $template_params_instance->company_name = $setting_instance->company_name;
            $template_params_instance->total_amount = $item['net_payable_amount'];
            $template_params_instance->due_amount = $item['due_amount'];
            $template_params_instance->issue_date = $item['issue_date'];
            $template_params_instance->user_name = $item['customer_name'];
            $template_params_instance->payment_status = $item['payment_status'];
            $template_params_instance->document_member_id = $item['member_id'];


            $send_message_instance->template_render_params = $template_params_instance->get_params();

            $send_message_instance->execution();
            $assistant->crud->modifier("invoice_sales","where document_id = :document_id",array(
                "updates" => array(
                    "due_date" => "0000-00-00"
                ),
                "condition_data" => array(
                    ":document_id" => $item['document_id']
                )
            ));



        }
    }catch (Exception $exception){
        $debugger->add_error($exception);
    }

    if (!$overdue_sales->data){
        break;
    }

}

$debugger->add_property('limit',$limit);
$debugger->add_property('current_date',$current_time);
$debugger->add_property('search_date',$search_date);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = 'invoice_overdue_reminder';
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();

if ($debugger->status){
    echo "Over due notify done";
}

?>
