<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 2:53 PM
 */

class SaleInvoiceOption
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $session_manager = new SessionManager();
        if ($session_manager->document_elements_type() == "financial"){
            $this->add_element("transport cost",1);
            $this->add_element("discount",2);
            $this->add_element("vat",3);
            $this->add_element("item",4);
            $this->add_element("Bonus item",116);
            $this->add_element("collection",5,'secondary_account');
            $this->add_element("round amount",6);
            $this->add_element("labor cost",62);
            $this->add_element("service",123);

            $this->add_element("cnf_cost",160);
            $this->add_element("customs_duty_cost",161);
            $this->add_element("air_freight_cost",162);
            $this->add_element("lc_charge",163);
            $this->add_element("international_transport_cost",164);
            $this->add_element("international_warehouse_cost",165);
            $this->add_element("local_transport_cost",166);
            $this->add_element("local_office_cost",167);
            $this->add_element("local_labor_cost",168);
            $this->add_element("other_cost",169);
            
        }

    }

}