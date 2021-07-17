<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class Unit
{
    public $model;
    public $assistant;

    use \App\Unit\Model\UnitTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\Unit\Model\Unit();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_units($item_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Unit\Model\UnitView());
        $sql = "where item_id = :item_id and active = :active ";
        $data = array(
            ":active" => 1,
            ":item_id" => $item_id,
        );
        return $this->assistant->crud->retriever("item_units",$columns,$sql,$data,true);

    }

    public function add(){
        $this->time = $this->assistant->time->current_time_stamp();
        $this->active = 1;
        $save = $this->assistant->crud->creator("item_units",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $save;
    }
    public function update(){
        $sql = "where id = :id";
        return $this->assistant->crud->modifier("item_units",$sql,array(
            'updates' => array(
                "unit_name" => $this->unit_name
            ),
            "condition_data" => array(
                ":id" => $this->id,
            )
        ));
    }

}