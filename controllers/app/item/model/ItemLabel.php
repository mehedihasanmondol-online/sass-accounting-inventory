<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\ItemLabel\Model;

trait ItemLabelTrait
{
    public $id = "";
    public $label = "";
    public $warranty_expire = "";
    public $time = "";

}


class ItemLabel
{
    use ItemLabelTrait;
}

class ItemLabelSchema implements \ModelInterface{
    use ItemLabelTrait;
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

class ItemLabelView extends ItemLabel{

    public function __construct()
    {
        $this->warranty_expire = "item_labels.warranty_expire";
        $this->label = "item_labels.label";
        $this->id = "item_labels.id";
        $this->time = "item_labels.time";

    }
}


