<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/10/2022
 * Time: 12:29 PM
 */

class SendCustomerMessageAndNotification
{

    public $assistant;

    public $message = "";
    public $title = "";
    public $sender = "";
    public $receiver = "";
    public $message_category = "";

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function create_pair(){
        $pair_instance = new CustomerConversationPair($this->assistant->crud->connection);
        $pair_instance->title = $this->title;
        
        $pair_instance->owner = $this->sender;
        $pair_instance->peer = $this->receiver;
        $pair_instance->create();

        $pair_instance->owner = $this->receiver;
        $pair_instance->peer = $this->sender;
        $pair_instance->create();
    }

    public function send_message(){
        $_REQUEST['message'] = $this->message;
        $_REQUEST['sender'] = $this->sender;
        $_REQUEST['receiver'] = $this->receiver;
        $_REQUEST['message_category'] = $this->message_category;
        return (new CustomerConversation($this->assistant->crud->connection))->add(false);
    }
}