<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:43 PM
 */

class TransferBillOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",35);
        $this->add_element("stock item",36);
        $this->add_element("transport cost",37);
        $this->add_element("round amount",38);

    }

}