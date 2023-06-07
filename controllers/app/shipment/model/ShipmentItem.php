<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:25 AM
 */

namespace App\ShipmentItem\Model;

trait ShipmentItemTrait{
    public $id = "";
    public $shipment_id = "";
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
}

class ShipmentItem
{
    use ShipmentItemTrait;
}
class ShipmentItemSchema implements \ModelInterface {
    use ShipmentItemTrait;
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

class ShipmentItemView extends ShipmentItem {
    public $item_name = "items.name as item_name";
    public function __construct()
    {
        $this->shipment_id = "shipment_items.shipment_id";
        $this->id = "shipment_items.id";
        $this->item_id = "shipment_items.item_id";
        $this->quantity = "shipment_items.quantity";
        $this->size_id = "shipment_items.size_id";
        $this->inventory_type_id = "shipment_items.inventory_type_id";
        $this->unit_id = "shipment_items.unit_id";
        $this->ctn_number = "shipment_items.ctn_number";
        $this->shipping_mark = "shipment_items.shipping_mark";
        $this->weight = "shipment_items.weight";
        $this->cmb = "shipment_items.cmb";
        $this->quantity = "shipment_items.quantity";
        $this->time = "shipment_items.time";
        $this->china_name = "shipment_items.china_name";
        $this->tracking_number = "shipment_items.tracking_number";
    }
}

class ShipmentItemDraftView extends ShipmentItem {
    public $branch_item_id = "branch_items.branch_item_id";
    public function __construct()
    {
        $this->id = "shipment_items.id";
        $this->shipment_id = "shipment_items.shipment_id";
        $this->item_id = "shipment_items.item_id";
        $this->quantity = "shipment_items.quantity";
        $this->size_id = "shipment_items.size_id";
        $this->inventory_type_id = "shipment_items.inventory_type_id";
        $this->unit_id = "shipment_items.unit_id";
        $this->ctn_number = "shipment_items.ctn_number";
        $this->shipping_mark = "shipment_items.shipping_mark";
        $this->weight = "shipment_items.weight";
        $this->cmb = "shipment_items.cmb";
        $this->quantity = "shipment_items.quantity";
        $this->china_name = "shipment_items.china_name";
        $this->tracking_number = "shipment_items.tracking_number";
    }
}


class ShipmentItemDataTableView extends ShipmentItem {
    public $item_name = "items.name as item_name";
    public function __construct()
    {
        $this->id = "shipment_items.id";
        $this->time = "shipment_items.time";
        $this->ctn_number = "shipment_items.ctn_number";
        $this->shipping_mark = "shipment_items.shipping_mark";
        $this->weight = "shipment_items.weight";
        $this->cmb = "shipment_items.cmb";
        $this->quantity = "shipment_items.quantity";
        $this->status = "shipment_items.status";
        $this->tracking_number = "shipment_items.tracking_number";
        $this->china_name = "shipment_items.china_name";


    }
}
