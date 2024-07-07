<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/9/2022
 * Time: 2:06 PM
 */

class UserLocationActivity
{
    public $model;
    public $assistant;

    use \System\UserLocationActivity\Model\UserLocationActivityTrait;

    public $assigned = 0;
    public $from_api = 0;

    public $subscription_array = array();
    public function __construct($connection = null)
    {

        $this->model = new System\UserLocationActivity\Model\UserLocationActivity();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new System\UserLocationActivity\Model\UserLocationActivityView());
        $sql = "where user_id = :user_id ";
        $data = array(
            ":user_id" => $user_id
        );
        $result = $this->assistant->crud->retriever("user_location_activity",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->user_id = $user_id;
        }
        return true;

    }

    public function get_activities($requirement=array()){
        $debugger = new Debugger();
        $profile_type = $requirement['profile_type'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new \System\UserLocationActivity\Model\UserLocationActivityOnlineView());
        $sql = " left join profiles on profiles.user_id = user_location_activity.user_id 
        where profiles.active != :delete 
        and user_location_activity.last_active_time > :current_time and user_location_activity.user_id not like :system_designer 
        ";

        $data = array(
            ":delete" => 2,
            ":system_designer" => (new IdInformation())->id_type('system_designer'),
            ":current_time" => $this->assistant->time->current_time_stamp(),
        );


        if ($profile_type){
            $sql .= " and profiles.type = :profile_type ";
            $data[':profile_type'] = $profile_type;
        }

        $debugger->data = $this->assistant->crud->retriever("user_location_activity",$columns,$sql,$data,true);
        $debugger->status = 1;
        return $debugger;

    }
    public function create(){
        return $this->assistant->crud->creator("user_location_activity",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){
        return $this->assistant->crud->modifier("user_location_activity","where user_id = :user_id",array(
            "updates" => array(
                "last_active_time" => $this->last_active_time,
                "entry_time" => $this->entry_time,
                "last_latitude" => $this->last_latitude,
                "last_longitude" => $this->last_longitude,
                "image" => $this->image,
            ),
            "condition_data" => array(
                ":user_id" => $this->user_id
            )
        ));
    }

    public function assign(){
        $result = false;
        if ($this->assigned){
            $this->update();
        }
        else{
            $result = $this->create();
        }
        return $result;
    }

    public function last_day_record_save(){
        $last_day_activity = new LastDayUserLocationActivity($this->assistant->crud->connection);

        $last_day_activity->previous_day_record_clear($this->user_id);
        $last_day_activity->last_active_time = $this->last_active_time;
        $last_day_activity->last_longitude = $this->last_longitude;
        $last_day_activity->last_latitude = $this->last_latitude;
        $last_day_activity->entry_time = $this->entry_time;
        $last_day_activity->user_id = $this->user_id;
        $last_day_activity->image = $this->image;

        $last_day_activity->create();
    }

    public function save_selfie_attendance()
    {
        $debugger = new Debugger();
        $user_institute = new UserInstitute($this->assistant->crud->connection);
        $user_institute->update_properties($this->user_id);
        if (!$user_institute->assigned){
            $debugger->add_message('Branch not assigned');
            return $debugger;
        }
        $branch_instance = new Branch($this->assistant->crud->connection);
        $branch_instance->update_properties($user_institute->institute_id);

        $institute_device = new InstituteDevice($this->assistant->crud->connection);
        $institute_device->name = "Mobile-".$branch_instance->code;
        $institute_device->serial_number = strtolower($institute_device->name);
        $institute_device->institute_id = $user_institute->institute_id;
        if (!$institute_device->is_exist($institute_device->institute_id,$institute_device->serial_number)){
            $institute_device->create();
        }

        (new Attendance($this->assistant->crud->connection))->send_attendance_to_api(array(
            array(
                "user_id" => $user_institute->device_user_id,
                "method" => "selfie",
                "check_time" => $this->entry_time
            )
        ),$institute_device->serial_number);

        $debugger->status = 1;

        return $debugger;
    }


    public function save(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে type field আছে
            // Default value দিয়ে দিলাম

            $user_id = $_REQUEST['user_id'] ?? $this->assistant->client->logged_user_id();
            $this->update_properties($user_id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

//
            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }
//
//            $image_upload = new Debugger();
//            $image_upload->status = 1;





            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$image_upload){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assign();
                $this->last_day_record_save();

                if((new IdInformation())->id_type_name($this->user_id) == "admin"){
                    $app_install_time = (new Admin($this->assistant->crud->connection))->get_first_app_install_time($this->user_id);
                    $app_install_time = $app_install_time ? $app_install_time : $this->entry_time;
                    (new Admin($this->assistant->crud->connection))->update_last_location($this->last_latitude,$this->last_longitude,$this->user_id,$this->last_active_time,$this->entry_time,$app_install_time);

                }

                if ($this->image and $image_upload->status){
                    $selfie_attendance = $this->save_selfie_attendance();

                    if (!$selfie_attendance->status){
                        $debugger_instance->merge_issues_from_other($selfie_attendance);
                    }

                }

                $selfie_attendance = $this->save_selfie_attendance();

                if (!$selfie_attendance->status){
                    $debugger_instance->merge_issues_from_other($selfie_attendance);
                }


                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data['last_time'] = $this->assistant->time->text_date_time("",$this->entry_time);
                    $debugger_instance->add_message('Saved');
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

    public function save_images(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        $default_image_switch = 1;
        if ($this->user_id){
            $default_image_switch = 0;
        }

        //upload profile image
        $upload_profile_image = $file_instance->image_uploader("image","selfie_attendance","",false);
        if ($upload_profile_image->status){
            $upload_data = $upload_profile_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_profile_image);
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }


    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'latitude'                  => 'required',
            'longitude'                 => 'required',
        ];


        $validation = $validation_instance->validate($rules);
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){
        $this->from_api = $_REQUEST['from_api'] ?? $this->from_api;
        $this->last_longitude = $_REQUEST['longitude'] ?? $this->last_longitude;
        $this->last_latitude = $_REQUEST['latitude'] ?? $this->last_latitude;
        $this->last_active_time = $this->assistant->time->next_time(0,0,15,"Y-m-d H:i:s",$this->assistant->time->current_time_stamp());
        $this->entry_time = $this->assistant->time->current_time_stamp();
        $this->user_id = $_REQUEST['user_id'] ?? $this->assistant->client->logged_user_id();
        return true;
    }

}