<?php

require_once 'controllers/packages/vendor/autoload.php';
$assistant = new CommonAssistant();
print_r($assistant->time->current_time_stamp());
?>