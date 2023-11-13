<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:31 PM
 */

class Customer extends Profile
{
    public $model;
    public $assistant;

    use \App\Customer\Model\CustomerTrait;

    public $sale_person_id = "";
    public $location_id = "";
    public $generated_password = "";
    public $new_password = "";
    public $type = "";
    public $amount = 0;
    public $assigned = 0;
    public $age = 0;
    public $last_shipping_address = '';
    public $last_courier = 0;
    public $last_courier_area = 0;

    public $therapy_schedule_date_string = '';
    public $therapy_schedule_dates = array();

    public $settings;

    use CustomerVendorBalanceUpdateTrait;

    public function __construct($connection=null)
    {
        parent::__construct($connection);
        $this->model = new App\Customer\Model\Customer();
        $this->assistant = new CommonAssistant($connection);
        $this->type = "customer";

        $this->settings = new Setting($connection);
        $this->settings->update_property();

    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerView());
        $sql = "left join profiles on customers.user_id = profiles.user_id 
        left join profiles as sale_person_profile on sale_person_profile.user_id = customers.sale_person 
        left join tags as location_tag on location_tag.id = customers.location  
        
        left join profiles as doctor_profile on doctor_profile.user_id = customers.doctor 
        left join tags as chamber_tag on chamber_tag.id = customers.doctor_institute  
        
        
        left join accounts_last_updates as balance_update on balance_update.user_id = customers.user_id and 
        balance_update.account_id = :receivable_account_id and balance_update.branch_id = '' and balance_update.service_id = '' and 
        balance_update.additional_service_id = '' and balance_update.connector_id = ''   
        
        
        where customers.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("customers",$columns,$sql,array(
            ":user_id" => $user_id,
            ":receivable_account_id" => (new AccountsMask($this->assistant->crud->connection))->get_receivable_account()
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        $this->balance = $this->assistant->number->negative_number($this->assistant->number->amount($this->balance,2));

        $this->age = $this->assistant->time->age_calculator($this->birth_date,true,false,false);
        if (!$this->age){
            $this->age = "0 Year";
        }
        if ($this->death_date == '0000-00-00'){
            $this->death_date = "";
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        $therapy_schedules = (new CustomerTherapySchedule($this->assistant->crud->connection))->get_schedules($user_id);
        $therapy_schedule_dates = array();
        foreach ($therapy_schedules as $therapy_schedule){
            $therapy_schedule_dates[] = $therapy_schedule['date'];
        }

        $this->therapy_schedule_date_string = join(", ",$therapy_schedule_dates);
        $this->therapy_schedule_dates = $therapy_schedule_dates;


        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();

        if ($setting_instance->ecommerce){
            $last_invoice = (new Sale($this->assistant->crud->connection))->get_last_shipping_invoice_sale($user_id);
            if ($last_invoice){
                $this->last_courier = $last_invoice['courier_id'];
                $this->last_courier_area = $last_invoice['courier_area'];
                $this->last_shipping_address = $last_invoice['shipping_address'];
            }
            else{
                $this->last_shipping_address = $this->address;
            }
        }


        return true;
    }
    public function update_balance_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerBalanceView());
        $sql = "
        left join accounts_last_updates as balance_update on balance_update.user_id = customers.user_id and 
        balance_update.account_id = :receivable_account_id and balance_update.branch_id = '' and balance_update.service_id = '' and 
        balance_update.additional_service_id = '' and balance_update.connector_id = ''   
        
        
        where customers.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("customers",$columns,$sql,array(
            ":user_id" => $user_id,
            ":receivable_account_id" => (new AccountsMask($this->assistant->crud->connection))->get_receivable_account()
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        $this->balance = $this->assistant->number->negative_number($this->assistant->number->amount($this->balance,2));

        return true;
    }



    public function get_customer(){
        return $this->assistant->crud->object_vars_by_model(new App\Customer\Model\CustomerPropertyView(),$this);
    }
    public function get_first_entry_date($patient=true){
        $result = $this->assistant->crud->retriever("customers","date(time) as date",($patient ? "where patient = '1'" : "")." limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date($patient=true){
        $result = $this->assistant->crud->retriever("customers","date(time) as date",($patient ? "where patient = '1'" : "")." order by time desc limit 1");
        return $result['date'] ?? date("Y-m-d");
    }
    public function update_config_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerConfigView());
        $sql = "where customers.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("customers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;
    }

    public function customer_document_data($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerDocumentView());
        $sql = "left join profiles on profiles.user_id = customers.user_id 
        where customers.user_id = :user_id ";
        return $this->assistant->crud->retriever("customers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function get_customer_for_order($mobile){
        $debugger = new Debugger();
        $sql = "
        where profiles.mobile = :mobile and profiles.user_id like :user_id and profiles.active != :delete ";

        $customer = $this->assistant->crud->retriever("profiles","user_id",$sql,array(
            ":mobile" => $mobile,
            ":delete" => 2,
            ":user_id" => (new IdInformation())->id_type("customer")."%",
        ));

        if ($customer){
            $this->update_properties($customer['user_id']);
            $debugger->data = $this->get_customer();
            $debugger->status = 1;
        }

        return $debugger;

    }

    public function get_user_id_by_mobile($mobile){
        $sql = "
        where profiles.mobile = :mobile and profiles.user_id like :user_id and profiles.active != :delete ";

        $customer = $this->assistant->crud->retriever("profiles","user_id",$sql,array(
            ":mobile" => $mobile,
            ":delete" => 2,
            ":user_id" => (new IdInformation())->id_type("customer")."%",
        ));
        return $customer['user_id'] ?? '';
    }





    public function get_document_creator_customer($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerDocumentCreatorView());
        $sql = "left join profiles on customers.user_id = profiles.user_id 
        where customers.user_id = :user_id ";
        return $this->assistant->crud->retriever("customers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function update_balance($user_id,$balance){
        $this->assistant->crud->modifier("customers","where user_id = :user_id",array(
            "updates" => array(
                "balance" => $balance
            ),
            "condition_data" => array(
                ":user_id" => $user_id
            )
        ));
        return true;
    }
    public function update_notify_date($user_id,$notify_date){
        $this->assistant->crud->modifier("customers","where user_id = :user_id",array(
            "updates" => array(
                "notify_date" => $notify_date
            ),
            "condition_data" => array(
                ":user_id" => $user_id
            )
        ));
        return true;
    }
    

    public function estimate_customers($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $user_ids = $requirement['user_ids'] ?? '';
        if (gettype($user_ids) != 'array'){
            $user_ids = explode(",",$user_ids);
        }
        $user_ids = $array_instance->remove_empty_elements($user_ids);

        $sql = " left join profiles on profiles.user_id = customers.user_id  
        left join tags as location_tag on location_tag.id = customers.location  
        left join profiles as sale_person_info on sale_person_info.user_id = customers.sale_person 
        
        left join profiles as doctor_profile on doctor_profile.user_id = customers.doctor 
        left join tags as chamber_tag on chamber_tag.id = customers.doctor_institute    
        
         where profiles.active = :active and 
        (
            customers.contact_person like :contact_person_keyword or 
            profiles.name like :name_keyword or 
            sale_person_info.name like :sale_person_name_keyword or 
            profiles.mobile like :mobile_keyword or 
            profiles.member_id like :member_keyword 
        ) 
        ";


        $sql_data = array(
            ":active" => 1,
            ":sale_person_name_keyword" => "%".$search_keyword."%",
            ":contact_person_keyword" => "%".$search_keyword."%",
            ":name_keyword" => "%".$search_keyword."%",
            ":mobile_keyword" => "%".$search_keyword."%",
            ":member_keyword" => "%".$search_keyword."%",
        );

        if ($user_ids){
            $join_user_ids = $this->assistant->crud->sql_in_maker($user_ids);
            $sql .= " and customers.user_id in($join_user_ids) ";
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }


        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerListSelectizeView());
        $debugger->data = $this->assistant->crud->retriever("customers",$columns,$sql,$sql_data,true);
        foreach ( $debugger->data as $index => $item){
            $debugger->data[$index]['age'] = $this->assistant->time->age_calculator($item['birth_date'],true,false,false);
        }
        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $user_ids ? 0 : 1);

        return $debugger;
    }
    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("customers");
        try{
            $data_table->column_update("member_id","profiles.member_id");
//            $data_table->column_update("sale_person","sale_person_profile.name");
//            $data_table->column_update("location","location_tag.tag");
            $data_table->column_update("mobile","profiles.mobile");
            $data_table->column_update("name","profiles.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerListDataTableView());

        $join_sql = "";

        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "admin" and $this->settings->distribution and (new Admin($this->assistant->crud->connection))->is_dependable_admin($this->assistant->client->logged_user_id())){
            $join_sql .= " left join sale_representative_distributors on sale_representative_distributors.distributor_id = customers.user_id
             left join sale_representatives on sale_representatives.user_id = sale_representative_distributors.user_id 
             ";
        }

        $sql = " left join profiles on customers.user_id = profiles.user_id 
        left join profiles as sale_person_profile on sale_person_profile.user_id = customers.sale_person 
        left join tags as location_tag on location_tag.id = customers.location  
        $join_sql 
         where  customers.active != :delete and $data_table->like_sql 
         
         ";
        $data = array(
            ":delete" => 2,
        );

        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "admin" and $this->settings->distribution and (new Admin($this->assistant->crud->connection))->is_dependable_admin($this->assistant->client->logged_user_id())){
            $join_area_ids = $this->assistant->crud->sql_in_maker((new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id()));
            $sql .= " and sale_representatives.cluster_id in($join_area_ids) group by customers.user_id ";
        }

        $sql .= $data_table->order_sql;
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $debugger->status = 1;
        return $debugger;

    }
    public function get_enrol_requirement(){
        $debugger = new Debugger();

        $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);
        // make member id
        $member_id_maker_instance->create('customer',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
        $this->member_id = $member_id_maker_instance->generated_id;
        $debugger->data['member_id'] = $member_id_maker_instance->generated_id;
        $debugger->status = 1;
        return $debugger;
    }
    public function data_table_format_list_referrer($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("customers");
        try{
            $data_table->column_update("name","profiles.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerReferrerListDataTableView());

        $sql = " left join profiles on customers.user_id = profiles.user_id 
         where  customers.active != :delete and $data_table->like_sql  and customers.sale_person = :sale_person
         $data_table->order_sql
         ";
        $data = array(
            ":delete" => 2,
            ":sale_person" => $this->assistant->client->logged_user_id(),
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $debugger->status = 1;
        return $debugger;

    }

    public function get_advance_due_customers($requirement=array(),$limit=0,$skip=0){
        $columns = $this->assistant->crud->columns_by_model(new \App\Customer\Model\CustomerBalanceAdvanceDueView());
        $before_week_date = $this->assistant->time->next_time(-6,0,0,"Y-m-d",$this->assistant->time->current_time_stamp());

        $sql = "left join accounts_last_updates as balance_update on balance_update.user_id = customers.user_id and 
            balance_update.account_id = :receivable_account_id and balance_update.branch_id = '' and balance_update.service_id = '' and 
            balance_update.additional_service_id = '' and balance_update.connector_id = ''  
            
            left join profiles on profiles.user_id = customers.user_id 
            
            left join documents on documents.receiver_id = customers.user_id 
            left join payments on payments.document_id = documents.document_id 
                where 
                balance_update.accural_balance > :zero_balance and 
                profiles.active != :delete   
                and (customers.notify_date <= :current_date) 
                ";


        $data = array(
            ":zero_balance" => 0,
            ":current_date" => date("Y-m-d"),
            ":delete" => 2,
            ":before_week_date" => $before_week_date,
            ":receivable_account_id" => (new AccountsMask($this->assistant->crud->connection))->get_receivable_account(),

        );



        $sql .= " group by customers.user_id having due_found = 1 ";
        if ($limit){
            $sql .= "  limit $skip,$limit ";
        }

        $data = $this->assistant->crud->retriever("customers",$columns,$sql,$data,true);

        foreach ($data as $index => $item){
            $data[$index]['balance'] = $this->assistant->number->amount($item['balance']);
            $data[$index]['total_amount'] = $this->assistant->number->amount($item['total_amount']);
        }

        return $data;


    }

    public function send_text_message(){
        $text_message_sender_instance = new TextMessageSender($this->assistant->crud->connection);
        $settings_instance = new Setting($this->assistant->crud->connection);
        $settings_instance->update_property();
        $settings_instance->update_customer_bulk_message_template_property();

        $template_key = "customer_registration";
        if ($settings_instance->customer_bulk_promotion_switches[$template_key]){
            $text_message_sender_instance->template = $settings_instance->customer_bulk_message_templates[$template_key];

            $text_message_sender_instance->company_name = $settings_instance->company_name;
            $text_message_sender_instance->user_name = $this->name;
            $text_message_sender_instance->user_type = $this->type;
            $text_message_sender_instance->password = $this->generated_password;
            $text_message_sender_instance->mobile = $this->mobile;
            $text_message_sender_instance->send($this->mobile);
        }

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

            /// মোবাইল নাম্বার  এবং ইমেইল duplicate  কিনা চেক করে নিতে হবে। // step 3
            $email_exist = parent::is_email_exist();
            if ($email_exist){
                $debugger_instance->add_message("Email already used");
            }

            $mobile_exist = parent::is_mobile_exist();
            if ($mobile_exist){
                $debugger_instance->add_message("Mobile number already used");
            }

            $member_id_exist = parent::is_member_id_exist();
            if ($member_id_exist){
                $debugger_instance->add_message("Customer id already used");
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

                //save customer
                $this->assistant->crud->creator("customers",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->save_patient_schedules();
                /// registration message by message queue
                $this->send_text_message();

                $debugger_instance->data['member_id'] = $this->member_id;
                $debugger_instance->add_property('member_id',$this->member_id);
                $debugger_instance->add_property('user_id',$this->user_id);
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
            $validation_result = $this->form_data_validation();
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
            $email_exist = parent::is_email_exist();
            if ($email_exist){
                $debugger_instance->add_message("Email already used");
            }

            $mobile_exist = parent::is_mobile_exist();
            if ($mobile_exist){
                $debugger_instance->add_message("Mobile number already used");
            }

            $member_id_exist = parent::is_member_id_exist();
            if ($member_id_exist){
                $debugger_instance->add_message("Customer id already used");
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

                //update vendor
                $sql = "where user_id = :user_id ";
                $this->assistant->crud->modifier("customers",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":user_id" => $this->user_id
                    )
                ));

                (new CustomerTherapySchedule($this->assistant->crud->connection))->delete_schedules($this->user_id);
                $this->save_patient_schedules();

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

        //upload profile image
        $upload_profile_image = $file_instance->image_uploader("image",$this->type."profile",$default_image_switch ? 'profile' : '');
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

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name'                  => 'required',
            'mobile'                => 'required|integer|min:10',
            'address_line_1'           => 'required',
            'death_date'           => 'date',
        ];
        $rules = array_merge($rules,$update_rules);

        if (isset($_REQUEST['from_document'])){
            unset($rules['bangla_name']);
        }

        if (isset($_REQUEST['simple_registration'])){
            unset($rules['address_line_1']);
        }

        if (isset($_REQUEST['patient'])){
            $rules['birth_date'] = "required";
            $rules['gender'] = "required";
            $rules['doctor'] = "required";
            $rules['doctor_institute'] = "required";
        }

        $validation = $validation_instance->validate($rules,array(
            "address_line_1" => "Address required",
            "bangla_name" => "Company name bangla required",
            "sales_person" => "Sales person required",
            "area" => "Location required",
            "doctor_institute" => "Hospital required",
            "birth_date" => "Age required",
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

        $default_password = $this->password;
        $default_active = $this->active;
        $this->password = $_REQUEST['password'] ?? $this->password;
        $this->new_password = $_REQUEST['password'] ?? '';
        $this->active = 0;
        if ($this->user_id){
            if ($this->user_id == $this->assistant->client->logged_user_id()){
                $this->active = $default_active;
            }
        }
        $this->active = $_REQUEST['active'] ?? $this->active;

        $this->mobile = $_REQUEST['mobile'] ?? $this->mobile;
        $this->email = $_REQUEST['email'] ?? $this->email;
        $this->second_contact = $_REQUEST['second_contact'] ?? $this->second_contact;
        $this->address = $_REQUEST['address_line_1'] ?? $this->address;
        $this->address_in_english =  $_REQUEST['english_address'] ?? $this->address_in_english;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->bangla_name = $_REQUEST['bangla_name'] ?? $this->bangla_name;
        $this->contact_person = $_REQUEST['contact_person'] ?? $this->contact_person;
        $this->sale_person = $_REQUEST['sales_person'] ?? $this->sale_person;
        $this->location = $_REQUEST['area'] ?? $this->location;
        $this->birth_date = $_REQUEST['birth_date'] ?? $this->birth_date;
        $this->death_date = $_REQUEST['death_date'] ?? $this->death_date;
        $this->gender = $_REQUEST['gender'] ?? $this->gender;
        $this->doctor = $_REQUEST['doctor'] ?? $this->doctor;
        $this->doctor_institute = $_REQUEST['doctor_institute'] ?? $this->doctor_institute;
        $this->patient = 0;
        $this->patient = $_REQUEST['patient'] ?? $this->patient;
        $this->status_type = $_REQUEST['status_type'] ?? $this->status_type;

        $this->member_id = $_REQUEST['member_id'] ?? $this->member_id;

        /// password encripted by md5

        if (!isset($_REQUEST['simple_registration'])){
            if (!$this->user_id){
                $string_instance = new StringAction();
                $this->password = $string_instance->password_generator();
            }
        }


        $this->generated_password = $this->password;
        $this->password = md5($this->password);
        if ($this->user_id and !$this->new_password){
            $this->password = $default_password;
        }

        return true;
    }

    public function save_patient_schedules(){
        $schedule_instance = new CustomerTherapySchedule($this->assistant->crud->connection);
        foreach (($_REQUEST['therapy_dates'] ?? array()) as $date){
            $schedule_instance->user_id = $this->user_id;
            $schedule_instance->date = $date;
            $schedule_instance->create();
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

                $this->assistant->crud->modifier("customers","where user_id = :user_id",array(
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

    public function sale_person_update($sale_person_id,$customer_id){
        return $this->assistant->crud->modifier("customers","sale_person = :sale_person_id where user_id = :customer_id",array(
            ":sale_person_id" => $sale_person_id,
            ":customer_id" => $customer_id,
        ));

    }

    public function get_default_customer(){
        $debugger = new Debugger();
        try{
            $customer_id = "";
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_properties('software_default_customer','','','');
            $customer_instance = new Customer($this->assistant->crud->connection);
            $customer_instance->update_properties($setting_instance->value);

            if ($customer_instance->assigned and $customer_instance->active != 2){
                $customer_id = $setting_instance->value;
            }
            else{
                $_REQUEST['name'] = "Unknown";
                $_REQUEST['address_line_1'] = "Unknown";
                $_REQUEST['contact_person'] = "Unknown";
                $_REQUEST['second_contact'] = "Unknown";
                $_REQUEST['active'] = 1;
                $_REQUEST['mobile'] = "013123456523";

                new MysqlTransaction(function ($transaction) use(&$debugger,&$setting_instance,&$customer_id){
                    $customer_add = $this->add();
                    if ($customer_add->status){
                        $setting_instance->value = $this->user_id;
                        $setting_instance->assign();
                        $customer_id = $this->user_id;
                        $transaction->status = 1;

                    }
                    else{
                        $debugger->merge_issues_from_other($customer_add);
                    }

                },function ($transaction) use(&$debugger){
                    $debugger->add_error($transaction->error);
                },$this->assistant->crud->connection);



            }

            $get_customer_info = $this->estimate_customers(array(
                "user_ids" => $customer_id
            ),1);
            $debugger->data = $get_customer_info->data[0] ?? array();


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }

}