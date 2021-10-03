<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:13 AM
 */

class ReceiptType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Receipt",5,"receipt");

        $this->add_document_option("Collection",15,"collection",( new ReceiptCollectionOption())->options);
        $this->add_document_option("Payment",16,"payment",( new ReceiptPaymentOption())->options);
        $this->add_document_option("Contra",26,"contra",( new ReceiptContraOption())->options);
        $this->add_document_option("Contra receive",27,"contra-receive",( new ContraReceiveOption())->options);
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