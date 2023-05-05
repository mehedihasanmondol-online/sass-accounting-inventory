<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:12 AM
 */

namespace App\PurchaseDraftCustomField\Model;


use App\PurchaseCustomField\Model\PurchaseCustomFieldTrait;

class PurchaseDraftCustomField
{
    use PurchaseCustomFieldTrait;
}

class PurchaseDraftCustomFieldSchema implements \ModelInterface {
    use PurchaseCustomFieldTrait;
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


class PurchaseDraftCustomFieldView extends PurchaseDraftCustomField {
    public function __construct()
    {
        $this->ctn_number = "bill_draft_purchase_custom_fields.ctn_number";
        $this->document_id = "bill_draft_purchase_custom_fields.document_id";
        $this->shipping_mark = "bill_draft_purchase_custom_fields.shipping_mark";
        $this->weight = "bill_draft_purchase_custom_fields.weight";
        $this->cmb = "bill_draft_purchase_custom_fields.cmb";
        $this->tracking_number = "bill_draft_purchase_custom_fields.tracking_number";
        
        $this->cnf_cost = "bill_draft_purchase_custom_fields.cnf_cost";
        $this->customs_duty_cost = "bill_draft_purchase_custom_fields.customs_duty_cost";
        $this->air_freight_cost = "bill_draft_purchase_custom_fields.air_freight_cost";
        $this->lc_charge = "bill_draft_purchase_custom_fields.lc_charge";
        $this->lc_value = "bill_draft_purchase_custom_fields.lc_value";
        $this->international_transport_cost = "bill_draft_purchase_custom_fields.international_transport_cost";
        $this->international_warehouse_cost = "bill_draft_purchase_custom_fields.international_warehouse_cost";
        $this->local_transport_cost = "bill_draft_purchase_custom_fields.local_transport_cost";
        $this->local_office_cost  = "bill_draft_purchase_custom_fields.local_office_cost ";
        $this->local_labor_cost  = "bill_draft_purchase_custom_fields.local_labor_cost";
        $this->other_cost = "bill_draft_purchase_custom_fields.other_cost";
    }
}

class PurchaseDraftCustomFieldCopyView extends PurchaseDraftCustomFieldView {
    public function __construct()
    {
        parent::__construct();
        $this->document_id = "";
    }
}




class PurchaseDraftCustomFieldDocumentView extends PurchaseDraftCustomFieldView {
    public $receiver_id = "documents.receiver_id";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option as document_type_option";


}

class PurchaseDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $coordinator_ids = "";
    public $items = array();
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_issue_date = "";
}

class PurchaseDraftCustomFieldBasicView extends PurchaseDraftCustomField {
    public $company_name = "customer_profile.name as receiver_name";
    public $flag = "creator_profile.name as flag";
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->document_id = "bill_draft_purchases.document_id";
    }
}
