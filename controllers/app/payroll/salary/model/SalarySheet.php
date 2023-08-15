<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 10:48 AM
 */

namespace App\SalarySheet\Model;


trait SalarySheetTrait
{
    public $id = "";
    public $name = "";
    public $cost = "";
    public $time = "";
    public $active = "";

}

class SalarySheet{
    use SalarySheetTrait;
}

class SalarySheetSchema implements \ModelInterface{
    use SalarySheetTrait;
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

class SalarySheetView extends SalarySheet {
    public function __construct()
    {
        $this->id = "SalarySheets.id";
        $this->name = "SalarySheets.name";
        $this->cost = "SalarySheets.cost";
        $this->active = "SalarySheets.active";


    }
}

class SalarySheetDataTableView extends SalarySheet {
    public function __construct()
    {
        $this->name = "SalarySheets.name";
        $this->id = "SalarySheets.id";
        $this->cost = "SalarySheets.cost";
        $this->active = "SalarySheets.active";
        $this->time = "SalarySheets.time";


    }
}

class SalarySheetPropertyView extends SalarySheetView {
    public $process_status_names = true;
    public $process_status_ids = true;


}
