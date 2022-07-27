<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');

$assistant = new CommonAssistant();
$limit = 500;

$assistant->print_array((new WebSiteHandShack())->get_domain_config());

?>
