<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/9/2022
 * Time: 2:06 PM
 */


class MessageQueue
{
    public $model;
    public $assistant;

    use \System\MessageQueue\Model\MessageQueueTrait;

    public $assigned = 0;

    public $subscription_array = array();
    public function __construct($connection = null)
    {

        $this->model = new System\MessageQueue\Model\MessageQueue();
        $this->assistant = new CommonAssistant($connection);

    }



    public function get_undelivered_queue($limit = 100){
        $columns = $this->assistant->crud->columns_by_model(new System\MessageQueue\Model\MessageQueueView());
        $sql = "
        where active = :active and freeze = :not_freeze and expire_time >= :current_time limit $limit ";

        $data = $this->assistant->crud->retriever("message_queue",$columns,$sql,array(
            ":active" => 0,
            ":not_freeze" => 0,
            ":current_time" => $this->assistant->time->current_time_stamp(),
        ),true);
        foreach ($data as $index => $item){
            $data[$index]['mobile'] = $this->assistant->number->accurate_mobile_number($item['mobile']);
            $this->queue_freeze($item['id']);
        }


        return $data;
    }

    public function create(){
        $this->time = $this->assistant->time->current_time_stamp();

        $this->active = 0;
        return $this->assistant->crud->creator("message_queue",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function queue_freeze($id,$status=1){
        return $this->assistant->crud->modifier("message_queue","where id = :id",array(
            "updates" => array(
                "freeze" => $status
            ),
            "condition_data" => array(
                ":id" => $id
            )
        ));

    }
    public function queue_delivered($id){
        return $this->assistant->crud->modifier("message_queue","where id = :id",array(
            "updates" => array(
                "freeze" => 0,
                "active" => 1
            ),
            "condition_data" => array(
                ":id" => $id
            )
        ));

    }


}