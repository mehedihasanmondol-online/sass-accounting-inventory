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

    if (isset($_REQUEST['id'])) {
        $response->data = (new MessageQueue())->queue_delivered($_REQUEST['id']);
        $response->status = 1;
    }
    else{
        $response->add_error('Data format invalid');
    }

}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){
    if (isset($_REQUEST['id'])) {
        $response->data = (new MessageQueue())->queue_delivered($_REQUEST['id']);
        $response->status = 1;
    }
    else{
        $response->add_error('Data format invalid');
    }

}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
