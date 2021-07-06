<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 2:51 PM
 */

class StringAction
{
    function string_from_text($str,$multiple=false){
        $d = preg_match_all("/[^0-9]+(?<!:)(?<!\.)[^0-9]?/",$str,$matches);
        $data = $matches[0];
        if (!$multiple){
            if ($data){
                return $data[0];
            }
            else{
                return false;
            }
        }
        return $data;
    }
    function readable_text($string){
        $clean = preg_replace("/([-]+|[_]+)/"," ",$string);
        $first_character_upper = ucfirst($clean);
        return $first_character_upper;
    }
    function password_generator(){
        return rand(10000000,99999999);
    }
}