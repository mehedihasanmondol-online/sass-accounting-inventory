<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 7:24 PM
 */
use System\Setting\Model;
class Setting extends CommonAssistant
{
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
    function __construct()
    {
        parent::__construct();

        $default_setting = $this->get();
        $query_labels = array();
        foreach ($default_setting as $key => $value){
            $query_labels[] = "software_".$key;
        }

        $sql = "where type_option = :type_option and (source = :source or source is null)  and type in(".$this->crud->sql_in_maker($query_labels).")";
        $sql_data = array(
            ":type_option" => "",
            ":source" => "",
        );

        $columns = $this->crud->columns_by_model(new System\Setting\Model\SettingView);
        $find = $this->crud->retriever("settings",$columns,$sql,$sql_data,true);

        $decoder = new TableDataDecoder();
        $new_setting = $decoder->settings_merge($find,$default_setting);
        foreach ($new_setting as $key => $value){
            $this->$key = $value;
        }
    }
    function get(){
        $properties = get_object_vars($this);
        unset($properties['crud']);
        unset($properties['debugger']);
        return $properties;
    }

}