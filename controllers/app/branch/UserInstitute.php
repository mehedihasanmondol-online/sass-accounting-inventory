<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class UserInstitute
{
    public $model;
    public $assistant;

    use \App\UserInstitute\Model\UserInstituteTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new App\UserInstitute\Model\UserInstitute();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\UserInstitute\Model\UserInstituteView());
        $sql = "where user_id = :user_id ";
        $data = array(
            ":user_id" => $user_id,
        );
        $result = $this->assistant->crud->retriever("user_institutes",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        if ($this->attendance_start_date == "0000-00-00"){
            $this->attendance_start_date = "";
        }
        return true;

    }

    public function get_user_institutes($shift_id="",$institute_id="",$user_type=""){
        $columns = $this->assistant->crud->columns_by_model(new \App\UserInstitute\Model\UserInstituteView());
        if ($user_type){
            $columns = $this->assistant->crud->columns_by_model(new \App\UserInstitute\Model\UserInstituteProfileView());

        }

        $join_sql = "";
        if ($user_type == "teacher"){
            $join_sql .= "left join teachers on teachers.user_id = user_institutes.user_id 
            left join profiles on profiles.user_id = teachers.profile_id 
            ";
        }
        elseif ($user_type == "student"){
            $join_sql .= "left join students on students.user_id = user_institutes.user_id 
            left join profiles on profiles.user_id = students.profile_id 
            ";
        }
        
        $sql = "$join_sql
         where user_institutes.id > :initial  ";
        $data = array(
            ":initial" => 0
        );

        if($institute_id){
            $sql .= " and user_institutes.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }
        if($shift_id){
            $sql .= " and user_institutes.shift_id = :shift_id ";
            $data[':shift_id'] = $shift_id;
        }
        if($user_type){
            $sql .= " and user_institutes.user_id like :user_id_type ";
            $data[':user_id_type'] = (new IdInformation())->id_type($user_type)."%";
        }

        return $this->assistant->crud->retriever("user_institutes",$columns,$sql,$data,true);


    }


    public function user_institute($device_sn,$device_user_id){
        $sql = " left join institute_devices on institute_devices.institute_id = user_institutes.institute_id 
         where  user_institutes.device_user_id = :device_user_id and institute_devices.serial_number = :serial_number";
        $data = array(
            ":serial_number" => $device_sn,
            ":device_user_id" => $device_user_id,
        );
        $columns = $this->assistant->crud->columns_by_model(new \App\UserInstitute\Model\UserInstituteView());

        return $this->assistant->crud->retriever("user_institutes",$columns,$sql,$data);

    }


    public function create(){
       return $this->assistant->crud->creator("user_institutes",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }
    public function update(){
        $sql = "where user_id=:user_id ";
        return $this->assistant->crud->modifier("user_institutes",$sql,array(
            'updates' => $this->assistant->crud->prepare_insert_data($this->model,$this),
            "condition_data" => array(
                ":user_id" => $this->user_id,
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

    public function delete_user_institute($user_id){
        $sql = "where  user_id = :user_id ";
        return $this->assistant->crud->deleter("user_institutes",$sql,array(
            ":user_id" => $user_id
        ));

    }

}