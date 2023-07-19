<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/9/2022
 * Time: 2:02 PM
 */

namespace System\LastDayUserLocationActivity\Model;

trait LastDayUserLocationActivityTrait{
    public $id = "";
    public $user_id = "";
    public $last_active_time = "";
    public $last_latitude = "";
    public $last_longitude = "";
}
class LastDayUserLocationActivity{
    use LastDayUserLocationActivityTrait;
}
class LastDayUserLocationActivitySchema implements \ModelInterface
{
    use LastDayUserLocationActivityTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class LastDayUserLocationActivityView extends LastDayUserLocationActivity {
    public function __construct()
    {
        $this->id = "last_day_user_location_activity.id";
        $this->user_id = "last_day_user_location_activity.user_id";
        $this->last_latitude = "last_day_user_location_activity.last_latitude";
        $this->last_longitude = "last_day_user_location_activity.last_longitude";
    }
}


class LastDayUserLocationActivityOnlineView extends LastDayUserLocationActivity {
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";
    public $image = "profiles.image";
    public $profile_type = "profiles.type as profile_type";
    public function __construct()
    {
        $this->user_id = "last_day_user_location_activity.user_id";
        $this->last_longitude = "last_day_user_location_activity.last_longitude";
        $this->last_latitude = "last_day_user_location_activity.last_latitude";
    }
}
