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
    public $category_id = "";
    public $tags = "";
    public $image = "";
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
    public $category_name = "case when category_tag.id is null then 'Uncategorized' else category_tag.tag end as category_name";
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
        $this->category_id = "blogs.category_id";
        $this->tags = "blogs.tags";
        $this->image = "blogs.image";
    }
}

class BlogDataTableView extends Blog {
    public $category = "category_tag.tag as category";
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

class BlogListView extends Blog {
    public $total_comment = "(
        select count(id) as total_comment from blog_comments 
        where blog_comments.blog_id = blogs.id and blog_comments.active = '1' group by blog_comments.blog_id 
    ) as total_comment";
    public function __construct()
    {
        $this->id = "blogs.id";
        $this->title = "blogs.title";
        $this->label = "blogs.label";
        $this->description = "blogs.description";
        $this->time = "blogs.time";
        $this->image = "blogs.image";
    }
}

class BlogCountingCategoryView extends Blog {
    public $category = "category_tag.tag as category";
    public $total_blog = "count(blogs.id) as total_blog";
}

class BlogRecentView extends Blog {
    public function __construct()
    {
        $this->id = "blogs.id";
        $this->title = "blogs.title";
        $this->label = "blogs.label";
        $this->time = "blogs.time";
    }
}

class BlogPropertyView extends BlogView {
    public $time_text = true;
    public $category_name = true;
}
