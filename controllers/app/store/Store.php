<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Store
{
    public $model;
    public $assistant;

    use \App\Store\Model\StoreTrait;

    public $sale_representative_name;

    public $settings;

    public function __construct($connection = null)
    {

        $this->model = new App\Store\Model\Store();
        $this->assistant = new CommonAssistant($connection);

        $this->settings = new Setting($connection);
        $this->settings->update_property();

    }

    public function update_properties($store_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Store\Model\StoreView());
        $sql = "left join profiles as sale_representative_profile on sale_representative_profile.user_id = stores.sale_representative_id  
        where stores.store_id = :store_id";
        $data = array(
            ":store_id" => $store_id,
        );

        $result = $this->assistant->crud->retriever("stores",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }

        return true;

    }

    public function update_properties_by_member_id($member_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Store\Model\StoreView());
        $sql = "left join profiles as sale_representative_profile on sale_representative_profile.user_id = stores.sale_representative_id  
        where stores.member_id = :member_id";
        $data = array(
            ":member_id" => $member_id,
        );

        $result = $this->assistant->crud->retriever("stores",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }



        return true;

    }


    public function get_store(){
        return $this->assistant->crud->object_vars_by_model(new App\Store\Model\StoreView(),$this);
    }

    public function store_document_data($store_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Store\Model\StoreDocumentView());
        $sql = "
        where stores.store_id = :store_id ";
        return $this->assistant->crud->retriever("stores",$columns,$sql,array(
            ":store_id" => $store_id
        ));

    }

    public function total_store($distributor_id){
        $sql = " left join sale_representative_distributors on sale_representative_distributors.user_id = stores.sale_representative_id 
        where sale_representative_distributors.distributor_id = :distributor_id ";
        $data = array(
            ":distributor_id" => $distributor_id,
        );
        return $this->assistant->crud->data_counter("stores",$sql,$data);

    }


    public function get_stores($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $search_keyword = $requirement['search_keyword'] ?? '';
        $distributor_id = $requirement['distributor_id'] ?? '';
        $sale_representative_id = $requirement['sale_representative_id'] ?? '';
        $store_ids = $requirement['store_ids'] ?? '';
        $map_radius_view = $requirement['map_radius_view'] ?? '';
        if (gettype($store_ids) != 'array'){
            $store_ids = explode(",",$store_ids);
        }

        $store_ids = $array_instance->remove_empty_elements($store_ids);

        $columns = $this->assistant->crud->columns_by_model(new App\Store\Model\StoreListView());
        if ($map_radius_view){
            $columns = $this->assistant->crud->columns_by_model(new App\Store\Model\StoreListMapRadiusView());
        }

        $sql = "
        left join profiles as sale_representative_profile on sale_representative_profile.user_id = stores.sale_representative_id  
        left join sale_representatives on sale_representatives.user_id = stores.sale_representative_id 
        left join sale_representative_distributors on sale_representative_distributors.user_id = stores.sale_representative_id 
         where  stores.active != :delete ";
        $data = array(
            ":delete" => 2,
        );


        if ($search_keyword){
            $sql .= " and (stores.name like :name) ";
            $data[':name'] = "%".$search_keyword."%";
        }
        if ($distributor_id){
            $sql .= " and sale_representative_distributors.distributor_id = :distributor_id ";
            $data[':distributor_id'] = $distributor_id;
        }
        if ($sale_representative_id){
            $sql .= " and stores.sale_representative_id = :sale_representative_id ";
            $data[':sale_representative_id'] = $sale_representative_id;
        }



        if ($store_ids){
            $join_store_ids = $this->assistant->crud->sql_in_maker($store_ids);
            $sql .= " and stores.store_id in($join_store_ids) ";
        }

        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "admin" and $this->settings->distribution
            and (new Admin($this->assistant->crud->connection))->is_dependable_admin($this->assistant->client->logged_user_id())
        ){
            $join_area_ids = $this->assistant->crud->sql_in_maker((new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id()));
            $sql .= " and sale_representatives.cluster_id in($join_area_ids) ";
        }

        if ($map_radius_view){
            $expected_kilometer = (new SettingsByProfile($this->assistant->crud->connection))->get_store_locator_scan_range();
            $sql .= "  HAVING distance < :mile ORDER BY distance ";
            $data[':mile'] = $expected_kilometer / 1.609;
            $data[':startlat'] = $_REQUEST['latitude'];
            $data[':startlng'] = $_REQUEST['longitude'];
            $skip = 0;
            $limit = 5;

        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("stores",$columns,$sql,$data,true);
        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $store_ids ? 0 : 1);
        return $debugger;

    }

    public function is_name_exist(){
        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );
        /// editable is true name will be with not self user id
        if ($this->store_id){
            $sql .= " and store_id != :store_id";
            $sql_data[":store_id"] = $this->store_id;
        }
        return $this->assistant->crud->retriever("stores","store_id",$sql,$sql_data);

    }

    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".$action."ed. #".$this->member_id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->store_id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "stores";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "store/".$this->member_id;
        $activity_instance->create();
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

                /// make store id
                $id_maker_instance->create('store',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->store_id = $id_maker_instance->generated_id;

                // make member id
                $member_id_maker_instance->create('store',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->member_id = $member_id_maker_instance->generated_id;


                //save store
                $this->assistant->crud->creator("stores",$this->assistant->crud->prepare_insert_data($this->model,$this));

                //save activity
                $this->save_activity("add");

                $debugger_instance->data['member_id'] = $this->member_id;
                $debugger_instance->add_property('member_id',$this->member_id);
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

            // যেহেতু edit request তাই Form data এর মধ্যে store_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['store_id'] ?? $this->store_id);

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

                //update store
                $sql = "where store_id = :store_id ";
                $this->assistant->crud->modifier("stores",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":store_id" => $this->store_id
                    )
                ));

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
        if ($this->store_id){
            $default_image_switch = 0;
        }

        //upload logo image
        $upload_logo_image = $file_instance->image_uploader("logo","store logo",$default_image_switch ? 'logo' : '');
        if ($upload_logo_image->status){
            $upload_data = $upload_logo_image->data;
            $this->logo = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_logo_image);
        }

        //upload banner image
        $upload_banner_image = $file_instance->image_uploader("banner","store banner",$default_image_switch ? 'long_banner' : '');
        if ($upload_banner_image->status){
            $upload_data = $upload_banner_image->data;
            $this->banner = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_banner_image);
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

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->address = $_REQUEST['address'] ?? $this->address;
        $this->contact_number = $_REQUEST['contact_number'] ?? $this->contact_number;
        $this->sale_representative_id = $_REQUEST['sale_representative_id'] ?? $this->sale_representative_id;
        $this->latitude = $_REQUEST['latitude'] ?? $this->latitude;
        $this->longitude = $_REQUEST['longitude'] ?? $this->longitude;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }
    public function delete($store_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($store_id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("stores","where store_id = :store_id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":store_id" => $store_id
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
    public function activate_store($store_id){
        $debugger = new Debugger();
        if (!$store_id){
            $debugger->add_message("Unknown ");
        }
        else{
            $this->update_properties($store_id);
            if (!$this->store_id){
                $debugger->add_message("Not found");
            }
            elseif($this->active == 2){
                $debugger->add_message("Deleted");
            }
            else{
                try{
                    $last_update_instance = new LastUpdate($this->assistant->crud->connection);
                    $last_update_instance->update_properties("activate_store","",$this->assistant->client->logged_user_id(),$this->assistant->client->logged_user_device());

                    $last_update_instance->value = $store_id;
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