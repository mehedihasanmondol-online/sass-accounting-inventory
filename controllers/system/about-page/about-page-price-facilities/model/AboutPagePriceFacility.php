<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 8:37 PM
 */

namespace System\AboutPagePriceFacility\Model;


trait AboutPagePriceFacilityTrait{
    public $id = "";
    public $heading = "";
    public $description = "";
    public $icon_name = "";
    public $type = "";
    public $time = "";
    public $active = "";
}

class AboutPagePriceFacility
{
    use AboutPagePriceFacilityTrait;
}

class AboutPagePriceFacilitySchema implements \ModelInterface
{
    use AboutPagePriceFacilityTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class AboutPagePriceFacilityView extends AboutPagePriceFacility {
    public function __construct()
    {
        $this->id = "about_page_price_facilities.id";
        $this->description = "about_page_price_facilities.description";
        $this->icon_name = "about_page_price_facilities.icon_name";
        $this->heading = "about_page_price_facilities.heading";
        $this->type = "about_page_price_facilities.type";
    }
}