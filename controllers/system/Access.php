<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class Access
{
    public $model;
    public $assistant;

    public $type = "";
    public $type_option = "";
    public $value = 0;
    public $user_id = "";
    public $time = "";
    public $active = 0;
    public $assigned = 0;



    public function __construct($connection = null)
    {

        $this->model = new System\Access\Model\Access();
        $this->assistant = new CommonAssistant($connection);

    }
    public function update_properties($user_id,$type,$type_option,$value,$active=0){
        $columns = $this->assistant->crud->columns_by_model(new System\Access\Model\AccessView());
        $sql = "where type = :type  and type_option = :type_option  and user_id = :user_id and value = :value ";
        $data = array(
            ":type" => $type,
            ":type_option" => $type_option,
            ":user_id" => $user_id,
            ":value" => $value
        );
        $result = $this->assistant->crud->retriever("accesses",$columns,$sql,$data);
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
            $this->user_id = $user_id;
            $this->value = $value;
            $this->active = $active;
            $this->time = $time_instance->current_time_stamp();
        }
        return true;

    }

    public function get_accesses($user_id,$type,$type_option){
        $columns = $this->assistant->crud->columns_by_model(new System\Access\Model\AccessListView());
        $sql = "where type = :type  and type_option = :type_option  and user_id = :user_id ";
        $data = array(
            ":type" => $type,
            ":type_option" => $type_option,
            ":user_id" => $user_id,
        );
        $result = $this->assistant->crud->retriever("accesses",$columns,$sql,$data,true);
        return $result;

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
        $save = $this->assistant->crud->creator("accesses",$this->assistant->crud->prepare_insert_data($this->model,$this));
        if ($save){
            $result = true;
        }
        return $result;
    }
    public function update(){
        $result = false;
        $sql = "where type=:type and type_option=:type_option and user_id=:user_id and value=:value";
        $save = $this->assistant->crud->modifier("accesses",$sql,array(
            'updates' => array(
                "active" => $this->value
            ),
            "condition_data" => array(
                ":type" => $this->type,
                ":type_option" => $this->type_option,
                ":user_id" => $this->user_id,
                ":value" => $this->value,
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