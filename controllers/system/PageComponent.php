<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 10:43 AM
 */

class PageComponent
{
    function get_components(){
        /// next id 65
        $data = array(
            array(
                "name" => "Dashboard",
                "id" => 52,
                "parent_id" => 0,
                "label" => "dashboard"
            ),
            array(
                "name" => "Reset device information",
                "id" => 53,
                "parent_id" => 0,
                "label" => "reset_device_information"
            ),


            // sales
            array(
                "name" => "Sales",
                "id" => 1,
                "parent_id" => 0,//first stage
                "label" => "invoice"
            ),
            //sales invoice
            array(
                "name" => "Sales invoice",
                "id" => 2, // second stage
                "parent_id" => 1,
                "label" => "cash_sale"
            ),

            array(
                "name" => "Add",
                "id" => 3,
                "parent_id" => 2,
                "label" => "cash_sale_add"
            ),
            array(
                "name" => "Edit",
                "id" => 4,
                "parent_id" => 2,
                "label" => "cash_sale_edit"
            ),
            array(
                "name" => "Clone",
                "id" => 63,
                "parent_id" => 2,
                "label" => "cash_sale_clone"
            ),

            array(
                "name" => "Delete",
                "id" => 5,
                "parent_id" => 2,
                "label" => "cash_sale_delete"
            ),
            array(
                "name" => "Check",
                "id" => 6,
                "parent_id" => 2,
                "label" => "cash_sale_check"
            ),
            array(
                "name" => "Undelivered cancel",
                "id" => 57,
                "parent_id" => 2,
                "label" => "cash_sale_undelivered_cancel"
            ),
            //sales invoice draft
//                array(
//                    "name" => "Draft sales invoice",
//                    "id" => 59, // second stage
//                    "parent_id" => 1,
//                    "label" => "cash_sale_draft"
//                ),

//                array(
//                    "name" => "Add",
//                    "id" => 60,
//                    "parent_id" => 2,
//                    "label" => "cash_sale_add"
//                ),
//                array(
//                    "name" => "Edit",
//                    "id" => 61,
//                    "parent_id" => 2,
//                    "label" => "cash_sale_draft_edit"
//                ),
//                array(
//                    "name" => "Delete",
//                    "id" => 62,
//                    "parent_id" => 2,
//                    "label" => "cash_sale_draft_delete"
//                ),


            /// delivery challan
            array(
                "name" => "Delivery challan",
                "id" => 13, // second stage
                "parent_id" => 1,
                "label" => "delivery_challan"
            ),
            array(
                "name" => "Change",
                "id" => 14,
                "parent_id" => 13,
                "label" => "delivery_challan_change"
            ),
            array(
                "name" => "Return",
                "id" => 15,
                "parent_id" => 13,
                "label" => "delivery_challan_return"
            ),
            //sales return
            array(
                "name" => "Sales return",
                "id" => 16, // second stage
                "parent_id" => 1,
                "label" => "sale_return"
            ),
            array(
                "name" => "Edit",
                "id" => 17,
                "parent_id" => 16,
                "label" => "sale_return_edit"
            ),
            array(
                "name" => "Delete",
                "id" => 18,
                "parent_id" => 16,
                "label" => "sale_return_delete"
            ),
            array(
                "name" => "Check",
                "id" => 19,
                "parent_id" => 16,
                "label" => "sale_return_check"
            ),

            //sales change
            array(
                "name" => "Sales change",
                "id" => 20, // second stage
                "parent_id" => 1,
                "label" => "delivery_change"
            ),
            array(
                "name" => "Edit",
                "id" => 21,
                "parent_id" => 20,
                "label" => "delivery_change_edit"
            ),
            array(
                "name" => "Delete",
                "id" => 22,
                "parent_id" => 20,
                "label" => "delivery_change_delete"
            ),
            array(
                "name" => "Check",
                "id" => 23,
                "parent_id" => 20,
                "label" => "delivery_change_check"
            ),
            //undelivered cancel
            array(
                "name" => "Undelivered cancel",
                "id" => 54, // second stage
                "parent_id" => 1,
                "label" => "undelivered_cancel"
            ),
            array(
                "name" => "Edit",
                "id" => 55,
                "parent_id" => 54,
                "label" => "undelivered_cancel_edit"
            ),

            array(
                "name" => "Check",
                "id" => 56,
                "parent_id" => 54,
                "label" => "undelivered_cancel_check"
            ),





            //// purchase
            array(
                "name" => "Purchase",
                "id" => 7,
                "parent_id" => 0,//first stage
                "label" => "bill"
            ),
            /// Purchase bill
            array(
                "name" => "Purchase bill",
                "id" => 8,
                "parent_id" => 7,//second stage
                "label" => "cash_bill"
            ),


            array(
                "name" => "Add",
                "id" => 9,
                "parent_id" => 8,
                "label" => "cash_bill_add"
            ),
            array(
                "name" => "Edit",
                "id" => 10,
                "parent_id" => 8,
                "label" => "cash_bill_edit"
            ),
            array(
                "name" => "Delete",
                "id" => 11,
                "parent_id" => 8,
                "label" => "cash_bill_delete"
            ),
            array(
                "name" => "Check",
                "id" => 12,
                "parent_id" => 8,
                "label" => "cash_bill_check"
            ),

            /// Purchase return
            array(
                "name" => "Purchase return",
                "id" => 24,
                "parent_id" => 7,//second stage
                "label" => "bill_return"
            ),


            array(
                "name" => "Edit",
                "id" => 25,
                "parent_id" => 24,
                "label" => "bill_return_edit"
            ),
            array(
                "name" => "Delete",
                "id" => 26,
                "parent_id" => 24,
                "label" => "bill_return_delete"
            ),
            array(
                "name" => "Check",
                "id" => 58,
                "parent_id" => 24,
                "label" => "bill_return_check"
            ),



            //// Requisition
            array(
                "name" => "Requisition",
                "id" => 27,
                "parent_id" => 0,//first stage
                "label" => "recognition"
            ),
            /// Sales requisition
            array(
                "name" => "Sales requisition",
                "id" => 28,
                "parent_id" => 27,//second stage
                "label" => "sale_recognition"
            ),


            array(
                "name" => "Edit",
                "id" => 29,
                "parent_id" => 28,
                "label" => "sale_recognition_edit"
            ),
            array(
                "name" => "Delete",
                "id" => 30,
                "parent_id" => 28,
                "label" => "sale_recognition_delete"
            ),
            array(
                "name" => "Check",
                "id" => 31,
                "parent_id" => 28,
                "label" => "sale_recognition_check"
            ),

            /// Stock in
            array(
                "name" => "Stock in",
                "id" => 32,
                "parent_id" => 27,//second stage
                "label" => "stock_recognition"
            ),


            array(
                "name" => "Add",
                "id" => 51,
                "parent_id" => 32,
                "label" => "stock_recognition_add"
            ),
            array(
                "name" => "Edit",
                "id" => 33,
                "parent_id" => 32,
                "label" => "stock_recognition_edit"
            ),
            array(
                "name" => "Clone",
                "id" => 64,
                "parent_id" => 32,
                "label" => "stock_recognition_clone"
            ),


            array(
                "name" => "Delete",
                "id" => 34,
                "parent_id" => 32,
                "label" => "stock_recognition_delete"
            ),
            array(
                "name" => "Check",
                "id" => 35,
                "parent_id" => 32,
                "label" => "stock_recognition_check"
            ),

            /// Stock out
            array(
                "name" => "Stock out",
                "id" => 36,
                "parent_id" => 27,//second stage
                "label" => "stock_out_recognition"
            ),


            array(
                "name" => "Add",
                "id" => 50,
                "parent_id" => 36,
                "label" => "stock_out_recognition_add"
            ),
            array(
                "name" => "Edit",
                "id" => 37,
                "parent_id" => 36,
                "label" => "stock_out_recognition_edit"
            ),

            array(
                "name" => "Delete",
                "id" => 38,
                "parent_id" => 36,
                "label" => "stock_out_recognition_delete"
            ),
            array(
                "name" => "Check",
                "id" => 39,
                "parent_id" => 36,
                "label" => "stock_out_recognition_check"
            ),





            //// Transfer
            array(
                "name" => "Transfer",
                "id" => 40,
                "parent_id" => 0,//first stage
                "label" => "bill"
            ),
            /// Transfer voucher
            array(
                "name" => "Transfer voucher",
                "id" => 41,
                "parent_id" => 40,//second stage
                "label" => "transfer_bill"
            ),


            array(
                "name" => "Add",
                "id" => 49,
                "parent_id" => 41,
                "label" => "transfer_bill_add"
            ),
            array(
                "name" => "Edit",
                "id" => 42,
                "parent_id" => 41,
                "label" => "transfer_bill_edit"
            ),


            array(
                "name" => "Check",
                "id" => 43,
                "parent_id" => 41,
                "label" => "transfer_bill_check"
            ),

            /// Damage out memo
            array(
                "name" => "Damage out memo",
                "id" => 44,
                "parent_id" => 40,//second stage
                "label" => "damage_out"
            ),


            array(
                "name" => "Add",
                "id" => 48,
                "parent_id" => 44,
                "label" => "damage_out_add"
            ),
            array(
                "name" => "Edit",
                "id" => 45,
                "parent_id" => 44,
                "label" => "damage_out_edit"
            ),

            array(
                "name" => "Delete",
                "id" => 46,
                "parent_id" => 44,
                "label" => "damage_out_delete"
            ),
            array(
                "name" => "Check",
                "id" => 47,
                "parent_id" => 44,
                "label" => "damage_out_check"
            ),





















        );
        return $data;
    }
}