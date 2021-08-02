<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 10:05 AM
 */

class Coordinator
{
    public $model;
    public $assistant;

    use \App\Coordinator\Model\CoordinatorTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\Coordinator\Model\Coordinator();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $this->assistant->crud->creator("document_coordinators",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }
}