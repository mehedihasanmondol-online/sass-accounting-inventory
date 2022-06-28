<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */
header('Content-Type: application/json');

require_once '../../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if (isset($_REQUEST['domain']) and isset($_REQUEST['server_domain'])){
        $server_manager = new ServerManagement();
        try{
            $server_manager->add_domain($_REQUEST['domain']);
//            $server_manager->add_domain_ssl($_REQUEST['domain']);
//            $server_manager->app_assets_clone($_REQUEST['domain'],$_REQUEST['server_domain']);
//            $db_add = $server_manager->add_db();
//            $response->data['db_info'] = $db_add;
//            $db_import = $server_manager->import_db($db_add);

        }catch (Exception $exception){
            $response->add_error($exception->getMessage());
        }

        if (!$response->issue_found()){
            $response->add_message("Domain setup done");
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
