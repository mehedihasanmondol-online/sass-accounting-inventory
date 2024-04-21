<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class AttendanceLog
{
    public $model;
    public $assistant;

    use \App\AttendanceLog\Model\AttendanceLogTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new App\AttendanceLog\Model\AttendanceLog();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($device_sn,$device_user_id,$time){
        $columns = $this->assistant->crud->columns_by_model(new App\AttendanceLog\Model\AttendanceLogView());
        $sql = "where device_sn = :device_sn and device_user_id = :device_user_id and time = :time";
        $data = array(
            ":device_sn" => $device_sn,
            ":device_user_id" => $device_user_id,
            ":time" => $time,
        );
        $result = $this->assistant->crud->retriever("attendance_logs",$columns,$sql,$data);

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

    public function is_log_assign($user_id,$time){
        $sql = "where user_id = :user_id and time = :time";
        $data = array(
            ":user_id" => $user_id,
            ":time" => $time,
        );
        return $this->assistant->crud->retriever("attendance_logs",'id',$sql,$data);

    }

    public function last_log($user_id){
        $sql = "where user_id = :user_id order by time desc";
        $data = array(
            ":user_id" => $user_id,
        );
        return $this->assistant->crud->retriever("attendance_logs",'time',$sql,$data);

    }



    public function last_log_time($device_sn){
        $sql = "where device_sn = :device_sn order by id desc";
        $data = array(
            ":device_sn" => $device_sn
        );
        $result = $this->assistant->crud->retriever("attendance_logs",'time',$sql,$data);
        return $result['time'] ?? $this->assistant->time->current_time_stamp();

    }




    public function get_attendance_log(){
        return $this->assistant->crud->object_vars_by_model(new App\AttendanceLog\Model\AttendanceLogView(),$this);
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $user_id = $requirement['user_id'] ?? '';
        $institute_id = $requirement['institute_id'] ?? '';
        $user_type = $requirement['user_type'] ?? '';
        $data_table = new DataTable("attendance_logs");
        try{
            $data_table->column_update("name","profiles.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\AttendanceLog\Model\AttendanceLogDataTableView());

        $join_sql = "inner join admins on admins.user_id = attendance_logs.user_id 
            left join profiles on profiles.user_id = admins.user_id 
            left join user_institutes on user_institutes.user_id = admins.user_id 
         ";




        $sql = "$join_sql
        where  attendance_logs.id > :initial 
         ";
        $data = array(
            ":initial" => 0,
        );
        if ($institute_id){
            $sql .= " and user_institutes.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }
        if ($user_id){
            $sql .= " and user_institutes.user_id = :user_id ";
            $data[':user_id'] = $user_id;
        }

        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql  ";
        }

        $sql .= " 
         $data_table->order_sql ";

        $data = array_merge($data,$data_table->sql_bind_data);

        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$item['time']);
        }
        $debugger->status = 1;
        return $debugger;

    }


    public function create(){
        $result = $this->assistant->crud->creator("attendance_logs",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
    }

    public function update_user_id($user_id,$log_id){
        $result = $this->assistant->crud->modifier("attendance_logs","where id = :id",array(
            "updates" => array(
                "user_id" => $user_id,
            ),
            "condition_data" => array(
                ":id" => $log_id
            )
        ));
        return $result;
    }

}