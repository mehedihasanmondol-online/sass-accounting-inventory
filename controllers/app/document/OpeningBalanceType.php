<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:23 AM
 */

class OpeningBalanceType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Opening balance",6);

        $this->add_document_option("stock",17,( new OpeningBalanceStockOption())->options);
        $this->add_document_option("user",18,( new OpeningBalanceUserOption())->options);
        $this->add_document_option("bank cash",19,( new OpeningBalanceBankCashOption())->options);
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