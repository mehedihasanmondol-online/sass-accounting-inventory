<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 12:44 PM
 */

class SaleContract extends SaleQuotation
{

    public function __construct($connection = null)
    {
        parent::__construct($connection);
        $this->document_type_option_id = 67;
    }

}