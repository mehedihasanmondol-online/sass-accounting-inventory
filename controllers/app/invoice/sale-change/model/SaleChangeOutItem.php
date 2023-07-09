<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/19/2021
 * Time: 8:58 AM
 */

namespace App\SaleChangeOutItem\Model;


use App\SaleChange\Model\SaleChangeView;

trait SaleChangeOutItemTrait{
    public $id = "";
    public $document_id = "";
    public $challan_id = "";
    public $branch_item_id = "";
    public $branch_item_size_id = "";
    public $branch_item_inventory_type_id = "";
    public $combined_stock_id = "";
    public $unit_id = "";
    public $quantity = "";
    public $flat_quantity = "";
    public $rate = "";
    public $flat_rate = "";
    public $line_total = "";
    public $line_purchase_price = "";
    public $expire_date = "";
    public $batch = "";
    public $warranty_serial = "";

}


class SaleChangeOutItem
{
    use SaleChangeOutItemTrait;
}

class SaleChangeOutItemSchema implements \ModelInterface {
    use SaleChangeOutItemTrait;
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

class SaleChangeOutItemView extends SaleChangeOutItem {
    public function __construct()
    {
        $this->branch_item_id = "invoice_delivery_change_out_items.branch_item_id";
        $this->quantity = "invoice_delivery_change_out_items.quantity";
        $this->unit_id = "invoice_delivery_change_out_items.unit_id";
        $this->document_id = "invoice_delivery_change_out_items.document_id";
    }
}

class SaleChangeOutItemDocumentView extends SaleChangeOutItem {
    public $brand = "brand_tag.tag as brand";
    public $unit_name = "item_units.unit_name";
    public $name = "items.name";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $code = "items.code";
    public $item_id = "items.item_id";
    public $default_unit_id = "items.default_unit_id";
    public $bangla_item_name = "items.bangla_item_name";
    public $challan_member_id = "challan_document.member_id as challan_member_id";
    public $size = "size_tag.tag as size";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $batch_name = "item_batches.batch as batch_name";
    public $warranty_switch = "items.warranty_switch";
    public function __construct()
    {
        $this->id = "invoice_delivery_change_out_items.id";
        $this->branch_item_id = "invoice_delivery_change_out_items.branch_item_id";
        $this->branch_item_size_id = "invoice_delivery_change_out_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "invoice_delivery_change_out_items.branch_item_inventory_type_id";
        $this->quantity = "invoice_delivery_change_out_items.quantity";
        $this->unit_id = "invoice_delivery_change_out_items.unit_id";
        $this->document_id = "invoice_delivery_change_out_items.document_id";
        $this->flat_quantity = "invoice_delivery_change_out_items.flat_quantity";
        $this->line_total = "invoice_delivery_change_out_items.line_total";
        $this->rate = "invoice_delivery_change_out_items.rate";
        $this->challan_id = "invoice_delivery_change_out_items.challan_id";
        $this->expire_date = "invoice_delivery_change_out_items.expire_date";
        $this->batch = "invoice_delivery_change_out_items.batch";
        $this->warranty_serial = "invoice_delivery_change_out_items.warranty_serial";

    }
}

class SaleChangeOutItemSaleDocumentView extends SaleChangeOutItemDocumentView {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
}


class SaleChangeOutReportView extends SaleChangeOutItem {
    public $item_name = "items.name as item_name";
    public $default_unit_name = "item_units.unit_name as default_unit_name";
    public $time = "documents.time";
    public $document_member_id = "documents.member_id as document_member_id ";
    public $cogs = "invoice_delivery_change_out_items.line_purchase_price as cogs";
    public function __construct()
    {
        $this->flat_rate = "invoice_delivery_change_out_items.flat_rate";
        $this->flat_quantity = "invoice_delivery_change_out_items.flat_quantity";
        $this->line_total = "invoice_delivery_change_out_items.line_total";
        $this->line_purchase_price = "invoice_delivery_change_out_items.line_purchase_price";
        $this->document_id = "invoice_delivery_change_out_items.document_id";
        
    }
}

class SaleChangeOutItemPropertyView {
    public $warranty_serial_name = "";

}
