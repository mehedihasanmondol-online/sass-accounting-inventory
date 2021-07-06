<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:07 PM
 */

class Debugger
{
    function error_in_object($object_data){
        $result = false;
        if ($object_data['errors'] or $object_data['messages']){
            $result = true;
        }
        return $result;
    }

}