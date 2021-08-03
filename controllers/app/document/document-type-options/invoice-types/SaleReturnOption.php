<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:04 PM
 */

class SaleReturnOption 
{
    use DocumentElementMetaTrait;

    public function __construct()
    {
        $this->add_element("item",8);
        $this->add_element("stock item",9);
        $this->add_element("fine",10);
        $this->add_element("payment",11,'secondary_account');
        $this->add_element("round amount",12);
    }
}