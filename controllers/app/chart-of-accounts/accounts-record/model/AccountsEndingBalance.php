<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 5:59 PM
 */

namespace App\AccountsEndingBalance\Model;

trait AccountsEndingBalanceTrait{
    public $id = "";
    public $source_id = "";
    public $advance_source_id = "";
    public $account_id = "";
    public $branch_id = "";
    public $amount = "";
    public $time = "";
    public $transaction_method = "";
    public $total_debit = "";
    public $total_credit = "";

}

class AccountsEndingBalance
{
    use AccountsEndingBalanceTrait;
}

class AccountsEndingBalanceSchema implements \ModelInterface {
    use AccountsEndingBalanceTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class AccountsEndingBalanceView extends AccountsEndingBalance {
    public function __construct()
    {
        $this->id = "accounts_ending_balances.id";
        $this->source_id = "accounts_ending_balances.source_id";
        $this->account_id = "accounts_ending_balances.account_id";
        $this->branch_id = "accounts_ending_balances.branch_id";
        $this->transaction_method = "accounts_ending_balances.transaction_method";
        $this->amount = "accounts_ending_balances.amount";
        $this->total_debit = "accounts_ending_balances.total_debit";
        $this->total_credit = "accounts_ending_balances.total_credit";
        $this->time = "accounts_ending_balances.time";
    }
}