<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/20/2021
 * Time: 2:44 PM
 */

class CourierPickupStoreMeta
{
    public $name = "";
    public $phone = "";
    public $address = "";
    public $area_id = "";


    public function get_meta(){
        return get_object_vars($this);
    }
}