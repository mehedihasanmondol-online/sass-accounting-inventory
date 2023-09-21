<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:25 AM
 */

namespace App\LCShipmentItem\Model;

trait LCShipmentItemTrait{
    public $id = "";
    public $shipment_id = "";
    public $branch_item_id = "";
    public $branch_item_size_id = "";
    public $branch_item_inventory_type_id = "";
    public $combined_stock_id = "";

    public $item_id = "";
    public $size_id = "";
    public $inventory_type_id = "";
    public $unit_id = "";
    public $ctn_number = "";
    public $shipping_mark = "";
    public $weight = "";
    public $cmb = "";
    public $quantity = "";
    public $time = "";
    public $active = "";
    public $status = "";
    public $china_name = "";
    public $tracking_number = "";

    public $lc_price = "";
    public $container_number = "";
    public $variety = "";
    public $bl_number = "";
    public $arrival_date = "";
    public $cnf = "";
    public $dhl = "";
    public $customer_id = "";
}

class LCShipmentItem
{
    use LCShipmentItemTrait;
}
class LCShipmentItemSchema implements \ModelInterface {
    use LCShipmentItemTrait;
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

class LCShipmentItemView extends LCShipmentItem {
    public $item_name = "items.name as item_name";
    public function __construct()
    {
        $this->shipment_id = "lc_shipment_items.shipment_id";
        $this->id = "lc_shipment_items.id";
        $this->item_id = "lc_shipment_items.item_id";
        $this->quantity = "lc_shipment_items.quantity";
        $this->size_id = "lc_shipment_items.size_id";
        $this->inventory_type_id = "lc_shipment_items.inventory_type_id";

        $this->branch_item_id = "lc_shipment_items.branch_item_id";
        $this->branch_item_size_id = "lc_shipment_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "lc_shipment_items.branch_item_inventory_type_id";
        $this->combined_stock_id = "lc_shipment_items.combined_stock_id";


        $this->unit_id = "lc_shipment_items.unit_id";
        $this->ctn_number = "lc_shipment_items.ctn_number";
        $this->shipping_mark = "lc_shipment_items.shipping_mark";
        $this->weight = "lc_shipment_items.weight";
        $this->cmb = "lc_shipment_items.cmb";
        $this->quantity = "lc_shipment_items.quantity";
        $this->time = "lc_shipment_items.time";
        $this->china_name = "lc_shipment_items.china_name";
        $this->tracking_number = "lc_shipment_items.tracking_number";

        $this->lc_price = "lc_shipment_items.lc_price";
        $this->container_number = "lc_shipment_items.container_number";
        $this->variety = "lc_shipment_items.variety";
        $this->bl_number = "lc_shipment_items.bl_number";
        $this->arrival_date = "lc_shipment_items.arrival_date";
        $this->cnf = "lc_shipment_items.cnf";
        $this->dhl = "lc_shipment_items.dhl";
        $this->customer_id = "lc_shipment_items.customer_id";
    }
}

class LCShipmentItemDraftView extends LCShipmentItem {
//    public $branch_item_id = "branch_items.branch_item_id";
    public function __construct()
    {
        $this->id = "lc_shipment_items.id";
        $this->shipment_id = "lc_shipment_items.shipment_id";
        $this->item_id = "lc_shipment_items.item_id";
        $this->quantity = "lc_shipment_items.quantity";
        $this->size_id = "lc_shipment_items.size_id";
        $this->inventory_type_id = "lc_shipment_items.inventory_type_id";
        $this->unit_id = "lc_shipment_items.unit_id";
        $this->ctn_number = "lc_shipment_items.ctn_number";
        $this->shipping_mark = "lc_shipment_items.shipping_mark";
        $this->weight = "lc_shipment_items.weight";
        $this->cmb = "lc_shipment_items.cmb";
        $this->quantity = "lc_shipment_items.quantity";
        $this->china_name = "lc_shipment_items.china_name";
        $this->tracking_number = "lc_shipment_items.tracking_number";
    }
}

class LCShipmentItemReportView extends LCShipmentItem {
    public $item_name = "items.name as item_name";
    public $customer_name = "customer_profile.name as customer_name";
    public $supplier_name = "supplier_profile.name as supplier_name";
    public $default_unit_name = "item_units.unit_name as unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";

    public $issue_date = "bill_purchases.issue_date";
    public $document_member_id = "documents.member_id as document_member_id ";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $parts_number = "items.parts_number";
    public $style = "items.style";
    public $memo_number = "bill_purchases.memo_number";
    public $rate = "bill_purchase_items.rate";
    public $line_total = "bill_purchase_items.line_total";
    public $document_id = "bill_purchase_items.document_id";
    public $delivered_quantity = "bill_purchase_items.delivered_quantity";
    public $flat_quantity = "bill_purchase_items.flat_quantity";
    public $exchange_currency = "lc_shipments.exchange_currency";
    public $lc_number = "lc_shipments.name as lc_number";
    public $status_text = "lc_shipments.status_text";
    public $delivery_remarks = "GROUP_CONCAT(bill_purchase_receive_items.remark SEPARATOR ', ') as delivery_remarks";
    public $bank_names = "(select GROUP_CONCAT(accounts_heads.name SEPARATOR ', ') as bank_names
     from payments
     left join bill_purchases as sub_bp on sub_bp.document_id = payments.document_id_of 
     left join accounts_heads on accounts_heads.id = payments.bank_id 
     where payments.document_id_of = bill_purchases.document_id group by payments.document_id_of 
     ) as bank_names";


    public function __construct()
    {
        $this->time = "documents.time";
        $this->quantity = "bill_purchase_items.quantity";
        $this->lc_price = "lc_shipment_items.lc_price";

    }
}

class LCShipmentItemDataTableView extends LCShipmentItem {
    public $item_name = "items.name as item_name";
    public $customer_name = "profiles.name as customer_name";
    public $unit_name = "item_units.unit_name";
    public $delivery_remarks = "GROUP_CONCAT(bill_purchase_receive_items.remark SEPARATOR ', ') as delivery_remarks";
    public function __construct()
    {
        $this->id = "lc_shipment_items.id";
        $this->time = "lc_shipment_items.time";

        $this->quantity = "lc_shipment_items.quantity";
        $this->status = "lc_shipment_items.status";

        $this->lc_price = "lc_shipment_items.lc_price";
        $this->container_number = "lc_shipment_items.container_number";
        $this->variety = "lc_shipment_items.variety";
        $this->bl_number = "lc_shipment_items.bl_number";
        $this->arrival_date = "lc_shipment_items.arrival_date";
        $this->cnf = "lc_shipment_items.cnf";
        $this->dhl = "lc_shipment_items.dhl";


    }
}
