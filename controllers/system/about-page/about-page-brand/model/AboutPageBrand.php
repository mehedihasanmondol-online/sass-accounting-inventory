<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 12:44 PM
 */

namespace System\AboutPageBrand\Model;

trait AboutPageBrandTrait{
    public $id = "";
    public $heading = "";
    public $description = "";
    public $image = "";
    public $link = "";
    public $time = "";
    public $active = "";
    public $priority = "";
}

class AboutPageBrand
{
    use AboutPageBrandTrait;
}

class AboutPageBrandSchema implements \ModelInterface
{
    use AboutPageBrandTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class AboutPageBrandView extends AboutPageBrand {
    public function __construct()
    {
        $this->id = "about_page_brands.id";
        $this->description = "about_page_brands.description";
        $this->image = "about_page_brands.image";
        $this->link = "about_page_brands.link";
        $this->heading = "about_page_brands.heading";
        $this->priority = "about_page_brands.priority";
    }
}