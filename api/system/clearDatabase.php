<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */
define("PROJECT_ROOT",__DIR__."/../system/../../");

require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $server_manager = new ServerManagement();
    try{
        $response->data = $server_manager->clear_database();

    }catch (Exception $exception){
        $response->add_error($exception->getMessage());
    }

    if (!$response->issue_found()){
        $response->add_message("Database clear");
        $response->status = 1;
    }
}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){

}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
