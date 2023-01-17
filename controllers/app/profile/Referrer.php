<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/12/2021
 * Time: 11:51 AM
 */

class Referrer extends Profile
{
    public $model;
    public $assistant;

    use \App\Referrer\Model\ReferrerTrait;

    public $generated_password = "";
    public $new_password = "";
    public $designation_id = "";
    public $blood_group_id = "";
    public $referral_link = "";

    public $payment_methods = array();


    public function __construct($connection=null)
    {
        parent::__construct($connection);
        $this->model = new App\Referrer\Model\Referrer();
        $this->assistant = new CommonAssistant($connection);
        $this->type = "referrer";
    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Referrer\Model\ReferrerView());
        $sql = "left join profiles on referrers.user_id = profiles.user_id 
        where profiles.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("referrers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        $this->login_schedule = json_decode($this->login_schedule,true);
        $this->payment_methods = (new ReferrerPaymentMethod($this->assistant->crud->connection))->get_methods($user_id);

        if ($this->commission_expire_date == "0000-00-00"){
            $this->commission_expire_date = date("Y-m-d");
        }
        $this->referral_link = (new WebSiteHandShack())->site_address."registration/".$this->member_id;
        return true;
    }

    public function get_referrer(){
        return $this->assistant->crud->object_vars_by_model(new App\Referrer\Model\ReferrerPropertyView(),$this);
    }

    public function get_referrers($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new App\Referrer\Model\ReferrerListView());
        $sql = " left join profiles on profiles.user_id = referrers.user_id 
         where  (profiles.mobile like :mobile or profiles.name like :name) and referrers.active != :delete";
        $data = array(
            ":mobile" => "%".$search_keyword."%",
            ":name" => "%".$search_keyword."%",
            ":delete" => 2,
        );

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("referrers",$columns,$sql,$data,true);
        $debugger->status = 1;
        return $debugger;

    }

    public function estimate_referrers($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $user_ids = $requirement['user_ids'] ?? '';
        if (gettype($user_ids) != 'array'){
            $user_ids = explode(",",$user_ids);
        }
        $user_ids = $array_instance->remove_empty_elements($user_ids);

        $sql = " left join profiles on profiles.user_id = referrers.user_id  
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
            $sql .= " and referrers.user_id in($join_user_ids) ";
        }

        $sql .= " limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new \App\Referrer\Model\ReferrerSelectView());
        $debugger->data = $this->assistant->crud->retriever("referrers",$columns,$sql,$sql_data,true);
        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $user_ids ? 0 : 1);
        return $debugger;
    }

    public function get_document_check_referrer($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Referrer\Model\ReferrerDocumentCheckView());
        $sql = "left join profiles on referrers.user_id = profiles.user_id 
        where referrers.user_id = :user_id ";
        return $this->assistant->crud->retriever("referrers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function referrer_document_data($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\Referrer\Model\ReferrerDocumentView());
        $sql = "left join profiles on profiles.user_id = referrers.user_id 
        where referrers.user_id = :user_id ";
        return $this->assistant->crud->retriever("referrers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }


    public function referrer_wallet_data($user_id = ""){
        $wallet = array(
            "balance" => 0,
            "bank_reconciliation" => 0,
            "bank_reconciliation_amount" => 0,
            "bank_account_name" => "",
            "bank_account_number" => "",
            "payment_methods" => array(),
        );

        $columns = $this->assistant->crud->columns_by_model(new App\Referrer\Model\ReferrerBalanceView());
        $sql = "
        left join accounts_last_updates as balance_update on balance_update.user_id = referrers.user_id and 
        balance_update.account_id = :payable_account_id and balance_update.branch_id = '' and balance_update.service_id = '' and 
        balance_update.additional_service_id = '' and balance_update.connector_id = ''   
        where referrers.user_id = :user_id ";
        if (!$user_id){
            $user_id = $this->assistant->client->logged_user_id();
        }

        $query_result = $this->assistant->crud->retriever("referrers",$columns,$sql,array(
            ":user_id" => $user_id,
            ":payable_account_id" => (new AccountsMask($this->assistant->crud->connection))->get_payable_account()
        ));

        $wallet['balance'] = $query_result['balance'] ?? 0;
        $wallet['balance'] = $this->assistant->number->amount($wallet['balance']);
        $wallet['payment_methods'] = (new ReferrerPaymentMethod($this->assistant->crud->connection))->get_methods($user_id);
        $pending_withdrawal = (new Withdrawal($this->assistant->crud->connection))->pending_withdrawal($user_id);
        $wallet['bank_reconciliation'] = $pending_withdrawal ? 1 : 0;
        if ($pending_withdrawal){
            $wallet['bank_account_name'] = $pending_withdrawal['bank_account_name'];
            $wallet['bank_account_number'] = $pending_withdrawal['bank_account_number'];
            $wallet['bank_reconciliation_amount'] = $this->assistant->number->amount($pending_withdrawal['amount']);
        }


        return $wallet;

    }



    public function get_document_creator_referrer($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Referrer\Model\ReferrerDocumentCreatorView());
        $sql = "left join profiles on referrers.user_id = profiles.user_id 
        where referrers.user_id = :user_id ";
        return $this->assistant->crud->retriever("referrers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function save_payment_methods(){
        $payment_method_instance = new ReferrerPaymentMethod($this->assistant->crud->connection);

        foreach (($_REQUEST['payment_account_names'] ?? array()) as $index => $account_name){
            $payment_method_instance->account_name = $account_name;
            $payment_method_instance->account_number = $_REQUEST['payment_account_numbers'][$index];
            $payment_method_instance->user_id = $this->user_id;
            $payment_method_instance->create();

            if ($_REQUEST['default_payment_method'][$index]){
                $this->default_payment_method = $payment_method_instance->assistant->crud->last_insert_id();
            }
        }
        return true;
    }
    public function clear_before_methods(){
        $instance = new ReferrerPaymentMethod($this->assistant->crud->connection);
        return $instance->delete_payment_methods($this->user_id);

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
                $this->assistant->crud->creator("referrers",$this->assistant->crud->prepare_insert_data($this->model,$this));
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
            $email_exist = parent::is_member_id_exist();
            if ($email_exist){
                $debugger_instance->add_message("Member id already used");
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
                /// update profile
                parent::update();

                $this->clear_before_methods();
                $this->save_payment_methods();

                //update admin
                $sql = "where user_id = :user_id ";
                $this->assistant->crud->modifier("referrers",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":user_id" => $this->user_id
                    )
                ));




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
            'mobile'                => 'required|integer|min:10',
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
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->member_id = $_REQUEST['member_id'] ?? $this->member_id;
        $this->mobile = $_REQUEST['mobile'] ?? $this->mobile;
        $this->email = $_REQUEST['email'] ?? $this->email;
        $this->second_contact = $_REQUEST['second_contact'] ?? $this->second_contact;
        $this->joining_date = $_REQUEST['joining_date'] ?? $this->joining_date;
        $this->address = $_REQUEST['address'] ?? $this->address;
        $this->commission = $_REQUEST['commission'] ?? $this->commission;
        $this->commission_expire_date = $_REQUEST['commission_expire_date'] ?? $this->commission_expire_date;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->login_schedule_switch = $_REQUEST['login_schedule_switch'] ?? $this->login_schedule_switch;
        $this->login_schedule = $_REQUEST['login_schedule'] ?? $this->login_schedule;
        $this->login_schedule = json_encode($this->login_schedule);
        $this->signature_switch = $_REQUEST['signature_switch'] ?? $this->signature_switch;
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

                $this->assistant->crud->modifier("referrers","where user_id = :user_id",array(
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

}