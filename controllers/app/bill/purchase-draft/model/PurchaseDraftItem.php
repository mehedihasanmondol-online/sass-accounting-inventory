<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:25 AM
 */

namespace App\PurchaseDraftItem\Model;


use App\PurchaseItem\Model\PurchaseItemTrait;

class PurchaseDraftItem
{
    use PurchaseItemTrait;

}
class PurchaseDraftItemSchema implements \ModelInterface {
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

class PurchaseDraftItemView extends PurchaseDraftItem {
    public function __construct()
    {
        $this->quantity = "bill_draft_purchase_items.quantity";
        $this->rate = "bill_draft_purchase_items.rate";
        $this->line_total = "bill_draft_purchase_items.line_total";
        $this->vat = "bill_draft_purchase_items.vat";
        $this->grand_line_total = "bill_draft_purchase_items.grand_line_total";
    }
}

class PurchaseDraftCopyItemView extends PurchaseDraftItem {
    public function __construct()
    {


        $this->unit_id = "bill_draft_purchase_items.unit_id";
        $this->id = "bill_draft_purchase_items.id";
        $this->branch_item_size_id = "bill_draft_purchase_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_draft_purchase_items.branch_item_inventory_type_id";
        $this->combined_stock_id = "bill_draft_purchase_items.combined_stock_id";
        $this->document_id = "bill_draft_purchase_items.document_id";
        $this->quantity = "bill_draft_purchase_items.quantity";
        $this->branch_item_id = "bill_draft_purchase_items.branch_item_id";
        $this->flat_quantity = "bill_draft_purchase_items.flat_quantity";
        $this->rate = "bill_draft_purchase_items.rate";
        $this->line_total = "bill_draft_purchase_items.line_total";
        $this->vat = "bill_draft_purchase_items.vat";
        $this->grand_line_total = "bill_draft_purchase_items.grand_line_total";
        $this->return_quantity = "bill_draft_purchase_items.return_quantity";
        $this->expire_date = "bill_draft_purchase_items.expire_date";
        $this->batch = "bill_draft_purchase_items.batch";
        $this->warranty_serial = "bill_draft_purchase_items.warranty_serial";
        $this->delivered_quantity = "bill_draft_purchase_items.delivered_quantity";
        $this->canceled_quantity = "bill_draft_purchase_items.canceled_quantity";
        $this->shipment_item_row_id = "bill_draft_purchase_items.shipment_item_row_id";
        
        
    }
}

class PurchaseItemDocumentView extends PurchaseDraftItem {
    public $brand = "brand_tag.tag as brand";
    public $unit_name = "item_units.unit_name";
    public $default_unit_name = "default_unit_info.unit_name as default_unit_name";
    public $name = "items.name";
    public $bangla_item_name = "items.bangla_item_name";
    public $default_unit_id = "items.default_unit_id";
    public $item_id = "items.item_id";
    public $document_member_id = "documents.member_id as document_member_id";
    public function __construct()
    {
        $this->unit_id = "bill_draft_purchase_items.unit_id";
        $this->branch_item_size_id = "bill_draft_purchase_items.branch_item_size_id";
        $this->branch_item_inventory_type_id = "bill_draft_purchase_items.branch_item_inventory_type_id";
        $this->quantity = "bill_draft_purchase_items.quantity";
        $this->branch_item_id = "bill_draft_purchase_items.branch_item_id";
        $this->flat_quantity = "bill_draft_purchase_items.flat_quantity";
        $this->rate = "bill_draft_purchase_items.rate";
        $this->line_total = "bill_draft_purchase_items.line_total";
        $this->vat = "bill_draft_purchase_items.vat";
        $this->grand_line_total = "bill_draft_purchase_items.grand_line_total";
        $this->return_quantity = "bill_draft_purchase_items.return_quantity";
        $this->warranty_serial = "bill_draft_purchase_items.warranty_serial";

    }
}

class PurchaseItemDocumentCustomPropertyView{
    public $return_possibility = 0;
    public $line_action = 0;
    public $adjustable_quantity = 0;
    public $undelivered_bonus_quantity = 0;
    public $selected_unit_adjustable_quantity = 0;
    public $selected_unit_bonus_quantity = 0;
}