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
        if ((new Server())->is_localhost()) {
            $this->site_address = "http://accounting-inventory-website.com/";
            $this->app_site_address = "http://accounting-inventory.com/";
        }

        if (isset($_SESSION['domain_config'])) {
            $this->customer_id = $_SESSION['domain_config']['customer_id'];
        } else {
            $config = $this->get_domain_config();
            $this->customer_id = $config['customer_id'];
        }
    }

    public function set_domain_config_session_from_env()
    {
        $app_env = new AppENV();
        $_SESSION['domain_config'] = array(
            'customer_id' => $app_env->EXTERNAL_STORAGE,
            'db_host' => $app_env->DB_HOST,
            'db_name' => $app_env->DB_NAME,
            'db_user_name' => $app_env->DB_USER_NAME,
            'db_password' => $app_env->DB_USER_PASSWORD,
            'manifest_file' => $app_env->EXTERNAL_STORAGE . '-manifest.json',
            'sw_file' => $app_env->EXTERNAL_STORAGE . '-sw.js',
            'domain' => '',
            'child_domain' => '',
        );
        return $_SESSION['domain_config'];
    }

    public function child_domain()
    {
        $result = '';
        if (isset($_SESSION['domain_config'])) {
            $result =  $_SESSION['domain_config']['child_domain'];
        }
        return $result;
    }

    public function sw_file()
    {
        $result = '';
        if (isset($_SESSION['domain_config'])) {
            $result =  $_SESSION['domain_config']['sw_file'];
        }
        return $result;
    }

    public function manifest_file()
    {
        $result = '';
        if (isset($_SESSION['domain_config'])) {
            $result =  $_SESSION['domain_config']['manifest_file'];
        }
        return $result;
    }



    public function get_domain_config()
    {
        $config = $this->default_config;
        if (isset($_SESSION['domain_config'])) {
            $config = $_SESSION['domain_config'];
        } else {
            $app_env = new AppENV();
            $config['customer_id'] = $app_env->EXTERNAL_STORAGE;
            if ($app_env->S_MODE) {
                // Send POST query via cURL
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $this->site_address . 'api/system/CustomerDomainConfig.php?domain=' . (new Client())->main_domain());
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

                $raw_response = curl_exec($curl);
                $response = json_decode($raw_response, true);
                $status = $response['status'] ?? 0;

                if ($status) {
                    $config = $response['data'];
                }
            } else {
                $config = $this->set_domain_config_session_from_env();
            }
        }

        $_SESSION['domain_config'] = $config;

        return $config;
    }

    public function get_customer_config($customer_id)
    {
        $config = $this->default_config;
        if (isset($_SESSION['domain_config'])) {
            $config = $_SESSION['domain_config'];
        } else {
            if ((new AppENV())->S_MODE) {
                // Send POST query via cURL
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $this->site_address . 'api/system/CustomerConfig.php?customer_id=' . $customer_id);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

                $raw_response = curl_exec($curl);
                $response = json_decode($raw_response, true);
                $status = $response['status'] ?? 0;
                if ($status) {
                    $config = $response['data'];
                }
            } else {
                $config = $this->set_domain_config_session_from_env();
            }
        }

        $_SESSION['domain_config'] = $config;
        return $config;
    }

    public function app_balance()
    {
        $debugger = new Debugger();
        if ((new AppENV())->S_MODE) {
            try {
                // Send POST query via cURL
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $this->site_address . 'api/system/CustomerDomainBalance.php?domain=' . (new Client())->main_domain());
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

                $raw_response = curl_exec($curl);
                $response = json_decode($raw_response, true);
                $status = $response['status'] ?? 0;

                if ($status) {
                    return $response;
                }
            } catch (Exception $exception) {
                $debugger->add_error($exception->getMessage());
            }
        } else {
            $debugger->data = array(
                "agent_name" => "",
                "customer_mobile" => "",
                "invoice_balance" => 0,
                "pending_invoice" => 0,
                "invoice_balance_notified" => 0,
                "invoice_balance_expire" => (new Time())->next_time(100),
                "package_id" => 0,

                "sms_balance" => 0,
                "sms_balance_notified" => 0,
                "sms_balance_expire" => (new Time())->next_time(100),
                "sms_package_id" => 0,

            );
        }


        return $debugger->conclusion();
    }
    public function invoice_balance_notification_off()
    {
        $debugger = new Debugger();
        try {
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address . 'api/customer/CustomerInvoiceBalanceNotificationUpdate.php?domain=' . (new Client())->main_domain());
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response, true);
            $status = $response['status'] ?? 0;

            if ($status) {
                return $response;
            }
        } catch (Exception $exception) {
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();
    }

    public function get_page_videos()
    {
        $debugger = new Debugger();

        if ((new AppENV())->S_MODE) {
            try {
                // Send POST query via cURL
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $this->site_address . 'api/system/PageVideos.php');
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

                $raw_response = curl_exec($curl);
                $response = json_decode($raw_response, true);
                $status = $response['status'] ?? 0;

                if ($status) {
                    return $response;
                }
            } catch (Exception $exception) {
                $debugger->add_error($exception->getMessage());
            }
        } else {
            $debugger->status = 1;
            $debugger->data = [];
        }



        return $debugger->conclusion();
    }


    public function domain_payment_address($mobile)
    {
        $debugger = new Debugger();
        $debugger->data = "";
        try {
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->app_site_address . 'api/user/customerByMobile.php?mobile=' . $mobile);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response, true);
            $status = $response['status'] ?? 0;
            if ($status) {
                $response['data'] = $this->site_address . "packages/" . (new Client())->main_domain() . "/" . $response['data']['user_id'];
                return $response;
            }
        } catch (Exception $exception) {
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();
    }


    public function decrement_app_balance()
    {
        $debugger = new Debugger();
        try {
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address . 'api/system/CustomerInvoiceBalanceDecrement.php?domain=' . (new Client())->main_domain());
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response, true);
            $status = $response['status'] ?? 0;

            if ($status) {
                return $response;
            }
        } catch (Exception $exception) {
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();
    }
    public function decrement_app_sms_balance($sms_count)
    {
        $debugger = new Debugger();
        try {
            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $this->site_address . 'api/system/CustomerSMSBalanceDecrement.php?domain=' . (new Client())->main_domain() . "&sms_count=$sms_count");
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response, true);
            $status = $response['status'] ?? 0;

            if ($status) {
                return $response;
            }
        } catch (Exception $exception) {
            $debugger->add_error($exception->getMessage());
        }
        return $debugger->conclusion();
    }
}
