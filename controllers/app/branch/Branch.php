<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Branch
{
    public $model;
    public $assistant;

    use \App\Branch\Model\BranchTrait;

    public $incharge_person_id = "";

    public $shift_names = "";
    public $division_name = "";
    public $district_name = "";
    public $devices = array();
    public $device_serials = "";
    public $shifts = array();

    public $assigned = 0;

    public $branch_types = array(
        array(
            "label" => "delivery_center",
            "name" => "Delivery center",
        ),
        array(
            "label" => "office",
            "name" => "Office",
        ),
        array(
            "label" => "showroom",
            "name" => "Showroom",
        ),
        array(
            "label" => "factory",
            "name" => "Factory",
        ),
        array(
            "label" => "warehouse",
            "name" => "Warehouse",
        ),
        array(
            "label" => "project",
            "name" => "Project",
        ),
        array(
            "label" => "outlet",
            "name" => "Outlet",
        ),
        array(
            "label" => "distribution_center",
            "name" => "Distribution center",
        ),
        array(
            "label" => "dark_store",
            "name" => "Dark store",
        ),





    );

    public $default_branch_name = "Store delivery";
    public $ecommerce_branch_name = "Website";
    public $online_payment_branch_name = "Online payment";

    public $recommended_names = array();

    public function __construct($connection = null)
    {

        $this->model = new App\Branch\Model\Branch();
        $this->assistant = new CommonAssistant($connection);

        $this->recommended_names = array($this->ecommerce_branch_name,$this->default_branch_name);

    }

    public function update_properties($branch_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchView());
        $sql = "left join profiles as incharge_person_profile on incharge_person_profile.user_id = branches.incharge_person  
        where branches.branch_id = :branch_id";
        $data = array(
            ":branch_id" => $branch_id,
        );

        $result = $this->assistant->crud->retriever("branches",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }


        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }
        else{
            $this->banner_switch = intval($this->banner_switch);
            $this->footer_banner_switch = intval($this->footer_banner_switch);
            $this->map_switch = intval($this->map_switch);
        }



        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_payroll_property();
        if ($settings->payroll){
            $this->devices = (new InstituteDevice($this->assistant->crud->connection))->get_institute_devices($this->branch_id);
            $this->shifts = (new InstituteShift($this->assistant->crud->connection))->get_institute_shifts($this->branch_id);

            $shift_names = array();
            foreach ($this->shifts as $item){
                $shift_names[] = $item['shift_name'];
            }
            $this->shift_names = join(", ",$shift_names);

            $device_serials = array();
            foreach ($this->devices as $item){
                $device_serials[] = $item['serial_number'];
            }
            $this->device_serials = join(", ",$device_serials);

            if ((new LastUpdate($this->assistant->crud->connection))->get_value("bd_geo_code","import")){
                $division_instance = new Division($this->assistant->crud->connection);
                $division_instance->update_properties($this->division);
                $this->division_name = $division_instance->name;

                $district_instance = new District($this->assistant->crud->connection);
                $district_instance->update_properties($this->district);
                $this->district_name = $district_instance->name;
            }

            $this->contact_email_1_switch = intval($this->contact_email_1_switch);
            $this->contact_email_2_switch = intval($this->contact_email_2_switch);

        }



        return true;

    }

    public function update_properties_by_member_id($member_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchView());
        $sql = "left join profiles as incharge_person_profile on incharge_person_profile.user_id = branches.incharge_person  
        where branches.member_id = :member_id";
        $data = array(
            ":member_id" => $member_id,
        );

        $result = $this->assistant->crud->retriever("branches",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        if ($result){
            $this->banner_switch = intval($this->banner_switch);
            $this->map_switch = intval($this->map_switch);
        }

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_payroll_property();
        if ($settings->payroll){
            $this->devices = (new InstituteDevice($this->assistant->crud->connection))->get_institute_devices($this->branch_id);
            $this->shifts = (new InstituteShift($this->assistant->crud->connection))->get_institute_shifts($this->branch_id);

            $shift_names = array();
            foreach ($this->shifts as $item){
                $shift_names[] = $item['shift_name'];
            }
            $this->shift_names = join(", ",$shift_names);

            $device_serials = array();
            foreach ($this->devices as $item){
                $device_serials[] = $item['serial_number'];
            }
            $this->device_serials = join(", ",$device_serials);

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

    public function update_basic_properties_by_code($code,$division="",$district="",$without_delete=0){
        $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchView());
        $sql = "left join profiles as incharge_person_profile on incharge_person_profile.user_id = branches.incharge_person  
        where branches.code = :code";
        $data = array(
            ":code" => $code,
        );

        if ($division){
            $sql .= " and branches.division = :division";
            $data[':division'] = $division;
        }

        if ($district){
            $sql .= " and branches.district = :district";
            $data[':district'] = $district;
        }

        if ($without_delete){
            $sql .= " and branches.active != :delete";
            $data[':delete'] = 2;
        }
        

        $result = $this->assistant->crud->retriever("branches",$columns,$sql,$data);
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


    public function get_branch(){
        return $this->assistant->crud->object_vars_by_model(new App\Branch\Model\InstituteCustomPropertyView(),$this);
    }

    public function is_branch_type_id($long_id){
        return (new ArrayAction())->query_in_array($this->branch_types,array(
            "label" => (new IdInformation())->id_type_name($long_id)
        ));

    }
    public function branch_document_data($branch_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchDocumentView());
        $sql = "
        where branches.branch_id = :branch_id ";
        return $this->assistant->crud->retriever("branches",$columns,$sql,array(
            ":branch_id" => $branch_id
        ));

    }

    public function default_branch($name=""){
        $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListView());
        $sql = "
        where branches.name = :branch_name and branches.active != :delete ";
        $branch_by_name = $this->assistant->crud->retriever("branches",$columns,$sql,array(
            ":branch_name" => $name ? $name : $this->default_branch_name,
            ":delete" => 2,
        ));

        if (!$branch_by_name){
            $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListView());
            $sql = "
            where active != :delete ";
            return $this->assistant->crud->retriever("branches",$columns,$sql,array(
                ":delete" => 2
            ));

        }
        else{
            return $branch_by_name;
        }

    }



    function branches($type="branch"){
        $debugger_instance = new Debugger();
        $client_instance = $this->assistant->client;

        try{
            $bd_geo_initiated = (new LastUpdate($this->assistant->crud->connection))->get_value("bd_geo_code","import");
            $join_sql = "";
            if ($bd_geo_initiated){
                $join_sql = "
                left join divisions on divisions.id = branches.division 
                left join districts on districts.id = branches.district 
                ";
            }
            $sql = "left join profiles as incharge_person_profile on incharge_person_profile.user_id = branches.incharge_person 
            $join_sql 
                 where branches.active != :active";
            $sql_data = array(
                ":active" => 2,
                ":type" => $type
            );

            $logged_user_type = $client_instance->logged_user_type();

            if ($logged_user_type and $logged_user_type == "admin"){
                $access_instance = new Access($this->assistant->crud->connection);
                $user_id = $client_instance->logged_user_id();

                $permission_branches = $access_instance->get_accesses($user_id,"permission_branch","admin");
                $branch_ids = array();
                foreach ($permission_branches as $branch){
                    $branch_ids[] = $branch['value'];
                }
                $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
                $sql .= " and branches.branch_id in($join_branch_ids) ";
            }
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_branch_types_property();
            $branch_types = array();
            foreach ($setting_instance->branch_types as $key => $value){
                if ($value){
                    $branch_types[] = $key;
                }
            }

            if($branch_types){
                $join_branch_types = $this->assistant->crud->sql_in_maker($branch_types);
                $sql .= " and branches.type in($join_branch_types)";
            }

            $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListView());
            if ($bd_geo_initiated){
                $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListWithGeoView());
            }
            $debugger_instance->data = $this->assistant->crud->retriever("branches",$columns,$sql,$sql_data,true);

            $debugger_instance->status = 1;
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }
        return $debugger_instance;


    }

    function all_type_branches($requirement=array()){
        $debugger_instance = new Debugger();
        $client_instance = $this->assistant->client;

        $division = $requirement['division'] ?? 0;
        $district = $requirement['district'] ?? 0;
        try{
            $bd_geo_initiated = (new LastUpdate($this->assistant->crud->connection))->get_value("bd_geo_code","import");
            $join_sql = "";
            if ($bd_geo_initiated){
                $join_sql = "
                left join divisions on divisions.id = branches.division 
                left join districts on districts.id = branches.district 
                ";
            }

            $sql = "$join_sql where branches.active != :active";
            $sql_data = array(
                ":active" => 2,
            );

            if ($district){
                $sql .= " and branches.district = :district ";
                $sql_data[':district'] = $district;
            }

            if ($division){
                $sql .= " and branches.division = :division ";
                $sql_data[':division'] = $division;
            }


            $logged_user_type = $client_instance->logged_user_type();


            if ($logged_user_type and $logged_user_type == "admin"){
                $access_instance = new Access($this->assistant->crud->connection);
                $user_id = $client_instance->logged_user_id();

                $permission_branches = $access_instance->get_accesses($user_id,"permission_branch","admin");
                $branch_ids = array();
                foreach ($permission_branches as $branch){
                    $branch_ids[] = $branch['value'];
                }
                $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
                $sql .= " and branches.branch_id in($join_branch_ids) ";
            }
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_branch_types_property();
            $branch_types = array();
            foreach ($setting_instance->branch_types as $key => $value){
                if ($value){
                    $branch_types[] = $key;
                }
            }

            if($branch_types){
                $join_branch_types = $this->assistant->crud->sql_in_maker($branch_types);
                $sql .= " and branches.type in($join_branch_types)";
            }
            $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListView());
            if ($bd_geo_initiated){
                $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListWithGeoView());
            }
            $branches = $this->assistant->crud->retriever("branches",$columns,$sql,$sql_data,true);

            $debugger_instance->data = $branches;
            $debugger_instance->status = 1;
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }
        return $debugger_instance;


    }

    public function get_branches($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $search_keyword = $requirement['search_keyword'] ?? '';
        $type = $requirement['type'] ?? '';
        $branch_ids = $requirement['branch_ids'] ?? '';
        if (gettype($branch_ids) != 'array'){
            $branch_ids = explode(",",$branch_ids);
        }

        $branch_ids = $array_instance->remove_empty_elements($branch_ids);

        $bd_geo_initiated = (new LastUpdate($this->assistant->crud->connection))->get_value("bd_geo_code","import");
        $join_sql = "";
        if ($bd_geo_initiated){
            $join_sql = "
                left join divisions on divisions.id = branches.division 
                left join districts on districts.id = branches.district 
                ";
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListView());
        if ($bd_geo_initiated){
            $columns = $this->assistant->crud->columns_by_model(new App\Branch\Model\BranchListWithGeoView());
        }
        $sql = " $join_sql where  branches.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($type){
            $sql .= " and branches.type = :type ";
            $data[':type'] = $type;
        }

        if ($search_keyword){
            $more_like = "";
            if ($bd_geo_initiated){
                $more_like .= " or divisions.name like :division_name ";
                $more_like .= " or districts.name like :district_name ";
                $data[':division_name'] = "%".$search_keyword."%";
                $data[':district_name'] = "%".$search_keyword."%";
            }
            $sql .= " and (branches.name like :name  or branches.code like :code $more_like ) ";
            $data[':name'] = "%".$search_keyword."%";
            $data[':code'] = "%".$search_keyword."%";


        }

        if ($branch_ids){
            $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
            $sql .= " and branches.branch_id in($join_branch_ids) ";
        }

        $logged_user_type = $this->assistant->client->logged_user_type();

        if ($logged_user_type and $logged_user_type == "admin"){
            $access_instance = new Access($this->assistant->crud->connection);
            $user_id = $this->assistant->client->logged_user_id();

            $permission_branches = $access_instance->get_accesses($user_id,"permission_branch","admin");
            $branch_ids = array();
            foreach ($permission_branches as $branch){
                $branch_ids[] = $branch['value'];
            }
            $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
            $sql .= " and branches.branch_id in($join_branch_ids) ";
        }

        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_branch_types_property();
        $branch_types = array();
        foreach ($setting_instance->branch_types as $key => $value){
            if ($value){
                $branch_types[] = $key;
            }
        }

        if($branch_types){
            $join_branch_types = $this->assistant->crud->sql_in_maker($branch_types);
            $sql .= " and branches.type in($join_branch_types)";
        }


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("branches",$columns,$sql,$data,true);
        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $branch_ids ? 0 : 1);
        return $debugger;

    }

    public function is_name_exist(){
        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );
        /// editable is true name will be with not self user id
        if ($this->branch_id){
            $sql .= " and branch_id != :branch_id";
            $sql_data[":branch_id"] = $this->branch_id;
        }
        return $this->assistant->crud->retriever("branches","branch_id",$sql,$sql_data);

    }

    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".(new StringAction())->readable_text($this->type)." ".$action."ed. #".$this->member_id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->branch_id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "branches";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "branch/".$this->type."/".$this->member_id;
        $activity_instance->create();
    }
    public function save_access_if_admin(){
        if ($this->assistant->client->logged_user_type() == "admin"){
            $access_instance = new Access($this->assistant->crud->connection);
            $access_instance->user_id = $this->assistant->client->logged_user_id();
            $access_instance->type = "permission_branch";
            $access_instance->type_option = "admin";
            $access_instance->active = 1;
            $access_instance->value = $this->branch_id;
            $access_instance->add();
        }
        return true;
    }

    public function is_device_exist($device_sn){
        $sql = " where serial_number = :serial_number  ";

        $sql_data = array(
            ":serial_number" => $device_sn
        );

        /// editable is true device will be with not self instituter id
        if ($this->branch_id){
            $sql .= " and institute_id != :branch_id";
            $sql_data[":branch_id"] = $this->branch_id;
        }

        return $this->assistant->crud->retriever("institute_devices","id",$sql,$sql_data,false);

    }

    public function save_institute_device_data(){
        $institute_device_setting_instance = new InstituteDevice($this->assistant->crud->connection);
        foreach (($_REQUEST['devices'] ?? array()) as $index => $value){
            if ($this->is_device_exist($value)){
                throw new Exception($value." device already adjusted");
            }
            $institute_device_setting_instance->institute_id = $this->branch_id;
            $institute_device_setting_instance->serial_number = $value;
            $institute_device_setting_instance->name = $_REQUEST['device_names'][$index];
            $institute_device_setting_instance->create();
        }
    }


    public function save_institute_shift_data(){
        $institute_shift_setting_instance = new InstituteShift($this->assistant->crud->connection);
        foreach (($_REQUEST['shifts'] ?? array()) as $index => $value){
            $institute_shift_setting_instance->institute_id = $this->branch_id;
            $institute_shift_setting_instance->shift_id = $value;
            $institute_shift_setting_instance->create();
        }
    }

    public function add($type){
        $debugger_instance = new Debugger();
        try{
            $this->type = $type;
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_name_exist();
            if ($name_exist){
                $debugger_instance->add_message("Name already used");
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
                $id_maker_instance = new IdMaker($this->assistant->crud->connection);
                $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);

                /// make branch id
                $id_maker_instance->create($this->type,$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->branch_id = $id_maker_instance->generated_id;

                // make member id
                $member_id_maker_instance->create($this->type,$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->member_id = $member_id_maker_instance->generated_id;


                //save branch
                $this->assistant->crud->creator("branches",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->save_access_if_admin();
                $this->save_institute_shift_data();
                $this->save_institute_device_data();
                //save activity
                $this->save_activity("add");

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
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে branch_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['branch_id'] ?? $this->branch_id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_name_exist();
            if ($name_exist){
                $debugger_instance->add_message("Name already used");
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

                //update branch
                $sql = "where branch_id = :branch_id ";
                $this->assistant->crud->modifier("branches",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":branch_id" => $this->branch_id
                    )
                ));

                $settings = new Setting($this->assistant->crud->connection);
                $settings->update_payroll_property();
                if($settings->payroll){
                    (new InstituteDevice($this->assistant->crud->connection))->clear_institute_devices($this->branch_id);
                    (new InstituteShift($this->assistant->crud->connection))->clear_institute_shifts($this->branch_id);

                    $this->save_institute_shift_data();
                    $this->save_institute_device_data();
                }


                //save activity
                $this->save_activity("edit");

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
        if ($this->branch_id){
            $default_image_switch = 0;
        }

        //upload logo image
        $upload_logo_image = $file_instance->image_uploader("logo",$this->type."logo",$default_image_switch ? 'logo' : '');
        if ($upload_logo_image->status){
            $upload_data = $upload_logo_image->data;
            $this->logo = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_logo_image);
        }

        //upload banner image
        $upload_banner_image = $file_instance->image_uploader("banner",$this->type."banner",$default_image_switch ? 'long_banner' : '');
        if ($upload_banner_image->status){
            $upload_data = $upload_banner_image->data;
            $this->banner = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_banner_image);
        }

        //upload footer footer_banner image
        $upload_footer_banner_image = $file_instance->image_uploader("footer_banner",$this->type."footer_banner",$default_image_switch ? 'long_footer_banner' : '');
        if ($upload_footer_banner_image->status){
            $upload_data = $upload_footer_banner_image->data;
            $this->footer_banner = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_footer_banner_image);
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
            'address'           => 'required',
//            'incharge_person'           => 'required',
        ];
        $rules = array_merge($rules,$update_rules);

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

        $this->contact_email_1_switch = 0;
        $this->contact_email_2_switch = 0;
        $this->active = 0;
        $this->banner_switch = 0;
        $this->footer_banner_switch = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->map_switch = $_REQUEST['map_switch'] ?? $this->map_switch;
        $this->banner_switch = $_REQUEST['banner_switch'] ?? $this->banner_switch;
        $this->footer_banner_switch = $_REQUEST['footer_banner_switch'] ?? $this->footer_banner_switch;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->address = $_REQUEST['address'] ?? $this->address;
        $this->latitude = $_REQUEST['latitude'] ?? $this->latitude;
        $this->longitude = $_REQUEST['longitude'] ?? $this->longitude;
        $this->contact_number = $_REQUEST['contact_number'] ?? $this->contact_number;
        $this->incharge_person = $_REQUEST['incharge_person'] ?? $this->incharge_person;
        $this->division = $_REQUEST['division'] ?? $this->division;
        $this->district = $_REQUEST['district'] ?? $this->district;
        $this->code = $_REQUEST['code'] ?? $this->code;
        $this->contact_email_1 = $_REQUEST['contact_email_1'] ?? $this->contact_email_1;
        $this->contact_email_2 = $_REQUEST['contact_email_2'] ?? $this->contact_email_2;
        $this->contact_email_1_switch = $_REQUEST['contact_email_1_switch'] ?? $this->contact_email_1_switch;
        $this->contact_email_2_switch = $_REQUEST['contact_email_2_switch'] ?? $this->contact_email_2_switch;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }
    public function delete($branch_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($branch_id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("branches","where branch_id = :branch_id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":branch_id" => $branch_id
                    )
                ));
                $this->save_activity("delete");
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
    public function activate_branch($branch_id){
        $debugger = new Debugger();
        if (!$branch_id){
            $debugger->add_message("Unknown ");
        }
        else{
            $this->update_properties($branch_id);
            if (!$this->branch_id){
                $debugger->add_message("Not found");
            }
            elseif($this->active == 2){
                $debugger->add_message("Deleted");
            }
            else{
                try{
                    $last_update_instance = new LastUpdate($this->assistant->crud->connection);
                    $last_update_instance->update_properties("activate_branch","",$this->assistant->client->logged_user_id(),$this->assistant->client->logged_user_device());

                    $last_update_instance->value = $branch_id;
                    $last_update_instance->assign();
                    if (!$debugger->issue_found()){
                        $app_requirement = new AppRenderRequirement($this->assistant->crud->connection);
                        $app_requirement->update_properties();
                        $debugger->add_property("basic_info",$app_requirement->get_requirement());
                        $debugger->status = 1;
                        $debugger->add_message("Activated");
                    }
                }catch (Exception $exception){
                    $debugger->add_error($exception->getMessage());
                }

            }
        }

        return $debugger;
    }

}