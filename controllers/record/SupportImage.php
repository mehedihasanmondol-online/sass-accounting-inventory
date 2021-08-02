<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:02 PM
 */

class SupportImage
{
    public $model;
    public $assistant;

    use \Record\SupportImage\Model\SupportImageTrait;

    public function __construct($connection=null)
    {
        $this->model = new Record\SupportImage\Model\SupportImage();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $this->assistant->crud->creator("support_images",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }
}