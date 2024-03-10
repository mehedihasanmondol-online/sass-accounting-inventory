<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/15/2021
 * Time: 9:14 AM
 */

class TransferType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Transfer",8,"transfer");

        $this->add_document_option("Earning transfer",28,"earning-transfer",( new TransferEarningOption())->options,(new TransferEarningOptionSwitch())->switch_list());
//        $this->add_document_option("Requisition",69,"stock-requisition",array(),(new StockRequisitionSwitch())->switch_list());
//        $this->add_document_option("Challan In",70,"requisition-challan-in",( new RequisitionChallanInOption())->options,(new RequisitionChallanInSwitch())->switch_list());
//        $this->add_document_option("Challan Out",70,"requisition-challan-out",( new RequisitionChallanOutOption())->options,(new RequisitionChallanOutSwitch())->switch_list());

    }

    function set_document_meta($name, $id, $label)
    {
        // TODO: Implement set_document_meta() method.
        $this->set_meta($name,$id,$label);
    }
    function add_document_option($name, $id,$label,$options=array(),$switches=array())
    {
        // TODO: Implement add_document_option() method.
        $this->add_option($name,$id,$label,$options,$switches);
    }
}