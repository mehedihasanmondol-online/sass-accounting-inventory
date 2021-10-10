<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 6:14 PM
 */

class AccountsEndingBalance
{
    public $model;
    public $assistant;

    use \App\AccountsEndingBalance\Model\AccountsEndingBalanceTrait;

    public $assigned = 0;
    public function __construct($connection=null)
    {
        $this->model = new App\AccountsEndingBalance\Model\AccountsEndingBalance();
        $this->assistant = new CommonAssistant($connection);
    }
    public function update_properties($branch_id,$source_id,$account_id,$transaction_method,$date){

        $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceView());
        $sql = "
        where accounts_ending_balances.branch_id = :branch_id and accounts_ending_balances.source_id = :source_id and 
        accounts_ending_balances.account_id = :account_id and accounts_ending_balances.transaction_method = :transaction_method and 
        date(accounts_ending_balances.time) = :date ";
        $result = $this->assistant->crud->retriever("accounts_ending_balances",$columns,$sql,array(
            ":branch_id" => $branch_id,
            ":source_id" => $source_id,
            ":account_id" => $account_id,
            ":transaction_method" => $transaction_method,
            ":date" => $date,
        ));


        foreach ($result as $key => $value){
            $this->$key = $value;
        }


        if ($result){
            $this->assigned = 1;

        }
        else{
            $this->assigned = 0;
            $this->branch_id = $branch_id;
            $this->source_id = $source_id;
            $this->account_id = $account_id;
            $this->transaction_method = $transaction_method;
        }


        return true;
    }
    public function get_first_entry_date(){
        $result = $this->assistant->crud->retriever("accounts_ending_balances","date(time) as date","limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $result = $this->assistant->crud->retriever("accounts_ending_balances","date(time) as date","order by time desc limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_ending_balances($account_ids,$branch_ids,$source_ids,$transaction_method,$date){
        $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceView());
        $sql = "
            
            where accounts_ending_balances.id > :initial
            ";
        $sql_data = array(
            ":initial" => 0,
        );

        if ($account_ids){
            $join_account_ids = $this->assistant->crud->sql_in_maker($account_ids);
            $sql .= " and accounts_ending_balances.account_id in ($join_account_ids) ";
        }

        if ($branch_ids){
            $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
            $sql .= " and accounts_ending_balances.branch_id in ($join_branch_ids) ";
        }

        if ($source_ids){
            $join_source_ids = $this->assistant->crud->sql_in_maker($source_ids);
            $sql .= " and accounts_ending_balances.source_id in ($join_source_ids) ";
        }

        if ($transaction_method){
            $sql .= " and accounts_ending_balances.transaction_method = :transaction_method ";
            $sql_data[':transaction_method'] = $transaction_method;
        }

        if ($date){
            $sql .= ' and DATE(accounts_ending_balances.time) = :date ';
            $sql_data[':date'] = $date;
        }
        else{
            throw new Exception("Date empty");
        }

        return $this->assistant->crud->retriever("accounts_ending_balances",$columns,$sql,$sql_data,true);
    }

    public function create(){
        //save accounts ending balances
        $this->assistant->crud->creator("accounts_ending_balances",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
        return true;
    }
    public function update(){
        return $this->assistant->crud->modifier("accounts_ending_balances","where id = :id",array(
            "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
            "condition_data" => array(
                ":id" => $this->id
            )
        ));
    }

    public function assign(){
        if ($this->assigned){
            return $this->update();
        }
        else{
            return $this->create();
        }
    }
}