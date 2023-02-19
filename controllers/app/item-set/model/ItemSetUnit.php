<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\ItemSetUnit\Model;

trait ItemSetUnitTrait
{
    public $id = "";
    public $item_set_id = "";
    public $branch_item_id = "";
    public $quantity = "";
    public $rate = "";

}


class ItemSetUnit
{
    use ItemSetUnitTrait;
}

class ItemSetUnitSchema implements \ModelInterface{
    use ItemSetUnitTrait;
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

class ItemSetUnitView {
    use ItemSetUnitTrait;
    public function __construct()
    {
        $this->item_set_id = "item_set_units.item_set_id";
        $this->branch_item_id = "item_set_units.branch_item_id";
        $this->quantity = "item_set_units.quantity";
        $this->rate = "item_set_units.rate";

    }
}

class ItemSetUnitPropertyView {
    use ItemSetUnitTrait;
    public $item_name = "items.name as item_name";
    public function __construct()
    {
        $this->item_set_id = "item_set_units.item_set_id";
        $this->branch_item_id = "item_set_units.branch_item_id";
        $this->quantity = "item_set_units.quantity";
        $this->rate = "item_set_units.rate";

    }
}


