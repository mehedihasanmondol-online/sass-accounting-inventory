<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/18/2022
 * Time: 8:57 AM
 */

class DocumentTablesUnmatchedBranchItemWithBranchMatch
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
            $document_element_transaction_instance = new DocumentElementTransaction($this->assistant->crud->connection);

            $tables = array("bill_damage_out_items",
                "bill_draft_purchase_items",
                "bill_purchase_items",
                "bill_purchase_return_items",
                "bill_transfer_items",
                "invoice_delivery_challan_items",
                "invoice_delivery_change_in_items",
                "invoice_delivery_change_out_items",
                "invoice_draft_sale_items",
                "invoice_sale_items",
                "invoice_sale_return_items",
                "invoice_undelivered_cancel_items");
            foreach ($tables as $table){
                $last_sl = 0;
                echo $table." start \n";

                while (true) {
                    $continue = 1;
                    new MysqlTransaction(function ($transaction) use (&$debugger, &$last_sl, &$continue,$id_information_instance,$table) {

                        $offset = $last_sl;

                        $document_item_entry = $this->assistant->crud->retriever($table,
                            "$table.document_id,$table.branch_item_id,documents.branch_id,$table.id",
                            "left join documents on documents.document_id = $table.document_id 
                            where $table.id > :last_id limit 1",array(
                                ":last_id" => $offset
                            ));


                        if (!$document_item_entry) {
                            $continue = 0;
                        } else {
                            $last_sl = $document_item_entry['id'];
                        }

                        if ($document_item_entry){
                            /// check branch and branch_item_id matched transaction
                            $branch_item_exist = $this->assistant->crud->retriever("branch_items",
                                "branch_id,branch_item_id,id",
                                "where branch_id = :branch_id and branch_item_id = :branch_item_id limit 1",array(
                                    ":branch_id" => $document_item_entry['branch_id'],
                                    ":branch_item_id" => $document_item_entry['branch_item_id'],

                                ));

                            if (!$branch_item_exist){
                                $get_branch_item = $this->assistant->crud->retriever("branch_items",
                                    "branch_id,branch_item_id,id",
                                    "where branch_id = :branch_id and item_id = :item_id limit 1",array(
                                        ":branch_id" => $document_item_entry['branch_id'],
                                        ":item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($document_item_entry['branch_item_id'],"option")),

                                    ));

                                if ($get_branch_item){
                                    $this->assistant->crud->modifier($table,
                                        "where id = :id",array(
                                            "updates" => array(
                                                "branch_item_id" => $get_branch_item['branch_item_id']
                                            ),
                                            "condition_data" => array(
                                                ":id" => $document_item_entry['id']
                                            )
                                        ));
                                }
                                else{
                                    $debugger->add_error("Branch item not assign of item id ".$id_information_instance->number_to_id($id_information_instance->id_info($document_item_entry['source'],"option"))." And $table id ".$document_item_entry['id']);
                                }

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
                echo $table." finish \n";
            }


        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message('Unmatched Branch item fix for document table');

            //// if file execution done then create status for confirmation
            $file_execution_status_instance->type = "unmatched_branch_item_fix_for_document_table";
            $file_execution_status_instance->time =  $this->assistant->time->current_time_stamp();
            $file_execution_status_instance->response =  json_encode($debugger->conclusion());
            $file_execution_status_instance->create();
        }

        return $debugger;
    }

}