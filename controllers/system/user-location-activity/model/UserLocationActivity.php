<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/9/2022
 * Time: 2:02 PM
 */

namespace System\UserLocationActivity\Model;

trait UserLocationActivityTrait{
    public $id = "";
    public $user_id = "";
    public $last_active_time = "";
    public $last_latitude = "";
    public $last_longitude = "";
    public $entry_time = "";
    public $image = "";
}
class UserLocationActivity{
    use UserLocationActivityTrait;
}
class UserLocationActivitySchema implements \ModelInterface
{
    use UserLocationActivityTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class UserLocationActivityView extends UserLocationActivity {
    public function __construct()
    {
        $this->id = "user_location_activity.id";
        $this->user_id = "user_location_activity.user_id";
        $this->last_latitude = "user_location_activity.last_latitude";
        $this->last_longitude = "user_location_activity.last_longitude";
    }
}


class UserLocationActivityOnlineView extends UserLocationActivity {
    public $mobile = "profiles.mobile";
    public $name = "profiles.name";
    public $image = "case when user_location_activity.image = '' then profiles.image else user_location_activity.image end as image";
    public $profile_type = "profiles.type as profile_type";
    public function __construct()
    {
        $this->user_id = "user_location_activity.user_id";
        $this->last_longitude = "user_location_activity.last_longitude";
        $this->last_latitude = "user_location_activity.last_latitude";
    }
}
