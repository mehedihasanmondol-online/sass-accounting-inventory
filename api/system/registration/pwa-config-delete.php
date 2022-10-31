<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once 'support-file.php';
require_once __DIR__.'/../../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if (isset($_REQUEST['customer_id'])){
        $server_manager = new ServerManagement();
        try{
            $server_manager->delete_pwa_config($_REQUEST['customer_id']);
        }catch (Exception $exception){
            $response->add_error($exception->getMessage());
        }

        if (!$response->issue_found()){
            $response->add_message("Pwa config delete done");
            $response->status = 1;
        }

    }
    else{
        $response->add_message('Required information not defined');
    }

}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){

}
else{
    $response->add_error('Unknown request method');
}


echo json_encode($response->conclusion());
