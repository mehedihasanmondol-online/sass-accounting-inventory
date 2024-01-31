<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:43 PM
 */

class RequisitionChallanOutOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("Purchase price or inventory value",164);
        }
        else{
            $this->add_element("stock item",165);
        }


    }

}