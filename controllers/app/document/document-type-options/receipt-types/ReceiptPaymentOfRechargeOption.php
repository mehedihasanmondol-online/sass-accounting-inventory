<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:16 AM
 */

class ReceiptPaymentOfRechargeOption
{
    use DocumentElementMetaTrait;

    public function __construct()
    {

        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial") {
            $this->add_element("payment", 127, 'secondary_account');
            $this->add_element("commission amount", 128);
        }
    }
    
}