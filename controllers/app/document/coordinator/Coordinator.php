<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 10:05 AM
 */

class Coordinator
{
    public $model;
    public $assistant;

    use \App\Coordinator\Model\CoordinatorTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\Coordinator\Model\Coordinator();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $this->assistant->crud->creator("document_coordinators",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_coordinators($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Coordinator\Model\CoordinatorView());
        $sql = "left join admins as coordinator_profile on coordinator_profile.user_id = document_coordinators.coordinator 
        where document_coordinators.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        return $this->assistant->crud->retriever("document_coordinators",$columns,$sql,$data,true);
    }

    public function get_coordinator_names($document_id){
        $coordinator_names = array();
        foreach ($this->get_coordinators($document_id) as $coordinator){
            $coordinator_names[] = $coordinator['coordinator_name'];
        }
        return join(", ",$coordinator_names);
    }
}