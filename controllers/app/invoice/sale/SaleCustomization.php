<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/8/2021
 * Time: 7:08 AM
 */

class SaleCustomization
{
    public $model;
    public $assistant;

    public $document_id = "";
    public $issue_date = "";
    public $branch_item_ids = array();
    public $item_ids = array();

    public $delivery_items = array();
    public $requisition_items = array();

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function invoice_customization(){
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


            ///if customization on
            $sale_instance = new Sale($this->assistant->crud->connection);

            $sale_data = $sale_instance->get_sale_document($this->document_id);
            $customization_switch = $sale_data['customization'] ?? 0;
            if (!$customization_switch){
                $debugger_instance->add_message('Customization has been off');
            }

            $this->form_item_data_collection();
            //// validate is delivery item,requisition item quantity value is valid
            $this->validate_quantity_of_items();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

//            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
//
//                $this->assistant->crud->connection = $transaction->connection;
//
//                $document_instance = new Document($this->assistant->crud->connection);
//                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_branch_id(),$this->receiver_id);
//                $this->document_id = $document_info->document_id;
//
//                /// save invoice sale information
//                $this->create();
//
//                //save invoice items information
//                $this->save_sale_items();
//
//                /// sale person  record
//                $this->sale_person_record();
//
//                // save document profs
//                $image_upload = $this->save_images();
//                if (!$image_upload->status){
//                    $debugger_instance->merge_issues_from_other($image_upload);
//                }
//                // save coordinators record
//                $this->save_coordinators();
//
//                /// save accounts entries
//                $generate_accounts = $this->generate_accounts();
//                if (!$generate_accounts->status){
//                    $debugger_instance->merge_issues_from_other($generate_accounts);
//                }
//
//                $debugger_instance->add_property("document_id",$this->document_id);
//                if (!$debugger_instance->issue_found()){
//                    $debugger_instance->status = 1;
//                    $transaction->status = 1;
//                }
//
//            },function ($transaction) use(&$debugger_instance){/// on error call back
//                $debugger_instance->add_error($transaction->error);
//            });

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }



        return $debugger_instance;
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_row_id' => 'required',
            'branch_item_id' => 'array|required',
            'branch_item_id.*' => 'required',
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
        $id_information_instance = new IdInformation();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? $this->branch_item_ids;

        foreach ($this->branch_item_ids as $branch_item_id){
            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }
        return true;
    }



    public function form_item_data_collection(){
        $array_instance = new ArrayAction();
        $logged_branch_id = $this->assistant->client->logged_branch_id();
        $item_unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        $sale_items = $sale_item_instance->get_sale_items($this->document_id);
        $item_stocks = $branch_item_instance->get_stocks($this->branch_item_ids);
        $items_units = $item_unit_instance->get_multiple_item_units($this->item_ids);

        foreach ($this->branch_item_ids as $branch_item_index => $branch_item_id){
            $sale_item = $array_instance->query_in_array($sale_items,array(
                "branch_item_id" => $branch_item_id
            ));
            $stock_process = $_REQUEST[$branch_item_id."_stock_out_select"] ?? false;
            if ($stock_process and $sale_item){
                $centers = $_REQUEST[$branch_item_id."_stock_out_center"] ?? array();
                $center_quantities = $_REQUEST[$branch_item_id."_stock_out_quantity"] ?? array();
                foreach ($centers as $index => $center_id){
                    $quantity = $center_quantities[$index] ?? 0;
                    if ($logged_branch_id == $center_id){
                        $stock_item = $array_instance->query_in_array($item_stocks,array(
                            "branch_item_id" => $branch_item_id
                        ));

                        if ($stock_item){
                            $flat_quantity = $item_unit_instance->item_unit_quantity($quantity,$sale_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                                "item_id" => $this->item_ids[$branch_item_index]
                            )),$stock_item['default_unit_id']);
                            $this->delivery_items[] = array(
                                "branch_item_id" => $branch_item_id,
                                "branch_id" => $center_id,
                                "quantity" => $quantity,
                                "unit_id" => $sale_item['unit_id'],
                                "rate" => $sale_item['rate'],
                                "invoice_bonus_available" => $sale_item['bonus_quantity'] ? 1 : 0,
                                "flat_quantity" => $flat_quantity
                            );

                            if ($sale_item['stock'] < $flat_quantity){
                                throw new Exception("Stock out of ".$sale_item['name']);
                            }
                            if ($flat_quantity > $sale_item['adjustable_quantity']){
                                throw new Exception("Too more adjustments in ".$sale_item['name']);
                            }
                        }
                        else{
                            throw new Exception("Stock item not found of ".$sale_item['name']);
                        }
                    }
                }

            }
        }
    }
    public function validate_quantity_of_items(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            '*.quantity'            => 'required|numeric|positive_number',
        ];

        $validation = $validation_instance->validate($rules,array(),$this->delivery_items);
        if (!$validation->status){
            $debugger_instance->add_message('Delivery data error');
            $debugger_instance->messages = $validation->messages;
        }

        if (!$debugger_instance->issue_found()){
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }
}