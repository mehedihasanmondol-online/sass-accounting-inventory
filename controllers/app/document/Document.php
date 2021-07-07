<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 7:48 PM
 */

class Document
{
    function document_types($type=""){
        $array_instance = new ArrayAction();
        $data = array(
            array(
                "name" => "Invoice",
                "label" => "invoice",
                "options" => array(
                    array(
                        "name" => "Sales invoice",
                        "label" => "cash_sale"
                    ),
                    array(
                        "name" => "Cash memo",
                        "label" => "cash_memo"
                    ),
                    array(
                        "name" => "Sales return",
                        "label" => "sale_return"
                    ),
                    array(
                        "name" => "Sale delete",
                        "label" => "sale_delete"
                    ),
                    array(
                        "name" => "Delivery challan",
                        "label" => "delivery_challan"
                    ),
                    array(
                        "name" => "Changes memo",
                        "label" => "delivery_change"
                    ),

                    array(
                        "name" => "Undelivered sales",
                        "label" => "undelivered_cash_sale"
                    ),
                    array(
                        "name" => "Undelivered cancel",
                        "label" => "undelivered_cancel"
                    ),



                )
            ),
            array(
                "name" => "Requisition",
                "label" => "recognition",
                "options" => array(
                    array(
                        "name" => "Requisition voucher",
                        "label" => "sale_recognition"
                    ),
                    array(
                        "name" => "Stock in voucher",
                        "label" => "stock_recognition"
                    ),
                    array(
                        "name" => "Stock out voucher",
                        "label" => "stock_out_recognition"
                    ),


                )
            ),
            array(
                "name" => "R",
                "label" => "recognition",
                "options" => array(
                    array(
                        "name" => "Requisition voucher",
                        "label" => "sale_recognition"
                    ),
                    array(
                        "name" => "Stock in voucher",
                        "label" => "stock_recognition"
                    ),
                    array(
                        "name" => "Stock out voucher",
                        "label" => "stock_out_recognition"
                    ),


                )
            ),


            array(
                "name" => "Bill",
                "label" => "bill",
                "options" => array(
                    array(
                        "name" => "Purchase bill",
                        "label" => "cash_bill"
                    ),
                    array(
                        "name" => "Bill memo",
                        "label" => "bill_memo"
                    ),
                    array(
                        "name" => "Purchase return",
                        "label" => "bill_return"
                    ),
                    //distribution
                    array(
                        "name" => "Distribution bill",
                        "label" => "distribution_bill"
                    ),
                    array(
                        "name" => "Distributed bill",
                        "label" => "distributed_bill"
                    ),
                    array(
                        "name" => "Distributed bill memo",
                        "label" => "distributed_bill_memo"
                    ),
                    // transfer
                    array(
                        "name" => "Transfer voucher",
                        "label" => "transfer_bill"
                    ),
                    array(
                        "name" => "Received voucher",
                        "label" => "transferred_bill"
                    ),
                    array(
                        "name" => "Transferred bill memo",
                        "label" => "transferred_bill_memo"
                    ),
                    array(
                        "name" => "Return bill delete",
                        "label" => "return_bill_delete"
                    ),
                    // damage out
                    array(
                        "name" => "Damage out memo",
                        "label" => "damage_out"
                    ),


                )
            ),
            array(
                "name" => "Manufacture",
                "label" => "manufacture",
                "options" => array(
                    array(
                        "name" => "Finished goods",
                        "label" => "materials_and_finished_goods"
                    ),
                )
            ),
            array(
                "name" => "Order",
                "label" => "order",
                "options" => array(
                    array(
                        "name" => "Order",
                        "label" => "customer_order"
                    ),
                )
            ),
            array(
                "name" => "Receipt",
                "label" => "receipt",
                "options" => array(
                    array(
                        "name" => "Collection",
                        "label" => "collection"
                    ),
                    array(
                        "name" => "Payment",
                        "label" => "payment"
                    ),
                    array(
                        "name" => "Tax payment",
                        "label" => "tax_payment"
                    ),

                    array(
                        "name" => "Receipt memo",
                        "label" => "receipt_memo"
                    ),


                )
            ),
            array(
                "name" => "Service",
                "label" => "service",
                "options" => array(
                    array(
                        "name" => "One time service",
                        "label" => "one_time_service"
                    ),
                    array(
                        "name" => "Recurring service",
                        "label" => "recurring_service"
                    ),
                    array(
                        "name" => "Service memo",
                        "label" => "service_memo"
                    ),
                    array(
                        "name" => "Prescription",
                        "label" => "prescription"
                    ),


                )
            ),
            array(
                "name" => "SMS",
                "label" => "sms",
                "options" => array(
                    array(
                        "name" => "Recharge",
                        "label" => "sms_recharge"
                    ),
                    array(
                        "name" => "Send sms",
                        "label" => "send_sms"
                    ),

                    array(
                        "name" => "SMS memo",
                        "label" => "sms_memo"
                    ),


                )
            ),
            array(
                "name" => "Wallet",
                "label" => "wallet",
                "options" => array(
                    array(
                        "name" => "Recharge",
                        "label" => "wallet_recharge"
                    ),
                    array(
                        "name" => "Send sms",
                        "label" => "send_sms"
                    ),

                    array(
                        "name" => "Wallet memo",
                        "label" => "wallet_memo"
                    ),


                )
            ),



            array(
                "name" => "Branch item",
                "label" => "branch_item",
                "options" => array(
                    array(
                        "name" => "Stock increment",
                        "label" => "stock_increment"
                    ),

                )
            ),
            array(
                "name" => "Customer vendor item",
                "label" => "customer_vendor_item",
                "options" => array(
                    array(
                        "name" => "Stock increment",
                        "label" => "customer_vendor_stock_increment"
                    ),

                )
            ),

            array(
                "name" => "Bank cash",
                "label" => "bank_cash",
                "options" => array(
                    array(
                        "name" => "Initial balance",
                        "label" => "initial_balance"
                    ),
                )
            ),



        );

        // settings wise document type option
//        $retriever = new retrieve($this->connection);
//        $common = new common($this->connection);
//        $software_info = $retriever->software_info();
//        $required_documents = $software_info['required_documents'];
//        /// search in invoice and remove optional document type option
//        $remove_list = array("sale_return");
//        $root_index = $common->index_number_in_array($data,"label","invoice");
//        if (strlen($root_index)){
//            foreach ($remove_list as $key){
//                if (!$required_documents[$key]){
//                    $options = $data[$root_index]['options'];
//                    $option_index = $common->index_number_in_array($options,"label",$key);
//                    if (strlen($option_index)){
//                        array_splice($data[$root_index]['options'],$option_index,1);
//                    }
//                }
//
//            }
//        }
//        /// search in bill and remove optional document type option
//        $remove_list = array("bill_return");
//        $root_index = $common->index_number_in_array($data,"label","bill");
//        if (strlen($root_index)){
//            foreach ($remove_list as $key){
//                if (!$required_documents[$key]){
//                    $options = $data[$root_index]['options'];
//                    $option_index = $common->index_number_in_array($options,"label",$key);
//                    if (strlen($option_index)){
//                        array_splice($data[$root_index]['options'],$option_index,1);
//                    }
//                }
//
//            }
//        }
//
//        $remove_list = array();
//        if (!$required_documents['distribution_bill']){
//            $remove_list = array_merge($remove_list,array(
//                "distribution_bill",
//                "distributed_bill",
//                "distributed_bill_memo",
//            ));
//        }
//        if (!$required_documents['transfer_bill']){
//            $remove_list = array_merge($remove_list,array(
//                "transfer_bill",
//                "transferred_bill",
//                "transferred_bill_memo",
//            ));
//        }
//
//        $root_index = $common->index_number_in_array($data,"label","bill");
//        if (strlen($root_index)){
//            foreach ($remove_list as $key){
//                $options = $data[$root_index]['options'];
//                $option_index = $common->index_number_in_array($options,"label",$key);
//                if (strlen($option_index)){
//                    array_splice($data[$root_index]['options'],$option_index,1);
//                }
//
//            }
//        }


        if ($type){
            $keys = array(
                "label" => $type
            );
            $filter = $array_instance->filter_in_array($data,$keys,false);
            return $filter;
        }
        else{
            return $data;
        }
    }
    function document_type_option_name($document_type,$type_option){
        $result = "";
        $array_instance = new ArrayAction();
        $document_type_info = $this->document_types($document_type);
        if ($document_type_info){
            $options = $document_type_info['options'];
            $keys = array(
                "label"=> $type_option
            );
            $option_info = $array_instance->filter_in_array($options,$keys,false);
            if ($option_info){
                $result = $option_info['name'];
            }
        }
        return $result;
    }
    function document_type_name($document_type){
        $result = "";
        $document_type_info = $this->document_types($document_type);
        if ($document_type_info){
            $name = $document_type_info['name'];
            $result = $name;
        }
        return $result;
    }
}