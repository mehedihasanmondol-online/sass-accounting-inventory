<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:23 PM
 */

class SaleItem
{
    public $model;
    public $assistant;

    use \App\SaleItem\Model\SaleItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleItem\Model\SaleItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("invoice_sale_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_sale_items($document_id){
        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $columns = $this->assistant->crud->columns_by_model(new App\SaleItem\Model\SaleItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_sale_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_sale_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join documents on documents.document_id = invoice_sale_items.document_id 
        where invoice_sale_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_sale_items",$columns,$sql,$data,true);

        $item_ids = array();

        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
        }
        $items_units = $unit_instance->get_multiple_item_units($item_ids);

        foreach ($result as $index => $item){
            $result[$index]['return_possibility'] = 0;
            $result[$index]['line_action'] = 0;


            $result[$index]['adjustable_quantity'] = $item['flat_quantity'] + $item['bonus_quantity'] - ( $item['delivered_quantity'] + $item['canceled_quantity'] + $item['delivered_bonus_quantity'] );
            if ($item['delivered_quantity'] + $item['canceled_quantity'] and $item['return_quantity'] < $item['delivered_quantity'] + $item['canceled_quantity'] + $item['delivered_bonus_quantity']){
                $result[$index]['return_possibility'] = 1;
            }

            if ($result[$index]['adjustable_quantity'] <= 0 ){
                $result[$index]['adjustable_quantity'] = 0;
            }

            if ($result[$index]['adjustable_quantity'] or $result[$index]['return_possibility']){
                $result[$index]['line_action'] = 1;
            }
            $result[$index]['undelivered_bonus_quantity'] = $item['bonus_quantity'] - $item['delivered_bonus_quantity'];


            //// flat quantities value will be an copy by selected unit
            $result[$index]['selected_unit_adjustable_quantity'] = $unit_instance->item_unit_quantity($result[$index]['adjustable_quantity'],$item['default_unit_id'],$item['unit_id'],$array_instance->query_in_array(
                $items_units,array(
                    "item_id" => $item['item_id']
            ),true
            ),$item['default_unit_id']);

            $result[$index]['sale_unit_bonus_quantity'] = $unit_instance->item_unit_quantity($item['bonus_quantity'],$item['default_unit_id'],"default",$array_instance->query_in_array($items_units,array(
                "item_id" => $item['item_id']
            ),true),$item['default_unit_id']);

        }
        return $result;

    }
    public function get_undelivered_sale_items($document_id){
        $items = array();
        $sale_items = $this->get_sale_items($document_id);
        $item_ids = array();
        foreach ($sale_items as $item){
            $item_ids[] = $item['item_id'];
        }
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $items_units = $unit_instance->get_multiple_item_units($item_ids);
        foreach ($sale_items as $item){
            if ($item['adjustable_quantity']){
                $new_item = array(
                    "undelivered_quantity" => $item['adjustable_quantity'] - ($item['bonus_quantity'] - $item['delivered_bonus_quantity']),
                    "name" => $item['name'],
                    "rate" => $item['rate'],
                    "brand" => $item['brand'],
                    "default_unit_name" => $item['default_unit_name'],
                    "document_member_id" => $item['document_member_id'],
                    "undelivered_bonus_quantity" => $item['undelivered_bonus_quantity'],
                    "line_action" => $item['adjustable_quantity'] - ($item['bonus_quantity'] - $item['delivered_bonus_quantity']) ? 1 : 0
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

    public function item_delivered_increment($flat_quantity,$branch_item_id,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_items","delivered_quantity = delivered_quantity + :flat_quantity where document_id = :document_id and branch_item_id = :branch_item_id",array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":document_id" => $document_id
        ));

    }

    public function item_bonus_delivered_increment($flat_quantity,$branch_item_id,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_items","delivered_bonus_quantity = delivered_bonus_quantity + :flat_quantity where document_id = :document_id and branch_item_id = :branch_item_id",array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":document_id" => $document_id
        ));

    }

}