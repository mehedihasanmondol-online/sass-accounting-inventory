<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/10/2021
 * Time: 10:50 AM
 */

namespace System\BlogComment\Model;

trait BlogCommentTrait{
    public $id = "";
    public $blog_id = "";
    public $user_id = "";
    public $comment = "";
    public $time = "";
    public $active = "";
}

class BlogComment
{
    use BlogCommentTrait;
}

class BlogCommentSchema implements \ModelInterface
{
    use BlogCommentTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class BlogCommentListView extends BlogComment {
    public $user_image = "profiles.image as user_image";
    public function __construct()
    {
        $this->id = "blog_comments.id";
        $this->time = "blog_comments.time";
        $this->comment = "blog_comments.comment";
    }
}

