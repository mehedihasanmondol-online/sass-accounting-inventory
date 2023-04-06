<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\PurchaseCustomField\Model;

trait PurchaseCustomFieldTrait{
    public $id = "";
    public $ctn_number = "";
    public $document_id = "";
    public $shipping_mark = "";
    public $weight = "";
    public $cmb = "";
    public $tracking_number = "";
}

class PurchaseCustomField
{
    use PurchaseCustomFieldTrait;
}

class PurchaseCustomFieldSchema implements \ModelInterface {
    use PurchaseCustomFieldTrait;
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

class PurchaseCustomFieldView extends PurchaseCustomField {
    public function __construct()
    {
        $this->ctn_number = "bill_purchase_custom_fields.ctn_number";
        $this->document_id = "bill_purchase_custom_fields.document_id";
        $this->shipping_mark = "bill_purchase_custom_fields.shipping_mark";
        $this->weight = "bill_purchase_custom_fields.weight";
        $this->cmb = "bill_purchase_custom_fields.cmb";
        $this->tracking_number = "bill_purchase_custom_fields.tracking_number";
    }
}
