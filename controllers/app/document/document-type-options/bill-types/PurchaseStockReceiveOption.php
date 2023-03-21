<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:40 PM
 */

class PurchaseStockReceiveOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("inventory value",134);
        }
        else{
            $this->add_element("stock item",133);
        }




    }

}