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
    public $user_id = "";
    public $service_id = "";
    public $additional_service_id = "";
    public $connector_id = "";
    public $amount = "";
    public $ending_balance_calculate = "";
    public $transaction_method = "";
    public $transaction_type = "";
    public $account_id = "";
    public $subjective_amount = "";
    public $description = "";
    public $active = "";
    public $time = "";
    public $document_element_id = "";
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

class DocumentBaseStockGenerateView extends Accounts {
    public function __construct()
    {
        $this->branch_id = "accounts.branch_id";
        $this->user_id = "accounts.user_id";
        $this->document_id = "accounts.document_id";
        $this->amount = "accounts.amount";
        $this->subjective_amount = "accounts.subjective_amount";
        $this->time = "accounts.time";
        $this->service_id = "accounts.service_id";
        $this->additional_service_id = "accounts.additional_service_id";
        $this->connector_id = "accounts.connector_id";
        $this->document_element_id = "accounts.document_element_id";
    }
}


class AccountsView extends Accounts {
    public function __construct()
    {
        $this->amount = "accounts.amount";
        $this->transaction_type = "accounts.transaction_type";
    }
}

class AccountsDocumentView extends Accounts {
    public function __construct()
    {
        $this->branch_id = "accounts.branch_id";
        $this->document_id = "accounts.document_id";
        $this->user_id = "accounts.user_id";
        $this->amount = "accounts.amount";
        $this->active = "accounts.active";
        $this->time = "accounts.time";
        $this->ending_balance_calculate = "accounts.ending_balance_calculate";
        $this->transaction_method = "accounts.transaction_method";
        $this->account_id = "accounts.account_id";
        $this->description = "accounts.description";
        $this->subjective_amount = "accounts.subjective_amount";
        $this->service_id = "accounts.service_id";
        $this->additional_service_id = "accounts.additional_service_id";
        $this->connector_id = "accounts.connector_id";
        $this->transaction_type = "accounts.transaction_type";
        $this->document_element_id = "accounts.document_element_id";

    }
}

class AccountsReportView extends Accounts {
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option as document_type_option";
    public function __construct()
    {
        $this->id = "accounts.id";
        $this->document_id = "accounts.document_id";
        $this->account_id = "accounts.account_id";
        $this->description = "accounts.description";
        $this->amount = "accounts.amount";
        $this->time = "accounts.time";
        $this->transaction_type = "accounts.transaction_type";
        $this->subjective_amount = "accounts.subjective_amount";
    }
}

class AccountsReportViewWithNameDescription extends Accounts {
    public $primary_account_name = "primary_accounts.name as primary_account_name";
    public $secondary_account_name = "secondary_accounts.name as secondary_account_name";
    public $account_head_name = "accounts_heads.name as account_head_name";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option as document_type_option";
    public function __construct()
    {
        $this->document_id = "accounts.document_id";
        $this->account_id = "accounts.account_id";
        $this->description = "accounts.description";
        $this->amount = "accounts.amount";
        $this->time = "accounts.time";
        $this->transaction_type = "accounts.transaction_type";

    }
}

class AccountsSaleReportMysqlCOGSView extends Accounts {

    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option as document_type_option";
    public $cogs = "sum(case when accounts.transaction_type = 'debit' then accounts.amount else -1 * accounts.amount end) as cogs";
    public function __construct()
    {
        $this->document_id = "accounts.document_id";
        $this->service_id = "accounts.service_id";
        $this->description = "accounts.description";
        $this->time = "accounts.time";

    }
}

class AccountsDeliveredSaleReportViewByVIEW extends Accounts {

    public $document_type = "ItemDeliveredSales.document_type";
    public $document_type_option = "ItemDeliveredSales.document_type_option";
    public $cogs_total = "ItemDeliveredSales.cogs";
    public $sale_total = "
    (
        select
           sum(case when accounts.transaction_type = 'credit' then accounts.amount else -1 * accounts.amount end) as sale_total
    
         from accounts 
         where accounts.account_id = :inventory_account_id and accounts.document_id = ItemDeliveredSales.document_id and accounts.service_id = ItemDeliveredSales.service_id 
         group by accounts.service_id,accounts.document_id 
    ) as sale_total
    ";
    public function __construct()
    {
        $this->document_id = "ItemDeliveredSales.document_id";
        $this->service_id = "ItemDeliveredSales.service_id";
        $this->description = "ItemDeliveredSales.description";
        $this->time = "ItemDeliveredSales.time";

    }
}


class AccountsSourceIdView extends Accounts {

    public function __construct()
    {
        $this->user_id = "accounts.user_id";
    }
}
class AccountsServiceIdView extends Accounts {


    public function __construct()
    {
        $this->service_id = "accounts.service_id";
    }
}


