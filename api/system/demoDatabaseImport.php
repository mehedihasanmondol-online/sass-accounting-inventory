<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */
require_once __DIR__.'/../system/registration/support-file.php';
require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if (isset($_REQUEST['import_domain'])){
        $server_manager = new ServerManagement();
        try{
            $db_import = $server_manager->import_db_copy_of($_REQUEST['import_domain'],$_REQUEST['file_name']);

        }catch (Exception $exception){
            $response->add_error($exception->getMessage());
        }

        if (!$response->issue_found()){
            $response->add_message("Demo content imported");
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

header('Content-Type: application/json');
echo json_encode($response->conclusion());
