<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/18/2021
 * Time: 6:46 PM
 */

class SaleReturnItem
{
    public $model;
    public $assistant;

    use \App\SaleReturnItem\Model\SaleReturnItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleReturnItem\Model\SaleReturnItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_sale_return_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }
}