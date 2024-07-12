<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT . "api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if (isset($_REQUEST['data']) and isset($_REQUEST['machine_sn']) and isset($_REQUEST['request_type'])) {

        $error_throw = $_REQUEST['error_throw'] ?? 1;
        $request_type = $_REQUEST['request_type'];
        $machine_sn = $_REQUEST['machine_sn'];
        $data = json_decode($_REQUEST['data'], true);

        $attendance_instance = new Attendance();
        $error_log_ids = array();

        foreach ($data as $attr){
            $_REQUEST['device_sn'] = $machine_sn;
            $_REQUEST['method'] = $attr['method'];
            $_REQUEST['device_user_id'] = $attr['user_id'];
            $_REQUEST['time'] = $attr['check_time'];
            $save_attendance = $attendance_instance->add();
            if (!$save_attendance->status){
                $error_log_ids[] = $attr['log_id'] ?? 0;
                $response->merge_issues_from_other($save_attendance);



                $file_storage = new FileStorage();
                $file_storage->create_or_update($machine_sn);


                if ($error_throw){
                    break;
                }


            }
        }

        $response->add_property('error_log_ids',$error_log_ids);

        if (!$response->issue_found()){
            $response->status = 1;
        }

    }
    else{
        $response->add_error('Data format invalid');
    }


}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){



}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
