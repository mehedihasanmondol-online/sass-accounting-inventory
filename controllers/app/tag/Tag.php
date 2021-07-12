<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class Tag
{
    public $model;
    public $assistant;

    public $tag = "";
    public $type = "";
    public $time = "";
    public $active = 0;
    public $assigned = 0;
    public $id = 0;

    public function __construct($connection = null)
    {

        $this->model = new System\Tag\Model\Tag();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new System\Tag\Model\TagView());
        $sql = "where id = :id";
        $data = array(
            ":id" => $id,
        );
        $result = $this->assistant->crud->retriever("tags",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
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
        $save = $this->assistant->crud->creator("tags",$this->assistant->crud->prepare_insert_data($this->model,$this));
        if ($save){
            $result = true;
        }
        return $result;
    }
    public function update(){
        $result = false;
        $sql = "where id=:id";
        $save = $this->assistant->crud->modifier("tags",$sql,array(
            'updates' => array(
                "tag" => $this->tag
            ),
            "condition_data" => array(
                ":id" => $this->id,
            )
        ));
        if ($save){
            $result = true;
        }
        else{
            throw new Exception("Failed update tags");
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
    public function get_tags($type=""){
        $debugger_instance = new Debugger();
        $columns = $this->assistant->crud->columns_by_model(new System\Tag\Model\TagListView());
        $sql = " where active=:active ";
        $data = array(
            ":active" => 1
        );
        if ($type){
            $sql .= " and type = :type ";
            $data[':type'] = $type;
        }
        $result = $this->assistant->crud->retriever("tags",$columns,$sql,$data,true);
        $debugger_instance->data = $result;
        $debugger_instance->status = 1;
        return $debugger_instance;
    }


}