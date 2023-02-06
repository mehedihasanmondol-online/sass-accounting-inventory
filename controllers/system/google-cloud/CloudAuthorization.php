<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class CloudAuthorization
{
    public $assistant;


    public $project_id = 'storied-glazing-340216';
    public $urls_after_authorization = array();
    public $authorization_url = "";
    public $secret_file = "";


    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
        $this->urls_after_authorization = array(
            "default" => (new Server())->site_protocol().'://'.$this->assistant->client->main_domain()."/database-backup"
            ,"instances" => (new Server())->site_protocol().'://'.$this->assistant->client->main_domain()."/instance-setting"

        );
        $this->authorization_url = (new Server())->site_protocol().'://'.$this->assistant->client->main_domain()."/redirects/cloud-authorization.php";
        $this->secret_file = PROJECT_ROOT.'controllers/system/google-cloud/client_secret_783588442457-c3cegjj6t5m83mp9ku2vrflc35gs50e9.apps.googleusercontent.com.json';
    }

    function get_client(){
        $client = new Google\Client();
        $client->setAuthConfig($this->secret_file);
        $client->addScope(Google\Service\Drive::DRIVE_FILE);


        $client->setRedirectUri($this->authorization_url);
        $client->setAccessType('offline');        // offline access
        $client->setIncludeGrantedScopes(true);   // incremental auth
        return $client;
    }

    function authorization(){

        $client = $this->get_client();
        if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {

        }
        else{
            if (! isset($_GET['code'])) {
                $client->setPrompt('consent');
                $auth_url = $client->createAuthUrl();
                header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));

            } else {
                $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
                $_SESSION['access_token'] = $token;

                $redirect_uri = $_SESSION['url_after_authorization'] ?? $this->urls_after_authorization['default'];
                header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));

            }

        }


    }

    public function get_authorization($url_after_authorization=""){
        $debugger = new Debugger();
        $debugger->data = array(
            "authorization" => isset($_SESSION['access_token']) ? 1 : 0,
            "authorization_url" => (new CloudAuthorization($this->assistant->crud->connection))->authorization_url,
        );

        $_SESSION['url_after_authorization'] = $url_after_authorization;

        $debugger->status = 1;
        return $debugger;
    }

}