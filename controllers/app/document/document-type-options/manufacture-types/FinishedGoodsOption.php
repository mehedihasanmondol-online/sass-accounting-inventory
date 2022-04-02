<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:05 AM
 */

class FinishedGoodsOption 
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("Raw materials",50);
            $this->add_element("Finished goods",52);
            $this->add_element("Pipeline",110);
        }
        else{
            $this->add_element("Raw materials stock",51);
            $this->add_element("Finished goods stock",53);
            $this->add_element("Pipeline stock",111);
        }


    }

}