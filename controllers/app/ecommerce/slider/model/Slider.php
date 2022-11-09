<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Slider\Model;

trait SliderTrait{
    public $id = "";
    public $name = "";
    public $location = "";
    public $time = "";
    public $active = "";
}

class Slider{
    use SliderTrait;
}
class SliderSchema implements \ModelInterface
{
    use SliderTrait;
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

class SliderView extends Slider {
    public function __construct()
    {
       $this->id = "sliders.id";
       $this->name = "sliders.name";
       $this->location = "sliders.location";
       $this->time = "sliders.time";
       $this->active = "sliders.active";

    }
}

class SliderListView extends Slider {
    public function __construct()
    {
        $this->id = "sliders.id";
        $this->name = "sliders.name";
        $this->location = "sliders.location";
        $this->time = "sliders.time";
        $this->active = "sliders.active";

    }
}


class SliderPropertyView extends SliderView {
    public $images = true;
    public $location_name = true;


}

