<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/31/2022
 * Time: 2:43 PM
 */

trait DocumentDuplicateItemRemover
{
    public function duplication_remove_of_request_items(){
        $array_instance = new ArrayAction();

        /// item duplication কত বার হয়েছে তা বের করে নিয়ে duplication item সবগুলির  quantity যোগ করে unique item এর  quantity update করে দিতে হবে।

        $merge_data = array();
        foreach ($_REQUEST['branch_item_id'] as $index => $branch_item_id){
            $quantity = $_REQUEST['quantity'][$index];
            $unit_id = $_REQUEST['item_unit'][$index];
            $item_size = $_REQUEST['item_size'][$index] ?? 0;
            $key = $branch_item_id."_".$unit_id;
            if (isset($merge_data[$key])){
                $merge_data[$key]['quantity'] += $quantity;
                $merge_data[$key]['time_of_item'] += 1;
            }
            else{
                $merge_data[$key] = array(
                    "quantity" => $quantity,
                    "time_of_item" => 1,
                    "unit_id" => $unit_id,
                    "item_size" => $item_size,
                    "branch_item_id" => $branch_item_id,
                    "rate" => $_REQUEST['rate'][$index],
                );
            }
        }


        $_REQUEST['branch_item_id'] = array();
        $_REQUEST['quantity'] = array();
        $_REQUEST['item_unit'] = array();
        $_REQUEST['rate'] = array();

        $i = 0;
        foreach ($merge_data as $key => $item){
            $_REQUEST['branch_item_id'][$i] = $item['branch_item_id'];
            $_REQUEST['quantity'][$i] = $item['quantity'];
            $_REQUEST['item_unit'][$i] = $item['unit_id'];
            $_REQUEST['item_size'][$i] = $item['item_size'];
            $_REQUEST['rate'][$i] = $item['rate'];

            $i++;
        }

        return true;
    }
}