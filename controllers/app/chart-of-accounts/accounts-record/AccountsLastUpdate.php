<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 5:41 PM
 */

class AccountsLastUpdate
{
    public $model;
    public $assistant;

    use \App\AccountsLastUpdate\Model\AccountsLastUpdateTrait;

    public $assigned = 0;

    public function __construct($connection=null)
    {
        $this->model = new App\AccountsLastUpdate\Model\AccountsLastUpdate();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($account_id,$branch_id,$source_id,$advance_source_id=""){
        $columns = $this->assistant->crud->columns_by_model(new App\AccountsLastUpdate\Model\AccountsLastUpdateView());
        $sql = "where account_id = :account_id  and branch_id = :branch_id and source_id = :source_id  and advance_source_id = :advance_source_id ";
        $data = array(
            ":account_id" => $account_id,
            ":branch_id" => $branch_id,
            ":source_id" => $source_id,
            ":advance_source_id" => $advance_source_id,
        );
        $result = $this->assistant->crud->retriever("accounts_last_updates",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->account_id = $account_id;
            $this->branch_id = $branch_id;
            $this->source_id = $source_id;
            $this->advance_source_id = $advance_source_id;
            $this->accural_balance = 0;
            $this->cash_balance = 0;
            $this->cash_equivalent_balance = 0;
            $this->total_accural_balance_credit = 0;
            $this->total_accural_balance_debit = 0;
            $this->total_cash_equivalent_balance_credit = 0;
            $this->total_cash_equivalent_balance_debit = 0;
            $this->total_cash_balance_credit = 0;
            $this->total_cash_balance_debit = 0;

        }
        return true;

    }

    public function get_accounts_last_updates($account_ids,$branch_id,$source_ids,$columns_model="half",$advance_source_ids = array()){
        $source_ids[] = "";
        $join_account_ids = $this->assistant->crud->sql_in_maker($account_ids);
        $join_source_ids = $this->assistant->crud->sql_in_maker($source_ids);
        $join_branch_ids = $this->assistant->crud->sql_in_maker(array($branch_id,""));
        $sql = " 
        where accounts_last_updates.account_id in($join_account_ids) and  accounts_last_updates.source_id in($join_source_ids) and branch_id in($join_branch_ids) 
        ";
        $sql_data = array(
        );

        if (!$advance_source_ids){
            $advance_source_ids = array("");
        }
        if ($advance_source_ids){
            $join_advance_source_ids = $this->assistant->crud->sql_in_maker($advance_source_ids);
            $sql .= " and accounts_last_updates.advance_source_id in($join_advance_source_ids) ";

        }

        $columns = $this->assistant->crud->columns_by_model(new App\AccountsLastUpdate\Model\AccountsLastUpdateView());

        return $this->assistant->crud->retriever("accounts_last_updates",$columns,$sql,$sql_data,true);
    }


    public function add(){
        return $this->assistant->crud->creator("accounts_last_updates",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){
        $sql = "where branch_id = :branch_id and source_id = :source_id and account_id = :account_id ";
        return $this->assistant->crud->modifier("accounts_last_updates",$sql,array(
            "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
            "condition_data" => array(
                ":branch_id" => $this->branch_id,
                ":source_id" => $this->source_id,
                ":advance_source_id" => $this->advance_source_id,
                ":account_id" => $this->account_id,
            )
        ));
    }

    public function increase_values($accural_balance,$cash_equivalent_balance,$cash_balance,$total_accural_balance_credit,$total_cash_equivalent_balance_credit,$total_cash_balance_credit,$total_accural_balance_debit,$total_cash_equivalent_balance_debit,$total_cash_balance_debit){

        $columns = array(
            "accural_balance" => $accural_balance,
            "cash_equivalent_balance" => $cash_equivalent_balance,
            "cash_balance" => $cash_balance,
            "total_accural_balance_credit" => $total_accural_balance_credit,
            "total_cash_equivalent_balance_credit" => $total_cash_equivalent_balance_credit,
            "total_cash_balance_credit" => $total_cash_balance_credit,
            "total_accural_balance_debit" => $total_accural_balance_debit,
            "total_cash_equivalent_balance_debit" => $total_cash_equivalent_balance_debit,
            "total_cash_balance_debit" => $total_cash_balance_debit
        );

        $sql_data = array(
            ":branch_id" => $this->branch_id,
            ":source_id" => $this->source_id,
            ":account_id" => $this->account_id,
            ":update_time" => $this->update_time,
            ":advance_source_id" => $this->advance_source_id,
        );


        $update_list = array();
        foreach ($columns as $column => $value){
            if ($value){
                $update_list[] = $column." = ".$column." + :".$column;
                $sql_data[':'.$column] = $value;
            }
        }


        $join_update_columns = join(", ",$update_list);
        $sql = " $join_update_columns,update_time = :update_time
        where branch_id = :branch_id and source_id = :source_id and account_id = :account_id  and advance_source_id = :advance_source_id ";
        if (!$update_list){
            return true;
        }

        return $this->assistant->crud->modifier("accounts_last_updates",$sql,$sql_data);
    }



    public function assign(){
        $result = false;
        if ($this->assigned){
            $result = $this->update();
        }
        else{
            $result = $this->add();
        }
        return $result;
    }


}