<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\ProductSectionBlock\Model;

trait ProductSectionBlockTrait{
    public $id = "";
    public $section_id = "";
    public $name = "";
    public $block_type = "";
    public $description = "";
    public $image = "";
    public $link = "";
    public $priority = "";
    public $additional = "";
    public $start_time = "";
    public $end_time = "";
    public $time = "";
    public $active = "";
}

class ProductSectionBlock{
    use ProductSectionBlockTrait;
}
class ProductSectionBlockSchema implements \ModelInterface
{
    use ProductSectionBlockTrait;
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

class ProductSectionBlockView extends ProductSectionBlock {
    public function __construct()
    {
       $this->id = "product_section_blocks.id";
       $this->section_id = "product_section_blocks.section_id";
       $this->name = "product_section_blocks.name";
       $this->block_type = "product_section_blocks.block_type";
       $this->description = "product_section_blocks.description";
       $this->image = "product_section_blocks.image";
       $this->link = "product_section_blocks.link";
       $this->additional = "product_section_blocks.additional";
       $this->priority = "product_section_blocks.priority";
       $this->start_time = "product_section_blocks.start_time";
       $this->end_time = "product_section_blocks.end_time";
       $this->time = "product_section_blocks.time";
       $this->active = "product_section_blocks.active";

    }
}
class ProductSectionBlockDataTableView extends ProductSectionBlock {
    public function __construct()
    {
        $this->id = "product_section_blocks.id";
        $this->name = "product_section_blocks.name";
        $this->time = "product_section_blocks.time";
        $this->active = "product_section_blocks.active";
        $this->block_type = "product_section_blocks.block_type";

    }
}

class ProductSectionBlockListView extends ProductSectionBlock {
    public $item_name = "items.name as item_name";
    public $branch_name = "branches.name as branch_name";
    public $selling_price = "items.selling_price";
    public $item_image = "items.image as item_image";

    public $code = "items.code";
    public $model_number = "items.model_number";
    public $branch_item_id = "branch_items.branch_item_id";

    public $brand = "brand_tag.tag as brand";
    public $group_name = "group_tag.tag as group_name";
    public $category = "category_tag.tag as category";
    public $item_active_status = "items.active as item_active_status";

    public function __construct()
    {
        $this->id = "product_section_blocks.id";
        $this->section_id = "product_section_blocks.section_id";
        $this->name = "product_section_blocks.name";
        $this->block_type = "product_section_blocks.block_type";
        $this->description = "product_section_blocks.description";
        $this->image = "product_section_blocks.image";
        $this->link = "product_section_blocks.link";
        $this->additional = "product_section_blocks.additional";
        $this->priority = "product_section_blocks.priority";
        $this->start_time = "product_section_blocks.start_time";
        $this->end_time = "product_section_blocks.end_time";
        $this->time = "product_section_blocks.time";
        $this->active = "product_section_blocks.active";

    }
}

class ProductSectionBlockDetailView extends ProductSectionBlock {
    public $item_name = "items.name as item_name";
    public $branch_name = "branches.name as branch_name";
    public $selling_price = "items.selling_price";
    public $item_image = "items.image as item_image";
    public $block_per_line = "product_sections.block_per_line";
    public function __construct()
    {
        $this->id = "product_section_blocks.id";
        $this->section_id = "product_section_blocks.section_id";
        $this->name = "product_section_blocks.name";
        $this->block_type = "product_section_blocks.block_type";
        $this->description = "product_section_blocks.description";
        $this->image = "product_section_blocks.image";
        $this->link = "product_section_blocks.link";
        $this->additional = "product_section_blocks.additional";
        $this->priority = "product_section_blocks.priority";
        $this->start_time = "product_section_blocks.start_time";
        $this->end_time = "product_section_blocks.end_time";
        $this->time = "product_section_blocks.time";
        $this->active = "product_section_blocks.active";

    }
}


class ProductSectionBlockPropertyView extends ProductSectionBlockView {
    public $block_type_name = true;


}
