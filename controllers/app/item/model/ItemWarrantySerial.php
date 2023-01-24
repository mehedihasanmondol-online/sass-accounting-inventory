<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\ItemWarrantySerial\Model;

trait ItemWarrantySerialTrait
{
    public $id = "";
    public $warranty_serial = "";
    public $warranty_expire = "";
    public $time = "";
    public $warranty_day = "";

}


class ItemWarrantySerial
{
    use ItemWarrantySerialTrait;
}

class ItemWarrantySerialSchema implements \ModelInterface{
    use ItemWarrantySerialTrait;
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

class ItemWarrantySerialView extends ItemWarrantySerial{

    public function __construct()
    {
        $this->warranty_expire = "item_warranty_serials.warranty_expire";
        $this->warranty_day = "item_warranty_serials.warranty_day";
        $this->warranty_serial = "item_warranty_serials.warranty_serial";
        $this->id = "item_warranty_serials.id";
        $this->time = "item_warranty_serials.time";

    }
}


