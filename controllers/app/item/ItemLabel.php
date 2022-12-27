<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class ItemLabel
{
    public $model;
    public $assistant;

    use \App\ItemLabel\Model\ItemLabelTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\ItemLabel\Model\ItemLabel();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemLabel\Model\ItemLabelView());
        $sql = "
        where item_labels.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("item_labels",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function create(){
        $create = $this->assistant->crud->creator("item_labels",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function get_next_label($label,$warranty_day){
        $this->label = $label;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->warranty_expire = $this->assistant->time->next_time($warranty_day,0,0,"Y-m-d",$this->time);
        $this->create();
        return $this->id;
    }

    public function get_multiple_item_labels($label_ids){
        if (gettype($label_ids) != 'array'){
            $item_ids = explode(",",$label_ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($label_ids);
        $columns = $this->assistant->crud->columns_by_model(new \App\ItemLabel\Model\ItemLabelView());
        $sql = "
        where item_labels.id in($join_ids) ";
        $data = array(
        );
        if (!$label_ids){
            return array();
        }
        return $this->assistant->crud->retriever("item_labels",$columns,$sql,$data,true);
    }





}