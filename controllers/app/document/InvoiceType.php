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
        $this->set_document_meta("Sales",1,"invoice");

        $this->add_document_option("Invoice",1,"sale",( new SaleInvoiceOption())->options,(new SaleInvoiceOptionSwitch())->switch_list());
        $this->add_document_option("Draft invoice",21,"draft",(new UndeliveredSaleOption())->options,(new SaleDraftOptionSwitch())->switch_list());
        $this->add_document_option("Delivery challan",3,"challan",(new DelivleryChallanOption())->options,(new DeliveryChallanOptionSwitch())->switch_list());
        $this->add_document_option("Sales return",2,"return",(new SaleReturnOption())->options,(new SaleReturnOptionSwitch())->switch_list());
        $this->add_document_option("Changes memo",4,"change",(new DeliveryChangeOption())->options,(new DeliveryChangeOptionSwitch())->switch_list());
        $this->add_document_option("Undelivered",20,"undelivered",(new UndeliveredSaleOption())->options);
        $this->add_document_option("Cancel",5,"cancel",(new UndeliveredCancelOption())->options,(new UndeliveredCancelOptionSwitch())->switch_list());
        $this->add_document_option("Invoice money receipt",31,"invoice_money_receipt",array(),array());
        $this->add_document_option("Change money receipt",32,"change_money_receipt",array(),array());
        $this->add_document_option("Sale order",44,"sale_order");
        $this->add_document_option("Requisition",45,"requisition");
        $this->add_document_option("Quotation",46,"quotation",(new UndeliveredSaleOption())->options,(new SaleQuotationOptionSwitch())->switch_list());
        $this->add_document_option("Sales contract",67,"sales_contract",(new UndeliveredSaleOption())->options,(new SaleQuotationOptionSwitch())->switch_list());
        $this->add_document_option("Proforma invoice",68,"master_pi",(new UndeliveredSaleOption())->options,(new SaleQuotationOptionSwitch())->switch_list());


//        $this->add_document_option("Sale return money receipt",35,"sale_return_money_receipt",array(),array());


    }

    function set_document_meta($name, $id,$label)
    {
        // TODO: Implement set_document_meta() method.
        $this->set_meta($name,$id,$label);
    }
    function add_document_option($name, $id,$label,$options=array(),$switches=array())
    {
        // TODO: Implement add_document_option() method.
        $this->add_option($name,$id,$label,$options,$switches);
    }
}
