<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../packages/vendor/autoload.php');

define("PROJECT_ROOT","/home/admin/web/server1.digitcare.click/public_html");
$assistant = new CommonAssistant();
$limit = 500;

class WebSiteHandShackTest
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

    public function get_domain_config()
    {
        $config = $this->default_config;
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

        }

        echo $this->site_address . 'api/system/CustomerDomainConfig.php?domain=' . (new Client())->main_domain();


        return $config;

    }
}

$assistant->print_array((new WebSiteHandShackTest())->get_domain_config());
?>
