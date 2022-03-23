<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 12:31 AM
 */

class PurchaseCustomization
{
    public $model;
    public $assistant;

    public $document_id = "";
    public $issue_date = "";
    public $branch_item_ids = array();
    public $item_ids = array();

    public $return_items = array();
    public $requisition_items = array();

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }
    


    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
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
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_item_additional_fields_property();
        $item_unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_items = $purchase_item_instance->get_purchase_items($this->document_id);
        $item_stocks = $branch_item_instance->get_stocks($this->branch_item_ids);
        $items_units = $item_unit_instance->get_multiple_item_units($this->item_ids);

        $stock_types = (new ItemStockType())->types;

        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes
        );


        foreach ($this->branch_item_ids as $branch_item_index => $branch_item_id){
            $purchase_item = $array_instance->query_in_array($purchase_items,array(
                "branch_item_id" => $branch_item_id
            ));
            $stock_process = $_REQUEST[$branch_item_id."_return_select"] ?? false;
            if ($stock_process and $purchase_item){
                $quantity = $_REQUEST[$branch_item_id."_return_quantity"] ?? 0;
                $remark = $_REQUEST[$branch_item_id."_remarks"] ?? '';

                $stock_item = $array_instance->query_in_array($item_stocks,array(
                    "branch_item_id" => $branch_item_id
                ));


                if ($stock_item){
                    $flat_quantity = $item_unit_instance->item_unit_quantity($quantity,$purchase_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                        "item_id" => $this->item_ids[$branch_item_index]
                    )),$stock_item['default_unit_id']);
                    $arranged_data = array(
                        "branch_item_id" => $branch_item_id,
                        "item_id" => $this->item_ids[$branch_item_index],
                        "quantity" => $quantity,
                        "unit_id" => $purchase_item['unit_id'],
                        "branch_item_size_id" => $purchase_item['branch_item_size_id'],
                        "rate" => $purchase_item['rate'],
                        "default_unit_id" => $stock_item['default_unit_id'],
                        "name" => $purchase_item['name'],
                        "size" => '',
                        "flat_quantity" => $flat_quantity,
                        "remark" => $remark,
                    );



                    if ($flat_quantity > $purchase_item['returnable_quantity']){
                        throw new Exception("Too more adjustments in ".$stock_item['name']);
                    }

                    $stock_ids = array(
                        "branch_item_size_id" => $purchase_item['branch_item_size_id'],
                        "branch_item_id" => $branch_item_id,
                    );

                    if ($setting_instance->stock_additional_filed_switch($setting_instance->item_additional_fields,$stock_types)){
                        foreach ($stock_types as $stock_type_item){
                            $stocks = $stock_wise_data[$stock_type_item['data_list_key']];

                            $filter_array = array(
                                $stock_type_item['column_name'] => $stock_ids[$stock_type_item['column_name']]
                            );

                            $expected_stock = $array_instance->query_in_array($stocks,$filter_array);
                            $stock_amount = $expected_stock['stock'] ?? 0;

                            if ($stock_amount < $flat_quantity){
                                throw new Exception("Stock out of ".$stock_item['name']." - ".$expected_stock[$stock_type_item['name_column']]);
                            }
                            $arranged_data[$stock_type_item['name_column']] = $expected_stock[$stock_type_item['name_column']];

                        }
                    }

                    else{
                        if ($stock_item['stock'] < $flat_quantity){
                            throw new Exception("Stock out of ".$stock_item['name']);
                        }
                    }

                    $this->return_items[] = $arranged_data;


                }
                else{
                    throw new Exception("Stock item not found of ".$stock_item['name']);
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

        $validation = $validation_instance->validate($rules,array(),$this->return_items);
        if (!$validation->status){
            $debugger_instance->add_message('Delivery data error');
            $debugger_instance->messages = $validation->messages;
        }

        if (!$debugger_instance->issue_found()){
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function purchase_customization(){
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
            $purchase_instance = new Purchase($this->assistant->crud->connection);

            $purchase_data = $purchase_instance->get_purchase_document($this->document_id);
            $customization_switch = $purchase_data['customization'] ?? 0;
            if (!$customization_switch){
                $debugger_instance->add_message('Customization has been off');
            }

            $this->form_item_data_collection();
            //// validate is delivery item,requisition item quantity value is valid
            $this->validate_quantity_of_items();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            $validate_item_quantity = $this->validate_quantity_of_items();
            if (!$validate_item_quantity->status){
                $debugger_instance->merge_issues_from_other($validate_item_quantity);
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$purchase_data){
                $this->assistant->crud->connection = $transaction->connection;

                $return_instance = new PurchaseReturn($this->assistant->crud->connection,$this->document_id,$this->return_items);
                $delivered = $return_instance->add();
                if ($delivered->status){
                    $debugger_instance->add_property("document_id",$this->document_id);
                    if (!$debugger_instance->issue_found()){
                        $debugger_instance->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks($this->branch_item_ids));


                        $debugger_instance->status = 1;
                        $transaction->status = 1;
                    }
                }
                else{
                    $debugger_instance->merge_issues_from_other($delivered);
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