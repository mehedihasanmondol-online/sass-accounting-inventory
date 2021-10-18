<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 10:43 AM
 */

class PageComponent
{
    public $assistant;

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    function get_components(){
        $data = array(
            array(
                "name" => "Dashboard",
                "id" => 1,
                "parent_id" => 0,
                "label" => "dashboard"
            ),
            array(
                "name" => "Reset device information",
                "id" => 2,
                "parent_id" => 0,
                "label" => "reset_device_information"
            ),

        );

        $document_component_start_id = 300;
        $document_types = (new DocumentType($this->assistant->crud->connection,true))->document_types;

        foreach ($document_types as $document_type){
            if ($document_type['options']){

                $switch_available = 0;
                foreach ($document_type['options'] as $option){
                    if ($option['switches']){
                        $data[] = array(
                            "name" => $option['name'],
                            "id" => $document_component_start_id.$document_type['id'].$option['id'],
                            "parent_id" => $document_component_start_id.$document_type['id'],
                            "label" => $document_type['label']."_".$option['label']
                        );
                        foreach ($option['switches'] as $switch){
                            $data[] = array(
                                "name" => $switch['name'],
                                "id" => $document_component_start_id.$document_type['id'].$option['id'].$switch['id'],
                                "parent_id" => $document_component_start_id.$document_type['id'].$option['id'],
                                "label" => $document_type['label']."_".$option['label']."_".$switch['label']
                            );
                        }
                        $switch_available = 1;
                    }

                }
                if ($switch_available){
                    $data[] = array(
                        "name" => $document_type['name'],
                        "id" => $document_component_start_id.$document_type['id'],
                        "parent_id" => 0,
                        "label" => $document_type['label']
                    );
                }
            }

        }



        return $data;
    }
}