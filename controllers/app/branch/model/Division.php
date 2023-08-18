<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Division\Model;

trait DivisionTrait{
    public $id = "";
    public $name = "";
    public $bn_name = "";
    public $url = "";
}

class Division{
    use DivisionTrait;
}
class DivisionSchema implements \ModelInterface
{
    use DivisionTrait;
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

class DivisionView extends Division {
    public function __construct()
    {
       $this->name = "divisions.name";
       $this->id = "divisions.id";
       $this->bn_name = "divisions.bn_name";

    }
}

class DivisionListView extends Division {
    public function __construct()
    {
        $this->name = "divisions.name";
        $this->id = "divisions.id";

    }
}

