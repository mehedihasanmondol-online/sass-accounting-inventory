<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:16 AM
 */

class ReceiptCollectionFromRechargeOption
{
    use DocumentElementMetaTrait;

    public function __construct()
    {

        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial") {
            $this->add_element("collection", 125, 'secondary_account');
            $this->add_element("recharge amount", 126);
        }
    }
    
}