<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:59 PM
 */

class StockInVoucherOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",46);
        $this->add_element("stock item",47);
    }
    
}