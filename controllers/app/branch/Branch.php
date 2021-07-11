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
    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    function get($branch_id,$member_id = false){
        $sql = "left join tags as country_info on country_info.id=branches.country 
              left join controllers on controllers.user_id = branches.incharge_person 
              where branches.id > :id ";
        $data = array(
            ":id" => 0,
        );
        if ($member_id){
            $sql .= " and branches.member_id = :member_id";
            $data[':member_id'] = $branch_id;
        }
        else{
            $sql .= " and branches.branch_id = :branch_id";
            $data[':branch_id'] = $branch_id;
        }
        $columns = "branches.*,controllers.name as incharge_person_name,
            country_info.tag as country_name";
        $branch_info = $this->assistant->crud->retriever("branches",$columns,$sql,$data);

        return $branch_info;
    }

    function branches($columns="*"){
        $client_instance = new Client();
        if ($columns == "*"){
            $columns = "branches.*,controllers.name as incharge_person_name";
        }
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "find_data" => array(),
            "messages" => array()
        );
        try{
            $sql = "left join controllers on controllers.user_id = branches.incharge_person 
                 where branches.active != :active";
            $sql_data = array(
                ":active" => 2
            );

            $logged_user_type = $client_instance->logged_user_type();
            if ($logged_user_type and ($logged_user_type != "system_designer" and $logged_user_type != "admin")){
                $user_id = $client_instance->logged_user_id();
                ///get permission branches
                $permission_sql = "where user_id=:user_id and type=:type and type_option=:type_option and active=:active";
                $permission_sql_data = array(
                    ":user_id" => $user_id,
                    ":type" => "permission_branch",
                    ":type_option" => "admin",
                    ":active" => 1
                );
                $permission_branches = $this->assistant->crud->retriever("accesses","value",$permission_sql,$permission_sql_data,true);
                $branch_ids = array();
                foreach ($permission_branches as $branch){
                    $branch_ids[] = $branch['value'];
                }
                $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
                $sql .= " and branch_id in($join_branch_ids) ";
            }

            $branches = $this->assistant->crud->retriever("branches",$columns,$sql,$sql_data,true);
            $return_object['find_data'] = $branches;
            $return_object['status'] = 1;
        }catch (Exception $exception){
            $return_object['errors'][] = $exception->getMessage();
        }
        return $return_object;


    }
}