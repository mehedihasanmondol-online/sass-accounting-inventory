<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:19 AM
 */

class ReceiptPaymentOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",56,'secondary_account');
        $this->add_element("payment",57,'secondary_account');
    }

   
}