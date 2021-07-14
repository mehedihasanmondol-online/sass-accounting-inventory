<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:42 PM
 */

class Vendor extends Profile
{
    public $model;
    public $assistant;

    public $user_id = "";
    public $company_name = "";
    public $company_bangla_name= "";
    public $address =  "";
    public $contact_person =  "";
    public $second_contact =  "";
    public $active =  "";
    public $vendor_type =  "";
    public $image =  "";
    public $time =  "";
    public $vendor_type_id = "";
    public $generated_password = "";

    public function __construct($connection=null)
    {
        parent::__construct($connection);
        $this->model = new App\Vendor\Model\Vendor();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Vendor\Model\VendorView());
        $sql = "left join profiles on vendors.user_id = profiles.user_id 
        left join tags as vendor_type_tag on vendor_type_tag.id = vendors.vendor_type 
        where vendors.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("vendors",$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;
    }

    public function get_vendor(){
        $properties = get_object_vars($this);
        unset($properties['model']);
        unset($properties['assistant']);
        unset($properties['password']);
        unset($properties['generated_password']);
        return $properties;
    }

    public function get_vendors($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new App\SystemDesigner\Model\SystemDesignerListView());
        $sql = " left join profiles on profiles.user_id = system_designers.user_id 
         where  (profiles.mobile like :mobile or system_designers.name like :name) and system_designers.active != :delete";
        $data = array(
            ":mobile" => "%".$search_keyword."%",
            ":name" => "%".$search_keyword."%",
            ":delete" => 2,
        );

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("system_designers",$columns,$sql,$data,true);
        $debugger->status = 1;
        return $debugger;

    }

    public function add(){
        $debugger_instance = new Debugger();
        try{
            $this->type = "vendor";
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

                //save vendor
                $this->assistant->crud->creator("vendors",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $debugger_instance->data['member_id'] = $this->member_id;
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            });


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
            'company_name'                  => 'required',
//            'member_id'             => 'required',
            'mobile'                => 'required|integer|min:10',
            'ware_house_type'           => 'required',
            'address_line_1'           => 'required',
        ];
        $rules = array_merge($rules,$update_rules);

        $validation = $validation_instance->validate($rules,array(
            "address_line_1" => "Address required",
            "ware_house_type" => "Vendor type required"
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
        $this->time = $this->assistant->time->current_time_stamp();
        $this->vendor_type = $_REQUEST['ware_house_type'] ?? $this->vendor_type;
        $this->company_name = $_REQUEST['company_name'] ?? $this->vendor_type;
        $this->company_bangla_name = $_REQUEST['bangla_company_name'] ?? $this->vendor_type;


        /// password encripted by md5
        if (!$this->user_id){
            $string_instance = new StringAction();
            $this->password = $string_instance->password_generator();
        }

        $this->generated_password = $this->password;
        $this->password = md5($this->password);
        if ($this->user_id and !$this->password){
            $this->password = $default_password;
        }

        return true;
    }
}