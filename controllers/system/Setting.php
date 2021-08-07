<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 7:24 PM
 */

class Setting
{
    public $model;
    public $assistant;

    use \System\Setting\Model\SettingTrait;

    public $title = "Erp from page71.org";
    public $currency = "$";
    public $time_zone = "Asia/Dhaka";
    public $time_format = "d m Y";
    public $logo = "static/app/assets/img/default/no-image.png";
    public $login_banner = "static/app/assets/img/default/no-image.png";
    public $favicon = "favicon.ico";
    public $email = "info@page71.org";
    public $company_name = "page71.org";
    public $construction_mode;
    public $https = 0;
    public $host_manager = 'vesta';
    public $multiple_branch = 1;
    public $business_type_id = 9;
    public $stock_business_type_id = 11;
    public $assigned = 0;

    function __construct($connection=null)
    {
        $this->model = new System\Setting\Model\Setting();
        $this->assistant = new CommonAssistant($connection);
    }

    function update_property(){
        $default_setting = $this->get_setting();
        $query_labels = array();
        foreach ($default_setting as $key => $value){
            $query_labels[] = "software_".$key;
        }

        $sql = "where type_option = :type_option and (user_id = :user_id or user_id is null)  and type in(".$this->assistant->crud->sql_in_maker($query_labels).")";
        $sql_data = array(
            ":type_option" => "",
            ":user_id" => "",
        );

        $columns = $this->assistant->crud->columns_by_model(new System\Setting\Model\SettingView);
        $find = $this->assistant->crud->retriever("settings",$columns,$sql,$sql_data,true);

        $decoder = new TableDataDecoder();
        $new_setting = $decoder->settings_merge($find,$default_setting);
        foreach ($new_setting as $key => $value){
            $this->$key = $value;
        }
        return true;
    }

    function get_setting(){
        return $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SettingPropertyView(),$this);
    }

    public function create(){
        return $this->assistant->crud->creator("settings",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){
        $sql = "where type=:type and type_option=:type_option and user_id=:user_id and device=:device";
        return $this->assistant->crud->modifier("settings",$sql,array(
            'updates' => array(
                "value" => $this->value
            ),
            "condition_data" => array(
                ":type" => $this->type,
                ":type_option" => $this->type_option,
                ":user_id" => $this->user_id,
                ":device" => $this->device,
            )
        ));
    }

    public function update_properties($type,$type_option,$user_id,$device){
        $columns = $this->assistant->crud->columns_by_model(new System\Setting\Model\SettingView());
        $sql = "where type = :type  and type_option = :type_option  and user_id = :user_id and device = :device ";
        $data = array(
            ":type" => $type,
            ":type_option" => $type_option,
            ":user_id" => $user_id,
            ":device" => $device
        );

        $result = $this->assistant->crud->retriever("settings",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->type = $type;
            $this->type_option = $type_option;
            $this->user_id = $user_id;
            $this->device = $device;
            $this->time = $this->assistant->time->current_time_stamp();
        }
        return true;

    }

    public function assign(){
        $result = false;
        if ($this->assigned){
            $result = $this->update();
        }
        else{
            $result = $this->create();
        }
        return $result;
    }

}