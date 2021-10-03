<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/3/2021
 * Time: 8:56 AM
 */

class ContraReceiveOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("amount",77,'secondary_account');
    }
}