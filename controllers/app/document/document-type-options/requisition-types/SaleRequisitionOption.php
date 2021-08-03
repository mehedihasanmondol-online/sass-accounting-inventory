<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:56 PM
 */

class SaleRequisitionOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",44);
        $this->add_element("stock item",45);
    }
    
}