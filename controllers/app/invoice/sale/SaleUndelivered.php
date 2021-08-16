<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 11:06 AM
 */

class SaleUndelivered
{

    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }

    public function undelivered_sale_document($document_id){

        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_properties($document_id);
        $undelivered_custom_property_view = new \App\Sale\Model\UndeliveredCustomPropertyView();

        $undelivered_custom_property_view->member_id = $document_instance->member_id;
        $undelivered_custom_property_view->document_id = $document_instance->document_id;
        $undelivered_custom_property_view->document_type_option_name = "Undelivered sale";
        $undelivered_custom_property_view->items = $this->get_undelivered_sale_items($document_id);

        return get_object_vars($undelivered_custom_property_view);

    }

    public function get_undelivered_sale_items($document_id){
        $items = array();
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        $sale_items = $sale_item_instance->get_sale_items($document_id);
        $item_ids = array();
        foreach ($sale_items as $item){
            $item_ids[] = $item['item_id'];
        }
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $items_units = $unit_instance->get_multiple_item_units($item_ids);
        $number_instance = new NumberAction();
        foreach ($sale_items as $item){
            if ($item['adjustable_quantity']){
                $new_item = array(
                    "undelivered_quantity" => $number_instance->amount($item['adjustable_quantity'] - ($item['bonus_quantity'] - $item['delivered_bonus_quantity'])),
                    "name" => $item['name'],
                    "unit_id" => $item['unit_id'],
                    "default_unit_id" => $item['default_unit_id'],
                    "rate" => $item['rate'],
                    "branch_item_id" => $item['branch_item_id'],
                    "item_id" => $item['item_id'],
                    "brand" => $item['brand'],
                    "default_unit_name" => $item['default_unit_name'],
                    "document_member_id" => $item['document_member_id'],
                    "undelivered_bonus_quantity" => $item['undelivered_bonus_quantity'],
                    "line_action" => $number_instance->amount($item['adjustable_quantity'] - ($item['bonus_quantity'] - $item['delivered_bonus_quantity'])) ? 1 : 0
                );
                $new_item['line_action'] = $new_item['undelivered_quantity'] ? 1 : 0;

                //// flat quantities value will be an copy by selected unit
                $new_item['selected_unit_undelivered_quantity'] = $unit_instance->item_unit_quantity($new_item['undelivered_quantity'],$item['default_unit_id'],$item['unit_id'],$array_instance->query_in_array(
                    $items_units,array(
                    "item_id" => $item['item_id']
                ),true
                ),$item['default_unit_id']);

                $new_item['selected_unit_undelivered_bonus_quantity'] = $unit_instance->item_unit_quantity($new_item['undelivered_bonus_quantity'],$item['default_unit_id'],$item['unit_id'],$array_instance->query_in_array(
                    $items_units,array(
                    "item_id" => $item['item_id']
                ),true
                ),$item['default_unit_id']);


                $items[] = $new_item;
            }
        }
        return $items;
    }

}