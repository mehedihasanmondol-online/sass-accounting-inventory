<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 4:57 PM
 */

namespace App\SaleServiceProcessStatus\Model;

trait SaleServiceProcessStatusTrait{
    public $id = "";
    public $document_id = "";
    public $sale_service_id = "";
    public $status_id = "";
    public $user_id = "";
    public $time = "";

}

class SaleServiceProcessStatus
{
    use SaleServiceProcessStatusTrait;
}

class SaleServiceProcessStatusSchema implements \ModelInterface {
    use SaleServiceProcessStatusTrait;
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

class SaleServiceProcessStatusDocumentView extends SaleServiceProcessStatus {

    public $service_name = "services.name as service_name";
    public $process_status = "tags.tag as process_status";
    public $processor_name = "profiles.name as processor_name";

    public function __construct()
    {
        $this->time = "invoice_sale_service_process_status.time";
    }
}
