<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 3/21/2022
 * Time: 10:08 AM
 */

class ItemStockType
{
    public $types = array();

    public function __construct()
    {
        $this->types = array(
            array(
                "additional_field_key" => "size",
                "amount_key" => "stock",
                "data_list_key" => "sizes",
                "column_name" => "branch_item_size_id",
                "name_column" => "size",
            )
        );
    }

    public function validation($setting_instance,$stock_wise_data,$stock_item,$stock_ids,$flat_quantity){
        $array_instance = new ArrayAction();
        $message = "Stock out of ".$stock_item['name'];
        $out_warning = 0;

        $data = array();

        if ($setting_instance->stock_additional_filed_switch($setting_instance->item_additional_fields,$this->types)){
            foreach ($this->types as $stock_type_item){
                $stocks = $stock_wise_data[$stock_type_item['data_list_key']];

                $filter_array = array(
                    $stock_type_item['column_name'] => $stock_ids[$stock_type_item['column_name']]
                );

                $expected_stock = $array_instance->query_in_array($stocks,$filter_array);
                $stock_amount = $expected_stock['stock'] ?? 0;

                if ($stock_amount < $flat_quantity){
                    $message .= " - ".$expected_stock[$stock_type_item['name_column']];
                    $out_warning = 1;
                }
                $data[$stock_type_item['name_column']] = $expected_stock[$stock_type_item['name_column']];

            }
        }
        else{
            if ($stock_item['stock'] < $flat_quantity){
                $out_warning = 1;
            }
        }
        if ($out_warning){
            throw new Exception($message);
        }

        return $data;
    }
}