<?php

require_once 'define.php';
$assistant = new CommonAssistant();

echo $assistant->time->time_convert_by_zone("2020-02-22 01:01:00");
?>