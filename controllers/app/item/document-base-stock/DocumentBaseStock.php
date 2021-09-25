<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/25/2021
 * Time: 10:59 AM
 */

class DocumentBaseStock
{
    public $model;
    public $assistant;

    use \App\DocumentBaseStock\Model\DocumentBaseStockTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\DocumentBaseStock\Model\DocumentBaseStock();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        //save
        $this->assistant->crud->creator("document_base_stocks",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }
}