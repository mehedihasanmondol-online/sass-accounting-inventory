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
        ));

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
        $debugger_instance = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $validation_result = $this->form_data_validation();
                if (!$validation_result->status){
                    $debugger_instance->merge_issues_from_other($validation_result);
                    return false;
                }
                $this->form_data_collection();

                /// create profile
                $save_admin = parent::create("admin");
                if (!$save_admin){
                    $debugger_instance->add_error("Profile data save failed");
                }
                //save admin
                $save = $this->assistant->crud->creator("admins",$this->assistant->crud->prepare_insert_data($this->model,$this));
                if (!$save){
                    $debugger_instance->add_error("Admin data save failed");
                }
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            });


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name'                  => 'required',
            'member_id'             => 'required',
            'email'                 => 'required|email',
            'mobile'                => 'required|integer|min:10',
            'designation'           => 'required',
            'password'              => 'required|min:8',
            'maximum_device_allow'  => 'integer|positive_number|greater_than:0',
        ];
        $validation = $validation_instance->validate($rules);
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){
        $this->password = $_REQUEST['password'] ?? $this->password;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->signature_switch = $_REQUEST['signature_switch'] ?? $this->active;
        $this->designation = $_REQUEST['designation'] ?? $this->designation;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->mobile = $_REQUEST['mobile'] ?? $this->mobile;
        $this->email = $_REQUEST['email'] ?? $this->email;
        $this->second_contact = $_REQUEST['second_contact'] ?? $this->second_contact;
        $this->joining_date = $_REQUEST['joining_date'] ?? $this->joining_date;
        $this->basic_salary = $_REQUEST['basic_salary'] ?? $this->basic_salary;
        $this->blood_group = $_REQUEST['blood_group'] ?? $this->blood_group;
        $this->address = $_REQUEST['address'] ?? $this->address;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->login_schedule_switch = $_REQUEST['login_schedule_switch'] ?? $this->login_schedule_switch;
        $this->login_schedule = $_REQUEST['login_schedule'] ?? $this->login_schedule;
        $this->signature_switch = $_REQUEST['signature_switch'] ?? $this->signature_switch;

        /// password encripted by md5
        $this->password = md5($this->password);
        return true;
    }


}