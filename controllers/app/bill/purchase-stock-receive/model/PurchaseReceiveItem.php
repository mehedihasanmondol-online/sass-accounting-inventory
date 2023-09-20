<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 1:01 AM
 */

namespace App\PurchaseReceiveItem\Model;

trait PurchaseReceiveItemTrait{
    public $id = "";
    public $document_id = "";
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
    public $batch = "";
    public $expire_date = "";
    public $warranty_serial = "";
    public $warranty_expire = "";
    public $return_quantity = "";
    public $shipment_item_row_id = "";

}

class PurchaseReceiveItem
{
    use PurchaseReceiveItemTrait;
}

class PurchaseReceiveItemSchema implements \ModelInterface {
    use PurchaseReceiveItemTrait;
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


class PurchaseReceiveItemView extends PurchaseReceiveItem {
    public function __construct()
    {
        $this->branch_item_id = "bill_purchase_receive_items.branch_item_id";
        $this->quantity = "bill_purchase_receive_items.quantity";
        $this->unit_id = "bill_purchase_receive_items.unit_id";
        $this->document_id = "bill_purchase_receive_items.document_id";
    }
}

class PurchaseReceiveItemDocumentView extends PurchaseReceiveItem {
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
    public $purchase_document_id = "bill_purchase_receives.document_id_of as purchase_document_id";
    public function __construct()
    {
        $this->id = "bill_purchase_receive_items.id";
        $this->branch_item_id = "bill_purchase_receive_items.branch_item_id";
        $this->branch_item_size_id = "bill_purchase_receive_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_purchase_receive_items.branch_item_inventory_type_id";
        $this->quantity = "bill_purchase_receive_items.quantity";
        $this->unit_id = "bill_purchase_receive_items.unit_id";
        $this->document_id = "bill_purchase_receive_items.document_id";
        $this->flat_quantity = "bill_purchase_receive_items.flat_quantity";
        $this->line_total = "bill_purchase_receive_items.line_total";
        $this->rate = "bill_purchase_receive_items.rate";
        $this->remark = "bill_purchase_receive_items.remark";
        $this->expire_date = "bill_purchase_receive_items.expire_date";
        $this->batch = "bill_purchase_receive_items.batch";
        $this->warranty_serial = "bill_purchase_receive_items.warranty_serial";
        $this->shipment_item_row_id = "bill_purchase_receive_items.shipment_item_row_id";

    }
}

class PurchaseReturnChangeItemDocumentView extends PurchaseReceiveItem {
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
        $this->document_id = "bill_purchase_receive_items.document_id";
        $this->branch_item_id = "bill_purchase_receive_items.branch_item_id";
        $this->quantity = "bill_purchase_receive_items.quantity";
        $this->unit_id = "bill_purchase_receive_items.unit_id";
        $this->document_id = "bill_purchase_receive_items.document_id";
        $this->flat_quantity = "bill_purchase_receive_items.flat_quantity";
        $this->line_total = "bill_purchase_receive_items.line_total";
        $this->rate = "bill_purchase_receive_items.rate";
        $this->remark = "bill_purchase_receive_items.remark";

    }
}


class PurchaseReceiveItemBasicView {
    public $document_id = "bill_purchase_receive_items.document_id";

}
class PurchaseReceiveItemPropertyView{
    public $warranty_serial_name = true;
    public $warranty_serial_ids = "";

}

class PurchaseReceiveItemReturnableView extends PurchaseReceiveItem {
    public $member_id = "documents.member_id";
    public $sale_document_id = "bill_purchase_receives.document_id_of as sale_document_id";
    public $item_id = "items.item_id";
    public $time = "documents.time";
    public $default_unit_id = "items.default_unit_id";
    public $unit_name = "item_units.unit_name";
    public $size = "size_tag.tag as size";
    public $inventory_type = "inventory_type_tag.tag as inventory_type";
    public $adjustable_quantity = "bill_purchase_receive_items.flat_quantity - bill_purchase_receive_items.return_quantity as adjustable_quantity";
    public $batch_name = "item_batches.batch as batch_name";
    public $warranty_switch = "items.warranty_switch";
    public $warranty_day = "items.warranty_day";
    public function __construct()
    {
        $this->id = "bill_purchase_receive_items.id";
        $this->branch_item_id = "bill_purchase_receive_items.branch_item_id";
        $this->document_id = "bill_purchase_receive_items.document_id";
        $this->quantity = "bill_purchase_receive_items.quantity";
        $this->unit_id = "bill_purchase_receive_items.unit_id";
        $this->rate = "bill_purchase_receive_items.rate";
        $this->branch_item_size_id = "bill_purchase_receive_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_purchase_receive_items.branch_item_inventory_type_id";
        $this->batch = "bill_purchase_receive_items.batch";
        $this->expire_date = "bill_purchase_receive_items.expire_date";
        $this->warranty_serial = "bill_purchase_receive_items.warranty_serial";
        $this->warranty_expire = "bill_purchase_receive_items.warranty_expire";
    }
}
class PurchaseReceiveItemReturnableCustomPropertyView {
    public $selected_unit_adjustable_quantity = 0;
    public $warranty_serials = array();
    public $warranty_days_remain = "";
}
