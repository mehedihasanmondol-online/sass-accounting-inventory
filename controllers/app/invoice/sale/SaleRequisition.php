<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 12:44 PM
 */

class SaleRequisition extends Sale
{
    public function form_item_data_collection(){
        parent::form_item_data_collection();
        foreach ($this->items as $index => $item){

            if (!isset($_REQUEST[$item['branch_item_id'].'_select'])){
                unset($this->items[$index]);
            }
        }

        $this->items = array_values($this->items);
        if (!$this->items){
            throw new Exception("Minimum 1 item required");
        }
    }

    public function save_sale_items(){
        parent::save_sale_items();

        $sale_order_item_instance = new SaleOrderItem($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $ids = explode(",",$_REQUEST['sale_order_item_ids'][$item['branch_item_id']] ?? '');
            foreach ($ids as $id){
                $sale_order_item_instance->item_delivered_update($id);
            }
        }

    }


}