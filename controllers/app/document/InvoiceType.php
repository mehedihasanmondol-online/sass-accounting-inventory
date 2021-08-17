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
        $this->set_document_meta("Invoice",1,"invoice");

        $this->add_document_option("Sales invoice",1,"sale",( new SaleInvoiceOption())->options);
        $this->add_document_option("Sales return",2,"return",(new SaleReturnOption())->options);
        $this->add_document_option("Delivery challan",3,"challan",(new DelivleryChallanOption())->options);
        $this->add_document_option("Change",4,"change",(new DeliveryChangeOption())->options);
        $this->add_document_option("Undelivered cancel",5,"cancel",(new UndeliveredCancelOption())->options);
        $this->add_document_option("Undelivered sale",20,"undelivered",(new UndeliveredSaleOption())->options);
        $this->add_document_option("Sale draft",21,"draft",(new UndeliveredSaleOption())->options);
    }

    function set_document_meta($name, $id,$label)
    {
        // TODO: Implement set_document_meta() method.
        $this->set_meta($name,$id,$label);
    }
    function add_document_option($name, $id,$label,$options=array())
    {
        // TODO: Implement add_document_option() method.
        $this->add_option($name,$id,$label,$options);
    }
}
