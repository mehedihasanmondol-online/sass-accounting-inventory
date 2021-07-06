<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:41 PM
 */

use DeviceDetector\DeviceDetector;
use DeviceDetector\Parser\Device\DeviceParserAbstract;
class Device extends CommonAssistant
{
    function assign_device(){

        $result = "";
        $client = new Client();

        $user_id = $client->logged_user_id();
        if ($user_id){
            $controller_info = $this->crud->retriever("controllers","*","where user_id = :user_id",array(
                ":user_id" => $user_id
            ));

            if ($controller_info){
                $maximum_device_allow = $controller_info['maximum_device_allow'];

                $ip = $client->getRealIpAddr();
                DeviceParserAbstract::setVersionTruncation(DeviceParserAbstract::VERSION_TRUNCATION_NONE);

                $userAgent = $_SERVER['HTTP_USER_AGENT']; // change this to the useragent you want to parse

                $dd = new DeviceDetector($userAgent);

                $dd->parse();

                if (!$dd->isBot()) {
                    $clientInfo = $dd->getClient();
                    $osInfo = $dd->getOs();
                    $device_type = $dd->getDeviceName();
                    $device_name = $osInfo['name'];
                    $version = $osInfo['version'];
                    $platform = $osInfo['platform'];
                    $brand = $dd->getBrandName();
                    $model = $dd->getModel();
                    $client_type = $clientInfo['type'];
                    $client_name = $clientInfo['name'];

                    $device_info = array(
                        ":user_id" => $user_id,
                        ":ip" => $ip ? $ip : "",
                        ":name" => $device_name ? $device_name : "",
                        ":brand_name" => $brand ? $brand : "",
                        ":model_number" => $model ? $model : "",
                        ":type" => $device_type ? $device_type : "",
                        ":version" => $version ? $version : "",
                        ":platform" => $platform ? $platform : "",
                        ":client_type" => $client_type ? $client_type : "",
                        ":client_name" => $client_name ? $client_name : "",
                    );
                    //check if exist
                    $check_sql = "where user_id=:user_id and ip=:ip and name = :name and brand_name = :brand_name and model_number = :model_number and 
                        type = :type and version = :version and platform = :platform and client_type = :client_type and client_name = :client_name and 
                        active != :delete";
                    $check_sql_data = $device_info;
                    $get_data = $this->crud->retriever("devices","id",$check_sql,array_merge($check_sql_data,array(":delete" => 2)));

                    if (!$get_data){
                        $id_generator = new IdGenerator();
                        new MysqlTransaction(function ($transaction) use($user_id,$id_generator,$maximum_device_allow,$device_info,&$result){

                            if ($id_generator->id_type_name($user_id) != "system_designer"){
                                $before_assigned_devices = $this->crud->retriever("devices","id","where user_id = :user_id and active != :delete",array(
                                    ":user_id" => $user_id,
                                    ":delete" => 2
                                ),true);
                                if (count($before_assigned_devices) >= $maximum_device_allow){
                                    /// suspend user
                                    try{
                                        $update = $this->crud->modifier("controllers","active = :active where user_id = :user_id",array(
                                            ":user_id" => $user_id,
                                            ":active" => 0
                                        ));
                                        if (!$update){
                                            throw new Exception("Status change failed of logged user");
                                        }
                                    }catch (Exception $exception){

                                    }

                                    throw new Exception("You are not allowed for this device!<br> Contact your IT Admin.");
                                }
                            }


                            $columns = "user_id,ip,name,brand_name,model_number,type,version,platform,client_type,client_name,time,active";
                            $values = ":user_id,:ip,:name,:brand_name,:model_number,:type,:version,:platform,:client_type,:client_name,:time,:active";

                            $time = new Time();
                            $data = array_merge($device_info,array(
                                ":time" => $time->current_time_stamp(),
                                ":active" => 1
                            ));
                            try{
                                $creator= $this->crud->creator("devices",$columns,$values,$data);
                                if ($creator){
                                    $result = $this->crud->connection->lastInsertId();
                                }
                            }catch (Exception $exception){
                            }
                            if ($result){
                                $transaction->transaction_status = 1;
                            }

                        });

                    }
                    else{
                        $result = $get_data['id'];
                    }

                }
            }

        }
        return $result;

    }
}