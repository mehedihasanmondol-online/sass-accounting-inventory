<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 8:00 PM
 */

class SaleRepresentativeDistributor
{
    private $model;
    public $assistant;

    use \App\SaleRepresentativeDistributor\Model\SaleRepresentativeDistributorTrait;

    public $assigned = 0;
    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\SaleRepresentativeDistributor\Model\SaleRepresentativeDistributor();
    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\SaleRepresentativeDistributor\Model\SaleRepresentativeDistributorView());

        $sql = "left join profiles as distributor_profile on distributor_profile.user_id = sale_representative_distributors.user_id 
        where sale_representative_distributors.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("sale_representative_distributors",$columns,$sql,array(
            ":user_id" => $user_id
        ));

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


    public function create(){
        return $this->assistant->crud->creator("sale_representative_distributors",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){
        return $this->assistant->crud->modifier("sale_representative_distributors","where user_id = :user_id",array(
            "updates" => array(
                "distributor_id" => $this->distributor_id,
            ),
            "condition_data" => array(
                ":user_id" => $this->user_id
            )
        ));
    }

    public function assign(){
        if($this->assigned){
            $this->update();
        }
        else{
            if ($this->distributor_id){
                $this->create();
            }

        }
    }

    public function get_tags($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\SaleRepresentativeDistributor\Model\SaleRepresentativeDistributorView());
        $sql = "left join profiles as distributor_profile on distributor_profile.user_id = sale_representative_distributors.distributor_id 
        where sale_representative_distributors.user_id = :user_id ";
        $data = array(
            ":user_id" => $user_id,
        );
        $result = $this->assistant->crud->retriever("sale_representative_distributors",$columns,$sql,$data,true);

        return $result;
    }

    public function total_sale_representative($distributor_id){
        $sql = " 
        where sale_representative_distributors.distributor_id = :distributor_id ";
        $data = array(
            ":distributor_id" => $distributor_id,
        );
        return $this->assistant->crud->data_counter("sale_representative_distributors",$sql,$data);

    }


    public function delete_tags($user_id){
        return $this->assistant->crud->deleter("sale_representative_distributors","where user_id = :user_id",array(
            ":user_id" => $user_id
        ));
    }




}