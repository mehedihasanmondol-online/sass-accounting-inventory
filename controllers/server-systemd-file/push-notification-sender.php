<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();
$limit = 500;

$debugger = new Debugger();
$push_pull_instance = new PushPullNotification($assistant->crud->connection);

echo "Push notification sender running...";
while (true){
    try{
        $push_pull_instance->send_campaign_notifications(0,$limit);

    }catch (Exception $exception){}

}

?>
