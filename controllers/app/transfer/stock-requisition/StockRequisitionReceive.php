<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 12:45 PM
 */

class StockRequisitionReceive
{
    public $assistant;

    use ActivityActionTrait;

    public $document_id = "";
    public $document_type_option_id = 69;
    public $document_type_id = 8;

    public $table_name = "stock_requisitions";

    public $settings;
    public $manufacture = 0;
    public $items = array();
    public $branch_item_ids = array();
    public $delivery_status = 0;
    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();
    }


    public function form_item_data_collection()
    {
        $receive_ids = $_REQUEST['id'];
        foreach ($receive_ids as $index => $receive_id){
            $quantity = $_REQUEST['quantity'][$index];

            $current_item = array(
                "quantity" => $quantity,
                "row_id" => $receive_id,
            );

            $this->items[] = $current_item;

        }

    }

    public function form_data_collection()
    {
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;


        $transfer_instance = new StockRequisition($this->assistant->crud->connection);
        $transfer_instance->update_properties($this->document_id);
        if ($transfer_instance->confirmation){
            throw new Exception("Already confirmed");
        }


    }

    public function update_items(){

        foreach ($this->items as $item){
            $this->update_delivered_quantity($item['quantity'],$item['row_id']);

        }
    }


    public function transfer_confirmation(){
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
                $this->update_items();

                /// confirmation status update of transfer document
                (new StockRequisition($this->assistant->crud->connection))->update_fields($this->document_id,array(
                    "confirmation" => 1,
                    "delivery_status" => 0
                ));


                $this->save_activity($this->document_id,"confirm");

                $debugger_instance->add_property("document_id",$this->document_id);
                $debugger_instance->add_property("receive_status",1);
                if (!$debugger_instance->issue_found()){
//                    $debugger_instance->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks($this->branch_item_ids));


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

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            //// transfer items
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",

            'quantity' => 'array|required',
            "quantity.*" => "required",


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


    public function update_fields($document_id,$updates){

        return $this->assistant->crud->modifier("bill_receives","where 
        document_id = :document_id 
        
         ",array(
            "updates" => $updates,
            "condition_data" => array(
                ":document_id" => $document_id,
            )

        ));
    }
    public function update_delivered_quantity($quantity,$id){

        return $this->assistant->crud->modifier("stock_requisition_items","where 
        id = :id 
         ",array(
            "updates" => array(
                "delivered_quantity" => $quantity
            ),
            "condition_data" => array(
                ":id" => $id,
            )

        ));
    }


}