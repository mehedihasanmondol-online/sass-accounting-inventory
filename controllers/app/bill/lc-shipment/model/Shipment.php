<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:10 PM
 */

namespace App\LCShipment\Model;

trait LCShipmentTrait{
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
    public $supplier_id  = "";
    public $exchange_currency  = "";
    public $exchange_rate  = "";
    public $issue_date  = "";
    public $dhl  = "";
}

class LCShipment
{
    use LCShipmentTrait;
}

class lc_shipment_chema implements \ModelInterface {
    use LCShipmentTrait;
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

class LCShipmentView extends LCShipment {
    public $member_id = "documents.member_id";
    public $document_id = "documents.document_id";
    public function __construct()
    {
        $this->id = "lc_shipments.id";
        $this->branch_id = "lc_shipments.branch_id";
        $this->name = "lc_shipments.name";
        $this->tracking_number = "lc_shipments.tracking_number";
        $this->cnf_cost = "lc_shipments.cnf_cost";
        $this->customs_duty_cost = "lc_shipments.customs_duty_cost";
        $this->air_freight_cost = "lc_shipments.air_freight_cost";
        $this->lc_charge = "lc_shipments.lc_charge";
        $this->lc_value = "lc_shipments.lc_value";
        $this->international_transport_cost = "lc_shipments.international_transport_cost";
        $this->international_warehouse_cost = "lc_shipments.international_warehouse_cost";
        $this->local_transport_cost = "lc_shipments.local_transport_cost";
        $this->local_office_cost  = "lc_shipments.local_office_cost ";
        $this->local_labor_cost  = "lc_shipments.local_labor_cost";
        $this->other_cost = "lc_shipments.other_cost";
        $this->active = "lc_shipments.active";
        $this->time = "lc_shipments.time";
        $this->transfer = "lc_shipments.transfer";
        $this->total_sale = "lc_shipments.total_sale";
        $this->status = "lc_shipments.status";
        $this->status_text = "lc_shipments.status_text";
        $this->supplier_id = "lc_shipments.supplier_id";
        $this->exchange_currency = "lc_shipments.exchange_currency";
        $this->exchange_rate = "lc_shipments.exchange_rate";
        $this->issue_date = "lc_shipments.issue_date";
        $this->dhl = "lc_shipments.dhl";
    }
}
class LCShipmentReportView extends LCShipment {
    public $supplier_name = "supplier_profile.name as supplier_name";
    public $document_member_id = "documents.member_id as document_member_id ";
    public $total_quantity = "(select sum(quantity) as total_quantity 
     from lc_shipment_items 
     where lc_shipment_items.shipment_id = lc_shipments.id  
     ) as total_quantity";

    public $total_price = "(select sum(lc_price) as total_price 
     from lc_shipment_items 
     where lc_shipment_items.shipment_id = lc_shipments.id  
     ) as total_price";

    public $total_container = "(select count(id) as total_container 
     from lc_shipment_items 
     where lc_shipment_items.shipment_id = lc_shipments.id  
     ) as total_container";

    public $total_claim = "(select count(id) as total_claim 
     from lc_shipment_items 
     where lc_shipment_items.shipment_id = lc_shipments.id  and claim != ''
     ) as total_claim";


    public function __construct()
    {
        $this->time = "documents.time";
        $this->name = "lc_shipments.name as lc_number";
        $this->exchange_rate = "lc_shipments.exchange_rate";
        $this->exchange_currency = "lc_shipments.exchange_currency";
        $this->status_text = "lc_shipments.status_text";
        $this->issue_date = "lc_shipments.issue_date";
        $this->dhl = "lc_shipments.dhl";
        $this->id = "lc_shipments.id";

    }
}

class LCShipmentDataTableView extends LCShipment {
    public $supplier_name = "profiles.name as supplier_name";
    public function __construct()
    {
        $this->name = "lc_shipments.name";
        $this->id = "lc_shipments.id";
        $this->active = "lc_shipments.active";
        $this->time = "lc_shipments.time";
        $this->transfer = "lc_shipments.transfer";
        $this->status = "lc_shipments.status";
        $this->status_text = "lc_shipments.status_text";
        $this->exchange_currency = "lc_shipments.exchange_currency";
        $this->exchange_rate = "lc_shipments.exchange_rate";
        $this->issue_date = "lc_shipments.issue_date";
        $this->dhl = "lc_shipments.dhl";


    }
}

class LCShipmentPropertyView extends LCShipmentView {
    public $items = true;
    public $sale = true;
    public $profit = true;
    public $total_cost = true;

}
