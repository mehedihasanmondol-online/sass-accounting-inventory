<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 12:45 PM
 */

class StockRequisitionDelivery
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
    public $requisition_items = array();
    public $branch_item_ids = array();
    public $delivery_status = 0;
    public $branch_items = array();
    public $item_ids = array();
    public $delivery_items = array();
    public $requisition_item_ids = array();
    public $item_units = array();
    public $issue_date = '0000-00-00';
    public $branch_id = '';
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




    public function item_exchange($from_items,$branch_id,$item_sizes,$item_inventory_types,$stock_validation=true){
        $items = array();
        $setting_instance = $this->settings;
        $logged_branch_id = $branch_id;
        $array_instance = new ArrayAction();
        $stock_type_instance = new ItemStockType();
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        // receive branch এ সিলেক্টেড আইটেম গুলোর branch item id,branch item size id assign করা আছে কিনা তা চেক করে নিচ্ছি
        $branch_items_of_receive_branch = $branch_item_instance->branch_items_of_branch($this->item_ids,$logged_branch_id);


        $receive_branch_item_ids = array();
        foreach ($from_items as $index => $item){

            $receive_branch_item = $array_instance->query_in_array($branch_items_of_receive_branch,array(
                "item_id" => $item['item_id'],
            ));
            if (!$receive_branch_item){
                throw new Exception("Branch item not assign of item no. ".($index + 1));
            }
            else{
                $receive_branch_item_ids[] = $receive_branch_item['branch_item_id'];
                $item['branch_item_id'] = $receive_branch_item['branch_item_id'];
                $items[] = $item;
            }
        }

        $string_instance = new StringAction();
        $branch_item_sizes_of_receive_branch = array();
        $branch_item_inventory_types_of_receive_branch = array();
        $branch_item_size_details = array();
        $branch_item_inventory_type_details = array();
        if ($setting_instance->item_additional_fields['size']['active']) {
            $branch_item_size_instance = new BranchItemSize($this->assistant->crud->connection);
            $branch_item_size_details = $branch_item_size_instance->get_branch_item_size_details($item_sizes);
            $branch_item_sizes_of_receive_branch = $branch_item_size_instance->get_multiple_branch_item_sizes($receive_branch_item_ids);
        }
        if ($this->manufacture){
            $branch_item_inventory_type_instance = new BranchItemInventoryType($this->assistant->crud->connection);
            $branch_item_inventory_type_details = $branch_item_inventory_type_instance->get_branch_item_inventory_type_details($item_inventory_types);

            $branch_item_inventory_types_of_receive_branch = $branch_item_inventory_type_instance->get_multiple_branch_item_inventory_types($receive_branch_item_ids);

        }

        $branch_item_combined_stocks = array();
        if ($this->manufacture and $this->settings->item_additional_fields['size']['active']) {
            $branch_item_combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($receive_branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes_of_receive_branch,
            "sizes_details" => $branch_item_size_details,
            "inventory_types" => $branch_item_inventory_types_of_receive_branch,
            "inventory_types_details" => $branch_item_inventory_type_details,
            "combined_stocks" => $branch_item_combined_stocks,
        );


        foreach ($items as $index => $item){
            $receive_branch_item = $array_instance->query_in_array($branch_items_of_receive_branch,array(
                "branch_item_id" => $item['branch_item_id'],
            ));

            if (!$receive_branch_item){
                throw new Exception("Branch item not found in receive");
            }

            foreach ($stock_type_instance->types as $type){
                $stock_ids = array(
                    "branch_item_size_id" => $item['branch_item_size_id'],
                    "branch_item_id" => $item['branch_item_id'],
                    "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
                );


                $selected_size_details = $array_instance->query_in_array($stock_wise_data[$type['additional_field_key'].'s_details'],array(
                    $type['column_name'] => $stock_ids[$type['column_name']]
                ));

                $items[$index]['branch_item_'.$type['additional_field_key'].'_id'] = "";

                if ($stock_wise_data[$type['additional_field_key'].'s']){
                    $receive_branch_item_tag = $array_instance->query_in_array($stock_wise_data[$type['additional_field_key'].'s'],array(
                        "branch_item_id" => $item['branch_item_id'],
                        "item_".$type['additional_field_key']."_id" => $selected_size_details['item_'.$type['additional_field_key'].'_id'],
                    ));
                    if ($receive_branch_item_tag){
                        $items[$index]['branch_item_'.$type['additional_field_key'].'_id'] = $receive_branch_item_tag['branch_item_'.$type['additional_field_key'].'_id'];
                    }
                    else{
                        throw new Exception("Branch item ".$string_instance->readable_text($type['additional_field_key'])." not assigned of item no. ".($index + 1));
                    }
                }


            }

            $item = $items[$index];

            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'] ?? '',
                "branch_item_id" => $item['branch_item_id'],
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );

            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$receive_branch_item,$stock_ids,$item['flat_quantity'],$stock_validation);
            foreach ($stock_validation as $key => $value){
                $items[$index][$key] = $value;
            }

        }

        return $items;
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

        $item_sizes = array();
        $item_inventory_types = array();

        foreach ($this->requisition_item_ids as $index => $id){
            if (isset($_REQUEST[$id.'_stock_out_select'])){
                $branch_item_id = $_REQUEST["branch_item_id"][$index];
                $this->branch_item_ids[] = $branch_item_id;
                $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));

            }

        }



        $item_unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $requisition_item_instance = new StockRequisitionItem($this->assistant->crud->connection);
        $requisition_items = $requisition_item_instance->get_stock_requisition_items($this->document_id);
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


        foreach ($this->requisition_item_ids as $id_index => $requisition_item_id){
            if (isset($_REQUEST[$requisition_item_id.'_stock_out_select'])){
                $requisition_item = $array_instance->query_in_array($requisition_items,array(
                    "id" => $requisition_item_id
                ));

                if ($requisition_item){
                    $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($requisition_item['branch_item_id'],"option"));

                    $centers = array($logged_branch_id);
                    $center_quantities = array($_REQUEST['quantity'][$id_index]);

                    foreach ($centers as $index => $center_id){
                        $quantity = $center_quantities[$index] ?? 0;
                        $warranty_day = $warranty_days[$index] ?? 0;


                        if ($logged_branch_id == $center_id){
                            $stock_item = $array_instance->query_in_array($item_stocks,array(
                                "branch_item_id" => $requisition_item['branch_item_id']
                            ));

                            if ($stock_item){

                                $flat_quantity = $item_unit_instance->item_unit_quantity($quantity,$requisition_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                                    "item_id" => $item_id
                                )),$stock_item['default_unit_id']);

                                $flat_rate = $item_unit_instance->item_unit_price($requisition_item['rate'],$requisition_item['unit_id'],"default",$array_instance->filter_in_array($items_units,array(
                                    "item_id" => $item_id
                                )),$stock_item['default_unit_id']);

                                $delivery_item = array(
                                    "branch_item_id" => $requisition_item['branch_item_id'],
                                    "item_id" => $item_id,
                                    "branch_id" => $center_id,
                                    "quantity" => $quantity,
                                    "serials" => array(),
                                    "unit_id" => $requisition_item['unit_id'],
                                    "branch_item_size_id" => $requisition_item['branch_item_size_id'] ?? '',
                                    "branch_item_inventory_type_id" => $requisition_item['branch_item_inventory_type_id'] ?? '',
                                    "rate" => $requisition_item['rate'],
                                    "weight_per_unit" => $stock_item['weight_per_unit'],
                                    "default_unit_id" => $stock_item['default_unit_id'],
                                    "warranty_switch" => $stock_item['warranty_switch'],
                                    "name" => $requisition_item['name'],
                                    "size" =>  '',
                                    "inventory_type" => '',
                                    "combined_stock_id" => '',
//                                    "invoice_bonus_available" => $requisition_item['bonus_quantity'] ? 1 : 0,
                                    "flat_quantity" => $flat_quantity,
                                    "flat_rate" => $flat_rate,
                                    "bonus_quantity" => 0,
                                    "batch" => "",
                                    "expire_date" => "",
                                    "row_id" => $requisition_item_id,
                                    "warranty_serial" => 0,
                                    "warranty_expire" => $this->assistant->time->next_time($warranty_day,0,0,"Y-m-d",$this->issue_date." 00:00:00"),
                                    "warranty_serial_ids" => array(),
                                );

                                $item_sizes[] = $delivery_item['branch_item_size_id'];
                                $item_inventory_types[] = $delivery_item['branch_item_inventory_type_id'];

                                $stock_ids = array(
                                    "branch_item_size_id" => $requisition_item['branch_item_size_id'],
                                    "branch_item_id" => $requisition_item['branch_item_id'],
                                    "branch_item_inventory_type_id" => $requisition_item['branch_item_inventory_type_id'],

                                );

                                $stock_validation = $stock_type_instance->validation($setting_instance,$stock_wise_data,$stock_item,$stock_ids,$flat_quantity,false);
                                foreach ($stock_validation as $key => $value){
                                    $delivery_item[$key] = $value;
                                }

                                $this->delivery_items[] = $delivery_item;


                                if ($flat_quantity > $requisition_item['adjustable_quantity']){
                                    throw new Exception("Too more adjustments in ".$requisition_item['name']);
                                }
                            }
                            else{
                                throw new Exception("Stock item not found sl.  "+($id_index + 1));
                            }
                        }
                    }

                }
            }

        }


        $this->requisition_items = $this->delivery_items;



        // receive branch এ সিলেক্টেড আইটেম গুলোর branch item id,branch item size id assign করা আছে কিনা তা চেক করে নিচ্ছি
//        $branch_items_of_receive_branch = $branch_item_instance->branch_items_of_branch($this->item_ids,$logged_branch_id);
//
//
//        $receive_branch_item_ids = array();
//        foreach ($this->delivery_items as $index => $item){
//
//            $receive_branch_item = $array_instance->query_in_array($branch_items_of_receive_branch,array(
//                "item_id" => $item['item_id'],
//            ));
//            if (!$receive_branch_item){
//                throw new Exception("Branch item not assign of item no. ".($index + 1));
//            }
//            else{
//                $receive_branch_item_ids[] = $receive_branch_item['branch_item_id'];
//                $item['branch_item_id'] = $receive_branch_item['branch_item_id'];
//                $this->items[] = $item;
//            }
//        }
//
//        $string_instance = new StringAction();
//        $branch_item_sizes_of_receive_branch = array();
//        $branch_item_inventory_types_of_receive_branch = array();
//        $branch_item_size_details = array();
//        $branch_item_inventory_type_details = array();
//        if ($setting_instance->item_additional_fields['size']['active']) {
//            $branch_item_size_instance = new BranchItemSize($this->assistant->crud->connection);
//            $branch_item_size_details = $branch_item_size_instance->get_branch_item_size_details($item_sizes);
//            $branch_item_sizes_of_receive_branch = $branch_item_size_instance->get_multiple_branch_item_sizes($receive_branch_item_ids);
//        }
//        if ($this->manufacture){
//            $branch_item_inventory_type_instance = new BranchItemInventoryType($this->assistant->crud->connection);
//            $branch_item_inventory_type_details = $branch_item_inventory_type_instance->get_branch_item_inventory_type_details($item_inventory_types);
//
//            $branch_item_inventory_types_of_receive_branch = $branch_item_inventory_type_instance->get_multiple_branch_item_inventory_types($receive_branch_item_ids);
//
//        }
//
//        $branch_item_combined_stocks = array();
//        if ($this->manufacture and $this->settings->item_additional_fields['size']['active']) {
//            $branch_item_combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($receive_branch_item_ids);
//        }
//
//        $stock_wise_data = array(
//            "sizes" => $branch_item_sizes_of_receive_branch,
//            "sizes_details" => $branch_item_size_details,
//            "inventory_types" => $branch_item_inventory_types_of_receive_branch,
//            "inventory_types_details" => $branch_item_inventory_type_details,
//            "combined_stocks" => $branch_item_combined_stocks,
//        );
//
//
//        foreach ($this->items as $index => $item){
//            $receive_branch_item = $array_instance->query_in_array($branch_items_of_receive_branch,array(
//                "branch_item_id" => $item['branch_item_id'],
//            ));
//
//            if (!$receive_branch_item){
//                throw new Exception("Branch item not found in receive");
//            }
//
//            foreach ($stock_type_instance->types as $type){
//                $stock_ids = array(
//                    "branch_item_size_id" => $item['branch_item_size_id'],
//                    "branch_item_id" => $item['branch_item_id'],
//                    "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
//                );
//
//
//                $selected_size_details = $array_instance->query_in_array($stock_wise_data[$type['additional_field_key'].'s_details'],array(
//                    $type['column_name'] => $stock_ids[$type['column_name']]
//                ));
//
//                $this->items[$index]['branch_item_'.$type['additional_field_key'].'_id'] = "";
//
//                if ($stock_wise_data[$type['additional_field_key'].'s']){
//                    $receive_branch_item_tag = $array_instance->query_in_array($stock_wise_data[$type['additional_field_key'].'s'],array(
//                        "branch_item_id" => $item['branch_item_id'],
//                        "item_".$type['additional_field_key']."_id" => $selected_size_details['item_'.$type['additional_field_key'].'_id'],
//                    ));
//                    if ($receive_branch_item_tag){
//                        $this->items[$index]['branch_item_'.$type['additional_field_key'].'_id'] = $receive_branch_item_tag['branch_item_'.$type['additional_field_key'].'_id'];
//                    }
//                    else{
//                        throw new Exception("Branch item ".$string_instance->readable_text($type['additional_field_key'])." not assigned of item no. ".($index + 1));
//                    }
//                }
//
//
//            }
//
//            $item = $this->items[$index];
//
//            $stock_ids = array(
//                "branch_item_size_id" => $item['branch_item_size_id'] ?? '',
//                "branch_item_id" => $item['branch_item_id'],
//                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
//            );
//
//            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$receive_branch_item,$stock_ids,$item['flat_quantity']);
//            foreach ($stock_validation as $key => $value){
//                $this->items[$index][$key] = $value;
//            }
//
//        }


        $this->items = $this->item_exchange($this->delivery_items,$logged_branch_id,$item_sizes,$item_inventory_types);

        $t_item_sizes = array();
        $t_inventory_types = array();
        foreach ($this->items as $item){
            $t_item_sizes[] = $item['branch_item_size_id'];
            $t_inventory_types[] = $item['branch_item_inventory_type_id'];
        }

        if ($setting_instance->item_additional_fields['batch']['active']) {
            $stock_adjustments = (new DocumentBaseStock($this->assistant->crud->connection))->expected_adjustment_records($this->items,$this->assistant->client->logged_branch_id());

            $batch_wise_items = array();

            foreach ($this->items as $delivery_item){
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
            $this->items = $batch_wise_items;


        }

        $this->delivery_items = $this->item_exchange($this->items,$this->branch_id,$t_item_sizes,$t_inventory_types,false);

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

    public function form_data_collection()
    {
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->requisition_item_ids = $_REQUEST['id'] ?? $this->requisition_item_ids;

        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $transfer_instance = new StockRequisition($this->assistant->crud->connection);
        $transfer_instance->update_properties($this->document_id);
        $this->branch_id = $transfer_instance->branch_id;
        if ($transfer_instance->delivery_status == 1){
            throw new Exception("Already delivered");
        }


    }

    public function update_items(){

        foreach ($this->requisition_items as $item){
            $this->update_delivered_quantity($item['flat_quantity'],$item['row_id']);

        }
    }

    public function assign_delivery_status(){
        $requisition_item_instance = new StockRequisitionItem($this->assistant->crud->connection);
        $requisition_items = $requisition_item_instance->get_stock_requisition_items($this->document_id);
        $net_total = 0;
        $delivered_quantity = 0;
        $total_quantity = 0;
        foreach ($requisition_items as $item){
            $net_total += $item['adjustable_quantity'];
            $total_quantity += $item['flat_quantity'];
            $delivered_quantity += $item['delivered_quantity'];
        }

        if ($net_total == 0){
            // confirmation status update of transfer document
            (new StockRequisition($this->assistant->crud->connection))->update_fields($this->document_id,array(
                    "delivery_status" => 1
                ));
            (new Document($this->assistant->crud->connection))->update_delivery_status($this->document_id,1);
            $this->delivery_status = 1;
        }
        elseif($delivered_quantity > 0 ){
            (new Document($this->assistant->crud->connection))->update_delivery_status($this->document_id,2);
            $this->delivery_status = 2;
        }
        else{
            $this->delivery_status = 0;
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
//
//            $this->assistant->print_array($this->items);
//            $this->assistant->print_array($this->delivery_items);
            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;
                $this->update_items();



                $this->assign_delivery_status();

                $this->save_activity($this->document_id,"delivery");

                $debugger_instance->add_property("document_id",$this->document_id);
                $debugger_instance->add_property("delivery_status",$this->delivery_status);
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
            "id.*" => "required",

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

        return $this->assistant->crud->modifier("stock_requisition_items","delivered_quantity = delivered_quantity + :quantity where 
        id = :id 
         ",array(
            ":id" => $id,
            ":quantity" => $quantity,

        ));
    }
    public function update_confirmed_quantity($quantity,$id){

        return $this->assistant->crud->modifier("stock_requisition_items","where 
        id = :id 
         ",array(
            "updates" => array(
                "confirmed_quantity" => $quantity
            ),
            "condition_data" => array(
                ":id" => $id,
            )

        ));
    }
    


}