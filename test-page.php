<?php
require_once 'define.php';
$assistant = new CommonAssistant();
$assistant->print_array((new CronReport($assistant->crud->connection))->cron_types);
?>