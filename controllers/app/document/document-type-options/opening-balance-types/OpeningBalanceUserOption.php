<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:27 AM
 */

class OpeningBalanceUserOption 
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_element("balance",60);
    }

  
}