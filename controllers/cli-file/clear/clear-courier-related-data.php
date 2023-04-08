<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');

$assistant = new CommonAssistant();
$truncate_tables = array();
$clear_tables = array(
    "couriers",
    "courier_areas",
    "courier_pricing_rules",
    "courier_pricing_rule_items",

);
foreach ($clear_tables as $table_name){
    $truncate_tables[] = "TRUNCATE `".$table_name."`";
}
$truncate_sql = join(";",$truncate_tables);

try{

    $assistant->crud->connection->exec($truncate_sql);

    echo 'Courier data clear';


}catch (Exception $exception){
    $return_object['errors'][] = $exception->getMessage();
}


?>
