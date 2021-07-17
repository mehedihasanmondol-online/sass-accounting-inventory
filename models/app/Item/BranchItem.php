<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:50 AM
 */

namespace App\BranchItem\Model;

trait BranchItemTrait{
    public $id = "";
    public $branch_id = "";
    public $item_id = "";
    public $branch_item_id = "";
    public $stock = "";
    public $time = "";
    public $active = "";
    public $average_rate = "";
}

class BranchItem
{
    use BranchItemTrait;
}

class BranchItemSchema implements \ModelInterface{
    use BranchItemTrait;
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

class BranchItemView {
    use BranchItemTrait;

    public function __construct()
    {
        $this->branch_item_id = "branch_items.branch_item_id";
        $this->item_id = "branch_items.item_id";
        $this->branch_id = "branch_items.branch_id";
        $this->active = "branch_items.active";
        $this->average_rate = "branch_items.average_rate";
        $this->stock = "branch_items.stock";

    }
}
class BranchItemPropertyView extends BranchItemView {
    public $increment_string = true;
}

