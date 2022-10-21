<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\DistributorStock\Model;

trait DistributorStockTrait
{
    public $id = "";
    public $item_id = "";
    public $branch_item_id = "";
    public $distributor_id = "";
    public $min = "";
    public $max = "";
    public $stock = "";

}


class DistributorStock
{
    use DistributorStockTrait;
}

class DistributorStockSchema implements \ModelInterface{
    use DistributorStockTrait;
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


class DistributorStockView extends DistributorStock{
    public function __construct()
    {
        $this->id = "distributor_stocks.id";
        $this->min = "distributor_stocks.min";
        $this->branch_item_id = "distributor_stocks.branch_item_id";
        $this->item_id = "distributor_stocks.item_id";
        $this->max = "distributor_stocks.max";
        $this->stock = "distributor_stocks.stock";
        $this->distributor_id = "distributor_stocks.distributor_id";

    }
}

class DistributorStockDetailView extends DistributorStock{

    public $name = "items.name";
    public $unit_name = "item_units.unit_name";
    public function __construct()
    {
        $this->min = "distributor_stocks.min";
        $this->branch_item_id = "distributor_stocks.branch_item_id";
        $this->item_id = "distributor_stocks.item_id";
        $this->max = "distributor_stocks.max";
        $this->stock = "distributor_stocks.stock";

    }
}






