<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 2/14/2022
 * Time: 8:34 AM
 */

class AccountsRecalculation
{

    public $assistant;

    public $limit = 200;
    public $last_date_record_file;
    public $based_on_record_file = true;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->last_date_record_file = PROJECT_ROOT."uploads/recalculation_last_date.txt";

    }

    public function clear_accounts_data(){
        $truncate_tables = array();
        $clear_tables = array("accounts","accounts_ending_balances","accounts_last_updates","document_base_stocks"
        );
        foreach ($clear_tables as $table_name){
            $truncate_tables[] = "TRUNCATE `".$table_name."`";
        }
        $truncate_sql = join(";",$truncate_tables);

        $this->assistant->crud->connection->exec($truncate_sql);
        //// branch items,branch_item_sizes,customer,vendors balance empty
        $this->assistant->crud->modifier("branch_items","stock = :stock",array(
            ":stock" => 0
        ));
        $this->assistant->crud->modifier("branch_item_sizes","stock = :stock",array(
            ":stock" => 0
        ));
        $this->assistant->crud->modifier("branch_item_inventory_types","stock = :stock",array(
            ":stock" => 0
        ));


        $this->assistant->crud->modifier("customers","balance = :balance",array(
            ":balance" => 0
        ));
        $this->assistant->crud->modifier("vendors","balance = :balance",array(
            ":balance" => 0
        ));
        $this->assistant->crud->deleter("document_element_transactions","where description like :keyword",array(
            ":keyword" => "cost of goods sold%"
        ));
    }

    public function element_transaction_bank_tag_fix(){
        $document_element_transaction_instance = new DocumentElementTransaction($this->assistant->crud->connection);
        $offset = 0;
        while (true){
            $bank_elements = $document_element_transaction_instance->unmatched_type_tag_bank_elements($offset,$this->limit);
            if (!$bank_elements){
                break;
            }
            else{
                $offset += $this->limit;
            }

            foreach ($bank_elements as $element){
                $this->assistant->crud->modifier("document_element_transactions","where id =:id ",array(
                    "updates" => array(
                        "tag" => $element['bank_type']
                    ),
                    "condition_data" => array(
                        ":id" => $element['id']
                    )
                ));
            }
        }



    }

    public function last_date_record_file_update($last_date){
        $myfile = fopen($this->last_date_record_file, "w") or die("Unable to open file!");
        fwrite($myfile,$last_date);
        fclose($myfile);
    }
    public function get_last_date_record_content(){
        $myfile = fopen($this->last_date_record_file, "r") or die("Unable to open file!");
        $content = fgets($myfile);
        fclose($myfile);

        return $content;
    }


    public function execute(){
        $debugger = new Debugger();

        $document_element_transaction_instance = new DocumentElementTransaction($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();

        $file_execution_status_instance = new FileExecutionStatus($this->assistant->crud->connection);
        $start_date = $document_element_transaction_instance->get_first_entry_date();

        $start_from_new = 0;
        global $argv;
        if (isset($argv[1])){
            parse_str($argv[1],$params);
            $start_from_new = $params['start_from_new'] ?? $start_from_new;
        }


        if (file_exists($this->last_date_record_file) and $this->based_on_record_file){
            if ($start_from_new){
                unlink($this->last_date_record_file);
            }
            else{
                $start_date = $this->get_last_date_record_content();
            }

        }
//
        $end_date = $document_element_transaction_instance->get_last_entry_date();
//        $end_date = $this->assistant->time->next_time(100,0,0,"Y-m-d",$start_date." 00:00:00");
        $ending_balance_instance = new AccountsEndingBalance($this->assistant->crud->connection);

        if ($end_date < $start_date){
            $debugger->add_message('All date execution finished');
            $debugger->status = 1;
            return $debugger;
        }

        try{
            if ($this->based_on_record_file){
                if ($start_from_new) {
                    $this->clear_accounts_data();
                    $this->element_transaction_bank_tag_fix();
                }
            }
            else{
                $this->clear_accounts_data();
                $this->element_transaction_bank_tag_fix();
            }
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

//                        $this->assistant->print_array($items);
                        echo "Items found ".count($items)." \n";

                        if (!$items) {
                            $continue = 0;
                        } else {
                            $last_sl += count($items);
                        }

                        foreach ($items as $item){
                            foreach (array("stock","finance") as $type){
//                                    echo "Business type: ".$type." running \n ";
                                $element_transactions = $document_element_transaction_instance->get_transactions_for_recalculate($item['document_id'],$type,$item['time']);
                                $business_type_id = $type == 'stock' ? $settings->stock_business_type_id : $settings->business_type_id;
                                foreach (array("positive","negative") as $operator){
                                    $executable_transactions = array();
                                    $cogs_generate_switch = true;
                                    if ($operator == "positive"){
                                        $executable_transactions = $array_instance->query_in_array($element_transactions,array(
                                            "amount" => 0
                                        ),true,">");

                                    }
                                    else{
                                        $cogs_generate_switch = false;
                                        $executable_transactions = $array_instance->query_in_array($element_transactions,array(
                                            "amount" => 0
                                        ),true,"<");

                                    }
//                                    if ($type == "stock"){
//                                        $this->assistant->print_array(array(
//                                            "business_type" => $type,
//                                            "operator" => $operator,
//                                            "transactions" => $executable_transactions
//                                        ));
//                                    }



                                    $accounts_manager = new AccountsManager($this->assistant->crud->connection,$item['document_id'],$business_type_id,$item['branch_id'],$item['document_type_option_id'],false,$item['time'],$cogs_generate_switch);
                                    foreach ($executable_transactions as $element_transaction){
                                        $accounts_manager->add_registry($element_transaction['document_element_id'],
                                            $element_transaction['user_id'],
                                            $element_transaction['service_id'],
                                            $this->assistant->number->amount($element_transaction['amount']),
                                            "".$element_transaction['description'],
                                            $element_transaction['additional_service_id'],
                                            $element_transaction['connector_id'],
                                            $element_transaction['subjective_amount'],
                                            $element_transaction['secondary_alternate_account_id'],
                                            $element_transaction['tag'],
                                            $element_transaction['expire_date'],
                                            $element_transaction['batch'],
                                            $element_transaction['warranty_serial']
                                        );
                                    }

                                    $generate = $accounts_manager->execute();
                                    if (!$generate->status){
//                                        $this->assistant->print_array($executable_transactions);
                                        $debugger->merge_issues_from_other($generate);
                                        return false;
                                    }


                                }

//                                    echo "Business type: ".$type." accounts generate done \n ";

                            }


                        }
                        if (!$debugger->issue_found()){
                            $transaction->status = 1;
//                                echo "Mysql transaction end \n";
                        }
                        else{
//                                echo "Mysql transaction failed \n ";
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

                if ($this->based_on_record_file){
                    $this->last_date_record_file_update($this->assistant->time->next_time(1,0,0,"Y-m-d",$start_date." 00:00:00"));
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