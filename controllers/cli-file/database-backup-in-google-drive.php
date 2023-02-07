<?php

set_time_limit(0);

require_once(__DIR__ . '/../../define.php');

$debugger = new Debugger();
$backup_instance = new GoogleDriveBackup();

echo "Google drive database backup start...";
$debugger = $backup_instance->upload();
(new ExecutionPrintAssistant())->print_array($debugger->conclusion());

?>
