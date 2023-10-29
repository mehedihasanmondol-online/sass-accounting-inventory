<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Division
{
    public $model;
    public $assistant;

    use \App\Division\Model\DivisionTrait;
    public $assigned = 0;
    public function __construct($connection = null)
    {

        $this->model = new App\Division\Model\Division();
        $this->assistant = new CommonAssistant($connection);
    }
    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\Division\Model\DivisionView());
        $sql = "
        where divisions.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("divisions",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }
        return true;

    }

    public function update_properties_by_name($name){
        $columns = $this->assistant->crud->columns_by_model(new App\Division\Model\DivisionView());
        $sql = "
        where divisions.name = :name";
        $data = array(
            ":name" => $name,
        );

        $result = $this->assistant->crud->retriever("divisions",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }
        return true;

    }

    function divisions(){
        $debugger_instance = new Debugger();
        try{
            
            $columns = $this->assistant->crud->columns_by_model(new App\Division\Model\DivisionListView());
            $debugger_instance->data = $this->assistant->crud->retriever("divisions",$columns,"",array(),true);
            $debugger_instance->status = 1;
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }
        return $debugger_instance;


    }

}