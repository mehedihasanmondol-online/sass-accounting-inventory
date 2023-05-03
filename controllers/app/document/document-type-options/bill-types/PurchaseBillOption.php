<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:35 PM
 */

class PurchaseBillOption 
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("transport cost",23);
            $this->add_element("labor cost",64);
            $this->add_element("discount",24);
            $this->add_element("vat",25);
            $this->add_element("item",26);
            $this->add_element("Payment",28,'secondary_account');
            $this->add_element("round amount",29);
            $this->add_element("Inventory value",101);

            $this->add_element("cnf_cost",150);
            $this->add_element("customs_duty_cost",151);
            $this->add_element("air_freight_cost",152);
            $this->add_element("lc_charge",153);
            $this->add_element("international_transport_cost",154);
            $this->add_element("international_warehouse_cost",155);
            $this->add_element("local_transport_cost",156);
            $this->add_element("local_office_cost",157);
            $this->add_element("local_labor_cost",158);
            $this->add_element("other_cost",159);

        }
        else{
            $this->add_element("stock item",27);
//            $this->add_element("size stock item",84);
        }

    }
}