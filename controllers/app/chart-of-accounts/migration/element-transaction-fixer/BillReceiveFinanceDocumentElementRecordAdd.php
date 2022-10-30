<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/18/2022
 * Time: 8:57 AM
 */

class BillReceiveFinanceDocumentElementRecordAdd
{
    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }

    public function execute(){
        $debugger = new Debugger();
        $file_execution_status_instance = new FileExecutionStatus($this->assistant->crud->connection);
        try{
            $document_element_transaction_instance = new DocumentElementTransaction($this->assistant->crud->connection);

            $transfer_receive_items = $this->assistant->crud->retriever("bill_receive_items",
                "bill_receive_items.*,documents.branch_id,documents.type_option,items.name as item_name,documents.time",
                "left join documents on documents.document_id = bill_receive_items.document_id 
                left join branch_items on branch_items.branch_item_id = bill_receive_items.branch_item_id 
                left join items on items.item_id = branch_items.item_id 
                ",array(),true);


            foreach ($transfer_receive_items as $item){
                /// check branch and branch_item_id matched transaction
                $transaction_exist = $this->assistant->crud->retriever("document_element_transactions",
                    "*",
                    "where document_id = :document_id and service_id = :service_id and document_element_id = :document_element_id limit 1",array(
                        ":document_id" => $item['document_id'],
                        ":service_id" => $item['branch_item_id'],
                        ":document_element_id" => 39,
                    ));

                /// delete element id 39 records which service id blank
                $this->assistant->crud->deleter("document_element_transactions",
                    "where document_id = :document_id and service_id = :service_id and document_element_id = :document_element_id ",array(
                        ":document_id" => $item['document_id'],
                        ":service_id" => "",
                        ":document_element_id" => 39,
                    ));



                if (!$transaction_exist){
                    $document_element_transaction_instance->amount = $item['line_total'];
                    $document_element_transaction_instance->branch_id = $item['branch_id'];
                    $document_element_transaction_instance->document_id = $item['document_id'];
                    $document_element_transaction_instance->document_type_option_id = $item['type_option'];
                    $document_element_transaction_instance->secondary_alternate_account_id = 0;
                    $document_element_transaction_instance->description = "Transfer receive item ".$item['item_name'];
                    $document_element_transaction_instance->time = $item['time'];
                    $document_element_transaction_instance->service_id = $item['branch_item_id'];
                    $document_element_transaction_instance->business_category_type = "finance";
                    $document_element_transaction_instance->document_element_id = 39;
                    $document_element_transaction_instance->create();
                }
                else{
                    $this->assistant->crud->modifier("document_element_transactions","where id = :id",array(
                        "updates" => array(
                            "description" => "Transfer receive item ".$item['item_name'],
                            "service_id" => $item['branch_item_id'],
                        ),
                        "condition_data" => array(
                            ":id" => $transaction_exist['id']

                        )
                    ));
                }

            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message('Transfer receive financial element record');

            //// if file execution done then create status for confirmation
            $file_execution_status_instance->type = "bill_receive_finance_document_element_add";
            $file_execution_status_instance->time =  $this->assistant->time->current_time_stamp();
            $file_execution_status_instance->response =  json_encode($debugger->conclusion());
            $file_execution_status_instance->create();
        }

        return $debugger;
    }

}