<?php
//require_once "define.php";
//try{
//    $status = (new ServerManagement())->add_db();
//    print_r($status);
//}catch (Exception $exception){
//    echo $exception->getMessage();
//}
//

require_once "define.php";
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$response = (new ServerManagement())->add_domain("company8.digitcare.click");