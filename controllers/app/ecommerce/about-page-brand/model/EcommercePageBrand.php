<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 12:44 PM
 */

namespace System\EcommercePageBrand\Model;

trait EcommercePageBrandTrait{
    public $id = "";
    public $heading = "";
    public $description = "";
    public $image = "";
    public $link = "";
    public $time = "";
    public $active = "";
    public $priority = "";
}

class EcommercePageBrand
{
    use EcommercePageBrandTrait;
}

class EcommercePageBrandSchema implements \ModelInterface
{
    use EcommercePageBrandTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class EcommercePageBrandView extends EcommercePageBrand {
    public function __construct()
    {
        $this->id = "ecommerce_page_brands.id";
        $this->description = "ecommerce_page_brands.description";
        $this->image = "ecommerce_page_brands.image";
        $this->link = "ecommerce_page_brands.link";
        $this->heading = "ecommerce_page_brands.heading";
        $this->priority = "ecommerce_page_brands.priority";
    }
}