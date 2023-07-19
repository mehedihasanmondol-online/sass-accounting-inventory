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
        $user_id = $requirement['user_id'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new \System\LastDayUserLocationActivity\Model\LastDayUserLocationActivityOnlineView());
        $sql = " left join profiles on profiles.user_id = last_day_user_location_activity.user_id 
        ";

        $data = array(
        );

        $sql .= " where last_day_user_location_activity.user_id = :user_id ";
        $data[':user_id'] = $user_id;


        $debugger->data = $this->assistant->crud->retriever("last_day_user_location_activity",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['last_active_time'] = $this->assistant->time->text_date_time("",$item['last_active_time']);
        }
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