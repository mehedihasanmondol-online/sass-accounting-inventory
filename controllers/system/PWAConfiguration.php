<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/21/2021
 * Time: 12:45 PM
 */

class PWAConfiguration
{
    public $name = "";
    public $short_name = "";
    public $theme_color = "";
    public $background_color = "";
    public $image = "";
    public $appVersion = "";
    public $before_image = "";
    public $settings;

    public $manifest_file = "";
    public $sw_file = "";
    public $pwa_config_folder = "uploads/pwa-config";
    public $pwa_config_file = "";
    public $pwa_icon_folder = "uploads/media/icons/pwa";
    public $customer_id = 0;
    public function __construct($customer_id=0)
    {
        $this->settings = new Setting();
        $this->customer_id = (new WebSiteHandShack())->customer_id;
        if ($customer_id){
            $this->customer_id = $customer_id;
        }

        $this->pwa_config_file = $this->pwa_config_folder."/".$this->customer_id.'/pwa_config.xml';
    }

    public function required_file_create(){
        $file_action = new FileAction();
        $file_action->folder_maker($this->pwa_config_folder."/".$this->customer_id);
        $file_action->folder_maker($this->pwa_icon_folder."/".$this->customer_id);
    }

    public function make(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();


            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            $_GET['appName'] = $this->name;
            $_GET['appShortName'] = $this->short_name;
            $_GET['startUri'] = '/';
            $_GET['startFolder'] = PROJECT_ROOT;
            $_GET['baseIcon'] = $this->image;
            $_GET['iconResolutions'] = '72,96,128,144,152,192,384,512';
            $_GET['backgroundColor'] = $this->background_color;
            $_GET['themeColor'] = $this->theme_color;

            $_GET['appId'] = '';
            $_GET['appDesc'] = '';

            $_GET['appVersion'] = $this->settings->appVersion;
            $_GET['lang'] = '';
            $_GET['orientation'] = '';

            $_GET['fileTypes'] = '';
            $_GET['ignoreFolders'] = '';
            $_GET['fileSizeLimit'] = '';
            $_GET['ignoreFiles'] = '';
            $_GET['cacheName'] = '';
            $_GET['pngQuality'] = 0;
            $_GET['author'] = '';
            $_GET['copyRight'] = '';
            $_GET['swTemplate'] = 'initializer/pwa-config/sw.js';
            $_GET['swFilename'] = $this->customer_id.'-sw.js';
            $_GET['manifestFilename'] = $this->customer_id.'-manifest.json';
            $_GET['pwaConfigFile'] = $this->pwa_config_file;

            $this->required_file_create();


            if ($this->settings->external_storage){
                $_GET['iconFilenameTemplate'] = $this->pwa_icon_folder.'/icon-{size}.webp';

                PWAssistCloud::saveParameters();
                PWAssistCloud::createIcons();
                $this->manifest_file = PWAssistCloud::createManifest();
                $this->sw_file = PWAssistCloud::createSW();
                $this->update_domain_config();
            }
            else{
                $_GET['iconFilenameTemplate'] = $this->pwa_icon_folder."/".$this->customer_id.'/icon-{size}.png';
                PWAssist::saveParameters();
                PWAssist::createIcons();
                PWAssist::createManifest();
                PWAssist::createSW();



            }

            $_GET['dynamicPart'] = '';


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }
            else{
                $debugger_instance->status = 1;
            }


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function update_domain_config(){

        // Prepare POST query
        $postvars = array(
            'sw_file' => $this->sw_file,
            'manifest_file' => $this->manifest_file,
            'customer_id' => (new WebSiteHandShack())->customer_id,
        );

        $postdata = http_build_query($postvars);

        // Send POST query via cURL
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, (new WebSiteHandShack())->site_address.'api/system/CustomerDomainConfigUpdate.php');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
        $raw_response = curl_exec($curl);
        $response = json_decode($raw_response,true);
        if (!($response['status'] ?? 0)){
            echo "<pre>";
            print_r($raw_response);
        }
        return $response['status'] ?? 0;
    }
    public function get(){
        $debugger = new Debugger();
        if (file_exists(PROJECT_ROOT.$this->pwa_config_file)){
            $arr = simplexml_load_file(PROJECT_ROOT.$this->pwa_config_file);
            $debugger->data = $arr;
        }
        if ($debugger->data){
            $debugger->status = 1;
        }


        return $debugger;
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name' => 'required',
            'short_name' => 'required',
            'theme_color' => 'required',
            'background_color' => 'required',
            'image' => 'uploaded_file:0,1M,png,jpg,jpeg',

        ];
        $rules = array_merge($rules,$update_rules);

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }
    public function form_data_collection(){

        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->short_name = $_REQUEST['short_name'] ?? $this->short_name;
        $this->theme_color = $_REQUEST['theme_color'] ?? $this->theme_color;
        $this->background_color = $_REQUEST['background_color'] ?? $this->background_color;
        $this->before_image = $_REQUEST['before_image'] ?? $this->before_image;
        $this->appVersion = $_REQUEST['appVersion'] ?? $this->appVersion;


        return true;
    }
    public function save_images(){
        $debugger = new Debugger();
        $file_instance = new FileAction();


        $default_image_switch = 0;
        //upload logo image
        $upload_image = $file_instance->image_uploader("image","pwa image",$default_image_switch ? 'item' : '',false);

        if ($upload_image->status){
            $upload_data = $upload_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_image);
        }
        if (!$this->image){
            $this->image = $this->before_image;
        }
        if (!$this->image){
            $debugger->add_message('Image required');
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }
}