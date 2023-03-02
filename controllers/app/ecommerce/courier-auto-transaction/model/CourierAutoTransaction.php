<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:13 AM
 */

namespace App\CourierAutoTransaction\Model;

trait CourierAutoTransactionTrait{
    public $id = "";
    public $document_id = "";
    public $paymentID = "";
    public $active = "";
    public $bank_id = "";
    public $amount = "";
}

class CourierAutoTransaction
{
    use CourierAutoTransactionTrait;
}

class CourierAutoTransactionSchema implements \ModelInterface
{
    use CourierAutoTransactionTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class CourierAutoTransactionView extends CourierAutoTransaction {
    public function __construct()
    {
        $this->document_id = "payment_auto_transactions.document_id";
        $this->paymentID = "payment_auto_transactions.paymentID";
        $this->active = "payment_auto_transactions.active";
        $this->bank_id = "payment_auto_transactions.bank_id";
        $this->amount = "payment_auto_transactions.amount";
    }
}
