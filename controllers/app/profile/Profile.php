<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 8:00 PM
 */

class Profile
{
    private $model;
    public $assistant;

    public $user_id = "";
    public $member_id = "";
    public $mobile = "";
    public $email = "";
    public $password = "";
    public $type = "";
    public $active = 0;

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\Profile\Model\Profile();
    }
    public function update_properties_by_member_id($member_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Profile\Model\ProfileView());
        $sql = "
        where profiles.member_id = :member_id ";
        $result = $this->assistant->crud->retriever("profiles",$columns,$sql,array(
            ":member_id" => $member_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        return true;
    }
    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Profile\Model\ProfileView());
        $sql = "
        where profiles.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("profiles",$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        return true;
    }


    public function create($id_type_name){
        $result = false;
        $client_instance = new Client();
        $id_maker_instance = new IdMaker($this->assistant->crud->connection);
        $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);

        /// make user id
        $id_maker_instance->create($id_type_name,$client_instance->logged_user_row_id(),$client_instance->logged_user_device());
        $this->user_id = $id_maker_instance->generated_id;

        // make member id
        $member_id_maker_instance->create($id_type_name,$client_instance->logged_user_row_id(),$client_instance->logged_user_device());
        $this->member_id = $member_id_maker_instance->generated_id;


        return $this->assistant->crud->creator("profiles",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){
        $sql = "where user_id = :user_id";
        return $this->assistant->crud->modifier("profiles",$sql,array(
            "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
            "condition_data" => array(
                ":user_id" => $this->user_id
            )
        ));

    }


    public function is_mobile_exist(){
        $result = false;
        $mobile = substr($this->mobile,-10);
        $sql = " where mobile like :mobile and active != :active ";

        $sql_data = array(
            ":mobile" => "%".$mobile,
            ":active" => 2,
        );

        /// editable is true mobile number will be with not self user id
        if ($this->user_id){
            $sql .= " and user_id != :user_id";
            $sql_data[":user_id"] = $this->user_id;
        }
        return $this->assistant->crud->retriever("profiles","user_id",$sql,$sql_data,false);

    }

    public function is_email_exist(){
        $sql = " where email = :email and active != :active ";

        $sql_data = array(
            ":mobile" => $this->email,
            ":active" => 2,
        );
        /// editable is true email will be with not self user id
        if ($this->user_id){
            $sql .= " and user_id != :user_id";
            $sql_data[":user_id"] = $this->user_id;
        }
        if (!$this->email){
            return false;
        }
        return $this->assistant->crud->retriever("profiles","user_id",$sql,$sql_data,false);

    }

    public function enrol_requirement($profile_type){
        $debugger = new Debugger();
        $menu_instance = new Menu();
        $page_component_instance = new PageComponent();
        $branch_instance = new Branch();
        $estimate_access_menus = $menu_instance->estimated_access_menus($profile_type);
        $debugger->data['access_menus'] = $estimate_access_menus;
        $debugger->data['access_branches'] = $branch_instance->branches("branch")->data;
        $debugger->data['access_page_components'] = $page_component_instance->get_components();
        $debugger->status = 1;
        return $debugger;
    }

    public function user_info($user_id){
        $user_info = array();
        $this->update_properties($user_id);

        if ($this->type == "admin"){
            $admin_instance = new Admin($this->assistant->crud->connection);
            $admin_instance->update_properties($user_id);
            $user_info = $admin_instance->get_admin();
        }
        elseif($this->type == "system_designer"){
            $system_designer_instance = new SystemDesigner($this->assistant->crud->connection);
            $system_designer_instance->update_properties($user_id);
            $user_info = $system_designer_instance->get_system_designer();
        }
        elseif($this->type == "vendor"){
            $vendor_instance = new Vendor($this->assistant->crud->connection);
            $vendor_instance->update_properties($user_id);
            $user_info = $vendor_instance->get_vendor();
        }
        elseif($this->type == "customer"){
            $customer_instance = new Customer($this->assistant->crud->connection);
            $customer_instance->update_properties($user_id);
            $user_info = $customer_instance->get_customer();
        }


        return $user_info;
    }
}