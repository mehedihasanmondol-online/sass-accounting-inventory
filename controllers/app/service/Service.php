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
            $debugger->data['data'][$index]['cost'] = $this->assistant->number->amount($service['cost'],2);


        }

        $debugger->status = 1;
        return $debugger;

    }

    public function estimate_Services($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $inventory_type_recommended_tags = (new ServiceInventoryType())->recommended_tags;
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $Service_ids = $requirement['Service_ids'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $inventory_type = $requirement['inventory_type'] ?? '';
        if (gettype($Service_ids) != 'array'){
            $Service_ids = explode(",",$Service_ids);
        }

        $Service_ids = $array_instance->remove_empty_elements($Service_ids);

        $sql = " 
        left join Service_units as default_unit_info on default_unit_info.id = services.default_unit_id 
        
        left join Service_part_numbers on Service_part_numbers.Service_id = services.Service_id 
        left join tags as part_number_tag on part_number_tag.id = Service_part_numbers.part_number_id 
        
        left join Service_inventory_types on Service_inventory_types.Service_id = services.Service_id and Service_inventory_types.active = '1'
        left join tags as inventory_type_tag on inventory_type_tag.id = Service_inventory_types.inventory_type_id 
       
        left join tags as brand_tag on brand_tag.id = services.brand_id  
        left join tags as group_tag on group_tag.id = services.group_id 
        left join tags as category_tag on category_tag.id = services.group_id 
         where services.active = :active and 
        (
        services.name like :name_keyword or 
        services.code like :code_keyword or 
        services.barcode like :barcode_keyword or
        brand_tag.tag like :brand_keyword or 
        group_tag.tag like :group_keyword or 
        category_tag.tag like :category_keyword or
        part_number_tag.tag like :part_keyword 
        ) 
        ";


        $sql_data = array(
            ":active" => 1,
            ":name_keyword" => "%".$search_keyword."%",
            ":code_keyword" => "%".$search_keyword."%",
            ":barcode_keyword" => "%".$search_keyword."%",
            ":brand_keyword" => "%".$search_keyword."%",
            ":group_keyword" => "%".$search_keyword."%",
            ":category_keyword" => "%".$search_keyword."%",
            ":part_keyword" => "%".$search_keyword."%",
        );

        if ($Service_ids){
            $join_Service_ids = $this->assistant->crud->sql_in_maker($Service_ids);
            $sql .= " and services.Service_id in($join_Service_ids) ";
        }

        if ($inventory_type){
            $sql .= " and inventory_type_tag.tag = :inventory_type ";
            $sql_data[':inventory_type'] = $inventory_type_recommended_tags[$inventory_type];
        }

        $sql .= " group by services.Service_id limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\Service\Model\ServiceSelectizeView());
        $debugger->data = $this->assistant->crud->retriever("services",$columns,$sql,$sql_data,true);


        $search_Service_ids = array();
        foreach ($debugger->data as $Service) {
            $search_Service_ids[] = $Service['Service_id'];

        }

        if ($this->Service_additional_fields['parts_number']) {
            $part_numbers = (new PartNumber($this->assistant->crud->connection))->get_multiple_Service_part_numbers($search_Service_ids);
            foreach ($debugger->data as $index => $Service) {

                $part_number_names = array();
                $filter = $array_instance->query_in_array($part_numbers, array(
                    "Service_id" => $Service['Service_id']
                ), true);
                foreach ($filter as $part_number) {
                    $part_number_names[] = $part_number['part_number'];
                }
                if (!$part_number_names) {
                    $part_number_names[] = "";
                }
                $part_number = join(", ", $part_number_names);
                $debugger->data[$index]['parts_number'] = $part_number;

            }
        }

        $Services_sizes = array();
        if ($this->Service_additional_fields['size']) {
            $size_instance = new ServiceSize($this->assistant->crud->connection);
            $Services_sizes = $size_instance->get_multiple_Service_sizes($search_Service_ids);
        }

        $Services_inventory_types = array();
        if ($this->manufacture) {
            $inventory_type_instance = new ServiceInventoryType($this->assistant->crud->connection);
            $Services_inventory_types = $inventory_type_instance->get_multiple_Service_inventory_types($search_Service_ids);
        }

        if ($this->Service_additional_fields['size']) {
            foreach ($search_Service_ids as $index => $Service_id) {
                $debugger->data[$index]['sizes'] = $array_instance->query_in_array($Services_sizes, array(
                    "Service_id" => $Service_id
                ), true);
            }
        }

        if ($this->manufacture) {
            foreach ($search_Service_ids as $index => $Service_id) {
                $debugger->data[$index]['inventory_types'] = $array_instance->query_in_array($Services_inventory_types, array(
                    "Service_id" => $Service_id
                ), true);
            }
        }


        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $Service_ids ? 0 : 1);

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
            'process_status' => 'array|required',
            'process_status.*' => 'required',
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
        $this->process_status_ids = $_REQUEST['process_status'] ?? $this->process_status_ids;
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