<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');
require_once(PROJECT_ROOT . "controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();
$access_instance = new Access($assistant->crud->connection);
$menu_instance = new Menu($assistant->crud->connection);
$admins = $assistant->crud->retriever("admins","user_id",
    "where user_id like :user_id and active != :delete",array(
        ":delete" => 2,
        ":user_id" => (new IdInformation())->id_type("admin")."%"
    ),true);

foreach ($admins as $admin){
    foreach ($menu_instance->second_stage_ids as $menu_id){
        $access_instance->update_properties($admin['user_id'],"access_menu","admin",$menu_id,1);
        $access_instance->assign();

    }

}

$assistant->print_array($admins);
echo "--------------------------------------------done-------------------------------------------\n";


?>
