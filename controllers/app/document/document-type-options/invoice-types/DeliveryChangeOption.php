<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:10 PM
 */

class DeliveryChangeOption 
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("change item",13);
            $this->add_element("change new item",15);
            $this->add_element("payment",17,'secondary_account');
            $this->add_element("collection",18,'secondary_account');
            $this->add_element("customer round amount",19);
            $this->add_element("company round amount",20);
        }
        else{
            $this->add_element("change stock item",14);
            $this->add_element("change stock new item",16);
        }

    }

}