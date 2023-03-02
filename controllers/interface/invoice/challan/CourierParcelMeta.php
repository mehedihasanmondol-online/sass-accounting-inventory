<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/20/2021
 * Time: 2:44 PM
 */

class CourierParcelMeta
{
    public $customer_name = "";
    public $customer_phone = "";
    public $delivery_area = "#";
    public $delivery_area_id = "";
    public $customer_address = "";
    public $merchant_invoice_id = "";
    public $cash_collection_amount = "";
    public $parcel_weight = "";
    public $instruction = "";
    public $value = "";
    public $pickup_store_id = "";
    public $parcel_details_json = array();


    public function add_parcel_item($name,$category,$value){
        $this->parcel_details_json[] = array(
            "name" => $name,
            "category" => $category,
            "value" => $value
        );
    }

    public function get_meta(){
        return get_object_vars($this);
    }
}