<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class DistributorStock
{
    public $model;
    public $assistant;

    use \App\DistributorStock\Model\DistributorStockTrait;

    public $assigned = 0;
    public function __construct($connection = null)
    {

        $this->model = new App\DistributorStock\Model\DistributorStock();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($distributor_id,$branch_item_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\DistributorStock\Model\DistributorStockView());
        $sql = "
        where distributor_id = :distributor_id and branch_item_id = :branch_item_id ";
        $data = array(
            ":distributor_id" => $distributor_id,
            ":branch_item_id" => $branch_item_id,
        );

        $result = $this->assistant->crud->retriever("distributor_stocks",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->distributor_id = $distributor_id;
            $this->branch_item_id = $branch_item_id;
            $this->stock = 0;
        }

        return true;
    }


    public function get_stock_alerts($distributor_id,$branch_item_ids=array()){
        $columns = $this->assistant->crud->columns_by_model(new App\DistributorStock\Model\DistributorStockDetailView());
        $sql = "left join items on items.item_id = distributor_stocks.item_id 
        left join item_units on item_units.id = items.default_unit_id 
        where distributor_stocks.distributor_id = :distributor_id ";
        $data = array(
            ":distributor_id" => $distributor_id,
        );

        if ($branch_item_ids){
            $join_branch_item_ids = $this->assistant->crud->sql_in_maker($branch_item_ids);
            $sql .= " and distributor_stocks.branch_item_id in($join_branch_item_ids) ";
        }

        $result = $this->assistant->crud->retriever("distributor_stocks",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $result[$index]['stock'] = $this->assistant->number->amount($item['stock']);
        }
        return $result;
    }


    public function create(){
        $save = $this->assistant->crud->creator("distributor_stocks",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }

    public function min_max_update(){
        return $this->assistant->crud->modifier("distributor_stocks","where id = :id",array(
            "updates" => array(
                "min" => $this->min,
                "max" => $this->max
            ),
            "condition_data" => array(
                ":id" => $this->id
            )
        ));
    }
    public function assign(){
        if ($this->assigned){
            $result = $this->min_max_update();
        }
        else{
            $result = $this->create();
        }
        return $result;
    }

    public function stock_increment($flat_quantity,$branch_item_id,$distributor_id){
        return $this->assistant->crud->modifier("distributor_stocks",
            "stock = stock + :flat_quantity 
            where branch_item_id = :branch_item_id 
            and distributor_id = :distributor_id
            ",array(
                ":flat_quantity" => $flat_quantity,
                ":branch_item_id" => $branch_item_id,
                ":distributor_id" => $distributor_id,

            ));

    }



}