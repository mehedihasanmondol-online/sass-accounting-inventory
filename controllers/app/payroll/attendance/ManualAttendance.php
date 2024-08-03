<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class ManualAttendance
{
    public $model;
    public $assistant;

    use \App\ManualAttendance\Model\ManualAttendanceTrait;

    public $institute_device = '';
    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new App\ManualAttendance\Model\ManualAttendance();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($institute_id,$user_id,$date,$device_sn){
        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendance\Model\ManualAttendanceView());
        $sql = "where institute_id = :institute_id and user_id = :user_id  and device_sn = :device_sn and date = :date";
        $data = array(
            ":institute_id" => $institute_id,
            ":user_id" => $user_id,
            ":device_sn" => $device_sn,
            ":date" => $date,
        );
        $result = $this->assistant->crud->retriever("manual_attendance",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }
        return true;

    }

    public function is_exist($institute_id,$user_id,$date,$device_sn){
        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendance\Model\ManualAttendanceView());
        $sql = "where institute_id = :institute_id and user_id = :user_id  and device_sn = :device_sn and date = :date";
        $data = array(
            ":institute_id" => $institute_id,
            ":user_id" => $user_id,
            ":device_sn" => $device_sn,
            ":date" => $date,
        );
        return $this->assistant->crud->retriever("manual_attendance",$columns,$sql,$data);

    }



    public function is_log_assign($user_id,$time){
        $sql = "where user_id = :user_id and time = :time";
        $data = array(
            ":user_id" => $user_id,
            ":time" => $time,
        );
        return $this->assistant->crud->retriever("manual_attendance",'id',$sql,$data);

    }


    public function last_log_time($device_sn){
        $sql = "where device_sn = :device_sn order by id desc";
        $data = array(
            ":device_sn" => $device_sn
        );
        $result = $this->assistant->crud->retriever("manual_attendance",'time',$sql,$data);
        return $result['time'] ?? $this->assistant->time->current_time_stamp();

    }




    public function get_attendance_log(){
        return $this->assistant->crud->object_vars_by_model(new App\ManualAttendance\Model\ManualAttendanceView(),$this);
    }

    public function get_attendance($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $institute_id = $requirement['institute_id'] ?? '';
        $date = $requirement['date'] ?? '';
        $action = $requirement['action'] ?? 'save';

        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendance\Model\ManualAttendanceView());
        $sql = " where  manual_attendance.id > :initial ";
        $data = array(
            ":initial" => 0,
        );

        if ($institute_id){
            $sql .= " and manual_attendance.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }

        if ($date){
            $sql .= " and manual_attendance.date = :date ";
            $data[':date'] = $date;
        }
        if ($action != 'save'){
            $sql .= " and manual_attendance.status = :pending ";
            $data[':pending'] = 0;
        }


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("manual_attendance",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['event_in_time_string'] = "N/A";
            $debugger->data[$index]['event_out_time_string'] = "N/A";

            if ($item['event_in_time']){
                $debugger->data[$index]['event_in_time_string'] = date("h:i A", strtotime($item['event_in_time']));

            }
            if ($item['event_out_time']){
                $debugger->data[$index]['event_out_time_string'] = date("h:i A", strtotime($item['event_out_time']));

            }

        }
        $debugger->status = 1;


        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0);
        return $debugger;

    }
    public function get_attendance_data($document_id){
        $debugger = new Debugger();

        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendance\Model\ManualAttendanceDocumentView());
        $sql = "left join admins on admins.user_id = manual_attendance.user_id 
        left join profiles on manual_attendance.user_id = profiles.user_id 
        left join tags as designation_tag on designation_tag.id = admins.designation 
        
         where  manual_attendance.document_id = :document_id  ";
        $data = array(
            ":document_id" => $document_id,
        );

        $debugger->data = $this->assistant->crud->retriever("manual_attendance",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['event_in_time_string'] = "N/A";
            $debugger->data[$index]['event_out_time_string'] = "N/A";

            if ($item['event_in_time']){
                $debugger->data[$index]['event_in_time_string'] = date("h:i A", strtotime($item['event_in_time']));

            }
            if ($item['event_out_time']){
                $debugger->data[$index]['event_out_time_string'] = date("h:i A", strtotime($item['event_out_time']));

            }

            if ($item['in_time']){
                $debugger->data[$index]['in_time'] = $this->assistant->time->text_date_time("g:i A",$item['in_time']);
            }

            if ($item['out_time']){
                $debugger->data[$index]['out_time'] = $this->assistant->time->text_date_time("g:i A",$item['out_time']);

            }


        }

        $debugger->status = 1;

        return $debugger;

    }


    public function create(){
        $result = $this->assistant->crud->creator("manual_attendance",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
    }

    public function estimate_profiles($institute_id,$date,$device_sn){
        $debugger = new Debugger();

        $join_sql = " inner join profiles on admins.user_id = profiles.user_id 
            left join user_institutes on user_institutes.user_id = profiles.user_id 
            ";

        $columns = $this->assistant->crud->columns_by_model(new \App\ManualAttendance\Model\ProfileListWithImageView());


        $sql = " $join_sql 
        
        left join tags as admin_tag on admin_tag.id = admins.designation 

         where profiles.active = :active 
        ";

        $sql_data = array(
            ":active" => 1,
        );

        $sql .= " and  user_institutes.institute_id = :institute_id ";
        $sql_data[':institute_id'] = $institute_id;


        $debugger->data = $this->assistant->crud->retriever("admins",$columns,$sql,$sql_data,true);

        $debugger->status = 1;

        return $debugger;
    }


    public function save_attendance(){
        $total_selected = 0;
        foreach (($_REQUEST['users'] ?? array()) as $index => $user_id){
            $status = $_REQUEST['selected_user_id'][$user_id] ?? 0;
            if ($status){
                $total_selected++;
                $note = $_REQUEST['notes'][$index];
                $in_time = "";
                if ($_REQUEST['in_time'][$index]){
                    $in_time = date("H:i", strtotime($_REQUEST['in_time'][$index])).":00";

                }
                $out_time = "";
                if ($_REQUEST['out_time'][$index]){
                    $out_time = date("H:i", strtotime($_REQUEST['out_time'][$index])).":00";

                }

                $this->update_properties($this->institute_id,$user_id,$this->date);
                if ($this->assigned){
                    $this->update_fields($this->id,array(
                        "event_in_time" => $in_time,
                        "event_out_time" => $out_time,
                        "note" => $note,
                        "creator_id" => $this->creator_id,
                        "document_id" => $this->document_id,
                    ));
                }
                else{
                    $this->user_id = $user_id;
                    $this->note = $note;
                    $this->event_in_time = $in_time;
                    $this->event_out_time = $out_time;
                    $this->create();
                }
            }

        }

        if (!$total_selected){
            throw new Exception("At least 1 profile selected required.");
        }

        foreach (($_REQUEST['deselected_user_id'] ?? array()) as $user_id => $value){

            $this->assistant->crud->deleter("manual_attendance",
                "where user_id = :user_id and date = :date and institute_id = :institute_id",
                array(
                    ":user_id" => $user_id,
                    ":date" => $this->date,
                    ":institute_id" => $this->institute_id
                ));


        }
    }
    public function send_attendance(){
        $user_institutes = (new UserInstitute($this->assistant->crud->connection))->get_user_institutes("",$this->institute_id,"admin");
        $array_instance = new ArrayAction();
        $shift_instance = new ShiftSetting($this->assistant->crud->connection);
        $logs = array();

        foreach (($_REQUEST['users'] ?? array()) as $index => $user_id){
            $status = $_REQUEST['selected_user_id'][$user_id] ?? 0;
            if ($status){
                $user = $array_instance->query_in_array($user_institutes,array(
                    "user_id" => $user_id,
                ));

                if ($user){
                    $in_time = "";
                    if ($_REQUEST['in_time'][$index]){
                        $in_time = date("H:i", strtotime($_REQUEST['in_time'][$index])).":00";
                    }
//                    else{
//                        (new Attendance($this->assistant->crud->connection))->delete_attendance_by_event_type($user_id,$user['shift_id'],$this->date,"present");
//                    }
                    $out_time = "";
                    if ($_REQUEST['out_time'][$index]){
                        $out_time = date("H:i", strtotime($_REQUEST['out_time'][$index])).":00";
                    }
//                    else{
//                        echo 'dkfdkdf';
//                        (new Attendance($this->assistant->crud->connection))->delete_attendance_by_event_type($user_id,$user['shift_id'],$this->date,"exit");
//                    }


                    if ($in_time){
                        $logs[] = array(
                            "user_id" => $user['device_user_id'],
                            "method" => "manual",
                            "check_time" => $this->date." ".$in_time
                        );
                    }
                    if ($out_time){
                        $logs[] = array(
                            "user_id" => $user['device_user_id'],
                            "method" => "manual",
                            "check_time" => $this->date." ".$out_time
                        );
                    }





                }
            }


        }

        if ($logs){
            // Prepare POST query
            $postvars = array_merge(array(
                'request_type' => 'attendance',
                'machine_sn' => $this->institute_device,
                'data' => json_encode($logs)
            ));

            $postdata = http_build_query($postvars);

            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, 'http://'.$this->assistant->client->main_domain().'/api/record/setAttendance.php');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;
            if (!$status){
                throw new Exception($raw_response);
            }
        }
        else{
            throw new Exception("Change not found");
        }
    }

    public function set_document_id(){
        $result = new Debugger();
        $manual_attendance_request = new ManualAttendanceRequest($this->assistant->crud->connection);
        $manual_attendance_request->update_properties_by_date($this->institute_id,$this->date,$this->institute_device);

        if ($manual_attendance_request->assigned){
            $this->document_id = $manual_attendance_request->document_id;
            $manual_attendance_request->update_fields($this->document_id,array(
                "active" => 0,
                "device_sn" => $this->institute_device
            ));
        }
        else{
            $add = $manual_attendance_request->add();
            if (!$add->status){
                $result->merge_issues_from_other($add);
            }
            $this->document_id = $manual_attendance_request->document_id;
        }

        if (!$result->issue_found()){
            $result->status = 1;
        }

        return $result;

    }

    public function add(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $set_document = $this->set_document_id();
                if (!$set_document->status){
                    $debugger_instance->merge_issues_from_other($set_document);
                    return $debugger_instance;
                }
                $this->save_attendance();
//                $this->send_attendance();

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function save_and_apporve_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'institute_device'                  => 'required',
            'institute_id'                  => 'required',
            'date'           => 'required',
            'user_id'           => 'required',
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }


    public function save_and_apporve_form_data_collection(){

        $this->form_data_collection();
        $this->event_in_time = $_REQUEST['event_in_time'] ?? $this->event_in_time;
        $this->event_out_time = $_REQUEST['event_out_time'] ?? $this->event_out_time;
        $this->user_id = $_REQUEST['user_id'] ?? $this->user_id;

        $filled = 0;

        if ($this->event_out_time){
            $this->event_out_time = date("H:i", strtotime($this->event_out_time)).":00";
            $filled = 1;
        }
        else{
            $this->event_out_time = "00:00:00";
        }

        if ($this->event_in_time){
            $this->event_in_time = date("H:i", strtotime($this->event_in_time)).":00";
            $filled = 1;
        }
        else{
            $this->event_in_time = "00:00:00";
        }

        if (!$filled){
//            throw new Exception("In or Out required");
        }

        return true;
    }


    public function approve()
    {
        $institute_device = new UserInstitute($this->assistant->crud->connection);
        $institute_device->update_properties($this->user_id);
        $logs = array();


        if ($this->event_in_time){
            $logs[] = array(
                "user_id" => $institute_device->device_user_id,
                "method" => "manual",
                "check_time" => $this->date." ".$this->event_in_time
            );
        }
        if ($this->event_in_time == '00:00:00' or !$this->event_in_time){
            (new Attendance())->delete_attendance_by_for_manual($this->user_id,$this->date,array("present","late"));

        }

        if ($this->event_out_time){
            $logs[] = array(
                "user_id" => $institute_device->device_user_id,
                "method" => "manual",
                "check_time" => $this->date." ".$this->event_out_time
            );
        }

        if ($this->event_out_time == '00:00:00' or !$this->event_out_time){
            (new Attendance())->delete_attendance_by_for_manual($this->user_id,$this->date,array("exit","early","late_and_early"));

        }

        if ($logs){
            // Prepare POST query
            $postvars = array(
                'request_type' => 'attendance',
                'machine_sn' => $this->institute_device,
                'data' => json_encode($logs)
            );

            $postdata = http_build_query($postvars);

            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, 'http://'.$this->assistant->client->main_domain().'/api/record/setAttendance.php');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
            $raw_response = curl_exec($curl);
            $response = json_decode($raw_response,true);
            $status = $response['status'] ?? 0;
            if (!$status){
                throw new Exception($raw_response);
            }
            else{
                $this->update_fields($this->id,array(
                    "status" => 1
                ));
            }
        }
    }
    public function save_and_approve($approve=0){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->save_and_apporve_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->save_and_apporve_form_data_collection();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$approve){
                $this->assistant->crud->connection = $transaction->connection;

                if ($record = $this->is_exist($this->institute_id,$this->user_id,$this->date,$this->device_sn)){
                    $this->id = $record['id'];
                    $this->update_fields($this->id,array(
                        "event_in_time" => $this->event_in_time,
                        "event_out_time" => $this->event_out_time,
                        "creator_id" => $this->creator_id,
                        "status" => $this->status,
                    ));

                }
                else{
                    $this->create();
                }


                if ($approve){
                    $this->approve();;
                }

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }


    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'institute_device'                  => 'required',
            'institute_id'                  => 'required',
            'date'           => 'required',
            'users'           => 'array',
            'users.*'           => 'required',
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }


    public function form_data_collection(){

        $this->institute_id = $_REQUEST['institute_id'] ?? $this->institute_id;
        $this->institute_device = $_REQUEST['institute_device'] ?? $this->institute_device;
        $this->device_sn = $this->institute_device;
        $this->date = $_REQUEST['date'] ?? $this->date;
        $this->creator_id = $this->assistant->client->logged_user_id();
        $this->status = 0;

        return true;
    }





    public function update_fields($id,$updates){
        $result = $this->assistant->crud->modifier("manual_attendance","where id = :id",array(
            "updates" => $updates,
            "condition_data" => array(
                ":id" => $id
            )
        ));
        return $result;
    }


}