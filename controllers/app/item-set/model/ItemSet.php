<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 10:48 AM
 */

namespace App\ItemSet\Model;


trait ItemSetTrait
{
    public $id = "";
    public $name = "";
    public $qrcode = "";
    public $time = "";
    public $active = "";

}

class ItemSet{
    use ItemSetTrait;
}

class ItemSetSchema implements \ModelInterface{
    use ItemSetTrait;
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

class ItemSetView extends ItemSet {
    public function __construct()
    {
        $this->id = "item_sets.id";
        $this->name = "item_sets.name";
        $this->qrcode = "item_sets.qrcode";
        $this->active = "item_sets.active";


    }
}

class ItemSetDataTableView extends ItemSet {
    public function __construct()
    {
        $this->name = "item_sets.name";
        $this->id = "item_sets.id";
        $this->active = "item_sets.active";
        $this->time = "item_sets.time";


    }
}

class ItemSetPropertyView extends ItemSetView {
    public $set_units = true;
    public $qrcode_blob = true;


}
