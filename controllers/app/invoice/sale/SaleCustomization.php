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
    public $sale_item_ids = array();
    public $item_ids = array();

    public $delivery_items = array();
    public $requisition_items = array();
    public $receiver_id = "";
    public $invoice_member_id = "";
    public $invoice_due_amount = 0;
    public $invoice_total_amount = 0;
    public $invoice_payment_status = 0;
    public $invoice_delivery_status = 0;
    public $invoice_issue_date = "0000-00-00";
    public $invoice_customer_name = "";
    public $manufacture = 0;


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
            if ($sale_data){
                $this->invoice_member_id = $sale_data['member_id'];
                $this->receiver_id = $sale_data['receiver_id'];
                $this->invoice_due_amount = $sale_data['payment_amount'];
                $this->invoice_total_amount = $sale_data['net_payable_amount'];
                $this->invoice_payment_status = $sale_data['payment_status'];
                $this->invoice_issue_date = $sale_data['date_format_issue_date'];
                $this->invoice_customer_name = $sale_data['receiver_company_name'];
            }

            if ($sale_instance->settings->invoice_optional_inputs['challan_if_paid'] and $this->invoice_payment_status != 1){
                $debugger_instance->add_message("Delivery not allow! Because invoice payment pending.");
            }



            $customization_switch = $sale_data['customization'] ?? 0;
            if (!$customization_switch){
//                $debugger_instance->add_message('Customization has been off');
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

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$sale_data){
                $this->assistant->crud->connection = $transaction->connection;

                $delivery_challan_instance = new DeliveryChallan($this->assistant->crud->connection,$this->document_id,$this->delivery_items);
                $delivery_challan_instance->doctor = $sale_data['doctor_id'] ?? '';
                $delivery_challan_instance->sale_person = $sale_data['sale_person_id'];
                $delivery_challan_instance->sales_coordinator_ids = explode(",",$sale_data['coordinator_ids']);
                $delivered = $delivery_challan_instance->add();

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
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->sale_item_ids = $_REQUEST['id'] ?? $this->sale_item_ids;

        return true;
    }



    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $setting_instance->update_item_additional_fields_property();
        $setting_instance->update_required_document_property();
        $setting_instance->set_manufacture_item_additional_field();
        $this->manufacture = $setting_instance->is_manufacture_switch_on();
        $array_instance = new ArrayAction();
        $logged_branch_id = $this->assistant->client->logged_branch_id();


        foreach ($this->sale_item_ids as $index => $id){
            $branch_item_id = $_REQUEST[$id."_branch_item_id"];
            $this->branch_item_ids[] = $branch_item_id;
            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }



        $item_unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        $sale_items = $sale_item_instance->get_sale_items($this->document_id);
        $item_stocks = $branch_item_instance->get_stocks($this->branch_item_ids);
        $items_units = $item_unit_instance->get_multiple_item_units($this->item_ids);

        $stock_type_instance = new ItemStockType();

        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']['active']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }
        
        $branch_item_inventory_types = array();
        if ($this->manufacture){
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types($this->branch_item_ids);
        }

        $combined_stocks = array();
        if ($this->manufacture and $setting_instance->item_additional_fields['size']['active']) {
            $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($this->branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes,
            "inventory_types" => $branch_item_inventory_types,
            "combined_stocks" => $combined_stocks,
        );
        

        foreach ($this->sale_item_ids as $id_index => $sale_item_id){

            $sale_item = $array_instance->query_in_array($sale_items,array(
                "id" => $sale_item_id
            ));

            $stock_process = $_REQUEST[$sale_item_id."_stock_out_select"] ?? false;
            if ($stock_process and $sale_item){
                $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($sale_item['branch_item_id'],"option"));

                $centers = $_REQUEST[$sale_item_id."_stock_out_center"] ?? array();
                $center_quantities = $_REQUEST[$sale_item_id."_stock_out_quantity"] ?? array();
                $warranty_serials = $_REQUEST[$sale_item_id."_warranty_serial"] ?? '';
                $warranty_days = $_REQUEST[$sale_item_id."_warranty_day"] ?? '';
                foreach ($centers as $index => $center_id){
                    $quantity = $center_quantities[$index] ?? 0;
                    $warranty_day = $warranty_days[$index] ?? 0;

                    $serials = $array_instance->remove_empty_elements(explode(",",$warranty_serials[$index] ?? ''));

                    if ($serials){
                        $quantity = count($serials);
                    }
                    if ($logged_branch_id == $center_id){
                        $stock_item = $array_instance->query_in_array($item_stocks,array(
                            "branch_item_id" => $sale_item['branch_item_id']
                        ));

                        if ($stock_item){
                            if ($setting_instance->item_warranty) {
                                if (isset($_REQUEST['auto_generate_warranty'])) {
                                    $warranty_day = $stock_item['warranty_day'];
                                }
                            }

                            $flat_quantity = $item_unit_instance->item_unit_quantity($quantity,$sale_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                                "item_id" => $item_id
                            )),$stock_item['default_unit_id']);

                            $flat_rate = $item_unit_instance->item_unit_quantity($sale_item['rate'],$sale_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                                "item_id" => $item_id
                            )),$stock_item['default_unit_id']);

                            $delivery_item = array(
                                "branch_item_id" => $sale_item['branch_item_id'],
                                "item_id" => $item_id,
                                "branch_id" => $center_id,
                                "quantity" => $quantity,
                                "serials" => $serials,
                                "unit_id" => $sale_item['unit_id'],
                                "branch_item_size_id" => $sale_item['branch_item_size_id'] ?? '',
                                "branch_item_inventory_type_id" => $sale_item['branch_item_inventory_type_id'] ?? '',
                                "rate" => $sale_item['rate'],
                                "weight_per_unit" => $stock_item['weight_per_unit'],
                                "default_unit_id" => $stock_item['default_unit_id'],
                                "warranty_switch" => $stock_item['warranty_switch'],
                                "name" => $sale_item['name'],
                                "size" =>  '',
                                "inventory_type" => '',
                                "combined_stock_id" => '',
                                "invoice_bonus_available" => $sale_item['bonus_quantity'] ? 1 : 0,
                                "flat_quantity" => $flat_quantity,
                                "flat_rate" => $flat_rate,
                                "bonus_quantity" => 0,
                                "batch" => "",
                                "expire_date" => "",
                                "warranty_serial" => 0,
                                "warranty_expire" => $this->assistant->time->next_time($warranty_day,0,0,"Y-m-d",$this->issue_date." 00:00:00"),
                                "warranty_serial_ids" => array(),
                            );

                            $stock_ids = array(
                                "branch_item_size_id" => $sale_item['branch_item_size_id'],
                                "branch_item_id" => $sale_item['branch_item_id'],
                                "branch_item_inventory_type_id" => $sale_item['branch_item_inventory_type_id'],
                                
                            );

                            $stock_validation = $stock_type_instance->validation($setting_instance,$stock_wise_data,$stock_item,$stock_ids,$flat_quantity);
                            foreach ($stock_validation as $key => $value){
                                $delivery_item[$key] = $value;
                            }

                            $this->delivery_items[] = $delivery_item;


                            if ($flat_quantity > $sale_item['adjustable_quantity']){
                                throw new Exception("Too more adjustments in ".$sale_item['name']);
                            }
                        }
                        else{
                            throw new Exception("Stock item not found sl.  "+($id_index + 1));
                        }
                    }
                }

            }
        }


        if ($setting_instance->item_warranty) {
            if (isset($_REQUEST['auto_generate_warranty'])){
                $stock_adjustments = (new DocumentBaseStock($this->assistant->crud->connection))->expected_adjustment_records($this->delivery_items,$this->assistant->client->logged_branch_id());

                foreach ($this->delivery_items as $index => $delivery_item){
                    $additional_stock_id = '';
                    if ($setting_instance->item_additional_fields['size']['active'] and $setting_instance->is_manufacture_switch_on()){
                        $additional_stock_id = $delivery_item['combined_stock_id'];
                    }
                    elseif ($setting_instance->item_additional_fields['size']['active']){
                        $additional_stock_id = $delivery_item['branch_item_size_id'];

                    }
                    elseif ($setting_instance->is_manufacture_switch_on()){
                        $additional_stock_id = $delivery_item['branch_item_inventory_type_id'];

                    }

                    $stock_adjustment = $array_instance->query_in_array($stock_adjustments,array(
                        "branch_item_id" => $delivery_item['branch_item_id'],
                        "additional_stock_id" => $additional_stock_id,
                    ));

                    $warranty_serial_ids = array();
                    foreach ($stock_adjustment['adjustment_items'] as $item){
                        $warranty_serial_ids[] = $item['warranty_serial'];
                    }
                    $this->delivery_items[$index]['warranty_serial_ids'] = $warranty_serial_ids;
                }

            }
            else{
                foreach ($this->delivery_items as $index => $item){
                    if ($item['warranty_switch']){
                        if (!$item['serials']){
                            throw new Exception("Serial required of ".$item['name']);
                        }
                        if ($item['quantity'] != count($item['serials'])){
                            throw new Exception("Serial not matched with quantity of ".$item['name']);
                        }



                        $serials = (new ItemWarrantySerial($this->assistant->crud->connection))->get_multiple_item_warranty_serials_by_tags($item['serials']);
                        foreach ($item['serials'] as $serial){
                            if (!$array_instance->query_in_array($serials,array("warranty_serial" => $serial))){
                                throw new Exception(" Serial ($serial) not found of ".$item['name']);
                            }
                        }
                        foreach ($serials as $warranty_serial){
                            $this->delivery_items[$index]['warranty_serial_ids'][] = $warranty_serial['id'];
                        }
                    }
                }
            }




        }


        if ($setting_instance->item_additional_fields['batch']['active']) {
            $stock_adjustments = (new DocumentBaseStock($this->assistant->crud->connection))->expected_adjustment_records($this->delivery_items,$this->assistant->client->logged_branch_id());

            $batch_wise_items = array();

            foreach ($this->delivery_items as $delivery_item){
                $additional_stock_id = '';
                if ($setting_instance->item_additional_fields['size']['active'] and $setting_instance->is_manufacture_switch_on()){
                    $additional_stock_id = $delivery_item['combined_stock_id'];
                }
                elseif ($setting_instance->item_additional_fields['size']['active']){
                    $additional_stock_id = $delivery_item['branch_item_size_id'];

                }
                elseif ($setting_instance->is_manufacture_switch_on()){
                    $additional_stock_id = $delivery_item['branch_item_inventory_type_id'];

                }

                $stock_adjustment = $array_instance->query_in_array($stock_adjustments,array(
                    "branch_item_id" => $delivery_item['branch_item_id'],
                    "additional_stock_id" => $additional_stock_id,
                ));



                foreach ($stock_adjustment['adjustment_items'] as $item){
                    $batch_wise_items[] = array_merge($delivery_item,array(
                        "quantity" =>$item_unit_instance->item_unit_quantity($item['amount'],$delivery_item['default_unit_id'],$delivery_item['unit_id'],$array_instance->filter_in_array($items_units,array(
                            "item_id" => $delivery_item['item_id'],
                        )),$delivery_item['default_unit_id']),
                        "flat_quantity" => $item['amount'],
                        "batch" => $item['batch'],
                        "expire_date" => $item['expire_date'],
                    ));
                }
            }
            $this->delivery_items = $batch_wise_items;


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