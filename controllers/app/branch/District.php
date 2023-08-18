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