<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 8/8/2022
 * Time: 9:16 PM
 */

class MachineRequestHandler
{

    public function reply($machine_data){

        $debugger = new Debugger();
        $debugger->add_property('time',(new Time())->current_time_stamp());
        $command = $machine_data['cmd'];
        if ($command == "reg"){
            $debugger->status = 1;
            $debugger->add_property('status_code',200);

        }
        // attendance log reply
        elseif($command == "sendlog"){
            $mode_name = array("finger","card","password");
            $request_data = array();
            foreach ($machine_data['record']  as $log){
                $request_data[] = array(
                    "user_id" => $log['enrollid'],
                    "method" => 'finger',
                    "check_time" => $log['time'],
                );
            }

            // Prepare POST query
            $postvars = array_merge(array(
                'request_type' => 'attendance',
                'machine_sn' => $machine_data['sn'],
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
                $debugger->status = 1;
                $debugger->add_property('status_code',200);
            }
            else{
                $debugger->messages = $response['messages'];
                $debugger->errors = $response['errors'];
            }

        }
        // new user add
        elseif($command == "senduser"){
            $debugger->status = 1;
            $debugger->add_property('status_code',200);
        }

        else{
            $debugger->add_message("Unknown command");
        }

        return $debugger;
    }

}