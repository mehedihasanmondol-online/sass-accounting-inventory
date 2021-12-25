<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 12/25/2021
 * Time: 2:04 PM
 */

namespace App\CustomerConversation\Model;


trait CustomerConversationTrait{
    public $id = "";
    public $title = "";
    public $message = "";
    public $sender = "";
    public $receiver = "";
    public $time = "";
    public $active = "";
    public $message_category = "";
    public $seen = "";
    public $file = "";
}
class CustomerConversation{
    use CustomerConversationTrait;
}
class CustomerConversationSchema implements \ModelInterface
{
    use CustomerConversationTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class CustomerConversationView extends CustomerConversation {

    public function __construct()
    {
        $this->title = "customer_conversation.title";
        $this->time = "customer_conversation.time";
        $this->seen = "customer_conversation.seen";
        $this->file = "customer_conversation.file";
        $this->message = "customer_conversation.message";


    }
}

class CustomerConversationChatHeadListView extends CustomerConversation {
    public $system_avatar = "";
    public $avatar = "fdfdf";
    public function __construct()
    {
        $this->title = "customer_conversation.title";
        $this->time = "customer_conversation.time";
        $this->sender = "customer_conversation.sender";
        $this->avatar = "case when profiles.id is null then '".$this->system_avatar."' else profiles.image end as avatar";

    }
}

class CustomerConversationChatLastView extends CustomerConversation {
    public $system_avatar = "";
    public $avatar = "fdfdf";
    public function __construct()
    {
        $this->message = "customer_conversation.message";
        $this->seen = "customer_conversation.seen";
        $this->file = "customer_conversation.file";
        $this->time = "customer_conversation.time";
        $this->sender = "customer_conversation.sender";
        $this->avatar = "case when profiles.id is null then '".$this->system_avatar."' else profiles.image end as avatar";

    }
}

