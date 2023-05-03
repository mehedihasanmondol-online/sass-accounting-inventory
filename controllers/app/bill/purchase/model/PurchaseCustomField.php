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
    public $cnf_cost = "";
    public $customs_duty_cost = "";
    public $air_freight_cost = "";
    public $lc_charge = "";
    public $lc_value = "";
    public $international_transport_cost = "";
    public $international_warehouse_cost = "";
    public $local_transport_cost  = "";
    public $local_office_cost  = "";
    public $local_labor_cost  = "";
    public $other_cost  = "";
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
        $this->cnf_cost = "bill_purchase_custom_fields.cnf_cost";
        $this->customs_duty_cost = "bill_purchase_custom_fields.customs_duty_cost";
        $this->air_freight_cost = "bill_purchase_custom_fields.air_freight_cost";
        $this->lc_charge = "bill_purchase_custom_fields.lc_charge";
        $this->lc_value = "bill_purchase_custom_fields.lc_value";
        $this->international_transport_cost = "bill_purchase_custom_fields.international_transport_cost";
        $this->international_warehouse_cost = "bill_purchase_custom_fields.international_warehouse_cost";
        $this->local_transport_cost = "bill_purchase_custom_fields.local_transport_cost";
        $this->local_office_cost  = "bill_purchase_custom_fields.local_office_cost ";
        $this->local_labor_cost  = "bill_purchase_custom_fields.local_labor_cost";
        $this->other_cost = "bill_purchase_custom_fields.other_cost";
    }
}
