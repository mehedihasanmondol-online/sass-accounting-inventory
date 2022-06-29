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

$response = (new ServerManagement())->import_db(array(
    "host_name" => "localhost",
    "db_name" => "import_test_1",
    "user_name" => "root",
    "password" => "",
));