<?php
require_once '../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$return_object = array(
    "status" => 0,
    "errors" => array(),
    "messages" => array()
);
//$login = new Login();
//$return_object = $login->login();
//
//header('Content-Type: application/json');
//echo json_encode($return_object);



require_once 'db_create.php';
$subscription = json_decode(file_get_contents('php://input'), true);

if (!isset($subscription['endpoint'])) {
    echo 'Error: not a subscription';
    return;
}

$method = $_SERVER['REQUEST_METHOD'];
$response = array(
    "status" => 0,
    "messages" => [],
);
switch ($method) {
    case 'POST':
        // create a new subscription entry in your database (endpoint is unique)
        $myQuery = "SELECT * FROM subscribers WHERE endpoint = ".$db->quote($subscription['endpoint']);
        try{
            $result = $db->query($myQuery)->fetch(PDO::FETCH_ASSOC);
            if($result['id'] == NULL || $result['id'] == ""){
                $my_query = "REPLACE INTO subscribers (endpoint, publicKey, authToken) VALUES (".$db->quote($subscription['endpoint']).", ".$db->quote($subscription['publicKey']).", ".$db->quote($subscription['authToken'])."); ";
                try {
                    $db->exec($my_query);
                    $response['status'] = 1;
                }
                catch(PDOException $e)
                {
                    $response['messages'][] = $e->getMessage();;
                }
            }
            else{
                $response['status'] = 1;
//
//                $my_query = "UPDATE subscribers SET (endpoint='".$db->quote($subscription['endpoint'])."', publicKey='".$db->quote($subscription['publicKey'])."', authToken='".$db->quote($subscription['authToken'])."'); ";
//                try {
//                    $db->exec($my_query);
//                    $response['status'] = 1;
//                }
//                catch(PDOException $e)
//                {
//                    $response['messages'][] = $e->getMessage();;
//                }

            }


        }
        catch(PDOException $e){
        }
        break;
    case 'PUT':

        // create a new subscription entry in your database (endpoint is unique)
        $myQuery = "SELECT * FROM subscribers WHERE endpoint = ".$db->quote($subscription['endpoint']);
        try{
            $result = $db->query($myQuery)->fetch(PDO::FETCH_ASSOC);
            if($result['id'] == NULL || $result['id'] == ""){
                $my_query = "REPLACE INTO subscribers (endpoint, publicKey, authToken) VALUES (".$db->quote($subscription['endpoint']).", ".$db->quote($subscription['publicKey']).", ".$db->quote($subscription['authToken'])."); ";
                try {
                    $db->exec($my_query);
                    $response['status'] = 1;
                }
                catch(PDOException $e)
                {
                    $response['messages'][] = $e->getMessage();;
                }
            }
            else{
                $response['status'] = 1;
//
//                $my_query = "UPDATE subscribers SET (endpoint='".$db->quote($subscription['endpoint'])."', publicKey='".$db->quote($subscription['publicKey'])."', authToken='".$db->quote($subscription['authToken'])."'); ";
//                try {
//                    $db->exec($my_query);
//                    $response['status'] = 1;
//                }
//                catch(PDOException $e)
//                {
//                    $response['messages'][] = $e->getMessage();;
//                }

            }


        }
        catch(PDOException $e){
        }
        break;
    case 'DELETE':
        // delete the subscription corresponding to the endpoint
        $myQuery = "SELECT * FROM subscribers WHERE endpoint = ".$db->quote($subscription['endpoint']);
        try{
            $result = $db->query($myQuery)->fetch(PDO::FETCH_ASSOC);
            if($result['id'] != NULL){
                $my_query = "DELETE FROM subscribers WHERE endpoint = ".$db->quote($subscription['endpoint']);
                // exit($my_query);
                try {
                    $db->exec($my_query);
                    $response['status'] = 1;
                }
                catch(PDOException $e)
                {
                    $response['messages'][] = $e->getMessage();;
                }

            }
        }
        catch(PDOException $e){
        }
        break;

    default:
        $response['messages'][] = "Error: method not handled";
}

header('Content-Type: application/json');
if ($response['messages']){
    $response['status'] = 0;
}
echo json_encode($response);