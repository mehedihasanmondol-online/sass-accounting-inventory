<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:37 AM
 */

class ManufactureTemplateCopy
{
    public $assistant;

    public $template_id = "";
    public $template_name = "";
    public $job_template_id = "";
    public $new_template_id = "";
    public $customer_id = "";
    public $workflow_start_date = "";
    public $workflow_end_date = "";

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }


    
    public function create(){
        //save undelivered draft
        $this->assistant->crud->creator("manufacture_templates",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }


    public function copy_template_table(){
        $instance = new ManufactureTemplate($this->assistant->crud->connection);
        $instance->update_properties($this->template_id);
        foreach (get_object_vars(new \App\ManufactureTemplate\Model\ManufactureTemplate()) as $key => $value){
            if ($value){
                $this->$key = $instance->$key;
            }
        }
        $instance->job_title = $this->template_name;
        $instance->template_id = $this->job_template_id;
        $instance->customer_id = $this->customer_id;
        $instance->workflow_start_date = $this->workflow_start_date;
        $instance->workflow_end_date = $this->workflow_end_date;
        $instance->create();

        $this->new_template_id = $instance->id;

    }


    public function copy_template_raw_material_item_table(){
        $item_instance = new ManufactureTemplateRawMaterialItem($this->assistant->crud->connection);
        $items = $item_instance->get_copy_manufacture_template_raw_materials($this->template_id);

        foreach ($items as $item){
            foreach (get_object_vars(new \App\ManufactureTemplateRawMaterial\Model\ManufactureTemplateRawMaterialCopyView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $item_instance->$key = $item[$key];
                }
            }
            $item_instance->template_row_id = $this->new_template_id;
            $item_instance->create();
        }

    }
    
    public function copy_template_finish_good_item_table(){
        $item_instance = new ManufactureTemplateFinishGoodsItem($this->assistant->crud->connection);
        $items = $item_instance->get_copy_manufacture_template_finish_goods($this->template_id);

        foreach ($items as $item){
            foreach (get_object_vars(new \App\ManufactureTemplateFinishGoods\Model\ManufactureTemplateFinishGoodsCopyView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $item_instance->$key = $item[$key];
                }
            }
            $item_instance->template_row_id = $this->new_template_id;
            $item_instance->create();
        }

    }

    public function copy_template_pipeline_item_table(){
        $item_instance = new ManufactureTemplatePipeLineItem($this->assistant->crud->connection);
        $items = $item_instance->get_copy_manufacture_template_pipeline_items($this->template_id);

        foreach ($items as $item){
            foreach (get_object_vars(new \App\ManufactureTemplatePipeLineItem\Model\ManufactureTemplatePipelineItemCopyView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $item_instance->$key = $item[$key];
                }
            }
            $item_instance->template_row_id = $this->new_template_id;
            $item_instance->create();
        }

    }

    public function copy_template_operations(){
        $item_instance = new ManufactureWorkflowOperation($this->assistant->crud->connection);
        $action_instance = new ManufactureWorkflowOperationAction($this->assistant->crud->connection);
        $items = $item_instance->get_copy_operations($this->template_id);


        foreach ($items as $item){
            foreach (get_object_vars(new \App\ManufactureWorkflowOperation\Model\ManufactureWorkflowOperationCopyView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $item_instance->$key = $item[$key];
                }
            }
            $item_instance->template_id = $this->new_template_id;
            $item_instance->create();


            $action_items = $action_instance->get_copy_operation_actions($item['id']);
            foreach ($action_items as $action_item){
                foreach (get_object_vars(new \App\ManufactureWorkflowOperationAction\Model\ManufactureWorkflowOperationActionCopyView()) as $key => $value){
                    if ($value and ($action_item[$key] ?? '')){
                        $action_instance->$key = $action_item[$key];
                    }
                }
                $action_instance->operation_id = $item_instance->id;
                $action_instance->create();
            }


        }

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            "template_id" => "required",
            "template_name" => "required",
            "workflow_start_date" => "required|date",
            "workflow_end_date" => "required|date",
            "customer_id" => "required",
            "id" => "required",
        ];

        $validation = $validation_instance->validate($rules,array(
            "template_name" => "Job title is required"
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

        $this->job_template_id = $_REQUEST['template_id'] ?? $this->template_id;
        $this->template_id = $_REQUEST['id'] ?? $this->template_id;
        $this->template_name = $_REQUEST['template_name'] ?? $this->template_name;
        $this->customer_id = $_REQUEST['customer_id'] ?? $this->customer_id;
        $this->workflow_end_date = $_REQUEST['workflow_end_date'] ?? $this->workflow_end_date;
        $this->workflow_start_date = $_REQUEST['workflow_start_date'] ?? $this->workflow_start_date;

        return true;
    }
    

   


    public function add(){
        $this->template_id = $_REQUEST['id'];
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
            $template_instance = new ManufactureTemplate($this->assistant->crud->connection);
            $template_instance->template_id = $this->job_template_id;
            if($template_instance->is_template_id_exist()){
                $debugger_instance->add_message('Template id exist');
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;
                /// save information
                $this->copy_template_table();
                $this->copy_template_raw_material_item_table();
                $this->copy_template_finish_good_item_table();
                $this->copy_template_pipeline_item_table();
                $this->copy_template_operations();

                $debugger_instance->data['id'] = $this->new_template_id;


                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message('Saved new BOM');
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