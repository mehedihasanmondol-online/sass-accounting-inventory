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
        $this->set_document_meta("Bill",2);

        $this->add_document_option("Purchase bill",6,( new PurchaseBillOption())->options);
        $this->add_document_option("Purchase return",7,(new PurchaseReturnOption())->options);
        $this->add_document_option("Transfer voucher",8,(new TransferBillOption())->options);
        $this->add_document_option("Received voucher",9,(new ReceiveBillOption())->options);
        $this->add_document_option("Damage out",10,(new DamageOutOption())->options);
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