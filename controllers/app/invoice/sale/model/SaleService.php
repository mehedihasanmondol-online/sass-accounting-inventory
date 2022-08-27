<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 4:57 PM
 */

namespace App\SaleService\Model;

trait SaleServiceTrait{
    public $id = "";
    public $document_id = "";
    public $service_id = "";
    public $cost = "";
    public $last_status_id = "";
    public $last_processor_id = "";

}

class SaleService
{
    use SaleServiceTrait;
}

class SaleServiceSchema implements \ModelInterface {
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

class SaleServiceCopyView extends SaleService {
    public function __construct()
    {
        $this->service_id = "invoice_sale_services.service_id";
        $this->cost = "invoice_sale_services.cost";
        $this->last_status_id = "invoice_sale_services.last_status_id";
    }
}

class SaleServiceView extends SaleService {
    public function __construct()
    {
        $this->service_id = "invoice_sale_services.service_id";
        $this->cost = "invoice_sale_services.cost";
        $this->last_status_id = "invoice_sale_services.last_status_id";
    }
}

class SaleServiceDocumentView extends SaleService {

    public $name = "services.name";
    public $last_status = "case when tags.id is null then 'Not assign' else tags.tag end as last_status";
    public function __construct()
    {
        $this->id = "invoice_sale_services.id";
        $this->service_id = "invoice_sale_services.service_id";
        $this->last_processor_id = "invoice_sale_services.last_processor_id";
        $this->last_status_id = "invoice_sale_services.last_status_id";
        $this->cost = "invoice_sale_services.cost";
    }
}


class SaleServiceDocumentCustomPropertyView{
    public $name = true;
}


class SaleServiceActualReportView extends SaleService {

    public $service_name = "services.name as service_name";
    public $time = "documents.time";
    public $issue_date = "invoice_sales.issue_date";
    public $document_member_id = "documents.member_id as document_member_id ";


    public function __construct()
    {
        $this->cost = "invoice_sale_services.cost";

    }
}
