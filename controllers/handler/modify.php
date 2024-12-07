<?php
    class modify{

        public function __construct()
        {
            /// action reminder data update shortcut
            if (isset($_REQUEST['action_reminder_switch'])){
                $validation_instance = new DataValidator();
                $rules = [
                    'reminder_date' => 'required|date',
                    'reminder_status' => 'required',
                    'document_id' => 'required',
                    'note' => 'required',
                ];

                $validation = $validation_instance->validate($rules,array());
                if (!$validation->status){
                    $debugger = new Debugger();
                    $debugger->messages = $validation->messages;
                    $debugger->create_server_response();

                }
                else{
                    (new Document())->update_fields($_REQUEST['document_id'],array(
                        "reminder_date" => $_REQUEST['reminder_date'],
                        "reminder_status" => $_REQUEST['reminder_status'],
                    ));
                }
            }
            elseif (isset($_REQUEST['action_reminder_processing'])){
                (new Document())->update_fields($_REQUEST['document_id'],array(
                    "reminder_date" => '',
                    "reminder_status" => '',
                ));
            }
        }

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
                elseif ($controller_type == "auditor"){
                    $request_instance = new Auditor();
                    $result = $request_instance->update()->conclusion();
                }

                elseif ($controller_type == "system_designer"){
                    $request_instance = new SystemDesigner();
                    $result =  $request_instance->update()->conclusion();
                }
                elseif ($controller_type == "doctor"){
                    $request_instance = new Doctor();
                    $result =  $request_instance->update()->conclusion();
                }
                elseif ($controller_type == "referrer"){
                    $request_instance = new Referrer();
                    $result =  $request_instance->update()->conclusion();
                }

                elseif ($controller_type == "sale_representative"){
                    $request_instance = new SaleRepresentative();
                    $result =  $request_instance->update()->conclusion();
                }


            }
            return $result;
        }

        function software_info_update(){
            return (new Setting())->update_from_request()->conclusion();
        }
        function set_sale_representative_online(){
            return (new SaleRepresentative())->set_sale_representative_online()->conclusion();
        }
        function set_user_location_activity(){
            return (new UserLocationActivity())->save()->conclusion();
        }




        function advance_payment_adjustment($document_id){
            return (new AdvancePaymentAdjustment())->payments_adjustment($document_id)->conclusion();
        }

        function resend_bulk_push_pull(){
            return (new PushPullNotification())->send_campaign_notifications_from_request()->conclusion();
        }


        function customer_bulk_message_template_update(){
            $value = $_REQUEST['value'] ?? '';
            $template_type = $_REQUEST['template_type'] ?? '';
            $setting_instance = new Setting();
            $setting_instance->update_customer_bulk_message_template_property();
            $setting_instance->customer_bulk_message_templates[$template_type] = $value;
            $_REQUEST['type'] = "software_customer_bulk_message_templates";
            $_REQUEST['value'] = json_encode($setting_instance->customer_bulk_message_templates);

            return (new Setting())->update_from_request()->conclusion();
        }
        function payroll_message_template_update(){
            $value = $_REQUEST['value'] ?? '';
            $template_type = $_REQUEST['template_type'] ?? '';
            $setting_instance = new Setting();
            $setting_instance->update_payroll_message_template_property();
            $setting_instance->payroll_message_templates[$template_type] = $value;
            $_REQUEST['type'] = "software_payroll_message_templates";
            $_REQUEST['value'] = json_encode($setting_instance->payroll_message_templates);

            (new Setting())->update_from_request()->conclusion();

            $value = $_REQUEST[$template_type.'_subject'] ?? '';
            $setting_instance->payroll_message_subjects[$template_type] = $value;
            $_REQUEST['type'] = "software_payroll_message_subjects";
            $_REQUEST['value'] = json_encode($setting_instance->payroll_message_subjects);

            return (new Setting())->update_from_request()->conclusion();
            
            
        }


        function customer_bulk_promotion_switches_update(){
            $value = $_REQUEST['value'] ?? '';
            $template_type = $_REQUEST['template_type'] ?? '';
            $setting_instance = new Setting();
            $setting_instance->update_customer_bulk_message_template_property();
            $setting_instance->customer_bulk_promotion_switches[$template_type] = $value;
            $_REQUEST['type'] = "software_customer_bulk_promotion_switches";
            $_REQUEST['value'] = json_encode($setting_instance->customer_bulk_promotion_switches);

            return (new Setting())->update_from_request()->conclusion();
        }

        function payroll_message_switches_update(){
            $value = $_REQUEST['value'] ?? '';
            $template_type = $_REQUEST['template_type'] ?? '';
            $setting_instance = new Setting();
            $setting_instance->update_payroll_message_template_property();
            $setting_instance->payroll_message_switches[$template_type] = $value;
            $_REQUEST['type'] = "software_payroll_message_switches";
            $_REQUEST['value'] = json_encode($setting_instance->payroll_message_switches);

            return (new Setting())->update_from_request()->conclusion();
        }


        function update_cron_status($cron_type,$status){
            return (new CronReport())->update_cron_status($cron_type,$status)->conclusion();
        }



        function cron_error_solve($report_id){
            return (new CronReport())->cron_error_solve($report_id)->conclusion();
        }
        function seen_status_update($ids){
            return (new CustomerConversation())->update_seen_ids($ids)->conclusion();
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

        function edit_distributor(){
            $request_instance = new Distributor();
            return $request_instance->update()->conclusion();

        }
        function set_default_courier($id){
            $request_instance = new Courier();
            return $request_instance->set_default_courier($id)->conclusion();

        }

        function edit_courier_pricing_rule(){
            $request_instance = new CourierPricingRule();
            return $request_instance->update()->conclusion();

        }
        function edit_courier(){
            $request_instance = new Courier();
            return $request_instance->update()->conclusion();

        }
        function edit_courier_area(){
            $request_instance = new CourierArea();
            return $request_instance->update()->conclusion();

        }

        function edit_product_section(){
            $request_instance = new ProductSection();
            return $request_instance->update()->conclusion();

        }
        function edit_product_section_block(){
            $request_instance = new ProductSectionBlock();
            return $request_instance->update()->conclusion();

        }

        function content_sorting(){
            $request_instance = new ContentSorting();
            return $request_instance->update()->conclusion();

        }
        function edit_slider(){
            $request_instance = new Slider();
            return $request_instance->update()->conclusion();

        }



        function edit_dynamic_page(){
            return (new DynamicPage())->update()->conclusion();

        }
        function edit_blog(){
            return (new Blog())->update()->conclusion();

        }

        function edit_footer_section(){
            return (new FooterSection())->update()->conclusion();

        }

        function update_ecommerce_seo(){
            return (new EcommerceOtherSetting())->update_seo()->conclusion();

        }

        function update_ecommerce_brand_heading(){
            return (new EcommerceOtherSetting())->update_brand_heading()->conclusion();

        }

        function update_ecommerce_socials(){
            return (new EcommerceOtherSetting())->update_socials()->conclusion();

        }
        function update_ecommerce_assurance(){
            return (new EcommerceOtherSetting())->update_assurance()->conclusion();

        }


        function update_ecommerce_logo(){
            return (new EcommerceOtherSetting())->update_logo()->conclusion();

        }

        function update_ecommerce_login_banner(){
            return (new EcommerceOtherSetting())->update_login_banner()->conclusion();

        }

        function edit_item(){
            $request_instance = new Item();
            return $request_instance->update()->conclusion();
        }
        function edit_service(){
            $request_instance = new Service();
            return $request_instance->update()->conclusion();
        }
        function edit_shipment(){
            $request_instance = new Shipment();
            return $request_instance->update()->conclusion();
        }
        function edit_lc_shipment(){
            $request_instance = new LCShipment();
            return $request_instance->update()->conclusion();
        }

        function lc_shipment_status_update(){
            $request_instance = new LCShipment();
            return $request_instance->manual_status_text_update()->conclusion();
        }

        function lc_shipment_claim_update(){
            $request_instance = new LCShipmentItem();
            return $request_instance->claim_update()->conclusion();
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
        function edit_manufacture_template(){
            $request_instance = new ManufactureTemplate();
            return $request_instance->update()->conclusion();
        }
        function edit_manufacture(){
            $document_type_option = $_REQUEST['type_option'] ?? '';
            $request_instance = null;
            if ($document_type_option == "raw_to_finish_goods"){
                $request_instance = new RawToFinishGoods();
            }
            elseif ($document_type_option == "raw_to_pipeline"){
                $request_instance = new RawToPipeLine();
            }
            elseif ($document_type_option == "pipeline_to_finish_goods"){
                $request_instance = new PipeLineToFinishGoods();
            }
            elseif ($document_type_option == "refurbished_to_finish_goods"){
                $request_instance = new RefurbishedToFinishGoods();
            }
            return $request_instance->edit()->conclusion();
        }


        function change_payment_request_status(){
            $request_instance = new Payment();
            return $request_instance->edit()->conclusion();
        }

        function transfer_confirmation(){
            $request_instance = new Receive();
            return $request_instance->transfer_confirmation()->conclusion();
        }
        function stock_requisition_confirmation(){
            $request_instance = new StockRequisitionReceive();
            return $request_instance->transfer_confirmation()->conclusion();
        }

        function stock_requisition_delivery(){
            $request_instance = new StockRequisitionDelivery();
            return $request_instance->transfer_confirmation()->conclusion();
        }



        function edit_branch(){
            $request_instance = new Branch();
            return $request_instance->update()->conclusion();
        }
        function edit_store(){
            $request_instance = new Store();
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
            elseif ($document_type_option == "payment_to_supplier"){
                $request_instance = new ReceiptPaymentToSupplier();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "collection_from_customer"){
                $request_instance = new ReceiptCollectionFromCustomer();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "customer_balance_adjustment"){
                $request_instance = new ReceiptCustomerBalanceAdjustment();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "supplier_balance_adjustment"){
                $request_instance = new ReceiptSupplierBalanceAdjustment();
                $result = $request_instance->edit()->conclusion();
            }

            elseif ($document_type_option == "payment_to_customer"){
                $request_instance = new ReceiptPaymentToCustomer();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "collection_from_supplier"){
                $request_instance = new ReceiptCollectionFromSupplier();
                $result = $request_instance->edit()->conclusion();
            }





            elseif ($document_type_option == "contra"){
                $request_instance = new ReceiptContra();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "withdrawal_expense"){
                $request_instance = new Withdrawal();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "recurring_in"){
                $request_instance = new RecurringIn();
                $result = $request_instance->edit()->conclusion();
            }
            elseif ($document_type_option == "recurring_out"){
                $request_instance = new RecurringOut();
                $result = $request_instance->edit()->conclusion();
            }


            


            return $result;
        }

        function edit_cash_sale_draft(){
            $request_instance = new SaleDraftEdit();
            return $request_instance->edit()->conclusion();
        }
        function edit_salary(){
            $request_instance = new Salary();
            return $request_instance->edit()->conclusion();
        }
        function edit_application(){
            $request_instance = new Application();
            return $request_instance->edit()->conclusion();
        }


        function edit_quotation_draft(){
            $request_instance = new SaleDraftEdit();
            return $request_instance->edit()->conclusion();
        }

        function edit_purchase_draft(){

            $request_instance = new PurchaseDraftEdit(null,$_REQUEST['type_option'] == "requisition" ? 72 : null);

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
        function edit_finish_goods(){
            if ($_REQUEST['type_option'] == 'RawToPipeLine'){
                $request_instance = new RawToPipeLine();
            }
            else{
                $request_instance = new RawToFinishGoods();
            }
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
        function edit_bill_stock_receive(){
            $request_instance = new PurchaseReceive();
            return $request_instance->edit()->conclusion();

        }


        function edit_undelivered_cancel(){
            $document_type = $_REQUEST['document_type'];
            if ($document_type == "invoice"){
                $request_instance = new UndeliveredCancel();
            }
            else{
                $request_instance = new PurchaseUndeliveredCancel();
            }

            return $request_instance->edit()->conclusion();

        }

        function user_setting_update(){
            $request_instance = new SettingsByProfile();
            return $request_instance->update_from_request()->conclusion();

        }
        function withdrawal_cancel($document_id){
            $request_instance = new Withdrawal();
            return $request_instance->withdrawal_cancel($document_id)->conclusion();

        }

        function set_token(){
            $account_head = new AccountHead();
            $account_head->update_properties($_REQUEST['bank_id'] ?? 0);
            if ($account_head->api_configuration_type == "bkash"){
                return (new AutoTransaction($account_head->assistant->crud->connection))->set_token()->conclusion();
            }
            else{
                return (new ShurjoPayAutoTransaction($account_head->assistant->crud->connection))->set_token()->conclusion();
            }

        }

        function edit_item_set(){
            return (new ItemSet())->update()->conclusion();
        }

        function edit_pay_structure_template(){
            return (new PayStructure())->update()->conclusion();
        }


        function document_delivery_status_update($document_id){
            $debugger = new Debugger();
            $debugger->data = $_REQUEST['delivery_status'] ?? 0;
            $document_instance = new Document();
            $document_instance->update_delivery_status($document_id,$debugger->data);
            $debugger->status = 1;
            $debugger->add_message("Delivery status updated");
            return $debugger->conclusion();
        }

        function edit_shift(){
            $request_instance = new Shift();
            return $request_instance->update()->conclusion();

        }
        function edit_calendar_event(){
            $request_instance = new Calendar();
            return $request_instance->update()->conclusion();

        }
        function update_system_accessible_menu(){
            $request_instance = new SystemAccessibleMenu();
            return $request_instance->update_system_accessible_menu()->conclusion();

        }
        function edit_workflow_operation(){
            $request_instance = new ManufactureWorkflowOperation();
            return $request_instance->update()->conclusion();

        }


        function update_workflow_action(){
            $debugger = new Debugger();
            try{
                $request_instance = new ManufactureWorkflowOperationAction();
                $request_instance->update($_REQUEST['id'],array(
                    "start_date" => $_REQUEST['start_date'],
                    "end_date" => $_REQUEST['end_date'],
                ));
                $debugger->status = 1;
            }catch (Exception $exception){
                $debugger->add_error($exception->getMessage());
            }


            return $debugger->conclusion();

        }

        function update_workflow_action_status(){
            $debugger = new Debugger();
            try{
                $request_instance = new ManufactureWorkflowOperationAction();
                $request_instance->update_properties($_REQUEST['id']);
                $request_instance->update($_REQUEST['id'],array(
                    "status" => $_REQUEST['status'],
                    "comment" => $_REQUEST['comment'],
                ));
                $note_instance = new ManufactureWorkflowOperationActionNote($request_instance->assistant->crud->connection);
                $note_instance->action_id = $_REQUEST['id'];
                $note_instance->operation_id = $request_instance->operation_id;
                $note_instance->time = $request_instance->assistant->time->current_time_stamp();
                $note_instance->note = $_REQUEST['comment'];
                $note_instance->create();
                $debugger->status = 1;
            }catch (Exception $exception){
                $debugger->add_error($exception->getMessage());
            }

            return $debugger->conclusion();

        }

        function save_coverage(){
            $request_instance = new PayrollCoverage();
            return $request_instance->update()->conclusion();
        }

        function disable_coverage($user_id){
            $debugger = new Debugger();
            try{
                (new Admin())->deactivate_proxy_attendance($user_id);
                $debugger->status = 1;
            }catch (Exception $exception){
                $debugger->add_error($exception->getMessage());
            }
            return $debugger->conclusion();
        }









    }