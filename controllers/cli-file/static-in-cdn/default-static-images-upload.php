<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');

$assistant = new CommonAssistant();
$debugger = new Debugger();
$path = "static/app/assets/img/default/";
$files = array_diff(scandir(PROJECT_ROOT.$path), array('.', '..'));
$cloud_storage = new CloudStorageBucket();
try{
    foreach ($files as $file){
        $cloud_storage->upload_file(PROJECT_ROOT.$path.$file,$path.$file,false);
        echo 'Uploading '.$file."\n";
    }
}catch (Exception $exception){
    $debugger->add_error($exception->getMessage());
}

if (!$debugger->issue_found()){
    $debugger->status = 1;
}

print_r($debugger->conclusion());

?>
