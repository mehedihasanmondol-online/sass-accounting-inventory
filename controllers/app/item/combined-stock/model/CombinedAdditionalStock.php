<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:50 AM
 */

namespace App\CombinedAdditionalStock\Model;

trait CombinedAdditionalStockTrait{
    public $id = "";
    public $combined_stock_id = "";
    public $branch_item_id = "";
    public $size_id = "";
    public $inventory_type_id = "";
    public $stock = "";
    public $stock_value = "";
    public $active = "";
    public $item_id = "";
    public $branch_id = "";
}

class CombinedAdditionalStock
{
    use CombinedAdditionalStockTrait;
}

class CombinedAdditionalStockSchema implements \ModelInterface{
    use CombinedAdditionalStockTrait;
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

class CombinedAdditionalStockView {
    use CombinedAdditionalStockTrait;
    public function __construct()
    {
        $this->branch_item_id = "combined_additional_stocks.branch_item_id";
        $this->size_id = "combined_additional_stocks.size_id";
        $this->inventory_type_id = "combined_additional_stocks.inventory_type_id";
        $this->combined_stock_id = "combined_additional_stocks.combined_stock_id";
        $this->stock = "case when stock_update.id is null then 0 else stock_update.accural_balance end as stock";

    }
}

class CombinedAdditionalStockBranchItemView {
    use CombinedAdditionalStockTrait;
    public function __construct()
    {
        $this->branch_item_id = "combined_additional_stocks.branch_item_id";
        $this->size_id = "combined_additional_stocks.size_id";
        $this->inventory_type_id = "combined_additional_stocks.inventory_type_id";
        $this->combined_stock_id = "combined_additional_stocks.combined_stock_id";
        $this->stock = "case when stock_update.id is null then 0 else stock_update.accural_balance end as stock";

    }
}

class CombinedStockInformationView {
    use CombinedAdditionalStockTrait;

    public $size = "size_tag.tag as size";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public function __construct()
    {

    }
}


