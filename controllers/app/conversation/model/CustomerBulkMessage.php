<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 12/25/2021
 * Time: 2:04 PM
 */

namespace App\CustomerBulkMessage\Model;


trait CustomerBulkMessageTrait{
    public $id = "";
    public $title = "";
    public $sender = "";
    public $time = "";
    public $active = "";
    public $total_customer = "";
    public $message = "";
}

class CustomerBulkMessage{
    use CustomerBulkMessageTrait;
}
class CustomerBulkMessageSchema implements \ModelInterface
{
    use CustomerBulkMessageTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class CustomerBulkMessageView extends CustomerBulkMessage {

    public function __construct()
    {
        $this->title = "customer_conversation_pair.title";
        $this->last_time = "customer_conversation_pair.last_time";
        $this->peer= "customer_conversation_pair.peer";

    }
}

class CustomerBulkMessageChatHeadListView extends CustomerBulkMessage {
    public $system_avatar = "";
    public $avatar = "fdfdf";
    public function __construct()
    {
        $this->peer = "customer_conversation_pair.peer";
        $this->title = "customer_conversation_pair.title";
        $this->last_time = "customer_conversation_pair.last_time";
        $this->avatar = "case when profiles.id is null then '".$this->system_avatar."' else profiles.image end as avatar";

    }
}

