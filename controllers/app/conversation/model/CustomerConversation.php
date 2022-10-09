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
    public $reference = "";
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
class CustomerConversationSeenView extends CustomerConversation {

    public function __construct()
    {
        $this->title = "customer_conversation.title";
        $this->sender = "customer_conversation.sender";


    }
}



class CustomerConversationChatLastView extends CustomerConversation {

    public $avatar = "";
    public function __construct()
    {
        $this->id = "customer_conversation.id";
        $this->message = "customer_conversation.message";
        $this->seen = "customer_conversation.seen";
        $this->file = "customer_conversation.file";
        $this->time = "customer_conversation.time";
        $this->sender = "customer_conversation.sender";
        $this->receiver = "customer_conversation.receiver";
        $this->avatar = "
        case 
        when reference_profile.id > 0 then reference_profile.image 
        when customer_conversation.sender = '".(new \CustomerConversationProperties())->default_support_id."' then '".(new \FileAction())->default_image('support')."' 
        when profiles.id is null  then '".(new \FileAction())->default_image('notification')."'
         else profiles.image 
        
         end as avatar";

    }
}

class CustomerConversationNewMessageView extends CustomerConversation {

    public $peer_name = "profiles.name as peer_name";
    public $avatar = "";
    public $total = "count(customer_conversation.id) as total";
    public function __construct()
    {
        $this->id = "customer_conversation.id";
        $this->message = "customer_conversation.message";
        $this->title = "customer_conversation.title";
        $this->file = "customer_conversation.file";
        $this->time = "customer_conversation.time";
        $this->sender = "customer_conversation.sender";
        $this->receiver = "customer_conversation.receiver";
        $this->avatar = "
        case 
        when customer_conversation.sender = '".(new \CustomerConversationProperties())->default_support_id."' then '".(new \FileAction())->default_image('support')."' 
        when profiles.id is null  then '".(new \FileAction())->default_image('notification')."'
         else profiles.image
        
         end as avatar";
    }
}

