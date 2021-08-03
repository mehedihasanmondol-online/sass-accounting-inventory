<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:35 PM
 */

class PurchaseBillOption 
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("transport cost",23);
        $this->add_element("discount",24);
        $this->add_element("vat",25);
        $this->add_element("item",26);
        $this->add_element("stock item",27);
        $this->add_element("Payment",28,'secondary_account');
        $this->add_element("round amount",29);

    }
}