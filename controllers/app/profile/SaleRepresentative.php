<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/12/2021
 * Time: 11:51 AM
 */

class SaleRepresentative extends Profile
{
    public $model;
    public $assistant;

    use \App\SaleRepresentative\Model\SaleRepresentativeTrait;

    public $generated_password = "";
    public $new_password = "";
    public $designation_id = "";
    public $blood_group_id = "";

    public $distributor_id = '';
    public $settings;


    public function __construct($connection=null)
    {
        parent::__construct($connection);
        $this->model = new App\SaleRepresentative\Model\SaleRepresentative();
        $this->assistant = new CommonAssistant($connection);
        $this->type = "sale_representative";
        $this->settings = new Setting($connection);
        $this->settings->update_property();
    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleRepresentative\Model\SaleRepresentativeView());
        $sql = "left join profiles on sale_representatives.user_id = profiles.user_id 
        left join tags as designation_tag on designation_tag.id = sale_representatives.designation 
        left join tags as blood_group_tag on blood_group_tag.id = sale_representatives.blood_group 
        left join monitoring_areas as cluster_info on cluster_info.id = sale_representatives.cluster_id 
        left join monitoring_areas as  area_info on area_info.id = sale_representatives.area_id  
        where profiles.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("sale_representatives",$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        $this->login_schedule = json_decode($this->login_schedule,true);
        $this->basic_salary = $this->assistant->number->amount($this->basic_salary);
        $distributor_instance = new SaleRepresentativeDistributor($this->assistant->crud->connection);
        $distributor_instance->update_properties($user_id);
        $this->distributor_id = $distributor_instance->distributor_id;

        return true;
    }

    public function get_sale_representative(){
        return $this->assistant->crud->object_vars_by_model(new App\SaleRepresentative\Model\SaleRepresentativePropertyView(),$this);
    }

    public function get_sale_representatives($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $distributor_id = $requirement['distributor_id'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new App\SaleRepresentative\Model\SaleRepresentativeListView());
        $sql = " left join profiles on profiles.user_id = sale_representatives.user_id 
        left join sale_representative_distributors on sale_representative_distributors.user_id = sale_representatives.user_id 
         where  (profiles.mobile like :mobile or profiles.name like :name) and sale_representatives.active != :delete";
        $data = array(
            ":mobile" => "%".$search_keyword."%",
            ":name" => "%".$search_keyword."%",
            ":delete" => 2,
        );
        if ($distributor_id){
            $sql .= " and sale_representative_distributors.distributor_id = :distributor_id ";
            $data[':distributor_id'] = $distributor_id;
        }

        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "admin" and $this->settings->distribution){
            $join_area_ids = $this->assistant->crud->sql_in_maker((new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id()));
            $sql .= " and sale_representatives.cluster_id in($join_area_ids) ";
        }


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("sale_representatives",$columns,$sql,$data,true);
        $debugger->status = 1;
        return $debugger;

    }
    public function online_sale_representatives($requirement=array()){
        $debugger = new Debugger();
        $distributor_id = $requirement['distributor_id'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new App\SaleRepresentative\Model\SaleRepresentativeOnlineView());
        $sql = " left join profiles on profiles.user_id = sale_representatives.user_id 
        left join sale_representative_distributors on sale_representative_distributors.user_id = sale_representatives.user_id 
        left join profiles as distributor_profile on distributor_profile.user_id = sale_representative_distributors.distributor_id 
         where sale_representatives.active != :delete 
         and sale_representatives.last_active_time > :current_time
         and sale_representatives.last_longitude != :empty
         ";
        $data = array(
            ":delete" => 2,
            ":empty" => 0,
            ":current_time" => $this->assistant->time->current_time_stamp(),
        );
        if ($distributor_id){
            $sql .= " and sale_representative_distributors.distributor_id = :distributor_id ";
            $data[':distributor_id'] = $distributor_id;
        }

        $debugger->data = $this->assistant->crud->retriever("sale_representatives",$columns,$sql,$data,true);
        $debugger->status = 1;
        return $debugger;

    }


    public function estimate_sale_representatives($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $user_ids = $requirement['user_ids'] ?? '';
        if (gettype($user_ids) != 'array'){
            $user_ids = explode(",",$user_ids);
        }
        $user_ids = $array_instance->remove_empty_elements($user_ids);

        $sql = " left join profiles on profiles.user_id = sale_representatives.user_id  
        left join tags as designation_tag on designation_tag.id = sale_representatives.designation 
        left join sale_representative_distributors on sale_representative_distributors.user_id = sale_representatives.user_id 
        left join profiles as distributor_profile on distributor_profile.user_id = sale_representative_distributors.distributor_id 
                 where profiles.active = :active and 
                (
                profiles.name like :name_keyword or 
                profiles.mobile like :mobile_keyword or 
                profiles.member_id like :member_keyword 
                ) 
                ";


        $sql_data = array(
            ":active" => 1,
            ":name_keyword" => "%".$search_keyword."%",
            ":mobile_keyword" => "%".$search_keyword."%",
            ":member_keyword" => "%".$search_keyword."%",
        );

        if ($user_ids){
            $join_user_ids = $this->assistant->crud->sql_in_maker($user_ids);
            $sql .= " and sale_representatives.user_id in($join_user_ids) ";
        }

        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "admin" and $this->settings->distribution){
            $join_area_ids = $this->assistant->crud->sql_in_maker((new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id()));
            $sql .= " and sale_representatives.cluster_id in($join_area_ids) ";
        }

        $sql .= " limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new \App\SaleRepresentative\Model\sale_representativeselectView());
        $debugger->data = $this->assistant->crud->retriever("sale_representatives",$columns,$sql,$sql_data,true);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['designation'] = $item['distributor_name'];
        }
        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $user_ids ? 0 : 1);
        return $debugger;
    }

    public function get_document_check_sale_representative($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleRepresentative\Model\SaleRepresentativeDocumentCheckView());
        $sql = "left join profiles on sale_representatives.user_id = profiles.user_id 
        where sale_representatives.user_id = :user_id ";
        return $this->assistant->crud->retriever("sale_representatives",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function get_document_creator_sale_representative($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleRepresentative\Model\SaleRepresentativeDocumentCreatorView());
        $sql = "left join profiles on sale_representatives.user_id = profiles.user_id 
        where sale_representatives.user_id = :user_id ";
        return $this->assistant->crud->retriever("sale_representatives",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function save_distributor(){
        $sr_distributor_instance = new SaleRepresentativeDistributor($this->assistant->crud->connection);
        $sr_distributor_instance->update_properties($this->user_id);
        $sr_distributor_instance->user_id = $this->user_id;
        $sr_distributor_instance->distributor_id = $this->distributor_id;
        $sr_distributor_instance->assign();
        return true;
    }

    public function send_text_message(){
        $text_message_sender_instance = new TextMessageSender($this->assistant->crud->connection);
        $settings_instance = new Setting($this->assistant->crud->connection);
        $settings_instance->update_property();
        $settings_instance->update_customer_bulk_message_template_property();

        $template_key = "sale_representative_registration";
        if ($settings_instance->customer_bulk_promotion_switches[$template_key]){
            $text_message_sender_instance->template = $settings_instance->customer_bulk_message_templates[$template_key];

            $text_message_sender_instance->company_name = $settings_instance->company_name;
            $text_message_sender_instance->user_name = $this->name;
            $text_message_sender_instance->user_type = $this->type;
            $text_message_sender_instance->password = $this->new_password;
            $text_message_sender_instance->mobile = $this->mobile;
            $text_message_sender_instance->send($this->mobile);
        }

    }

    public function add(){
        $debugger_instance = new Debugger();
        try{
            $this->type = "sale_representative";
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// মোবাইল নাম্বার  এবং ইমেইল duplicate  কিনা চেক করে নিতে হবে। // step 3
            $email_exist = parent::is_email_exist();
            if ($email_exist){
                $debugger_instance->add_message("Email already used");
            }

            $mobile_exist = parent::is_mobile_exist();
            if ($mobile_exist){
                $debugger_instance->add_message("Mobile number already used");
            }
            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                /// create profile
                parent::create($this->type);

                //save system designer
                $this->assistant->crud->creator("sale_representatives",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->save_distributor();

                /// registration message by message queue
                $this->send_text_message();

                $debugger_instance->data['member_id'] = $this->member_id;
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
    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation(array(
                "password" => "min:8"
            ));
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে user_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['user_id'] ?? $this->user_id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// মোবাইল নাম্বার  এবং ইমেইল duplicate  কিনা চেক করে নিতে হবে। // step 3
//            $email_exist = parent::is_email_exist();
//            if ($email_exist){
//                $debugger_instance->add_message("Email already used");
//            }

            $mobile_exist = parent::is_mobile_exist();
            if ($mobile_exist){
                $debugger_instance->add_message("Mobile number already used");
            }
            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                /// update profile
                parent::update();

                //update admin
                $sql = "where user_id = :user_id ";
                $this->assistant->crud->modifier("sale_representatives",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":user_id" => $this->user_id
                    )
                ));
                $this->save_distributor();
                $debugger_instance->data['member_id'] = $this->member_id;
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
    public function save_images(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        $default_image_switch = 1;
        if ($this->user_id){
            $default_image_switch = 0;
        }
        //upload nid image
        $upload_nid = $file_instance->image_uploader("nid",$this->type."nid",$default_image_switch ? "no_image" : '');
        if ($upload_nid->status){
            $upload_data = $upload_nid->data;
            $this->nid = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_nid);
        }

        //upload profile image
        $upload_profile_image = $file_instance->image_uploader("image",$this->type."profile",$default_image_switch ? 'profile' : '');
        if ($upload_profile_image->status){
            $upload_data = $upload_profile_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_profile_image);
        }
        //upload signature image
        $upload_signature_image = $file_instance->image_uploader("signature",$this->type."signature",$default_image_switch ? 'no_image' : '');
        if ($upload_signature_image->status){
            $upload_data = $upload_signature_image->data;
            $this->signature = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_signature_image);
        }
        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }


    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name'                  => 'required',
//            'member_id'             => 'required',
//            'email'                 => 'required|email',
            'mobile'                => 'required|integer|min:10',
            'designation'           => 'required',
            'password'              => 'required|min:8',
        ];
        $rules = array_merge($rules,$update_rules);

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

        $default_password = $this->password;
        $default_active = $this->active;
        $this->password = $_REQUEST['password'] ?? $this->password;
        $this->new_password = $_REQUEST['password'] ?? '';
        $this->active = 0;
        $this->login_schedule_switch = 0;
        $this->signature_switch = 0;
        if ($this->user_id){
            if ($this->user_id == $this->assistant->client->logged_user_id()){
                $this->active = $default_active;
            }
        }
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->designation = $_REQUEST['designation'] ?? $this->designation;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->mobile = $_REQUEST['mobile'] ?? $this->mobile;
        $this->email = $_REQUEST['email'] ?? $this->email;
        $this->second_contact = $_REQUEST['second_contact'] ?? $this->second_contact;
        $this->joining_date = $_REQUEST['joining_date'] ?? $this->joining_date;
        $this->basic_salary = $_REQUEST['basic_salary'] ?? $this->basic_salary;
        $this->blood_group = $_REQUEST['blood_group'] ?? $this->blood_group;
        $this->address = $_REQUEST['address'] ?? $this->address;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->login_schedule_switch = $_REQUEST['login_schedule_switch'] ?? $this->login_schedule_switch;
        $this->login_schedule = $_REQUEST['login_schedule'] ?? $this->login_schedule;
        $this->login_schedule = json_encode($this->login_schedule);
        $this->signature_switch = $_REQUEST['signature_switch'] ?? $this->signature_switch;

        $this->distributor_id = $_REQUEST['reference_id'] ?? $this->distributor_id;

        $this->cluster_id = $_REQUEST['permission_area'] ?? $this->cluster_id;
        $this->area_id = $_REQUEST['permission_area_parent'] ?? $this->area_id;

        $this->password = md5($this->password);
        if ($this->user_id and !$this->new_password){
            $this->password = $default_password;
        }

        return true;
    }

    public function delete($user_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($user_id,&$debugger){
                $profile_instance = new Profile($this->assistant->crud->connection);
                $profile_instance->update_properties($user_id);

                $debugger->add_property('description',$profile_instance->name);

                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->modifier("profiles","where user_id = :user_id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":user_id" => $user_id
                    )
                ));

                $this->assistant->crud->modifier("sale_representatives","where user_id = :user_id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":user_id" => $user_id
                    )
                ));
                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }

    public function set_sale_representative_online(){
        $debugger = new Debugger();

        try{
            $this->assistant->crud->modifier("sale_representatives","where user_id = :user_id",array(
                "updates" => array(
                    "last_active_time" => $this->assistant->time->next_time(0,0,0,"Y-m-d H:i:s",$this->assistant->time->current_time_stamp(),60),
                    "last_latitude" => $_REQUEST['latitude'],
                    "last_longitude" => $_REQUEST['longitude'],
                ),
                "condition_data" => array(
                    ":user_id" => $this->assistant->client->logged_user_id()
                )
            ));

            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;
    }

}