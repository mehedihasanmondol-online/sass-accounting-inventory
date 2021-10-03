<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/3/2021
 * Time: 8:45 AM
 */

class ReceiptContraOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("amount",76,'secondary_account');
    }
}