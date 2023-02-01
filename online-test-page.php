<?php
require_once 'define.php';
require_once 'controllers/packages/vendor/autoload.php';

$assistant = new CommonAssistant();
//header("location:auto-transaction-payment.php?paymentID=".$_REQUEST['paymentID']."&status=success");
//echo rtrim('/home/page/3/','/');


$bank_id = $_REQUEST['bank_id'] ?? 0;
$account_head = new AccountHead($assistant->crud->connection);
$account_head->update_properties($bank_id);

$assistant->print_array($bank_id);
$assistant->print_array($account_head->api_configuration);
//$request_data = array(
//    'app_key'=>$account_head->api_configuration['BKASH_CHECKOUT_URL_APP_KEY'],
//    'app_secret'=>$account_head->api_configuration['BKASH_CHECKOUT_URL_APP_SECRET']
//);
$assistant->print_array(rtrim($account_head->api_configuration['base_url'],'/').'/checkout/token/grant');
//
//$url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/checkout/token/grant');
//$request_data_json=json_encode($request_data);
//$header = array(
//    'Content-Type:application/json',
//    'username:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_USER_NAME'],
//    'password:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_PASSWORD']
//);
//curl_setopt($url,CURLOPT_HTTPHEADER, $header);
//curl_setopt($url,CURLOPT_CUSTOMREQUEST, "POST");
//curl_setopt($url,CURLOPT_RETURNTRANSFER, true);
//curl_setopt($url,CURLOPT_POSTFIELDS, $request_data_json);
//curl_setopt($url,CURLOPT_FOLLOWLOCATION, 1);
//curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
//$resultdata = curl_exec($url);
//curl_close($url);
//$obj = json_decode($resultdata,"true");

$assistant->print_array($resultdata);
$assistant->print_array($obj);


?>
