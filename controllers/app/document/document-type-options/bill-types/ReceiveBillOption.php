<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:46 PM
 */

class ReceiveBillOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",39);
        $this->add_element("stock item",40);
        $this->add_element("round amount",41);

    }

}