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
            $debugger->data['finish_goods'] = (new PipeLineEstimateFinishGoodsItem($this->assistant->crud->connection))->get_manufacture_items($pipeline_id);
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }


    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $setting_instance = $this->settings;
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);

        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();
        $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
        $item_stock_type = $_REQUEST['stock_type'] ?? array();

        $stock_type_instance = new ItemStockType();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);


        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }

        $branch_item_inventory_types = array();
        if ($this->manufacture){
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types($this->branch_item_ids);
        }

        $combined_stocks = array();
        if ($this->manufacture and $this->settings->item_additional_fields['size']) {
            $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($this->branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes,
            "inventory_types" => $branch_item_inventory_types,
            "combined_stocks" => $combined_stocks,
        );

        foreach ($this->branch_item_ids as $index => $branch_item_id){

            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));


            $item = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index],
                "flat_quantity" => 0,
                "flat_rate" => 0,
                "rate" => $item_rates[$index],
                "stock_type" => $item_stock_type[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? 0,
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? 0,
                "default_unit_id" => $stock_item['default_unit_id'],
                "name" => $stock_item['name'],
                "size" => '',
                "inventory_type" => '',
                "combined_stock_id" => '',
                "promotion_status" => $stock_item['promotion_status'],
                "promotion_category" => $stock_item['promotion_category'],
                "item_id" => $item_id
            ); /// line total,grand total,offer total etc added in calculation function


            if ($item['stock_type'] == "raw_material"){
                $this->raw_material_items[] = $item;
            }
            else{
                $this->finish_goods_items[] = $item;
            }

            $this->item_ids[] = $item_id;
        }
        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);

        foreach ($this->pipeline_items as $index => $item){
            $branch_item_id = $item['branch_item_id'];
            //filter branch item
            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }



            $quantity = $item['quantity'];
            $unit_id = $item['unit_id'];
            $rate = $item['rate'];
            $item_id = $item['item_id'];

            $flat_quantity = $unit_instance->item_unit_quantity($quantity,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $flat_rate = $unit_instance->item_unit_price($rate,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $this->pipeline_items[$index]['flat_quantity'] = $flat_quantity;
            $this->pipeline_items[$index]['flat_rate'] = $flat_rate;
            $item = $this->pipeline_items[$index];


            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'] ?? 0,
                "branch_item_id" => $branch_item_id,
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity']);
            foreach ($stock_validation as $key => $value){
                $this->pipeline_items[$index][$key] = $value;
            }

        }
        foreach ($this->finish_goods_items as $index => $item){
            $branch_item_id = $item['branch_item_id'];
            //filter branch item
            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }



            $quantity = $item['quantity'];
            $unit_id = $item['unit_id'];
            $rate = $item['rate'];
            $item_id = $item['item_id'];

            $flat_quantity = $unit_instance->item_unit_quantity($quantity,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $flat_rate = $unit_instance->item_unit_price($rate,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $this->finish_goods_items[$index]['flat_quantity'] = $flat_quantity;
            $this->finish_goods_items[$index]['flat_rate'] = $flat_rate;

            $item = $this->finish_goods_items[$index];

            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'] ?? 0,
                "branch_item_id" => $branch_item_id,
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity'],false);
            foreach ($stock_validation as $key => $value){
                $this->finish_goods_items[$index][$key] = $value;
            }

        }

    }

    public function calculation(){
        $calculated_data = array(
            "finish_goods_grand_total" => 0,
            "raw_material_grand_total" => 0,
        );

        foreach ($this->pipeline_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['raw_material_grand_total'] += $line_calculation['grand_total'];
            ///update item fields
            $this->raw_material_items[$index]['line_total'] = $line_calculation['line_total'];
            $this->raw_material_items[$index]['grand_total'] = $line_calculation['grand_total'];
        }

        foreach ($this->finish_goods_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['finish_goods_grand_total'] += $line_calculation['grand_total'];

            ///update item fields
            $this->finish_goods_items[$index]['line_total'] = $line_calculation['line_total'];
            $this->finish_goods_items[$index]['grand_total'] = $line_calculation['grand_total'];
        }

        $this->grand_total = $calculated_data['finish_goods_grand_total'];
        $this->raw_material_grand_total = $calculated_data['raw_material_grand_total'];

        return $calculated_data;
    }

    public function save_items(){
        $pipeline_item_instance = new PipeLineItem($this->assistant->crud->connection);
        $pipeline_item_instance->document_id = $this->document_id;
        foreach ($this->pipeline_items as $item){
            $pipeline_item_instance->branch_item_id = $item['branch_item_id'];
            $pipeline_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $pipeline_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $pipeline_item_instance->quantity = $item['quantity'];
            $pipeline_item_instance->flat_quantity = $item['flat_quantity'];
            $pipeline_item_instance->rate = $item['rate'];
            $pipeline_item_instance->line_total = $item['line_total'];
            $pipeline_item_instance->unit_id = $item['unit_id'];

            $pipeline_item_instance->create();
        }

        $finish_goods_item_instance = new FinishGoodsItem($this->assistant->crud->connection);
        $finish_goods_item_instance->document_id = $this->document_id;
        foreach ($this->finish_goods_items as $item){
            $finish_goods_item_instance->branch_item_id = $item['branch_item_id'];
            $finish_goods_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $finish_goods_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $finish_goods_item_instance->quantity = $item['quantity'];
            $finish_goods_item_instance->flat_quantity = $item['flat_quantity'];
            $finish_goods_item_instance->rate = $item['rate'];
            $finish_goods_item_instance->line_total = $item['line_total'];
            $finish_goods_item_instance->unit_id = $item['unit_id'];

            $finish_goods_item_instance->create();
        }


        return true;
    }

    public function generate_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $item_size_field_switch = $setting_instance->item_additional_fields['size'] ?? 0;
        $finish_goods_document_element_id = 52;
        $pipeline_document_element_id = 110;

        foreach ($this->finish_goods_items as $item){
            $advance_sources = array();
            // item account entry
            $description = $item['name'];
            if ($item_size_field_switch){
                $description .= ' - '.$item['size'];
                $advance_sources[] = $item['branch_item_size_id'];
            }
            if ($this->manufacture){
                $description .= " - ".$item['inventory_type'];
                $advance_sources[] = $item['branch_item_inventory_type_id'];
            }
            if ($this->settings->item_additional_fields['size'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
            }

            $accounts_manager_instance->add_registry($finish_goods_document_element_id,$this->receiver_id,$item['line_total'],"Finish goods item ".$description,join(',',$advance_sources));

        }
        foreach ($this->pipeline_items as $item){
            $advance_sources = array();
            // item account entry
            $description = $item['name'];
            if ($item_size_field_switch){
                $description .= ' - '.$item['size'];
                $advance_sources[] = $item['branch_item_size_id'];
            }
            if ($this->manufacture){
                $description .= " - ".$item['inventory_type'];
                $advance_sources[] = $item['branch_item_inventory_type_id'];
            }
            if ($this->settings->item_additional_fields['size'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
            }

            $accounts_manager_instance->add_registry($pipeline_document_element_id,$this->receiver_id,$item['line_total'],"Raw material item ".$description,join(',',$advance_sources));

        }


        return $accounts_manager_instance->execute();
    }


    public function generate_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $item_size_field_switch = $setting_instance->item_additional_fields['size'] ?? 0;

        $finish_goods_document_element_id = 53;
        $pipeline_document_element_id = 111;

        foreach ($this->finish_goods_items as $item){
            $advance_sources = array();
            // item stock account entry
            $description = $item['name'];
            if ($item_size_field_switch){
                $description .= ' - '.$item['size'];
                $advance_sources[] = $item['branch_item_size_id'];
            }
            if ($this->manufacture){
                $description .= " - ".$item['inventory_type'];
                $advance_sources[] = $item['branch_item_inventory_type_id'];
            }
            if ($this->settings->item_additional_fields['size'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
            }

            $accounts_manager_instance->add_registry($finish_goods_document_element_id,$item['branch_item_id'],$item['flat_quantity'],"Finish Goods item ".$description,join(',',$advance_sources),$item['flat_rate']);
        }

        foreach ($this->pipeline_items as $item){
            $advance_sources = array();
            // item stock account entry
            $description = $item['name'];
            if ($item_size_field_switch){
                $description .= ' - '.$item['size'];
                $advance_sources[] = $item['branch_item_size_id'];
            }
            if ($this->manufacture){
                $description .= " - ".$item['inventory_type'];
                $advance_sources[] = $item['branch_item_inventory_type_id'];
            }
            if ($this->settings->item_additional_fields['size'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
            }

            $accounts_manager_instance->add_registry($pipeline_document_element_id,$item['branch_item_id'],$item['flat_quantity'],"Raw material item ".$description,join(',',$advance_sources),$item['flat_rate']);
        }


        return $accounts_manager_instance->execute();
    }


}