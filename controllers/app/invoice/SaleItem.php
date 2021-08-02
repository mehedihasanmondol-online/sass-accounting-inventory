<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:23 PM
 */

class SaleItem
{
    public $model;
    public $assistant;

    use \App\SaleItem\Model\SaleItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleItem\Model\SaleItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_sale_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

}