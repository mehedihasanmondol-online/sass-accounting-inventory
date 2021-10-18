<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/18/2021
 * Time: 1:58 PM
 */

trait DocumentOptionSwitchIdTrait
{
    public $list = array();

    function switches(){
        return array(
            "delete" => 1,
            "clone" => 2,
            "edit" => 3,
            "cancel" => 4,
            "return" => 5,
            "change" => 6,
            "check" => 7,
            "delivery" => 8,

        );
    }

    function switch_list(){

        $get_actions = get_object_vars($this);
        $string_instance = new StringAction();
        $switches = $this->switches();
        foreach ($get_actions as $key => $value){
            if ($value){
                $this->list[] = array(
                    "id" => $switches[$key] ?? 0,
                    "name" => $string_instance->readable_text($key),
                    "label" => $key
                );
            }
        }

        return $this->list;
    }


}