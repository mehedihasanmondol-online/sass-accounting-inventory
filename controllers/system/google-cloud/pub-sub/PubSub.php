<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 8/31/2022
 * Time: 11:06 AM
 */

use Google\Cloud\PubSub\PubSubClient;

class PubSub{
    # Your Google Cloud Platform project ID
    public $projectId = 'storied-glazing-340216';
    public $pubsub;
    public $push_pull_topic;
//    public $keyfile = 'storied-glazing-340216-e488516ed2d8.json';
    public $keyfile = 'storied-glazing-340216-44e94b608cb4.json';
    public function __construct()
    {
        # Instantiates a client
        $this->pubsub= new PubSubClient([
            'projectId' => $this->projectId,
            'keyFilePath' => $this->keyfile,
        ]);

        # Creates the new topic
        $this->push_pull_topic = $this->pubsub->topic('push-pull-topic');


    }

    public function subscribe($user_id,$end_point_url){
        if ($this->push_pull_topic->subscription($user_id)->exists()){
            $subscription = $this->push_pull_topic->subscription($user_id);
            $subscription->modifyPushConfig(array(
                'pushEndpoint' => $end_point_url
            ));
            return true;

        }
        else{
            return $this->push_pull_topic->subscribe($user_id,array(
                'pushConfig' => array(
                    'pushEndpoint' => $end_point_url
                )
            ));
        }

    }
//
//    public function publish_push_pull_message(){
//        $this->push_pull_topic->publish()
//    }




}

