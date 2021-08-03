<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:48 PM
 */

class DamageOutOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("item",42);
        $this->add_element("stock item",43);

    }
}