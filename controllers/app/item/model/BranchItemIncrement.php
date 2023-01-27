<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/9/2021
 * Time: 9:12 AM
 */

namespace App\BranchItemIncrement\Model;

use App\Item\Model\Item;

trait BranchItemIncrementTrait{
    public $id = "";
    public $branch_item_id = "";
    public $quantity = "";
    public $unit_id = "";
    public $flat_quantity = "";
    public $time = "";
    public $rate = "";
    public $document_id = "";
    public $branch_item_size_id = "";
    public $branch_item_inventory_type_id = "";
    public $combined_stock_id = "";
    public $batch = "";
    public $expire_date = "";
    public $warranty_serial = ""; /// for warranty feature
    public $warranty_day = ""; /// for warranty feature
}

class BranchItemIncrement
{
    use BranchItemIncrementTrait;
}

class BranchItemIncrementSchema implements \ModelInterface{
    use BranchItemIncrementTrait;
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

class BranchItemIncrementView {
    use BranchItemIncrementTrait;

    public function __construct()
    {
        $this->quantity = "branch_item_increments.quantity";
        $this->rate = "branch_item_increments.rate";
        $this->time = "branch_item_increments.time";

    }
}

class BranchItemIncrementMigrationView {
    use BranchItemIncrementTrait;

    public function __construct()
    {
        $this->branch_item_id = "branch_item_increments.branch_item_id";
        $this->unit_id = "branch_item_increments.unit_id";
        $this->flat_quantity = "branch_item_increments.flat_quantity";
        $this->quantity = "branch_item_increments.quantity";
        $this->rate = "branch_item_increments.rate";
        $this->branch_item_size_id = "branch_item_increments.branch_item_size_id";
        $this->branch_item_inventory_type_id = "branch_item_increments.branch_item_inventory_type_id";
        $this->document_id = "branch_item_increments.document_id";

    }
}


class ItemStockValueView extends Item {
    public $unit_name = "default_unit_info.unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";

    public $quantity = "branch_item_increments.quantity";
    public $rate = "branch_item_increments.rate";
    public $time = "branch_item_increments.time";
    public $id = "branch_item_increments.id";

    public $batch_name = "item_batches.batch as batch_name";
    public $creator_name = "profiles.name as creator_name";

    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code as item_code";
        $this->model_number = "items.model_number";
        $this->style = "items.style";
    }
}


class ItemSizeStockValueView extends Item{
    public $unit_name = "default_unit_info.unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";
    public $total_assigned = "count(branch_items.id) as total_assigned";
    public $size = "size_tag.tag as size";
    public $batch_name = "item_batches.batch as batch_name";

    public $quantity = "branch_item_increments.quantity";
    public $rate = "branch_item_increments.rate";
    public $time = "branch_item_increments.time";
    public $id = "branch_item_increments.id";

    public $creator_name = "profiles.name as creator_name";

    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code as item_code";
        $this->model_number = "items.model_number";
        $this->style = "items.style";
    }
}

class ItemInventoryTypeStockValueView extends Item{
    public $unit_name = "default_unit_info.unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";

    public $quantity = "branch_item_increments.quantity";
    public $rate = "branch_item_increments.rate";
    public $time = "branch_item_increments.time";
    public $id = "branch_item_increments.id";

    public $batch_name = "item_batches.batch as batch_name";
    public $creator_name = "profiles.name as creator_name";
    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code as item_code";
        $this->model_number = "items.model_number";
        $this->style = "items.style";
    }
}

class ItemSizeAndInventoryTypeStockValueView extends Item{
    public $unit_name = "default_unit_info.unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";

    public $quantity = "branch_item_increments.quantity";
    public $rate = "branch_item_increments.rate";
    public $time = "branch_item_increments.time";
    public $id = "branch_item_increments.id";

    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $size = "size_tag.tag as size";
    public $batch_name = "item_batches.batch as batch_name";
    public $creator_name = "profiles.name as creator_name";

    public function __construct()
    {
        $this->item_id = "items.item_id";
        $this->name = "items.name";
        $this->code = "items.code as item_code";
        $this->model_number = "items.model_number";
        $this->style = "items.style";
    }
}
