<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:00 AM
 */

class StockOutVoucherOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",48);
        $this->add_element("stock item",49);
    }
    
}