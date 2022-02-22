<?php
echo date_default_timezone_get()."<br>";
require_once 'define.php';
$assistant = new CommonAssistant();
$assistant->print_line(date_default_timezone_get());
echo $assistant->time->UTCTimeToLocalTime('2022-02-22 01:01:00','Asia/Dhaka');

?>