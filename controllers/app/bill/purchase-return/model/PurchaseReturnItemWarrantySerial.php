<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\PurchaseReturnItemWarrantySerial\Model;

trait PurchaseReturnItemWarrantySerialTrait{
    public $id = "";
    public $warranty_serial = "";
    public $document_item_row_id = "";
}

class PurchaseReturnItemWarrantySerial
{
    use PurchaseReturnItemWarrantySerialTrait;
}

class PurchaseReturnItemWarrantySerialSchema implements \ModelInterface {
    use PurchaseReturnItemWarrantySerialTrait;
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
class PurchaseReturnItemWarrantySerialView extends PurchaseReturnItemWarrantySerial {
    public function __construct()
    {
        $this->warranty_serial = "bill_purchase_return_item_warranty_serials.quantity";
        $this->document_item_row_id = "bill_purchase_return_item_warranty_serials.rate";
        $this->id = "bill_purchase_return_item_warranty_serials.id";
    }
}

class PurchaseReturnItemWarrantySerialDocumentView extends PurchaseReturnItemWarrantySerial {
    public $warranty_serial_name = "item_warranty_serials.warranty_serial as warranty_serial_name";
    public function __construct()
    {
        $this->warranty_serial = "bill_purchase_return_item_warranty_serials.warranty_serial";
        $this->document_item_row_id = "bill_purchase_return_item_warranty_serials.document_item_row_id";
    }
}
