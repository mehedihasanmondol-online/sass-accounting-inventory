<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 8:00 PM
 */

class ReferrerPaymentMethod
{
    private $model;
    public $assistant;

    use \App\ReferrerPaymentMethod\Model\ReferrerPaymentMethodTrait;

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\ReferrerPaymentMethod\Model\ReferrerPaymentMethod();
    }


    public function create(){
        return $this->assistant->crud->creator("referrer_payment_methods",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }
    public function get_methods($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\ReferrerPaymentMethod\Model\ReferrerPaymentMethodView());
        $sql = "
        where referrer_payment_methods.user_id = :user_id ";
        $data = array(
            ":user_id" => $user_id,
        );
        $result = $this->assistant->crud->retriever("referrer_payment_methods",$columns,$sql,$data,true);

        return $result;
    }

    public function delete_payment_methods($user_id){
        return $this->assistant->crud->deleter("referrer_payment_methods","where user_id = :user_id",array(
            ":user_id" => $user_id
        ));
    }




}