<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');

$assistant = new CommonAssistant();
$debugger = new Debugger();
$cloud_storage = new CloudStorageBucket();
try{

    $assistant->print_array((new WebSiteHandShack())->get_domain_config());
    $tables = array(
//        "admins" => array("nid","signature"),
        "branches" => array("banner","logo"),
//        "doctors" => array("nid","signature"),
//        "system_designers" => array("nid","signature"),
//        "items" => array("image"),
//        "profiles" => array("image"),
//        "support_images" => array("image"),
    );

    foreach ($tables as $table => $fields){
        echo $table." scanning \n";
        $files_result = $assistant->crud->retriever($table,join(",",array_merge($fields,array('id'))),"",array(),true);
        foreach ($files_result as $item){
            foreach ($fields as $field){
                echo "uploading $field \n";
                if (file_exists(PROJECT_ROOT.$item[$field])){
                    echo "uploading ".$item[$field]." \n";
                    $file_link = $cloud_storage->upload_file(PROJECT_ROOT.$item[$field],$item[$field]);
//                    $status = $assistant->crud->modifier($table,"where id = :id",array(
//                        "updates" => array(
//                            $field => $file_link
//                        ),
//                        "condition_data" => array(
//                            ":id" => $item['id']
//                        )
//                    ));
//                    if ($status){
//                        echo $table." updated by cloud file of ".$file_link." \n";
//                    }


                }
            }
        }
    }


}catch (Exception $exception){
    $debugger->add_error($exception->getMessage());
}

if (!$debugger->issue_found()){
    $debugger->status = 1;
}

print_r($debugger->conclusion());

?>
