<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/20/2021
 * Time: 2:07 PM
 */

class DashboardDistributorSaleOrderItemVariation
{
    public $assistant;
    public $settings;

    public $limit = 1;
    public $distributor_id = '';
    public $sale_representative_id = '';
    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->sale_representative_id = $_REQUEST['sale_representative_id'] ?? $this->sale_representative_id;
        $this->distributor_id = $_REQUEST['distributor_id'] ?? $this->distributor_id;


    }

    public function get_report($offset=0){
        $debugger = new Debugger();
        try{
            $finish = 0;

            $card_data = (new SaleOrderItem($this->assistant->crud->connection))->dashboard_card(array(
                "distributor_id" => $this->distributor_id,
                "sale_representative_id" => $this->sale_representative_id,
            ),$this->limit,$offset);

            if (!$card_data['total']){
                $finish = 1;
            }
            $offset += $this->limit;
            $debugger->data = $card_data;
            if (($card_data['total'] ?? 0)){
                $debugger->status = 1;
            }

            $debugger->add_property('offset',$offset);
            $debugger->add_property('finish',$finish);


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $debugger->status = 1;

        return $debugger;
    }
}