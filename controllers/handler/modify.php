<?php
    class modify{

        function edit_profile($sub_domain=null){
            $result = array();
            $id_information_instance = new IdInformation();
            $user_id = $_REQUEST['user_id'] ?? '';
            if ($user_id){
                $controller_type = $id_information_instance->id_type_name($user_id);
                if ($controller_type == "admin"){
                    $request_instance = new Admin();
                    $result = $request_instance->update()->conclusion();
                }
                elseif ($controller_type == "system_designer"){
                    $request_instance = new SystemDesigner();
                    $result =  $request_instance->update()->conclusion();
                }
            }
            return $result;
        }

        function software_info_update(){
            return (new Setting())->update_from_request()->conclusion();
        }

        function cron_error_solve($report_id){
            return (new CronReport())->cron_error_solve($report_id)->conclusion();
        }


        function branch_bank_assign(){
            return (new BranchBankCash())->update_assign()->conclusion();
        }
        function pwa_configuration(){
            return (new PWAConfiguration())->make()->conclusion();
        }



        function save_document_element_in_accounts($business_id){
            $_REQUEST['business_type_id'] = $business_id;

            $request_instance = new DocumentElementsInAccounts();
            return $request_instance->update()->conclusion();
        }

        function save_accounts_mask($business_id){
            $_REQUEST['business_type_id'] = $business_id;

            $request_instance = new AccountsMask();
            return $request_instance->update()->conclusion();
        }
        function save_accounts_report_template($template){
            $_REQUEST['template'] = $template;

            $request_instance = new AccountsReportTemplate();
            return $request_instance->update()->conclusion();
        }



        function edit_customer_vendor(){
            $result = array();
            $id_information_instance = new IdInformation();
            $user_id = $_REQUEST['user_id'] ?? '';
            if ($user_id){
                $controller_type = $id_information_instance->id_type_name($user_id);
                if ($controller_type == "customer"){
                    $request_instance = new Customer();
                    $result = $request_instance->update()->conclusion();
                }
                elseif ($controller_type == "vendor"){
                    $request_instance = new Vendor();
                    $result =  $request_instance->update()->conclusion();
                }
            }
            return $result;
        }
        function edit_item(){
            $request_instance = new Item();
            return $request_instance->update()->conclusion();
        }

        function update_accounts_default_map(){
            $request_instance = new AccountsDefaultMap();
            $request_instance->update_properties($_REQUEST['document_type_option_id'] ?? 0,$_REQUEST['secondary_account_id'] ?? 0);

            return $request_instance->assign()->conclusion();
        }
        function edit_map_source(){
            $result = array();
            $parent_id = $_REQUEST['parent_id'] ?? 0;
            $secondary_account_id = $_REQUEST['secondary_account_id'] ?? 0;

            if ($secondary_account_id){
                $request_instance = new AccountHead();
                $result = $request_instance->update()->conclusion();
            }
            elseif ($parent_id == 0){
                $request_instance = new PrimaryAccount();
                $result = $request_instance->update()->conclusion();
            }

            else{
                $request_instance = new SecondaryAccount();
                $result = $request_instance->update()->conclusion();
            }

            return $result;

        }


        function edit_item_unit(){
            $request_instance = new Unit();
            return $request_instance->update_request()->conclusion();
        }
        function change_payment_request_status(){
            $request_instance = new Payment();
            return $request_instance->edit()->conclusion();
        }




        function edit_branch(){
            $request_instance = new Branch();
            return $request_instance->update()->conclusion();
        }


        function edit_business_category(){
            $request_instance = new BusinessType();
            return $request_instance->update()->conclusion();

        }



        function edit_invoice_bill(){
            $result = array();
            $document_type = $_REQUEST['document_type'] ?? '';
            $document_type_option = $_REQUEST['type_option'] ?? '';

            if ($document_type_option == "sale"){
                $request_instance = new Sale();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "purchase"){
                $request_instance = new Purchase();
                $result = $request_instance->edit()->conclusion();
            }

            return $result;
        }

        function change_stock_recognition_status(){
            $result = array();
            $document_type = $_REQUEST['document_type'] ?? '';
            $document_type_option = $_REQUEST['type_option'] ?? '';

            if ($document_type_option == "stock-in"){
                $request_instance = new StockInStatusUpdate();
                $result = $request_instance->update()->conclusion();
            }
            elseif ($document_type_option == "stock-out"){
                $request_instance = new StockOutStatusUpdate();
                $result = $request_instance->update()->conclusion();
            }

            return $result;
        }

        function edit_receipt(){
            $result = array();
            $document_type = $_REQUEST['document_type'] ?? '';
            $document_type_option = $_REQUEST['type_option'] ?? '';

            if ($document_type_option == "collection"){
                $request_instance = new ReceiptCollection();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "payment"){
                $request_instance = new ReceiptPayment();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "contra"){
                $request_instance = new ReceiptContra();
                $result = $request_instance->edit()->conclusion();
            }


            return $result;
        }

        function edit_cash_sale_draft(){
            $request_instance = new SaleDraftEdit();
            return $request_instance->edit()->conclusion();
        }

        function edit_stock_in_draft(){
            $request_instance = new StockInDraftEdit();
            return $request_instance->edit()->conclusion();
        }

        function edit_transfer(){
            $request_instance = new Transfer();
            return $request_instance->edit()->conclusion();
        }
        function edit_damage_out(){
            $request_instance = new Damage();
            return $request_instance->edit()->conclusion();
        }


        function edit_invoice_bill_return(){
            $document_type_option = $_REQUEST['type_option'] ?? '';
            $document_type = $_REQUEST['document_type'] ?? '';
            if ($document_type == "invoice"){
                $request_instance = new SaleReturn();
                return $request_instance->edit()->conclusion();
            }
            else{
                $request_instance = new PurchaseReturn();
                return $request_instance->edit()->conclusion();
            }

        }

        function edit_delivery_change(){
            $request_instance = new SaleChange();
            return $request_instance->edit()->conclusion();

        }

        function edit_undelivered_cancel(){
            $request_instance = new UndeliveredCancel();
            return $request_instance->edit()->conclusion();

        }

        function user_setting_update(){
            $request_instance = new SettingsByProfile();
            return $request_instance->update_from_request()->conclusion();

        }

        function update_about_seo(){
            return (new AboutPageSetting())->update_seo()->conclusion();

        }
        function update_about_rsc(){
            return (new AboutPageSetting())->update_rsc()->conclusion();

        }

        function update_about_brand_heading(){
            return (new AboutPageSetting())->update_brand_heading()->conclusion();

        }

        function edit_about_page_videos(){
            return (new AboutPageVideo())->update()->conclusion();

        }

        function update_about_socials(){
            return (new AboutPageSetting())->update_socials()->conclusion();

        }
        function update_about_call_to_action(){
            return (new AboutPageSetting())->update_call_to_action()->conclusion();

        }
        function update_about_price_info(){
            return (new AboutPageSetting())->update_price_info()->conclusion();

        }
        function update_about_thread(){
            return (new AboutPageSetting())->update_thread()->conclusion();

        }
        function update_about_custom_price_logo(){
            return (new AboutPageSetting())->update_logo()->conclusion();

        }

        function branch_priority_update(){
            return (new AboutPageBrand())->branch_priority_update()->conclusion();

        }




        function edit_team(){
            return (new AboutPageTeam())->update()->conclusion();

        }
        function edit_feature(){
            return (new AboutPageFeature())->update()->conclusion();

        }

        function edit_brand(){
            return (new AboutPageBrand())->update()->conclusion();

        }
        function edit_dynamic_page(){
            return (new DynamicPage())->update()->conclusion();

        }

        function edit_price_facility(){
            return (new AboutPagePriceFacility())->update()->conclusion();

        }


        function contact_request_status_change($id){
            return (new ContactRequest())->request_confirm($id)->conclusion();

        }














    }