<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

set_time_limit(0);
require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    header('Content-Type: application/json');
    echo json_encode((new other())->main_domain_database_update());
    return;
}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){

}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
