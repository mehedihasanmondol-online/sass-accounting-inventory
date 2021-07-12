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



    public function controller_info($user_id,$member_id = false){
        $id_information_instance = new IdInformation();
        $menu_instance = new Menu();
        $sql = "left join tags as des on des.id=controllers.designation 
            left join tags as blood on blood.id=controllers.blood_group 
            left join tags as department on department.id=controllers.department 
            left join referrer_tokens on referrer_tokens.user_id = controllers.user_id 
              where controllers.id > :id 
              ";
        $data = array(
            ":id" => 0,
        );
        if ($member_id){
            $sql .= " and controllers.member_id = :member_id";
            $data[':member_id'] = $user_id;
        }
        else{
            $sql .= " and controllers.user_id = :user_id";
            $data[':user_id'] = $user_id;
        }

        $columns = "controllers.*,
            des.tag as designation,
            des.id as designation_id,
            blood.tag as blood_group,
            blood.id as blood_group_id,
            department.tag as department,referrer_tokens.token,
            department.id as department_id";
        $user_info = $this->assistant->crud->retriever("controllers",$columns,$sql,$data);
        if ($user_info){
            unset($user_info['password']);
            $user_id = $user_info['user_id'];
            $mobile_number = $user_info['mobile'];
            if (strlen($mobile_number) == 10){
                $user_info['mobile'] = "0".$mobile_number;
            }
            /// check the user type admin possibility. if its true , then get access menus and permission part rights

            ///get access menus
            $sql = "where user_id=:user_id and type=:type and type_option=:type_option and active=:active";
            $sql_data = array(
                ":user_id" => $user_id,
                ":type" => "access_menu",
                ":type_option" => "admin",
                ":active" => 1
            );
            $access_menus = $this->assistant->crud->retriever("accesses","value",$sql,$sql_data,true);
            $user_info["access_menus"] = $access_menus;

            $user_id_type_name = $id_information_instance->id_type_name($user_id);
            if ($user_id_type_name){
                if ($user_id_type_name != "admin" and $user_id_type_name != "system_designer"){
                    $estimate_menus = $menu_instance->estimated_access_menus($user_id_type_name);
                    $access = array();
                    foreach ($estimate_menus as $menu){
                        $menu_id = $menu['id'];
                        $access[] = array(
                            "value" => $menu_id
                        );
                    }
                    $user_info["access_menus"] = $access;
                }
            }

            ///get permission part
            $sql = "where user_id=:user_id and type=:type and type_option=:type_option and active=:active";
            $sql_data = array(
                ":user_id" => $user_id,
                ":type" => "permission_part",
                ":type_option" => "admin",
                ":active" => 1
            );
            $permission_parts = $this->assistant->crud->retriever("accesses","value",$sql,$sql_data,true);
            $user_info["permission_parts"] = $permission_parts;

            ///get permission branches
            $sql = "where user_id=:user_id and type=:type and type_option=:type_option and active=:active";
            $sql_data = array(
                ":user_id" => $user_id,
                ":type" => "permission_branch",
                ":type_option" => "admin",
                ":active" => 1
            );
            $permission_branches = $this->assistant->crud->retriever("accesses","value",$sql,$sql_data,true);
            $user_info["permission_branches"] = $permission_branches;

            return $user_info;
        }
        return array();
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

        $save = $this->assistant->crud->creator("profiles",$this->assistant->crud->prepare_insert_data($this->model,$this));
        if ($save){
            $result = true;
        }
        return $result;
    }

    public function is_mobile_exist(){
        $result = false;
        $mobile = substr($this->mobile,-10);
        $sql = " where mobile like :mobile and active != :active ";

        /// editable is true mobile number will be with not self user id
        if ($this->user_id){
            $sql .= " and user_id != :user_id";
            $sql_data[":user_id"] = $this->user_id;
        }
        $check = $this->assistant->crud->retriever("controllers","user_id",$sql,array(
            ":mobile" => "%".$mobile,
            ":active" => 2,
        ),false);

        if ($check){
            $result = true;
        }
        return $result;
    }

    public function is_email_exist(){
        $result = false;
        $sql = " where email = :email and active != :active ";

        /// editable is true email will be with not self user id
        if ($this->user_id){
            $sql .= " and user_id != :user_id";
            $sql_data[":user_id"] = $this->user_id;
        }
        $check = $this->assistant->crud->retriever("controllers","user_id",$sql,array(
            ":mobile" => $this->email,
            ":active" => 2,
        ),false);

        if ($check){
            $result = true;
        }
        return $result;
    }

    public function enrol_requirement($profile_type){
        $debugger = new Debugger();
        $menu_instance = new Menu();
        $page_component_instance = new PageComponent();
        $branch_instance = new Branch();
        $estimate_access_menus = $menu_instance->estimated_access_menus($profile_type);
        $debugger->data['access_menus'] = $estimate_access_menus;
        $debugger->data['permission_branches'] = $branch_instance->branches("branches.branch_id,branches.name")->data;

        $debugger->data['permission_parts'] = $page_component_instance->get_components();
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
        return $user_info;
    }
}