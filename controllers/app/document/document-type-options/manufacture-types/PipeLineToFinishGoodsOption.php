<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:05 AM
 */

class PipeLineToFinishGoodsOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("Pipeline purchase price",112);
            $this->add_element("Finish goods",113);

            $this->add_element("Labor cost",141);
            $this->add_element("Transport cost",142);
            $this->add_element("Other cost",143);
        }
        else{
            $this->add_element("Pipeline stock",114);
            $this->add_element("Finish goods stock",115);
        }


    }

}