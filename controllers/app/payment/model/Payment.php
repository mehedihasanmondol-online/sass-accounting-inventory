<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:13 AM
 */

namespace App\Payment\Model;

trait PaymentTrait{
    public $id = "";
    public $user_id = "";
    public $document_id = "";
    public $document_id_of = "";
    public $bank_id = "";
    public $amount = "";
    public $date = "";
    public $transaction_number = "";
    public $note = "";
    public $active = "";
    public $time = "";
    public $payment_mode = "";
    public $reconciliation_payment = "";
}

class Payment
{
    use PaymentTrait;
}

class PaymentSchema implements \ModelInterface
{
    use PaymentTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class PaymentView extends Payment {
    public function __construct()
    {
        $this->user_id = "payments.user_id";
        $this->amount = "payments.amount";
        $this->reconciliation_payment = "payments.reconciliation_payment";
        $this->bank_id = "payments.bank_id";
        $this->document_id_of = "payments.document_id_of";
        $this->active = "payments.active";
    }
}

class PaymentDataTableView extends Payment {
    public $sender_name = "profiles.name as sender_name";
    public $sender_image = "profiles.image as sender_image";
    public $bank_name = "accounts_heads.name as bank_name";
    public function __construct()
    {
        $this->user_id = "payments.user_id";
        $this->amount = "payments.amount";
        $this->document_id = "payments.document_id";
        $this->active = "payments.active";
        $this->date = "payments.date";
        $this->time = "payments.time";
        $this->note = "payments.note";
        $this->transaction_number = "payments.transaction_number";
    }
}
class PaymentBasicView extends Payment {
    public function __construct()
    {

        $this->document_id = "payments.document_id";
    }
}
