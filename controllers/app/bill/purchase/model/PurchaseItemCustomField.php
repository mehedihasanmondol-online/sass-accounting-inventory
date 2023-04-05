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
    public $ctn_number = "";
    public $document_item_row_id = "";
    public $shipping_mark = "";
    public $weight = "";
    public $cmb = "";
    public $tracking_number = "";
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
        $this->ctn_number = "bill_purchase_item_custom_fields.quantity";
        $this->document_item_row_id = "bill_purchase_item_custom_fields.rate";
        $this->id = "bill_purchase_item_custom_fields.id";
        $this->shipping_mark = "bill_purchase_item_custom_fields.shipping_mark";
        $this->weight = "bill_purchase_item_custom_fields.weight";
        $this->cmb = "bill_purchase_item_custom_fields.cmb";
        $this->tracking_number = "bill_purchase_item_custom_fields.tracking_number";
    }
}
