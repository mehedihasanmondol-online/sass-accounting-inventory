<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/2/2022
 * Time: 1:49 PM
 */

class PipeLineToFinishGoods extends FinishGoods
{
    public $pipeline_document_id = "";

    public function convert_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',

        ];
        $validation = $validation_instance->validate($rules,array());
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function convert_form_data_collection(){
        $this->pipeline_document_id = $_REQUEST['document_id'] ?? $this->pipeline_document_id;
        return true;
    }

    public function save_finish_goods(){
        return $this->add();
    }

    public function convert(){
        $debugger_instance = new Debugger();
        try{
            $_REQUEST['pipeline_to_finish_goods'] = 1;
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->convert_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->convert_form_data_collection();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $save_finish_goods = $this->save_finish_goods();
                if(!$save_finish_goods->status){
                    $debugger_instance->merge_issues_from_other($save_finish_goods);
                }
                else{
                    (new PipeLine($this->assistant->crud->connection))->status_update($this->pipeline_document_id,1);

                    $this->save_activity($this->pipeline_document_id,"convert");

                    $debugger_instance->add_property("pipeline_document_id",$this->pipeline_document_id);
                    if (!$debugger_instance->issue_found()){
                        $debugger_instance->add_property('stock_updates',$save_finish_goods->stock_updates ?? array());

                        $debugger_instance->status = 1;
                        $transaction->status = 1;
                    }
                }



            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }
        return $debugger_instance;
    }

    public function pipeline_to_finish_goods_conversion_data($pipeline_id){
        $debugger = new Debugger();
        $debugger->data = array(
            "finish_goods" => array(),
            "pipeline_items" => array()
        );
        try{
            $debugger->data['pipeline_items'] = (new PipeLineItem($this->assistant->crud->connection))->get_manufacture_items($pipeline_id);
            $debugger->data['finish_goods'] = (new PipeLineItem($this->assistant->crud->connection))->get_manufacture_items($pipeline_id);
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }

}