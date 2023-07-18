<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/26/2022
 * Time: 2:23 PM
 */

class MonitoringPosition
{
    public $full_forms = array(
        "ATEO" => "Assistance police station officer",
        "TEO" => "Police station officer",
        "ADPEO" => "Assistance district officer",
        "DPEO" => "district officer",
        "DD" => "Division officer",
        "CMO" => "Country officer",
        "police_station" => "police station",
        "cluster" => "Cluster",
        "sub_district" => "Sub district",
        "district" => "District",
        "division" => "Division",
        "country" => "Country",
        "continent" => "Continent",
    );

    public $positions = array(
        "ATEO" => array(
            "filter_field" => "police_station",
            "create_field" => "cluster",
        ),
        "TEO" => array(
            "filter_field" => "sub_district",
            "create_field" => "police_station",
        ),
        "ADPEO" => array(
            "filter_field" => "district",
            "create_field" => "sub_district",
        ),
        "DPEO" => array(
            "filter_field" => "division",
            "create_field" => "district",
        ),
        "DD" => array(
            "filter_field" => "country",
            "create_field" => "division",
        ),
        "CMO" => array(
            "filter_field" => "continent",
            "create_field" => "country",
        ),

    );

    public function __construct()
    {

        foreach ($this->positions as $key => $item){
            $this->positions[$key]['position_name'] = $this->full_forms[$key];
            $this->positions[$key]['filter_field_name'] = $this->full_forms[$item['filter_field']];
            $this->positions[$key]['create_field_name'] = $this->full_forms[$item['create_field']];
        }
    }
}