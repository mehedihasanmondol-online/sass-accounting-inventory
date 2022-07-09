<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

use Google\Cloud\Storage\StorageClient;

class CloudStorageBucket
{
    public $project_id = 'storied-glazing-340216';
    public $bucket_name = 'digi-care-asian-user-bucket';
    public $secret_file = "";
    public $file_prefix = "https://cdn.digitcare.click/";
    public $file_bucket_prefix = 'https://storage.googleapis.com/';

    public function __construct()
    {
        $this->secret_file = PROJECT_ROOT.'controllers/system/google-cloud/bucket-storage/storied-glazing-340216-44e94b608cb4.json';
        $this->file_bucket_prefix .= $this->bucket_name."/";
    }


    function upload_file($source_path,$destination_path,$with_customer_id=true){
        $web_site_instance = new WebSiteHandShack();
        $file_name = $destination_path;
        if ($with_customer_id){
            $file_name = $web_site_instance->customer_id."/".$destination_path;
        }
        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        $bucket = $storage->bucket($this->bucket_name);
        $object = $bucket->upload(
            fopen($source_path, 'r'),
            [
                'predefinedAcl' => 'publicRead',
                'name' => $file_name
            ]
        );

        return $this->file_prefix.$file_name;
    }

    function upload_raw_stream($raw_stream,$destination_path,$with_customer_id=true){
        $web_site_instance = new WebSiteHandShack();
        $file_name = $destination_path;
        if ($with_customer_id){
            $file_name = $web_site_instance->customer_id."/".$destination_path;
        }
        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        $bucket = $storage->bucket($this->bucket_name);
        $object = $bucket->upload(
            $raw_stream,
            [
                'predefinedAcl' => 'publicRead',
                'name' => $file_name
            ]
        );

        return $this->file_prefix.$file_name;
    }
    function delete_file($path){

        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        try{
            $bucket = $storage->bucket($this->bucket_name);
            $object = $bucket->object($path);
            $object->delete();
        }catch (Exception $exception){

        }


        return true;
    }
    function is_file_exist($path){

        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        $bucket = $storage->bucket($this->bucket_name);
        $object = $bucket->object($path);
        return $object->exists();
    }
    function get_file($path){
        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        $bucket = $storage->bucket($this->bucket_name);
        return $bucket->object($path);
    }

    function get_file_updated_uri($path){
        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        $bucket = $storage->bucket($this->bucket_name);
        return $this->file_prefix.$path."?generation=".$bucket->object($path)->info()['generation'];
    }

    function cors_info(){
        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        $bucket = $storage->bucket($this->bucket_name);
        return $bucket->info();
    }
    function update_cors(){
        $storage = new StorageClient([
            'keyFilePath' => $this->secret_file,
        ]);

        $bucket = $storage->bucket($this->bucket_name);
         $method = 'GET';
         $origin = 'https://company122noyon.digitcare.click';
         $responseHeader = 'Content-Type';
         $maxAgeSeconds = 3600;

        $bucket->update([
            'cors' => null,

        ]);

    }




}