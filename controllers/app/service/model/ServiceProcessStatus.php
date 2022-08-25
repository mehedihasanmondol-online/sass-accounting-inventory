<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\ServiceProcessStatus\Model;

trait ServiceProcessStatusTrait
{
    public $id = "";
    public $service_id = "";
    public $status_id = "";

}


class ServiceProcessStatus
{
    use ServiceProcessStatusTrait;
}

class ServiceProcessStatusSchema implements \ModelInterface{
    use ServiceProcessStatusTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ServiceProcessStatusView {
    use ServiceProcessStatusTrait;

    public $process_status = "tags.tag as process_status";
    public function __construct()
    {
        $this->service_id = "service_process_status.service_id";
        $this->status_id = "service_process_status.status_id";

    }
}

