<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/19/2021
 * Time: 12:07 PM
 */

class SaleChangeOutItem
{
    public $model;
    public $assistant;

    use \App\SaleChangeOutItem\Model\SaleChangeOutItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleChangeOutItem\Model\SaleChangeOutItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_delivery_change_out_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }
}