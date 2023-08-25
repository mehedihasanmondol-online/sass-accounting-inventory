<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Shift\Model;

trait ShiftTrait{
    public $id = "";
    public $name = "";
    public $time = "";
    public $active = "";
    public $with_next_day = "";
}

class Shift{
    use ShiftTrait;
}
class ShiftSchema implements \ModelInterface
{
    use ShiftTrait;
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

class ShiftView extends Shift {
    public function __construct()
    {
       $this->name = "shifts.name";
       $this->id = "shifts.id";
       $this->with_next_day = "shifts.with_next_day";

    }
}

class ShiftDataTableView extends Shift {
    public function __construct()
    {
       $this->id = "shifts.id";
       $this->name = "shifts.name";
       $this->time = "shifts.time";

    }
}
class ShiftListView extends Shift {
    public function __construct()
    {
       $this->id = "shifts.id";
       $this->name = "shifts.name";
       $this->time = "shifts.time";

    }
}

class ShiftPropertyView extends ShiftView {
    public $times = true;
}
