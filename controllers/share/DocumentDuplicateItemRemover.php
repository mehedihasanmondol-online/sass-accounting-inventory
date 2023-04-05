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
        $data_list = array();

        foreach (($_REQUEST['branch_item_id'] ?? array()) as $index => $branch_item_id){
            $item_quantities = $_REQUEST['quantity'] ?? array();
            $item_units = $_REQUEST['item_unit'] ?? array();
            $item_rates = $_REQUEST['rate'] ?? array();
            $item_sizes = $_REQUEST['item_size'] ?? array();
            $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
            $expire_dates = $_REQUEST['expire_date'] ?? array();
            $batches = $_REQUEST['batch'] ?? array();
            $warranty_days = $_REQUEST['warranty_day'] ?? array();
            $set_ids = $_REQUEST['set_id'] ?? array();
            $parts_numbers = $_REQUEST['part_number'] ?? array();
            $extra_costs = $_REQUEST['extra_cost'] ?? array();
            $ctn_numbers = $_REQUEST['ctn_number'] ?? array();
            $shipping_marks = $_REQUEST['shipping_mark'] ?? array();
            $weights = $_REQUEST['weight'] ?? array();
            $cmbs = $_REQUEST['cmb'] ?? array();
            $tracking_numbers = $_REQUEST['tracking_number'] ?? array();


            $item = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index],
                "item_unit" => $item_units[$index],
                "rate" => $item_rates[$index],
                "item_size" => $item_sizes[$index] ?? '',
                "item_inventory_type" => $item_inventory_types[$index] ?? '',
                "expire_date" => $expire_dates[$index] ?? '',
                "batch" => $batches[$index] ?? '',
                "warranty_day" => $warranty_days[$index] ?? '',
                "set_id" => $set_ids[$index] ?? '',
                "part_number" => $parts_numbers[$index] ?? '',
                "extra_cost" => $extra_costs[$index] ?? '',
                "ctn_number" => $ctn_numbers[$index] ?? '',
                "shipping_mark" => $shipping_marks[$index] ?? '',
                "weight" => $weights[$index] ?? '',
                "cmb" => $cmbs[$index] ?? '',
                "tracking_number" => $tracking_numbers[$index] ?? '',

            );

            $search = $array_instance->query_in_array($data_list,array(
                "branch_item_id" => $item['branch_item_id'],
//                "item_unit" => $item['item_unit'],
                "item_size" => $item['item_size'],
                "item_inventory_type" => $item['item_inventory_type'],
                "batch" => $item['batch'],
            ));
            if (!$search){
                $data_list[] = $item;
            }
        }


        $_REQUEST['branch_item_id'] = array();
        $_REQUEST['quantity'] = array();
        $_REQUEST['item_unit'] = array();
        $_REQUEST['rate'] = array();
        $_REQUEST['item_size'] = array();
        $_REQUEST['item_inventory_type'] = array();
        $_REQUEST['expire_date'] = array();
        $_REQUEST['batch'] = array();
        $_REQUEST['warranty_day'] = array();
        $_REQUEST['set_id'] = array();
        $_REQUEST['part_number'] = array();
        $_REQUEST['extra_cost'] = array();
        $_REQUEST['ctn_number'] = array();
        $_REQUEST['shipping_mark'] = array();
        $_REQUEST['weight'] = array();
        $_REQUEST['cmb'] = array();
        $_REQUEST['tracking_number'] = array();

        foreach ($data_list as $index => $item){
            foreach ($item as $key => $value){
                $_REQUEST[$key][$index] = $value;
            }
        }


        /// service duplication কত বার হয়েছে তা বের করে নিয়ে duplication service মুছে ফেলতে হবে।
        $data_list = array();

        foreach (($_REQUEST['service_id'] ?? array()) as $index => $service_id){
            $costs = $_REQUEST['cost'] ?? array();
            $item = array(
                "service_id" => $service_id,
                "cost" => $costs[$index]
            );

            $search = $array_instance->query_in_array($data_list,array(
                "service_id" => $item['service_id'],
            ));
            if (!$search){
                $data_list[] = $item;
            }
        }

        $_REQUEST['service_id'] = array();
        $_REQUEST['cost'] = array();

        foreach ($data_list as $index => $item){
            foreach ($item as $key => $value){
                $_REQUEST[$key][$index] = $value;
            }
        }




        return true;
    }
}