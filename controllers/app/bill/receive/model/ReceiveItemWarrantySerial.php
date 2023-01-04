<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\ReceiveItemWarrantySerial\Model;

trait ReceiveItemWarrantySerialTrait{
    public $id = "";
    public $warranty_serial = "";
    public $document_item_row_id = "";
    public $adjusted = "";
}

class ReceiveItemWarrantySerial
{
    use ReceiveItemWarrantySerialTrait;
}

class ReceiveItemWarrantySerialSchema implements \ModelInterface {
    use ReceiveItemWarrantySerialTrait;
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
class ReceiveItemWarrantySerialView extends ReceiveItemWarrantySerial {
    public function __construct()
    {
        $this->warranty_serial = "bill_receive_item_warranty_serials.quantity";
        $this->document_item_row_id = "bill_receive_item_warranty_serials.rate";
        $this->id = "bill_receive_item_warranty_serials.id";
    }
}

class ReceiveItemWarrantySerialDocumentView extends ReceiveItemWarrantySerial {
    public $warranty_serial_name = "item_warranty_serials.warranty_serial as warranty_serial_name";
    public function __construct()
    {
        $this->adjusted = "bill_receive_item_warranty_serials.adjusted";
        $this->warranty_serial = "bill_receive_item_warranty_serials.warranty_serial";
        $this->document_item_row_id = "bill_receive_item_warranty_serials.document_item_row_id";
    }
}
