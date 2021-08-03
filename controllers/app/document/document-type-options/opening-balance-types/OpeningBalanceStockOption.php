<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:26 AM
 */

class OpeningBalanceStockOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",58);
        $this->add_element("stock",59);
    }

   
}