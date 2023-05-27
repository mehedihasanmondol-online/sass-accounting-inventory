<?php

$software_title = "";
$software_favicon = "";
require_once "define.php";
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$software_title = $software_info['title'];
$software_favicon = $software_info['favicon'];
if ($_SERVER['SERVER_NAME'] != "localhost"){
    $https = $software_info['https'];
    if ($https){
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
        if ($protocol == "http"){
            $https_url = "https". "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            header("location:$https_url");
        }
    }
}
$close_window = 0;

?>

<!doctype html>
<html lang=" en" data-ng-app="heeshab">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="initial-scale=1.0,maximum-scale=2.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Remove Tap Highlight on Windows Phone IE -->
    <meta name="msapplication-tap-highlight" content="no"/>
    <title><?php echo $software_title ?></title>
    <base href="<?php echo PROJECT_BASE;?>"/>
    <link rel="icon" href="<?php echo $software_favicon ?>">

    <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500' rel='stylesheet' type='text/css'>

    <!-- uikit -->
    <link rel="stylesheet" href="static/app/bower_components/uikit/css/uikit.almost-flat.min.css"/>

    <!-- altair admin error page -->
    <link rel="stylesheet" href="static/app/assets/css/error_page.min.css" />
</head>
<body class="error_page">

<div class="error_page_header">
    <div class="uk-width-8-10 uk-container-center">
        <?php
            $_REQUEST['paymentID'] = $_REQUEST['paymentID'] ?? $_REQUEST['order_id'];

            $payment_instance = new AutoTransaction($setting_instance->assistant->crud->connection);
            $payment_instance->update_properties($_REQUEST['paymentID']);
            $_REQUEST['bank_id'] = $payment_instance->bank_id;

            $OTPToken = new OTPToken($payment_instance->assistant->crud->connection);
            $OTPToken->update_properties("payment_api_token",$payment_instance->document_id);
            if ($OTPToken->assigned){
                $_SESSION['payment_token'] = json_decode($OTPToken->token,true);
            }

            /// if api type is shurjopay
            /// then generate status query param manually
            if (isset($_REQUEST['order_id'])){
                $payment_instance = new ShurjoPayAutoTransaction($setting_instance->assistant->crud->connection);
                $payment_query = $payment_instance->query_payment($_REQUEST['paymentID']);
                if ($payment_query->status){
                    if ($payment_query->data['sp_code'] == 1000){
                        $_REQUEST['status'] = 'success';
                    }
                    elseif ($payment_query->data['sp_code'] == 1001){
                        $_REQUEST['status'] = 'failure';
                    }
                    elseif ($payment_query->data['sp_code'] == 1002){
                        $_REQUEST['status'] = 'cancel';
                    }
                    else{
                        $_REQUEST['status'] = 'cancel';
                    }
                }
                else{
                    $payment_instance->assistant->print_array($payment_query->conclusion());
                    $_REQUEST['status'] = 'unwanted';
                }
                $payment_instance->update_properties($_REQUEST['paymentID']);;

            }
            $page_messages = array(
                    "success" => "Payment done",
                    "failure" => "Payment failed",
                    "invalid" => "Invalid Id",
                    "already_paid" => "Already paid",
                    "cancel" => "Payment canceled",
                    "unwanted" => "Unwanted failed"
            );

            if ($payment_instance->assigned){
                if ($payment_instance->active == 0 and $_REQUEST['status'] == 'success'){

                    $execute_payment = $payment_instance->execute_payment($_REQUEST['paymentID']);
                    if ($execute_payment->status){
                        $_REQUEST['document_id'] = $payment_instance->document_id;
                        $_REQUEST['amount'] = $payment_instance->amount;
                        $_REQUEST['note'] = "From auto transaction";
                        if (isset($execute_payment->data['payerReference'])){
                            $_REQUEST['note'] = "Account number: ".$execute_payment->data['payerReference'];
                        }

                        $_REQUEST['transaction_number'] = $execute_payment->data['trxID'] ?? '';

                        /// below actions execute by new db connection
                        $setting_instance->assistant->crud->connection = (new Connection())->connection;
                        $payment_instance->assistant->crud->connection = $setting_instance->assistant->crud->connection;
                        $payment = (new Payment($setting_instance->assistant->crud->connection))->add();
                        if ($payment->status){
                            $payment_instance->update_status($payment_instance->paymentID,1);
                            echo $page_messages['success'];
                            $close_window = 1;
                        }
                        else{
                            $payment_instance->assistant->print_array($payment->conclusion());
                            $close_window = 1;
                        }
                    }
                    else{
                        $payment_instance->update_status($payment_instance->paymentID,3);
                        if (isset($execute_payment->statusMessage)){
                            echo $execute_payment->statusMessage;
                        }
                        else{
                            $payment_instance->assistant->print_array($execute_payment->conclusion());
                        }

                    }

                }
                elseif ($payment_instance->active == 0 and $_REQUEST['status'] == 'failure'){
                    $payment_instance->update_status($payment_instance->paymentID,3);
                    echo $page_messages['failure'];
                }
                elseif ($payment_instance->active == 0 and $_REQUEST['status'] == 'cancel'){
                    $payment_instance->update_status($payment_instance->paymentID,3);
                    echo $page_messages['cancel'];
                }
                elseif ($payment_instance->active == 1){
                    echo $page_messages['already_paid'];
                }
                else{
                    echo $page_messages['unwanted'];
                }



            }
            else{
                echo $page_messages['invalid'];
            }

        ?>

    </div>
</div>


<script>
    // check for theme
    if (typeof(Storage) !== "undefined") {
        var root = document.getElementsByTagName( 'html' )[0],
            theme = localStorage.getItem("altair_theme");
        if(theme == 'app_theme_dark' || root.classList.contains('app_theme_dark')) {
            root.className += ' app_theme_dark';
        }
    }

    <?php
        if ($close_window){
    ?>

    setTimeout(function () {
        window.close();
    },2000);


    <?php } ?>
</script>


</body>
</html>