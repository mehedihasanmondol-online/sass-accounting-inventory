<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../../define.php';
require_once PROJECT_ROOT . "api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();



if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if (isset($_REQUEST['message']) and isset($_REQUEST['mobile'])) {
        $response->data = (new Message())->send_message($_REQUEST['message'],$_REQUEST['mobile']);
        $response->status = 1;
    }
    else{
        $response->add_error('Data format invalid');
    }

}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){

}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
