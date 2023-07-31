<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\InstituteShift\Model;

trait InstituteShiftTrait{
    public $id = "";
    public $institute_id = "";
    public $shift_id = "";
}

class InstituteShift{
    use InstituteShiftTrait;
}
class InstituteShiftSchema implements \ModelInterface
{
    use InstituteShiftTrait;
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

class InstituteShiftView extends InstituteShift {
    public $shift_name = "shifts.name as shift_name";
    public function __construct()
    {
       $this->institute_id = "institute_shifts.institute_id";
       $this->shift_id = "institute_shifts.shift_id";

    }
}
