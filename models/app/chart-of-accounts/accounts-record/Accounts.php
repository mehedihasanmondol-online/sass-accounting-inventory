<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 4:10 PM
 */

namespace App\Accounts\Model;

trait AccountsTrait{
    public $id = "";
    public $branch_id = "";
    public $document_id = "";
    public $source_id = "";
    public $amount = "";
    public $ending_balance_calculate = "";
    public $transaction_method = "";
    public $transaction_type = "";
    public $account_id = "";
    public $subjective_amount = "";
    public $advance_source_id = "";
    public $description = "";
    public $active = "";
    public $time = "";
}
class Accounts
{
    use AccountsTrait;
}
class AccountsSchema implements \ModelInterface {
    use AccountsTrait;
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

class AccountsListView extends Accounts {
    public function __construct()
    {
        $this->branch_id = "accounts.branch_id";
        $this->document_id = "accounts.document_id";
        $this->account_id = "accounts.account_id";
        $this->description = "accounts.description";
        $this->amount = "accounts.amount";
        $this->time = "accounts.time";
        $this->transaction_type = "accounts.transaction_type";
    }
}
