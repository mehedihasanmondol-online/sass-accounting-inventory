<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');

$assistant = new CommonAssistant();
$calculation = (new AccountTestByRandomEntry($assistant->crud->connection))->execute();
print_r($calculation->conclusion());

?>
