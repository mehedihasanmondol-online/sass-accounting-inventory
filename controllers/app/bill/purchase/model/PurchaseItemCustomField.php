<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\PurchaseItemCustomField\Model;

trait PurchaseItemCustomFieldTrait{
    public $id = "";
    public $warranty_serial = "";
    public $document_item_row_id = "";
    public $adjusted = "";
}

class PurchaseItemCustomField
{
    use PurchaseItemCustomFieldTrait;
}

class PurchaseItemCustomFieldSchema implements \ModelInterface {
    use PurchaseItemCustomFieldTrait;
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
class PurchaseItemCustomFieldView extends PurchaseItemCustomField {
    public function __construct()
    {
        $this->warranty_serial = "bill_purchase_item_custom_fields.quantity";
        $this->document_item_row_id = "bill_purchase_item_custom_fields.rate";
        $this->id = "bill_purchase_item_custom_fields.id";
    }
}

class PurchaseItemCustomFieldDocumentView extends PurchaseItemCustomField {
    public $warranty_serial_name = "item_custom_fields.warranty_serial as warranty_serial_name";
    public function __construct()
    {
        $this->warranty_serial = "bill_purchase_item_custom_fields.warranty_serial";
        $this->document_item_row_id = "bill_purchase_item_custom_fields.document_item_row_id";
        $this->adjusted = "bill_purchase_item_custom_fields.adjusted";
    }
}

class PurchaseItemCustomFieldCopyView extends PurchaseItemCustomField {
    public $warranty_serial_name = "item_custom_fields.warranty_serial as warranty_serial_name";
    public function __construct()
    {
        $this->document_item_row_id = "bill_purchase_item_custom_fields.document_item_row_id";
        $this->warranty_serial = "bill_purchase_items.warranty_serial";
    }
}