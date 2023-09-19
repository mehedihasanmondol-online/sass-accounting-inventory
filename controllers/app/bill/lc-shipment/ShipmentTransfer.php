<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class LCShipmentTransfer
{
    public $assistant;

    public $lCShipment_id;
    public $branch_id;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function is_transfer_assigned(){
        $lCShipment = new LCShipment($this->assistant->crud->connection);
        $lCShipment->update_properties($this->lCShipment_id,true);
        return $lCShipment->transfer;
    }

    public function transfer(){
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

            if ($this->is_transfer_assigned()){
                $debugger_instance->add_message("Transfer assigned");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                //update lCShipment
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("lCShipments",$sql,array(
                    "updates" => array(
                        "branch_id" => $this->branch_id,
                        "transfer" => 1,
                    ),
                    "condition_data" => array(
                        ":id" => $this->lCShipment_id
                    )
                ));

                $debugger_instance->data['lCShipment_id'] = $this->lCShipment_id;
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

    public function lCShipment_to_invoice_id_save(){
        $debugger_instance = new Debugger();
        try{
            $items = (new LCShipmentItem($this->assistant->crud->connection))->get_lCShipment_items_by_ids($_REQUEST['lCShipment_item_row_id'] ?? array());
            if ($items){
                $_REQUEST['issue_date'] = date("Y-m-d");
                $_REQUEST['receiver_id'] = "0";
                $_REQUEST['document_type'] = "invoice";
                $_REQUEST['document_type'] = "invoice";
                $_REQUEST['type_option'] = "draft";

                $_REQUEST['branch_item_id'] = array();
                $_REQUEST['rate'] = array();
                $_REQUEST['quantity'] = array();
                $_REQUEST['item_unit'] = array();
                $_REQUEST['lCShipment_item_row_id'] = array();

                foreach ($items as $item){
                    $_REQUEST['branch_item_id'][] = $item['branch_item_id'];
                    $_REQUEST['lCShipment_item_row_id'][] = $item['id'];
                    $_REQUEST['rate'][] = 0;
                    $_REQUEST['quantity'][] = $this->assistant->number->amount($item['quantity']);
                    $_REQUEST['item_unit'][] = $this->assistant->number->amount($item['unit_id']);
                }


                $sale_draft = (new SaleDraft($this->assistant->crud->connection))->add();
                if (!$sale_draft->status){
                    $debugger_instance->merge_issues_from_other($sale_draft);
                }
                else{
                    $debugger_instance->status = 1;
                }
            }

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }


    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'branch_id' => 'required',
            'lCShipment_id' => 'required',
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

    public function form_data_collection(){
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->lCShipment_id = $_REQUEST['lCShipment_id'] ?? $this->lCShipment_id;

        return true;
    }

}