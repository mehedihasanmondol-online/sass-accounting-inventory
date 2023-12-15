<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\ShiftSetting\Model;

trait ShiftSettingTrait{
    public $id = "";
    public $shift_id = "";
    public $in_time = "";
    public $in_from_scan_time = "";
    public $in_to_scan_time = "";
    public $in_late = "";
    public $out_time = "";
    public $out_from_scan_time = "";
    public $out_to_scan_time = "";
    public $out_early = "";
    public $day_of_week = "";

    public $tea_break_out_time = "";
    public $tea_break_out_late = "";
    public $tea_break_out_from_scan_time = "";
    public $tea_break_out_to_scan_time = "";
    public $tea_break_in_time = "";
    public $tea_break_in_early = "";
    public $tea_break_in_from_scan_time = "";
    public $tea_break_in_to_scan_time = "";
    public $lunch_break_out_time = "";
    public $lunch_break_out_late = "";
    public $lunch_break_out_from_scan_time = "";
    public $lunch_break_out_to_scan_time = "";
    public $lunch_break_in_time = "";
    public $lunch_break_in_early = "";
    public $lunch_break_in_from_scan_time = "";
    public $lunch_break_in_to_scan_time = "";

}

class ShiftSetting{
    use ShiftSettingTrait;
}
class ShiftSettingSchema implements \ModelInterface
{
    use ShiftSettingTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ShiftSettingView extends ShiftSetting {
    public function __construct()
    {
       $this->in_time = "shift_settings.in_time";
       $this->in_from_scan_time = "shift_settings.in_from_scan_time";
       $this->in_to_scan_time = "shift_settings.in_to_scan_time";
       $this->in_late = "shift_settings.in_late";

       $this->out_time = "shift_settings.out_time";
       $this->out_from_scan_time = "shift_settings.out_from_scan_time";
       $this->out_to_scan_time = "shift_settings.out_to_scan_time";
       $this->out_early = "shift_settings.out_early";

       $this->day_of_week = "shift_settings.day_of_week";
       $this->shift_id = "shift_settings.shift_id";

       $this->tea_break_out_time = "shift_settings.tea_break_out_time";
       $this->tea_break_out_late = "shift_settings.tea_break_out_late";
       $this->tea_break_out_from_scan_time = "shift_settings.tea_break_out_from_scan_time";
       $this->tea_break_out_to_scan_time = "shift_settings.tea_break_out_to_scan_time";
       $this->tea_break_in_time = "shift_settings.tea_break_in_time";
       $this->tea_break_in_early = "shift_settings.tea_break_in_early";
       $this->tea_break_in_from_scan_time = "shift_settings.tea_break_in_from_scan_time";
       $this->tea_break_in_to_scan_time = "shift_settings.tea_break_in_to_scan_time";

       $this->lunch_break_out_time = "shift_settings.lunch_break_out_time";
       $this->lunch_break_out_late = "shift_settings.lunch_break_out_late";
       $this->lunch_break_out_from_scan_time = "shift_settings.lunch_break_out_from_scan_time";
       $this->lunch_break_out_to_scan_time = "shift_settings.lunch_break_out_to_scan_time";
       $this->lunch_break_in_time = "shift_settings.lunch_break_in_time";
       $this->lunch_break_in_early = "shift_settings.lunch_break_in_early";
       $this->lunch_break_in_from_scan_time = "shift_settings.lunch_break_in_from_scan_time";
       $this->lunch_break_in_to_scan_time = "shift_settings.lunch_break_in_to_scan_time";


    }
}
