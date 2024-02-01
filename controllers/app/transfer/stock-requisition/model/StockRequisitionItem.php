<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 2:00 PM
 */

namespace App\StockRequisitionItem\Model;

trait StockRequisitionItemTrait{
    public $id = "";
    public $document_id = "";
    public $branch_item_id = "";
    public $branch_item_size_id = "";
    public $branch_item_inventory_type_id = "";
    public $combined_stock_id = "";
    public $unit_id = "";
    public $quantity = "";
    public $flat_quantity = "";
    public $rate = "";
    public $line_total = "";
    public $grand_line_total = "";
    public $delivered_quantity = "";
    public $confirmed_quantity = "";
    public $expire_date = "";
    public $batch = "";
    public $warranty_serial = "";
    public $storage_rate = "";
}

class StockRequisitionItem
{
    use StockRequisitionItemTrait;
}
class StockRequisitionItemSchema implements \ModelInterface {
    use StockRequisitionItemTrait;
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

class StockRequisitionItemView extends StockRequisitionItem {
    public function __construct()
    {
        $this->quantity = "stock_requisition_items.quantity";
        $this->rate = "stock_requisition_items.rate";
        $this->line_total = "stock_requisition_items.line_total";
        $this->grand_line_total = "stock_requisition_items.grand_line_total";
        $this->delivered_quantity = "stock_requisition_items.delivered_quantity";
        $this->confirmed_quantity = "stock_requisition_items.confirmed_quantity";
        $this->branch_item_id = "stock_requisition_items.branch_item_id";
        $this->branch_item_inventory_type_id = "stock_requisition_items.branch_item_inventory_type_id";
        $this->branch_item_size_id = "stock_requisition_items.branch_item_size_id";
        $this->batch = "stock_requisition_items.batch";
        $this->warranty_serial = "stock_requisition_items.warranty_serial";
        $this->combined_stock_id = "stock_requisition_items.combined_stock_id";
    }
}

class StockRequisitionItemDocumentView extends StockRequisitionItem {
    public $brand = "brand_tag.tag as brand";
    public $unit_name = "item_units.unit_name";
    public $default_unit_name = "default_unit_info.unit_name as default_unit_name";
    public $name = "items.name";
    public $code = "items.code";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $bangla_item_name = "items.bangla_item_name";
    public $default_unit_id = "items.default_unit_id";
    public $item_id = "items.item_id";
    public $size = "size_tag.tag as size";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $document_member_id = "documents.member_id as document_member_id";
    public $batch_name = "item_batches.batch as batch_name";
    public $warranty_switch = "items.warranty_switch";
    public function __construct()
    {
        $this->unit_id = "stock_requisition_items.unit_id";
        $this->id = "stock_requisition_items.id";
        $this->document_id = "stock_requisition_items.document_id";
        $this->quantity = "stock_requisition_items.quantity";
        $this->branch_item_id = "stock_requisition_items.branch_item_id";
        $this->flat_quantity = "stock_requisition_items.flat_quantity";
        $this->rate = "stock_requisition_items.rate";
        $this->line_total = "stock_requisition_items.line_total";
        $this->grand_line_total = "stock_requisition_items.grand_line_total";
        $this->delivered_quantity = "stock_requisition_items.delivered_quantity";
        $this->confirmed_quantity = "stock_requisition_items.confirmed_quantity";
        $this->expire_date = "stock_requisition_items.expire_date";
        $this->batch = "stock_requisition_items.batch";
        $this->branch_item_size_id = "stock_requisition_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "stock_requisition_items.branch_item_inventory_type_id";
        $this->storage_rate = "stock_requisition_items.storage_rate";
    }
}

class StockRequisitionItemPropertyView {
    public $warranty_serial_name = "";
    public $selected_unit_adjustable_quantity = "";
    public $adjustable_quantity = "";

}
