<?php
$response = array(
    "messages" => array(),
    "errors" => array(),
    "status" => 0
);
$reply = "";

require_once __DIR__ . "/../../controllers/packages/vendor/autoload.php";
require_once __DIR__."/../../machine-controller/DeactivatedMachines.php";
$device_sn = $_REQUEST['SN'] ?? '';


if (in_array($device_sn,(new FileStorage())->read())){
    echo $reply;
    die();

}


//if (in_array($device_sn,(new DeactivatedMachines())->list)){
//    echo $reply;
//    die();
//
//}

require_once __DIR__."/../../define.php";





///// if sn request key exist
if (isset($_REQUEST['SN'])){
    $sn = $_REQUEST['SN'];
    /// registration process
    if (isset($_REQUEST['options']) and isset($_REQUEST['pushver']) and isset($_REQUEST['language'])){

        $time = strtotime((new AttendanceLog())->last_log_time($sn));

        $reply="GET OPTION FROM:".$sn."\n";
        $reply.="Stamp=".$time."\n";
        $reply.="OpStamp=".$time."\n";
        $reply.="ATTLOGStamp=".$time."\n";
        $reply.="OPERLOGStamp=".$time."\n";
        $reply.="ErrorDelay=10\n";
        $reply.="Delay=10\n";
        $reply.="TransTimes=08:00;09:00;10:00;11:30;13:00;15:00;18:00\n";
        $reply.="TransInterval=5\n";
        $reply.="TransFlag=1111000000\n";
        $reply.="TimeZone=6\n";
        $reply.="Realtime=1\n";
        $reply.="Encrypt=0\n";

    }

    elseif(isset($_REQUEST['table'])){
        $table = $_REQUEST['table'];

        if ($table == "OPERLOG"){
            $body_data = file_get_contents('php://input');
            $lines = explode("\n",$body_data);
            $reply = "OK: ".count($lines);
        }
        /// attedance logs
        elseif ($table == "ATTLOG"){
            $body_data = file_get_contents('php://input');
            $lines = explode("\n",$body_data);
            $total_line = count($lines);
            /// add attendance record information
            $records = array();

            $mode_name = array("finger","card","password");
            $att_method = array(
                "1" => "0",
                "2" => "1",
                "0" => "2",
            );

            $request_data = array();

            foreach ($lines as $line){
                $line_parts = explode("\t",$line);
                if (count($line_parts) > 5){
                    $request_data[] = array(
                        "user_id" => $line_parts[0],
                        "method" => 'finger',
                        "check_time" => $line_parts[1],
                    );

                }

            }

            // Prepare POST query
            $postvars = array_merge(array(
                'request_type' => 'attendance',
                'machine_sn' => $sn,
                'data' => json_encode($request_data)
            ));

            $postdata = http_build_query($postvars);

            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, "https://".(new Client())->main_domain().'/api/record/setAttendance.php');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;
            if ($status){
                $reply = "OK: ".$total_line;
            }

            else{
                $raw_response .= "_".$sn;
                (new FileStorage())->create_or_update($sn);
                (new FileStorage(PROJECT_ROOT."uploads/machine-controller/logs/".(new StringAction())->clear_unwanted_character((new Client())->main_domain())."_data.json") )->create($raw_response);
            }

        }

    }
    else{
        $response['messages'][] = "Unknown request";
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
//        ":data" => $reply."\n".$_SERVER['REQUEST_URI']."\n".file_get_contents('php://input')."\n".json_encode(array_merge($_REQUEST,apache_request_headers(),$response))
//    ));
//} catch (PDOException $e) {
//    //                die("connection off");
//}


echo $reply;

