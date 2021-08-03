<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:31 PM
 */

class BillType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Bill",2,"bill");

        $this->add_document_option("Purchase bill",6,"purchase",( new PurchaseBillOption())->options);
        $this->add_document_option("Purchase return",7,"return",(new PurchaseReturnOption())->options);
        $this->add_document_option("Transfer voucher",8,"transfer",(new TransferBillOption())->options);
        $this->add_document_option("Received voucher",9,"receiver",(new ReceiveBillOption())->options);
        $this->add_document_option("Damage out",10,"damage",(new DamageOutOption())->options);
    }

    function set_document_meta($name, $id, $label)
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