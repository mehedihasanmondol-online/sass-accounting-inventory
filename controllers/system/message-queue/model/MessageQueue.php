<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/9/2022
 * Time: 2:02 PM
 */

namespace System\MessageQueue\Model;

trait MessageQueueTrait{
    public $id = "";
    public $receiver_id = "";
    public $message = "";
    public $time = "";
    public $expire_time = "";
    public $receiver_type = "";
    public $active = "";
    public $mobile = "";
    public $institute_id = "";
    public $freeze = "";
}

class MessageQueue{
    use MessageQueueTrait;
}

class MessageQueueSchema implements \ModelInterface
{
    use MessageQueueTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class MessageQueueView extends MessageQueue {
    public function __construct()
    {
        $this->id = "message_queue.id";
        $this->mobile = "message_queue.mobile";
        $this->message = "message_queue.message";
    }
}
