<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/10/2021
 * Time: 10:20 AM
 */

use System\LastUpdate\Model;
class LastUpdate
{
    public $model;
    public $assistant;

    public $type = "";
    public $type_option = "";
    public $value = 0;
    public $user_row_id = "";
    public $device = "";
    public $source = "";
    public $time = "";
    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new System\LastUpdate\Model\LastUpdate();
        $this->assistant = new CommonAssistant($connection);

    }
    public function update_properties($type,$type_option="",$user_row_id="",$device=""){
        $columns = $this->assistant->crud->columns_by_model(new System\LastUpdate\Model\LastUpdateView());
        $sql = "where type = :type ";
        $data = array(
            ":type" => $type,
        );
        if ($type_option){
            $sql .= " and type_option = :type_option ";
            $data[':type_option'] = $type_option;
        }
        if ($user_row_id){
            $sql .= " and user_row_id = :user_row_id ";
            $data[':user_row_id'] = $user_row_id;
        }
        if ($device){
            $sql .= " and device = :device ";
            $data[':device'] = $device;
        }

        $result = $this->assistant->crud->retriever("last_updates",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $time_instance = new Time();

            $this->assigned = 0;
            $this->type = $type;
            $this->type_option = $type_option;
            $this->user_row_id = $user_row_id;
            $this->device = $device;
            $this->time = $time_instance->current_time_stamp();
        }
        return true;

    }

    public function get_last_update(){
        $properties = get_object_vars($this);
        unset($properties['model']);
        unset($properties['assistant']);
        unset($properties['assigned']);
        return $properties;
    }

    public function add(){
        $result = false;
        $save = $this->assistant->crud->creator("last_updates",$this->assistant->crud->prepare_insert_data($this->model,$this));
        if ($save){
            $result = true;
        }
        return $result;
    }
    public function update(){
        $result = false;
        $sql = "where type=:type and type_option=:type_option and user_row_id=:user_row_id and device=:device";
        $save = $this->assistant->crud->modifier("last_updates",$sql,array(
            'updates' => array(
                "value" => $this->value
            ),
            "condition_data" => array(
                ":type" => $this->type,
                ":type_option" => $this->type_option,
                ":device" => $this->device,
                ":user_row_id" => $this->user_row_id,
            )
        ));
        if ($save){
            $result = true;
        }
        else{
            throw new Exception("Failed update last_updates");
        }
        return $result;
    }

    public function assign(){
        $result = false;
        if ($this->assigned){
            $result = $this->update();
        }
        else{
            $result = $this->add();
        }
        return $result;
    }

}