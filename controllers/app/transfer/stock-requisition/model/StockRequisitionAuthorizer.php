<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 10:17 AM
 */

namespace Record\StockRequisitionAuthorizer\Model;

trait StockRequisitionAuthorizerTrait{
    public $id = "";
    public $user_id = "";
    public $document_id = "";
    public $time = "";
    public $active = "";
}

class StockRequisitionAuthorizer
{
    use StockRequisitionAuthorizerTrait;
}
class StockRequisitionAuthorizerSchema implements \ModelInterface {
    use StockRequisitionAuthorizerTrait;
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

class StockRequisitionAuthorizerView extends StockRequisitionAuthorizer {
    public function __construct()
    {
        $this->user_id = "stock_requisition_authorizers.user_id";
        $this->id = "stock_requisition_authorizers.id";
        $this->document_id = "stock_requisition_authorizers.document_id";
    }
}
