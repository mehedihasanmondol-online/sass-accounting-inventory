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
        $total_campaign_process = 0;
        $campaign_ids = array(0);
        $get_pending_campaigns = (new CustomerBulkMessage($assistant->crud->connection))->undelivered_campaigns();


        foreach ($get_pending_campaigns as $campaign){
            $campaign_ids[] = $campaign['id'];
        }

        foreach ($campaign_ids as $campaign_id){
            $return_data = $push_pull_instance->send_campaign_notifications($campaign_id,$limit,true);
            if (!$return_data['total_notification']){
                $total_campaign_process++;
            }
        }

        if ($total_campaign_process == count($campaign_ids)){
            break;
        }

    }catch (Exception $exception){}

}

?>
