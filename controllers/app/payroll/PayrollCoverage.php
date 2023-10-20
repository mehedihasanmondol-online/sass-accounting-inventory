<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class PayrollCoverage
{
    public $model;
    public $assistant;
    public $coverage_from = '';
    public $coverage_to = '';

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("admins");
        try{
            $data_table->column_update("coverage_from","admin_from.name");
            $data_table->column_update("coverage_to","admin_to.name");
            $data_table->column_update("designation_from","designation_tag.tag");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\Admin\Model\AdminCoverageDataTableView());

        $sql = "
        left join profiles as admin_from on admin_from.user_id = admins.user_id 
        left join profiles as admin_to on admin_to.user_id = admins.proxy_user_id 
        
        
        left join tags as designation_tag on designation_tag.id = admins.designation 
        
        where  admins.proxy = :active 
         ";
        $data = array(
            ":active" => 1,
        );

        if ($data_table->search_fields && $data_table->like_sql){
            $sql .= "  and $data_table->like_sql  ";
        }

        $sql .= "
         $data_table->order_sql ";

        $data = array_merge($data,$data_table->sql_bind_data);


        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        $debugger->status = 1;
        return $debugger;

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

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update admin proxy
                $sql = "where user_id = :user_id ";
                $this->assistant->crud->modifier("admins",$sql,array(
                    "updates" => array(
                        "proxy" => 1,
                        "proxy_user_id" => $this->coverage_to,
                    ),
                    "condition_data" => array(
                        ":user_id" => $this->coverage_from
                    )
                ));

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
    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'coverage_from'                  => 'required',
            'coverage_to'                  => 'required',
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

        $this->coverage_from = $_REQUEST['coverage_from'] ?? $this->coverage_from;
        $this->coverage_to = $_REQUEST['coverage_to'] ?? $this->coverage_to;

        return true;
    }



}