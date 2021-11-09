<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 2:02 PM
 */

class ContactRequest
{
    public $model;
    public $assistant;

    use \Record\ContactRequest\Model\ContactRequestTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new Record\ContactRequest\Model\ContactRequest();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($mobile){
        $client_instance = new Client();

        $columns = $this->assistant->crud->columns_by_model(new Record\ContactRequest\Model\ContactRequestView());
        $sql = "where  active != :delete and contact_requests.mobile like :mobile";
        $data = array(
            ":mobile" => "%".substr($mobile,-10),
            ":delete" => 2,
        );

        $result = $this->assistant->crud->retriever("contact_requests",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }

        else{
            $this->active = 0;
            $this->assigned = 0;
        }

        return true;

    }

    public function get_contact_request(){
        return $this->assistant->crud->object_vars_by_model(new Record\ContactRequest\Model\ContactRequestView(),$this);
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("contact_requests");
        try{
//            $data_table->column_update("sender_name","profiles.name");
//            $data_table->column_update("bank_name","accounts_heads.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \Record\ContactRequest\Model\ContactRequestDataTableView());

        $sql = "
         where  contact_requests.active != :delete and $data_table->like_sql 
         $data_table->order_sql
         ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
        }
        $debugger->status = 1;
        return $debugger;

    }

    public function create(){

        return $this->assistant->crud->creator("contact_requests",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function assign(){
        $result = false;
        if (!$this->assigned){
            $result = $this->create();
        }
        return $result;
    }
    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'mobile'                  => 'required',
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
        $this->mobile = $_REQUEST['mobile'] ?? $this->mobile;
        $this->time = $this->assistant->time->current_time_stamp();
        return true;
    }
    public function save_record(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['mobile'] ?? $this->mobile);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save
                $this->assign();
                $this->id = $this->assistant->crud->last_insert_id();
                $debugger_instance->add_property('message',"Thank You for your request");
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
    public function request_confirm($id){
        $debugger_instance = new Debugger();
        try{
            $save = $this->assistant->crud->modifier("contact_requests","where id = :id",array(
                "updates" => array(
                    'active' => 1
                ),
                "condition_data" => array(
                    ":id" => $id
                )
            ));

            if ($save){
                $debugger_instance->status = 1;
                $debugger_instance->add_message('Changed has been saved');
            }


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
}