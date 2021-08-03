<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:40 PM
 */

class PurchaseReturnOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",30);
        $this->add_element("stock item",31);
        $this->add_element("Return fine",32);
        $this->add_element("collection",33,'secondary_account');
        $this->add_element("round amount",34);

    }

}