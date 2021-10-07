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
        $this->document_base_stock_update_instance->branch_id = $this->branch_id;
    }

    public function prepare_for_reverse_adjustment(){
        $id_information = new IdInformation();
        $accounts_instance = new Accounts($this->assistant->crud->connection);
        $accounts = $accounts_instance->get_document_accounts($this->document_id,$this->business_type_id);
        $time = $this->assistant->time->current_time_stamp();


        /// document base stock action perform also need this place for optimization
        $accounts_mask_instance = new AccountsMask($this->assistant->crud->connection);
        $get_mask_list = $accounts_mask_instance->get_accounts_mask_list($this->business_type_id);
        $stock_account = $accounts_mask_instance->get_mask_account_id("stock",$get_mask_list);
        $document_base_stock_instance =  new DocumentBaseStock($this->assistant->crud->connection);

        $reverse_transaction = array(
            "debit" => "credit",
            "credit" => "debit"
        );
        foreach ($accounts as $index => $account){
            $accounts[$index]['transaction_type'] = $reverse_transaction[$account['transaction_type']];
            $accounts[$index]['time'] = $time;
            $accounts[$index]['active'] = $account['active'];
            $accounts[$index]['description'] = "Delete ".$account['description'];
            $account['transaction_type'] = $reverse_transaction[$account['transaction_type']];

            $this->account_ids[] = $account['account_id'];
            $this->sources[] = $account['source_id'];
            $this->advance_sources[] = $account['advance_source_id'];
            $this->transaction_methods[] = $account['transaction_method'];
            $this->document_element_ids[] = $account['document_element_id'];

            if ($id_information->id_type_name($account['source_id']) == "customer" or $id_information->id_type_name($account['source_id']) == "vendor"){
                $this->user_sources[] = $account['source_id'];
            }
            elseif ($id_information->id_type_name($account['source_id']) == "branch_item"){
                $this->branch_item_sources[] = $account['source_id'];
            }

            ///document base stock adjustment
            if ($account['source_id']){
                if ($id_information->id_type_name($account['source_id']) == 'branch_item' and $account['account_id'] == $stock_account and $account['transaction_type'] == 'debit'){
                    $document_base_stock_instance->branch_item_id = $account['source_id'];
                    $document_base_stock_instance->rate = $account['subjective_amount'];
                    $document_base_stock_instance->stock = $account['amount'];
                    $document_base_stock_instance->document_id = $this->document_id;
                    $document_base_stock_instance->branch_id = $this->branch_id;
                    $document_base_stock_instance->active = 1;
                    $document_base_stock_instance->create();
                }

                elseif ($id_information->id_type_name($account['source_id']) == 'branch_item' and $account['account_id'] == $stock_account and $account['transaction_type'] == 'credit'){
                    $this->document_base_stock_update_instance->add_item_requirement($account['source_id'],$account['amount']);
                }


            }

        }

        $this->account_ids = array_unique($this->account_ids);
        $this->document_element_ids = array_unique($this->document_element_ids);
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
            if ($this->account_ids){
                $this->insert_accounts();
                $this->cogs_document_base_stock_adjustment();
                $this->assign_accounts_last_updates();
                $this->change_accounts_last_updates();
                $this->insert_accounts_ending_balances();
                $this->user_and_stock_balance_update();

                $cogs_result = $this->cogs_accounts_entry();
                if (!$cogs_result->status){
                    $debugger->merge_issues_from_other($cogs_result);
                }
            }

            if (!$debugger->issue_found()){
                /// if any exception not fire
                $transaction->status = 1;
                $debugger->status = 1;
            }

        },function ($transaction) use(&$debugger){
            $debugger->add_error($transaction->error);
            $debugger->status = 0;
        },$this->assistant->crud->connection);

        return $debugger;
    }
}