<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 9:54 PM
 */

class PipeLine extends FinishGoods
{
    public function __construct($connection = null)
    {
       parent::__construct($connection);
       $this->table_name = "manufacture_pipelines";
       $this->document_type_option_id = 40;
    }

    public function get_pipeline_document($document_id){
        return $this->get_finish_goods_document($document_id);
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
            elseif ($item['stock_type'] == "finish_goods"){
                $this->finish_goods_items[] = $item;
            }
            else{
                $this->pipeline_items[] = $item;
            }

            $this->item_ids[] = $item_id;
        }
        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);

        foreach ($this->raw_material_items as $index => $item){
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

            $this->raw_material_items[$index]['flat_quantity'] = $flat_quantity;
            $this->raw_material_items[$index]['flat_rate'] = $flat_rate;
            $item = $this->raw_material_items[$index];


            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'] ?? 0,
                "branch_item_id" => $branch_item_id,
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity']);
            foreach ($stock_validation as $key => $value){
                $this->raw_material_items[$index][$key] = $value;
            }


        }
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


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity'],false);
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



        }


    }

    public function calculation(){
        $calculated_data = array(
            "grand_total" => 0,
            "raw_material_grand_total" => 0,
        );

        foreach ($this->raw_material_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['raw_material_grand_total'] += $line_calculation['grand_total'];
            ///update item fields
            $this->raw_material_items[$index]['line_total'] = $line_calculation['line_total'];
            $this->raw_material_items[$index]['grand_total'] = $line_calculation['grand_total'];
        }

        foreach ($this->pipeline_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['grand_total'] += $line_calculation['grand_total'];

            ///update item fields
            $this->pipeline_items[$index]['line_total'] = $line_calculation['line_total'];
            $this->pipeline_items[$index]['grand_total'] = $line_calculation['grand_total'];
        }

        foreach ($this->finish_goods_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            ///update item fields
            $this->finish_goods_items[$index]['line_total'] = $line_calculation['line_total'];
            $this->finish_goods_items[$index]['grand_total'] = $line_calculation['grand_total'];
        }


        $this->grand_total = $calculated_data['grand_total'];
        $this->raw_material_grand_total = $calculated_data['raw_material_grand_total'];

        return $calculated_data;
    }

    public function save_items(){

        $raw_material_item_instance = new FinishGoodsRawMaterialItem($this->assistant->crud->connection);
        $raw_material_item_instance->document_id = $this->document_id;
        foreach ($this->raw_material_items as $item){
            $raw_material_item_instance->branch_item_id = $item['branch_item_id'];
            $raw_material_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $raw_material_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $raw_material_item_instance->quantity = $item['quantity'];
            $raw_material_item_instance->flat_quantity = $item['flat_quantity'];
            $raw_material_item_instance->rate = $item['rate'];
            $raw_material_item_instance->line_total = $item['line_total'];
            $raw_material_item_instance->unit_id = $item['unit_id'];

            $raw_material_item_instance->create();
        }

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

        if ($this->finish_goods_items){
            $pipeline_estimate_finish_goods_item_instance = new PipeLineEstimateFinishGoodsItem($this->assistant->crud->connection);
            $pipeline_estimate_finish_goods_item_instance->document_id = $this->document_id;
            foreach ($this->finish_goods_items as $item){
                $pipeline_estimate_finish_goods_item_instance->branch_item_id = $item['branch_item_id'];
                $pipeline_estimate_finish_goods_item_instance->branch_item_size_id = $item['branch_item_size_id'];
                $pipeline_estimate_finish_goods_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
                $pipeline_estimate_finish_goods_item_instance->quantity = $item['quantity'];
                $pipeline_estimate_finish_goods_item_instance->flat_quantity = $item['flat_quantity'];
                $pipeline_estimate_finish_goods_item_instance->rate = $item['rate'];
                $pipeline_estimate_finish_goods_item_instance->line_total = $item['line_total'];
                $pipeline_estimate_finish_goods_item_instance->unit_id = $item['unit_id'];

                $pipeline_estimate_finish_goods_item_instance->create();
            }
        }


        return true;
    }
    

    public function generate_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $item_size_field_switch = $setting_instance->item_additional_fields['size'] ?? 0;
        $pipeline_items_document_element_id = 107;
        $raw_material_document_element_id = 106;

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

            $accounts_manager_instance->add_registry($pipeline_items_document_element_id,$this->receiver_id,$item['line_total'],"Finish goods item ".$description,join(',',$advance_sources));

        }
        foreach ($this->raw_material_items as $item){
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

            $accounts_manager_instance->add_registry($raw_material_document_element_id,$this->receiver_id,$item['line_total'],"Raw material item ".$description,join(',',$advance_sources));

        }


        return $accounts_manager_instance->execute();
    }


    public function generate_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $item_size_field_switch = $setting_instance->item_additional_fields['size'] ?? 0;

        $pipeline_items_document_element_id = 109;
        $raw_material_document_element_id = 108;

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

            $accounts_manager_instance->add_registry($pipeline_items_document_element_id,$item['branch_item_id'],$item['flat_quantity'],"Finish Goods item ".$description,join(',',$advance_sources),$item['flat_rate']);
        }

        foreach ($this->raw_material_items as $item){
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

            $accounts_manager_instance->add_registry($raw_material_document_element_id,$item['branch_item_id'],$item['flat_quantity'],"Raw material item ".$description,join(',',$advance_sources),$item['flat_rate']);
        }


        return $accounts_manager_instance->execute();
    }

}