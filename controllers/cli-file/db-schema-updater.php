<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');

echo "Text message sender running...";
try{
    $response = (new other())->main_domain_database_update();
    (new ExecutionPrintAssistant())->print_array($response);

}catch (Exception $exception){}

?>
