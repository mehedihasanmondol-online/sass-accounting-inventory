<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/7/2021
 * Time: 10:35 AM
 */

namespace System\AboutPageVideo\Model;

trait AboutPageVideoTrait{
    public $id = "";
    public $source_key = "";
    public $category = "";
    public $title = "";
    public $time = "";
    public $active = "";
}

class AboutPageVideo
{
    use AboutPageVideoTrait;
}

class AboutPageVideoSchema implements \ModelInterface
{
    use AboutPageVideoTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class AboutPageVideoView extends AboutPageVideo {
    public function __construct()
    {
        $this->id = "about_page_videos.id";
        $this->source_key = "about_page_videos.source_key";
        $this->category = "about_page_videos.category";
        $this->title = "about_page_videos.title";
    }
}