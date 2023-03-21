<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\PurchaseReceiveItemWarrantySerial\Model;

trait PurchaseReceiveItemWarrantySerialTrait{
    public $id = "";
    public $warranty_serial = "";
    public $document_item_row_id = "";
}

class PurchaseReceiveItemWarrantySerial
{
    use PurchaseReceiveItemWarrantySerialTrait;
}

class PurchaseReceiveItemWarrantySerialSchema implements \ModelInterface {
    use PurchaseReceiveItemWarrantySerialTrait;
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
class PurchaseReceiveItemWarrantySerialView extends PurchaseReceiveItemWarrantySerial {
    public function __construct()
    {
        $this->warranty_serial = "bill_purchase_receive_item_warranty_serials.quantity";
        $this->document_item_row_id = "bill_purchase_receive_item_warranty_serials.rate";
        $this->id = "bill_purchase_receive_item_warranty_serials.id";
    }
}

class PurchaseReceiveItemWarrantySerialDocumentView extends PurchaseReceiveItemWarrantySerial {
    public $warranty_serial_name = "item_warranty_serials.warranty_serial as warranty_serial_name";
    public function __construct()
    {
        $this->warranty_serial = "bill_purchase_receive_item_warranty_serials.warranty_serial";
        $this->document_item_row_id = "bill_purchase_receive_item_warranty_serials.document_item_row_id";
    }
}
