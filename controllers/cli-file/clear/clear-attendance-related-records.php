<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');

$assistant = new CommonAssistant();
$response = new Debugger();
try{
    $truncate_tables = array();
    $clear_tables = array(
        "documents"
        ,"calendar"
        ,"day_off_configurations"
//        ,"bulk_sms"
        ,"attendance"
        ,"attendance_logs"
        ,"applications"
        ,"application_users"
        ,"manual_attendance"
        ,"staff_movement"

    );
    foreach ($clear_tables as $table_name){
        $truncate_tables[] = "TRUNCATE `".$table_name."`";
    }
    $truncate_sql = join(";",$truncate_tables);

    $assistant->crud->connection->exec($truncate_sql);

    $response->add_message("Done");
    $response->status = 1;

}catch (Exception $exception){
    $response->add_error($exception->getMessage());
}
$assistant->print_array($response);

?>
