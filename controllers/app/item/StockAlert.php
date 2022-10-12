<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class StockAlert
{
    public $model;
    public $assistant;

    use \App\StockAlert\Model\StockAlertTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\StockAlert\Model\StockAlert();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_stock_alerts($item_id){
        $columns = $this->assistant->crud->columns_by_model(new App\StockAlert\Model\StockAlertView());
        $sql = "left join branch_items on branch_items.branch_item_id = item_stock_alerts.branch_item_id 
        where item_stock_alerts.item_id = :item_id ";
        $data = array(
            ":item_id" => $item_id,
        );
        $result = $this->assistant->crud->retriever("item_stock_alerts",$columns,$sql,$data,true);

        return $result;
    }

    public function delete_stock_alerts($item_id){
        return $this->assistant->crud->deleter("item_stock_alerts","where item_id = :item_id",array(
            ":item_id" => $item_id
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("item_stock_alerts",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }


}