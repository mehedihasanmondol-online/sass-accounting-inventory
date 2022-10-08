<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 12/25/2021
 * Time: 2:04 PM
 */

namespace App\CustomerConversationPair\Model;


trait CustomerConversationPairTrait{
    public $id = "";
    public $title = "";
    public $owner = "";
    public $peer = "";
    public $time = "";
    public $last_time = "";
    public $active = "";
}

class CustomerConversationPair{
    use CustomerConversationPairTrait;
}
class CustomerConversationPairSchema implements \ModelInterface
{
    use CustomerConversationPairTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class CustomerConversationPairView extends CustomerConversationPair {

    public function __construct()
    {
        $this->title = "customer_conversation_pairs.title";
        $this->last_time = "customer_conversation_pairs.last_time";
        $this->peer= "customer_conversation_pairs.peer";
        $this->owner= "customer_conversation_pairs.owner";
        $this->active= "customer_conversation_pairs.active";

    }
}

class CustomerConversationPairChatHeadListView extends CustomerConversationPair {
    public $avatar = "static/app/assets/img/default/support.png";
    public function __construct()
    {
        $this->peer = "customer_conversation_pair.peer";
        $this->title = "customer_conversation_pair.title";
        $this->last_time = "customer_conversation_pair.last_time";
        $this->avatar = "case when profiles.id is null then '".$this->avatar."' else profiles.image end as avatar";

    }
}


class CustomerConversationChatHeadListView extends CustomerConversationPair {
    public $avatar = "";
    public $box_type = "'customer' as box_type";
    public $pair = "1 as pair";
    public $online = "case when user_location_activity.id is null then 0 else 1 end as online";

    public function __construct()
    {
        $this->title = "customer_conversation_pairs.title";
        $this->last_time = "customer_conversation_pairs.last_time";
        $this->peer = "customer_conversation_pairs.peer";

        $this->avatar = "
        case 
        when customer_conversation_pairs.peer = '".(new \CustomerConversationProperties())->default_support_id."' then '".(new \FileAction())->default_image('support')."' 
        when profiles.id is null  then '".(new \FileAction())->default_image('notification')."'
         else profiles.image
        
         end as avatar";


    }
}

class SupportConversationChatHeadListView extends CustomerConversationPair {
    public $avatar = "static/app/assets/img/default/notification.png";
    public $customer_time = "customers.time as customer_time";
    public $flag = "profiles.name as flag";
    public $box_type = "'admin' as box_type";
    public $pair = "case when customer_conversation_pairs.id is null then 0 else 1 end as pair";
    public $online = "0 as online";
    public function __construct()
    {
        $this->title = "customer_conversation_pairs.title";
        $this->last_time = "customer_conversation_pairs.last_time";
        $this->avatar = "profiles.image as avatar";
        $this->peer = "customers.user_id as peer";

    }
}
