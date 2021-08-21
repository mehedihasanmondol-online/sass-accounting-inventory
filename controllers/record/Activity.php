<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:41 PM
 */
/** activity icon will based on id type name   **/
class Activity
{
    public $model;
    public $assistant;

    use \Record\Activity\Model\ActivityTrait;


    public function __construct($connection = null)
    {

        $this->model = new Record\Activity\Model\Activity();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("activities",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

}