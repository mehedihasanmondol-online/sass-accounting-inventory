<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 12:31 AM
 */

class PurchaseStockReceive
{
    public $model;
    public $assistant;

    public $document_id = "";
    public $issue_date = "";
    public $branch_item_ids = array();
    public $item_ids = array();
    public $purchase_item_ids = array();

    public $receive_items = array();
    public $requisition_items = array();
    public $manufacture = 0;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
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
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->purchase_item_ids = $_REQUEST['id'] ?? $this->purchase_item_ids;

        return true;
    }



    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_item_additional_fields_property();
        $setting_instance->update_required_document_property();
        $setting_instance->set_manufacture_item_additional_field();
        $setting_instance->update_property();

        foreach ($this->purchase_item_ids as $index => $id){
            $branch_item_id = $_REQUEST[$id."_branch_item_id"];
            $this->branch_item_ids[] = $branch_item_id;
            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $item_unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $purchase_item_instance = new PurchaseItem($this->assistant->crud->connection);
        $purchase_items = $purchase_item_instance->get_purchase_items($this->document_id);
        $item_stocks = $branch_item_instance->get_stocks($this->branch_item_ids);
        $items_units = $item_unit_instance->get_multiple_item_units($this->item_ids);

        $purchase_instance = new Purchase($this->assistant->crud->connection);
        $purchase_instance->update_properties($this->document_id);



        $this->manufacture = $setting_instance->is_manufacture_switch_on();

        $stock_type_instance = new ItemStockType();

        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }

        $branch_item_inventory_types = array();
        if ($this->manufacture){
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types($this->branch_item_ids);
        }

        $combined_stocks = array();
        if ($this->manufacture and $setting_instance->item_additional_fields['size']) {
            $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($this->branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes,
            "inventory_types" => $branch_item_inventory_types,
            "combined_stocks" => $combined_stocks,
        );


        foreach ($this->purchase_item_ids as $id_index => $purchase_item_id){
            $purchase_item = $array_instance->query_in_array($purchase_items,array(
                "id" => $purchase_item_id
            ));
            $stock_process = $_REQUEST[$purchase_item_id."_receive_select"] ?? false;
            if ($stock_process and $purchase_item){
                $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($purchase_item['branch_item_id'],"option"));

                $quantity = $_REQUEST[$purchase_item_id."_receive_quantity"] ?? 0;
                $expire_date = $_REQUEST[$purchase_item_id."_expire_date"] ?? "0000-00-00";
                $warranty_serials = $array_instance->remove_empty_elements(explode(",",$_REQUEST[$purchase_item_id."_warranty_serial"] ?? ''));
                if ($warranty_serials){
                    $quantity = count($warranty_serials);
                }
                $remark = $_REQUEST[$purchase_item_id."_remarks"] ?? '';

                $stock_item = $array_instance->query_in_array($item_stocks,array(
                    "branch_item_id" => $purchase_item['branch_item_id']
                ));
                if ($stock_item){
                    $flat_quantity = $item_unit_instance->item_unit_quantity($quantity,$purchase_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                        "item_id" => $item_id
                    )),$stock_item['default_unit_id']);
                    $arranged_data = array(
                        "branch_item_id" => $purchase_item['branch_item_id'],
                        "item_id" => $item_id,
                        "quantity" => $quantity,
                        "unit_id" => $purchase_item['unit_id'],
                        "branch_item_size_id" => $purchase_item['branch_item_size_id'],
                        "branch_item_inventory_type_id" => $purchase_item['branch_item_inventory_type_id'],
                        "rate" => $purchase_item['rate'],
                        "default_unit_id" => $stock_item['default_unit_id'],
                        "name" => $purchase_item['name'],
                        "shipment_item_row_id" => $purchase_item['shipment_item_row_id'],
                        "size" => '',
                        "inventory_type" => '',
                        "combined_stock_id" => '',
                        "flat_quantity" => $flat_quantity,
                        "remark" => $remark,
                        "batch" => $purchase_instance->batch,
                        "expire_date" => $expire_date,
                        "serials" => $warranty_serials,
                        "warranty_serial_ids" => array(),
                        "warranty_switch" => $stock_item['warranty_switch'],
                        "warranty_serial" => 0,
                        "row_id" => $purchase_item_id,
                    );


                    if ($flat_quantity > $purchase_item['receivable_quantity']){
                        throw new Exception("Too more adjustments in ".$stock_item['name']);
                    }

                    $stock_ids = array(
                        "branch_item_size_id" => $purchase_item['branch_item_size_id'],
                        "branch_item_inventory_type_id" => $purchase_item['branch_item_inventory_type_id'],
                        "branch_item_id" => $purchase_item['branch_item_id'],
                    );

                    $stock_validation = $stock_type_instance->validation($setting_instance,$stock_wise_data,$stock_item,$stock_ids,$flat_quantity,false);
                    foreach ($stock_validation as $key => $value){
                        $arranged_data[$key] = $value;
                    }

                    $this->receive_items[] = $arranged_data;


                }
                else{
                    throw new Exception("Stock item not found sl. ".($id_index  + 1));
                }

            }
        }

        if ($setting_instance->item_warranty) {
            foreach ($this->receive_items as $index => $item){
                if ($item['warranty_switch']){
                    if (!$item['serials']){
                        throw new Exception("Serial required of ".$item['name']);
                    }

                    $serials = (new ItemWarrantySerial($this->assistant->crud->connection))->get_multiple_item_warranty_serials_by_tags($item['serials']);
                    foreach ($item['serials'] as $serial){
                        if (!$array_instance->query_in_array($serials,array("warranty_serial" => $serial))){
                            throw new Exception(" Serial ($serial) not found of ".$item['name']);
                        }
                    }

                    $serial_ids = array();
                    foreach ($serials as $warranty_serial){
                        $serial_ids[] = $warranty_serial['id'];
                    }
                    $this->receive_items[$index]['warranty_serial_ids'] = $serial_ids;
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

        $validation = $validation_instance->validate($rules,array(),$this->receive_items);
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

                $receive_instance = new PurchaseReceive($this->assistant->crud->connection,$this->document_id,$this->receive_items);
                $delivered = $receive_instance->add();
                if ($delivered->status){
                    $debugger_instance->add_property("document_id",$this->document_id);
                    $debugger_instance->add_property("delivery_status",$delivered->delivery_status);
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