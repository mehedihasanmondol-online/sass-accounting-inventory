<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:41 PM
 */

class OTPToken
{
    public $model;
    public $assistant;

    use \Record\OTPToken\Model\OTPTokenTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new Record\OTPToken\Model\OTPToken();
        $this->assistant = new CommonAssistant($connection);

    }
    public function update_properties($category,$user){
        $columns = $this->assistant->crud->columns_by_model(new \Record\OTPToken\Model\OTPTokenView());
        $sql = "where user=:user and category=:category";
        $data = array(
            ":user" => $user,
            ":category" => $category,
        );

        $result = $this->assistant->crud->retriever("otp_tokens",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->category = $category;
            $this->user = $user;
            $this->assigned = 0;
        }

        return true;

    }

    public function create(){
        return $this->assistant->crud->creator("otp_tokens",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function update(){
        $sql = "where user=:user and category=:category";
        return $this->assistant->crud->modifier("otp_tokens",$sql,array(
            'updates' => array(
                "token" => $this->token,
                "expire" => $this->expire,
            ),
            "condition_data" => array(
                ":user" => $this->user,
                ":category" => $this->category,
            )
        ));
    }

    public function assign(){
        $result = false;
        if ($this->assigned){
            $result = $this->update();
        }
        else{
            $result = $this->create();
        }
        return $result;
    }
    public function delete($id){
        return $this->assistant->crud->deleter("otp_tokens","where id = :id",array(
            ":id" => $id
        ));

    }

    public function delete_multiple($category,$min_expire_time){
        return $this->assistant->crud->deleter("otp_tokens","where category = :category and expire < :current_time",array(
            ":current_time" => $min_expire_time,
            ":category" => $category,
        ));

    }



}