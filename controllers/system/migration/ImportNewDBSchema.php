<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/31/2021
 * Time: 7:46 PM
 */
use Rah\Danpu\Dump;
use Rah\Danpu\Import;

class ImportNewDBSchema extends Connection
{
    public $assistant;

    public $file = "";

    public $tables = array();

    public function __construct($connection = null)
    {

        parent::__construct();

        $schema_db = new latest_db_for_schema_update();
        if ((new Server())->is_localhost()){
            $schema_db = new local_latest_db_for_schema_update();
        }
        $this->update_connection($schema_db->db_host,$schema_db->db_name,$schema_db->db_user_name,$schema_db->db_password);
        $this->host_of_db = $schema_db->db_host;
        $this->name_of_db = $schema_db->db_name;
        $this->name_of_db_user = $schema_db->db_user_name;
        $this->password_of_user = $schema_db->db_password;
        $this->assistant = new CommonAssistant($this->connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'file' => 'required|uploaded_file:0,10M',
            'file.name' => 'required|extension:sql',
        ];
        $rules = array_merge($rules,$update_rules);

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

    public function form_data_collection(){
        $this->file = $_FILES['file']['tmp_name'];
        return true;
    }

    public function save_new_data(){
        if ($this->file){
            $dump = new Dump;
            $dump
                ->file($this->file)
                ->dsn("$this->db_engine:dbname=$this->name_of_db;host=$this->host_of_db")
                ->user($this->name_of_db_user)
                ->pass($this->password_of_user)
                ->tmp((new ServerManagement())->tmp_directory());

            new Import($dump);
        }
    }

    public function import(){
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

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }


            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                (new ServerManagement())->clear_database($this);
                $this->save_new_data();

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message('import done');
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
}