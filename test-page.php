<?php
require_once 'define.php';
$assistant = new CommonAssistant();
//print_r($assistant->time->current_time_stamp())."<br>";

function UTCTimeToLocalTime($time, $tz = '', $FromDateFormat = 'Y-m-d H:i:s', $ToDateFormat = 'Y-m-d H:i:s')
{
    if ($tz == '')
        $tz = date_default_timezone_get();

    $utc_datetime = DateTime::createFromFormat($FromDateFormat, $time, new
    DateTimeZone('UTC'));
    $local_datetime = $utc_datetime;

    $local_datetime->setTimeZone(new DateTimeZone($tz));
    return $local_datetime->format($ToDateFormat);
}

echo UTCTimeToLocalTime(date("Y-m-d H:i:s"),'America/Caracas')."<br>";
echo date_default_timezone_get()."<br>";
$assistant->print_line($assistant->time->current_time_stamp());
?>