<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/18/2022
 * Time: 8:57 AM
 */

class DocumentTablesAdditionalStockIdValueFix
{
    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }

    public function execute(){
        $debugger = new Debugger();
        $file_execution_status_instance = new FileExecutionStatus($this->assistant->crud->connection);
        $id_information_instance = new IdInformation();
        try{
            $tables = array("bill_damage_out_items",
                "bill_draft_purchase_items",
                "bill_purchase_items",
                "bill_purchase_return_items",
                "bill_receive_items",
                "bill_transfer_items",
                "invoice_delivery_challan_items",
                "invoice_delivery_change_in_items",
                "invoice_delivery_change_out_items",
                "invoice_draft_sale_items",
                "invoice_sale_items",
                "invoice_sale_order_items",
                "invoice_sale_return_items",
                "invoice_undelivered_cancel_items");

            foreach ($tables as $table){
                echo $table." start \n";

                new MysqlTransaction(function ($transaction) use (&$debugger,$id_information_instance,$table) {

                    $this->assistant->crud->modifier($table,
                        "",array(
                            "updates" => array(
                                "branch_item_size_id" => '',
                                "branch_item_inventory_type_id" => '',
                                "combined_stock_id" => '',
                            ),
                            "condition_data" => array()
                        ));

                    if (!$debugger->issue_found()){
                        $transaction->status = 1;
                    }

                }, function ($transaction) use (&$debugger) { /// on error call back
                    $debugger->add_error($transaction->error);
                }, $this->assistant->crud->connection);


                echo $table." finish \n";
            }


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message('Document tables additional stock value fix');

            //// if file execution done then create status for confirmation
            $file_execution_status_instance->type = "document_table_additional_value_fix";
            $file_execution_status_instance->time =  $this->assistant->time->current_time_stamp();
            $file_execution_status_instance->response =  json_encode($debugger->conclusion());
            $file_execution_status_instance->create();
        }

        return $debugger;
    }

}