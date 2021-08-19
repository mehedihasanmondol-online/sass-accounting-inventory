<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/19/2021
 * Time: 11:59 AM
 */

class SaleChangeInItem
{
    public $model;
    public $assistant;

    use \App\SaleChangeInItem\Model\SaleChangeInItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleChangeInItem\Model\SaleChangeInItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_delivery_change_in_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

}