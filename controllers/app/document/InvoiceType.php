<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 12:19 PM
 */

class InvoiceType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Invoice",1);

        $this->add_document_option("Sales invoice",1,( new SaleInvoiceOption())->options);
        $this->add_document_option("Sales return",2,(new SaleReturnOption())->options);
        $this->add_document_option("Delivery challan",3,(new DeliveryChangeOption())->options);
        $this->add_document_option("Change",4,(new DeliveryChangeOption())->options);
        $this->add_document_option("Undelivered cancel",5,(new UndeliveredCancelOption())->options);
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
