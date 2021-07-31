<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:50 PM
 */

class RequisitionType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Requisition",3);

        $this->add_document_option("Sale requisition",11,( new SaleRequisitionOption())->options);
        $this->add_document_option("Stock in voucher",12,(new StockInVoucherOption())->options);
        $this->add_document_option("Stock out voucher",13,(new StockOutVoucherOption())->options);

    }

    function set_document_meta($name, $id)
    {
        // TODO: Implement set_document_meta() method.
        $this->set_meta($name,$id);
    }
    function add_document_option($name, $id,$options=array())
    {
        // TODO: Implement add_document_option() method.
        $this->add_option($name,$id,$options);
    }
}