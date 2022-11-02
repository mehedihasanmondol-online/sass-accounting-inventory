<?php

set_time_limit(0);

require_once(__DIR__ . '/../../define.php');

$assistant = new CommonAssistant();
$limit = 500;

$debugger = new Debugger();
$push_pull_instance = new PushPullNotification($assistant->crud->connection);
$debugger->status = 1;
echo "Push notification sender running...";

while (true){
    try{
        $return_data = $push_pull_instance->send_campaign_notifications(0,$limit,true);
        if (!$return_data['total_notification']){
            break;
        }

    }catch (Exception $exception){}

}

?>
