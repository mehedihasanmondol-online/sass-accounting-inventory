<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../../define.php');

$assistant = new CommonAssistant();
echo "Domain:".$assistant->client->main_domain()." \n ";
$calculation = (new ReceiveGenerateFromTransfer($assistant->crud->connection))->execute();
print_r($calculation->conclusion());

?>
