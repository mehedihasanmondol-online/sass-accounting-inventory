<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/6/2021
 * Time: 9:53 AM
 */

class DocumentStatusDefinition
{
    public $payment_status = array(
        "Unpaid","Paid","Partial paid","Canceled"
    );
    public $delivery_status = array(
        "Undelivered","Delivered","Partial delivered","Canceled"
    );

    public $delivery_receive_status = array(
        "Unreceived","Received","Partial received","Canceled"
    );

    public $requisition_status = array(
        "Pending","Done","Canceled"
    );
    public $receive_status = array(
        "Pending","Confirmed"
    );
    public $authorize_status = array(
        "Pending","Permitted","Canceled"
    );
    public $verified_status = array(
        "Pending","Approved","Rejected"
    );





    function get_status_list(){
        return array(
            "payment" => $this->payment_status,
            "requisition" => $this->requisition_status,
            "delivery" => $this->delivery_status,
            "receive" => $this->receive_status,
            "delivery_receive" => $this->delivery_receive_status,
            "authorize" => $this->authorize_status,
            "verified" => $this->verified_status
        );
    }

    public function get_payment_status($status_code){
        return $this->payment_status[$status_code] ?? '';
    }

    public function get_delivery_status($status_code){
        return $this->delivery_status[$status_code] ?? '';
    }
    public function get_requisition_status($status_code){
        return $this->requisition_status[$status_code] ?? '';
    }
    public function get_receive_status($status_code){
        return $this->receive_status[$status_code] ?? '';
    }



}