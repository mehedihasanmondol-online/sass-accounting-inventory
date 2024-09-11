<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class InstituteDevice
{
    public $model;
    public $assistant;

    use \App\InstituteDevice\Model\InstituteDeviceTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new App\InstituteDevice\Model\InstituteDevice();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_institute_devices($institute_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\InstituteDevice\Model\InstituteDeviceView());
        $sql = "where institute_id = :institute_id  ";
        $data = array(
            ":institute_id" => $institute_id
        );

        $list = $this->assistant->crud->retriever("institute_devices",$columns,$sql,$data,true);
        return $list;

    }

    public function is_exist($institute_id,$serial_number){
        $columns = $this->assistant->crud->columns_by_model(new \App\InstituteDevice\Model\InstituteDeviceView());
        $sql = "where institute_id = :institute_id and serial_number=:serial_number  ";
        $data = array(
            ":institute_id" => $institute_id,
            ":serial_number" => $serial_number,
        );

        return $this->assistant->crud->retriever("institute_devices",$columns,$sql,$data);


    }



    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("institute_devices");
        try{
            $data_table->column_update("institute_name","institutes.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\InstituteDevice\Model\InstituteDataTableView());

        $sql = "left join branches as institutes on institutes.branch_id = institute_devices.institute_id 
        where  institute_devices.id > :initial 
         ";
        $data = array(
            ":initial" => 0,
        );

        if ($data_table->search_fields){
            $sql .= "  and $data_table->like_sql  ";
        }

        $sql .= "
         $data_table->order_sql ";

        $data = array_merge($data,$data_table->sql_bind_data);

        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $id_type_instance = new IdInformation();
        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['type'] = $id_type_instance->id_type_name($item['institute_id']);
        }
        $debugger->status = 1;
        return $debugger;

    }


    public function clear_institute_devices($institute_id){
        $sql = "where  institute_id = :institute_id ";
        return $this->assistant->crud->deleter("institute_devices",$sql,array(
            ":institute_id" => $institute_id
        ));

    }

    public function create(){
       return $this->assistant->crud->creator("institute_devices",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id,&$debugger){
            
                $this->assistant->crud->connection = $transaction->connection;
              
                $this->assistant->crud->deleter("institute_devices",
                    "where  id = :id "
                    ,array(
                        ":id" => $id
                    ));

                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }



}