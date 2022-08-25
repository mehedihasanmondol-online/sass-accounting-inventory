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
    }
}

class SaleServiceView extends SaleService {
    public function __construct()
    {
        $this->service_id = "invoice_sale_services.service_id";
        $this->cost = "invoice_sale_services.cost";
    }
}

class SaleServiceDocumentView extends SaleService {

    public $name = "services.name";
    public function __construct()
    {
        $this->service_id = "invoice_sale_services.service_id";
        $this->cost = "invoice_sale_services.cost";
    }
}


class SaleServiceDocumentCustomPropertyView{
    public $name = true;
}
