<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/5/2021
 * Time: 2:35 PM
 */

class UserLastPrice
{
    public $model;
    public $assistant;

    use \App\UserLastPrice\Model\UserLastPriceTrait;

    public $assigned = 0;

    public function __construct($connection=null)
    {
        $this->model = new App\UserLastPrice\Model\UserLastPrice();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($user_id,$branch_item_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\UserLastPrice\Model\UserLastPriceView());
        $sql = "
        where user_last_prices.user_id = :user_id and user_last_prices.branch_item_id = :branch_item_id";
        $data = array(
            ":user_id" => $user_id,
            ":branch_item_id" => $branch_item_id,
        );

        $result = $this->assistant->crud->retriever("user_last_prices",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        $this->user_id = $user_id;
        $this->branch_item_id = $branch_item_id;

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        return true;

    }

    public function get_last_price(){
        return $this->assistant->crud->object_vars_by_model(new \App\UserLastPrice\Model\UserLastPriceView(),$this);

    }

    public function create(){
        $this->assistant->crud->creator("user_last_prices",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }
    public function update(){
        if (!$this->assigned){
            return $this->create();
        }

        return $this->assistant->crud->modifier("user_last_prices","where user_id = :user_id and branch_item_id = :branch_item_id",array(
            "updates" => array(
                "price" => $this->price,
            ),
            "condition_data" => array(
                ":user_id" => $this->user_id,
                ":branch_item_id" => $this->branch_item_id,
            )
        ));
    }

}