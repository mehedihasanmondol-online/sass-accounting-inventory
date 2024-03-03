<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\PurchaseItem\Model;

trait PurchaseItemTrait{
    public $id = "";
    public $document_id = "";
    public $branch_item_id = "";
    public $unit_id = "";
    public $quantity = "";
    public $flat_quantity = "";
    public $rate = "";
    public $line_total = "";
    public $vat = "";
    public $vat_amount = "";
    public $vat_type = "";
    public $grand_line_total = "";
    public $return_quantity = "";
    public $branch_item_size_id = "";
    public $branch_item_inventory_type_id = "";
    public $combined_stock_id = "";
    public $expire_date = "";
    public $batch = "";
    public $warranty_serial = "";
    public $warranty_day = "";
    public $delivered_quantity = "";
    public $canceled_quantity = "";
    public $shipment_item_row_id = "";
}

class PurchaseItem
{
    use PurchaseItemTrait;
}

class PurchaseItemSchema implements \ModelInterface {
    use PurchaseItemTrait;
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
class PurchaseItemView extends PurchaseItem {
    public function __construct()
    {
        $this->quantity = "bill_purchase_items.quantity";
        $this->rate = "bill_purchase_items.rate";
        $this->line_total = "bill_purchase_items.line_total";
        $this->vat = "bill_purchase_items.vat";
        $this->grand_line_total = "bill_purchase_items.grand_line_total";
    }
}
class PurchaseItemCopyView extends PurchaseItem {
    public function __construct()
    {
        $this->id = "bill_purchase_items.id";
        $this->quantity = "bill_purchase_items.quantity";
        $this->branch_item_id = "bill_purchase_items.branch_item_id";
        $this->unit_id = "bill_purchase_items.unit_id";
        $this->branch_item_size_id = "bill_purchase_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_purchase_items.branch_item_inventory_type_id";
        $this->combined_stock_id = "bill_purchase_items.combined_stock_id";
        $this->rate = "bill_purchase_items.rate";
        $this->vat_type = "bill_purchase_items.vat_type";
        $this->expire_date = "bill_purchase_items.expire_date";
        $this->batch = "bill_purchase_items.batch";
        $this->warranty_serial = "bill_purchase_items.warranty_serial";
        $this->warranty_day = "bill_purchase_items.warranty_day";
    }
}
class PurchaseItemDocumentView extends PurchaseItem {
    public $brand = "brand_tag.tag as brand";
    public $unit_name = "item_units.unit_name";
    public $default_unit_name = "default_unit_info.unit_name as default_unit_name";
    public $name = "items.name";
    public $code = "items.code";
    public $qrcode = "items.qrcode";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $parts_number = "items.parts_number";
    public $bangla_item_name = "items.bangla_item_name";
    public $default_unit_id = "items.default_unit_id";
    public $item_id = "items.item_id";
    public $warranty_switch = "items.warranty_switch";
    public $document_member_id = "documents.member_id as document_member_id";
    public $size = "size_tag.tag as size";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $flat_vat = "bill_purchase_items.vat_amount as flat_vat";
    public $container_number = "lc_shipment_items.container_number";
    public $feature = "items.feature";
    public function __construct()
    {
        $this->unit_id = "bill_purchase_items.unit_id";
        $this->id = "bill_purchase_items.id";
        $this->branch_item_size_id = "bill_purchase_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_purchase_items.branch_item_inventory_type_id";
        $this->combined_stock_id = "bill_purchase_items.combined_stock_id";
        $this->document_id = "bill_purchase_items.document_id";
        $this->quantity = "bill_purchase_items.quantity";
        $this->branch_item_id = "bill_purchase_items.branch_item_id";
        $this->flat_quantity = "bill_purchase_items.flat_quantity";
        $this->rate = "bill_purchase_items.rate";
        $this->line_total = "bill_purchase_items.line_total";
        $this->vat = "bill_purchase_items.vat";
        $this->grand_line_total = "bill_purchase_items.grand_line_total";
        $this->return_quantity = "bill_purchase_items.return_quantity";
        $this->expire_date = "bill_purchase_items.expire_date";
        $this->batch = "bill_purchase_items.batch";
        $this->warranty_serial = "bill_purchase_items.warranty_serial";
        $this->delivered_quantity = "bill_purchase_items.delivered_quantity";
        $this->canceled_quantity = "bill_purchase_items.canceled_quantity";
        $this->shipment_item_row_id = "bill_purchase_items.shipment_item_row_id";
    }
}

class PurchaseItemDocumentCustomPropertyView{
    public $returnable_quantity = 0;
    public $receivable_quantity = 0;
    public $adjustable_quantity = 0;
    public $line_action = 0;
    public $selected_unit_returnable_quantity = 0;
    public $selected_unit_receivable_quantity = 0;
    public $warranty_serial_name = '';
    public $serial_field = 0;
    public $serials = 0;
    public $rack = 0;
}


class PurchaseItemReportView extends PurchaseItem {
    public $item_name = "items.name as item_name";
    public $item_id = "items.item_id";
    public $default_unit_name = "item_units.unit_name as unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";

    public $time = "documents.time";
    public $issue_date = "bill_purchases.issue_date";
    public $document_member_id = "documents.member_id as document_member_id ";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $parts_number = "items.parts_number";
    public $style = "items.style";
    public $memo_number = "bill_purchases.memo_number";

    public function __construct()
    {
        $this->rate = "bill_purchase_items.rate";
        $this->line_total = "bill_purchase_items.line_total";
        $this->document_id = "bill_purchase_items.document_id";
        $this->quantity = "bill_purchase_items.quantity";
        $this->delivered_quantity = "bill_purchase_items.delivered_quantity";
        $this->flat_quantity = "bill_purchase_items.flat_quantity";
    }
}

class PurchaseItemTrackingReportView extends PurchaseItemReportView {
    public $ctn_number = "bill_purchase_custom_fields.ctn_number";
    public $shipping_mark = "bill_purchase_custom_fields.shipping_mark";
    public $weight = "bill_purchase_custom_fields.weight";
    public $cmb = "bill_purchase_custom_fields.cmb";
    public $tracking_number = "bill_purchase_custom_fields.tracking_number";


}

