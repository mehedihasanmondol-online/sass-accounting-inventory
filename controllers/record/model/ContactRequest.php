<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 2:02 PM
 */

namespace Record\ContactRequest\Model;

trait ContactRequestTrait{
    public $id = "";
    public $mobile = "";
    public $time = "";
    public $active = "";
}
class ContactRequest{
    use ContactRequestTrait;
}
class ContactRequestSchema
{
    use ContactRequestTrait;


    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ContactRequestView extends ContactRequest {
    public function __construct()
    {
        $this->id = "contact_requests.id";
        $this->mobile = "contact_requests.mobile";

    }
}

class ContactRequestDataTableView extends ContactRequest {
    public function __construct()
    {
        $this->id = "contact_requests.id";
        $this->active = "contact_requests.active";
        $this->mobile = "contact_requests.mobile";
        $this->time = "contact_requests.time";

    }
}
