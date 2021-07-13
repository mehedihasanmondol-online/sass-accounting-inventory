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

    public $branch_id = "";
    public $member_id = "";
    public $name = "";
    public $contact_number = "";
    public $country = "";
    public $post_code = "";
    public $email = "";
    public $web_address = "";
    public $address = "";
    public $since = "";
    public $number_of_employee = "";
    public $banner = "";
    public $logo = "";
    public $time = "";
    public $active = "";
    public $recurring_service_cron_date = "";
    public $service_notification_cron_date = "";
    public $due_notification_cron_date = "";
    public $incharge_person = "";
    public $type = "";

    public function __construct($connection = null)
    {

        $this->model = new System\LastUpdate\Model\LastUpdate();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($branch_id){
        $columns = $this->assistant->crud->columns_by_model(new System\Branch\Model\BranchView());
        $sql = "left join admins as incharge_person_profile on incharge_person_profile.user_id = branches.incharge_person  
        where branches.branch_id = :branch_id";
        $data = array(
            ":branch_id" => $branch_id,
        );

        $result = $this->assistant->crud->retriever("branches",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }

        return true;

    }

    public function get_branch(){
        $properties = get_object_vars($this);
        unset($properties['model']);
        unset($properties['assistant']);
        return $properties;
    }

    function branches($type="branch"){
        $debugger_instance = new Debugger();
        $client_instance = new Client();

        try{
            $sql = "left join admins as incharge_person_profile on incharge_person_profile.user_id = branches.incharge_person 
                 where branches.active != :active and type = :type";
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
            $columns = $this->assistant->crud->columns_by_model(new System\Branch\Model\BranchListView());
            $branches = $this->assistant->crud->retriever("branches",$columns,$sql,$sql_data,true);

            $debugger_instance->data = $branches;
            $debugger_instance->status = 1;
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }
        return $debugger_instance;


    }
}