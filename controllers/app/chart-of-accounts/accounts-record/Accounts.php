<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 4:58 PM
 */

class Accounts
{
    public $model;
    public $assistant;

    use \App\Accounts\Model\AccountsTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\Accounts\Model\Accounts();
        $this->assistant = new CommonAssistant($connection);
    }



    public function create(){
        //save accounts
        $this->assistant->crud->creator("accounts",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
    }



}