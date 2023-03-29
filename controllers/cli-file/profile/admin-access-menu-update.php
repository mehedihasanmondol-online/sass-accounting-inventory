<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');
require_once(PROJECT_ROOT . "controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();
$fix = (new ProfileFix($assistant->crud->connection))->access_menu();
$assistant->print_array($fix->conclusion());
?>
