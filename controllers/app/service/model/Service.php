<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 10:48 AM
 */

namespace App\Service\Model;


trait ServiceTrait
{
    public $id = "";
    public $name = "";
    public $cost = "";
    public $time = "";
    public $active = "";

}

class Service{
    use ServiceTrait;
}

class ServiceSchema implements \ModelInterface{
    use ServiceTrait;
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

class ServiceView extends Service {
    public function __construct()
    {
        $this->id = "services.id";
        $this->name = "services.name";
        $this->cost = "services.cost";
        $this->active = "services.active";


    }
}

class ServiceDataTableView extends Service {
    public function __construct()
    {
        $this->name = "services.name";
        $this->id = "services.id";
        $this->cost = "services.cost";
        $this->active = "services.active";
        $this->time = "services.time";


    }
}

class ServicePropertyView extends ServiceView {
    public $process_status_names = true;
    public $process_status_ids = true;


}
