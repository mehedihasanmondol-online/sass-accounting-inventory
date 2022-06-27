<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once '../../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if (isset($_REQUEST['domain']) and isset($_REQUEST['server_domain'])){
        $server_manager = new ServerManagement();
        try{
            $server_manager->add_domain($_REQUEST['domain']);
            $assets_clone = $server_manager->app_assets_clone($_REQUEST['domain'],$_REQUEST['server_domain']);
            if ($assets_clone){
                $response->add_message("Domain add with app assets clone");
            }
        }catch (Exception $exception){
            $response->add_error($exception->getMessage());
        }

    }

}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){

}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
