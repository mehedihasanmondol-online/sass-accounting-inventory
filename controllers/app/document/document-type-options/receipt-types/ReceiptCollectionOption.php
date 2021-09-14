<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:16 AM
 */

class ReceiptCollectionOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",54,'secondary_account');
        $this->add_element("collection",55,'secondary_account');

    }
    
}