<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class ServiceProcessStatus
{
    public $model;
    public $assistant;

    use \App\ServiceProcessStatus\Model\ServiceProcessStatusTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\ServiceProcessStatus\Model\ServiceProcessStatus();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_service_process_status_list($service_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ServiceProcessStatus\Model\ServiceProcessStatusView());
        $sql = "left join tags on tags.id = service_process_status.status_id 
        where service_process_status.service_id = :service_id and tags.active = :active ";
        $data = array(
            ":active" => 1,
            ":service_id" => $service_id,
        );
        $result = $this->assistant->crud->retriever("service_process_status",$columns,$sql,$data,true);

        return $result;
    }

    public function get_multiple_service_process_status($service_ids){
        if (gettype($service_ids) != 'array'){
            $service_ids = explode(",",$service_ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($service_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\ServiceProcessStatus\Model\ServiceProcessStatusView());
        $sql = "left join tags on tags.id = service_process_status.status_id  
        where service_process_status.service_id in($join_ids) and tags.active = :active ";
        $data = array(
            ":active" => 1,
        );
        if (!$service_ids){
            return array();
        }
        return $this->assistant->crud->retriever("service_process_status",$columns,$sql,$data,true);
    }


    public function delete_service_process_status($service_id){
        return $this->assistant->crud->deleter("service_process_status","where service_id = :service_id",array(
            ":service_id" => $service_id
        ));
    }


    public function create(){
        return $this->assistant->crud->creator("service_process_status",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }


}