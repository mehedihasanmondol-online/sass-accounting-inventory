<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 11:06 AM
 */
use App\Admin\Model;
class Admin extends Profile
{
    public $model;
    public $assistant;

    public $user_id = "";
    public $name = "";
    public $second_contact = "";
    public $joining_date = "";
    public $basic_salary = "";
    public $designation = "";
    public $blood_group = "";
    public $address = "";
    public $active = "";
    public $maximum_device_allow = "";
    public $nid = "";
    public $signature = "";
    public $login_schedule_switch = "";
    public $signature_switch = "";
    public $time = "";
    public $image = "";
    public $login_schedule = "";

    public function __construct($connection=null)
    {
        parent::__construct($connection);
        $this->model = new App\Admin\Model\Admin();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminView());
        $sql = "left join admins on admins.user_id = profiles.user_id 
        where profiles.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("profiles",$columns,$sql,array(
            ":user_id" => $user_id
        )) or array();

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;
    }

    public function get_admin(){
        $properties = get_object_vars($this);
        unset($properties['model']);
        unset($properties['assistant']);
        return $properties;
    }

    public function add(){
        $result = false;
        $save = $this->assistant->crud->creator("admins",$this->assistant->crud->prepare_insert_data($this->model,$this));
        if ($save){
            $result = true;
        }
        return $result;
    }


}