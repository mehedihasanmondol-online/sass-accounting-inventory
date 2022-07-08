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
            $this->site_address = "http://localhost/";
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
                $_SESSION['domain_config'] = $response['data'];
                $config = $_SESSION['domain_config'];
            }
            else{
                $_SESSION['domain_config'] = $config;
            }
        }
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
                $_SESSION['domain_config'] = $response['data'];
                $config = $_SESSION['domain_config'];
            }
            else{
                $_SESSION['domain_config'] = $config;
            }
        }
        return $config;

    }

}