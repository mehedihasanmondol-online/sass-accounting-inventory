<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/29/2021
 * Time: 9:30 PM
 */

class SettingsByProfile extends Setting
{
    public $type = "";
    public $value = "";
    public $type_option = "controller";

    public $pos_layout_type = "grid";
    public $payment_method = "";
    public $store_locator_scan_range = 0;
    public $pos_print = array();

    function property_updater($default_setting){
        $query_labels = array();
        foreach ($default_setting as $key => $value){
            $query_labels[] = $key;
        }

        $sql = "where type_option = :type_option and user_id = :user_id and device = :device and type in(".$this->assistant->crud->sql_in_maker($query_labels).")";
        $sql_data = array(
            ":type_option" => "controller",
            ":user_id" => $this->assistant->client->logged_user_id(),
            ":device" => $this->assistant->client->logged_user_device(),
        );

        $columns = $this->assistant->crud->columns_by_model(new System\Setting\Model\SettingView);
        $find = $this->assistant->crud->retriever("settings",$columns,$sql,$sql_data,true);

        $decoder = new TableDataDecoder();
        $new_setting = $decoder->settings_merge($find,$default_setting,true);
        foreach ($new_setting as $key => $value){
            $this->$key = $value;
        }
        return true;
    }
    public function update(){

        $array_action = new ArrayAction();
        $data_decoder = new TableDataDecoder();
        if(strlen($array_action->index_number_in_list($data_decoder->json_params,$this->type))){
            $method_name = 'update_'.$this->type.'_property';
            if (method_exists($this,$method_name)){
                $this->$method_name();
            }

            $current_value = json_decode($this->value,true);
            $type = $this->type;
            $default_value = $this->$type;
            $this->value = json_encode(array_merge($default_value,$current_value));
        }

        $sql = "where type=:type and type_option=:type_option and user_id=:user_id and device=:device";
        return $this->assistant->crud->modifier("settings",$sql,array(
            'updates' => array(
                "value" => $this->value,
                "time" => $this->assistant->time->current_time_stamp(),
            ),
            "condition_data" => array(
                ":type" => $this->type,
                ":type_option" => $this->type_option,
                ":user_id" => $this->user_id,
                ":device" => $this->device,

            )
        ));
    }



    function update_property(){

        $this->store_locator_scan_range = $this->default_store_locator_range();;
        $this->pos_print = array(
            "printer_type" => "",
            "printer_value" => "",
            "paper_size" => 48,
        );

        return $this->property_updater($this->assistant->crud->object_vars_by_model(new \App\Profile\Model\ControllerSettingPropertyView(),$this));
    }

    public function settings_by_controller(){
        $debugger = new Debugger();
        $this->update_property();
        $debugger->data = $this->assistant->crud->object_vars_by_model(new \App\Profile\Model\ControllerSettingPropertyView(),$this);
        $debugger->status = 1;
        return $debugger;
    }

    function update_pos_print_property(){
        $this->pos_print = array(
            "printer_type" => "",
            "printer_value" => "",
            "paper_size" => 48,
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new \System\Setting\Model\PosPrintSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function default_store_locator_range(){
        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_store_locator_property();
        return $settings->store_locator['scan_range'];
    }

    function update_store_locator_scan_range_property(){
        $this->store_locator_scan_range = $this->default_store_locator_range();
        $default_setting = $this->assistant->crud->object_vars_by_model(new \System\Setting\Model\StoreLocatorScanRangeSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function get_store_locator_scan_range(){
        $this->update_store_locator_scan_range_property();
        return $this->store_locator_scan_range;
    }

    public function update_from_request($by_user=true){
        return parent::update_from_request(true);
    }


}