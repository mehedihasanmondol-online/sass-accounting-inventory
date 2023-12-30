<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:41 PM
 */

use DeviceDetector\DeviceDetector;
use DeviceDetector\Parser\Device\DeviceParserAbstract;
class Device
{
    public $model;
    public $assistant;

    use \Record\Device\Model\DeviceTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new Record\Device\Model\Device();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($user_id){
        $client_instance = new Client();
        $ip = $client_instance->getRealIpAddr();
        DeviceParserAbstract::setVersionTruncation(DeviceParserAbstract::VERSION_TRUNCATION_NONE);

        $userAgent = $_SERVER['HTTP_USER_AGENT']; // change this to the useragent you want to parse

        $dd = new DeviceDetector($userAgent);

        $dd->parse();
        $this->user_id = $user_id;
        if (!$dd->isBot()) {
            $clientInfo = $dd->getClient();
            $osInfo = $dd->getOs();

            $this->type = $dd->getDeviceName();
            $this->name = $osInfo['name'] ?? 'Unknown';
            $this->version = $osInfo['version'] ?? 'Unknown';
            $this->platform = $osInfo['platform'] ?? 'Unknown';
            $this->brand_name = $dd->getBrandName();
            $this->model_number = $dd->getModel();
            $this->client_type = $clientInfo['type'] ?? 'Unknown';
            $this->client_name = $clientInfo['name'] ?? 'Unknown';
            $this->ip = $ip;

        }
        $this->time = $this->assistant->time->current_time_stamp();

        $columns = $this->assistant->crud->columns_by_model(new Record\Device\Model\DeviceView());
        $sql = "where user_id=:user_id and ip=:ip and name = :name and brand_name = :brand_name and model_number = :model_number and 
                        type = :type and version = :version and platform = :platform and client_type = :client_type and client_name = :client_name and 
                        active != :delete";
        $data = array(
            ":user_id" => $this->user_id,
            ":ip" => $this->ip,
            ":name" => $this->name,
            ":brand_name" => $this->brand_name,
            ":model_number" => $this->model_number,
            ":type" => $this->type,
            ":version" => $this->version,
            ":platform" => $this->platform,
            ":client_type" => $this->client_type,
            ":client_name" => $this->client_name,
            ":delete" => 2,
        );

        $result = $this->assistant->crud->retriever("devices",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }

        else{
            $this->active = 1;
            $this->assigned = 0;
        }

        return true;

    }

    public function get_device(){
        return $this->assistant->crud->object_vars_by_model(new Record\Device\Model\DeviceView(),$this);
    }
    public function get_devices($user_id){
        $columns = $this->assistant->crud->columns_by_model(new Record\Device\Model\DeviceView());
        $sql = "where user_id=:user_id and active != :delete";
        $data = array(
            ":user_id" => $user_id,
            ":delete" => 2,
        );

        return $this->assistant->crud->retriever("devices",$columns,$sql,$data,true);
    }

    public function get_history($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $user_id = $requirement['user_id'] ?? '';


        $columns = $this->assistant->crud->columns_by_model(new \Record\Device\Model\LoggedDeviceReportView());
        $sql = " left join profiles on profiles.user_id = devices.user_id 
        
        left join admins on admins.user_id = profiles.user_id 
        left join tags as admin_tag on admin_tag.id = admins.designation 
        
        left join auditors on auditors.user_id = profiles.user_id 
        left join tags as auditor_tag on auditor_tag.id = auditors.designation 
        
        left join system_designers on system_designers.user_id = profiles.user_id 
        left join tags as system_designer_tag on system_designer_tag.id = system_designers.designation 
        
        left join doctors on doctors.user_id = profiles.user_id 
        left join tags as doctor_tag on doctor_tag.id = doctors.designation 
        
        where  devices.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($start_date){
            $sql .= " and DATE(devices.time)>=:start_date ";
            $data[':start_date'] = $start_date;

        }

        if ($end_date){
            $sql .= " and DATE(devices.time)<=:end_date ";
            $data[':end_date'] = $end_date;

        }

        if ($user_id){
            $sql .= " and devices.user_id = :user_id ";
            $data[':user_id'] = $user_id;

        }

        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type !== "system_designer"){
            $sql .= "  and devices.user_id not like :system_user   ";
            $data[':system_user'] = (new IdInformation())->id_type('system_designer')."%";
        }

        $sql .= " order by devices.time desc ";


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("devices",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $designation = "";
            if ($item['user_type'] == 'doctor'){
                $designation = $item['doctor_designation'];
            }
            elseif ($item['user_type'] == 'admin'){
                $designation = $item['admin_designation'];
            }
            elseif ($item['user_type'] == 'auditor'){
                $designation = $item['auditor_designation'];
            }
            elseif ($item['user_type'] == 'system_designer'){
                $designation = $item['system_designer_designation'];
            }
            unset($debugger->data[$index]['doctor_designation']);
            unset($debugger->data[$index]['admin_designation']);
            unset($debugger->data[$index]['auditor_designation']);
            unset($debugger->data[$index]['system_designer_designation']);
            $debugger->data[$index]['designation'] = $designation;

            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("",$item['time']);
        }
        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $user_id ? 0 : 1);
        return $debugger;

    }

    public function add(){
        return $this->assistant->crud->creator("devices",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }
    public function reset_devices($user_id){
        $sql = " where user_id = :user_id and active != :delete";
        return $this->assistant->crud->modifier("devices",$sql,array(
            "updates" => array(
                "active" => 2,
            ),
            "condition_data" => array(
                ":user_id" => $user_id,
                ":delete" => 2
            )
        ));

    }

    public function assign(){
        $result = false;
        if (!$this->assigned){
            $result = $this->add();
        }
        return $result;
    }
    
    

}