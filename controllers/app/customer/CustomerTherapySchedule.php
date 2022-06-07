<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:31 PM
 */

class CustomerTherapySchedule
{
    public $model;
    public $assistant;

    use \App\CustomerTherapySchedule\Model\CustomerTherapyScheduleTrait;


    public function __construct($connection=null)
    {
        $this->model = new \App\CustomerTherapySchedule\Model\CustomerTherapySchedule();
        $this->assistant = new CommonAssistant($connection);

    }
    public function get_first_entry_date(){
        $result = $this->assistant->crud->retriever("patient_therapy_schedules","date"," limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $result = $this->assistant->crud->retriever("patient_therapy_schedules","date"," order by date desc limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

    public function create(){
        return $this->assistant->crud->creator("patient_therapy_schedules",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }
    public function get_schedules($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\CustomerTherapySchedule\Model\CustomerTherapyScheduleView());
        $sql = "
        where patient_therapy_schedules.user_id = :user_id ";
        $data = array(
            ":user_id" => $user_id,
        );
        $result = $this->assistant->crud->retriever("patient_therapy_schedules",$columns,$sql,$data,true);

        return $result;
    }

    public function delete_schedules($user_id){
        return $this->assistant->crud->deleter("patient_therapy_schedules","where user_id = :user_id",array(
            ":user_id" => $user_id
        ));
    }


}