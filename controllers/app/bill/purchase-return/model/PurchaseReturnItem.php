<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 1:01 AM
 */

namespace App\PurchaseReturnItem\Model;

trait PurchaseReturnItemTrait{
    public $id = "";
    public $document_id = "";
    public $challan_id = "";
    public $branch_item_id = "";
    public $unit_id = "";
    public $branch_item_size_id = "";
    public $branch_item_inventory_type_id = "";
    public $combined_stock_id = "";
    public $quantity = "";
    public $flat_quantity = "";
    public $rate = "";
    public $line_total = "";
    public $remark = "";
    public $expire_date = "";
    public $warranty_serial = "";
    public $batch = "";

}

class PurchaseReturnItem
{
    use PurchaseReturnItemTrait;
}

class PurchaseReturnItemSchema implements \ModelInterface {
    use PurchaseReturnItemTrait;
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


class PurchaseReturnItemView extends PurchaseReturnItem {
    public function __construct()
    {
        $this->branch_item_id = "bill_purchase_return_items.branch_item_id";
        $this->quantity = "bill_purchase_return_items.quantity";
        $this->unit_id = "bill_purchase_return_items.unit_id";
        $this->document_id = "bill_purchase_return_items.document_id";
    }
}

class PurchaseReturnItemDocumentView extends PurchaseReturnItem {
    public $brand = "brand_tag.tag as brand";
    public $unit_name = "item_units.unit_name";
    public $name = "items.name";
    public $code = "items.code";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $item_id = "items.item_id";
    public $default_unit_id = "items.default_unit_id";
    public $bangla_item_name = "items.bangla_item_name";
    public $size = "size_tag.tag as size";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $warranty_switch = "items.warranty_switch";
    public $batch_name = "item_batches.batch as batch_name";
    public $challan_member_id = "challan_document.member_id as challan_member_id";
    public function __construct()
    {
        $this->id = "bill_purchase_return_items.id";
        $this->branch_item_id = "bill_purchase_return_items.branch_item_id";
        $this->branch_item_size_id = "bill_purchase_return_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_purchase_return_items.branch_item_inventory_type_id";
        $this->quantity = "bill_purchase_return_items.quantity";
        $this->unit_id = "bill_purchase_return_items.unit_id";
        $this->document_id = "bill_purchase_return_items.document_id";
        $this->flat_quantity = "bill_purchase_return_items.flat_quantity";
        $this->line_total = "bill_purchase_return_items.line_total";
        $this->rate = "bill_purchase_return_items.rate";
        $this->remark = "bill_purchase_return_items.remark";
        $this->expire_date = "bill_purchase_return_items.expire_date";
        $this->warranty_serial = "bill_purchase_return_items.warranty_serial";
        $this->batch = "bill_purchase_return_items.batch";
        $this->challan_id = "bill_purchase_return_items.challan_id";

    }
}

class PurchaseReturnChangeItemDocumentView extends PurchaseReturnItem {
    public $brand = "brand_tag.tag as brand";
    public $unit_name = "item_units.unit_name";
    public $name = "items.name";
    public $code = "items.code";
    public $model_number = "items.model_number";
    public $bag_size = "items.bag_size";
    public $item_id = "items.item_id";
    public $default_unit_id = "items.default_unit_id";
    public $bangla_item_name = "items.bangla_item_name";
    public $size = "size_tag.tag as size";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public function __construct()
    {
        $this->document_id = "bill_purchase_return_items.document_id";
        $this->branch_item_id = "bill_purchase_return_items.branch_item_id";
        $this->quantity = "bill_purchase_return_items.quantity";
        $this->unit_id = "bill_purchase_return_items.unit_id";
        $this->document_id = "bill_purchase_return_items.document_id";
        $this->flat_quantity = "bill_purchase_return_items.flat_quantity";
        $this->line_total = "bill_purchase_return_items.line_total";
        $this->rate = "bill_purchase_return_items.rate";
        $this->remark = "bill_purchase_return_items.remark";

    }
}


class PurchaseReturnItemBasicView {
    public $document_id = "bill_purchase_return_items.document_id";

}
class PurchaseReturnItemPropertyView{
    public $warranty_serial_name = true;
    public $warranty_serial_ids = "";

}
