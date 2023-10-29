<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\District\Model;

trait DistrictTrait{
    public $id = "";
    public $name = "";
    public $bn_name = "";
    public $url = "";
    public $division_id = "";
}

class District{
    use DistrictTrait;
}
class districtschema implements \ModelInterface
{
    use DistrictTrait;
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

class DistrictView extends District {
    public function __construct()
    {
       $this->name = "districts.name";
       $this->id = "districts.id";
       $this->bn_name = "districts.bn_name";

    }
}

class DistrictListView extends District {
    public function __construct()
    {
        $this->name = "districts.name";
        $this->id = "districts.id";

    }
}

