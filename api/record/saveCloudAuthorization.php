<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT . "api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $cloud_auth = new CloudAuthorization($setting_instance->assistant->crud->connection);
    $token = json_decode($_REQUEST['token'],true);
    $expire_time = $cloud_auth->assistant->time->next_time(0,0,0,"Y-m-d H:i:s",date('Y-m-d H:i:s', $token['created']),$token['expires_in']);
    $cloud_auth->save_token_in_storage($_REQUEST['category'],$_REQUEST['user'],$_REQUEST['token'],$expire_time);
    $response->status = 1;

}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){



}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
