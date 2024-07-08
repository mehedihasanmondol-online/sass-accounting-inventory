<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 11:06 AM
 */
use App\Admin\Model;
class Admin extends Profile
{
    public $model;
    public $assistant;

    use Model\AdminTrait;
    public $designation_id = "";
    public $department_id = "";
    public $blood_group_id = "";
    public $device_user_id = "";
    public $institute_id = "";
    public $shift_id = "";
    public $attendance_start_date = "";
    public $division_name = "";
    public $district_name = "";

    public $access_menus = array();
    public $access_branches = array();
    public $access_page_components = array();
    public $tag_names = '';
    public $tag_ids = array();
    public $new_password = "";

    public $permission_area_parent = 0;
    public $permission_area_parent_name = "";
    public $permission_area_ids = array();
    public $permission_areas = array();
    public $permission_area_names = array();
    public $settings;

    public $table_name = "admins";

    public function __construct($connection=null)
    {
        parent::__construct($connection);
        $this->model = new App\Admin\Model\Admin();
        $this->assistant = new CommonAssistant($connection);
        $this->type = "admin";

        $this->settings = new Setting($connection);
        $this->settings->update_property();
    }

    public function update_properties($user_id){
        $access_instance = new Access($this->assistant->crud->connection);
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminView($this->table_name));
        $sql = "left join profiles on $this->table_name.user_id = profiles.user_id 
        left join tags as designation_tag on designation_tag.id = $this->table_name.designation 
        left join tags as department_tag on department_tag.id = $this->table_name.department 
        left join pay_structure_templates on pay_structure_templates.designation = $this->table_name.designation and pay_structure_templates.user_id = ''
        
        left join tags as blood_group_tag on blood_group_tag.id = $this->table_name.blood_group 
        where profiles.user_id = :user_id ";
        $result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        $this->login_schedule = json_decode($this->login_schedule,true);
        $this->access_menus = $access_instance->get_accesses($this->user_id,"access_menu","admin");
        $this->access_page_components = $access_instance->get_accesses($this->user_id,"permission_part","admin");
        $this->access_branches = $access_instance->get_accesses($this->user_id,"permission_branch","admin");

        $admin_tags = (new ProfileTag($this->assistant->crud->connection))->get_tags($user_id);
        $admin_tag_names = array();
        $admin_tag_ids = array();
        foreach ($admin_tags as $admin_tag){
            $admin_tag_names[] = $admin_tag['tag_name'];
            $admin_tag_ids[] = $admin_tag['tag_id'];
        }

        $this->tag_names = join(", ",$admin_tag_names);
        $this->tag_ids = $admin_tag_ids;


        if ($this->settings->distribution){
            $this->permission_areas = (new AuthorityUserArea($this->assistant->crud->connection))->get_permissions($user_id);
            $permission_names = array();
            foreach ($this->permission_areas as $area){
                $this->permission_area_parent = $area['parent_id'];
                $this->permission_area_parent_name = $area['area_parent_name'];
                $permission_names[] = $area['area_name'];
                $this->permission_area_ids[] = $area['area_id'];
            }
            $this->permission_area_names = join(", ",$permission_names);
        }

        if ($this->settings->payroll){
            $user_institute = new UserInstitute($this->assistant->crud->connection);
            $user_institute->update_properties($this->user_id);
            $this->shift_id = $user_institute->shift_id;
            $this->institute_id = $user_institute->institute_id;
            $this->device_user_id = $user_institute->device_user_id;

            if ((new LastUpdate($this->assistant->crud->connection))->get_value("bd_geo_code","import")){
                $division_instance = new Division($this->assistant->crud->connection);
                $division_instance->update_properties($this->division);
                $this->division_name = $division_instance->name;

                $district_instance = new District($this->assistant->crud->connection);
                $district_instance->update_properties($this->district);
                $this->district_name = $district_instance->name;
            }

        }




        return true;
    }

    public function get_admins_attendance($date="",$institute_id=""){

        $debugger = new Debugger();

        $sql = "left join user_institutes on user_institutes.user_id = admins.user_id 
        
        where  admins.active != :delete  ";
        $data = array(
            ":delete" => 2,
        );


        if ($institute_id){
            $sql .= " and user_institutes.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }
        $columns = $this->assistant->crud->columns_by_model(new \App\Admin\Model\AdminAttendanceTimeView($date));

        $debugger->data = $this->assistant->crud->retriever("admins",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            if ($item['in_time']){
                $debugger->data[$index]['in_time'] = date("h:i A", strtotime($item['in_time']));
            }
            if ($item['out_time']){
                $debugger->data[$index]['out_time'] = date("h:i A", strtotime($item['out_time']));
            }

        }

        $debugger->status = 1;
        return $debugger;

    }
    public function basic_update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminView($this->table_name));
        $sql = "left join profiles on $this->table_name.user_id = profiles.user_id 
        left join tags as designation_tag on designation_tag.id = $this->table_name.designation 
        left join tags as department_tag on department_tag.id = $this->table_name.department 
        left join pay_structure_templates on pay_structure_templates.designation = $this->table_name.designation and pay_structure_templates.user_id = ''
        left join tags as blood_group_tag on blood_group_tag.id = $this->table_name.blood_group 
        where profiles.user_id = :user_id ";
        $result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;
    }

    public function get_basic_pay_structure($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminPayStructureView($this->table_name));
        $sql = "left join pay_structure_templates on pay_structure_templates.designation = $this->table_name.designation and pay_structure_templates.user_id = ''
        where $this->table_name.user_id = :user_id ";
        $result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":user_id" => $user_id
        ));
        if ($result){
            if ($result['pay_structure_template_id'] == 0){
                $result['pay_structure_template_id'] = $result['default_pay_structure'];
            }

            $pay_structure = new PayStructure($this->assistant->crud->connection);
            $pay_structure->basic_update_properties($result['pay_structure_template_id']);

            $result = array_merge($result,$pay_structure->get_pay_structure_template());
        }

        return $result;
    }


    public function get_admin_access_data($user_id){
        $debugger = new Debugger();
        $debugger->data = array(
            "estimate_branches" => (new Profile($this->assistant->crud->connection))->estimated_access_branch_enrolment_data()->data['access_branches'],
            "estimate_access_menus" => (new Menu($this->assistant->crud->connection,false))->estimated_access_menus("admin"),
            "access_menus" => array(),
            "access_branches" => array(),

        );
        $access_instance = new Access($this->assistant->crud->connection);
        $debugger->data['access_menus'] = $access_instance->get_accesses($user_id,"access_menu","admin");
//        $this->access_page_components = $access_instance->get_accesses($user_id,"permission_part","admin");
        $debugger->data['access_branches'] = $access_instance->get_accesses($user_id,"permission_branch","admin");


        $debugger->status = 1;

        return $debugger;
    }
    public function payroll_update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminPayrollView($this->table_name));
        $sql = "
        
        where $this->table_name.user_id = :user_id ";
        $result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;
    }

    public function admin_document_data($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\Admin\Model\AdminDocumentView());
        $sql = "left join profiles on profiles.user_id = admins.user_id 
        where admins.user_id = :user_id ";
        return $this->assistant->crud->retriever("admins",$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function get_admin(){
        return $this->assistant->crud->object_vars_by_model(new App\Admin\Model\AdminPropertyView(),$this);
    }
    public function get_first_entry_date(){
        $result = $this->assistant->crud->retriever("admins","date(time) as date",
            " limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_first_app_install_time($user_id){
        $result = $this->assistant->crud->retriever("admins","location_app_install_time",
            " where user_id = :user_id",
            array(
                ":user_id" => $user_id
            ));
        $date = $result['location_app_install_time'] ?? '0000-00-00 00:00:00';
        return $date == "0000-00-00 00:00:00" ? "" : $date;

    }

    public function is_page_component_permitted($part_name){
        $access_instance = new Access($this->assistant->crud->connection);
        $accesses = $access_instance->get_accesses($this->assistant->client->logged_user_id(),"permission_part","admin");
        $components = (new PageComponent($this->assistant->crud->connection))->get_components();
        $component = (new ArrayAction())->query_in_array($components,array(
            "label" => $part_name
        ));
        $id = $component['id'] ?? 0;

        $permission = (new ArrayAction())->query_in_array($accesses,array(
            "value" => $id
        ));
        return $permission['value'] ?? 0;
    }

    public function get_admins($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $institute_id = $requirement['institute_id'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminListView());
        $sql = " left join profiles on profiles.user_id = $this->table_name.user_id 
        left join tags as designation_tag on designation_tag.id = $this->table_name.designation 
        left join user_institutes on user_institutes.user_id = admins.user_id 
         where  (profiles.mobile like :mobile or profiles.name like :name or profiles.member_id like :member_id or designation_tag.tag like :designation) and $this->table_name.active != :delete";
        $data = array(
            ":mobile" => "%".$search_keyword."%",
            ":name" => "%".$search_keyword."%",
            ":member_id" => "%".$search_keyword."%",
            ":designation" => "%".$search_keyword."%",
            ":delete" => 2,
        );

        if ($institute_id){
            $sql .= " and user_institutes.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }


        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "admin" and $this->settings->distribution
            and (new Admin($this->assistant->crud->connection))->is_dependable_admin($this->assistant->client->logged_user_id())
        ){
            $join_area_ids = $this->assistant->crud->sql_in_maker((new AuthorityUserArea($this->assistant->crud->connection))->monitoring_user_ids_under_me($this->assistant->client->logged_user_id()));
            $sql .= " and ".$this->table_name.".user_id in($join_area_ids) ";
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);
        $debugger->status = 1;
        $debugger->data = $result;
        return $debugger;

    }
    public function estimate_admins($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $user_ids = $requirement['user_ids'] ?? '';
        $tag = $requirement['tag'] ?? '';
        $designation = $requirement['designation'] ?? '';
        if (gettype($user_ids) != 'array'){
            $user_ids = explode(",",$user_ids);
        }
        $user_ids = $array_instance->remove_empty_elements($user_ids);

        $sql = " left join profiles on profiles.user_id = $this->table_name.user_id  
        left join tags as designation_tag on designation_tag.id = $this->table_name.designation 
        left join profile_tags on profile_tags.user_id = $this->table_name.user_id 
        left join tags as admin_tag on admin_tag.id = profile_tags.tag_id  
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
            $sql .= " and $this->table_name.user_id in($join_user_ids) ";
        }

        if ($designation){
            $sql .= " and designation_tag.tag like :designation ";
            $sql_data[':designation'] = $designation;
        }
        if ($tag){
            $sql .= " and admin_tag.tag like :tag ";
            $sql_data[':tag'] = $tag;
        }

        $sql .= " group by $this->table_name.user_id limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminSelectView());
        $debugger->data = $this->assistant->crud->retriever($this->table_name,$columns,$sql,$sql_data,true);
        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $user_ids ? 0 : 1);
        return $debugger;
    }

    public function online_admins($requirement=array()){
        $debugger = new Debugger();
        $parent_admin_id = $requirement['parent_admin_id'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminOnlineView());
        $sql = "left join admins  on admins.user_id = user_location_activity.user_id 
         left join profiles on profiles.user_id = admins.user_id 
        left join tags as designation_tag on designation_tag.id = admins.designation 
        
         where admins.active != :delete 
         and admins.last_active_time > :current_time
         and admins.last_longitude != :empty
         ";
        $data = array(
            ":delete" => 2,
            ":empty" => 0,
            ":current_time" => $this->assistant->time->current_time_stamp(),
        );


        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "admin" and $this->settings->distribution
            and (new Admin($this->assistant->crud->connection))->is_dependable_admin($this->assistant->client->logged_user_id())
        ){
            $user_id = $parent_admin_id ? $parent_admin_id : $this->assistant->client->logged_user_id();
            $join_area_ids = $this->assistant->crud->sql_in_maker((new AuthorityUserArea($this->assistant->crud->connection))->monitoring_user_ids_under_me($user_id));
            $sql .= " and admins.user_id in($join_area_ids) ";
        }
        elseif($parent_admin_id){
            $sql .= " and admins.user_id = :user_id ";
            $data[':user_id'] = $parent_admin_id;
        }


        $debugger->data = $this->assistant->crud->retriever("user_location_activity",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['last_active_time'] = $this->assistant->time->text_date_time("",$item['last_active_time']);
            $debugger->data[$index]['caption'] = $this->assistant->time->text_date_time("g:i A",$item['last_active_time']);
        }


        $debugger->status = 1;
        return $debugger;

    }
    
    public function get_document_check_admin($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminDocumentCheckView());
        $sql = "left join profiles on $this->table_name.user_id = profiles.user_id 
        where $this->table_name.user_id = :user_id ";
        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function get_document_creator_admin($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminDocumentCreatorView());
        $sql = "left join profiles on $this->table_name.user_id = profiles.user_id 
        where $this->table_name.user_id = :user_id ";
        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }
    public function get_document_verifier_admin($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminDocumentVerifierView());
        $sql = "left join profiles on $this->table_name.user_id = profiles.user_id 
        where $this->table_name.user_id = :user_id ";
        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":user_id" => $user_id
        ));

    }


    public function get_dashboard_card($requirement=array()){
        $debugger = new Debugger();
        $institute_ids = $requirement['institute_ids'] ?? array();
        $area_ids = $requirement['area_ids'] ?? array();
        $time_range = $requirement['time_range'] ?? "";

        $columns = $this->assistant->crud->columns_by_model(new App\Admin\Model\AdminDashboardCardView());

        $sql = " left join user_institutes on user_institutes.user_id = admins.user_id 
        left join branches on branches.branch_id = user_institutes.institute_id 
         where admins.active != :delete  ";
        $data = array(
            ":delete" => 2,

        );

        if ($time_range == "month"){
            $sql .= ' and DATE(admins.time)>=:start_date and DATE(admins.time)<=:end_date ';
            $data[':start_date'] = $this->assistant->time->first_date_of_date(date('Y-m-d'));
            $data[':end_date'] = $this->assistant->time->last_date_of_date(date('Y-m-d'));
        }
        elseif ($time_range == "today"){
            $sql .= ' and DATE(admins.time)=:date ';
            $data[':date'] = date("Y-m-d");
        }

        if ($institute_ids){
            $join_institute_ids = $this->assistant->crud->sql_in_maker($institute_ids);
            $sql .= " and user_institutes.institute_id in($join_institute_ids) ";
        }

        if ($area_ids){
            $join_area_ids = $this->assistant->crud->sql_in_maker($area_ids);
            $sql .= " and branches.cluster_id in($join_area_ids) ";
        }


        $admins = $this->assistant->crud->retriever("admins",$columns,$sql,$data,true);

        $card_pitty_visitor_data = (new ReportAction())->make_peity_visitor_data($admins);
        $link = "handlers/admin";
        if (count($institute_ids) == 1){
            $link .= '//'.$institute_ids[0];
        }

        $debugger->data = (new DashboardCardMeta("Total employee",$card_pitty_visitor_data->data,$card_pitty_visitor_data->total,"peity_visitors",$link))->get_meta();
        $debugger->status = 1;
        return $debugger;

    }
    public function save_authority_area(){
        $authority_user_area_instance = new AuthorityUserArea($this->assistant->crud->connection);
        foreach ($this->permission_area_ids as $permission_area){
            $authority_user_area_instance->area_id = $permission_area;
            $authority_user_area_instance->parent_id = $this->permission_area_parent;
            $authority_user_area_instance->user_id = $this->user_id;
            $authority_user_area_instance->create();
        }
    }

    public function is_authority_area_exist(){
        $authority_user_area_instance = new AuthorityUserArea($this->assistant->crud->connection);
        $monitoring_area_instance = new MonitoringArea($this->assistant->crud->connection);
        foreach ($this->permission_area_ids as $permission_area){
            if ($authority_user_area_instance->is_exist($permission_area,$this->permission_area_parent,$this->user_id)){
                $monitoring_area_instance->update_properties($permission_area);
                throw new Exception($monitoring_area_instance->name." already adjusted");
            }

        }
    }
    public function save_tags(){
        $profile_tag_instance = new ProfileTag($this->assistant->crud->connection);

        foreach ($this->tag_ids as $tag_id){
            $profile_tag_instance->tag_id = $tag_id;
            $profile_tag_instance->user_id = $this->user_id;
            $profile_tag_instance->create();
        }
        return true;
    }

    public function get_designation($user_id){

        $sql = "left join tags on admins.designation = tags.id 
         where user_id = :user_id ";

        $sql_data = array(
            ":user_id" => $user_id,
        );

        $result = $this->assistant->crud->retriever("admins","tags.tag",$sql,$sql_data);
        return $result['tag'] ?? '';
    }

    public function is_dependable_admin($user_id){
        $result = false;
        $designation = strtolower($this->get_designation($user_id));
        $this->settings->update_monitoring_positions_property();
        $positions = array();

        foreach ($this->settings->monitoring_positions as $item){
            $positions[] = strtolower($item['position']);
        }

        if (strlen((new ArrayAction())->index_number_in_list($positions,$designation))){
            $result = true;
        }

        return $result;
    }

    public function send_text_message(){
        $text_message_sender_instance = new TextMessageSender($this->assistant->crud->connection);
        $settings_instance = new Setting($this->assistant->crud->connection);
        $settings_instance->update_property();
        $settings_instance->update_customer_bulk_message_template_property();

        $template_key = "admin_registration";
        if ($settings_instance->customer_bulk_promotion_switches[$template_key]){
            $text_message_sender_instance->template = $settings_instance->customer_bulk_message_templates[$template_key];

            $text_message_sender_instance->company_name = $settings_instance->company_name;
            $text_message_sender_instance->user_name = $this->name;
            $text_message_sender_instance->user_type = $this->type;
            $text_message_sender_instance->mobile = $this->mobile;
            $text_message_sender_instance->password = $this->new_password;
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
            $this->form_data_access_menu_collection();
            $this->form_data_branches_collection();
            $this->form_data_access_page_components();

            if (!$this->access_menus){
                $debugger_instance->add_message("At least 1 menu required");
            }
            if (!$this->access_branches){
                $debugger_instance->add_message("At least 1 Branch required");
            }

            /// মোবাইল নাম্বার  এবং ইমেইল duplicate  কিনা চেক করে নিতে হবে। // step 3
            $email_exist = parent::is_email_exist();
            if ($email_exist){
                $debugger_instance->add_message("Email already used");
            }

            $member_id_exist = parent::is_member_id_exist();
            if ($member_id_exist){
                $debugger_instance->add_message("Employee id already used");
            }

            $mobile_exist = parent::is_mobile_exist();
            if ($mobile_exist){
                $debugger_instance->add_message("Mobile number already used");
            }
            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($this->settings->payroll){
                if ($this->is_device_id_exist()){
                    $debugger_instance->add_message("Device user id already used");
                }
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                /// create profile

                $save_admin = parent::create($this->type);
                if (!$save_admin){
                    $debugger_instance->add_error("Profile data save failed");
                }

                //save admin
                $save = $this->assistant->crud->creator($this->table_name,$this->assistant->crud->prepare_insert_data($this->model,$this));
                if (!$save){
                    $debugger_instance->add_error($this->type." data save failed");
                }
                $this->save_tags();
                /// save access
                $this->save_access_menu();
                $this->save_access_branch();
                $this->save_access_page_components();
                if ($this->settings->distribution){
                    $this->save_authority_area();
                }

                if ($this->settings->payroll){
                    $this->save_user_institute();
                }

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
            $this->form_data_access_menu_collection();
            $this->form_data_branches_collection();
            $this->form_data_access_page_components();

            if ($this->user_id != $this->assistant->client->logged_user_id()){
                if (!$this->access_menus){
                    $debugger_instance->add_message("At least 1 menu required");
                }
                if (!$this->access_branches){
                    $debugger_instance->add_message("At least 1 Institute required");
                }
                if ($this->settings->payroll){
                    if ($this->is_device_id_exist()){
                        $debugger_instance->add_message("Device user id already used");
                    }
                }
            }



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
                $debugger_instance->add_message("Employee id already used");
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
                $this->assistant->crud->modifier($this->table_name,$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,
                        array(
                            'time',
                            'last_active_time',
                            'last_latitude',
                            'last_longitude',
                            'location_entry_time',
                            'location_app_install_time',
                        )),
                    "condition_data" => array(
                        ":user_id" => $this->user_id
                    )
                ));
                $this->clear_before_tags();
                $this->save_tags();

                if ($this->user_id != $this->assistant->client->logged_user_id()){
                    ///clear before accesses
                    $this->clear_before_accesses();

                    /// save access
                    $this->save_access_menu();
                    $this->save_access_branch();
                    $this->save_access_page_components();

                    if($this->settings->distribution){
                        (new AuthorityUserArea($this->assistant->crud->connection))->clear_permissions($this->user_id);
                        $this->save_authority_area();
                    }
                    if ($this->settings->payroll){
                        $this->save_user_institute();
                    }


                }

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
    public function save_user_institute(){
        $user_institute = new UserInstitute($this->assistant->crud->connection);
        $user_institute->update_properties($this->user_id);
        $user_institute->user_id = $this->user_id;
        $user_institute->institute_id = $this->institute_id;
        $user_institute->shift_id = $this->shift_id;
        $user_institute->device_user_id = $this->device_user_id;
        $user_institute->attendance_start_date = $this->attendance_start_date;

        $user_institute->assign();

    }
    public function is_exist(){

        $user_institute = new UserInstitute($this->assistant->crud->connection);
        $user_institute->update_properties($this->user_id);

        return $user_institute->assigned;

    }

    public function is_device_id_exist(){

        $sql = " where device_user_id = :device_user_id and institute_id = :institute_id ";

        $sql_data = array(
            ":device_user_id" => $this->device_user_id,
            ":institute_id" => $this->institute_id,
        );
        /// editable is true device_user_id will be with not self user id
        if ($this->user_id){
            $sql .= " and user_id != :user_id";
            $sql_data[":user_id"] = $this->user_id;
        }
        if (!$this->device_user_id){
            return false;
        }
        return $this->assistant->crud->retriever("user_institutes","user_id",$sql,$sql_data);

    }
    public function clear_before_accesses(){
        $access_instance = new Access($this->assistant->crud->connection);
        $access_instance->clear_accesses($this->user_id,array(
            "access_menu","permission_branch","permission_part"
        ),array("admin"));

    }

    public function clear_before_tags(){
        $instance = new ProfileTag($this->assistant->crud->connection);
        return $instance->delete_tags($this->user_id);

    }

    public function update_last_location($latitude,$longitude,$user_id,$last_active_time,$location_entry_time,$location_app_install_time){
        $this->assistant->crud->modifier("admins","where user_id = :user_id",array(
            "updates" => array(
                "last_active_time" => $last_active_time,
                "last_latitude" => $latitude,
                "last_longitude" => $longitude,
                "location_entry_time" => $location_entry_time,
                "location_app_install_time" => $location_app_install_time,
            ),
            "condition_data" => array(
                ":user_id" => $user_id
            )
        ));
    }
    public function save_access_menu(){

        $access_instance = new Access($this->assistant->crud->connection);

        foreach ($this->access_menus as $menu){
            $access_instance->user_id = $this->user_id;
            $access_instance->type = "access_menu";
            $access_instance->type_option = "admin";
            $access_instance->active = $menu['active'];
            $access_instance->value = $menu['id'];

            $access_instance->update_properties($access_instance->user_id,$access_instance->type,$access_instance->type_option,$access_instance->value,$access_instance->active);
            $access_instance->assign();

        }
        return true;
    }
    public function save_access_branch(){

        $access_instance = new Access($this->assistant->crud->connection);
        foreach ($this->access_branches as $menu){
            $access_instance->user_id = $this->user_id;
            $access_instance->type = "permission_branch";
            $access_instance->type_option = "admin";
            $access_instance->active = $menu['active'];
            $access_instance->value = $menu['id'];
            $access_instance->update_properties($access_instance->user_id,$access_instance->type,$access_instance->type_option,$access_instance->value,$access_instance->active);
            $access_instance->assign();

        }
        return true;
    }
    public function save_access_page_components(){

        $access_instance = new Access($this->assistant->crud->connection);
        foreach ($this->access_page_components as $menu){
            $access_instance->user_id = $this->user_id;
            $access_instance->type = "permission_part";
            $access_instance->type_option = "admin";
            $access_instance->active = $menu['active'];
            $access_instance->value = $menu['id'];
            $access_instance->update_properties($access_instance->user_id,$access_instance->type,$access_instance->type_option,$access_instance->value,$access_instance->active);
            $access_instance->assign();
        }
        return true;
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
            'maximum_device_allow'  => 'integer|positive_number|greater_than:0',
            'device_user_id'  => 'numeric',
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
        $this->signature_switch = 0;
        $this->login_schedule_switch = 0;
        if ($this->user_id){
            if ($this->user_id == $this->assistant->client->logged_user_id()){
                $this->active = $default_active;
            }
        }

        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->designation = $_REQUEST['designation'] ?? $this->designation;
        $this->department = $_REQUEST['department'] ?? $this->department;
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
        $this->maximum_device_allow = $_REQUEST['maximum_device_allow'] ?? $this->maximum_device_allow;
        $this->tag_ids = $_REQUEST['tag'] ?? $this->tag_ids;
        $this->division = $_REQUEST['division'] ?? $this->division;
        $this->district = $_REQUEST['district'] ?? $this->district;

        $this->device_user_id = $_REQUEST['device_user_id'] ?? $this->device_user_id;
        $this->member_id = $_REQUEST['member_id'] ?? $this->member_id;
        $this->shift_id = $_REQUEST['shift'] ?? $this->shift_id;
        $this->institute_id = $_REQUEST['institute_id'] ?? $this->institute_id;
        $this->attendance_start_date = $_REQUEST['attendance_start_date'] ?? $this->attendance_start_date;
        $this->permission_area_parent = $_REQUEST['permission_area_parent'] ?? $this->permission_area_parent;
        $this->permission_area_ids = $_REQUEST['permission_area'] ?? array();

        $this->proxy = 0;
        $this->proxy = $_REQUEST['proxy'] ?? $this->proxy;
        $this->proxy_user_id = $_REQUEST['proxy_user_id'] ?? $this->proxy_user_id;
        $this->staff_type = $_REQUEST['staff_type'] ?? $this->staff_type;

        /// password encripted by md5
        $this->password = md5($this->password);
        if ($this->user_id and !$this->new_password){
            $this->password = $default_password;
        }

        return true;
    }
    public function form_data_access_menu_collection(){
        $menu_instance = new Menu();
        $array_instance = new ArrayAction();
        $this->access_menus = array();
        /// access menu  entry
        if (isset($_REQUEST['menu_ids'])){
            $menus_ids = $_REQUEST['menu_ids'];
            $data_for_entry = array();
            $estimate_menu_ids = $menu_instance->estimated_access_menus("admin");
            $user_id = "";
            $type = "access_menu";
            $type_option = "admin";
            $active = 0;
            if ($menus_ids[0] == "all"){
                $active = 1;
            }
            $first_stage_ids = $menu_instance->first_stage_ids;
            $selected_first_stage_ids = array();
            $partial_first_stage_ids = array();
            $second_stage_ids = $menu_instance->second_stage_ids;
            $selected_second_stage_ids = array();
            $partial_second_stage_ids = array();

            $time = $this->assistant->time->current_time_stamp();


            foreach ($estimate_menu_ids as $item){
                $menu_id = $item['id'];
                if ($menus_ids[0] != "all"){
                    if (!in_array($menu_id,$first_stage_ids)){
                        if (in_array($menu_id,$menus_ids)){
                            $menu_info = $array_instance->filter_in_array($estimate_menu_ids,array("id" => $menu_id),false);
                            if ($menu_info){
                                $partial_first_stage_ids[] = $menu_info['parent_id'];
                            }
                            $active = 1;
                        }
                        else{
                            $active = 0;
                        }
                    }
                    else{
                        if (in_array($menu_id,$menus_ids)){
                            $selected_first_stage_ids[] = $menu_id;

                        }


                    }
                    
                    if (!in_array($menu_id,$second_stage_ids)){
                        if (in_array($menu_id,$menus_ids)){
                            $menu_info = $array_instance->filter_in_array($estimate_menu_ids,array("id" => $menu_id),false);
                            if ($menu_info){
                                $partial_second_stage_ids[] = $menu_info['parent_id'];
                            }
                            $active = 1;
                        }
                        else{
                            $active = 0;
                        }


                    }
                    else{
                        if (in_array($menu_id,$menus_ids)){
                            $selected_second_stage_ids[] = $menu_id;
                        }
                    }
                    

                }

                $this->access_menus[] = array(
                    "id" => $menu_id,
                    "active" => $active
                );
            }



            foreach ($selected_first_stage_ids as $id){

                $filter_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                    "parent_id" => $id
                ));
                foreach ($filter_childes as $menu){
                    $this->access_menus[] = array(
                        "id" => $menu['id'],
                        "active" => 1
                    );
                    $filter_grand_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                        "parent_id" => $menu['id']
                    ));

                    foreach ($filter_grand_childes as $g_menu) {
                        $this->access_menus[] = array(
                            "id" => $g_menu['id'],
                            "active" => 1
                        );
                    }

                }


            }
            
            foreach ($selected_second_stage_ids as $id){
                $filter_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                    "parent_id" => $id
                ));
                foreach ($filter_childes as $menu){
                    $this->access_menus[] = array(
                        "id" => $menu['id'],
                        "active" => 1
                    );
                }

            }

            $parent_ids = array_merge($selected_first_stage_ids,$selected_second_stage_ids,array_unique($partial_first_stage_ids),array_unique($partial_second_stage_ids));
            
            
            foreach (array_unique($parent_ids) as $parent_id){
                $this->access_menus[] = array(
                    "id" => $parent_id,
                    "active" => 1
                );
            }


//            throw new Exception("dfdf");

        }

    }
    public function form_data_branches_collection(){
        $branch_instance = new Branch($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        /// permission branches entry
        $this->access_branches = array();
        if (isset($_REQUEST['permission_branches'])){
            $part_ids = $_REQUEST['permission_branches'];
            $data_for_entry = array();
            $estimate_branches = $branch_instance->all_type_branches(array(
                "division" => $this->division,
                "district" => $this->district
            ))->data;
            $user_id = "";
            $type = "permission_branch";
            $type_option = "admin";
            $active = 0;
            if ($part_ids[0] == "all"){
                $active = 1;
            }

            foreach ($branch_instance->branch_types as $branch_type){
                $index = $array_instance->index_number_in_list($part_ids,$branch_type['label']);
                if (strlen($index)){
                    foreach ($array_instance->query_in_array($estimate_branches,array("type" => $branch_type['label']),true) as $branch){
                        $part_ids[] = $branch['branch_id'];
                    }
                    unset($part_ids[$index]);
                }


            }

            foreach ($estimate_branches as $item){
                $menu_id = $item['branch_id'];
                if (($part_ids[0] ?? '') != "all"){
                    if (in_array($menu_id,$part_ids)){
                        $active = 1;
                    }
                    else{
                        $active = 0;
                    }
                }
                $this->access_branches[] = array(
                    "id" => $menu_id,
                    "active" => $active
                );
            }


        }
    }
    public function form_data_access_page_components(){
        $page_component_instance = new PageComponent();
        $array_instance = new ArrayAction();
        $this->access_page_components = array();
        $menus_ids = $_REQUEST['permission_parts'] ?? array();
        if ($menus_ids){
            $data_for_entry = array();
            $estimate_menu_ids = $page_component_instance->get_components();
            $user_id = "";
            $type = "permission_part";
            $type_option = "admin";
            $active = 0;
            if ($menus_ids[0] == "all"){
                $active = 1;
            }

            $first_stage_ids = $page_component_instance->first_stage_ids;
            $second_stage_ids = $page_component_instance->second_stage_ids;
            $selected_first_stage_ids = array();
            $selected_second_stage_ids = array();
            $time = $this->assistant->time->current_time_stamp();
            foreach ($estimate_menu_ids as $item){
                $menu_id = $item['id'];
                if ($menus_ids[0] != "all"){
                    $process = true;

                    if (in_array($menu_id,$first_stage_ids)){
                        $process = false;
                        if (in_array($menu_id,$menus_ids)){
                            $selected_first_stage_ids[] = $menu_id;
                        }
                    }
                    elseif (in_array($menu_id,$second_stage_ids)){
                        $process = false;
                        if (in_array($menu_id,$menus_ids)){
                            $selected_second_stage_ids[] = $menu_id;
                        }
                    }

                    if ($process){
                        if (in_array($menu_id,$menus_ids)){
                            $active = 1;
                        }
                        else{
                            $active = 0;
                        }
                    }

                }

                $this->access_page_components[] = array(
                    "id" => $menu_id,
                    "active" => $active
                );
            }


            foreach ($selected_first_stage_ids as $id){
                $filter_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                    "parent_id" => $id
                ));
                foreach ($filter_childes as $child){
                    $selected_second_stage_ids[] = $child['id'];
                }
            }


            foreach ($selected_second_stage_ids as $id){
                $filter_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                    "parent_id" => $id
                ));
                foreach ($filter_childes as $menu){

                    $this->access_page_components[] = array(
                        "id" => $menu['id'],
                        "active" => 1
                    );
                }
            }
        }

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

                $this->assistant->crud->modifier($this->table_name,"where user_id = :user_id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":user_id" => $user_id
                    )
                ));

                if ($this->settings->payroll){
                    $this->assistant->crud->modifier("user_institutes","where user_id = :user_id",array(
                        "updates" => array(
                            "device_user_id" => 'xxxxxxxx'
                        ),
                        "condition_data" => array(
                            ":user_id" => $user_id
                        )
                    ));
                }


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

    public function active_status_update($active,$user_id){
        return $this->assistant->crud->modifier($this->table_name,"active = :active where user_id = :user_id",array(
            ":active" => $active,
            ":user_id" => $user_id,
        ));

    }

    public function deactivate_proxy_attendance($user_id){
        return $this->assistant->crud->modifier($this->table_name,"proxy = :proxy where user_id = :user_id",array(
            ":proxy" => 0,
            ":user_id" => $user_id,
        ));

    }

    public function pay_structure_update($pay_structure,$user_id){
        return $this->assistant->crud->modifier($this->table_name,"pay_structure_template_id = :pay_structure_template_id where user_id = :user_id",array(
            ":pay_structure_template_id" => $pay_structure,
            ":user_id" => $user_id,
        ));

    }


}