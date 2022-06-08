<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/18/2022
 * Time: 8:57 AM
 */

class TransactionUpdateByNewFields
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
            $document_instance = new Document($this->assistant->crud->connection);

            $last_sl = 0;

            while (true) {
                $continue = 1;
                new MysqlTransaction(function ($transaction) use (&$debugger, &$last_sl, &$continue,$id_information_instance,$document_instance) {

                    $offset = $last_sl;

                    $element_transaction = $this->assistant->crud->retriever("document_element_transactions",
                        "document_id,source,advance_source,id",
                        "where id > :last_id limit 1",array(
                            ":last_id" => $offset,
                        ));


                    if (!$element_transaction) {
                        $continue = 0;
                    } else {
                        $last_sl = $element_transaction['id'];
                    }

                    if ($element_transaction){
                        $document_instance->update_properties($element_transaction['document_id']);
                        if ($document_instance->assigned){
                            $service_id = $element_transaction['advance_source'];
                            if ($id_information_instance->id_type_name($element_transaction['source']) == 'branch_item'){
                                $service_id = $element_transaction['source'];
                            }

                            $this->assistant->crud->modifier("document_element_transactions",
                                "where id = :id",array(
                                    "updates" => array(
                                        "user_id" => $document_instance->receiver_id,
                                        "service_id" => $service_id,
                                    ),
                                    "condition_data" => array(
                                        ":id" => $element_transaction['id']
                                    )
                                ));
                        }

                    }

                    if (!$debugger->issue_found()){
                        $transaction->status = 1;
                    }

                }, function ($transaction) use (&$debugger) { /// on error call back
                    $debugger->add_error($transaction->error);
                }, $this->assistant->crud->connection);

                if ($debugger->issue_found()) {
                    $continue = 0;
                }

                if (!$continue) {
                    break;
                }
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message('Transaction update by new fields');

            //// if file execution done then create status for confirmation
            $file_execution_status_instance->type = "transaction_update_by_new_fields";
            $file_execution_status_instance->time =  $this->assistant->time->current_time_stamp();
            $file_execution_status_instance->response =  json_encode($debugger->conclusion());
            $file_execution_status_instance->create();
        }

        return $debugger;
    }

}