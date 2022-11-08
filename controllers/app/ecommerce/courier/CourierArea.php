<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class CourierArea
{
    public $model;
    public $assistant;

    use \App\CourierArea\Model\CourierAreaTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\CourierArea\Model\CourierArea();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_courier_areas($courier_id){
        $columns = $this->assistant->crud->columns_by_model(new App\CourierArea\Model\CourierAreaListView());
        $sql = "left join tags as area_tag on area_tag.id = courier_areas.area_id 
        left join courier_pricing_rules on courier_pricing_rules.id = courier_areas.rule_id 
        where courier_areas.courier_id = :courier_id and courier_areas.active != :delete";
        $data = array(
            ":courier_id" => $courier_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("courier_areas",$columns,$sql,$data,true);

        return $result;
    }

    public function delete_areas($courier_id){
        return $this->assistant->crud->modifier("courier_areas","where courier_id = :courier_id",array(
            "updates" => array(
                "active" => 2
            ),
            "condition_data" => array(
                ":courier_id" => $courier_id
            )
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("courier_areas",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }

}