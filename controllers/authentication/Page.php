<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 5:05 PM
 */

class Page
{
    public $public_pages = array(
        "add-controller/system_designer",
        "login",
        "categories",
        "logout",
        "landing-page",
        "profile",
        "registration",
        "doctor-registration",
        "customer-registration",
        "customer",
        "company",
        "store",
        "customer-login",
        "customer-registration",
        "forgot-password",
        "switch-site",
        "products",
        "item",
        "home",
        "index",
        "",
        "item-details",
        "flash-sales",
        "service",
        "doctors",
        "doctor",
        "appointments",
        "shopping",
        "item-details",
        "page",
        "blog",
        "login-signup",
        "invoice/sale",
        "invoice/quotation",
        "invoice/sales_contract",
        "bill/purchase",
        "order-proceed",
        "receipt/collection_from_recharge",
        "blogs",
        "blog",
    );

    public $insufficient_balance_pages = array(
        "insufficient-balance.php",
        "login",
        "app-activation",
        "logout",
    );


    function is_public_page($request_uri){
        $result = false;
        $request_page = trim($request_uri,"/");
        $explode_page = explode("/",$request_page);
        $root_page = $explode_page[0];
        $sub_root_page = $explode_page[0]."/".($explode_page[1] ?? '');
        $public_pages = $this->public_pages;
        $array_action = new ArrayAction();
        if (strlen($array_action->index_number_in_list($public_pages,$request_page)) or  strlen($array_action->index_number_in_list($public_pages,$sub_root_page)) or  strlen($array_action->index_number_in_list($public_pages,$root_page))){
            $result = true;
        }
        return $result;
    }

    function is_insufficient_allow($request_uri){
        $result = false;
        $request_page = trim($request_uri,"/");
        $explode_page = explode("/",$request_page);
        $root_page = $explode_page[0];
        $sub_root_page = $explode_page[0]."/".($explode_page[1] ?? '');
        $public_pages = $this->insufficient_balance_pages;
        $array_action = new ArrayAction();
        if (strlen($array_action->index_number_in_list($public_pages,$request_page)) or  strlen($array_action->index_number_in_list($public_pages,$sub_root_page)) or  strlen($array_action->index_number_in_list($public_pages,$root_page))){
            $result = true;
        }
        return $result;
    }


    function get_page_name($request_uri=""){
        $request_uri = $request_uri ? $request_uri : $_SERVER['REQUEST_URI'];
        $explode_page = explode("/",trim($request_uri,"/"));
        return $explode_page[0];
    }

    function get_page_property($request_uri="",$property_index=1){
        $request_uri = $request_uri ? $request_uri : $_SERVER['REQUEST_URI'];
        $explode_page = explode("/",trim($request_uri,"/"));
        return $explode_page[$property_index] ?? '';
    }

}