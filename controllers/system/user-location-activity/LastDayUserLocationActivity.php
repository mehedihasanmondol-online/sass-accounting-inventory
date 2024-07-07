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

    public function last_selfie_time($user_id)
    {
        $debugger = new Debugger();

        $debugger->data = $this->assistant->crud->retriever("last_day_user_location_activity","entry_time",
            "where user_id = :user_id and image != '' order by id desc",array(
                ":user_id" => $user_id
            ));


        if ($debugger->data){

            $debugger->data['entry_time'] = $this->assistant->time->text_date_time("",$debugger->data['entry_time']);
            $debugger->status = 1;
        }
        return $debugger;

    }

    public function get_activities($requirement=array()){
        $debugger = new Debugger();
        $user_id = $requirement['user_id'] ?? '';



        if (!$user_id){
            $debugger->add_message('Admin required');
            return $debugger;
        }
        $date_type = $requirement['date_type'] ?? 'current_date';
        $columns = $this->assistant->crud->columns_by_model(new \System\LastDayUserLocationActivity\Model\LastDayUserLocationActivityOnlineView());
        $sql = " left join profiles on profiles.user_id = last_day_user_location_activity.user_id 
        ";

        $data = array(
        );

        $sql .= " where last_day_user_location_activity.user_id = :user_id ";
        $data[':user_id'] = $user_id;

        if ($date_type == "current_date"){
            $sql .= " and date(last_day_user_location_activity.last_active_time) = :date ";
            $data[':date'] = date("Y-m-d");
        }
        else{
            $sql .= " and date(last_day_user_location_activity.last_active_time) < :date ";
            $data[':date'] = date("Y-m-d");
        }


        $sql .= " group by last_day_user_location_activity.entry_time ";



        $debugger->data = $this->assistant->crud->retriever("last_day_user_location_activity",$columns,$sql,$data,true);
        if ($debugger->data){
            $date = $this->assistant->time->text_date_time("j M, Y",$debugger->data[0]['last_active_time']);
        }
        else{
            $date = $this->assistant->time->text_date_time("j M, Y",date("Y-m-d")." 00:00:00");

        }

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['last_active_time'] = $this->assistant->time->text_date_time("",$item['last_active_time']);
            $debugger->data[$index]['caption'] = $this->assistant->time->text_date_time("g:i A",$item['last_active_time']);
        }


        $debugger->status = 1;
        $report_info = "<h4>SR history</h4>";
        if ((new IdInformation())->id_type_name($user_id) == "admin"){
            $report_info = "<h4>Admin history</h4>";
        }

        $profile_instance = new Profile($this->assistant->crud->connection);
        $profile_instance->update_properties($user_id);

        $report_info .= "<p>".$profile_instance->name."</p>";
        $report_info .= "<p>".$profile_instance->mobile."</p>";
        if ((new IdInformation())->id_type_name($user_id) == "sale_representative"){
            $distributor_instance = new SaleRepresentativeDistributor($this->assistant->crud->connection);
            $distributor_instance->update_properties($user_id);
            $d_profile_instance = new Profile($this->assistant->crud->connection);
            $d_profile_instance->update_properties($distributor_instance->distributor_id);
            $report_info .= "<p>Distributor: ".$d_profile_instance->name."</p>";
        }
        $report_info .= "<p>Date: ".$date."</p>";

        $debugger->add_property('report_info',$report_info);
        $debugger->add_property('image',$profile_instance->image);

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
                ":current_date" => $this->assistant->time->next_time(-1,0,0,"Y-m-d",date("Y-m-d")." 00:00:00")
            ));
    }


}