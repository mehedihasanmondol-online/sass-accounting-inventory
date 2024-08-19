<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 2:32 PM
 */

class Time
{
    function date_difference($start_date,$end_date,$format="Minute %i : Seconds %s"){
        $start_date = new DateTime($start_date);
        $end_date = new DateTime($end_date);
        $day_difference = $end_date->diff($start_date)->format($format);
        return $day_difference;
    }
    function next_recurring_date($start_date,$current_date,$days_of_period){
        $day_difference = $this->date_difference($start_date,$current_date);
        $range = ceil($day_difference / $days_of_period);
        if (!$range){
            $range = 1;
        }
        $start_date = $start_date." "."00:00:00";
        $next_date = "0000-00-00";
        for ($i = 1; $i <= $range; $i++){
            $next_date = $this->next_time($days_of_period,0,0,"Y-m-d",$start_date);
            $start_date = $next_date." "."00:00:00";
        }
        return $next_date;
    }
    function current_time_stamp(){
        return date("Y-m-d H:i:s");
    }
    function am_pm_time_format($time){
        $result = 0;
        $explode = explode(" ",$time);
        if (count($explode) == 2){
            $result = $time;
        }
        else{
            $default_format = date("Y-m-d ".$time.":00");
            $result = $this->text_date_time("h:i A",$default_format);
        }
        return  $result;
    }
    function first_date_of_date($date){
        $d = new DateTime($date);
        $d->modify('first day of this month');
        return $d->format('Y-m-d');
    }
    function last_date_of_date($date){
        $d = new DateTime($date);
        $d->modify('last day of this month');
        return $d->format('Y-m-d');
    }
    function next_time($day=0,$hour=0,$minute=0,$format="Y-m-d H:i:s",$timestamp=null,$second=0){
        if ($timestamp){
            $explode = explode(" ",$timestamp);
            $date = $explode[0];
            $time = $explode[1];
            $explode_date = explode("-",$date);
            $year = $explode_date[0];
            $month = $explode_date[1];
            $day = $explode_date[2] + $day;
            $explode_time = explode(":",$time);
            $hour = $explode_time[0] + $hour;
            $minute = $explode_time[1] + $minute;
            $second = $explode_time[2] + $second;
            $next_time = date($format,mktime($hour,$minute,$second,$month,$day,$year));
            return $next_time;
        }


        $next_time=date($format,strtotime("+$day days  $hour hours $minute minutes $second seconds "));
        return $next_time;
    }
    function due_date($issue_date,$due_day){
        $iss_date=explode("-",$issue_date);
        $d=$iss_date[2];
        $m=$iss_date[1];
        $y=$iss_date[0];
        $time=mktime(0,0,0,$m,$d,$y);
        $due_date=date("Y-m-d",strtotime("+$due_day days",$time));
        return $due_date;
    }
    function text_date_time($format="",$date_time=""){
        if (!$date_time){
            $date_time = date("Y-m-d H:i:s");
        }
        if (!$format){
            $format = "j M, Y g:i A";
        }
        return date($format, strtotime($date_time));
    }
    function age_calculator($birth_date,$year=true,$month=true,$day=true){
        $age = $this->date_difference($birth_date,date("Y-m-d"),"%y,%m,%d");
        $age_data = array();
        $age_parts = explode(",",$age);
        if ($age_parts[0]){
            if ($year){
                $age_data[] = $age_parts[0]." Year ";
            }

        }
        if ($age_parts[1]){
            if ($month){
                $age_data[] = $age_parts[1]." Month";
            }

        }
        if ($age_parts[2]){
            if ($day){
                $age_data[] = $age_parts[2]." Day ";
            }

        }
        return  join(" ",$age_data);
    }
    function time_elapsed_string($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $diff->w = floor($diff->d / 7);
        $diff->d -= $diff->w * 7;

        $string = array(
            'y' => 'year',
            'm' => 'month',
            'w' => 'week',
            'd' => 'day',
            'h' => 'hour',
            'i' => 'minute',
            's' => 'second',
        );
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }

        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }

    function time_convert_by_zone($time, $tz = 'UTC')
    {
        // create a $dt object with the default timezone
        $dt = new DateTime($time, new DateTimeZone(date_default_timezone_get()));

        // change the timezone of the object without changing it's time
        $dt->setTimezone(new DateTimeZone($tz));

        // format the datetime
        return $dt->format('Y-m-d H:i:s');
    }

    function days_remain($future_date)
    {
        $date1 = new DateTime(date("Y-m-d"));  //current date or any date
        $date2 = new DateTime($future_date);   //Future date
        $diff = $date2->diff($date1)->format("%a");  //find difference
        return intval($diff);   //rounding days
    }

    function get_current_years_weeks_data(){
        $weeks = array();

        $currentYear = date('Y'); // Get the current year
   
        $startDate = new DateTime($this->getFirstSundayOfYear($currentYear)); // Start from the beginning of the year
        $endDate = new DateTime($this->getLastSaturdayOfYear($currentYear)); // End at the last day of the year



        $weekNumber = 1;

        while ($startDate <= $endDate) {
            // Calculate the end of the week
            $endOfWeek = clone $startDate;
            $endOfWeek->modify('+6 days');

            $weeks[] = array(
                "start_date" => $startDate->format('Y-m-d'),
                "end_date" => $endOfWeek->format('Y-m-d'),
                "week_number" => $weekNumber,
            );
            // Move to the next week
            $startDate->modify('+1 week');
            $weekNumber++;
        }
        return $weeks;
    }

    function getFirstSundayOfYear($year) {
        // Start from January 1st of the given year
        $date = strtotime("$year-01-01");
    
        // Check if January 1st is a Sunday
        if (date('w', $date) == 0) {
            return date("Y-m-d",$date);
        }
    
        // If not, find the previous Sunday by subtracting the day of the week from the date
        $daysToSubtract = date('w', $date);
        $firstSunday = strtotime("-$daysToSubtract days", $date);
    
        // Check if the first Sunday falls in the previous year
        if (date('Y', $firstSunday) < $year) {
            return date("Y-m-d",$firstSunday);
        }
    
        // Otherwise, return the calculated Sunday
        return date("Y-m-d",$firstSunday);
    }

    function getLastSaturdayOfYear($year) {
        // Start from December 31st of the given year
        $date = strtotime("$year-12-31");
    
        // Check if December 31st is a Saturday
        if (date('w', $date) == 6) {
            return date("Y-m-d",$date);
        }
    
        // If not, find the previous Saturday by subtracting days from the date
        $daysToSubtract = (date('w', $date) + 1) % 7; // Calculate days to last Saturday
        $lastSaturday = strtotime("-$daysToSubtract days", $date);
    
        // Check if the last Saturday falls in the next year
        if (date('Y', $lastSaturday) > $year) {
            return date("Y-m-d",$lastSaturday);
        }
    
        // Otherwise, return the calculated Saturday
        return date("Y-m-d",$lastSaturday);
    }

    
    function hour_difference($in_time,$out_time){
        $total_hours = 0;
        $total_minutes = 0;
        if ($in_time and $out_time and $in_time != $out_time){
            $hours = $this->date_difference($in_time,$out_time,"%H");
            $minutes = $this->date_difference($in_time,$out_time,"%i");


            if ($hours){
                $total_hours += $hours;
            }

            if ($minutes){
                $total_minutes += $minutes;
            }

        }

        if((new NumberAction())->is_divisional($total_minutes,60)){
//            $total_hours += floor($total_minutes / 60);
            $total_hours += $total_minutes > 0 ? floor($total_minutes / 60) : ceil($total_minutes / 60);

            $total_minutes = $total_minutes % 60;
            $total_hours = (new NumberAction())->make_double_digit_number($total_hours).":".(new NumberAction())->make_double_digit_number($total_minutes);
        }
        return $total_hours;
    }

    function minute_difference($in_time,$out_time){

        $total_minutes = 0;
        if ($in_time and $out_time and $in_time != $out_time){
            $datetime1 = new DateTime($in_time);
            $datetime2 = new DateTime($out_time);

            $interval = $datetime1->diff($datetime2);
            $total_minutes = ($interval->days * 24 * 60) + ($interval->h * 60) + $interval->i;
        }

        return $total_minutes;
    }




    function hours_calculator($hours){

        $total_hours = 0;
        $total_minutes = 0;
        foreach ($hours as $hour){
            $total_hours += explode(":",$hour)[0];
            $total_minutes += explode(":",$hour)[1];
        }

        if((new NumberAction())->is_divisional($total_minutes,60)){
            $total_hours += $total_minutes > 0 ? floor($total_minutes / 60) : ceil($total_minutes / 60);
            $total_minutes = $total_minutes % 60;

            $total_hours = (new NumberAction())->make_double_digit_number($total_hours).":".(new NumberAction())->make_double_digit_number($total_minutes);

        }
        return $total_hours;
    }

    function hours_subtraction($hour1,$hour2){
        // Convert decimal hours to hours and minutes

        $h1_minutes = (explode(":",$hour1)[1]) + (explode(":",$hour1)[0] * 60);
        $h2_minutes = (explode(":",$hour2)[1]) + (explode(":",$hour2)[0] * 60);

        // Convert decimal hours to hours and minutes
        $net_minutes = $h1_minutes - $h2_minutes;
        $total_hours = 0;

        if ((new NumberAction())->is_divisional($net_minutes,60)){
//            $total_hours = floor($net_minutes / 60);
            $total_hours += $net_minutes > 0 ? floor($net_minutes / 60) : ceil($net_minutes / 60);

            $total_minutes = $net_minutes % 60;

            $total_hours = (new NumberAction())->make_double_digit_number($total_hours).":".(new NumberAction())->make_double_digit_number($total_minutes);

        }

        return $total_hours;




    }

    function time_to_decimal($time){
        // Explode the time string into hours and minutes
        list($hours, $minutes) = explode(':', $time);
        // Convert to decimal hours
        return (new NumberAction())->amount($hours + ($minutes / 60));

    }

    function decimal_to_time($decimalHours){
        // Input: Decimal number of hours
//        $decimalHours = 3.50;

        // Convert decimal hours to HH:MM format
        $hours = floor($decimalHours);
        $minutes = round(($decimalHours - $hours) * 60);
        return (new NumberAction())->make_double_digit_number($hours).":".(new NumberAction())->make_double_digit_number($minutes);

    }









}