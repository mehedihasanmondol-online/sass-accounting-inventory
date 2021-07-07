<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 5:14 PM
 */

class Menu
{
    function menus(){
        $list = array(

            array(
                "id" => 8,
                "menu_name" => "System designers",
                "parent_id" => 1,
                "link" => "handlers/system_designer",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 10,
                "menu_name" => "Employees",
                "parent_id" => 1,
                "link" => "handlers/worker",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 15,
                "menu_name" => "Feature settings",
                "parent_id" => 1,
                "link" => "settings",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 17,
                "menu_name" => "Document source",
                "parent_id" => 1,
                "link" => "document-source",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 33,
                "menu_name" => "Bank cashes",
                "parent_id" => 1,
                "link" => "bank-cashes",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 34,
                "menu_name" => "Bank",
                "parent_id" => 146,
                "link" => "bank-reconciliations",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 39,
                "menu_name" => "Transports",
                "parent_id" => 1,
                "link" => "transports",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 51,
                "menu_name" => "Import items",
                "parent_id" => 1,
                "link" => "import-items",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 108,
                "menu_name" => "Import customers",
                "parent_id" => 1,
                "link" => "import-customers",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 52,
                "menu_name" => "Special items",
                "parent_id" => 1,
                "link" => "special-items",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 48,
                "menu_name" => "Branch bank cashes",
                "parent_id" => 1,
                "link" => "branch-bank-cashes",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 55,
                "menu_name" => "Mobile bank",
                "parent_id" => 146,
                "link" => "mobile-bank-reconciliations",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 57,
                "menu_name" => "Notification templates",
                "parent_id" => 1,
                "link" => "notification-templates",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 60,
                "menu_name" => "Mail templates",
                "parent_id" => 1,
                "link" => "mail-templates",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 61,
                "menu_name" => "SMS templates",
                "parent_id" => 1,
                "link" => "sms-templates",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 63,
                "menu_name" => "SMS recharges",
                "parent_id" => 1,
                "link" => "sms",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 59,
                "menu_name" => "Notifications",
                "parent_id" => 1,
                "link" => "notifications",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 72,
                "menu_name" => "Chart of accounts",
                "parent_id" => 1,
                "link" => "chart-of-accounts",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 70,
                "menu_name" => "Accounts maps",
                "parent_id" => 1,
                "link" => "accounts-maps",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 73,
                "menu_name" => "Accounts categories",
                "parent_id" => 1,
                "link" => "accounts-categories",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 85,
                "menu_name" => "Domain adjustment",
                "parent_id" => 1,
                "link" => "domain-adjustment",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),

            /// reports
            array(
                "id" => 74,
                "menu_name" => "Profit & Loss",
                "parent_id" => 71,
                "link" => "profit-and-loss-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 75,
                "menu_name" => "Account Transactions",
                "parent_id" => 71,
                "link" => "transactions-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 84,
                "menu_name" => "Balance Sheet",
                "parent_id" => 71,
                "link" => "balance-sheet-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 76,
                "menu_name" => "Cash Flow",
                "parent_id" => 71,
                "link" => "cash-flow-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 77,
                "menu_name" => "Sales Tax",
                "parent_id" => 71,
                "link" => "sales-taxes-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 78,
                "menu_name" => "Income by Customer",
                "parent_id" => 71,
                "link" => "income-by-customer-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 80,
                "menu_name" => "Expenses by Vendor",
                "parent_id" => 71,
                "link" => "expense-by-vendor-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 82,
                "menu_name" => "Account Balances",
                "parent_id" => 71,
                "link" => "account-balances-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 83,
                "menu_name" => "Trial Balance",
                "parent_id" => 71,
                "link" => "trial-balance-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),



        );
        $client_instance = new Client();
        $setting_instance = new Setting();
        $array_instance = new ArrayAction();
        if ($client_instance->is_main_domain()){
            $list[] = array(
                "id" => 57,
                "menu_name" => "Crons",
                "parent_id" => 1,
                "link" => "crons",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 64,
                "menu_name" => "Initiative",
                "parent_id" => 1,
                "link" => "initiate",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 66,
                "menu_name" => "Home page content",
                "parent_id" => 100,
                "link" => "about-page-settings",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );

            $list[] = array(
                "id" => 68,
                "menu_name" => "Business categories",
                "parent_id" => 1,
                "link" => "business-categories",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );
//                $list[] = array(
//                    "id" => 87,
//                    "menu_name" => "Appointments",
//                    "parent_id" => 1,
//                    "link" => "appointments",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                );
            $list[] = array(
                "id" => 88,
                "menu_name" => "Registration requests",
                "parent_id" => 1,
                "link" => "registration-requests",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 89,
                "menu_name" => "Dynamic page manager",
                "parent_id" => 1,
                "link" => "dynamic-page-manager",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 90,
                "menu_name" => "Video manager",
                "parent_id" => 1,
                "link" => "video-manager",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );

        }
        else{

            $list[] = array(
                "id" => 38,
                "menu_name" => "Customers",
                "parent_id" => 2,
                "link" => "customers",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 1,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 68,
                "menu_name" => "Business categories",
                "parent_id" => 2,
                "link" => "business-categories",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 50,
                "menu_name" => "Payment",
                "parent_id" => 0,
                "link" => "#",
                "icon" => "<i class='material-icons'>payment</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "seller" => 0,
                "worker" => 1,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 49,
                "menu_name" => "Payment reducer",
                "parent_id" => 50,
                "link" => "payment-reducer",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 1,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 56,
                "menu_name" => "Payments",
                "parent_id" => 50,
                "link" => "payments",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            );
            $list[] = array(
                "id" => 62,
                "menu_name" => "SMS logs",
                "parent_id" => 2,
                "link" => "sms-logs",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 1,
                "system_designer" => 1
            );

        }
        $list[] = array(
            "id" => 69,
            "menu_name" => "My company",
            "parent_id" => 1,
            "link" => "my-company",
            "icon" => "",
            "active" => 1,
            "menu_type" => "single",
            "admin" => 0,
            "seller" => 0,
            "worker" => 0,
            "system_designer" => 1
        );

        // settings wise menu
        $software_info = $setting_instance->get();
        $multiple_branch_switch = $software_info['multiple_branch'];
        if (!$multiple_branch_switch){

            $remove_list = array("add-branch","branches","branch-bank-cashes","branch-items","items");
            foreach ($remove_list as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    array_splice($list,$index,1);
                    if ($link == "branch-items"){
                        $list[] = array(
                            "id" => 40,
                            "menu_name" => "Items",
                            "parent_id" => 2,
                            "link" => "branch-items",
                            "icon" => "",
                            "active" => 1,
                            "menu_type" => "single",
                            "admin" => 1,
                            "seller" => 0,
                            "worker" => 1,
                            "system_designer" => 1
                        );
                    }
                }

            }
        }


        //next 152
        $array_instance->aasort($list,"menu_name");

        $branches_param = $client_instance->logged_user_type() == 'seller' ? "/".$client_instance->logged_user_id() : '';
        $top_menus = array(
//                array(
//                    "id" => 95,
//                    "menu_name" => "Sales",
//                    "parent_id" => 0,
//                    "link" => "",
//                    "icon" => "<i class='material-icons'>library_books</i>",
//                    "active" => 1,
//                    "menu_type" => "multiple",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
            array(
                "id" => 146,
                "menu_name" => "Requests",
                "parent_id" => 0,
                "link" => "",
                "icon" => "<i class='material-icons'>alarm_on</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
//                array(
//                    "id" => 145,
//                    "menu_name" => "Receipt",
//                    "parent_id" => 0,
//                    "link" => "receipt",
//                    "icon" => "<i class='material-icons'>receipt</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
//
//                array(
//                    "id" => 96,
//                    "menu_name" => "Sales invoice",
//                    "parent_id" => 95,
//                    "link" => "invoice/cash_sale",
//                    "icon" => "<i class='material-icons'>add_to_queue</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 97,
//                    "menu_name" => "Delivery challan",
//                    "parent_id" => 95,
//                    "link" => "invoice/delivery_challan",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 119,
//                    "menu_name" => "Undelivered sales",
//                    "parent_id" => 95,
//                    "link" => "invoice/undelivered_cash_sale",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 126,
//                    "menu_name" => "Undelivered cancel",
//                    "parent_id" => 95,
//                    "link" => "invoice/undelivered_cancel",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//
//                array(
//                    "id" => 98,
//                    "menu_name" => "Sales return",
//                    "parent_id" => 95,
//                    "link" => "invoice/sale_return",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//
//                array(
//                    "id" => 120,
//                    "menu_name" => "Changes memo",
//                    "parent_id" => 95,
//                    "link" => "invoice/delivery_change",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" =>0
//                ),
//
//
//                array(
//                    "id" => 42,
//                    "menu_name" => "Purchase",
//                    "parent_id" => 0,
//                    "link" => "#",
//                    "icon" => "<i class='material-icons'>account_balance_wallet</i>",
//                    "active" => 1,
//                    "menu_type" => "multiple",
//                    "admin" => 0,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 115,
//                    "menu_name" => "Purchase bill",
//                    "parent_id" => 42,
//                    "link" => "bill/cash_bill",
//                    "icon" => "<i class='material-icons'>queue_play_next</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 116,
//                    "menu_name" => "Purchase return",
//                    "parent_id" => 42,
//                    "link" => "bill/bill_return",
//                    "icon" => "<i class='material-icons'>queue_play_next</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//
//
//                array(
//                    "id" => 93,
//                    "menu_name" => "Requisition",
//                    "parent_id" => 0,
//                    "link" => "#",
//                    "icon" => "<i class='material-icons'>playlist_add_check</i>",
//                    "active" => 1,
//                    "menu_type" => "multiple",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 110,
//                    "menu_name" => "Requisition voucher",
//                    "parent_id" => 93,
//                    "link" => "recognition/sale_recognition",
//                    "icon" => "<i class='material-icons'>playlist_add_check</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 111,
//                    "menu_name" => "Stock in voucher",
//                    "parent_id" => 93,
//                    "link" => "recognition/stock_recognition",
//                    "icon" => "<i class='material-icons'>playlist_add_check</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 112,
//                    "menu_name" => "Stock out voucher",
//                    "parent_id" => 93,
//                    "link" => "recognition/stock_out_recognition",
//                    "icon" => "<i class='material-icons'>playlist_add_check</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//
//
//
//                array(
//                    "id" => 99,
//                    "menu_name" => "Transfer",
//                    "parent_id" => 0,
//                    "link" => "#",
//                    "icon" => "<i class='material-icons'>sync_alt</i>",
//                    "active" => 1,
//                    "menu_type" => "multiple",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 101,
//                    "menu_name" => "Transfer voucher",
//                    "parent_id" => 99,
//                    "link" => "bill/transfer_bill",
//                    "icon" => "<i class='material-icons'>arrow_forward</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 117,
//                    "menu_name" => "Received voucher",
//                    "parent_id" => 99,
//                    "link" => "bill/transferred_bill",
//                    "icon" => "<i class='material-icons'>arrow_forward</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 102,
//                    "menu_name" => "Damage out memo",
//                    "parent_id" => 99,
//                    "link" => "bill/damage_out",
//                    "icon" => "<i class='material-icons'>arrow_forward</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
            array(
                "id" => 150,
                "menu_name" => "Doctors",
                "parent_id" => 0,
                "link" => "doctors",
                "icon" => "<i class='material-icons'>perm_contact_calendar</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 0,
                "customer_controller" => 1,
            ),

            array(
                "id" => 148,
                "menu_name" => "Rx",
                "parent_id" => 0,
                "link" => "service/prescription",
                "icon" => "<i class='material-icons'>local_pharmacy</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 1,
                "worker" => 1,
                "customer_controller" => 1,
                "system_designer" => 1
            ),
            array(
                "id" => 149,
                "menu_name" => "Appointments",
                "parent_id" => 0,
                "link" => "appointments",
                "icon" => "<i class='material-icons'>event_note</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 1,
                "worker" => 0,
                "system_designer" => 0,
                "customer_controller" => 1,
            ),

            array(
                "id" => 100,
                "menu_name" => "Add",
                "parent_id" => 0,
                "link" => "#",
                "icon" => "<i class='material-icons'>control_point</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "seller" => 1,
                "worker" => 1,
                "system_designer" => 1
            ),
            array(
                "id" => 7,
                "menu_name" => "Admin",
                "parent_id" => 100,
                "link" => "handlers/admin",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 151,
                "menu_name" => "Doctor",
                "parent_id" => 100,
                "link" => "handlers/seller",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),

            array(
                "id" => 36,
                "menu_name" => "Chamber",
                "parent_id" => 100,
                "link" => "branches". $branches_param ,
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 1,
                "worker" => 0,
                "system_designer" => 0
            ),
//                array(
//                    "id" => 103,
//                    "menu_name" => "Showroom",
//                    "parent_id" => 100,
//                    "link" => "show-rooms",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 0
//                ),
            array(
                "id" => 38,
                "menu_name" => "Patient",
                "parent_id" => 100,
                "link" => "customers",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 1,
                "worker" => 1,
                "system_designer" => 1
            ),
            array(
                "id" => 147,
                "menu_name" => "Drug",
                "parent_id" => 100,
                "link" => "drugs",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 1,
                "worker" => 0,
                "system_designer" => 1
            ),



//                array(
//                    "id" => 23,
//                    "menu_name" => "Vendor",
//                    "parent_id" => 100,
//                    "link" => "vendors",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 13,
//                    "menu_name" => "Item",
//                    "parent_id" => 100,
//                    "link" => "items",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
            array(
                "id" => 144,
                "menu_name" => "Withdrawal",
                "parent_id" => 146,
                "link" => "store-withdrawal-reconciliations",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
//                array(
//                    "id" => 140,
//                    "menu_name" => "Courier",
//                    "parent_id" => 100,
//                    "link" => "couriers",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 141,
//                    "menu_name" => "Courier pricing rule",
//                    "parent_id" => 100,
//                    "link" => "courier-pricing-rules",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
            array(
                "id" => 142,
                "menu_name" => "Home page sections",
                "parent_id" => 100,
                "link" => "product-sections",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),
            array(
                "id" => 143,
                "menu_name" => "Slider",
                "parent_id" => 100,
                "link" => "sliders",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1
            ),

//                array(
//                    "id" => 40,
//                    "menu_name" => "Item enroll to DC",
//                    "parent_id" => 1,
//                    "link" => "branch-items",
//                    "icon" => "",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 105,
//                    "menu_name" => "Reports",
//                    "parent_id" => 0,
//                    "link" => "#",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "multiple",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//
//                array(
//                    "id" => 107,
//                    "menu_name" => "Available stock",
//                    "parent_id" => 105,
//                    "link" => "stock-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 113,
//                    "menu_name" => "Undelivered",
//                    "parent_id" => 105,
//                    "link" => "undelivered-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 130,
//                    "menu_name" => "Sale requisition",
//                    "parent_id" => 105,
//                    "link" => "sale-recognition-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 114,
//                    "menu_name" => "Stock in",
//                    "parent_id" => 105,
//                    "link" => "stock-in-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//
//
//                array(
//                    "id" => 121,
//                    "menu_name" => "Stock out",
//                    "parent_id" => 105,
//                    "link" => "stock-out-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 0
//                ),
//                array(
//                    "id" => 118,
//                    "menu_name" => "Purchase",
//                    "parent_id" => 105,
//                    "link" => "local-purchase-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//
//                array(
//                    "id" => 122,
//                    "menu_name" => "Delivered",
//                    "parent_id" => 105,
//                    "link" => "delivered-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 132,
//                    "menu_name" => "Promotion delivered",
//                    "parent_id" => 105,
//                    "link" => "promotion-delivered-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 133,
//                    "menu_name" => "Active promotion",
//                    "parent_id" => 105,
//                    "link" => "promotion-item-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//
//                array(
//                    "id" => 106,
//                    "menu_name" => "Sales",
//                    "parent_id" => 105,
//                    "link" => "sale-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 125,
//                    "menu_name" => "Sales return",
//                    "parent_id" => 105,
//                    "link" => "sale-return-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 127,
//                    "menu_name" => "Transfer",
//                    "parent_id" => 105,
//                    "link" => "transfer-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 128,
//                    "menu_name" => "Receive",
//                    "parent_id" => 105,
//                    "link" => "receive-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 129,
//                    "menu_name" => "Damage out",
//                    "parent_id" => 105,
//                    "link" => "damage-out-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 134,
//                    "menu_name" => "Customers",
//                    "parent_id" => 105,
//                    "link" => "customer-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 135,
//                    "menu_name" => "Vendors",
//                    "parent_id" => 105,
//                    "link" => "vendor-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 136,
//                    "menu_name" => "Items",
//                    "parent_id" => 105,
//                    "link" => "item-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 1,
//                    "seller" => 1,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//
//
//
//                array(
//                    "id" => 123,
//                    "menu_name" => "Delete",
//                    "parent_id" => 105,
//                    "link" => "delete-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
//                array(
//                    "id" => 124,
//                    "menu_name" => "Route",
//                    "parent_id" => 105,
//                    "link" => "route-history-report",
//                    "icon" => "<i class='material-icons'>timeline</i>",
//                    "active" => 1,
//                    "menu_type" => "single",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 1,
//                    "system_designer" => 1
//                ),
            array(
                "id" => 131,
                "menu_name" => "Activities",
                "parent_id" => 105,
                "link" => "activities",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "seller" => 0,
                "worker" => 1,
                "system_designer" => 1
            ),
//                array(
//                    "id" => 138,
//                    "menu_name" => "Orders",
//                    "parent_id" => 0,
//                    "link" => "order/customer_order",
//                    "icon" => "<i class='material-icons'>library_books</i>",
//                    "active" => 1,
//                    "menu_type" => "multiple",
//                    "admin" => 0,
//                    "seller" => 0,
//                    "worker" => 0,
//                    "customer_controller" => 1,
//                    "system_designer" => 0
//                ),


            array(
                "id" => 1,
                "menu_name" => "System",
                "parent_id" => 0,
                "link" => "",
                "icon" => "<i class='material-icons'>settings_applications</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "system_designer" => 1,
                "system_admin" => 1,
                "admin" => 1,
                "teacher" => 1,
                "student" => 1,

            )

        );

        $list = array_merge($top_menus,$list);
        $remove_list = array();
        // only required documents menus are available
//        $required_documents = $software_info['required_documents'];
//
//        // remove special item facility when switch off
//        $invoice_bill_options = $software_info['invoice_bill_options'];
//        $pos_switch = $software_info['pos'];
//        if (!$pos_switch){
//            $remove_list[] = "pos";
//        }
//        if (!$invoice_bill_options['special_item']){
//            $remove_list[] = "special-items";
//            $remove_list[] = "add-special-item";
//        }
//        if (!$invoice_bill_options['transport']){
//            $remove_list[] = "transports";
//            $remove_list[] = "add-transport";
//        }
//
//
//        if ($required_documents){
//            if (!$required_documents['cash_sale']){
//                $remove_list[] = "invoice";
//            }
//            if (!$required_documents['cash_bill']){
//                $remove_list[] = "bill";
//            }
//            if (!$required_documents['receipt']){
//                $remove_list[] = "receipt";
//            }
//            if (!$required_documents['service']){
//                $remove_list[] = "service";
//            }
//
//
//            foreach ($remove_list as $link){
//                $index = $common->index_number_in_array($list,"link",$link);
//                if (strlen($index)){
//                    array_splice($list,$index,1);
//                }
//
//            }
//        }
        return $list;
    }

    function estimated_access_menus($type){
        $menus = $this->menus();
        $array_instance = new ArrayAction();
        $search_array = array(
            $type => 1,
            "active" => 1
        );
        $filter = $array_instance->filter_in_array($menus,$search_array);
        if ($filter){
            $filter = $array_instance->filter_in_array($filter,array(
                "id" => 1
            ),true,true);
            return $filter;
        }
        else{
            return array();
        }
    }
    function estimated_menus($type){
        $array_instance = new ArrayAction();
        $menus = $this->menus();
        $search_array = array(
            $type => 1,
            "active" => 1
        );
        $filter = $array_instance->filter_in_array($menus,$search_array);
        if ($filter){
            return $filter;
        }
        else{
            return array();
        }
    }
    function main_menus(){
        $menus = array();
        $id_generator_instance = new IdGenerator();
        if (isset($_SESSION['logged_user_id'])){
            $logged_user_id = $_SESSION['logged_user_id'];
            if ($logged_user_id){
                $id_type = $id_generator_instance->id_type_name($logged_user_id);
                $menus = $this->estimated_menus($id_type);
            }
        }
        else{
            $menus = $this->menus();
        }
        $return_object = array(
            "find_data" => $menus
        );
        return $return_object;
    }
}