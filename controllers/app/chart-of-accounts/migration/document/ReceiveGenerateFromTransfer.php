<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/18/2022
 * Time: 8:57 AM
 */

class ReceiveGenerateFromTransfer
{
    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }

    public function clear_receive_data(){
        $truncate_tables = array();
        $clear_tables = array("bill_receives","bill_receive_items"
        );
        foreach ($clear_tables as $table_name){
            $truncate_tables[] = "TRUNCATE `".$table_name."`";
        }
        $truncate_sql = join(";",$truncate_tables);

        $this->assistant->crud->connection->exec($truncate_sql);

    }

    public function execute(){
        $debugger_instance = new Debugger();
        $file_execution_status_instance = new FileExecutionStatus($this->assistant->crud->connection);

        try{

            $this->clear_receive_data();
            $last_id = 0;
            $loop_off = 0;

            while (true){
                new MysqlTransaction(function ($transaction) use(&$debugger_instance,&$last_id,&$loop_off){

                    $this->assistant->crud->connection = $transaction->connection;


                    $id_information_instance = new IdInformation();

                    $last_transfer = $this->assistant->crud->retriever("bill_transfers","*","where id > :last_id",array(
                        ":last_id" => $last_id
                    ));



                    if ($last_transfer){

                        $document_instance = new Document($this->assistant->crud->connection);
                        $document_instance->update_properties($last_transfer['receive_document_id']);

                        $last_id = $last_transfer['id'];
                        $transfer_items = $this->assistant->crud->retriever("bill_transfer_items","*","where document_id = :document_id",array(
                            ":document_id" => $last_transfer['document_id']
                        ),true);

                        $this->assistant->crud->modifier("bill_transfers","where id = :id",array(
                            "updates" => array(
                                "confirmation" => 1,
                                "delivery_status" => 1
                            ),
                            "condition_data" => array(
                                ":id" => $last_transfer['id']
                            )
                        ));

                        $this->assistant->crud->creator("bill_receives",array(
                            "document_id" => $last_transfer['receive_document_id'],
                            "grand_total" => $last_transfer['grand_total'],
                            "actual_total_price" => $last_transfer['actual_total_price'],
                            "total_labor_cost" => $last_transfer['total_labor_cost'],
                            "total_transport_cost" => $last_transfer['total_transport_cost'],
                            "net_payable_amount" => $last_transfer['net_payable_amount'],
                            "issue_date" => $last_transfer['issue_date'],
                            "note" => $last_transfer['note'],
                            "memo_number" => $last_transfer['memo_number'],
                            "transfer_document_id" => $last_transfer['document_id'],
                            "receive_date" => $last_transfer['issue_date'],
                        ));

                        foreach ($transfer_items as $item){
                            $this->assistant->crud->modifier("bill_transfer_items","where id = :id",array(
                                "updates" => array(
                                    "delivered_quantity" => $item['flat_quantity']
                                ),
                                "condition_data" => array(
                                    ":id" => $item['id']
                                )
                            ));


                            $get_branch_item = $this->assistant->crud->retriever("branch_items",
                                "branch_id,branch_item_id,id",
                                "where branch_id = :branch_id and item_id = :item_id limit 1",array(
                                    ":branch_id" => $document_instance->branch_id,
                                    ":item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($item['branch_item_id'],"option")),
                                ));

                            if (!$get_branch_item){
                                throw new Exception("Branch item undefined");
                            }

                            $this->assistant->crud->creator("bill_receive_items",array(
                                "document_id" => $last_transfer['receive_document_id'],
                                "branch_item_id" => $get_branch_item['branch_item_id'] ?? $item['branch_item_id'],
                                "unit_id" => $item['unit_id'],
                                "branch_item_size_id" => $item['branch_item_size_id'],
                                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
                                "combined_stock_id" => $item['combined_stock_id'],
                                "quantity" => $item['quantity'],
                                "flat_quantity" => $item['flat_quantity'],
                                "rate" => $item['rate'],
                                "line_total" => $item['line_total'],
                                "grand_line_total" => $item['grand_line_total'],
                                "rate_per_unit" => $item['rate_per_unit'],
                                "delivered_quantity" => $item['flat_quantity'],

                            ));

                        }
                    }
                    else{
                        $loop_off = 1;
                    }

                    if (!$debugger_instance->issue_found()){
                        $transaction->status = 1;

                    }

                },function ($transaction) use(&$debugger_instance){/// on error call back
                    $debugger_instance->add_error($transaction->error);
                },$this->assistant->crud->connection);

                if ($loop_off){
                    break;
                }

                if ($debugger_instance->issue_found()){
                    break;
                }
            }

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }


        if (!$debugger_instance->issue_found()){
            $debugger_instance->status = 1;
            $debugger_instance->add_message('Receive generate from transfer');

            //// if file execution done then create status for confirmation
            $file_execution_status_instance->type = "receive_generate_from_transfer";
            $file_execution_status_instance->time =  $this->assistant->time->current_time_stamp();
            $file_execution_status_instance->response =  json_encode($debugger_instance->conclusion());
            $file_execution_status_instance->create();
        }

        return $debugger_instance;
    }

}