<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/7/2021
 * Time: 10:34 AM
 */

class AboutPageVideo
{
    public $model;
    public $assistant;

    use \System\AboutPageVideo\Model\AboutPageVideoTrait;

    public function __construct($connection = null)
    {

        $this->model = new System\AboutPageVideo\Model\AboutPageVideo();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new System\AboutPageVideo\Model\AboutPageVideoView());
        $sql = "where id = :id ";
        $data = array(
            ":id" => $id,
        );
        $result = $this->assistant->crud->retriever("about_page_videos",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }
    public function get_video(){
        return $this->assistant->crud->object_vars_by_model(new \System\AboutPageVideo\Model\AboutPageVideoView(),$this);
    }

    public function get_videos(){
        $columns = $this->assistant->crud->columns_by_model(new \System\AboutPageVideo\Model\AboutPageVideoView());
        $sql = "where active != :delete";
        $data = array(
            ":delete" => 2,
        );
        return $this->assistant->crud->retriever("about_page_videos",$columns,$sql,$data,true);


    }
    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'title'                  => 'required',
            'source_key'                  => 'required',
            'category'                  => 'required',
        ];

        $rules = array_merge($rules,$update_rules);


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
        $this->source_key = $_REQUEST['source_key'] ?? $this->source_key;
        $this->title = $_REQUEST['title'] ?? $this->title;
        $this->category = $_REQUEST['category'] ?? $this->category;
        $this->time = $this->assistant->time->current_time_stamp();
        return true;
    }

    public function is_source_key_exist(){
        $sql = " where source_key = :source_key and active != :active ";

        $sql_data = array(
            ":source_key" => $this->source_key,
            ":active" => 2,
        );

        /// editable is true source_key will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        if (!$this->source_key){
            return false;
        }
        return $this->assistant->crud->retriever("about_page_videos","id",$sql,$sql_data);

    }

    public function create(){
        return $this->assistant->crud->creator("about_page_videos",$this->assistant->crud->prepare_insert_data($this->model,$this));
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

            /// source key duplicate  কিনা চেক করে নিতে হবে। // step 3
            if ($this->is_source_key_exist()){
                $debugger_instance->add_message("Source key already exist");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save
                $this->create();
                $this->id = $this->assistant->crud->last_insert_id();

                $debugger_instance->add_property('id',$this->id);

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_video();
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

            // যেহেতু edit request তাই Form data এর মধ্যে user_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// source key duplicate  কিনা চেক করে নিতে হবে। // step 3

            if ($this->is_source_key_exist()){
                $debugger_instance->add_message("Source key already exist");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update vendor
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("about_page_videos",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                $debugger_instance->add_property('id',$this->id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_video();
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

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->modifier("about_page_videos","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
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