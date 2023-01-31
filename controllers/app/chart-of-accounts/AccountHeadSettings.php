<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/29/2021
 * Time: 9:30 PM
 */

class AccountHeadSettings extends Setting
{
    public $type = "";
    public $value = "";
    public $type_option = "account_head_config";
    public $bkash = array();

    function property_updater($default_setting){
        $query_labels = array();
        foreach ($default_setting as $key => $value){
            $query_labels[] = $key;
        }

        $sql = "where type_option = :type_option and user_id = :user_id and device = :device and type in(".$this->assistant->crud->sql_in_maker($query_labels).")";
        $sql_data = array(
            ":type_option" => $this->type_option,
            ":user_id" => "",
            ":device" => "",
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

        $this->bkash = array(
            "base_url" => "https://tokenized.sandbox.bka.sh/v1.2.0-beta/tokenized/",
            "BKASH_CHECKOUT_URL_USER_NAME" => "sandboxTokenizedUser02",
            "BKASH_CHECKOUT_URL_PASSWORD" => "sandboxTokenizedUser02@12345",
            "BKASH_CHECKOUT_URL_APP_KEY" => "4f6o0cjiki2rfm34kfdadl1eqq",
            "BKASH_CHECKOUT_URL_APP_SECRET" => "2is7hdktrekvrbljjh44ll3d9l1dtjo4pasmjvs5vl5qr3fug4b",
        );

        return $this->property_updater($this->assistant->crud->object_vars_by_model(new \App\AccountHead\Model\AccountHeadSettingPropertyView(),$this));
    }

    public function update_from_request($by_user=false){
        return parent::update_from_request();
    }


}