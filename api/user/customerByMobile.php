<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){

}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){

    $response->data = (new Profile())->profile_by_mobile($_REQUEST['mobile']);

    if ($response->data){
        $response->status = 1;
    }
}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
