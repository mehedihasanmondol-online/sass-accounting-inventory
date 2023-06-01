<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');

echo "Text message sender running...";
while (true){
    try{
        $message_queue = new MessageQueue();
        $message_instance = new Message($message_queue->assistant->crud->connection);
        $undelivered_queue = $message_queue->get_undelivered_queue(200);
        if ($undelivered_queue){
            foreach ($undelivered_queue as $queue){
                $result = $message_instance->sms_sender($queue['message'],$queue['mobile']);
                if (!$result['isError']){
                    $message_queue->queue_delivered($queue['id']);
                }
            }
        }
        else{
            break;
        }

    }catch (Exception $exception){}

}

?>
