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

    function main_domain(){
        $server_name = "localhost";
        if (isset($_SERVER['SERVER_NAME'])){
            $server_name = $_SERVER['SERVER_NAME'];
            echo $server_name." 1 <br>";
        }


        if ($server_name == 'localhost' and isset($argv)){
            parse_str($argv[1],$params);
            $server_name=$params['domain'];
            echo $server_name." 2 <br>";
        }

        if ($server_name == 'localhost' and (new Server())->is_online_host()){
            $part_of_project_root = explode("/",rtrim(str_replace("\\","/",PROJECT_ROOT),'/'));
            $domain_name_folder = $part_of_project_root[count($part_of_project_root) - 2];
            if ($domain_name_folder){
                $server_name = $domain_name_folder;
            }
            echo $server_name." 3 <br>";
        }
        /// remove (www.) if available of this name string
        $server_name = preg_replace("/www\./","",$server_name,1);

        return $server_name;
    }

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

//        echo $this->site_address . 'api/system/CustomerDomainConfig.php?domain=' . (new Client())->main_domain();


        return $config;

    }
}

$assistant->print_array((new WebSiteHandShackTest())->main_domain());

?>
