<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/20/2021
 * Time: 11:37 AM
 */

class ReportAction
{
    public function amount_collector($items){
        $amount = 0;
        foreach ($items as $item){
            $amount += $item['amount'];
        }

        return $amount;
    }

    function make_peity_visitor_data($rows_data){
        $array_instance = new ArrayAction();
        $debugger = new Debugger();
        $debugger->data = array();
        $debugger->add_property('total',0);
        $dates = array();
        foreach ($rows_data as $item){
            $dates[] = $item['date'];
        }
        $dates = array_unique($dates);
        $order_data = array();
        $total = 0;
        foreach ($dates as $date){
            $filter_by_date = $array_instance->query_in_array($rows_data,array(
                "date" => $date
            ),true);
            $line_total = $this->amount_collector($filter_by_date);
            $order_data[] = $line_total;
            $total += $line_total;
        }

        if ($rows_data){
            $debugger->add_property('total',$total);
            $debugger->data = join(",",$order_data);
        }

        $debugger->status = 1;

        return $debugger;
    }
}