<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\Shipment\Model;

trait ShipmentTrait{
    public $id = "";
    public $branch_id = "";
    public $name = "";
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
    public $active  = "";
    public $time  = "";
    public $status  = "";
    public $transfer  = "";
    public $total_sale  = "";
    public $status_text  = "";
}

class Shipment
{
    use ShipmentTrait;
}

class ShipmentSchema implements \ModelInterface {
    use ShipmentTrait;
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

class ShipmentView extends Shipment {
    public $branch_name = "branches.name as branch_name";
    public function __construct()
    {
        $this->id = "shipments.id";
        $this->branch_id = "shipments.branch_id";
        $this->name = "shipments.name";
        $this->tracking_number = "shipments.tracking_number";
        $this->cnf_cost = "shipments.cnf_cost";
        $this->customs_duty_cost = "shipments.customs_duty_cost";
        $this->air_freight_cost = "shipments.air_freight_cost";
        $this->lc_charge = "shipments.lc_charge";
        $this->lc_value = "shipments.lc_value";
        $this->international_transport_cost = "shipments.international_transport_cost";
        $this->international_warehouse_cost = "shipments.international_warehouse_cost";
        $this->local_transport_cost = "shipments.local_transport_cost";
        $this->local_office_cost  = "shipments.local_office_cost ";
        $this->local_labor_cost  = "shipments.local_labor_cost";
        $this->other_cost = "shipments.other_cost";
        $this->active = "shipments.active";
        $this->time = "shipments.time";
        $this->transfer = "shipments.transfer";
        $this->total_sale = "shipments.total_sale";
        $this->status = "shipments.status";
        $this->status_text = "shipments.status_text";
    }
}

class ShipmentDataTableView extends Shipment {
    public function __construct()
    {
        $this->name = "shipments.name";
        $this->id = "shipments.id";
        $this->active = "shipments.active";
        $this->time = "shipments.time";
        $this->transfer = "shipments.transfer";
        $this->status = "shipments.status";
        $this->status_text = "shipments.status_text";


    }
}

class ShipmentPropertyView extends ShipmentView {
    public $items = true;
    public $sale = true;
    public $profit = true;
    public $total_cost = true;

}
