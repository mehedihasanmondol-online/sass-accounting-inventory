<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 2:00 PM
 */

namespace App\ReceiveItem\Model;

trait ReceiveItemTrait{
    public $id = "";
    public $document_id = "";
    public $branch_item_id = "";
    public $branch_item_size_id = "";
    public $branch_item_inventory_type_id = "";
    public $combined_stock_id = "";
    public $unit_id = "";
    public $quantity = "";
    public $flat_quantity = "";
    public $delivered_quantity = "";
    public $rate = "";
    public $line_total = "";
    public $batch = "";
    public $warranty_serial = "";
    public $expire_date = "";
    public $grand_line_total = "";
    public $transfer_branch_item_id = "";
    public $transfer_branch_item_size_id = "";
    public $transfer_branch_item_inventory_type_id = "";
    public $transfer_combined_stock_id = "";
    public $transfer_batch = "";
    public $transfer_expire_date = "";
    public $transfer_warranty_serial = "";
    public $storage_rate = "";
}

class ReceiveItem
{
    use ReceiveItemTrait;
}
class ReceiveItemSchema implements \ModelInterface {
    use ReceiveItemTrait;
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

class ReceiveItemView extends ReceiveItem {
    public function __construct()
    {
        $this->quantity = "bill_receive_items.quantity";
        $this->rate = "bill_receive_items.rate";
        $this->line_total = "bill_receive_items.line_total";
        $this->grand_line_total = "bill_receive_items.grand_line_total";
    }
}

class ReceiveItemDocumentView extends ReceiveItem {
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
        $this->id = "bill_receive_items.id";
        $this->unit_id = "bill_receive_items.unit_id";
        $this->document_id = "bill_receive_items.document_id";
        $this->quantity = "bill_receive_items.quantity";
        $this->branch_item_id = "bill_receive_items.branch_item_id";
        $this->flat_quantity = "bill_receive_items.flat_quantity";
        $this->rate = "bill_receive_items.rate";
        $this->line_total = "bill_receive_items.line_total";
        $this->grand_line_total = "bill_receive_items.grand_line_total";
        $this->branch_item_size_id = "bill_receive_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_receive_items.branch_item_inventory_type_id";
        $this->combined_stock_id = "bill_receive_items.combined_stock_id";
        $this->transfer_branch_item_id = "bill_receive_items.transfer_branch_item_id";
        $this->transfer_branch_item_size_id = "bill_receive_items.transfer_branch_item_size_id";
        $this->transfer_branch_item_inventory_type_id = "bill_receive_items.transfer_branch_item_inventory_type_id";
        $this->transfer_combined_stock_id = "bill_receive_items.transfer_combined_stock_id";
        $this->delivered_quantity = "bill_receive_items.delivered_quantity";
        $this->expire_date = "bill_receive_items.expire_date";
        $this->batch = "bill_receive_items.batch";
        $this->transfer_batch = "bill_receive_items.transfer_batch";
        $this->transfer_expire_date = "bill_receive_items.transfer_expire_date";
        $this->warranty_serial = "bill_receive_items.warranty_serial";
        $this->transfer_warranty_serial = "bill_receive_items.transfer_warranty_serial";
        $this->storage_rate = "bill_receive_items.storage_rate";
    }
}

class ReceiveItemPropertyView {
    public $warranty_serial_name = "";
    public $serial_field = "";
    public $transfer_serial_ids = array();

}


class ReceiveItemReportView extends ReceiveItem {
    public $item_name = "items.name as item_name";
    public $item_id = "items.item_id";
    public $default_unit_name = "item_units.unit_name as unit_name";
    public $brand = "brand_tag.tag as brand_name";
    public $group_name = "group_tag.tag as group_name";
    public $category_name = "category_tag.tag as category_name";

    public $time = "documents.time";
    public $issue_date = "bill_receives.issue_date";
    public $document_member_id = "documents.member_id as document_member_id ";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $parts_number = "items.parts_number";
    public $style = "items.style";

    public function __construct()
    {
        $this->storage_rate = "bill_receive_items.storage_rate";
        $this->document_id = "bill_receive_items.document_id";
        $this->delivered_quantity = "bill_receive_items.delivered_quantity";
    }
}
