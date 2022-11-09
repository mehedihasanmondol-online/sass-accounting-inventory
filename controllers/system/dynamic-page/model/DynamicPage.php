<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/10/2021
 * Time: 10:50 AM
 */

namespace System\DynamicPage\Model;

trait DynamicPageTrait{
    public $id = "";
    public $label = "";
    public $name = "";
    public $description = "";
    public $content = "";
    public $title = "";
    public $time = "";
    public $active = "";
}

class DynamicPage
{
    use DynamicPageTrait;
}

class DynamicPageSchema implements \ModelInterface
{
    use DynamicPageTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class DynamicPageView extends DynamicPage {
    public function __construct()
    {
        $this->id = "dynamic_pages.id";
        $this->description = "dynamic_pages.description";
        $this->title = "dynamic_pages.title";
        $this->label = "dynamic_pages.label";
        $this->content = "dynamic_pages.content";
        $this->name = "dynamic_pages.name";
        $this->time = "dynamic_pages.time";
        $this->active = "dynamic_pages.active";
    }
}

class DynamicPageDataTableView extends DynamicPage {
    public function __construct()
    {
        $this->id = "dynamic_pages.id";
        $this->title = "dynamic_pages.title";
        $this->label = "dynamic_pages.label";
        $this->name = "dynamic_pages.name";
        $this->description = "dynamic_pages.description";
        $this->time = "dynamic_pages.time";
        $this->active = "dynamic_pages.active";
    }
}

class DynamicPagePropertyView extends DynamicPageView {
    public $time_text = true;
}
