<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:41 PM
 */

class Route extends CommonAssistant
{
    function __construct()
    {
        parent::__construct();
    }

    function add_routed_history(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );

        $client = new Client();
        $time_instance = new Time();
        $logged_user_id = $client->logged_user_id();
        $page_name = "";
        if (isset($_REQUEST['page'])){
            $page_name = $_REQUEST['page'];
        }

        if ($logged_user_id && $page_name){
            try {
                $save = $this->crud->creator("routed_history",array(
                    "user_id" => $logged_user_id,
                    "page" => $page_name,
                    "time" => $time_instance->current_time_stamp(),
                    "active" => 1
                ));
                if ($save){
                    $return_object['status'] = 1;
                }
                else{
                    $return_object['errors'][] = "Routed history not saved";
                }
            }catch (Exception $exception){
                $return_object['errors'][] = $exception->getMessage();
            }
        }


        return $return_object;
    }
}