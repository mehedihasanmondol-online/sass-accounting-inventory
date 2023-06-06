<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2022
 * Time: 11:51 AM
 */

class WebSiteHandShack
{
    public $site_address = "https://digit.care/";
    public $app_site_address = "https://app.digit.care/";
    public $customer_id = 0;

    public $default_config = array(
        'customer_id' => 0,
        'db_host' => '',
        'db_name' => '',
        'db_user_name' => '',
        'db_password' => '',
        'manifest_file' => '',
        'sw_file' => '',
        'domain' => '',
        'child_domain' => '',
    );

    public function __construct()
    {
        if ((new Server())->is_localhost()){
            $this->site_address = "http://accounting-inventory-website.com/";
            $this->app_site_address = "http://accounting-inventory.com/";
        }

        if (isset($_SESSION['domain_config'])){
            $this->customer_id = $_SESSION['domain_config']['customer_id'];
        }

        else{
            $config = $this->get_domain_config();
            $this->customer_id = $config['customer_id'];
        }

    }

    public function sw_file()
    {
        $result = '';
        if (isset($_SESSION['domain_config'])){
            $result =  $_SESSION['domain_config']['sw_file'];
        }
        return $result;
    }

    public function manifest_file()
    {
        $result = '';
        if (isset($_SESSION['domain_config'])){
            $result =  $_SESSION['domain_config']['manifest_file'];
        }
        return $result;
    }



    public function get_domain_config(){
        $config = $this->default_config;
        if (isset($_SESSION['domain_config'])){
            $config = $_SESSION['domain_config'];
        }
        else{
            $app_env = new AppENV();
            $config['customer_id'] = $app_env->EXTERNAL_STORAGE;
            if ($app_env->S_MODE){
                // Send POST query via cURL
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $this->site_address.'api/system/CustomerDomainConfig.php?domain='.(new Client())->main_domain());
                curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

                $raw_response = curl_exec($curl);
                $response = json_decode($raw_response,true);
                $status = $response['status'] ?? 0;

                if ($status){
                    $config = $response['data'];
                }

            }

        }

        $_SESSION['domain_config'] = $config;

        return $config;

    }

    public function get_customer_config($customer_id){
        $config = $this->default_config;
        if (isset($_SESSION['domain_config'])){
            $config = $_SESSION['domain_config'];
        }
        else{
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address.'api/system/CustomerConfig.php?customer_id='.$customer_id);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;
            if ($status){
                $config = $response['data'];
            }
        }

        $_SESSION['domain_config'] = $config;
        return $config;

    }

    public function app_balance(){
        $debugger = new Debugger();
        try{
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address.'api/system/CustomerDomainBalance.php?domain='.(new Client())->main_domain());
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;

            if ($status){
                return $response;
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();

    }
    public function invoice_balance_notification_off(){
        $debugger = new Debugger();
        try{
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address.'api/customer/CustomerInvoiceBalanceNotificationUpdate.php?domain='.(new Client())->main_domain());
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;

            if ($status){
                return $response;
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();

    }

    public function get_page_videos(){
        $debugger = new Debugger();
        try{
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address.'api/system/PageVideos.php');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;

            if ($status){
                return $response;
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();

    }


    public function domain_payment_address($mobile){
        $debugger = new Debugger();
        $debugger->data = "";
        try{
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->app_site_address.'api/user/customerByMobile.php?mobile='.$mobile);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;
            if ($status){
                $response['data'] = $this->site_address."packages/".(new Client())->main_domain()."/".$response['data']['user_id'];
                return $response;
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();

    }


    public function decrement_app_balance(){
        $debugger = new Debugger();
        try{
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address.'api/system/CustomerInvoiceBalanceDecrement.php?domain='.(new Client())->main_domain());
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;

            if ($status){
                return $response;
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();

    }
    public function decrement_app_sms_balance($sms_count){
        $debugger = new Debugger();
        try{
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address.'api/system/CustomerSMSBalanceDecrement.php?domain='.(new Client())->main_domain()."&sms_count=$sms_count");
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;

            if ($status){
                return $response;
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();

    }



}