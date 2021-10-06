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

        if ($this->id){
            $this->assigned = 1;
            $this->branch_id = $branch_id;
            $this->source_id = $source_id;
            $this->account_id = $account_id;
            $this->transaction_method = $transaction_method;
        }


        return true;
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