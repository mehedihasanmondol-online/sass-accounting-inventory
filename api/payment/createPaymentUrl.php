<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){

    $OTPToken = new OTPToken($setting_instance->assistant->crud->connection);
    $OTPToken->update_properties("payment_api_token",$_REQUEST['document_id']);

    $_SESSION['payment_token'] = json_decode($OTPToken->token,true);

    $api_type = $_REQUEST['api_type'] ?? '';
    if ($api_type == "bkash"){
        $response = (new AutoTransaction($OTPToken->assistant->crud->connection))->create_payment();
    }
    else{
        $response = (new ShurjoPayAutoTransaction($OTPToken->assistant->crud->connection))->create_payment();
    }


}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){



}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
