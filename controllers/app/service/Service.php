<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 11:10 AM
 */

class Service
{
    public $model;
    public $assistant;

    use \App\Service\Model\ServiceTrait;

    public $process_status_names = "";
    public $process_status_ids = array();
    public function __construct($connection = null)
    {
        $this->model = new App\Service\Model\Service();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\Service\Model\ServiceView());
        $sql = "
        where services.id = :id";
        $data = array(
            ":id" => $id,
        );

//        echo $columns;
        $result = $this->assistant->crud->retriever("services",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        $process_status_list = (new ServiceProcessStatus($this->assistant->crud->connection))->get_service_process_status_list($this->id);
        $process_status_names = array();
        foreach ($process_status_list as $process_status){
            $this->process_status_ids[] = $process_status['status_id'];
            $process_status_names[] = $process_status['process_status'];
        }

        $this->process_status_names = join(", ",$process_status_names);

        return true;

    }



    public function get_service(){
        $this->cost = $this->assistant->number->amount($this->cost,2);
        return $this->assistant->crud->object_vars_by_model(new App\Service\Model\ServicePropertyView(),$this);

    }

    public function get_multiple_item_services($ids){
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($ids);
        $columns = $this->assistant->crud->columns_by_model(new \App\Service\Model\ServiceView());
        $sql = "
        where services.id in($join_ids) and services.active = :active ";
        $data = array(
            ":active" => 1,
        );
        if (!$ids){
            return array();
        }
        return $this->assistant->crud->retriever("services",$columns,$sql,$data,true);
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $enrolment_data = $requirement['enrolment_data'] ?? 0;

        $data_table = new DataTable("services");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Service\Model\ServiceDataTableView());


        $sql = " 
    
        ";

        $sql .= "where  services.active != :delete ";
        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }
        $sql .= " $data_table->order_sql ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        $service_ids = array();
        foreach ($debugger->data['data'] as $service){
            $service_ids[] = $service['id'];

        }

        $process_status_list = (new ServiceProcessStatus($this->assistant->crud->connection))->get_multiple_service_process_status($service_ids);
        
        foreach ($debugger->data['data'] as $index => $service){
            $process_status_names = array();
            $filter = $array_instance->query_in_array($process_status_list, array(
                "service_id" => $service['id']
            ), true);
            foreach ($filter as $process_status) {
                $process_status_names[] = $process_status['process_status'];
            }
            if (!$process_status_names) {
                $process_status_names[] = "";
            }
            $process_status = join(", ", $process_status_names);
            $debugger->data['data'][$index]['process_status'] = $process_status;
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$service['time']);
            $debugger->data['data'][$index]['cost'] = $this->assistant->number->amount($service['cost'],2);


        }

        $debugger->status = 1;
        return $debugger;

    }

    public function estimate_services($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $service_ids = $requirement['service_ids'] ?? '';
        if (gettype($service_ids) != 'array'){
            $service_ids = explode(",",$service_ids);
        }

        $service_ids = $array_instance->remove_empty_elements($service_ids);

        $sql = " 
       
         where services.active = :active and 
        (
        services.name like :name_keyword
        
        ) 
        ";


        $sql_data = array(
            ":active" => 1,
            ":name_keyword" => "%".$search_keyword."%",
        );

        if ($service_ids){
            $join_service_ids = $this->assistant->crud->sql_in_maker($service_ids);
            $sql .= " and services.id in($join_service_ids) ";
        }


        $sql .= "  limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\Service\Model\ServiceView());
        $debugger->data = $this->assistant->crud->retriever("services",$columns,$sql,$sql_data,true);


        $search_service_ids = array();
        foreach ($debugger->data as $service) {
            $search_service_ids[] = $service['id'];

        }

        $process_status_list = (new ServiceProcessStatus($this->assistant->crud->connection))->get_multiple_service_process_status($search_service_ids);

        foreach ($debugger->data as $index => $service){
            $debugger->data[$index]['cost'] = $this->assistant->number->amount($service['cost'],2);
            $debugger->data[$index]['process_status'] = $filter = $array_instance->query_in_array($process_status_list, array(
                "service_id" => $service['id']
            ), true);


        }

        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $service_ids ? 0 : 1);

        return $debugger;
    }

    public function add(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name exist");
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save Service
                $this->assistant->crud->creator("services",$this->assistant->crud->prepare_insert_data($this->model,$this));
                $this->id = $this->assistant->crud->last_insert_id();

                $this->save_process_status();
                $debugger_instance->data['id'] = $this->id;

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে Service_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name exist");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                //update Service
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("services",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                (new ServiceProcessStatus($this->assistant->crud->connection))->delete_service_process_status($this->id);
                $this->save_process_status();

                $debugger_instance->data['id'] = $this->id;
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
    public function save_process_status(){
        $process_status_instance =  new ServiceProcessStatus($this->assistant->crud->connection);
        //save process_status
        $process_status_instance->service_id = $this->id;
        foreach ($this->process_status_ids as $process_status_id){
            $process_status_instance->status_id = $process_status_id;
            $process_status_instance->create();
        }

        return true;
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name' => 'required',
            'cost' => 'required|numeric|min:1|positive_number',
//            'process_status' => 'array|required',
//            'process_status.*' => 'required',
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }


        return $debugger_instance;
    }

    public function is_name_exist(){
   
        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );

        /// editable is true code will be with not self Service id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("services","id",$sql,$sql_data,false);

    }

    public function form_data_collection(){

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;

        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->cost = $_REQUEST['cost'] ?? $this->cost;
        $this->process_status_ids = $_REQUEST['process_status'] ?? array();
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }
   public function delete($Service_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($Service_id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("services","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $Service_id
                    )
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