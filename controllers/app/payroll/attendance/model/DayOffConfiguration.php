<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\DayOffConfiguration\Model;

trait DayOffConfigurationTrait{
    public $id = "";
    public $user_id = "";
    public $year = "";
    public $week_day = "";
    public $active = "";
}

class DayOffConfiguration{
    use DayOffConfigurationTrait;
}
class DayOffConfigurationSchema implements \ModelInterface
{
    use DayOffConfigurationTrait;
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

class DayOffConfigurationView extends DayOffConfiguration {
    public function __construct()
    {
        $this->id = "day_off_configurations.id";
        $this->user_id = "day_off_configurations.user_id";
        $this->active = "day_off_configurations.active";
        $this->week_day = "day_off_configurations.week_day";
        $this->year = "day_off_configurations.year";

    }
}

class DayOffConfigurationReportView extends DayOffConfiguration {
    public $date = "day_off_configurations.event_date as date";
    public function __construct()
    {
        $this->id = "day_off_configurations.id";
        $this->user_id = "day_off_configurations.user_id";

    }
}