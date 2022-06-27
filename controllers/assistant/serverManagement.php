<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 2:21 PM
 */

class ServerManagement
{
    public $vesta_hostname = "digitcare.click";
    public $vesta_user_name = "admin";
    public $vesta_login_user_name = "admin";
    public $vesta_login_password = "Y9wy8GxvEH";
    public function __construct()
    {
        if (file_exists(PROJECT_ROOT.'.env')){
            $arr = M1\Env\Parser::parse(file_get_contents(PROJECT_ROOT.'.env'));
            if(isset($arr['VESTA_HOST_NAME'])){
                $this->vesta_hostname = $arr['VESTA_HOST_NAME'] ?? '';
                $this->vesta_login_user_name = $arr['VESTA_USER_NAME'] ?? '';
                $this->vesta_login_password = $arr['VESTA_PASSWORD'] ?? '';

            }
        }
    }

    function vesta_command_execute($vst_command,$arguments_data){
        // Prepare POST query
        $postvars = array_merge(array(
            'user' => $this->vesta_login_user_name,
            'password' => $this->vesta_login_password,
            'returncode' => 'no', // THIS IS THE MOST IMPORTANT THING
            'cmd' => $vst_command,
            'arg1' => $this->vesta_user_name,
        ),$arguments_data);

        $postdata = http_build_query($postvars);

        // Send POST query via cURL
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, 'https://' . $this->vesta_hostname . ':8083/api/');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
        return curl_exec($curl);
    }
    function cron_list(){
        $answer = $this->vesta_command_execute('v-list-cron-jobs',array(
            'arg2' => 'json' // THIS LINE OPTIONAL
        ));
        return json_decode($answer,true);

    }

    function cron_add($cron_file,$time=array()){
        $result = false;
        $array_instance = new ArrayAction();
        // Define schedule
        $default_time = array_merge(array(
            "minute" => "*",
            "hour" => "*",
            "week" => "*",
            "month" => "*",
            "wday" => "*",
            "day" => "*",
        ),$time);
        $cmd = $cron_file;

        $cron_list = $this->cron_list();

        $filter = $array_instance->query_in_array($cron_list,array(
            "CMD" => $cmd
        ),false);

        if ($filter){
            $result = true;
        }
        else{
            $answer = $this->vesta_command_execute('v-add-cron-job',array(
                'arg2' => $default_time['minute'],
                'arg3' => $default_time['hour'],
                'arg4' => $default_time['day'],
                'arg5' => $default_time['month'],
                'arg6' => $default_time['wday'],
                'arg7' => $cmd
            ));

            // Check result
            if($answer == 0) {
                $result = true;
            }
            else{
                throw new Exception("Vesta cron add return error code ".$answer);
            }

        }

        return $result;

    }
    function cron_delete($cron_file){
        $result = false;
        $array_instance = new ArrayAction();
        $cmd = $cron_file;

        $cron_list = $this->cron_list();

        $filter = $array_instance->query_in_array($cron_list,array(
            "CMD" => $cmd
        ),false);

        if (!$filter){
            $result = true;
        }
        else{
            $answer = $this->vesta_command_execute('v-delete-cron-job',array(
                'arg2' => $filter['JOB']        // WHICH CRONJOB DO YOU WANT TO DELETE? CRONJOB ID COMES HERE.
            ));
            // Check result
            if($answer == 0) {
                $result = true;
            }
            else{
                throw new Exception("Vesta cron delete return error code ".$answer);
            }

        }

        return $result;

    }

    function add_domain($domain){

        $answer = $this->vesta_command_execute('v-add-domain',array(
            'arg2' => $domain
        ));
        // Check result
        if($answer != 0) {
            throw new Exception("Vesta domain add return error code ".$answer);
        }

        /// add lest entry for https or ssl certificate add
        $answer = $this->vesta_command_execute('v-add-letsencrypt-domain',array(
            'arg2' => $domain
        ));
        // Check result
        if($answer != 0) {
            throw new Exception("Vesta add domain ssl certificate return error code ".$answer);
        }
        return true;

    }

    function app_assets_clone($domain,$server_domain){
        $output=null;
        $retval=null;
        $command = "
        rm -rf /home/admin/web/$domain/public_html/{,.[!.],..?}*;
        rm -rf /home/admin/web/$domain/public_html;
        ln -s /home/admin/web/$server_domain/public_html /home/admin/web/$domain
        
        ";
        exec($command, $output, $retval);

        // Check result
        if($retval != 0) {
            throw new Exception("Query returned error code: " .$retval);
        }
        return true;

    }


    function cpanel_info(){
        return array(
            "domain" => "salamnbrothers.com",
            "user" => "salam2brother",
            "password" => "J[m%zn?yyL!u",
        );
    }
}