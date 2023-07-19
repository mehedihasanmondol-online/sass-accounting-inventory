<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/9/2022
 * Time: 2:06 PM
 */

class LastDayUserLocationActivity
{
    public $model;
    public $assistant;

    use \System\LastDayUserLocationActivity\Model\LastDayUserLocationActivityTrait;

    public $assigned = 0;

    public $subscription_array = array();
    public function __construct($connection = null)
    {

        $this->model = new System\LastDayUserLocationActivity\Model\LastDayUserLocationActivity();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_activities($requirement=array()){
        $debugger = new Debugger();
        $profile_type = $requirement['profile_type'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new \System\LastDayUserLocationActivity\Model\LastDayUserLocationActivityOnlineView());
        $sql = " left join profiles on profiles.user_id = last_day_user_location_activity.user_id 
        where profiles.active != :delete 
        and last_day_user_location_activity.last_active_time > :current_time and last_day_user_location_activity.user_id not like :system_designer 
        ";

        $data = array(
            ":delete" => 2,
            ":system_designer" => (new IdInformation())->id_type('system_designer'),
            ":current_time" => $this->assistant->time->current_time_stamp(),
        );


        if ($profile_type){
            $sql .= " and profiles.type = :profile_type ";
            $data[':profile_type'] = $profile_type;
        }

        $debugger->data = $this->assistant->crud->retriever("last_day_user_location_activity",$columns,$sql,$data,true);
        $debugger->status = 1;
        return $debugger;

    }
    public function create(){
        return $this->assistant->crud->creator("last_day_user_location_activity",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }
    
    public function previous_day_record_clear($user_id){
        return $this->assistant->crud->deleter("last_day_user_location_activity",
            "where user_id = :user_id and date(last_active_time) < :current_date"
            ,array(
                ":user_id" => $user_id,
                ":current_date" => date("Y-m-d")
            ));
    }


}