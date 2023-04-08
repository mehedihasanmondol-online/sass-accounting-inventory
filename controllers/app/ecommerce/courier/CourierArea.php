<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class CourierArea
{
    public $model;
    public $assistant;


    use \App\CourierArea\Model\CourierAreaTrait;

    public $assigned;
    public $areas = array();

    public function __construct($connection = null)
    {

        $this->model = new App\CourierArea\Model\CourierArea();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\CourierArea\Model\CourierAreaView());
        $sql = "
        where courier_areas.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("courier_areas",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if (!$result){
            $this->assigned = false;
            $this->time = $this->assistant->time->current_time_stamp();
        }
        else{
            $this->assigned = true;
        }

        return true;

    }

    public function get_courier_areas($courier_id){
        $columns = $this->assistant->crud->columns_by_model(new App\CourierArea\Model\CourierAreaListView());
        $sql = "left join tags as area_tag on area_tag.id = courier_areas.area_id 
        left join courier_pricing_rules on courier_pricing_rules.id = courier_areas.rule_id 
        where courier_areas.courier_id = :courier_id and courier_areas.active != :delete";
        $data = array(
            ":courier_id" => $courier_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("courier_areas",$columns,$sql,$data,true);

        return $result;
    }

    public function get_courier_area($area_id){
        $columns = $this->assistant->crud->columns_by_model(new App\CourierArea\Model\CourierAreaDetailView());
        $sql = "left join tags as area_tag on area_tag.id = courier_areas.area_id 
        left join courier_pricing_rules on courier_pricing_rules.id = courier_areas.rule_id 
        where courier_areas.id = :id and courier_areas.active != :delete";
        $data = array(
            ":id" => $area_id,
            ":delete" => 2,
        );
        return $this->assistant->crud->retriever("courier_areas",$columns,$sql,$data);

    }
    public function is_area_exist(){
        $sql = " where area_id = :area_id  and courier_id = :courier_id and active != :active ";

        $sql_data = array(
            ":area_id" => $this->area_id,
            ":courier_id" => $this->courier_id,
            ":active" => 2,
        );

        /// editable is true name will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("courier_areas","id",$sql,$sql_data);

    }
    public function save_items(){
        $pricing_area_item_instance = new CourierArea($this->assistant->crud->connection);
        foreach ($this->areas as $index => $item){
            $pricing_area_item_instance->rule_id = $item['rule'];
            $pricing_area_item_instance->area_id = $item['area'];
            $pricing_area_item_instance->api_id = $item['api_id'];
            $pricing_area_item_instance->courier_id = $this->courier_id;
            if ($pricing_area_item_instance->is_area_exist()){
                throw new Exception("Area exist ".($index + 1)." no. line");
            }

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

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                $this->save_items();
                //save activity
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

        $this->active = 1;
        $this->courier_id = $_REQUEST['courier_id'] ?? $this->courier_id;
        $this->api_id = $_REQUEST['api_id'] ?? $this->api_id;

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


    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->edit_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->edit_form_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_area_exist();
            if ($name_exist){
                $debugger_instance->add_message("Area already exist");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update courier area
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("courier_areas",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time','api_id')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));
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



    public function edit_form_data_validation($update_areas=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $areas = [
            'area_id' => 'required',
            'rule_id' => 'required',
            'courier_id' => 'required',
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

    public function edit_form_data_collection(){

        $this->active = 1;
        $this->area_id = $_REQUEST['area_id'] ?? $this->area_id;
        $this->rule_id = $_REQUEST['rule_id'] ?? $this->rule_id;
        $this->courier_id = $_REQUEST['courier_id'] ?? $this->courier_id;

        return true;
    }


    public function delete_areas($courier_id){
        return $this->assistant->crud->modifier("courier_areas","where courier_id = :courier_id",array(
            "updates" => array(
                "active" => 2
            ),
            "condition_data" => array(
                ":courier_id" => $courier_id
            )
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("courier_areas",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            $this->assistant->crud->modifier("courier_areas","where id = :id",array(
                "updates" => array(
                    "active" => 2
                ),
                "condition_data" => array(
                    ":id" => $id
                )
            ));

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