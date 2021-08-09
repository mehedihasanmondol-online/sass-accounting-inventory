<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/9/2021
 * Time: 9:23 AM
 */

class BranchItemIncrement
{
    public $model;
    public $assistant;

    use \App\BranchItemIncrement\Model\BranchItemIncrementTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\BranchItemIncrement\Model\BranchItemIncrement();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("branch_item_increments",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

}