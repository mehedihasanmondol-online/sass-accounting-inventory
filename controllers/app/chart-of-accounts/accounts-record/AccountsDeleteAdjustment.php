<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/20/2021
 * Time: 8:31 AM
 */

class AccountsDeleteAdjustment extends AccountsManager
{
    public function __construct($connection = null, $document_id, $business_type_id, $branch_id=null, $document_type_option_id=null)
    {

        parent::__construct($connection, $document_id, $business_type_id, $branch_id, $document_type_option_id);
        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_properties($document_id);
        $this->branch_id = $document_instance->branch_id;
        $this->document_type_option_id = $document_instance->type_option;
    }

    public function prepare_for_reverse_adjustment(){
        $id_information = new IdInformation();
        $accounts_instance = new Accounts($this->assistant->crud->connection);
        $accounts = $accounts_instance->get_document_accounts($this->document_id,$this->business_type_id);
        $time = $this->assistant->time->current_time_stamp();
        foreach ($accounts as $index => $account){
            $accounts[$index]['amount'] = $this->assistant->number->negative_number($account['amount']);
            $accounts[$index]['time'] = $time;
            $accounts[$index]['active'] = $account['active'];
            $accounts[$index]['description'] = "Delete ".$account['description'];

            $this->account_ids[] = $account['account_id'];
            $this->sources[] = $account['source_id'];
            $this->advance_sources[] = $account['advance_source_id'];
            $this->transaction_methods[] = $account['transaction_method'];

            if ($id_information->id_type_name($account['source_id']) == "customer" or $id_information->id_type_name($account['source_id']) == "vendor"){
                $this->user_sources[] = $account['source_id'];
            }
            elseif ($id_information->id_type_name($account['source_id']) == "branch_item"){
                $this->branch_item_sources[] = $account['source_id'];
            }
        }

        $this->account_ids = array_unique($this->account_ids);
        $this->sources = array_unique($this->sources);
        $this->advance_sources = array_unique($this->advance_sources);
        $this->user_sources = array_unique($this->user_sources);
        $this->branch_item_sources = array_unique($this->branch_item_sources);
        $this->transaction_methods = array_unique($this->transaction_methods);

        $this->sources[] = "";


        $this->accounts_entries = $accounts;

    }
    public function execute(){
        $debugger = new Debugger();
        $this->prepare_for_reverse_adjustment();
        new MysqlTransaction(function ($transaction) use(&$debugger){
            $this->insert_accounts();
            $this->assign_accounts_last_updates();
            $this->change_accounts_last_updates();
            $this->insert_accounts_ending_balances();
            $this->user_and_stock_balance_update();

            /// if any exception not fire
            $transaction->status = 1;
            $debugger->status = 1;

        },function ($transaction) use(&$debugger){
            $debugger->add_error($transaction->error);
        },$this->assistant->crud->connection);

        return $debugger;
    }
}