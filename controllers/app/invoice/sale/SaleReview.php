<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/8/2021
 * Time: 7:08 AM
 */

class SaleReview
{
    public $model;
    public $assistant;

    public $document_id = "";

    public $branch_item_ids = array();
    public $sale_item_ids = array();
    public $item_ids = array();
    public $items = array();

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function save_item_reviews(){
        $item_review_instance = new ItemReview($this->assistant->crud->connection);

        foreach ($this->items as $item){
            if ($item['review'] or $item['rating']){
                $item_review_instance->branch_item_id = $item['branch_item_id'];
                $item_review_instance->review = $item['review'];
                $item_review_instance->rating = $item['rating'];
                $item_review_instance->active = 1;
                $item_review_instance->document_id = $this->document_id;
                $item_review_instance->time = $this->assistant->time->current_time_stamp();
                $item_review_instance->create();
            }

        }
    }


    public function save_review(){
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

                $this->save_item_reviews();

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){

                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
                $debugger_instance->status = 0;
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
            'document_id' => 'required',
            'id' => 'array|required',
            'id.*' => 'required',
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
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->sale_item_ids = $_REQUEST['id'] ?? $this->sale_item_ids;
        return true;
    }



    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $logged_branch_id = $this->assistant->client->logged_branch_id();


        foreach ($this->sale_item_ids as $index => $id){
            $branch_item_id = $_REQUEST[$id."_branch_item_id"];
            $this->branch_item_ids[] = $branch_item_id;
        }

        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        $sale_items = $sale_item_instance->get_sale_items($this->document_id);

        foreach ($this->sale_item_ids as $id_index => $sale_item_id){
            $sale_item = $array_instance->query_in_array($sale_items,array(
                "id" => $sale_item_id
            ));

            $stock_process = $_REQUEST[$sale_item_id."_review_select"] ?? false;
            if ($stock_process and $sale_item){
                if (!$sale_item['review']){
                    $this->items[] = array(
                        "branch_item_id" => $sale_item['branch_item_id'],
                        "rating" => $_REQUEST['rating'][$id_index] ?? 0,
                        "review" => $_REQUEST['review'][$id_index] ?? '',
                    );
                }


            }
        }

    }

}