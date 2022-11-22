<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\SliderImage\Model;

trait SliderImageTrait{
    public $id = "";
    public $slider_id = "";
    public $image = "";
    public $caption = "";
    public $link = "";
    public $priority = "";
    public $time = "";
    public $active = "";
    public $name = "";
    public $button_text = "";
}

class SliderImage{
    use SliderImageTrait;
}
class SliderImageSchema implements \ModelInterface
{
    use SliderImageTrait;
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

class SliderImageView extends SliderImage {
    public function __construct()
    {
       $this->id = "slider_images.id";
       $this->slider_id = "slider_images.slider_id";
       $this->image = "slider_images.image";
       $this->caption = "slider_images.caption";
       $this->link = "slider_images.link";
       $this->priority = "slider_images.priority";
       $this->time = "slider_images.time";
       $this->active = "slider_images.active";
       $this->name = "slider_images.name";
       $this->button_text = "slider_images.button_text";

    }
}

class SliderImageListView extends SliderImage {
    public function __construct()
    {
        $this->id = "slider_images.id";
        $this->slider_id = "slider_images.slider_id";
        $this->image = "slider_images.image";
        $this->caption = "slider_images.caption";
        $this->link = "slider_images.link";
        $this->name = "slider_images.name";
        $this->button_text = "slider_images.button_text";
    }
}

class SliderImageDataTableView extends SliderImage {
    public function __construct()
    {
        $this->id = "slider_images.id";
        $this->slider_id = "slider_images.slider_id";
        $this->image = "slider_images.image";
        $this->caption = "slider_images.caption";
        $this->link = "slider_images.link";
        $this->priority = "slider_images.priority";
        $this->time = "slider_images.time";
        $this->active = "slider_images.active";
        $this->name = "slider_images.name";
        $this->button_text = "slider_images.button_text";

    }
}

