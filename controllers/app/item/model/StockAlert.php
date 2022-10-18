<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\StockAlert\Model;

trait StockAlertTrait
{
    public $id = "";
    public $branch_item_id = "";
    public $item_id = "";
    public $min = "";
    public $max = "";

}


class StockAlert
{
    use StockAlertTrait;
}

class StockAlertSchema implements \ModelInterface{
    use StockAlertTrait;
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

class StockAlertView extends StockAlert{

    public $branch_id = "branch_items.branch_id";
    public function __construct()
    {
        $this->min = "item_stock_alerts.min";
        $this->branch_item_id = "item_stock_alerts.branch_item_id";
        $this->max = "item_stock_alerts.max";

    }
}





