<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Courier\Model;

trait CourierTrait{
    public $id = "";
    public $name = "";
    public $description = "";
    public $time = "";
    public $active = "";
    public $default_courier = "";
    public $api_id = "";
    public $token = "";
    public $api_store_id = "";
    public $ecommerce = "";
}

class Courier{
    use CourierTrait;
}
class CourierSchema implements \ModelInterface
{
    use CourierTrait;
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

class CourierView extends Courier {
    public function __construct()
    {
       $this->id = "couriers.id";
       $this->name = "couriers.name";
       $this->description = "couriers.description";
       $this->time = "couriers.time";
       $this->active = "couriers.active";
       $this->default_courier = "couriers.default_courier";
       $this->token = "couriers.token";
       $this->api_id = "couriers.api_id";
       $this->api_store_id = "couriers.api_store_id";
       $this->ecommerce = "couriers.ecommerce";

    }
}

class CourierListView extends Courier {
    public function __construct()
    {
        $this->id = "couriers.id";
        $this->name = "couriers.name";
        $this->description = "couriers.description";
        $this->time = "couriers.time";
        $this->active = "couriers.active";
        $this->default_courier = "couriers.default_courier";

    }
}


class CourierPropertyView extends CourierView {
    public $areas = true;


}

