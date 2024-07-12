<?php
$response = array(
    "messages" => array(),
    "errors" => array(),
    "status" => 0
);

//require_once __DIR__."/../../define.php";

$reply = "";

//
///// if sn request key exist
if (isset($_REQUEST['SN'])){
    $sn = $_REQUEST['SN'];
    /// update device info process
    if (isset($_REQUEST['INFO'])){
        $reply='OK';
    }
}
else{
    $response['messages'][] = "Sn not defined";
}

//try {
//    $pdo = new PDO("mysql:host=localhost;dbname=admin_fas_system", 'admin_fas_system', '70557082');
//
//    $query = $pdo->prepare("insert into requests(data) values(:data)");
//    $execute = $query->execute(array(
//        ":data" => $_SERVER['REQUEST_URI']."\n".file_get_contents('php://input')."\n".json_encode(array_merge($_REQUEST,apache_request_headers(),$response))
//    ));
//} catch (PDOException $e) {
//    //                die("connection off");
//}


echo $reply;

