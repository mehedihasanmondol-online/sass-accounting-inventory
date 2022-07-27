<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../packages/vendor/autoload.php');
define("PROJECT_ROOT",__DIR__."/../../");
echo PROJECT_ROOT;
$client = new Client();
echo $client->main_domain();
?>
