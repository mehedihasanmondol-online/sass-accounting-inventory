<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:05 AM
 */

class RefurbishedToFinishGoodsOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("Material purchase price",117);
            $this->add_element("Finish goods",118);

            $this->add_element("Labor cost",147);
            $this->add_element("Transport cost",148);
            $this->add_element("Other cost",149);
        }
        else{
            $this->add_element("Material stock",119);
            $this->add_element("Finish goods stock",120);
        }


    }

}