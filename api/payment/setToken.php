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
    $account_head = new AccountHead();
    $account_head->update_properties($_REQUEST['bank_id'] ?? 0);
    if ($account_head->api_configuration_type == "bkash"){
        $response = (new AutoTransaction($account_head->assistant->crud->connection))->set_token();
    }
    else{
        $response = (new ShurjoPayAutoTransaction($account_head->assistant->crud->connection))->set_token();
    }

    if ($response->status){
        $OTPToken = new OTPToken($account_head->assistant->crud->connection);
        $OTPToken->category = 'payment_api_token';
        $OTPToken->user = $_REQUEST['document_id'];
        $OTPToken->token = json_encode($_SESSION['payment_token']);
        $OTPToken->time = $account_head->assistant->time->current_time_stamp();
        $OTPToken->active = 1;
        $OTPToken->expire = $account_head->assistant->time->next_time(0,0,10,"Y-m-d H:i:s",$OTPToken->time);
        $OTPToken->delete_multiple($OTPToken->category,$OTPToken->time);
        $OTPToken->create();
    }
}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){



}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
