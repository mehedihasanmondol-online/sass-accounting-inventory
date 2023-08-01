<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class ShiftSetting
{
    public $model;
    public $assistant;

    use \App\ShiftSetting\Model\ShiftSettingTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new App\ShiftSetting\Model\ShiftSetting();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($shift_id,$day_of_week){
        $columns = $this->assistant->crud->columns_by_model(new App\ShiftSetting\Model\ShiftSettingView());
        $sql = "
        where shift_settings.shift_id = :shift_id and shift_settings.day_of_week = :day_of_week ";
        $data = array(
            ":shift_id" => $shift_id,
            ":day_of_week" => $day_of_week,
        );

        $result = $this->assistant->crud->retriever("shift_settings",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = true;
        }
        else{
            $this->assigned = false;
        }

        return true;

    }

    public function get_shift_settings($shift_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\ShiftSetting\Model\ShiftSettingView());
        $sql = "where shift_id = :shift_id  ";
        $data = array(
            ":shift_id" => $shift_id
        );

        $list = $this->assistant->crud->retriever("shift_settings",$columns,$sql,$data,true);
        $dowMap = array("Sunday", "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday");
        foreach ($list as $index => $item){
            $list[$index]['day_string'] = $dowMap[$item['day_of_week']];
        }
        return $list;

    }

    public function shift_times_for_cron(){
        $columns = $this->assistant->crud->columns_by_model(new \App\ShiftSetting\Model\ShiftSettingView());
        $sql = " group by shift_settings.day_of_week,shift_settings.out_to_scan_time ";
        $data = array(
        );

        $list = $this->assistant->crud->retriever("shift_settings",$columns,$sql,$data,true);
        $dowMap = array("Sunday", "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday");
        foreach ($list as $index => $item){
            $list[$index]['day_string'] = $dowMap[$item['day_of_week']];
        }
        return $list;

    }





    public function clear_shift_settings($shift_id){
        $sql = "where  shift_id = :shift_id ";
        return $this->assistant->crud->deleter("shift_settings",$sql,array(
            ":shift_id" => $shift_id
        ));

    }

    public function create(){
       return $this->assistant->crud->creator("shift_settings",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

}