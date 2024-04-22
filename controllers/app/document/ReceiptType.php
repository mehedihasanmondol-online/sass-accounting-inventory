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
    public function __construct($connection=null,$document_element_and_switch=true)
    {
        $assistant = new CommonAssistant($connection);
        $this->set_document_meta("Transactions",5,"receipt");

        $this->add_document_option("Income",15,"collection",$document_element_and_switch ? ( new ReceiptCollectionOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptCollectionOptionSwitch())->switch_list() : array());
        $this->add_document_option("Expense",16,"payment",$document_element_and_switch ? ( new ReceiptPaymentOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptPaymentOptionSwitch())->switch_list() : array());
        $this->add_document_option("Income from customer",29,"collection_from_customer",$document_element_and_switch ? ( new ReceiptCollectionFromCustomerOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptCollectionFromCustomerOptionSwitch())->switch_list() : array());
        $this->add_document_option("Customer Settlement Discount",53,"customer_balance_adjustment",$document_element_and_switch ? ( new ReceiptCustomerBalanceAdjustmentOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptCustomerBalanceAdjustmentOptionSwitch())->switch_list() : array());
        $this->add_document_option("Supplier Settlement Discount",71,"supplier_balance_adjustment",$document_element_and_switch ? ( new ReceiptSupplierBalanceAdjustmentOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptSupplierBalanceAdjustmentOptionSwitch())->switch_list() : array());
        $this->add_document_option("Expense to supplier",30,"payment_to_supplier",$document_element_and_switch ? ( new ReceiptPaymentToSupplierOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptPaymentToSupplierOptionSwitch())->switch_list() : array());


        $this->add_document_option("Contra voucher",26,"contra",( new ReceiptContraOption())->options,(new ReceiptContraOptionSwitch())->switch_list());
        $this->add_document_option("Contra receive",27,"contra-receive",( new ContraReceiveOption())->options);

//        $this->add_document_option("Income money receipt",36,"collection_money_receipt",array(),array());
//        $this->add_document_option("Expense money receipt",37,"payment_money_receipt",array(),array());
        $this->add_document_option("Income from customer money receipt",38,"collection_from_customer_money_receipt",array(),array());
        $this->add_document_option("Income from recharge money receipt",51,"collection_from_recharge_money_receipt",array(),array());
        $this->add_document_option("Expense of recharge money receipt",52,"payment_of_recharge_money_receipt",array(),array());
//        $this->add_document_option("Expense to supplier money receipt",39,"payment_to_supplier_money_receipt",array(),array());
        $this->add_document_option("Withdrawal expense",47,"withdrawal_expense",( new ReceiptWithdrawalExpenseOption($assistant->crud->connection))->options,(new ReceiptWithdrawalExpenseOptionSwitch())->switch_list());

        $this->add_document_option("Withdrawal expense money receipt",48,"withdrawal_expense_money_receipt",array(),array());

        $this->add_document_option("Income from recharge",49,"collection_from_recharge",( new ReceiptCollectionFromRechargeOption())->options,(new ReceiptCollectionFromRechargeOptionSwitch())->switch_list());
        $this->add_document_option("Expense of recharge",50,"payment_of_recharge",( new ReceiptPaymentOfRechargeOption())->options,(new ReceiptPaymentOfRechargeOptionSwitch())->switch_list());

        $this->add_document_option("Payment to customer",54,"payment_to_customer",$document_element_and_switch ? ( new ReceiptPaymentToCustomerOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptCollectionFromCustomerOptionSwitch())->switch_list() : array());
        $this->add_document_option("Collection from supplier",55,"collection_from_supplier",$document_element_and_switch ? ( new ReceiptCollectionFromSupplierOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptPaymentToSupplierOptionSwitch())->switch_list() : array());
        $this->add_document_option("Payment to customer money receipt",56,"payment_to_customer_money_receipt",array(),array());

        $this->add_document_option("Recurring in",59,"recurring_in",$document_element_and_switch ? ( new ReceiptRecurringInOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptPaymentOptionSwitch())->switch_list() : array());
        $this->add_document_option("Recurring out",60,"recurring_out",$document_element_and_switch ? ( new ReceiptRecurringOutOption($assistant->crud->connection))->options : array(),$document_element_and_switch ? (new ReceiptCollectionOptionSwitch())->switch_list() : array());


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