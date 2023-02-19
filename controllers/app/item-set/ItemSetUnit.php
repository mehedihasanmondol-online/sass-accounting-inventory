<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class ItemSetUnit
{
    public $model;
    public $assistant;

    use \App\ItemSetUnit\Model\ItemSetUnitTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\ItemSetUnit\Model\ItemSetUnit();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_item_set_units_list($item_set_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemSetUnit\Model\ItemSetUnitPropertyView());
        $sql = "left join branch_items on branch_items.branch_item_id = item_set_units.branch_item_id
        left join items on items.item_id = branch_items.item_id 
        where item_set_units.item_set_id = :item_set_id and branch_items.active = :active ";
        $data = array(
            ":active" => 1,
            ":item_set_id" => $item_set_id,
        );
        $result = $this->assistant->crud->retriever("item_set_units",$columns,$sql,$data,true);

        return $result;
    }

    public function get_multiple_item_set_units($item_set_ids){
        if (gettype($item_set_ids) != 'array'){
            $item_set_ids = explode(",",$item_set_ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($item_set_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\ItemSetUnit\Model\ItemSetUnitPropertyView());
        $sql = "left join branch_items on branch_items.branch_item_id = item_set_units.branch_item_id
        left join items on items.item_id = branch_items.item_id 
        where item_set_units.item_set_id in($join_ids) and branch_items.active = :active ";
        $data = array(
            ":active" => 1,
        );
        if (!$item_set_ids){
            return array();
        }
        return $this->assistant->crud->retriever("item_set_units",$columns,$sql,$data,true);
    }


    public function delete_item_set_units($item_set_id){
        return $this->assistant->crud->deleter("item_set_units","where item_set_id = :item_set_id",array(
            ":item_set_id" => $item_set_id
        ));
    }


    public function create(){
        return $this->assistant->crud->creator("item_set_units",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }


}