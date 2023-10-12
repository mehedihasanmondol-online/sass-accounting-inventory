<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 1:28 PM
 */

class ManufactureWorkflowOperation
{
    public $model;
    public $assistant;

    use \App\ManufactureWorkflowOperation\Model\ManufactureWorkflowOperationTrait;

    public $table_name = "manufacture_workflow_operations";

    public $actions = array();

    public function __construct($connection = null)
    {
        $this->model = new App\ManufactureWorkflowOperation\Model\ManufactureWorkflowOperation();
        $this->assistant = new CommonAssistant($connection);


    }

    public function update_properties($id,$items=false){
        $columns = $this->assistant->crud->columns_by_model(new \App\ManufactureWorkflowOperation\Model\ManufactureWorkflowOperationView());
        $sql = "
        where manufacture_workflow_operations.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("manufacture_workflow_operations",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($items){
            $this->actions = (new ManufactureWorkflowOperationAction($this->assistant->crud->connection))->get_manufacture_workflow_operation_actions($this->id);
            foreach ($this->actions as $index => $action){
                $this->actions[$index]['notes'] = $action['notes'] ? explode(",",$action['notes']) : array();
            }
        }


        return true;

    }

    public function get_operations($template_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\ManufactureWorkflowOperation\Model\ManufactureWorkflowOperationView());
        $sql = "
        where manufacture_workflow_operations.template_id = :template_id and active != :delete";
        $data = array(
            ":template_id" => $template_id,
            ":delete" => 2,
        );

        return $this->assistant->crud->retriever("manufacture_workflow_operations",$columns,$sql,$data,true);
    }

    public function get_copy_operations($template_row_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ManufactureWorkflowOperation\Model\ManufactureWorkflowOperationCopyView());
        $sql = " 
        where manufacture_workflow_operations.template_id = :template_row_id";
        $data = array(
            ":template_row_id" => $template_row_id,
        );
        return $result = $this->assistant->crud->retriever("manufacture_workflow_operations",$columns,$sql,$data,true);
    }


    public function get_template(){
      return $this->assistant->crud->object_vars_by_model(new \App\ManufactureWorkflowOperation\Model\ManufactureWorkflowOperationPropertyView(),$this);

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            "template_id" => "required",
            "operation_name" => "required",

            //// actions
            'admin_id' => 'array|required',
            "admin_id.*" => "required",
            "action_name" => "array",
            "action_name.*" => "required",
            "start_date" => "array",
            "start_date.*" => "required",
            "end_date" => "array",
            "end_date.*" => "required",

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


    public function form_item_data_collection(){

        $status_list = $_REQUEST['status'] ?? array();
        $notes = $_REQUEST['note'] ?? array();
        foreach (($_REQUEST['admin_id'] ?? array()) as $index => $admin_id){
            $item = array(
                "admin_id" => $admin_id,
                "action_name" => $_REQUEST['action_name'][$index],
                "start_date" => $_REQUEST['start_date'][$index],
                "end_date" => $_REQUEST['end_date'][$index],
                "status" => $status_list[$index] ?? 0,
                "comment" => '',
                "notes" => (new ArrayAction())->remove_empty_elements(explode(",",($notes[$index] ?? ''))),
            );


            if ($item['notes']){
                $item['comment'] = array_reverse($item['notes'])[0];
            }

            $this->actions[] = $item;
        }

    }


    public function form_data_collection(){

        $this->operation_name = $_REQUEST['operation_name'] ?? $this->operation_name;
        $this->template_id = $_REQUEST['template_id'] ?? $this->template_id;
        $this->time = $this->assistant->time->current_time_stamp();
        return true;
    }

    public function save_items(){

        $action_instance = new ManufactureWorkflowOperationAction($this->assistant->crud->connection);
        $action_note_instance = new ManufactureWorkflowOperationActionNote($this->assistant->crud->connection);
        $action_instance->operation_id = $this->id;
        $current_time = $this->assistant->time->current_time_stamp();
        foreach ($this->actions as $item){

            $action_instance->admin_id = $item['admin_id'];
            $action_instance->action_name = $item['action_name'];
            $action_instance->start_date = $item['start_date'];
            $action_instance->end_date = $item['end_date'];
            $action_instance->comment = $item['comment'];
            $action_instance->status = $item['status'];
            $action_instance->create();
            $action_instance->id = $action_instance->assistant->crud->last_insert_id();

            if ($item['notes']){
                foreach ($item['notes'] as $note){
                    $action_note_instance->action_id = $action_instance->id;
                    $action_note_instance->note = $note;
                    $action_note_instance->operation_id = $action_instance->operation_id;
                    $action_note_instance->time = $current_time;
                    $action_note_instance->create();
                }

            }
        }


        return true;
    }


    public function create(){
        //save
        $this->assistant->crud->creator("manufacture_workflow_operations",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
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

            if($this->is_operation_name_exist()){
                $debugger_instance->add_message('Operation name exist');
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                /// save invoice draft information
                $this->create();


                //save items
                $this->save_items();

//                (new ManufactureTemplate($this->assistant->crud->connection))->update_fields($this->template_id,array(
//                    "workflow" => 1
//                ));
                $debugger_instance->add_property("operation_id",$this->id);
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

            // যেহেতু edit request তাই Form data এর মধ্যে item_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();
            $this->form_item_data_collection();

            if($this->is_operation_name_exist()){
                $debugger_instance->add_message('Operation name exist');
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                //update template
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("manufacture_workflow_operations",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array("template_id")),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                ///remove before actions
                (new ManufactureWorkflowOperationAction($this->assistant->crud->connection))->remove_manufacture_workflow_operation_actions($this->id);
                (new ManufactureWorkflowOperationActionNote($this->assistant->crud->connection))->remove_manufacture_workflow_operation_action_notes($this->id);

                //save items
                $this->save_items();

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message('Manufacture Template updated');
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

    public function is_operation_name_exist(){
        if (!$this->operation_name){
            return false;
        }
        $sql = " where operation_name = :operation_name and template_id = :template_id and active != :delete ";

        $sql_data = array(
            ":operation_name" => $this->operation_name,
            ":template_id" => $this->template_id,
            ":delete" => 2,
        );

        /// editable is true code will be with not self item id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("manufacture_workflow_operations","id",$sql,$sql_data,false);

    }

    public function is_operation_exist($template_id){

        $sql = " where template_id = :template_id and active != :delete ";

        $sql_data = array(
            ":template_id" => $template_id,
            ":delete" => 2,
        );

        return $this->assistant->crud->retriever("manufacture_workflow_operations","id",$sql,$sql_data,false);

    }


    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("manufacture_workflow_operations","where id = :id",array(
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