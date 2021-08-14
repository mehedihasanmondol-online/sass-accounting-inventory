<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 11:50 AM
 */

namespace App\SaleUndeliveredCancel\Model;

trait SaleUndeliveredCancelTrait{
    public $id = "";
    public $document_id = "";
    public $document_id_of = "";
    public $total_amount = "";
    public $note = "";

}

class SaleUndeliveredCancel
{
    use SaleUndeliveredCancelTrait;
}

class SaleUndeliveredCancelSchema implements \ModelInterface {
    use SaleUndeliveredCancelTrait;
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

class SaleUndeliveredCancelView extends SaleUndeliveredCancel {
    public function __construct()
    {
        $this->document_id = "invoice_undelivered_cancel_records.document_id";
        $this->total_amount = "invoice_undelivered_cancel_records.total_amount";
        $this->note = "invoice_undelivered_cancel_records.note";

    }
}
