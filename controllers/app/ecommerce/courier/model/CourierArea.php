<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\CourierArea\Model;

trait CourierAreaTrait{
    public $id = "";
    public $courier_id = "";
    public $area_id = "";
    public $rule_id = "";
    public $time = "";
    public $active = "";
    public $api_id = "";
}

class CourierArea{
    use CourierAreaTrait;
}
class CourierAreaSchema implements \ModelInterface
{
    use CourierAreaTrait;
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

class CourierAreaView extends CourierArea {
    public function __construct()
    {
       $this->id = "courier_areas.id";
       $this->rule_id = "courier_areas.rule_id";
       $this->area_id = "courier_areas.area_id";
       $this->time = "courier_areas.time";
       $this->active = "courier_areas.active";
       $this->api_id = "courier_areas.api_id";

    }
}

class CourierAreaListView extends CourierArea {
    public $area_name = "area_tag.tag as area_name";
    public $rule_name = "courier_pricing_rules.name as rule_name";
    public function __construct()
    {
        $this->id = "courier_areas.id";
        $this->rule_id = "courier_areas.rule_id";
        $this->area_id = "courier_areas.area_id";
        $this->time = "courier_areas.time";
        $this->active = "courier_areas.active";
        $this->api_id = "courier_areas.api_id";

    }
}

class CourierAreaDetailView extends CourierArea {
    public $area_name = "area_tag.tag as area_name";
    public $rule_name = "courier_pricing_rules.name as rule_name";
    public function __construct()
    {
        $this->id = "courier_areas.id";
        $this->rule_id = "courier_areas.rule_id";
        $this->area_id = "courier_areas.area_id";
        $this->time = "courier_areas.time";
        $this->active = "courier_areas.active";
        $this->api_id = "courier_areas.api_id";
        $this->courier_id = "courier_areas.courier_id";

    }
}

