<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class District
{
    public $model;
    public $assistant;

    use \App\District\Model\DistrictTrait;
    public $assigned = 0;
    public function __construct($connection = null)
    {

        $this->model = new App\District\Model\District();
        $this->assistant = new CommonAssistant($connection);
    }
    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\District\Model\DistrictView());
        $sql = "
        where districts.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("districts",$columns,$sql,$data);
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
    
    public function update_properties_by_name($name,$division_id){
        $columns = $this->assistant->crud->columns_by_model(new App\District\Model\DistrictView());
        $sql = "
        where districts.name = :name and division_id = :division_id";
        $data = array(
            ":name" => $name,
            ":division_id" => $division_id,
        );

        $result = $this->assistant->crud->retriever("districts",$columns,$sql,$data);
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
    

    public function get_district(){
        return $this->assistant->crud->object_vars_by_model(new \App\District\Model\DistrictView(),$this);
    }
    
    function districts($division=0){
        $debugger_instance = new Debugger();
        try{
            
            $columns = $this->assistant->crud->columns_by_model(new App\District\Model\DistrictListView());
            $debugger_instance->data = $this->assistant->crud->retriever("districts",$columns,"where division_id = :division",array(
                ":division" => $division
            ),true);
            $debugger_instance->status = 1;
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }
        return $debugger_instance;


    }

}