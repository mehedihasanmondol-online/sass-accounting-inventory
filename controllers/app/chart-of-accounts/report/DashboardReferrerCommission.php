<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/20/2021
 * Time: 2:07 PM
 */

class DashboardReferrerCommission
{
    public $assistant;

    public $limit = 1;
    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_report($offset=0){
        $debugger = new Debugger();
        try{
            $finish = 0;

            $card_data = (new ReceiptExpenseOfRecharge($this->assistant->crud->connection))->dashboard_card(array(

            ),$this->limit,$offset);

            if (!$card_data['total']){
                $finish = 1;
            }
            $offset += $this->limit;
            $debugger->data = $card_data;


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $debugger->add_property('offset',$offset);
        $debugger->add_property('finish',$finish);

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }


        return $debugger;
    }
}