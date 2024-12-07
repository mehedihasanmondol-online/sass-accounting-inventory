<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 5:14 PM
 */

class Menu
{
    public $assistant;
    public $first_stage_ids = array(95,42,93,99,100,105,157,172,179,190,280,239);
    public $second_stage_ids = array(263,264,265,266,267,271,272);
    public $filter_by_system_accessible = true;
    public function __construct($connection = null,$filter_by_system_accessible=true)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->filter_by_system_accessible = $filter_by_system_accessible;

    }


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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 317,
                "menu_name" => "Blacklisted machines",
                "parent_id" => 1,
                "link" => (new Server())->site_protocol()."://". (new Client())->main_domain()."/machine-controller/blacklist.php",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 232,
                "menu_name" => "Auditor",
                "parent_id" => 1,
                "link" => "handlers/auditor",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 33,
                "menu_name" => "Bank cashes",
                "parent_id" => 100,
                "link" => "bank-cashes",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 278,
                "menu_name" => "Blog",
                "parent_id" => 100,
                "link" => "blog-manager",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 302,
                "menu_name" => "Import admins",
                "parent_id" => 1,
                "link" => "import-admins",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
//            array(
//                "id" => 303,
//                "menu_name" => "Import roaster duty",
//                "parent_id" => 280,
//                "link" => "import-roaster-duty-plans",
//                "icon" => "",
//                "active" => 1,
//                "menu_type" => "single",
//                "admin" => 1,
//                "promoter" => 0,
//                "worker" => 0,
//                "system_designer" => 1,
//                "side_bar_view" => 1
//            ),


            array(
                "id" => 165,
                "menu_name" => "Import opening stock",
                "parent_id" => 1,
                "link" => "import-opening-stock",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 163,
                "menu_name" => "Import suppliers",
                "parent_id" => 1,
                "link" => "import-vendors",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 164,
                "menu_name" => "Import bank cash",
                "parent_id" => 1,
                "link" => "import-bank-cash",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 167,
                "menu_name" => "Import chart of accounts",
                "parent_id" => 1,
                "link" => "import-chart-of-accounts",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 253,
                "menu_name" => "Import new db schema",
                "parent_id" => 1,
                "link" => "import-new-db-schema",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 166,
                "menu_name" => "PWA configuration",
                "parent_id" => 1,
                "link" => "pwa-configuration",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1
            );


        }

        $list[] = array(
            "id" => 169,
            "menu_name" => "App balance",
            "parent_id" => 190,
            "link" => "app-activation",
            "icon" => "",
            "active" => 1,
            "menu_type" => "single",
            "admin" => 1,
            "promoter" => 0,
            "worker" => 0,
            "system_designer" => 1,
            "side_bar_view" => 1
        );
        $list[] = array(
            "id" => 173,
            "menu_name" => "SMS template",
            "parent_id" => 190,
            "link" => "system-notification-settings",
            "icon" => "",
            "active" => 1,
            "menu_type" => "single",
            "admin" => 1,
            "promoter" => 0,
            "worker" => 0,
            "system_designer" => 1,
            "side_bar_view" => 1
        );
        $list[] = array(
            "id" => 304,
            "menu_name" => "Admin access",
            "parent_id" => 190,
            "link" => "admin-access-report",
            "icon" => "",
            "active" => 1,
            "menu_type" => "single",
            "admin" => 1,
            "promoter" => 0,
            "worker" => 0,
            "system_designer" => 1,
            "side_bar_view" => 1
        );
        $list[] = array(
            "id" => 254,
            "menu_name" => "Database backup",
            "parent_id" => 190,
            "link" => "database-backup",
            "icon" => "",
            "active" => 1,
            "menu_type" => "single",
            "admin" => 1,
            "promoter" => 0,
            "worker" => 0,
            "system_designer" => 1,
            "side_bar_view" => 1
        );










        // settings wise menu
        $setting_instance->update_property();
        $setting_instance->update_engagement_property();
        $setting_instance->update_sms_expiration_minute_property();
        $multiple_branch_switch = $setting_instance->multiple_branch;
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
                            "system_designer" => 1,
                            "side_bar_view" => 1
                        );
                    }
                }

            }
        }


        $array_instance->aasort($list,"menu_name");

        $branches_param = $client_instance->logged_user_type() == 'seller' ? "/".$client_instance->logged_user_id() : '';
        $top_menus = array(
            array(
                "id" => 95,
                "menu_name" => "Sales",
                "parent_id" => 0,
                "link" => "invoice",
                "icon" => "<i class='material-icons'>library_books</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 96,
                "menu_name" => "Invoice",
                "parent_id" => 95,
                "link" => "invoice/sale",
                "icon" => "<i class='material-icons'>add_to_queue</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 142,
                "menu_name" => "Draft invoice",
                "parent_id" => 95,
                "link" => "invoice/draft",
                "icon" => "<i class='material-icons'>add_to_queue</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 247,
                "menu_name" => "Quotation",
                "parent_id" => 95,
                "link" => "invoice/quotation",
                "icon" => "<i class='material-icons'>add_to_queue</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 307,
                "menu_name" => "Sales contract",
                "parent_id" => 95,
                "link" => "invoice/sales_contract",
                "icon" => "<i class='material-icons'>add_to_queue</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 308,
                "menu_name" => "Proforma",
                "parent_id" => 95,
                "link" => "invoice/master_pi",
                "icon" => "<i class='material-icons'>add_to_queue</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 97,
                "menu_name" => "Delivery challan",
                "parent_id" => 95,
                "link" => "invoice/challan",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 98,
                "menu_name" => "Sales Return",
                "parent_id" => 95,
                "link" => "invoice/return",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 120,
                "menu_name" => "Changes memo",
                "parent_id" => 95,
                "link" => "invoice/change",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 119,
                "menu_name" => "Undelivered",
                "parent_id" => 95,
                "link" => "invoice/undelivered",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 126,
                "menu_name" => "Cancel",
                "parent_id" => 95,
                "link" => "invoice/cancel",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 168,
                "menu_name" => "POS",
                "parent_id" => 95,
                "link" => "pos",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 200,
                "menu_name" => "Requisition",
                "parent_id" => 95,
                "link" => "invoice/requisition",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 182,
                "menu_name" => "Invoice money receipt",
                "parent_id" => 95,
                "link" => "invoice/invoice_money_receipt",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
            ),
            array(
                "id" => 183,
                "menu_name" => "Change money receipt",
                "parent_id" => 95,
                "link" => "invoice/change_money_receipt",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
            ),









            array(
                "id" => 42,
                "menu_name" => "Purchases",
                "parent_id" => 0,
                "link" => "bill",
                "icon" => "<i class='material-icons'>account_balance_wallet</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 115,
                "menu_name" => "Bill",
                "parent_id" => 42,
                "link" => "bill/purchase",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 193,
                "menu_name" => "Purchase draft",
                "parent_id" => 42,
                "link" => "bill/draft",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 321,
                "menu_name" => "Purchase requistion",
                "parent_id" => 42,
                "link" => "bill/requisition",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 116,
                "menu_name" => "Purchase return",
                "parent_id" => 42,
                "link" => "bill/return",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 259,
                "menu_name" => "Purchase receive",
                "parent_id" => 42,
                "link" => "bill/stock_receive",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 260,
                "menu_name" => "Purchase cancel",
                "parent_id" => 42,
                "link" => "bill/cancel",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),





            array(
                "id" => 157,
                "menu_name" => "Transactions",
                "parent_id" => 0,
                "link" => "#",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 264,
                "menu_name" => "Customer",
                "parent_id" => 157,
                "link" => "#",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 265,
                "menu_name" => "Supplier",
                "parent_id" => 157,
                "link" => "#",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 266,
                "menu_name" => "Business",
                "parent_id" => 157,
                "link" => "#",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 263,
                "menu_name" => "Stock",
                "parent_id" => 157,
                "link" => "#",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 267,
                "menu_name" => "Affiliation",
                "parent_id" => 157,
                "link" => "affiliation",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),





            array(
                "id" => 161,
                "menu_name" => "Expense",
                "parent_id" => 266,
                "link" => "receipt/payment",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 160,
                "menu_name" => "Income",
                "parent_id" => 266,
                "link" => "receipt/collection",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 174,
                "menu_name" => "Expense to supplier",
                "parent_id" => 265,
                "link" => "receipt/payment_to_supplier",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 269,
                "menu_name" => "Collection from supplier",
                "parent_id" => 265,
                "link" => "receipt/collection_from_supplier",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 175,
                "menu_name" => "Income from customer",
                "parent_id" => 264,
                "link" => "receipt/collection_from_customer",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 268,
                "menu_name" => "Payment to customer",
                "parent_id" => 264,
                "link" => "receipt/payment_to_customer",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 258,
                "menu_name" => "Settlement Discount",
                "parent_id" => 264,
                "link" => "receipt/customer_balance_adjustment",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 312,
                "menu_name" => "Settlement Discount",
                "parent_id" => 265,
                "link" => "receipt/supplier_balance_adjustment",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 261,
                "menu_name" => "Recurring in",
                "parent_id" => 266,
                "link" => "receipt/recurring_in",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 262,
                "menu_name" => "Recurring out",
                "parent_id" => 266,
                "link" => "receipt/recurring_out",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 251,
                "menu_name" => "Income from recharge",
                "parent_id" => 267,
                "link" => "receipt/collection_from_recharge",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 252,
                "menu_name" => "Expense of recharge",
                "parent_id" => 267,
                "link" => "receipt/payment_of_recharge",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 181,
                "menu_name" => "Income from customer money receipt",
                "parent_id" => 157,
                "link" => "receipt/collection_from_customer_money_receipt",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
            ),
            array(
                "id" => 249,
                "menu_name" => "Withdrawal expense",
                "parent_id" => 267,
                "link" => "receipt/withdrawal_expense",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 162,
                "menu_name" => "Contra voucher",
                "parent_id" => 157,
                "link" => "receipt/contra",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 34,
                "menu_name" => "Reconciliation",
                "parent_id" => 157,
                "link" => "payment-reconciliations",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 256,
                "menu_name" => "Courier reconciliation",
                "parent_id" => 157,
                "link" => "courier-reconciliation",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 158,
                "menu_name" => "Stock transfer",
                "parent_id" => 263,
                "link" => "bill/transfer",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 217,
                "menu_name" => "Stock receive",
                "parent_id" => 263,
                "link" => "bill/receive",
                "icon" => "<i class='material-icons'>queue_play_next</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 102,
                "menu_name" => "Damage memo",
                "parent_id" => 263,
                "link" => "bill/damage",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

//            array(
//                "id" => 309,
//                "menu_name" => "Stock requisition",
//                "parent_id" => 263,
//                "link" => "transfer/stock-requisition",
//                "icon" => "<i class='material-icons'>queue_play_next</i>",
//                "active" => 1,
//                "menu_type" => "single",
//                "admin" => 1,
//                "promoter" => 0,
//                "worker" => 1,
//                "system_designer" => 1,
//                "side_bar_view" => 1
//            ),
//            array(
//                "id" => 310,
//                "menu_name" => "Generate requisition",
//                "parent_id" => 263,
//                "link" => "generate-stock-requisition",
//                "icon" => "<i class='material-icons'>queue_play_next</i>",
//                "active" => 1,
//                "menu_type" => "single",
//                "admin" => 1,
//                "promoter" => 0,
//                "worker" => 1,
//                "system_designer" => 1,
//                "side_bar_view" => 1
//            ),



            array(
                "id" => 164,
                "menu_name" => "Earning transfer",
                "parent_id" => 266,
                "link" => "transfer/earning-transfer",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 280,
                "menu_name" => "Payroll",
                "parent_id" => 0,
                "link" => "payroll",
                "icon" => "<i class='material-icons'>payment</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 179,
                "menu_name" => "Manufacture",
                "parent_id" => 0,
                "link" => "manufacture",
                "icon" => "<i class='material-icons'>storefront</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 180,
                "menu_name" => "BOM",
                "parent_id" => 179,
                "link" => "manufacture-templates",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 184,
                "menu_name" => "Raw to Finish",
                "parent_id" => 179,
                "link" => "manufacture/raw_to_finish_goods",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 185,
                "menu_name" => "Raw to Pipeline",
                "parent_id" => 179,
                "link" => "manufacture/raw_to_pipeline",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 191,
                "menu_name" => "Pipeline to finish",
                "parent_id" => 179,
                "link" => "manufacture/pipeline_to_finish_goods",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 194,
                "menu_name" => "Refurbished to finish",
                "parent_id" => 179,
                "link" => "manufacture/refurbished_to_finish_goods",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 172,
                "menu_name" => "Engagement",
                "parent_id" => 0,
                "link" => "engagement",
                "icon" => "<i class='material-icons'>spatial_audio_off</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 239,
                "menu_name" => "Ecommerce",
                "parent_id" => 0,
                "link" => "ecommerce",
                "icon" => "<i class='material-icons'>business</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 38,
                "menu_name" => "Customer",
                "parent_id" => 100,
                "link" => "customers",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 197,
                "menu_name" => "Distributor",
                "parent_id" => 100,
                "link" => "distributors",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 198,
                "menu_name" => "SR",
                "parent_id" => 100,
                "link" => "handlers/sale_representative",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 199,
                "menu_name" => "Stores",
                "parent_id" => 100,
                "link" => "stores",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "distributor" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 23,
                "menu_name" => "Supplier",
                "parent_id" => 100,
                "link" => "vendors",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 13,
                "menu_name" => "Item",
                "parent_id" => 100,
                "link" => "items",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 1,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 195,
                "menu_name" => "Service",
                "parent_id" => 100,
                "link" => "services",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 1,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 255,
                "menu_name" => "Item set",
                "parent_id" => 100,
                "link" => "item-sets",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 1,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 275,
                "menu_name" => "Shipment",
                "parent_id" => 100,
                "link" => "shipments",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 1,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 295,
                "menu_name" => "LC Shipment",
                "parent_id" => 100,
                "link" => "lc-shipments",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 1,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),





            array(
                "id" => 36,
                "menu_name" => "Delivery center",
                "parent_id" => 100,
                "link" => "branches/delivery_center",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 305,
                "menu_name" => "Distribution center",
                "parent_id" => 100,
                "link" => "branches/distribution_center",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 152,
                "menu_name" => "Office",
                "parent_id" => 100,
                "link" => "branches/office",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 153,
                "menu_name" => "Factory",
                "parent_id" => 100,
                "link" => "branches/factory",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 154,
                "menu_name" => "Showroom",
                "parent_id" => 100,
                "link" => "branches/showroom",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 155,
                "menu_name" => "Warehouse",
                "parent_id" => 100,
                "link" => "branches/warehouse",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 276,
                "menu_name" => "Project",
                "parent_id" => 100,
                "link" => "branches/project",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 291,
                "menu_name" => "Outlet",
                "parent_id" => 100,
                "link" => "branches/outlet",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 318,
                "menu_name" => "Dark store",
                "parent_id" => 100,
                "link" => "branches/dark_store",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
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
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 192,
                "menu_name" => "Doctor",
                "parent_id" => 100,
                "link" => "handlers/doctor",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 248,
                "menu_name" => "Referrer",
                "parent_id" => 100,
                "link" => "handlers/referrer",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 72,
                "menu_name" => "Chart of accounts",
                "parent_id" => 100,
                "link" => "chart-of-accounts",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 242,
                "menu_name" => "Product section",
                "parent_id" => 239,
                "link" => "product-sections",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 243,
                "menu_name" => "Slider",
                "parent_id" => 239,
                "link" => "sliders",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 244,
                "menu_name" => "Page",
                "parent_id" => 239,
                "link" => "dynamic-page-manager",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 147,
                "menu_name" => "Footer",
                "parent_id" => 239,
                "link" => "footer-sections",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "seller" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 245,
                "menu_name" => "Other",
                "parent_id" => 239,
                "link" => "ecommerce-other-settings",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),






            array(
                "id" => 171,
                "menu_name" => "Promotion",
                "parent_id" => 172,
                "link" => "customer-bulk-push-pull",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 170,
                "menu_name" => "Support",
                "parent_id" => 172,
                "link" => "customer-support",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 105,
                "menu_name" => "Reports",
                "parent_id" => 0,
                "link" => "#",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 107,
                "menu_name" => "Inventory",
                "parent_id" => 105,
                "link" => "stock-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 274,
                "menu_name" => "Cold storage",
                "parent_id" => 105,
                "link" => "cold-storage-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 106,
                "menu_name" => "Sales",
                "parent_id" => 105,
                "link" => "sales-report/customer",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 311,
                "menu_name" => "Draft requisition",
                "parent_id" => 105,
                "link" => "sale-draft-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 176,
                "menu_name" => "Cash Book",
                "parent_id" => 105,
                "link" => "cash-book-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 178,
                "menu_name" => "To be received",
                "parent_id" => 271,
                "link" => "customer-balance-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 271,
                "menu_name" => "Customer",
                "parent_id" => 105,
                "link" => "#",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 272,
                "menu_name" => "Supplier",
                "parent_id" => 105,
                "link" => "#",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 189,
                "menu_name" => "To be paid out",
                "parent_id" => 272,
                "link" => "supplier-balance-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 246,
                "menu_name" => "Patient",
                "parent_id" => 271,
                "link" => "patient-report/statement",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 187,
                "menu_name" => "Accounts",
                "parent_id" => 271,
                "link" => "customer-accounts-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 257,
                "menu_name" => "Statement",
                "parent_id" => 271,
                "link" => "customer-statement-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 188,
                "menu_name" => "Accounts",
                "parent_id" => 272,
                "link" => "supplier-accounts-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 273,
                "menu_name" => "Statement",
                "parent_id" => 272,
                "link" => "supplier-statement-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 270,
                "menu_name" => "Purchase",
                "parent_id" => 105,
                "link" => "purchase-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 296,
                "menu_name" => "LC report",
                "parent_id" => 105,
                "link" => "lc-shipment-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),




            array(
                "id" => 186,
                "menu_name" => "Sales tax",
                "parent_id" => 105,
                "link" => "sales-tax-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 75,
                "menu_name" => "A/C Transactions",
                "parent_id" => 105,
                "link" => "transactions-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 83,
                "menu_name" => "Trial Balance",
                "parent_id" => 105,
                "link" => "trial-balance-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 76,
                "menu_name" => "Cash Flow",
                "parent_id" => 105,
                "link" => "cash-flow-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 74,
                "menu_name" => "Profit & Loss",
                "parent_id" => 105,
                "link" => "profit-and-loss-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 84,
                "menu_name" => "Balance Sheet",
                "parent_id" => 105,
                "link" => "balance-sheet-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 238,
                "menu_name" => "Bank cash transfer",
                "parent_id" => 105,
                "link" => "bank-cash-transfer-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 288,
                "menu_name" => "Attendance",
                "parent_id" => 105,
                "link" => "attendance-report/admin/".$this->assistant->client->logged_branch_id(),
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 289,
                "menu_name" => "Monthly attendance",
                "parent_id" => 105,
                "link" => "monthly-attendance-report/admin/".$this->assistant->client->logged_branch_id(),
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 286,
                "menu_name" => "Salary sheet",
                "parent_id" => 105,
                "link" => "salary-sheet-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 287,
                "menu_name" => "Salary report",
                "parent_id" => 105,
                "link" => "salary-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 298,
                "menu_name" => "Working hour report",
                "parent_id" => 105,
                "link" => "working-hour-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 320,
                "menu_name" => "Staff movement log",
                "parent_id" => 105,
                "link" => "staff-movement-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 315,
                "menu_name" => "Staff monitor report",
                "parent_id" => 105,
                "link" => "staff-monitor-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 313,
                "menu_name" => "Log report",
                "parent_id" => 105,
                "link" => "log-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 300,
                "menu_name" => "Coverage report",
                "parent_id" => 105,
                "link" => "coverage-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 292,
                "menu_name" => "Device list",
                "parent_id" => 105,
                "link" => "devices",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 297,
                "menu_name" => "Action reminder",
                "parent_id" => 105,
                "link" => "document-action-reminder",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),




            array(
                "id" => 281,
                "menu_name" => "Application",
                "parent_id" => 280,
                "link" => "payroll/application",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 285,
                "menu_name" => "Salary",
                "parent_id" => 280,
                "link" => "payroll/salary",
                "icon" => "<i class='material-icons'>arrow_forward</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
//            array(
//                "id" => 294,
//                "menu_name" => "Attendance request",
//                "parent_id" => 280,
//                "link" => "payroll/attendance_request",
//                "icon" => "<i class='material-icons'>arrow_forward</i>",
//                "active" => 1,
//                "menu_type" => "single",
//                "admin" => 1,
//                "promoter" => 0,
//                "worker" => 1,
//                "system_designer" => 1,
//                "side_bar_view" => 1
//            ),



            array(
                "id" => 279,
                "menu_name" => "Shift enrolment",
                "parent_id" => 280,
                "link" => "shifts",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 316,
                "menu_name" => "Day off configuration",
                "parent_id" => 280,
                "link" => "day-off-configuration",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 293,
                "menu_name" => "Manual attendance",
                "parent_id" => 280,
                "link" => "attendance",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 319,
                "menu_name" => "Staff movement",
                "parent_id" => 280,
                "link" => "staff-movement",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 314,
                "menu_name" => "Selfie attendance",
                "parent_id" => 280,
                "link" => "selfie-attendance",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 299,
                "menu_name" => "Coverage",
                "parent_id" => 280,
                "link" => "payroll-coverage",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


            array(
                "id" => 282,
                "menu_name" => "Calendar",
                "parent_id" => 280,
                "link" => "calendar/default/0",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 283,
                "menu_name" => "Pay structure",
                "parent_id" => 280,
                "link" => "pay-structure-templates",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 284,
                "menu_name" => "Salary generate",
                "parent_id" => 280,
                "link" => "salary-generate",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 301,
                "menu_name" => "Roster duty plan",
                "parent_id" => 280,
                "link" => "roster-duty-plan",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 306,
                "menu_name" => "Mail template",
                "parent_id" => 280,
                "link" => "payroll-notification-settings",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),








            array(
                "id" => 190,
                "menu_name" => "Utilities & Tool",
                "parent_id" => 0,
                "link" => "#",
                "icon" => "<i class='material-icons'>bookmark_border</i>",
                "active" => 1,
                "menu_type" => "multiple",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 124,
                "menu_name" => "User flow",
                "parent_id" => 190,
                "link" => "route-history-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),



            array(
                "id" => 144,
                "menu_name" => "Inventory Flow",
                "parent_id" => 190,
                "link" => "stock-transactions-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 177,
                "menu_name" => "Audit report",
                "parent_id" => 190,
                "link" => "audit-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
//            array(
//                "id" => 240,
//                "menu_name" => "Courier pricing rule",
//                "parent_id" => 190,
//                "link" => "courier-pricing-rules",
//                "icon" => "",
//                "active" => 1,
//                "menu_type" => "single",
//                "admin" => 1,
//                "promoter" => 0,
//                "worker" => 0,
//                "system_designer" => 1,
//                "side_bar_view" => 1
//            ),
            array(
                "id" => 241,
                "menu_name" => "Courier",
                "parent_id" => 190,
                "link" => "couriers",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 219,
                "menu_name" => "Notes",
                "parent_id" => 190,
                "link" => "document-note-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 218,
                "menu_name" => "Device",
                "parent_id" => 190,
                "link" => "logged-device-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
            array(
                "id" => 235,
                "menu_name" => "Location tracking",
                "parent_id" => 190,
                "link" => "location-tracking",
                "icon" => "<i class='material-icons'>location_searching</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "auditor" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),

            array(
                "id" => 123,
                "menu_name" => "Delete report",
                "parent_id" => 190,
                "link" => "delete-report",
                "icon" => "<i class='material-icons'>timeline</i>",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 1,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),
//            array(
//                "id" => 216,
//                "menu_name" => "SR location",
//                "parent_id" => 190,
//                "link" => "sale-representative-location",
//                "icon" => "",
//                "active" => 1,
//                "menu_type" => "single",
//                "admin" => 1,
//                "promoter" => 0,
//                "worker" => 0,
//                "system_designer" => 1,
//                "side_bar_view" => 1
//            ),
//            array(
//                "id" => 277,
//                "menu_name" => "Admin location",
//                "parent_id" => 190,
//                "link" => "admin-location",
//                "icon" => "",
//                "active" => 1,
//                "menu_type" => "single",
//                "admin" => 1,
//                "promoter" => 0,
//                "worker" => 0,
//                "system_designer" => 1,
//                "side_bar_view" => 1
//            ),


            array(
                "id" => 237,
                "menu_name" => "Stock increment",
                "parent_id" => 190,
                "link" => "stock-increment-report",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 1,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),




            array(
                "id" => 40,
                "menu_name" => "Item enroll to DC",
                "parent_id" => 1,
                "link" => "branch-items",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "admin" => 0,
                "promoter" => 0,
                "worker" => 0,
                "system_designer" => 1,
                "side_bar_view" => 1
            ),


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
                "side_bar_view" => 1

            ),
            array(
                "id" => 248,
                "menu_name" => "Wallet",
                "parent_id" => 0,
                "link" => "wallet",
                "icon" => "<i class='material-icons'>bookmark_border</i>",
                "active" => 1,
                "menu_type" => "single",
                "referrer" => 1,
                "side_bar_view" => 1
            ),



        );

        if ($this->assistant->client->logged_user_type() == 'distributor'){
            $list[] = array(
                "id" => 207,
                "menu_name" => "Requisition",
                "parent_id" => 0,
                "link" => "requisition",
                "icon" => "<i class='material-icons'>add_to_queue</i>",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 1
            );
            $list[] = array(
                "id" => 212,
                "menu_name" => "Store",
                "parent_id" => 0,
                "link" => "stores/".$this->assistant->client->logged_user_id(),
                "icon" => "<i class='material-icons'>store</i>",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 1
            );
            $list[] = array(
                "id" => 213,
                "menu_name" => "Sale representative",
                "parent_id" => 0,
                "link" => "handlers/sale_representative/".$this->assistant->client->logged_user_id(),
                "icon" => "<i class='material-icons'>accessibility</i>",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 1
            );



            $list[] = array(
                "id" => 202,
                "menu_name" => "distributor",
                "parent_id" => 0,
                "link" => "distributor",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );
            $list[] = array(
                "id" => 204,
                "menu_name" => "edit-distributor",
                "parent_id" => 0,
                "link" => "edit-distributor",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );

            $list[] = array(
                "id" => 203,
                "menu_name" => "sale representative",
                "parent_id" => 0,
                "link" => "handlers",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );
            $list[] = array(
                "id" => 205,
                "menu_name" => "edit-profile",
                "parent_id" => 0,
                "link" => "edit-profile",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );
            $list[] = array(
                "id" => 206,
                "menu_name" => "add-controller",
                "parent_id" => 0,
                "link" => "add-controller",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );
            $list[] = array(
                "id" => 208,
                "menu_name" => "invoice/sale",
                "parent_id" => 0,
                "link" => "invoice/sale",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );
            $list[] = array(
                "id" => 209,
                "menu_name" => "invoice/draft",
                "parent_id" => 0,
                "link" => "invoice/draft",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );


            $list[] = array(
                "id" => 210,
                "menu_name" => "edit-store",
                "parent_id" => 0,
                "link" => "edit-store",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );
            $list[] = array(
                "id" => 211,
                "menu_name" => "store",
                "parent_id" => 0,
                "link" => "store",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );
            $list[] = array(
                "id" => 214,
                "menu_name" => "add-store",
                "parent_id" => 0,
                "link" => "add-store",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "distributor" => 1,
                "side_bar_view" => 0

            );


        }

        elseif ($this->assistant->client->logged_user_type() == 'sale_representative'){
            $list[] = array(
                "id" => 201,
                "menu_name" => "Sale order",
                "parent_id" => 0,
                "link" => "sale-order",
                "icon" => "<i class='material-icons'>shopping_basket</i>",
                "active" => 1,
                "menu_type" => "single",
                "sale_representative" => 1,
                "side_bar_view" => 1
            );


        }

        elseif ($this->assistant->client->logged_user_type() == 'customer'){
            $list[] = array(
                "id" => 220,
                "menu_name" => "Invoice",
                "parent_id" => 0,
                "link" => "invoice/sale",
                "icon" => "<i class='material-icons'>library_books</i>",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 1
            );
            $list[] = array(
                "id" => 221,
                "menu_name" => "undelivered",
                "parent_id" => 0,
                "link" => "invoice/undelivered",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 222,
                "menu_name" => "challan",
                "parent_id" => 0,
                "link" => "invoice/challan",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 223,
                "menu_name" => "return",
                "parent_id" => 0,
                "link" => "invoice/return",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 224,
                "menu_name" => "change",
                "parent_id" => 0,
                "link" => "invoice/change",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 225,
                "menu_name" => "cancel",
                "parent_id" => 0,
                "link" => "invoice/cancel",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 233,
                "menu_name" => "invoice_money_receipt",
                "parent_id" => 0,
                "link" => "invoice/invoice_money_receipt",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 234,
                "menu_name" => "change_money_receipt",
                "parent_id" => 0,
                "link" => "invoice/change_money_receipt",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );


            $list[] = array(
                "id" => 229,
                "menu_name" => "edit-customer",
                "parent_id" => 0,
                "link" => "edit-customer",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 236,
                "menu_name" => "support",
                "parent_id" => 0,
                "link" => "support",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 245,
                "menu_name" => "order proceed",
                "parent_id" => 0,
                "link" => "order-proceed",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "customer" => 1,
                "side_bar_view" => 0
            );





        }
        elseif ($this->assistant->client->logged_user_type() == 'vendor'){
            $list[] = array(
                "id" => 226,
                "menu_name" => "Bill",
                "parent_id" => 0,
                "link" => "bill/purchase",
                "icon" => "<i class='material-icons'>library_books</i>",
                "active" => 1,
                "menu_type" => "single",
                "vendor" => 1,
                "side_bar_view" => 1
            );
            $list[] = array(
                "id" => 227,
                "menu_name" => "return",
                "parent_id" => 0,
                "link" => "bill/return",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "vendor" => 1,
                "side_bar_view" => 0
            );

            $list[] = array(
                "id" => 230,
                "menu_name" => "vendor",
                "parent_id" => 0,
                "link" => "vendor",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "vendor" => 1,
                "side_bar_view" => 0
            );
            $list[] = array(
                "id" => 231,
                "menu_name" => "edit vendor",
                "parent_id" => 0,
                "link" => "edit-vendor",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "vendor" => 1,
                "side_bar_view" => 0
            );




        }
        elseif ($this->assistant->client->logged_user_type() == 'referrer'){
            $list[] = array(
                "id" => 250,
                "menu_name" => "Edit profile",
                "parent_id" => 0,
                "link" => "edit-profile",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "referrer" => 1,
                "side_bar_view" => 0
            );

        }


        if ($setting_instance->payroll){
            $list[] = array(
                "id" => 290,
                "menu_name" => "Download ZKT Middleware",
                "parent_id" => 1,
                "link" => "zkt-middleware-download",
                "icon" => "",
                "active" => 1,
                "menu_type" => "single",
                "system_designer" => 1,
                "side_bar_view" => 1
            );

        }






        $list = array_merge($top_menus,$list);
        $remove_list = array();

        $setting_instance->update_branch_types_property();
        $setting_instance->update_required_document_property();
        $setting_instance->update_pos_property();
        $setting_instance->update_app_balance_view_property();
        $setting_instance->update_payroll_property();
        $setting_instance->update_lc_shipment_property();




        //// menu visible by system accessible menus permissions
        if ($this->filter_by_system_accessible and ($this->assistant->client->logged_user_type() == "admin" or $this->assistant->client->logged_user_type() == "system_designer")){
            $accessible_menus = (new SystemAccessibleMenu($this->assistant->crud->connection))->get_system_accessible_menus("","access_menu","admin");
            if ($accessible_menus){
                foreach ($list as $index => $item){
                    if (!$array_instance->query_in_array($accessible_menus,array(
                        "value" => $item['id']
                    )) and ($item['id'] != 1 and $item['parent_id'] != 1)){
                        unset($list[$index]);
                    }
                }
            }
            $list = array_values($list);
        }

        foreach ($setting_instance->branch_types as $branch_type => $value){
            if (!$value){
                $index = $array_instance->index_number_in_array($list,"link","branches/".$branch_type);
                if (strlen($index)) {
                    $remove_list[] = $index;
                }
            }

        }

        foreach ($setting_instance->required_documents as $document_type => $type_options){
            foreach ($type_options as $key => $value){
                if (!$value){

                    $index = $array_instance->index_number_in_array($list,"link","$document_type/".$key);
                    if (strlen($index)){
                        $remove_list[] = $index;
                    }

                }
            }


        }

        /// manufacture template remove if documents off
        if (!$setting_instance->is_manufacture_switch_on()){

            $exclude_links = ["manufacture-templates","manufacture","manufacture/raw_to_finish_goods","manufacture/raw_to_pipeline","manufacture/pipeline_to_finish_goods"."manufacture/refurbished_to_finish_goods"];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }

        }
        if (!$setting_instance->ecommerce){
            $exclude_links = ["product-sections","sliders","dynamic-page-manager","footer-sections","ecommerce-other-settings","ecommerce"];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }

        }
        if (!$setting_instance->payroll){
            $exclude_links = [
                "payroll"
                ,"shifts"
                ,"calendar/default/0"
                ,"payroll/application"
                ,"pay-structure-templates"
                ,"devices"
                ,"salary-report"
                ,"salary-sheet-report"
                ,"salary-generate"
                ,"attendance"
                ,"staff-movement"
            ];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }

        }


        if (!$setting_instance->ecommerce and !$setting_instance->delivery_api){
            $exclude_links = ["courier-pricing-rules","couriers"];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }

        }



        if (!$setting_instance->doctor_and_patient){
            $index = $array_instance->index_number_in_array($list,"link","patient-report/statement");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }
        if (!$setting_instance->shipment){
            $index = $array_instance->index_number_in_array($list,"link","shipments");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }
        if (!$setting_instance->lc_shipment){
            $index = $array_instance->index_number_in_array($list,"link","lc-shipments");
            if (strlen($index)){
                $remove_list[] = $index;
            }
            $index = $array_instance->index_number_in_array($list,"link","lc-shipment-report");
            if (strlen($index)){
                $remove_list[] = $index;
            }

        }

        if (!$setting_instance->blog){
            $index = $array_instance->index_number_in_array($list,"link","blog-manager");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }


        if (!$setting_instance->item_set){
            $index = $array_instance->index_number_in_array($list,"link","item-sets");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }
        if (!$setting_instance->delivery_api){
            $index = $array_instance->index_number_in_array($list,"link","courier-reconciliation");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }
        if (!$setting_instance->party_statement_report){
            $index = $array_instance->index_number_in_array($list,"link","customer-statement-report");
            if (strlen($index)){
                $remove_list[] = $index;
            }
            $index = $array_instance->index_number_in_array($list,"link","supplier-statement-report");
            if (strlen($index)){
                $remove_list[] = $index;
            }

        }
        if (!$setting_instance->cold_storage_report){
            $index = $array_instance->index_number_in_array($list,"link","cold-storage-report");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }






        if (!$setting_instance->required_documents['receipt']['withdrawal_expense']){
            $index = $array_instance->index_number_in_array($list,"link","handlers/referrer");
            if (strlen($index)){
                $remove_list[] = $index;
            }
            $index = $array_instance->index_number_in_array($list,"link","affiliation");
            if (strlen($index)){
                $remove_list[] = $index;
            }

        }


        if (!$setting_instance->app_balance_view){
            $index = $array_instance->index_number_in_array($list,"link","app-activation");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }


        if (!$setting_instance->user_location_activity){

            $exclude_links = ["user-location-activity","location-tracking","selfie-attendance"];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }
        }


        if ($setting_instance->distribution){
            $exclude_links = ["customers","pos"];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }
            
        }
        else{
            $exclude_links = ["distributors","handlers/sale_representative","stores","sale-order","invoice/requisition","sale-representative-location"];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }

        }

        if ($this->assistant->client->logged_user_type() == "auditor"){
            $exclude_links = ["pos","invoice/draft","invoice/requisition","bill/draft"];
            foreach ($exclude_links as $link){
                $index = $array_instance->index_number_in_array($list,"link",$link);
                if (strlen($index)){
                    $remove_list[] = $index;
                }
            }

        }




        if (!$setting_instance->pos){
            $index = $array_instance->index_number_in_array($list,"link","pos");
            if (strlen($index)){
                $remove_list[] = $index;
            }

        }

        if (!$setting_instance->engagement){
            $index = $array_instance->index_number_in_array($list,"link","engagement");
            if (strlen($index)){
                $remove_list[] = $index;
            }
            
        }
        if (!$setting_instance->sms_gateway){
            $index = $array_instance->index_number_in_array($list,"link","system-notification-settings");
            if (strlen($index)){
                $remove_list[] = $index;
            }

        }

        if (!$setting_instance->doctor_and_patient){
            $index = $array_instance->index_number_in_array($list,"link","handlers/doctor");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }
        if (!$setting_instance->document_action_reminder){
            $index = $array_instance->index_number_in_array($list,"link","document-action-reminder");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }


        if (!$setting_instance->service['active']){
            $index = $array_instance->index_number_in_array($list,"link","services");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }
        elseif ($setting_instance->service['active'] && $setting_instance->service['item']){
            $index = $array_instance->index_number_in_array($list,"link","services");
            if (strlen($index)){
                $remove_list[] = $index;
            }
        }






        foreach ($remove_list as $index){
            unset($list[$index]);
        }
        $list = array_values($list);


        return $list;
    }

    function is_link_permitted($url,$menus=array()){
        $result = false;
        if (!$menus){
            $menus = $this->menus();
        }
        $link_info = (new ArrayAction())->filter_in_array( $menus,array('link' => $url),false );
        if ($link_info){
            $result = true;
            if ($this->assistant->client->logged_user_type() == 'admin'){
                $access = new Access($this->assistant->crud->connection);
                $access->update_properties($this->assistant->client->logged_user_id(),'access_menu','admin',$link_info['id']);

                if ($access->active == 0){
                    $result = false;
                }
            }

        }
        return $result;
    }

    function estimated_access_menus($type){
        if ($type == "auditor"){
            $type = "admin";
        }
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
        if ($type == "auditor"){
            $type = "admin";
        }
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
        $id_generator_instance = new IdInformation();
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