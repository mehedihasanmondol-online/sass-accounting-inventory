<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/30/2022
 * Time: 7:48 AM
 */

class CalendarEvent
{

    public $actionable_event_types = array("holiday","leave_application","tour_application","training_application","rest_date");

    public $event_types = array(
        array(
            "name" => "Day off",
            "label" => "holiday",
            "color" => "#b3676a",
            "calendar" => 1,
            "short_name" => "H"
        ),
        array(
            "name" => "Rest date",
            "label" => "rest_date",
            "color" => "#b3136a",
            "calendar" => 0,
            "short_name" => "R"
        ),

        array(
            "name" => "Leave",
            "label" => "leave_application",
            "color" => "#ffcc66",
            "calendar" => 0,
            "short_name" => "Le"
        ),
        array(
            "name" => "Training",
            "label" => "training_application",
            "color" => "#006666",
            "calendar" => 0,
            "short_name" => "T"
        ),
        array(
            "name" => "Tour",
            "label" => "tour_application",
            "color" => "#006666",
            "calendar" => 0,
            "short_name" => "TR"
        ),

        array(
            "name" => "Present",
            "label" => "present",
            "color" => "#339966",
            "calendar" => 0,
            "short_name" => "P"
        ),
        array(
            "name" => "Absent",
            "label" => "absent",
            "color" => "#990000",
            "calendar" => 0,
            "short_name" => "A"
        ),
        array(
            "name" => "Exit",
            "label" => "exit",
            "color" => "#990000",
            "calendar" => 0,
            "short_name" => "E"
        ),

        array(
            "name" => "Late",
            "label" => "late",
            "color" => "#3399ff",
            "calendar" => 0,
            "short_name" => "L"
        ),
        array(
            "name" => "Early",
            "label" => "early",
            "color" => "#0033cc",
            "calendar" => 0,
            "short_name" => "E"
        ),
        array(
            "name" => "Late and Early",
            "label" => "late_and_early",
            "color" => "#0044cc",
            "calendar" => 0,
            "short_name" => "LE"
        ),

        array(
            "name" => "Break start",
            "label" => "break_start",
            "color" => "#1144bb",
            "calendar" => 0,
            "short_name" => "BS"
        ),
        array(
            "name" => "Break end",
            "label" => "break_end",
            "color" => "#2211bb",
            "calendar" => 0,
            "short_name" => "BE"
        ),

    );

    function event_info($type){
        return (new ArrayAction())->query_in_array($this->event_types,array(
            "label" => $type
        ),false);

    }

    function key_value_pairs(){
        $result = array();
        foreach ($this->event_types as $event_type){
            $result[$event_type['label']] = $event_type;
        }
        return $result;


    }

}