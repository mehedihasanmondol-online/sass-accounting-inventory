<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:30 AM
 */

class OpeningBalanceBankCashOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("balance",61,'secondary_account');
    }
    
}