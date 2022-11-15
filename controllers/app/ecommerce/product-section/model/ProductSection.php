<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\ProductSection\Model;

trait ProductSectionTrait{
    public $id = "";
    public $name = "";
    public $layout_type = "";
    public $block_per_line = "";
    public $priority = "";
    public $time = "";
    public $active = "";
    public $small_device_width = "";
    public $medium_device_width = "";
    public $large_device_width = "";
}

class ProductSection{
    use ProductSectionTrait;
}
class Product_sectionschema implements \ModelInterface
{
    use ProductSectionTrait;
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

class ProductSectionView extends ProductSection {
    public function __construct()
    {
       $this->id = "product_sections.id";
       $this->name = "product_sections.name";
       $this->layout_type = "product_sections.layout_type";
       $this->priority = "product_sections.priority";
       $this->block_per_line = "product_sections.block_per_line";
       $this->time = "product_sections.time";
       $this->active = "product_sections.active";
       $this->small_device_width = "product_sections.small_device_width";
       $this->medium_device_width = "product_sections.medium_device_width";
       $this->large_device_width = "product_sections.large_device_width";

    }
}

class ProductSectionListView extends ProductSection {
    public function __construct()
    {
        $this->id = "product_sections.id";
        $this->name = "product_sections.name";
        $this->layout_type = "product_sections.layout_type";
        $this->priority = "product_sections.priority";
        $this->block_per_line = "product_sections.block_per_line";
        $this->time = "product_sections.time";
        $this->active = "product_sections.active";
        $this->small_device_width = "product_sections.small_device_width";
        $this->medium_device_width = "product_sections.medium_device_width";
        $this->large_device_width = "product_sections.large_device_width";

    }
}


class ProductSectionPropertyView extends ProductSectionView {
    public $blocks = true;
    public $layout_type_name = true;


}

