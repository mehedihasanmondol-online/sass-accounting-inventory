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
$item_instance = new Item($assistant->crud->connection);
$setting_instance->update_customer_bulk_message_template_property();
$setting_instance->update_property();
$setting_instance->update_item_additional_fields_property();
$send_message_instance = new SendCustomerMessageAndNotification($assistant->crud->connection);

$template_params_instance = new SystemNotificationTemplateParams();

$text_message_sender_instance = new TextMessageSender($assistant->crud->connection);
$template_key = "stock_expire_notification";

if (!$setting_instance->customer_bulk_promotion_switches[$template_key]){
    $debugger->add_message("Stock expire notification switch off");
    $debugger->status = 1;
    return $debugger;
}
if (!$setting_instance->item_additional_fields['batch']['active']){
    $debugger->add_message("Batch  off");
    $debugger->status = 1;
    return $debugger;
}

$skip = 0;

$estimate_expire_date = $assistant->time->next_time(60,0,0,"Y-m-d",$assistant->time->current_time_stamp());
while (true){
    $items = $item_instance->items_with_stock_value(array(
        "active_status" => 1,
        "amount_type" => 'without_zero',
        "estimate_expire_date" => $estimate_expire_date,
    ),$limit,$skip)->data;


    $skip += $limit;

    try{
        foreach ($items as $item){

            $item_name = $item['name'];
            if ($setting_instance->item_additional_fields['size']['active']){
                $item_name .= " - ". $item['size'];
            }
            if ($setting_instance->item_additional_fields['inventory_type']['active']){
                $item_name .= " - ". $item['inventory_type'];
            }
            if ($setting_instance->item_additional_fields['brand']['active']){
                $item_name .= " - ". $item['brand_name'];
            }
            if ($setting_instance->item_additional_fields['model_number']['active']){
                $item_name .= " - ". $item['model_number'];
            }
            if ($setting_instance->item_additional_fields['style']['active']){
                $item_name .= " - ". $item['style'];
            }

            if ($setting_instance->item_additional_fields['category']['active']){
                $item_name .= " - ". $item['category_name'];
            }
            if ($setting_instance->item_additional_fields['group']['active']){
                $item_name .= " - ". $item['group_name'];
            }

            /// mobile number text message
            $text_message_sender_instance->template = $setting_instance->customer_bulk_message_templates[$template_key];
            $text_message_sender_instance->company_name = $setting_instance->company_name;
            $text_message_sender_instance->item_name = $item_name;
            $text_message_sender_instance->user_type = 'item';
            $text_message_sender_instance->mobile = $setting_instance->phone;
            $text_message_sender_instance->total_amount = $item['total_stock'];
            $text_message_sender_instance->due_amount = 0;
            $text_message_sender_instance->expire_date = $item['expire_date'];
            $text_message_sender_instance->issue_date = $assistant->time->text_date_time("", $assistant->time->current_time_stamp());
            $text_message_sender_instance->send($setting_instance->phone);

        }
    }catch (Exception $exception){
        $debugger->add_error($exception);
    }

    if (!$items){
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
    echo "Stock expire notify done";
}

?>
