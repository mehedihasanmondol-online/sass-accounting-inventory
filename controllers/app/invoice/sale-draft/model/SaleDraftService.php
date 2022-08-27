<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:25 AM
 */

namespace App\SaleDraftService\Model;


use App\SaleService\Model\SaleServiceTrait;

class SaleDraftService
{
    use SaleServiceTrait;
}
class SaleDraftServiceSchema implements \ModelInterface {
    use SaleServiceTrait;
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

class SaleDraftServiceView extends SaleDraftService {
    public function __construct()
    {
        $this->cost = "invoice_draft_sale_services.cost";
        $this->service_id = "invoice_draft_sale_services.service_id";
        $this->last_status_id = "invoice_draft_sale_services.last_status_id";
    }
}
class SaleDraftCopyServiceView extends SaleDraftService {
    public function __construct()
    {
        $this->cost = "invoice_draft_sale_services.cost";
        $this->service_id = "invoice_draft_sale_services.service_id";
        $this->last_status_id = "invoice_draft_sale_services.last_status_id";
    }
}

class SaleServiceDocumentView extends SaleDraftService {
    public $name = "services.name";
    public $last_status = "case when tags.id is null then 'Not assign' else tags.tag end as last_status";
    public function __construct()
    {
        $this->cost = "invoice_draft_sale_services.cost";
        $this->service_id = "invoice_draft_sale_services.service_id";
        $this->last_status_id = "invoice_draft_sale_services.last_status_id";
    }
}

class SaleServiceDocumentCustomPropertyView{
    public $name = true;
}
