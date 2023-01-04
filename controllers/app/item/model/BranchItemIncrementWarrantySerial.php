<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\BranchItemIncrementWarrantySerial\Model;

trait BranchItemIncrementWarrantySerialTrait{
    public $id = "";
    public $warranty_serial = "";
    public $document_item_row_id = "";
    public $adjusted = "";
}

class BranchItemIncrementWarrantySerial
{
    use BranchItemIncrementWarrantySerialTrait;
}

class BranchItemIncrementWarrantySerialSchema implements \ModelInterface {
    use BranchItemIncrementWarrantySerialTrait;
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
class BranchItemIncrementWarrantySerialView extends BranchItemIncrementWarrantySerial {
    public function __construct()
    {
        $this->warranty_serial = "branch_item_increment_warranty_serials.quantity";
        $this->document_item_row_id = "branch_item_increment_warranty_serials.rate";
        $this->id = "branch_item_increment_warranty_serials.id";
    }
}

class BranchItemIncrementWarrantySerialDocumentView extends BranchItemIncrementWarrantySerial {
    public $warranty_serial_name = "item_warranty_serials.warranty_serial as warranty_serial_name";
    public function __construct()
    {
        $this->warranty_serial = "branch_item_increment_warranty_serials.warranty_serial";
        $this->document_item_row_id = "branch_item_increment_warranty_serials.document_item_row_id";
        $this->adjusted = "branch_item_increment_warranty_serials.adjusted";
    }
}
