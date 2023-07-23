<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/10/2021
 * Time: 10:50 AM
 */

namespace System\Blog\Model;

trait BlogTrait{
    public $id = "";
    public $label = "";
    public $name = "";
    public $description = "";
    public $content = "";
    public $title = "";
    public $time = "";
    public $active = "";
}

class Blog
{
    use BlogTrait;
}

class BlogSchema implements \ModelInterface
{
    use BlogTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class BlogView extends Blog {
    public function __construct()
    {
        $this->id = "blogs.id";
        $this->description = "blogs.description";
        $this->title = "blogs.title";
        $this->label = "blogs.label";
        $this->content = "blogs.content";
        $this->name = "blogs.name";
        $this->time = "blogs.time";
        $this->active = "blogs.active";
    }
}

class BlogDataTableView extends Blog {
    public function __construct()
    {
        $this->id = "blogs.id";
        $this->title = "blogs.title";
        $this->label = "blogs.label";
        $this->name = "blogs.name";
        $this->description = "blogs.description";
        $this->time = "blogs.time";
        $this->active = "blogs.active";
    }
}

class BlogPropertyView extends BlogView {
    public $time_text = true;
}
