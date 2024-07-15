<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Calendar\Model;

trait CalendarTrait{
    public $id = "";
    public $title = "";
    public $type = "";
    public $source_id = "";
    public $event_type = "";
    public $start_time = "";
    public $end_time = "";
    public $color = "";
    public $active = "";
    public $time = "";
    public $reference_id = "";
    public $auto_generated = "";
    public $description = "";
    public $scheduled = "";
}

class Calendar{
    use CalendarTrait;
}
class CalendarSchema implements \ModelInterface
{
    use CalendarTrait;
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

class CalendarView extends Calendar {
    public $start = "calendar.start_time as start";
    public $end = "calendar.end_time as end";
    public function __construct()
    {
        $this->id = "calendar.id";
        $this->title = "calendar.title";
        $this->type = "calendar.type";
        $this->source_id = "calendar.source_id";
        $this->event_type = "calendar.event_type";
        $this->start_time = "calendar.start_time";
        $this->end_time = "calendar.end_time";
        $this->color = "calendar.color";
        $this->active = "calendar.active";
        $this->time = "calendar.time";
        $this->scheduled = "calendar.scheduled";

    }
}

class CalendarListView extends Calendar {
    public $start = "calendar.start_time as start";
    public $end = "calendar.end_time as end";
    public $start_date = "date(calendar.start_time) as start_date";
    public function __construct()
    {
        $this->id = "calendar.id";
        $this->title = "calendar.title";
        $this->start_time = "calendar.start_time";
        $this->end_time = "calendar.end_time";
        $this->color = "calendar.color";
        $this->event_type = "calendar.event_type";
        $this->type = "calendar.type";
        $this->source_id = "calendar.source_id";
        $this->auto_generated = "calendar.auto_generated";
        $this->reference_id = "calendar.reference_id";
        $this->scheduled = "calendar.scheduled";

    }
}

