<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:13 AM
 */

class ReceiptType implements DocumentTypeMeta
{
    public $assistant;
    use DocumentTypeMetaTrait;
    public function __construct($connection=null,$document_element_and_switch=true)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->set_document_meta("Transactions",5,"receipt");

        $this->add_document_option("Income",15,"collection",$document_element_and_switch ? ( new ReceiptCollectionOption($this->assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptCollectionOptionSwitch())->switch_list() : array());
        $this->add_document_option("Expense",16,"payment",$document_element_and_switch ? ( new ReceiptPaymentOption($this->assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptPaymentOptionSwitch())->switch_list() : array());
        $this->add_document_option("Income from customer",29,"collection_from_customer",$document_element_and_switch ? ( new ReceiptCollectionFromCustomerOption($this->assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptCollectionFromCustomerOptionSwitch())->switch_list() : array());
        $this->add_document_option("Expense to supplier",30,"payment_to_supplier",$document_element_and_switch ? ( new ReceiptPaymentToSupplierOption($this->assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptPaymentToSupplierOptionSwitch())->switch_list() : array());

        $this->add_document_option("Contra voucher",26,"contra",( new ReceiptContraOption())->options,(new ReceiptContraOptionSwitch())->switch_list());
        $this->add_document_option("Contra receive",27,"contra-receive",( new ContraReceiveOption())->options);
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