<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');

$assistant = new CommonAssistant();
$debugger = new Debugger();
$cloud_storage = new CloudStorageBucket();

$file_root = PROJECT_ROOT;
if (isset($argv)){
    parse_str($argv[2] ?? '',$params);
    $file_root=$params['project_root'] ?? PROJECT_ROOT;
}

try{

    $tables = array(
        "admins" => array("nid","signature"),
        "branches" => array("banner","logo"),
        "doctors" => array("nid","signature"),
        "system_designers" => array("nid","signature"),
        "items" => array("image"),
        "profiles" => array("image"),
        "support_images" => array("image"),
    );


    $default_images = array_values((new FileAction())->default_image('',true));
    $array_instance = new ArrayAction();

    foreach ($tables as $table => $fields){
        echo $table." scanning \n";
        $files_result = $assistant->crud->retriever($table,join(",",array_merge($fields,array('id'))),"",array(),true);
        foreach ($files_result as $item){
            foreach ($fields as $field){
                if ($item[$field]){
                    $default_index = $array_instance->index_number_in_list($default_images,$item[$field]);
                    if (!strlen($default_index)){
                        echo "Preparing $field : ".$file_root.$item[$field]." \n";
                        if (file_exists($file_root.$item[$field])){
                            echo " File exist and uploading ".$item[$field]." \n";
                            $file_link = $cloud_storage->upload_file($file_root.$item[$field],$item[$field]);
                            $status = $assistant->crud->modifier($table,"where id = :id",array(
                                "updates" => array(
                                    $field => $file_link
                                ),
                                "condition_data" => array(
                                    ":id" => $item['id']
                                )
                            ));
                            if ($status){
                                echo $table." updated by cloud file of ".$file_link." \n";
                            }


                        }
                    }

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
