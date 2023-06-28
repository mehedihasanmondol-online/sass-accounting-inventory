<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant($setting_instance->assistant->crud->connection);
$limit = 500;

$debugger = new Debugger();

$search_date = date("Y-m-d");
$current_time = $assistant->time->current_time_stamp();
$setting_instance = new Setting($assistant->crud->connection);
$customer_instance = new Customer($assistant->crud->connection);
$setting_instance->update_customer_bulk_message_template_property();
$setting_instance->update_property();
$send_message_instance = new SendCustomerMessageAndNotification($assistant->crud->connection);

$template_params_instance = new SystemNotificationTemplateParams();

$text_message_sender_instance = new TextMessageSender($assistant->crud->connection);
$template_key = "customer_balance_due";

if (!$setting_instance->customer_bulk_promotion_switches[$template_key]){
    $debugger->add_message("Customer balance notification switch off");
    $debugger->status = 1;
    return $debugger;
}
$skip = 0;

while (true){
    $customers = $customer_instance->get_advance_due_customers(array(),$limit,$skip);

    $assistant->print_array($customers);
    $skip += $limit;

    try{

        foreach ($customers as $item){


//            /// chat head and push pull notification
//            $send_message_instance->message_title = $item['member_id'];
//            $send_message_instance->notification_title = "Due balance Notice";
//            $send_message_instance->message = $setting_instance->customer_bulk_message_templates[$template_key];
//            $send_message_instance->sender = 'support_id';
//            $send_message_instance->receiver = $item['user_id'];
//            $send_message_instance->message_category = "notify";
//            $send_message_instance->icon = $setting_instance->favicon;
//
//
//            $template_params_instance->company_name = $setting_instance->company_name;
//            $template_params_instance->total_amount = $item['total_amount'];
//            $template_params_instance->due_amount = $item['balance'];
//            $template_params_instance->user_name = $item['name'];
//
//
//            $send_message_instance->template_render_params = $template_params_instance->get_params();
//            $send_message_instance->execution();
//
//            /// mobile number text message
//            $text_message_sender_instance->template = $setting_instance->customer_bulk_message_templates[$template_key];
//            $text_message_sender_instance->company_name = $setting_instance->company_name;
//            $text_message_sender_instance->user_name = $item['name'];
//            $text_message_sender_instance->user_type = 'customer';
//            $text_message_sender_instance->mobile = $item['mobile'];
//            $text_message_sender_instance->total_amount = $item['total_amount'];
//            $text_message_sender_instance->due_amount = $item['balance'];
//            $text_message_sender_instance->issue_date = $assistant->time->text_date_time("", $assistant->time->current_time_stamp());
//            $text_message_sender_instance->send($item['mobile']);

            $customer_instance->update_notify_date($item['user_id'],$assistant->time->next_time(3,0,0,"Y-m-d",$current_time));
        }
    }catch (Exception $exception){
        $debugger->add_error($exception);
    }

    if (!$customers){
        break;
    }

}

$debugger->add_property('limit',$limit);
$debugger->add_property('current_date',$current_time);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = $template_key;
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();

if ($debugger->status){
    echo "Customer balance due notify done";
}

?>
