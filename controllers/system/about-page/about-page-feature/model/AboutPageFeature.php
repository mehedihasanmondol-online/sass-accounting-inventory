<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 9:35 AM
 */

namespace System\AboutPageFeature\Model;


trait AboutPageFeatureTrait{
    public $id = "";
    public $heading = "";
    public $description = "";
    public $image = "";
    public $time = "";
    public $active = "";
}

class AboutPageFeature
{
    use AboutPageFeatureTrait;
}

class AboutPageFeatureSchema implements \ModelInterface
{
    use AboutPageFeatureTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class AboutPageFeatureView extends AboutPageFeature {
    public function __construct()
    {
        $this->id = "features.id";
        $this->description = "features.description";
        $this->image = "features.image";
        $this->heading = "features.heading";
    }
}