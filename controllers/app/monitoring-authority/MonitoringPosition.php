<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/26/2022
 * Time: 2:23 PM
 */

class MonitoringPosition
{
    public $assistant;

    public $full_forms = array(
//        "ATEO" => "Assistance police station officer",
//        "TEO" => "Police station officer",
//        "ADPEO" => "Assistance district officer",
//        "DPEO" => "district officer",
//        "DD" => "Division officer",
//        "CMO" => "Country officer",
//        "police_station" => "police station",
//        "cluster" => "Cluster",
//        "sub_district" => "Sub district",
//        "district" => "District",
//        "division" => "Division",
//        "country" => "Country",
//        "continent" => "Continent",
    );

    public $positions = array(
//        "ATEO" => array(
//            "filter_field" => "police_station",
//            "create_field" => "cluster",
//        ),
//        "TEO" => array(
//            "filter_field" => "sub_district",
//            "create_field" => "police_station",
//        ),
//        "ADPEO" => array(
//            "filter_field" => "district",
//            "create_field" => "sub_district",
//        ),
//        "DPEO" => array(
//            "filter_field" => "division",
//            "create_field" => "district",
//        ),
//        "DD" => array(
//            "filter_field" => "country",
//            "create_field" => "division",
//        ),
//        "CMO" => array(
//            "filter_field" => "continent",
//            "create_field" => "country",
//        ),

    );

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

//        $settings_positions = array(
//            array(
//                "position" => "CMO",
//                "name" => "Country manager officer"
//            ),
//            array(
//                "position" => "DD",
//                "name" => "Division distributor"
//            ),
//            array(
//                "position" => "DPEO",
//                "name" => "District distributor"
//            ),
//            array(
//                "position" => "ADPEO",
//                "name" => "Assistant District distributor"
//            ),
//            array(
//                "position" => "TEO",
//                "name" => "Police station officer"
//            ),
//            array(
//                "position" => "ATEO",
//                "name" => "Assistant Police station officer"
//            ),
//        );

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_monitoring_positions_property();


        $this->positions = array();
        $this->full_forms = array();

        $parent_full_form = "Continent";
        foreach ($settings->monitoring_positions as $position){
            $this->positions[$position['position']] = array(
                "filter_field" => (new StringAction())->make_key_of_string($parent_full_form),
                "create_field" => (new StringAction())->make_key_of_string($position['name']),
            );

            $this->full_forms[$position['position']] = $position['name'];
            $this->full_forms[(new StringAction())->make_key_of_string($parent_full_form)] = $parent_full_form;
            $this->full_forms[(new StringAction())->make_key_of_string($position['name'])] = $position['name'];

            $parent_full_form = $position['name'];
        }




        foreach ($this->positions as $key => $item){
            $this->positions[$key]['position_name'] = $this->full_forms[$key];
            $this->positions[$key]['filter_field_name'] = $this->full_forms[$item['filter_field']];
            $this->positions[$key]['create_field_name'] = $this->full_forms[$item['create_field']];
        }



    }
}