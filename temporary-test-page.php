<?php
require_once 'define.php';
require_once 'controllers/packages/vendor/autoload.php';


$assistant = new CommonAssistant();

//(new other())->main_domain_database_update();

$file_url = "api/system/test/background-task-test.php domain=noidea.xyz";
exec("php ".$file_url." > /dev/null &");






















//$expected_kilometer = 1;
//
//$mile = $expected_kilometer / 1.609;
//
//$columns = "
//SQRT(
//    POW(69.1 * (latitude - :startlat), 2) +
//    POW(69.1 * (:startlng - longitude) * COS(latitude / 57.3), 2)) AS distance
//    ,name
//    ,contact_number
//    ,address
//    ,latitude
//    ,longitude
//    ";
//
//$sql = " HAVING distance < :distance ORDER BY distance";
//$query_result = $assistant->crud->retriever("stores",$columns,$sql,array(
//    ":startlat" => 23.857542,
//    ":startlng" => 89.23558399999999,
//    ":distance" => $mile,
//),true);
//

//$columns = "
//    name
//    ,contact_number
//    ,address
//    ,latitude
//    ,longitude
//    ";
//
//$sql = "where latitude BETWEEN  :startlat - DEGREES(:radius) AND  :startlat + DEGREES(:radius)
//AND longitude BETWEEN :startlng - DEGREES(:radius) AND :startlng + DEGREES(:radius)";
//
//$query_result = $assistant->crud->retriever("stores",$columns,$sql,array(
//    ":startlat" => 23.857542,
//    ":startlng" => 89.23558399999999,
//    ":radius" => 0.0253,
//),true);
//



//$assistant->print_array($query_result);

?>
