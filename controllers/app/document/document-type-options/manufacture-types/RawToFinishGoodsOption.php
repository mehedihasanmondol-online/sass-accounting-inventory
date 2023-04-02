<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:05 AM
 */

class RawToFinishGoodsOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("Raw materials purchase price",50);
            $this->add_element("Finish goods",52);

            $this->add_element("Labor cost",138);
            $this->add_element("Transport cost",139);
            $this->add_element("Other cost",140);
        }
        else{
            $this->add_element("Raw materials stock",51);
            $this->add_element("Finish goods stock",53);
        }


    }

}