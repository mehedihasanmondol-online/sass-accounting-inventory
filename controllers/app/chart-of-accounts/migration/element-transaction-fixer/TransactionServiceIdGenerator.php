<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 2/14/2022
 * Time: 8:34 AM
 */

class TransactionServiceIdGenerator
{

    public $assistant;

    public $limit = 200;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }

    public function execute(){
        $debugger = new Debugger();

        $document_element_transaction_instance = new DocumentElementTransaction($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();

        $file_execution_status_instance = new FileExecutionStatus($this->assistant->crud->connection);


        $start_date = $document_element_transaction_instance->get_first_entry_date();

        $end_date = $document_element_transaction_instance->get_last_entry_date();
        $ending_balance_instance = new AccountsEndingBalance($this->assistant->crud->connection);

        try{
            while(true){

                echo "Loop start \n";
                $limit = $this->limit;
                $last_sl = 0;

                while (true) {
                    $continue = 1;
                    echo "Continue date:$start_date \n ";
                    new MysqlTransaction(function ($transaction) use (&$debugger, &$last_sl, $limit, &$continue, $document_element_transaction_instance,$array_instance,$settings,$start_date) {
                        $offset = $last_sl;

                        $items = $document_element_transaction_instance->get_documents(array(
                            "date" => $start_date
                        ),$limit,$offset);
                        echo "Items found ".count($items)." \n";

                        if (!$items) {
                            $continue = 0;
                        } else {
                            $last_sl += $limit;
                        }

                        $document_ids = array();

                        foreach ($items as $item) {
                            $document_ids[] = $item['document_id'];
                        }

                        if ($document_ids){
                            foreach ($items as $item){
                                foreach (array("stock") as $type){
                                    $element_transactions = $document_element_transaction_instance->get_transactions_for_recalculate($item['document_id'],$type);
                                    foreach ($element_transactions as $element_transaction){
                                        $search_amount = $element_transaction['amount'] * $element_transaction['subjective_amount'];
                                        $finance_element_transactions = $document_element_transaction_instance->get_transactions_for_service_id_generate($item['document_id'],'finance',$search_amount,$element_transaction['description']);

                                        foreach ($finance_element_transactions as $finance_element_transaction){
                                            $this->assistant->crud->modifier("document_element_transactions",
                                                "where id = :id",array(
                                                    "updates" => array(
                                                        "service_id" => $element_transaction['service_id'],
                                                    ),
                                                    "condition_data" => array(
                                                        ":id" => $finance_element_transaction['id']
                                                    )
                                                ));
                                        }

                                    }


                                }


                            }
                            if (!$debugger->issue_found()){
                                $transaction->status = 1;
//                                echo "Mysql transaction end \n";
                            }
                            else{
//                                echo "Mysql transaction failed \n ";
                            }

                        }





                    }, function ($transaction) use (&$debugger) { /// on error call back
                        $debugger->add_error($transaction->error);
                    }, $this->assistant->crud->connection);



                    if ($debugger->issue_found()) {
                        $continue = 0;
                        return $debugger;
                    }

                    if (!$continue) {
                        break;
                    }
                }



                if ($end_date <= $start_date){
                    echo "Loop finish \n";
                    break;

                }
                else{
                    $start_date = $this->assistant->time->next_time(1,0,0,"Y-m-d",$start_date." 00:00:00");
                    echo "Loop continue \n ";
                }
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        if (!$debugger->issue_found()){
            echo "Status assign start \n ";
            $debugger->status = 1;
            $debugger->add_message('Recalculation done');

            //// if file execution done then create status for confirmation
            $file_execution_status_instance->type = "accounts_recalculation";
            $file_execution_status_instance->time =  $this->assistant->time->current_time_stamp();
            $file_execution_status_instance->response =  json_encode($debugger->conclusion());
            $file_execution_status_instance->create();
            echo "Status assign finish \n ";

        }

        return $debugger;
    }

}