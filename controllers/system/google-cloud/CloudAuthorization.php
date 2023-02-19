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

    }

    function get_client($category="database_backup"){
        $client = new Google\Client();
        if ($category == "database_backup"){
            $this->secret_file = PROJECT_ROOT.'controllers/system/google-cloud/client_secret_783588442457-c3cegjj6t5m83mp9ku2vrflc35gs50e9.apps.googleusercontent.com.json';
            $client->addScope(Google\Service\Drive::DRIVE);
        }

        $client->setAuthConfig($this->secret_file);
        $client->setRedirectUri($this->authorization_url);
        $client->setAccessType('offline');        // offline access
        $client->setIncludeGrantedScopes(true);   // incremental auth
        return $client;
    }

    function authorization($category,$user,$check_mode=false){

        $_SESSION['authorization_requirement'] = array(
            "category" => $category,
            "user" => $user,
        );

        $client = $this->get_client($category);
        $OTPToken = new OTPToken($this->assistant->crud->connection);
        $OTPToken->update_properties($category,$user);

        if ($OTPToken->assigned){
            try{
                $token_decode = json_decode($OTPToken->token, true);
                if (isset($token_decode['access_token'])){
                    $client->setAccessToken($token_decode);
                    if ($client->isAccessTokenExpired()) {
                        // Refresh the token if possible, else fetch a new one.
                        if ($client->getRefreshToken()) {
                            $token = $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                            if (isset($token['access_token'])){
                                $_SESSION['access_token'] = $token;
                                $expire_time = $this->assistant->time->next_time(0,0,0,"Y-m-d H:i:s",date('Y-m-d H:i:s', $_SESSION['access_token']['created']),$_SESSION['access_token']['expires_in']);

                                $this->save_token_in_storage($_SESSION['authorization_requirement']['category'],$_SESSION['authorization_requirement']['user'],json_encode($token),$expire_time);
                                unset($_SESSION['authorization_requirement']);
                            }


                        }
                    }
                    else{
                        $_SESSION['access_token'] = json_decode($OTPToken->token, true);
                        unset($_SESSION['authorization_requirement']);
                    }
                }

            }catch (Exception $exception){

            }

        }
        else{
            unset($_SESSION['access_token']);
        }


        if ($check_mode){
            return true;
        }

        if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {
            $redirect_uri = $_SESSION['url_after_authorization'] ?? $this->urls_after_authorization['default'];
            header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));
        }
        else{
            if ($category == "database_backup"){
                $redirect_uri = ((new Server())->is_online_host() ? (new WebSiteHandShack())->site_address : str_replace("http","https",(new WebSiteHandShack())->site_address))."redirects/cloud-authorization.php?category=app_database_backup&user=$user";
                header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));

            }
            else{
                if (! isset($_GET['code'])) {
                    $client->setPrompt('consent');
                    $auth_url = $client->createAuthUrl();
                    header('Location: ' . filter_var($auth_url, FILTER_SANITIZE_URL));

                } else {
                    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
                    $_SESSION['access_token'] = $token;
                    $expire_time = $this->assistant->time->next_time(0,0,0,"Y-m-d H:i:s",date('Y-m-d H:i:s', $_SESSION['access_token']['created']),$_SESSION['access_token']['expires_in']);
                    $this->save_token_in_storage($_SESSION['authorization_requirement']['category'],$_SESSION['authorization_requirement']['user'],json_encode($token),$expire_time);
                    unset($_SESSION['authorization_requirement']);

                    $redirect_uri = $_SESSION['url_after_authorization'] ?? $this->urls_after_authorization['default'];
                    header('Location: ' . filter_var($redirect_uri, FILTER_SANITIZE_URL));

                }

            }



        }

        return true;

    }

    public function save_token_in_storage($category,$user,$token,$expire){
        $OTPToken = new OTPToken($this->assistant->crud->connection);
        $OTPToken->update_properties($category,$user);
        $OTPToken->token = $token;
        $OTPToken->expire = $expire;
        $OTPToken->active = 1;
        $OTPToken->time = $this->assistant->time->current_time_stamp();
        return $OTPToken->assign();
    }

    public function get_authorization($url_after_authorization,$category,$user){
        $debugger = new Debugger();
        try{
            $this->authorization($category,$user,true);
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $debugger->data = array(
            "authorization" => isset($_SESSION['access_token']) ? 1 : 0,
            "authorization_url" => (new CloudAuthorization($this->assistant->crud->connection))->authorization_url."?category=$category&user=$user",
        );

        $_SESSION['url_after_authorization'] = $url_after_authorization;

        $debugger->status = 1;
        return $debugger;
    }

}