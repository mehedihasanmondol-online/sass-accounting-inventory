<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\StockRequisitionItemWarrantySerial\Model;

trait StockRequisitionItemWarrantySerialTrait{
    public $id = "";
    public $warranty_serial = "";
    public $document_item_row_id = "";
    public $adjusted = "";
}

class StockRequisitionItemWarrantySerial
{
    use StockRequisitionItemWarrantySerialTrait;
}

class StockRequisitionItemWarrantySerialSchema implements \ModelInterface {
    use StockRequisitionItemWarrantySerialTrait;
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
class StockRequisitionItemWarrantySerialView extends StockRequisitionItemWarrantySerial {
    public function __construct()
    {
        $this->warranty_serial = "stock_requisition_item_warranty_serials.quantity";
        $this->document_item_row_id = "stock_requisition_item_warranty_serials.rate";
        $this->id = "stock_requisition_item_warranty_serials.id";
    }
}

class StockRequisitionItemWarrantySerialDocumentView extends StockRequisitionItemWarrantySerial {
    public $warranty_serial_name = "item_warranty_serials.warranty_serial as warranty_serial_name";
    public function __construct()
    {
        $this->adjusted = "stock_requisition_item_warranty_serials.adjusted";
        $this->warranty_serial = "stock_requisition_item_warranty_serials.warranty_serial";
        $this->document_item_row_id = "stock_requisition_item_warranty_serials.document_item_row_id";
    }
}
