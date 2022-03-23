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
}