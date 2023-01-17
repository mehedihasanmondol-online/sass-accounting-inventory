<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:19 AM
 */

class ReceiptWithdrawalExpenseOption
{
    public $assistant;

    use DocumentElementMetaTrait;

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial") {
            $this->add_element("payment", 124, 'secondary_account');
        }
    }

   
}