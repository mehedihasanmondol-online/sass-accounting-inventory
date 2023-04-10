<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Courier
{
    public $model;
    public $assistant;

    use \App\Courier\Model\CourierTrait;

    public $areas = array();
    public $assign = 0;
    public function __construct($connection = null)
    {

        $this->model = new App\Courier\Model\Courier();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\Courier\Model\CourierView());
        $sql = "
        where couriers.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("couriers",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        $this->ecommerce = intval($this->ecommerce);

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }
        else{
            $this->assign = true;
        }

        $area_item_instance = new CourierArea($this->assistant->crud->connection);
        $this->areas = $area_item_instance->get_courier_areas($id);

        return true;

    }
    
    public function update_properties_by_api_id($api_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Courier\Model\CourierView());
        $sql = "
        where couriers.api_id = :api_id and couriers.active != :active";
        $data = array(
            ":api_id" => $api_id,
            ":active" => 2,
        );

        $result = $this->assistant->crud->retriever("couriers",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }
        else{
            $this->assign = true;
        }

        return true;

    }
    

    public function get_courier(){
        return $this->assistant->crud->object_vars_by_model(new App\Courier\Model\CourierPropertyView(),$this);
    }
   
    public function get_couriers($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $search_keyword = $requirement['search_keyword'] ?? '';
        $only_ecommerce = $requirement['only_ecommerce'] ?? 0;
        $type = $requirement['type'] ?? '';
        $ids = $requirement['ids'] ?? '';
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }

        $ids = $array_instance->remove_empty_elements($ids);

        $columns = $this->assistant->crud->columns_by_model(new App\Courier\Model\CourierListView());
        $sql = " where  couriers.active = :active ";
        $data = array(
            ":active" => 1,
        );

        if ($type){
            $sql .= " and couriers.type = :type ";
            $data[':type'] = $type;
        }
        if ($only_ecommerce){
            $sql .= " and couriers.ecommerce = :only_ecommerce ";
            $data[':only_ecommerce'] = 1;
        }


        if ($search_keyword){
            $sql .= " and (couriers.name like :name) ";
            $data[':name'] = "%".$search_keyword."%";
        }

        if ($ids){
            $join_ids = $this->assistant->crud->sql_in_maker($ids);
            $sql .= " and couriers.id in($join_ids) ";
        }


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("couriers",$columns,$sql,$data,true);

        $courier_area_instance = new CourierArea($this->assistant->crud->connection);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['areas'] = $courier_area_instance->get_courier_areas($item['id']);
        }
        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $ids ? 0 : 1);
        return $debugger;

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("couriers");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\Courier\Model\CourierListView());

        $sql = " 
         where  couriers.active != :delete and $data_table->like_sql 
         $data_table->order_sql
         ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $debugger->status = 1;
        return $debugger;

    }


    public function is_name_exist(){
        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );
        /// editable is true name will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("couriers","id",$sql,$sql_data);

    }

    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".$action."ed. #".$this->id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "couriers";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "courier/".$this->id;
        $activity_instance->create();
    }

    public function save_items(){
        $pricing_area_item_instance = new CourierArea($this->assistant->crud->connection);
        foreach ($this->areas as $item){
            $pricing_area_item_instance->rule_id = $item['rule'];
            $pricing_area_item_instance->area_id = $item['area'];
            $pricing_area_item_instance->api_id = $item['api_id'];
            $pricing_area_item_instance->courier_id = $this->id;
            $pricing_area_item_instance->time = $this->assistant->time->current_time_stamp();
            $pricing_area_item_instance->active = 1;
            $pricing_area_item_instance->create();
        }
        return true;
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
            $this->form_item_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_name_exist();
            if ($name_exist){
                $debugger_instance->add_message("Name already used");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->creator("couriers",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->id = $this->assistant->crud->last_insert_id();
                $this->save_items();
                //save activity
                $this->save_activity("add");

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

            // যেহেতু edit request তাই Form data এর মধ্যে id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();
//            $this->form_item_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_name_exist();
            if ($name_exist){
                $debugger_instance->add_message("Name already used");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update courier
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("couriers",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time','api_id','token','api_store_id')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));
//                (new CourierArea($this->assistant->crud->connection))->delete_areas($this->id);
//                $this->save_items();

                //save activity
                $this->save_activity("edit");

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



    public function form_data_validation($update_areas=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $areas = [
            'name'                  => 'required',
            'area' => 'array',
            'area.*' => 'required',
            'rule' => 'array',
            'rule.*' => 'required',
        ];
        $areas = array_merge($areas,$update_areas);

        $validation = $validation_instance->validate($areas,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){

        $this->active = 0;
        $this->ecommerce = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->ecommerce = $_REQUEST['ecommerce'] ?? $this->ecommerce;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->api_id = $_REQUEST['api_id'] ?? $this->api_id;
        $this->token = $_REQUEST['token'] ?? $this->token;
        $this->api_store_id = $_REQUEST['api_store_id'] ?? $this->api_store_id;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }

    public function form_item_data_collection(){
        $this->areas = array();
        foreach ($_REQUEST['area'] as $index => $area){
            $this->areas[] = array(
                "area" => $area,
                "rule" => $_REQUEST['rule'][$index],
                "api_id" => $_REQUEST['api_area_id'][$index],
            );
        }

        return true;
    }

    public function set_default_courier($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("couriers","",array(
                    "updates" => array(
                        "default_courier" => 0
                    ),
                    "condition_data" => array(

                    )
                ));

                $this->assistant->crud->modifier("couriers","where id = :id",array(
                    "updates" => array(
                        "default_courier" => 1
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));

                $this->save_activity("default_courier_set");
                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Default courier set successful");
        }
        return $debugger;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("couriers","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));
                $this->save_activity("delete");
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