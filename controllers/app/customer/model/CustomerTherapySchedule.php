<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:31 PM
 */

namespace App\CustomerTherapySchedule\Model;

trait CustomerTherapyScheduleTrait{
    public $id = "";
    public $user_id = "";
    public $date = "";

}
class CustomerTherapySchedule{
    use CustomerTherapyScheduleTrait;
}
class CustomerTherapyScheduleSchema implements \ModelInterface
{
    use CustomerTherapyScheduleTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class CustomerTherapyScheduleView extends CustomerTherapySchedule {
    public function __construct()
    {
        $this->date = "patient_therapy_schedules.date";


    }
}

