<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../packages/vendor/autoload.php');

$client = new Client();
echo $client->main_domain();
?>
