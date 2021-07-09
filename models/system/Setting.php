<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 1:27 PM
 */

namespace System\Setting\Model;


class Setting
{
    public $id = "";
    public $type = "";
    public $type_option = "";
    public $value = '';
    public $user_row_id = "";
    public $device = "";
    public $time = "";
    public $source = "";

    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
}

class SettingView
{
    public $type = "settings.type";
    public $value = "settings.value";
}
