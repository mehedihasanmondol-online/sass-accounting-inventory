<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\ItemBatch\Model;

trait ItemBatchTrait
{
    public $id = "";
    public $batch = "";
    public $time = "";

}


class ItemBatch
{
    use ItemBatchTrait;
}

class ItemBatchSchema implements \ModelInterface{
    use ItemBatchTrait;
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

class ItemBatchView extends ItemBatch{

    public function __construct()
    {
        $this->batch = "item_batches.batch";
        $this->id = "item_batches.id";
        $this->time = "item_batches.time";

    }
}


