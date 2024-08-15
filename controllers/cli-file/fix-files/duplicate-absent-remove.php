<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');
require_once(PROJECT_ROOT . "controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();
$calculation = (new AbsentReGenerate($assistant->crud->connection))->duplicate_absent_remove();
print_r($calculation->conclusion());

?>
