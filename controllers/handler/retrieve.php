<?php
    class retrieve{
        function basic_info(){
            $debugger = new Debugger();
            $request_instance = new AppRenderRequirement();
            $request_instance->update_properties();
            $debugger->add_property("basic_info",$request_instance->get_requirement());
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        function controller_info($user_id,$member_id = false){
            $request_instance = new Profile();
            $result = array();
            if ($member_id){
                $request_instance->update_properties_by_member_id($user_id,1);
                $result = $request_instance->user_info($request_instance->user_id);

            }
            else{
                $result = $request_instance->user_info($user_id);
            }
            return $result;
        }
        function admin_basic_info($user_id){
            $request_instance = new Admin();
            $request_instance->basic_update_properties($user_id);
            return $request_instance->get_admin();
        }


        function recaptcha_info(){
            $return_object = array(
                "status" => 1,
                "errors" => array(),
                "messages" => array()
            );
            $site_key = "6Lf9OlQUAAAAAMwvhh8jc7PGeBrm5fElUg3imcFU";
            $secret_key = "6Lf9OlQUAAAAACTruTgS9OjT7pWgT4vrLwYlV0Yr";
//            if ($this->common->is_online_host()){
//                $site_key = "6Le4wKgZAAAAAJNbeZ4KKv9cllrrXdPDziDMMYco";
//                $secret_key = "6Le4wKgZAAAAAEYnFi0Dt-VRvFcBZQ85y3-9nfGs";
//            }
            $return_object['site_key'] = $site_key;
            $return_object['secret_key'] = $secret_key;
            $recaptcha = 0;
            if (isset($_SESSION['recaptcha'])){
                $recaptcha = $_SESSION['recaptcha'];
            }
            if ($recaptcha >= 3){
                $return_object['recaptcha_switch'] = 1;
            }
            else{
                $return_object['recaptcha_switch'] = 0;
            }

            return $return_object;
        }
        public function  software_info(){
            $setting_instance = new Setting();
            $setting_instance->update_property();
            $setting_instance->update_branch_types_property();
            $setting_instance->update_required_document_property();
            $setting_instance->update_pos_property();
            $setting_instance->update_item_additional_fields_property();
            $setting_instance->update_pos_print_view_property();
            $setting_instance->update_store_locator_property();
            $setting_instance->set_manufacture_item_additional_field();
            $setting_instance->update_engagement_property();
            $setting_instance->update_sms_expiration_minute_property();
            $setting_instance->update_app_balance_view_property();
            $setting_instance->update_dbid_property();
            $setting_instance->update_payment_transaction_logo_property();
            $setting_instance->update_sale_sticker_print_property();
            $setting_instance->update_monitoring_positions_property();
            $setting_instance->update_payroll_property();
            $setting_instance->update_dashboard_sections_property();
            $setting_instance->update_lc_shipment_property();
            $setting_instance->update_payroll_extra_benefit_property();
            $setting_instance->update_stock_requisition_authorizers_property();
            $setting_instance->update_auto_stock_import_property();
            return $setting_instance->get_all_setting();
        }

        public function  initial_software_info(){
            $setting_instance = new Setting();
            $setting_instance->update_property();
            return $setting_instance->get_all_setting();
        }


        public function  customer_bulk_message_template(){
            $debugger = new Debugger();
            $setting_instance = new Setting();
            $setting_instance->update_customer_bulk_message_template_property();

            $debugger->data = $setting_instance->assistant->crud->object_vars_by_model(new System\Setting\Model\CustomerBulkMessageTemplateSettingPropertyView(),$setting_instance);
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        public function  payroll_message_template(){
            $debugger = new Debugger();
            $setting_instance = new Setting();
            $setting_instance->update_payroll_message_template_property();

            $debugger->data = $setting_instance->assistant->crud->object_vars_by_model(new System\Setting\Model\PayrollMessageTemplateSettingPropertyView(),$setting_instance);
            $debugger->status = 1;
            return $debugger->conclusion();
        }



        function bank_cash_types(){
            $debugger = new Debugger();
            $debugger->data = (new BankCash())->bank_cash_types();
            $debugger->status = 1;

            return $debugger;
        }
        function bank_cashes($branch_id=null,$with_assign = true){
            return (new BankCash())->get_bank_cashes($branch_id,$with_assign)->conclusion();
        }


        function dashboard_data(){
            $debugger = new Debugger();
            $assistant = new CommonAssistant();
            $debugger->data = array();


            $sale_purchase_finish = $_REQUEST['sale_purchase_finish'] ?? 0;
            $cash_flow_finish = $_REQUEST['cash_flow_finish'] ?? 0;
            $before_data = $_REQUEST['before_data'] ?? '';
            if ($before_data){
                $before_data = json_decode($before_data,true);
            }

            $debugger->add_property('sale_purchase_offset',0);
            $debugger->add_property('sale_purchase_finish',0);

            $debugger->add_property('cash_flow_offset',0);
            $debugger->add_property('cash_flow_finish',0);

            $array_instance = new ArrayAction();

            if (!$sale_purchase_finish){
                $sale_purchase_data = (new DashboardSalePurchaseFlow($assistant->crud->connection))->get_report($_REQUEST['sale_purchase_offset'] ?? 0);

                if ($before_data){
                    $before_sale_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Sale'
                    ));
                    if ($before_sale_data){
                        $sale_purchase_data->data['inflow']['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_sale_data['data']),explode(',',$sale_purchase_data->data['inflow']['data'])))));
                        $sale_purchase_data->data['inflow']['total'] += $before_sale_data['total'];
                    }


                    $before_purchase_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Purchase'
                    ));
                    if ($before_purchase_data){
                        $sale_purchase_data->data['outflow']['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_purchase_data['data']),explode(',',$sale_purchase_data->data['outflow']['data'])))));
                        $sale_purchase_data->data['outflow']['total'] += $before_purchase_data['total'];
                    }
                    


                }



                $debugger->data[] = $sale_purchase_data->data['inflow'];
                $debugger->data[] = $sale_purchase_data->data['outflow'];

                $debugger->add_property('sale_purchase_offset',$sale_purchase_data->offset);
                $debugger->add_property('sale_purchase_finish',$sale_purchase_data->finish);
            }


            if (!$cash_flow_finish){
                $cash_flow_data = (new DashboardCashFlow($assistant->crud->connection))->get_report($_REQUEST['cash_flow_offset'] ?? 0);

                if ($before_data){
                    $before_cash_in_flow_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Cash_inflow'
                    ));
                    if ($before_cash_in_flow_data){
                        $cash_flow_data->data['inflow']['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_cash_in_flow_data['data']),explode(',',$cash_flow_data->data['inflow']['data'])))));
                        $cash_flow_data->data['inflow']['total'] += $before_cash_in_flow_data['total'];
                    }
                    
                    $before_cash_out_flow_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Cash_outflow'
                    ));
                    if ($before_cash_out_flow_data){
                        $cash_flow_data->data['outflow']['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_cash_out_flow_data['data']),explode(',',$cash_flow_data->data['outflow']['data'])))));
                        $cash_flow_data->data['outflow']['total'] += $before_cash_out_flow_data['total'];
                    }
                    


                }




                $debugger->data[] = $cash_flow_data->data['inflow'];
                $debugger->data[] = $cash_flow_data->data['outflow'];
                $debugger->add_property('cash_flow_offset',$cash_flow_data->offset);
                $debugger->add_property('cash_flow_finish',$cash_flow_data->finish);
            }


            $debugger->status = 1;

            return $debugger->conclusion();
        }

        function distributor_dashboard_data(){
            $debugger = new Debugger();
            $assistant = new CommonAssistant();
            $debugger->data = array();



            $before_data = $_REQUEST['before_data'] ?? '';
            if ($before_data){
                $before_data = json_decode($before_data,true);
            }

            $sale_order_finish = $_REQUEST['sale_order_finish'] ?? 0;
            $debugger->add_property('sale_order_offset',0);

            $array_instance = new ArrayAction();

            if (!$sale_order_finish){
                $sale_order_data = (new DashboardDistributorSaleOrder($assistant->crud->connection))->get_report($_REQUEST['sale_order_offset'] ?? 0);

                if (!$sale_order_data->status){
                    $debugger->merge_issues_from_other($sale_order_data);
                    return $debugger->conclusion();
                }
                if ($before_data){
                    $before_sale_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Sale_order'
                    ));
                    if ($before_sale_data){
                        $sale_order_data->data['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_sale_data['data']),explode(',',$sale_order_data->data['data'])))));
                        $sale_order_data->data['total'] += $before_sale_data['total'];
                    }

                }

                $debugger->data[] = $sale_order_data->data;
                $debugger->add_property('sale_order_offset',$sale_order_data->offset);
                $debugger->add_property('sale_order_finish',$sale_order_data->finish);
            }


            $order_item_variation_finish = $_REQUEST['order_item_variation_finish'] ?? 0;
            $debugger->add_property('order_item_variation_offset',0);


            $array_instance = new ArrayAction();

            if (!$order_item_variation_finish){
                $order_item_variation_data = (new DashboardDistributorSaleOrderItemVariation($assistant->crud->connection))->get_report($_REQUEST['order_item_variation_offset'] ?? 0);

                if (!$order_item_variation_data->status){
                    $debugger->merge_issues_from_other($order_item_variation_data);
                    return $debugger->conclusion();
                }
                if ($before_data){
                    $before_sale_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Order_item_variation'
                    ));
                    if ($before_sale_data){
                        $order_item_variation_data->data['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_sale_data['data']),explode(',',$order_item_variation_data->data['data'])))));
                        $order_item_variation_data->data['total'] += $before_sale_data['total'];
                    }

                }


                $debugger->data[] = $order_item_variation_data->data;
                $debugger->add_property('order_item_variation_offset',$order_item_variation_data->offset);
                $debugger->add_property('order_item_variation_finish',$order_item_variation_data->finish);
            }


            


            $debugger->status = 1;

            return $debugger->conclusion();
        }

        function referrer_dashboard_data(){
            $debugger = new Debugger();
            $assistant = new CommonAssistant();
            $debugger->data = array();

            $before_data = $_REQUEST['before_data'] ?? '';
            if ($before_data){
                $before_data = json_decode($before_data,true);
            }

            $commission_finish = $_REQUEST['commission_finish'] ?? 0;
            $debugger->add_property('commission_offset',0);

            $array_instance = new ArrayAction();

            if (!$commission_finish){
                $commission_data = (new DashboardReferrerCommission($assistant->crud->connection))->get_report($_REQUEST['commission_offset'] ?? 0);

                if (!$commission_data->status){
                    $debugger->merge_issues_from_other($commission_data);
                    return $debugger->conclusion();
                }
                if ($before_data){
                    $before_sale_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Total_commission'
                    ));
                    if ($before_sale_data){
                        $commission_data->data['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_sale_data['data']),explode(',',$commission_data->data['data'])))));
                        $commission_data->data['total'] += $before_sale_data['total'];
                    }

                }

                $debugger->data[] = $commission_data->data;
                $debugger->add_property('commission_offset',$commission_data->offset);
                $debugger->add_property('commission_finish',$commission_data->finish);
            }


            $withdrawal_finish = $_REQUEST['withdrawal_finish'] ?? 0;
            $debugger->add_property('withdrawal_offset',0);

            $array_instance = new ArrayAction();

            if (!$withdrawal_finish){
                $withdrawal_data = (new DashboardReferrerCashFlow($assistant->crud->connection))->get_report($_REQUEST['withdrawal_offset'] ?? 0);

                if (!$withdrawal_data->status){
                    $debugger->merge_issues_from_other($withdrawal_data);
                    return $debugger->conclusion();
                }
                if ($before_data){
                    $before_sale_data = $array_instance->query_in_array($before_data,array(
                        "name" => 'Withdrawal'
                    ));
                    if ($before_sale_data){
                        $withdrawal_data->data['data'] = join(',',$array_instance->remove_empty_elements(array_unique(array_merge(explode(',',$before_sale_data['data']),explode(',',$withdrawal_data->data['data'])))));
                        $withdrawal_data->data['total'] += $before_sale_data['total'];
                    }

                }

                $debugger->data[] = $withdrawal_data->data;
                $debugger->add_property('withdrawal_offset',$withdrawal_data->offset);
                $debugger->add_property('withdrawal_finish',$withdrawal_data->finish);
            }





            $debugger->status = 1;

            return $debugger->conclusion();
        }



        function customer_vendor_info($user_id,$member_id = false){
            $request_instance = new Profile();
            $result = array();
            if ($member_id){
                $request_instance->update_properties_by_member_id($user_id);
                $result = $request_instance->user_info($request_instance->user_id);

            }
            else{
                $result = $request_instance->user_info($user_id);
            }

            return $result;
        }

        function distributor_info($user_id,$member_id = false){
            $request_instance = new Profile();
            $result = array();
            if ($member_id){
                $request_instance->update_properties_by_member_id($user_id);
                $result = $request_instance->user_info($request_instance->user_id);

            }
            else{
                $result = $request_instance->user_info($user_id);
            }

            return $result;
        }

        function courier_pricing_rule_info($rule_id){
            $request_instance = new CourierPricingRule();
            $request_instance->update_properties($rule_id);
            return $request_instance->get_courier_pricing_rule();

        }
        function courier_info($courier_id){
            $request_instance = new Courier();
            $request_instance->update_properties($courier_id);
            return $request_instance->get_courier();

        }
        function courier_area_info($id){
            return (new CourierArea())->get_courier_area($id);

        }

        function slider_info($slider_id){
            $request_instance = new Slider();
            $request_instance->update_properties($slider_id);
            return $request_instance->get_slider();

        }

        function serial_info($serial){
            return (new ItemWarrantySerial())->get_serial_info($serial);
        }


        function get_slider($position){
            return (new Slider())->get_slider_by_position($position);

        }

        
        function product_section_info($id){
            $request_instance = new ProductSection();
            $request_instance->update_properties($id);
            return $request_instance->get_product_section();

        }

        function footer_section_info($id){
            $request_instance = new FooterSection();
            $request_instance->update_properties($id);
            return $request_instance->get_footer_section();

        }


        function product_section_block_info($id){
            $request_instance = new ProductSectionBlock();
            return $request_instance->get_detail_product_section_block($id);

        }
        function product_sections(){
            $request_instance = new ProductSection();
            return $request_instance->get_product_sections(array(
                "valid_block_data" => 1
            ))->conclusion();

        }
        function footer_sections(){
            $request_instance = new FooterSection();
            return $request_instance->get_footer_sections()->conclusion();

        }

        function couriers($only_ecommerce = 0){
            $request_instance = new Courier();
            return $request_instance->get_couriers(array(
                "only_ecommerce" => $only_ecommerce
            ))->conclusion();

        }

        function courier_pricing_rules(){
            $request_instance = new CourierPricingRule();
            return $request_instance->get_courier_pricing_rules()->conclusion();

        }




        function dynamic_pages(){
            $request_instance = new DynamicPage();
            return $request_instance->get_dynamic_pages()->conclusion();

        }




        public function get_business_types($stock_type=0){
            $debugger = new Debugger();
            $debugger->data = (new BusinessType())->get_business_types($stock_type);
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        public function get_all_business_types(){
            $debugger = new Debugger();
            $debugger->data = (new BusinessType())->get_all_business_types();
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        function pwa_configuration(){
            return (new PWAConfiguration())->get()->conclusion();
        }

        function manufacture_template_data($template_row_id){
            return (new ManufactureTemplate())->template_data($template_row_id)->conclusion();
        }




        function initiate(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            // compress css and js
            $other = new other();
            $result = $other->compress();
            if (!$result['status']){
                $return_object['errors'][] = "Compress failed!";
            }
            if ($return_object['errors'] or $return_object['messages']){
                $return_object['errors'][] = "Fail";
            }
            else{
                $return_object['status'] = 1;
                $return_object['messages'][] = "Done";
            }

//            $config_file = "/controllers/installer/config.txt";
//            $new_data = "";
//            $open_file = fopen($config_file,'r+');
//            while (!feof($open_file)){
//
//            }
            return $return_object;
            // initiate database table schema
        }
        function initiative_info(){
            $info = array(
                "database_update" => "Any update request not found"
            );
            return $info;
        }
        function main_menus(){
            $request_instance = new Menu();
            return $request_instance->main_menus();
        }

        function customer_enrol_basic_info(){
            $profile_instance = new Customer();
            return $profile_instance->get_enrol_requirement()->conclusion();
        }
        function controller_enrol_basic_info($controller_type,$connection = null){
            $profile_instance = new Profile();
            return $profile_instance->enrol_requirement($controller_type)->conclusion();
        }

        function estimated_access_branch_enrolment_data($division,$district){
            $profile_instance = new Profile();
            return $profile_instance->estimated_access_branch_enrolment_data($division,$district)->conclusion();
        }

        function enrol_system_accessible_menu_requirement_basic_info(){
            $profile_instance = new Setting();
            return $profile_instance->enrol_system_accessible_menu_requirement()->conclusion();
        }

        function get_admin_access_data($user_id){
            $profile_instance = new Admin();
            return $profile_instance->get_admin_access_data($user_id)->conclusion();
        }



        function login(){
            $request_instance = new Login();
            return $request_instance->login()->conclusion();
        }
        function cron_status($type){
            $request_instance = new CronReport();
            return $request_instance->cron_status($type)->conclusion();
        }
        function profit_and_loss_report_data($export=false){
            $request_instance = new ProfitLossReport();
            return $request_instance->get_report($export)->conclusion();
        }

        function ending_balance_dates(){
            $debugger = new Debugger();
            $request_instance = new AccountsEndingBalance();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function admin_dates(){
            $debugger = new Debugger();
            $request_instance = new Admin();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => date("Y-m-d"),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function delete_reason_dates(){
            $debugger = new Debugger();
            $request_instance = new DeleteReason();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function route_history_dates(){
            $debugger = new Debugger();
            $request_instance = new Route();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function sale_dates(){
            $debugger = new Debugger();
            $request_instance = new Sale();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function draft_sale_dates(){
            $debugger = new Debugger();
            $request_instance = new SaleDraft();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }



        function stock_expire_dates(){
            $debugger = new Debugger();
            $request_instance = new DocumentBaseStock();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function purchase_dates(){
            $debugger = new Debugger();
            $request_instance = new Purchase();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        function lc_shipment_dates(){
            $debugger = new Debugger();
            $request_instance = new LCShipment();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function stock_receive_dates(){
            $debugger = new Debugger();
            $request_instance = new Receive();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function stock_increment_dates(){
            $debugger = new Debugger();
            $request_instance = new BranchItemIncrement();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function bank_cash_transfer_dates(){
            $debugger = new Debugger();
            $request_instance = new ReceiptContra();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }



        function patient_dates(){
            $debugger = new Debugger();
            $request_instance = new Customer();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => date("Y-m-d"),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        function patient_schedule_dates(){
            $debugger = new Debugger();
            $request_instance = new CustomerTherapySchedule();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => date("Y-m-d"),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function audit_dates(){
            $debugger = new Debugger();
            $request_instance = new Document();
            $debugger->data = array(
                'start_date' => $request_instance->get_first_entry_date(),
                'end_date' => $request_instance->get_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        function action_reminder_dates(){
            $debugger = new Debugger();
            $request_instance = new Document();
            $debugger->data = array(
                'start_date' => $request_instance->get_action_reminder_first_entry_date(),
                'end_date' => $request_instance->get_action_reminder_last_entry_date(),
            );
            $debugger->status = 1;
            return $debugger->conclusion();
        }






        function get_earning_transfer_data(){
            $request_instance = new ProfitLossReport();
            $end_date = (new AccountsEndingBalance($request_instance->assistant->crud->connection))->get_last_entry_date();
            $_REQUEST['end_date'] = $end_date;
            $_REQUEST['start_date'] = $end_date;

            $result = $request_instance->get_report();
            $result->add_property('end_date',$end_date);
            return $result->conclusion();
        }

        function trial_balance_report_data($export=false){
            $request_instance = new TrialBalanceReport();
            return $request_instance->get_report($export)->conclusion();
        }
        function balance_sheet_report_data($export=false){
            $request_instance = new BalanceSheetReport();
            return $request_instance->get_report($export)->conclusion();
        }

        function get_default_customer(){
            return (new Customer())->get_default_customer()->conclusion();
        }
        function password_checker(){
            return (new Profile())->password_checker()->conclusion();
        }
        function distribution_summary_info($user_id){
            return (new Distributor())->summary_info($user_id)->conclusion();
        }



        function get_customer_last_chat(){
            return (new CustomerConversation())->customer_last_chat(array(
                "last_id" => $_REQUEST['last_id'] ?? 0,
                "peer" => $_REQUEST['peer'] ?? '',
                "title" => $_REQUEST['title'] ?? '',
            ),50)->conclusion();
        }

        function check_new_messages(){
            return (new CustomerConversation())->check_new_messages()->conclusion();
        }

        function check_message_seen($id){
            return (new CustomerConversation())->check_message_seen($id)->conclusion();
        }




        function get_pos_scan_item($keyword){
            $debugger = new Debugger();
            $item_instance = new Item();
            $item_info = $item_instance->get_item_by_barcode($keyword);
            if ($item_info){
                $branch_items = (new BranchItem())->estimate_branch_items(array(
                    "item_ids" => $item_info['item_id'],
                    "stock_required" => 1,
                    "pos" => 1,
                    "inventory_type" => 'finish_goods',
                ),1);
                $debugger->data = $branch_items->data[0] ?? array();
                if ($debugger->data){
                    $debugger->status = 1;
                }
            }

            return $debugger->conclusion();
        }



        function get_scan_item_set($keyword){
            $debugger = new Debugger();
            $item_instance = new ItemSet();
            $item_info = $item_instance->get_item_set_by_qrcode($keyword);
            if ($item_info){
                $array_instance = new ArrayAction();
                $units = (new ItemSetUnit($item_instance->assistant->crud->connection))->get_item_set_units_list($item_info['id']);
                $item_ids = array();
                foreach ($units as $unit){
                    $item_ids[] = $unit['item_id'];
                }

                $branch_items = (new BranchItem())->estimate_branch_items(array(
                    "item_ids" => $item_ids
                ),count($item_ids));

                foreach ($branch_items->data as $index => $item){
                    $filter = $array_instance->filter_in_array($units,array("item_id" => $item['item_id']),false,false,true);
                    if ($filter){
                        $branch_items->data[$index]['quantity'] = $filter['quantity'];
                    }
                }
                $debugger->data = array_merge($item_info,array(
                    "items" => $branch_items->data
                ));
                if ($debugger->data){
                    $debugger->status = 1;
                }
            }

            return $debugger->conclusion();
        }



        function get_pos_scan_clone_item($keyword){
            $debugger = new Debugger();
            $item_instance = new Item();
            $item_info = $item_instance->get_item_by_barcode($keyword);
            if ($item_info){
                $branch_items = (new Item())->estimate_items(array(
                    "item_ids" => $item_info['item_id'],
                    "clone_view" => true,
                ),1);
                $debugger->data = $branch_items->data[0] ?? array();
                if ($debugger->data){
                    $debugger->status = 1;
                }
            }

            return $debugger->conclusion();
        }


        function ecommerce_other_settings_data(){
            return (new EcommerceOtherSetting())->page_data()->conclusion();
        }

        function brands_data(){
            return (new EcommercePageBrand())->brands_data()->conclusion();
        }


        function dynamic_page_info($id,$label = false){
            $dynamic_page_instance = new DynamicPage();
            if ($label){
                $dynamic_page_instance->update_properties_by_label($id);
            }
            else{
                $dynamic_page_instance->update_properties($id);
            }
            return $dynamic_page_instance->get_dynamic_page();
        }

        function blog_info($id,$label = false){
            $blog_instance = new Blog();
            if ($label){
                $blog_instance->update_properties_by_label($id);
            }
            else{
                $blog_instance->update_properties($id);
            }
            return $blog_instance->get_blog();
        }
        


        function request_data_list($table_name="",$limit=0,$skip=0,$count=false){
            $result = array();
            $query_data = $_REQUEST['query_data'] ?? json_encode(array());
            $query_data = json_decode($query_data,true);
            $data_table_request = $query_data['data_table'] ?? false;
            if ($data_table_request){
                $table_name = $query_data['table_name'];
            }
            if ($table_name == "admins"){
                $request_instance = new Admin();
                $result = $request_instance->get_admins(array(
                    "search_keyword" => $query_data['search_keyword'] ?? '',
                    "institute_id" => $query_data['institute_id'] ?? '',
                ),$limit,$skip)->conclusion();
            }
            elseif ($table_name == "auditors"){
                $request_instance = new Auditor();
                $result = $request_instance->get_admins(array(
                    "search_keyword" => $query_data['search_keyword'] ?? ''
                ),$limit,$skip)->conclusion();
            }
            elseif ($table_name == "documents"){
                $result = array();
                $document_type = $query_data['document_type'] ?? '';
                $document_type_option = $query_data['type_option'] ?? '';
                $document_id = $query_data['document_id'] ?? '';
                $keyword = $query_data['keyword'] ?? '';


                if ($data_table_request){
                    $request_instance = new Document();
                    $result = $request_instance->data_table_format_list()->data;
                }
                else{
                    if ($document_type == "invoice" and $document_type_option == "sale"){
                        $pos_items = $query_data['pos'] ?? 0;
                        $request_instance = new Sale();
                        $result = $request_instance->get_list(
                            array("document_id"=>$document_id,
                                "search_keyword" => $keyword,
                                "receiver_id" => $query_data['receiver_id'] ?? '',
                            ),$limit,$skip,$pos_items)->conclusion();
                    }
                    elseif ($document_type == "invoice" and $document_type_option == "sale_order"){
                        $request_instance = new SaleOrder();
                        $result = $request_instance->get_list(
                            array(
                            "document_id"=>$document_id,
                            "sale_representative_id"=>$query_data['sale_representative_id'] ?? '',
                            "search_keyword" => $keyword
                        ),$limit,$skip,$query_data['pos'] ?? 0)->conclusion();
                    }

                    elseif ($document_type == "invoice" and $document_type_option == "challan"){
                        $request_instance = new DeliveryChallan();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? ''
                        ),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "invoice" and $document_type_option == "cancel"){
                        $request_instance = new UndeliveredCancel();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? ''
                        ),$limit,$skip)->conclusion();
                    }

                    elseif ($document_type == "invoice" and $document_type_option == "undelivered"){
                        $request_instance = new SaleUndelivered();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? ''
                        ),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "invoice" and ($document_type_option == "draft" or $document_type_option == "requisition")){
                        $request_instance = new SaleDraft();
                        $result = $request_instance->get_list(
                            array("document_id"=>$document_id,
                                "search_keyword" => $keyword,
                                "receiver_id" => $query_data['receiver_id'] ?? '',
                                "requisition_mode" => $query_data['requisition_mode'] ?? '',
                                "document_type_option" => $document_type_option,
                            )
                            ,$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "invoice" and $document_type_option == "quotation"){
                        $request_instance = new SaleQuotation();
                        $result = $request_instance->get_list(
                            array("document_id"=>$document_id,
                                "search_keyword" => $keyword,
                                "receiver_id" => $query_data['receiver_id'] ?? '',
                            )
                            ,$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "invoice" and $document_type_option == "sales_contract"){
                        $request_instance = new SaleContract();
                        $result = $request_instance->get_list(
                            array("document_id"=>$document_id,
                                "search_keyword" => $keyword,
                                "receiver_id" => $query_data['receiver_id'] ?? '',
                            )
                            ,$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "invoice" and $document_type_option == "master_pi"){
                        $request_instance = new SaleMasterPI();
                        $result = $request_instance->get_list(
                            array("document_id"=>$document_id,
                                "search_keyword" => $keyword,
                                "receiver_id" => $query_data['receiver_id'] ?? '',
                            )
                            ,$limit,$skip)->conclusion();
                    }



                    elseif ($document_type == "invoice" and $document_type_option == "return"){
                        $request_instance = new SaleReturn();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? '',
                        ),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "invoice" and $document_type_option == "change"){
                        $request_instance = new SaleChange();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? ''
                        ),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type_option == "invoice_money_receipt"
                        or $document_type_option == "change_money_receipt"
                        or $document_type_option == "sale_return_money_receipt"
                        or $document_type_option == "bill_money_receipt"
                        or $document_type_option == "bill_return_money_receipt"
                        or $document_type_option == "collection_money_receipt"
                        or $document_type_option == "payment_money_receipt"
                        or $document_type_option == "collection_from_customer_money_receipt"
                        or $document_type_option == "collection_from_recharge_money_receipt"
                        or $document_type_option == "payment_of_recharge_money_receipt"
                        or $document_type_option == "payment_to_supplier_money_receipt"
                        or $document_type_option == "withdrawal_expense_money_receipt"
                        or $document_type_option == "salary_money_receipt"
                    ){
                        $request_instance = new Payment();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "document_type_option" => $document_type_option,
                            "search_keyword" => $keyword
                        ),$limit,$skip)->conclusion();
                    }

                    elseif ($document_type == "bill" and $document_type_option == "purchase"){
                        $request_instance = new Purchase();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? '',
                        ),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "bill" and $document_type_option == "draft"){
                        $request_instance = new PurchaseDraft();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "bill" and $document_type_option == "requisition"){
                        $request_instance = new PurchaseDraft(null,72);
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }

                    elseif ($document_type == "bill" and $document_type_option == "return"){
                        $request_instance = new PurchaseReturn();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? '',
                        ),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "bill" and $document_type_option == "stock_receive"){
                        $request_instance = new PurchaseReceive();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? '',
                        ),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "bill" and $document_type_option == "cancel"){
                        $request_instance = new PurchaseUndeliveredCancel();
                        $result = $request_instance->get_list(array(
                            "document_id"=>$document_id,
                            "search_keyword" => $keyword,
                            "receiver_id" => $query_data['receiver_id'] ?? ''
                        ),$limit,$skip)->conclusion();
                    }


                    elseif ($document_type == "bill" and $document_type_option == "transfer"){
                        $request_instance = new Transfer();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "transfer" and $document_type_option == "stock-requisition"){
                        $request_instance = new StockRequisition();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }

                    elseif ($document_type == "bill" and $document_type_option == "receive"){
                        $request_instance = new Receive();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "bill" and $document_type_option == "damage"){
                        $request_instance = new Damage();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "collection"){
                        $request_instance = new ReceiptCollection();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "collection_from_customer"){
                        $request_instance = new ReceiptCollectionFromCustomer();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "payment_to_customer"){
                        $request_instance = new ReceiptPaymentToCustomer();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }

                    elseif ($document_type == "receipt" and $document_type_option == "customer_balance_adjustment"){
                        $request_instance = new ReceiptCustomerBalanceAdjustment();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "supplier_balance_adjustment"){
                        $request_instance = new ReceiptSupplierBalanceAdjustment();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }


                    elseif ($document_type == "receipt" and $document_type_option == "collection_from_recharge"){
                        $request_instance = new ReceiptCollectionFromRecharge();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "payment_of_recharge"){
                        $request_instance = new ReceiptExpenseOfRecharge();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }



                    elseif ($document_type == "receipt" and $document_type_option == "payment"){
                        $request_instance = new ReceiptPayment();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "payment_to_supplier"){
                        $request_instance = new ReceiptPaymentToSupplier();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "collection_from_supplier"){
                        $request_instance = new ReceiptCollectionFromSupplier();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "recurring_in"){
                        $request_instance = new RecurringIn();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "recurring_out"){
                        $request_instance = new RecurringOut();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }




                    elseif ($document_type == "receipt" and $document_type_option == "contra"){
                        $request_instance = new ReceiptContra();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "receipt" and $document_type_option == "withdrawal_expense"){
                        $request_instance = new Withdrawal();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }


                    elseif ($document_type == "requisition" and $document_type_option == "stock-in"){
                        $request_instance = new StockIn();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "requisition" and $document_type_option == "stock-out"){
                        $request_instance = new StockOut();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "requisition" and $document_type_option == "stock-in-draft"){
                        $request_instance = new StockInDraft();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "transfer" and $document_type_option == "earning-transfer"){
                        $request_instance = new EarningTransfer();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "manufacture" and $document_type_option == "raw_to_finish_goods"){
                        $request_instance = new RawToFinishGoods();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "manufacture" and $document_type_option == "raw_to_pipeline"){
                        $request_instance = new RawToPipeLine();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "manufacture" and $document_type_option == "pipeline_to_finish_goods"){
                        $request_instance = new PipeLineToFinishGoods();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "manufacture" and $document_type_option == "refurbished_to_finish_goods"){
                        $request_instance = new RefurbishedToFinishGoods();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "payroll" and ($document_type_option == "leave_application" or $document_type_option == "training_application" or $document_type_option == "application")){
                        $request_instance = new Application();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "payroll" and $document_type_option == "salary"){
                        $request_instance = new Salary();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }
                    elseif ($document_type == "payroll" and $document_type_option == "attendance_request"){
                        $request_instance = new ManualAttendanceRequest();
                        $result = $request_instance->get_list(array("document_id"=>$document_id,"search_keyword" => $keyword),$limit,$skip)->conclusion();
                    }







                }




            }

            elseif ($table_name == "withdrawals"){
                $result = array();
                if ($data_table_request){
                    $request_instance = new Withdrawal();
                    $result = $request_instance->data_table_format_list(array(
                        "receiver_id" => $query_data['receiver_id'] ?? ''
                    ))->data;
                }
            }
            elseif ($table_name == "coverage"){
                $result = array();
                if ($data_table_request){
                    $request_instance = new PayrollCoverage();
                    $result = $request_instance->data_table_format_list(array())->data;
                }
            }


            elseif ($table_name == "system_designers"){
                $request_instance = new SystemDesigner();
                $result = $request_instance->get_system_designers(array(
                    "search_keyword" => $query_data['search_keyword'] ?? ''
                ),$limit,$skip)->conclusion();
            }
            elseif ($table_name == "doctors"){
                $request_instance = new Doctor();
                $result = $request_instance->get_doctors(array(
                    "search_keyword" => $query_data['search_keyword'] ?? ''
                ),$limit,$skip)->conclusion();
            }
            elseif ($table_name == "referrers"){
                $request_instance = new Referrer();
                $result = $request_instance->get_referrers(array(
                    "search_keyword" => $query_data['search_keyword'] ?? ''
                ),$limit,$skip)->conclusion();
            }

            elseif ($table_name == "sale_representatives"){
                $request_instance = new SaleRepresentative();
                $result = $request_instance->get_sale_representatives(array(
                    "search_keyword" => $query_data['search_keyword'] ?? '',
                    "distributor_id" => $query_data['reference_id'] ?? '',
                ),$limit,$skip)->conclusion();
            }


            elseif ($table_name == "branches"){
                $request_instance = new Branch();
                $result = $request_instance->get_branches(array(
                    "search_keyword" => $query_data['search_keyword'] ?? '',
                    "type" => $query_data['type'] ?? '',
                ),$limit,$skip)->conclusion();
            }
            elseif ($table_name == "stores"){
                $request_instance = new Store();
                $result = $request_instance->get_stores(array(
                    "search_keyword" => $query_data['search_keyword'] ?? '',
                    "distributor_id" => $query_data['distributor_id'] ?? ''
                ),$limit,$skip)->conclusion();
            }

            elseif ($table_name == "branch_items"){
                $request_instance = new BranchItem();
                $pos_items = $query_data['pos'] ?? 0;
                if ($pos_items){
                    $result = $request_instance->estimate_branch_items(array(
                        "search_keyword" => $query_data['search_keyword'] ?? '',
                        "category_id" => $query_data['category_id'] ?? '',
                        "stock_required" => 1,
                        "pos" => 1,
                        "inventory_type" => 'finish_goods',
                    ),$limit,$skip,true)->conclusion();
                }
                else{
                    $result = $request_instance->estimate_branch_items(array(
                        "search_keyword" => $query_data['search_keyword'] ?? '',
                        "category_id" => $query_data['category_id'] ?? '',
                        "shopping" => $query_data['shopping'] ?? '',
                        "ecommerce_category" => $query_data['ecommerce_category'] ?? '',
                        "ecommerce_group" => $query_data['ecommerce_group'] ?? '',
                        "ecommerce_brand" => $query_data['ecommerce_brand'] ?? '',
                        "ecommerce_keyword" => $query_data['ecommerce_keyword'] ?? '',
                        "ecommerce_min_price" => $query_data['ecommerce_min_price'] ?? '',
                        "ecommerce_max_price" => $query_data['ecommerce_max_price'] ?? '',
                        "ecommerce_style" => $query_data['ecommerce_style'] ?? '',
                        "ecommerce_size" => $query_data['ecommerce_size'] ?? '',
                        "inventory_type" => 'finish_goods',
                    ),$limit,$skip)->conclusion();
                }


            }

            elseif ($table_name == "cron_reports"){
                $request_instance = new CronReport();
                $result = $request_instance->get_cron_reports(array(
                    "search_keyword" => $query_data['search_keyword'] ?? '',
                    "type" => $query_data['type'] ?? '',
                ),$limit,$skip)->conclusion();
            }
            elseif ($table_name == "customer_conversation"){
                $support = $query_data['support'] ?? false;
                $request_instance = new CustomerConversationPair();
                if ($support){
                    $result = $request_instance->support_chat_heads(array(
                        "search_keyword" => $query_data['search_keyword'] ?? '',
                    ),$limit,$skip)->conclusion();
                }
                else{
                    $result = $request_instance->customer_chat_heads(array(
                        "search_keyword" => $query_data['search_keyword'] ?? '',
                    ),$limit,$skip)->conclusion();
                }

            }


            elseif ($table_name == "courier_reconciliation"){
                if ($data_table_request){
                    $request_instance = new CourierReconciliation();
                    $result = $request_instance->data_table_format_list(
                        array(
                            "courier_api_id" => $query_data['api_id'] ?? '',
                            "type" => $query_data['type'] ?? '',
                        )
                    )->data;
                }


            }
            elseif ($table_name == "vendors"){
                if ($data_table_request){
                    $request_instance = new Vendor();
                    $result = $request_instance->data_table_format_list()->data;
                }


            }

            elseif ($table_name == "customers"){
                if ($data_table_request){
                    $referrer_customers = $query_data['referrer_customers'] ?? false;
                    $request_instance = new Customer();
                    if ($referrer_customers){
                        $result = $request_instance->data_table_format_list_referrer()->data;
                    }
                    else{
                        $result = $request_instance->data_table_format_list()->data;
                    }

                }

            }

            elseif ($table_name == "courier_pricing_rules"){
                if ($data_table_request){
                    $request_instance = new CourierPricingRule();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }
            elseif ($table_name == "couriers"){
                if ($data_table_request){
                    $request_instance = new Courier();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }

            elseif ($table_name == "product_sections"){
                if ($data_table_request){
                    $request_instance = new ProductSection();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }
            elseif ($table_name == "sliders"){
                if ($data_table_request){
                    $request_instance = new Slider();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }

            elseif ($table_name == "product_section_blocks"){
                if ($data_table_request){
                    $request_instance = new ProductSectionBlock();
                    $result = $request_instance->data_table_format_list(array(
                        "section_id" => $query_data['section_id'] ?? 0
                    ))->data;
                }

            }

            elseif ($table_name == "dynamic_pages"){
                if ($data_table_request){
                    $request_instance = new DynamicPage();
                    $result = $request_instance->data_table_format_list()->data;
                }
            }
            elseif ($table_name == "blogs"){
                if ($data_table_request){
                    $request_instance = new Blog();
                    $result = $request_instance->data_table_format_list()->data;
                }
                else{
                    $request_instance = new Blog();
                    $result = $request_instance->get_blogs(array(
                        "search_keyword" => $query_data['search_keyword'] ?? '',
                        "category" => $query_data['category'] ?? '',
                    ),$limit,$skip)->conclusion();
                }
            }
            elseif ($table_name == "attendance"){
                if ($data_table_request){
                    $request_instance = new Attendance();
                    $result = $request_instance->data_table_format_list(array(
                        "institute_id" => $query_data['institute_id'] ?? '',
                        "user_id" => $query_data['user_id'] ?? '',
                        "user_type" => $query_data['user_type'] ?? '',
                        "date" => $query_data['date'] ?? '',
                        "event_type" => $query_data['event_type'] ?? '',
                    ))->data;

                }
            }
            elseif ($table_name == "attendance_logs"){
                if ($data_table_request){
                    $request_instance = new AttendanceLog();
                    $result = $request_instance->data_table_format_list(array(
                        "institute_id" => $query_data['institute_id'] ?? '',
                        "user_id" => $query_data['user_id'] ?? '',
                        "user_type" => $query_data['user_type'] ?? '',
                    ))->data;

                }
            }
            elseif ($table_name == "shifts"){
                if ($data_table_request){
                    $request_instance = new Shift();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }
            elseif ($table_name == "institute_devices"){
                if ($data_table_request){
                    $request_instance = new InstituteDevice();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }

            elseif ($table_name == "footer_sections"){
                if ($data_table_request){
                    $request_instance = new FooterSection();
                    $result = $request_instance->data_table_format_list()->data;
                }
            }
            elseif ($table_name == "item_reviews"){
                if ($data_table_request){
                    $request_instance = new ItemReview();
                    $result = $request_instance->data_table_format_list(array(
                        "item_id" => $query_data['item_id'] ?? ''
                    ))->data;
                }
            }






            elseif ($table_name == "manufacture_templates"){
                if ($data_table_request){
                    $request_instance = new ManufactureTemplate();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }

            elseif ($table_name == "customer_conversation_bulk"){
                if ($data_table_request){
                    $request_instance = new CustomerBulkMessage();
                    $result = $request_instance->data_table_format_list()->data;
                }

            }

            elseif ($table_name == "items"){
                if ($data_table_request){
                    $request_instance = new Item();
                    $result = $request_instance->data_table_format_list(array(
                        "enrolment_data" => $query_data['add_to_branch'] ?? 0
                    ))->data;
                }


            }

            elseif ($table_name == "payments"){
                if ($data_table_request){
                    $request_instance = new Payment();
                    $result = $request_instance->data_table_format_list()->data;
                }
            }


            elseif ($table_name == "bank_cashes"){
                if ($data_table_request){
                    $request_instance = new AccountHead();
                    $result = $request_instance->data_table_format_bank_cash_list(
                        array(
                            "bank_type" => $query_data['bank_type'] ?? 'all'
                        )
                    )->data;
                }


            }

            elseif ($table_name == "business_categories"){
                if ($data_table_request){
                    $request_instance = new BusinessType();
                    $result = $request_instance->data_table_format_list()->data;
                }
            }
            elseif ($table_name == "services"){
                if ($data_table_request){
                    $request_instance = new Service();
                    $result = $request_instance->data_table_format_list()->data;
                }


            }
            elseif ($table_name == "item_sets"){
                if ($data_table_request){
                    $request_instance = new ItemSet();
                    $result = $request_instance->data_table_format_list()->data;
                }


            }
            elseif ($table_name == "pay_structure_templates"){
                if ($data_table_request){
                    $request_instance = new PayStructure();
                    $result = $request_instance->data_table_format_list()->data;
                }


            }

            elseif ($table_name == "shipments"){
                if ($data_table_request){
                    $request_instance = new Shipment();
                    $result = $request_instance->data_table_format_list(
                        array(
                            "shipment_id" => $query_data['shipment_id'] ?? '',
                        )
                    )->data;
                }


            }
            elseif ($table_name == "lc_shipments"){
                if ($data_table_request){
                    $request_instance = new LCShipment();
                    $result = $request_instance->data_table_format_list(
                        array(
                            "shipment_id" => $query_data['shipment_id'] ?? '',
                        )
                    )->data;
                }


            }
            elseif ($table_name == "lc_shipment_items"){
                if ($data_table_request){
                    $request_instance = new LCShipmentItem();
                    $result = $request_instance->data_table_format_list(
                        array(
                            "shipment_id" => $query_data['shipment_id'] ?? '',
                            "include_ids" => $query_data['include_ids'] ?? '',
                            "shipment_to_invoice" => $query_data['shipment_to_invoice'] ?? false,
                        )
                    )->data;
                }


            }

            elseif ($table_name == "shipment_items"){
                if ($data_table_request){
                    $request_instance = new ShipmentItem();
                    $result = $request_instance->data_table_format_list(
                        array(
                            "shipment_id" => $query_data['shipment_id'] ?? '',
                            "include_ids" => $query_data['include_ids'] ?? '',
                            "shipment_to_invoice" => $query_data['shipment_to_invoice'] ?? false,
                        )
                    )->data;
                }


            }






            return $result;
        }



        function estimate_controllers($keyword,$skip=0,$controller_type=null){

            $profile_type = $_REQUEST['profile_type'] ?? '';
            $profile_type = $profile_type ? $profile_type : $controller_type;

            if ($profile_type == "sale_representative"){
                $result = (new SaleRepresentative())->estimate_sale_representatives(array(
                    "search_keyword" => $keyword,
                    "user_ids" => $_REQUEST['controller_ids'] ?? '',
                    "sale_reference" => $_REQUEST['sale_reference'] ?? false,
                    "profile_type" => $profile_type,
                ),100,$skip)->conclusion();
            }
            else{
                $request_instance = new Profile();
                $result = $request_instance->estimate_sale_reference(array(
                    "search_keyword" => $keyword,
                    "user_ids" => $_REQUEST['controller_ids'] ?? '',
                    "sale_reference" => $_REQUEST['sale_reference'] ?? false,
                    "image" => $_REQUEST['image'] ?? false,
                    "profile_type" => $profile_type,
                ),100,$skip)->conclusion();
            }


            return $result;

        }

        function estimate_manufacture_templates($keyword,$skip=0){
            $request_instance = new ManufactureTemplate();
            return $request_instance->estimate_templates(array(
                "search_keyword" => $keyword,
            ),100,$skip)->conclusion();

        }



        function estimate_customer_vendors($keyword,$skip=0,$user_type=null){
            $result = array();
            if ($user_type == "customer"){
                $request_instance = new Customer();
                $result = $request_instance->estimate_customers(array(
                    "search_keyword" => $keyword,
                    "user_ids" => $_REQUEST['user_ids'] ?? ''
                ),100,$skip)->conclusion();
            }
            elseif ($user_type == "vendor"){
                $request_instance = new Vendor();
                $result = $request_instance->estimate_vendors(array(
                    "search_keyword" => $keyword,
                    "user_ids" => $_REQUEST['user_ids'] ?? '',
                    "vendor_type" => $_REQUEST['vendor_type'] ?? ''
                ),100,$skip)->conclusion();
            }
            elseif ($user_type == "distributor"){
                $request_instance = new Distributor();
                $result = $request_instance->estimate_distributors(array(
                    "search_keyword" => $keyword,
                    "user_ids" => $_REQUEST['user_ids'] ?? '',
                    "vendor_type" => $_REQUEST['vendor_type'] ?? ''
                ),100,$skip)->conclusion();
            }


            return $result;
        }

        function estimate_profiles($keyword,$skip=0,$user_type=null){
            
            $request_instance = new Profile();
            return $request_instance->estimate_profiles(array(
                "search_keyword" => $keyword,
                "user_ids" => $_REQUEST['user_ids'] ?? '',
                "profile_type" => $user_type,
                "depended_id" => $_REQUEST['depended_id'] ?? '',
            ),100,$skip)->conclusion();

        }

        function estimate_attendance_profiles($institute_id,$date,$device_sn){

            $request_instance = new ManualAttendance();
            return $request_instance->estimate_profiles(array(
                "search_keyword" => $keyword,
                "user_ids" => $_REQUEST['user_ids'] ?? '',
                "profile_type" => $user_type,
                "depended_id" => $_REQUEST['depended_id'] ?? '',
            ),100,$skip)->conclusion();

        }


        function get_admins_attendance($date,$institute_id){
            $request_instance = new Admin();
            return $request_instance->get_admins_attendance($date,$institute_id)->conclusion();

        }




        function all_customers(){

            $request_instance = new Customer();
            $result = $request_instance->estimate_customers(array(
                "search_keyword" => '',
            ),0,0)->conclusion();

            return $result;
        }


        function cart_users($user_ids){
            $request_instance = new Customer();
            $result = $request_instance->estimate_customers(array(
                "search_keyword" => '',
                "user_ids" => $user_ids
            ),0,0)->conclusion();

            return $result;
        }
        function doctor_institutes($user_id){
            $debugger = new Debugger();

            $request_instance = new DoctorInstitute();
            $debugger->data = $request_instance->get_tags($user_id);
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function requisition_data($distributor_id){
            $debugger = new Debugger();
            $debugger->data['items'] = (new SaleOrderItem())->get_requisition_data($distributor_id);
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function distributor_branch_items(){
            return (new BranchItem())->get_distributor_items()->conclusion();
        }





        function estimate_branches($keyword,$skip=0,$type=null){
            $request_instance = new Branch();
            return $request_instance->get_branches(array(
                "search_keyword" => $keyword,
                "type" => $type,
                "branch_ids" => $_REQUEST['branch_ids'] ?? ''
            ),100,$skip)->conclusion();

        }
        function divisions(){
            $request_instance = new Division();
            return $request_instance->divisions()->conclusion();

        }
        function districts($division){
            $request_instance = new District();
            return $request_instance->districts($division)->conclusion();

        }




        function estimate_stores($keyword,$skip=0){
            $request_instance = new Store();
            return $request_instance->get_stores(array(
                "search_keyword" => $keyword,
                "store_ids" => $_REQUEST['store_ids'] ?? '',
                "sale_representative_id" => $_REQUEST['sale_representative_id'] ?? '',
                "map_radius_view" => $_REQUEST['map_radius_view'] ?? ''
            ),100,$skip)->conclusion();

        }


        function estimate_receipt_items($keyword,$skip=0,$type=null){
            $request_instance = new AccountHead();
            return $request_instance->estimate_account_heads_in_element_match(array(
                "search_keyword" => $keyword,
                "type" => $type,
            ),100,$skip)->conclusion();

        }



        function estimate_branch_items($keyword,$skip,$shopping=false){


            $request_instance = new BranchItem();
            return $request_instance->estimate_branch_items(array(
                "search_keyword" => $keyword,
                "branch_item_ids" => $_REQUEST['branch_item_ids'] ?? '',
                "stock_required" => $_REQUEST['stock_required'] ?? '',
                "inventory_type" => $_REQUEST['inventory_type'] ?? null,
                "shopping" => $shopping,
            ),100,$skip)->conclusion();

        }

        function estimate_services($keyword,$skip){


            $request_instance = new Service();
            return $request_instance->estimate_services(array(
                "search_keyword" => $keyword,
                "service_ids" => $_REQUEST['service_ids'] ?? '',
            ),100,$skip)->conclusion();

        }


        function pipeline_to_finish_goods_conversion_data($document_id){
            $request_instance = new PipeLineToFinishGoods();
            return $request_instance->pipeline_to_finish_goods_conversion_data($document_id)->conclusion();

        }




        function cart_items($branch_item_ids,$stock_required=1,$shopping=0){
            $request_instance = new BranchItem();
            return $branch_item_ids ? $request_instance->estimate_branch_items(array(
                "branch_item_ids" => $branch_item_ids,
                "stock_required" => $stock_required,
                "shopping" => $shopping,
            ),0,0,true)->conclusion() : array();

        }

        function online_sale_representatives(){
            $request_instance = new SaleRepresentative();
            return $request_instance->online_sale_representatives(array(
                "distributor_id" => $_REQUEST['distributor_id'] ?? '',
            ))->conclusion();

        }


        function online_admins(){
            $request_instance = new Admin();
            return $request_instance->online_admins(array(
                "parent_admin_id" => $_REQUEST['parent_admin_id'] ?? '',
            ))->conclusion();

        }

        function last_day_admin_location_history(){
            $request_instance = new LastDayUserLocationActivity();
            return $request_instance->get_activities(array(
                "user_id" => $_REQUEST['user_id'] ?? '',
                "date_type" => $_REQUEST['date_type'] ?? '',
            ))->conclusion();

        }



        function user_location_activity(){
            $request_instance = new UserLocationActivity();
            return $request_instance->get_activities(array(
                "profile_type" => $_REQUEST['profile_type'] ?? '',
            ))->conclusion();

        }

        function default_support_peers(){
            return (new CustomerConversationPair())->default_support_heads()->conclusion();
        }

        function estimate_items($keyword,$skip){

            $request_instance = new Item();
            return $request_instance->estimate_items(array(
                "search_keyword" => $keyword,
                "item_ids" => $_REQUEST['item_ids'] ?? '',
                "inventory_type" => $_REQUEST['inventory_type'] ?? '',
                "clone_view" => $_REQUEST['clone_view'] ?? '',
            ),100,$skip)->conclusion();

        }
        function estimate_item_sets($keyword,$skip){

            $request_instance = new ItemSet();
            return $request_instance->estimate_item_sets(array(
                "search_keyword" => $keyword,
                "item_ids" => $_REQUEST['item_ids'] ?? '',
            ),100,$skip)->conclusion();

        }


        function item_keywords($keyword,$skip=0){
            $request_instance = new Item();
            return $request_instance->item_keywords(array(
                "search_keyword" => $keyword,
                "category_id" => $_REQUEST['category_id'] ?? '',
            ),100,$skip)->conclusion();

        }


        function get_report_requirement($page_label){

            $request_instance = new ReportPageRequirement();
            return $request_instance->get_report_requirement($page_label);

        }



        function tags($type){
            $tag_instance = new Tag();
            return $tag_instance->get_tags($type)->conclusion();
        }
        function get_style_tags(){
            return (new Item())->get_style_tags()->conclusion();
        }

        function initial_accounts($business_type_id){
            $request_instance = new InitialAccountHead();
            return $request_instance->get($business_type_id)->conclusion();
        }

        function map_sources($source_type,$exclude_map=false,$accounts_category=null,$include_advance_type=true){

            $primary_account_instance = new PrimaryAccount();
            $secondary_account_instance = new SecondaryAccount($primary_account_instance->assistant->crud->connection);
            $primary_accounts = $primary_account_instance->get_primary_accounts($accounts_category)->data;
            $secondary_accounts = $secondary_account_instance->get_secondary_accounts($accounts_category)->data;
            $initial_accounts = new Debugger();
            $initial_accounts->add_property("primary_accounts",$primary_accounts);
            $initial_accounts->add_property("secondary_accounts",$secondary_accounts);
            $initial_accounts->status = 1;
            return $initial_accounts->conclusion();
        }

        function item_info($item_id,$barcode=false,$enroll_info=false){
            $request_instance = new Item();
            $request_instance->update_properties($item_id);
            return $request_instance->get_item();
        }

        function ecommerce_item_info($item_id){
            return (new Item())->get_ecommerce_item($item_id);
        }



        function service_info($id){
            $request_instance = new Service();
            $request_instance->update_properties($id);
            return $request_instance->get_service();
        }



        function manufacture_template($id){
            $request_instance = new ManufactureTemplate();
            $request_instance->update_properties($id,true);
            return $request_instance->get_template();
        }

        function manufacture_workflow_operations_data($id){
            return (new ManufactureTemplate())->get_operations_data($id)->conclusion();
        }



        function stock_info($item_id,$branch_id){

            $request_instance = new BranchItem();
            return $request_instance->stock_info($item_id,$branch_id);
        }

        function get_user_documents($user_id,$document_type_option,$document_type){

            return (new Document())->get_user_documents($user_id,$document_type_option,$document_type)->conclusion();
        }


        function get_document($document_id,$document_type_option,$document_type=""){
            $result = array();
            if ($document_type_option == "sale" and $document_type == "invoice"){
                $request_instance = new Sale();
                $result = $request_instance->get_sale_document($document_id);
            }
            elseif ($document_type_option == "challan" and $document_type == "invoice"){
                $request_instance = new DeliveryChallan();
                $result = $request_instance->get_challan_document($document_id);
            }
            elseif ($document_type_option == "sale_order" and $document_type == "invoice"){
                $request_instance = new SaleOrder();
                $result = $request_instance->get_sale_order_document($document_id);
            }


            elseif ($document_type_option == "cancel" and $document_type == "invoice"){
                $request_instance = new UndeliveredCancel();
                $result = $request_instance->get_cancel_document($document_id);
            }
            elseif ($document_type_option == "undelivered" and $document_type == "invoice"){
                $request_instance = new SaleUndelivered();
                $result = $request_instance->get_undelivered_sale_document($document_id);
            }
            elseif ($document_type_option == "undelivered" and $document_type == "bill"){
                $request_instance = new PurchaseUndelivered();
                $result = $request_instance->get_undelivered_purchase_document($document_id);
            }

            elseif ($document_type_option == "draft" and $document_type == "invoice" and isset($_REQUEST['requisition_mode'])){
                $request_instance = new SaleRequisition();
                $result = $request_instance->get_draft_document($document_id);
            }
            elseif (($document_type_option == "draft" or $document_type_option == "requisition" )and $document_type == "invoice"){
                $request_instance = new SaleDraft();
                $result = $request_instance->get_draft_document($document_id);
            }
            elseif ($document_type_option == "quotation" and $document_type == "invoice"){
                $request_instance = new SaleQuotation();
                $result = $request_instance->get_draft_document($document_id);
            }
            elseif ($document_type_option == "sales_contract" and $document_type == "invoice"){
                $request_instance = new SaleContract();
                $result = $request_instance->get_draft_document($document_id);
            }
            elseif ($document_type_option == "master_pi" and $document_type == "invoice"){
                $request_instance = new SaleMasterPI();
                $result = $request_instance->get_draft_document($document_id);
            }




            elseif ($document_type_option == "return" and $document_type == "invoice"){
                $request_instance = new SaleReturn();
                $result = $request_instance->get_return_document($document_id);
            }
            elseif ($document_type_option == "change" and $document_type == "invoice"){
                $request_instance = new SaleChange();
                $result = $request_instance->get_change_document($document_id);
            }
            elseif ($document_type_option == "invoice_money_receipt"
                or $document_type_option == "change_money_receipt"
                or $document_type_option == "sale_return_money_receipt"
                or $document_type_option == "bill_money_receipt"
                or $document_type_option == "bill_return_money_receipt"
                or $document_type_option == "collection_money_receipt"
                or $document_type_option == "payment_money_receipt"
                or $document_type_option == "collection_from_customer_money_receipt"
                or $document_type_option == "collection_from_recharge_money_receipt"
                or $document_type_option == "payment_of_recharge_money_receipt"
                or $document_type_option == "payment_to_supplier_money_receipt"
                or $document_type_option == "withdrawal_expense_money_receipt"
                or $document_type_option == "salary_money_receipt"
            ){
                $request_instance = new Payment();
                $result = $request_instance->get_payment_document($document_id);
            }

            elseif ($document_type_option == "purchase" and $document_type == "bill"){
                $request_instance = new Purchase();
                $result = $request_instance->get_purchase_document($document_id);
            }
            elseif ($document_type_option == "draft" and $document_type == "bill"){
                $request_instance = new PurchaseDraft();
                $result = $request_instance->get_draft_document($document_id);
            }
            elseif ($document_type_option == "requisition" and $document_type == "bill"){
                $request_instance = new PurchaseDraft(null,72);
                $result = $request_instance->get_draft_document($document_id);
            }

            elseif ($document_type_option == "return" and $document_type == "bill"){

                $request_instance = new PurchaseReturn();
                $result = $request_instance->get_return_document($document_id);
            }
            elseif ($document_type_option == "stock_receive" and $document_type == "bill"){

                $request_instance = new PurchaseReceive();
                $result = $request_instance->get_receive_document($document_id);
            }
            elseif ($document_type_option == "cancel" and $document_type == "bill"){
                $request_instance = new PurchaseUndeliveredCancel();
                $result = $request_instance->get_cancel_document($document_id);
            }

            elseif ($document_type_option == "transfer" and $document_type == "bill"){

                $request_instance = new Transfer();
                $result = $request_instance->get_transfer_document($document_id);
            }
            elseif ($document_type_option == "stock-requisition" and $document_type == "transfer"){

                $request_instance = new StockRequisition();
                $result = $request_instance->get_transfer_document($document_id);
            }

            elseif ($document_type_option == "receive" and $document_type == "bill"){

                $request_instance = new Receive();
                $result = $request_instance->get_receive_document($document_id);
            }
            elseif ($document_type_option == "damage" and $document_type == "bill"){

                $request_instance = new Damage();
                $result = $request_instance->get_damage_document($document_id);
            }
            elseif ($document_type_option == "collection" and $document_type == "receipt"){

                $request_instance = new ReceiptCollection();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "collection_from_customer" and $document_type == "receipt"){

                $request_instance = new ReceiptCollectionFromCustomer();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "payment_to_customer" and $document_type == "receipt"){

                $request_instance = new ReceiptPaymentToCustomer();
                $result = $request_instance->get_receipt_document($document_id);
            }

            elseif ($document_type_option == "customer_balance_adjustment" and $document_type == "receipt"){

                $request_instance = new ReceiptCustomerBalanceAdjustment();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "supplier_balance_adjustment" and $document_type == "receipt"){

                $request_instance = new ReceiptSupplierBalanceAdjustment();
                $result = $request_instance->get_receipt_document($document_id);
            }


            elseif ($document_type_option == "collection_from_recharge" and $document_type == "receipt"){

                $request_instance = new ReceiptCollectionFromRecharge();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "payment_of_recharge" and $document_type == "receipt"){

                $request_instance = new ReceiptExpenseOfRecharge();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "payment" and $document_type == "receipt"){

                $request_instance = new ReceiptPayment();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "payment_to_supplier" and $document_type == "receipt"){

                $request_instance = new ReceiptPaymentToSupplier();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "collection_from_supplier" and $document_type == "receipt"){

                $request_instance = new ReceiptCollectionFromSupplier();
                $result = $request_instance->get_receipt_document($document_id);
            }


            elseif ($document_type_option == "recurring_in" and $document_type == "receipt"){

                $request_instance = new RecurringIn();
                $result = $request_instance->get_receipt_document($document_id);
            }
            elseif ($document_type_option == "recurring_out" and $document_type == "receipt"){

                $request_instance = new RecurringOut();
                $result = $request_instance->get_receipt_document($document_id);
            }

            elseif ($document_type_option == "contra" and $document_type == "receipt"){

                $request_instance = new ReceiptContra();
                $result = $request_instance->get_contra_document($document_id);
            }

            elseif ($document_type_option == "withdrawal_expense" and $document_type == "receipt"){

                $request_instance = new Withdrawal();
                $result = $request_instance->get_withdrawal_document($document_id);
            }


            elseif ($document_type_option == "stock-in" and $document_type == "requisition"){

                $request_instance = new StockIn();
                $result = $request_instance->get_stock_in_document($document_id);
            }
            elseif ($document_type_option == "stock-out" and $document_type == "requisition"){

                $request_instance = new StockOut();
                $result = $request_instance->get_stock_out_document($document_id);
            }
            elseif ($document_type_option == "stock-in-draft" and $document_type == "requisition"){

                $request_instance = new StockInDraft();
                $result = $request_instance->get_stock_in_draft_document($document_id);
            }
            elseif ($document_type_option == "earning-transfer" and $document_type == "transfer"){

                $request_instance = new EarningTransfer();
                $result = $request_instance->get_earning_transfer_document($document_id);
            }
            elseif (($document_type_option == "leave_application" or $document_type_option == "training_application" or $document_type_option == "application") and $document_type == "payroll"){

                $request_instance = new Application();
                $result = $request_instance->get_application_document($document_id);
            }
            elseif ($document_type_option == "salary" and $document_type == "payroll"){

                $request_instance = new Salary();
                $result = $request_instance->get_salary_document($document_id);
            }
            elseif ($document_type_option == "attendance_request" and $document_type == "payroll"){

                $request_instance = new ManualAttendanceRequest();
                $result = $request_instance->get_ManualAttendanceRequest_document($document_id);
            }



            elseif ($document_type_option == "raw_to_finish_goods" and $document_type == "manufacture"){

                $request_instance = new RawToFinishGoods();
                $result = $request_instance->get_document($document_id);
            }
            elseif ($document_type_option == "raw_to_pipeline" and $document_type == "manufacture"){
                $request_instance = new RawToPipeLine();
                $result = $request_instance->get_document($document_id);
            }
            elseif ($document_type_option == "pipeline_to_finish_goods" and $document_type == "manufacture"){
                $request_instance = new PipeLineToFinishGoods();
                $result = $request_instance->get_document($document_id);
            }
            elseif ($document_type_option == "refurbished_to_finish_goods" and $document_type == "manufacture"){
                $request_instance = new RefurbishedToFinishGoods();
                $result = $request_instance->get_document($document_id);
            }

            if ($result and ($_REQUEST['reminder_data'] ?? 0)){

                $result = array_merge($result,(new Document())->get_reminder_data($document_id));
            }




            return $result;
        }

        function returnable_items($receiver_id,$branch_item_id){
            $debugger = new Debugger();
            if ($_REQUEST['document_type'] == "invoice"){
                $request_instance = new DeliveryChallanItem();
                $debugger->data = $request_instance->get_returnable_items($receiver_id,$branch_item_id);

            }
            else{
                $request_instance = new PurchaseReceiveItem();
                $debugger->data = $request_instance->get_returnable_items($receiver_id,$branch_item_id);

            }

            $debugger->status = 1;

            return $debugger->conclusion();
        }
        function get_item_batches($branch_item_id){
            $debugger = new Debugger();
            $request_instance = new DocumentBaseStock();
            $debugger->data = $request_instance->get_item_stocks($branch_item_id);

            $debugger->status = 1;

            return $debugger->conclusion();
        }

        function changeable_items($receiver_id,$branch_item_id){
            $debugger = new Debugger();
            $request_instance = new DeliveryChallanItem();
            $debugger->data = $request_instance->get_changeable_items($receiver_id,$branch_item_id);

            $debugger->status = 1;

            return $debugger->conclusion();
        }

        function item_units($item_id){
            $debugger = new Debugger();
            $request_instance = new Unit();
            $debugger->data = $request_instance->get_multiple_item_units($item_id);
            $debugger->status = 1;
            return $debugger->conclusion();


        }
        function branches($columns="*",$connection_object=null){
            $branch_instance = new Branch();
            return $branch_instance->all_type_branches()->conclusion();


        }

        function branch_info($branch_id,$member_id = false){
            $request_instance = new Branch();
            $result = array();
            if ($member_id){
                $request_instance->update_properties_by_member_id($branch_id);
                $result = $request_instance->get_branch();

            }
            else{
                $request_instance->update_properties($branch_id);
                $result = $request_instance->get_branch();
            }
            return $result;
        }

        function district_info($id){
            $request_instance = new District();
            $request_instance->update_properties($id);
            return $request_instance->get_district();
        }


        function store_info($store_id,$member_id = false){
            $request_instance = new Store();
            $result = array();
            if ($member_id){
                $request_instance->update_properties_by_member_id($store_id);
                $result = $request_instance->get_store();

            }
            else{
                $request_instance->update_properties($store_id);
                $result = $request_instance->get_store();
            }
            return $result;
        }
        


        function account_source_childes($parent_id,$extra_type=null){
            $request_instance = new AccountHead();
            return $request_instance->get_accounts_heads($parent_id)->conclusion();
        }
        function account_source_childes_with_elements($parent_id,$document_type_id){
            $request_instance = new AccountHead();
            return $request_instance->get_accounts_heads_with_document_element_assign($parent_id,$document_type_id)->conclusion();
        }
        function primary_account_info($id){
            $request_instance = new PrimaryAccount();
            $request_instance->update_properties($id);
            return $request_instance->get_primary_account();
        }
        function secondary_account_info($id){
            $request_instance = new SecondaryAccount();
            $request_instance->update_properties($id);
            return $request_instance->get_secondary_account();
        }

        function transactions_report($export=false){
            return (new TransactionReport())->get_report($export)->conclusion();
        }

        function cash_book_report($export=false){
            return (new CashBookReport())->get_report($export)->conclusion();
        }

        function stock_transactions_report($export=false){
            return (new StockTransactionReport())->get_report($export)->conclusion();
        }

        function stock_report($export=false){
            return (new StockReport())->get_report($export)->conclusion();
        }
        function item_for_requisition($export=false){
            return (new ItemForStockRequisition())->get_report($export)->conclusion();
        }

        function stock_increment_report($export=false){
            return (new StockIncrementReport())->get_report($export)->conclusion();
        }
        function bank_cash_transfer_report($export=false){
            return (new BankCashTransferReport())->get_report($export)->conclusion();
        }


        function item_barcode_report($export=false){
            return (new ItemBarcodeReport())->get_report($export)->conclusion();
        }
        function get_customer_for_order($mobile){
            return (new Customer())->get_customer_for_order($mobile)->conclusion();
        }




        function route_history_report($export=false){
            return (new RouteHistoryReport())->get_report($export)->conclusion();
        }
        function logged_device_report($export=false){
            return (new LoggedDeviceReport())->get_report($export)->conclusion();
        }


        function delete_reason_report($export=false){
            return (new DeleteReasonReport())->get_report($export)->conclusion();
        }

        function sale_report($export=false){
            return (new SaleReport())->get_report($export)->conclusion();
        }
        function sale_draft_report($export=false){
            return (new SaleDraftReport())->get_report($export)->conclusion();
        }

        function salary_generate_list($export=false){
            return (new SalaryGenerate())->get_report($export)->conclusion();
        }

        function roaster_duty_list($export=false){
            return (new RoasterDutyPlanReport())->get_report($export)->conclusion();
        }



        function salary_sheet_report($export=false){
            return (new SalarySheet())->get_report($export)->conclusion();
        }
        function salary_report($export=false){
            return (new SalaryReport())->get_report($export)->conclusion();
        }
        function working_hour_report($export=false){
            return (new WorkingHourReport())->get_report($export)->conclusion();
        }

        function staff_monitor_report($export=false){
            return (new StaffMonitorReport())->get_report($export)->conclusion();
        }
        function day_off_report($export=false){
            return (new DayOffConfigurationReport())->get_report($export)->conclusion();
        }


        function log_report($export=false){
            return (new LogReport())->get_report($export)->conclusion();
        }


        function manual_attendace_report($export=false){
            return (new ManualAttendanceReport())->get_report($export)->conclusion();
        }

        function staff_movement_search($export=false){
            return (new StaffMovementRegister())->get_report($export)->conclusion();
        }
        function staff_movement_report($export=false){
            return (new StaffMovementReport())->get_report($export)->conclusion();
        }



        function admin_access_report($export=false){
            return (new AdminAccessReport())->get_report($export)->conclusion();
        }


        function coverage_report($export=false){
            return (new CoverageReport())->get_report($export)->conclusion();
        }
        function attendance_confirm_permission(){
            return (new ManualAttendanceRequest())->attendance_confirm_permission()->conclusion();
        }


        function purchase_tracking_report($export=false){
            return (new PurchaseTrackingReport())->get_report($export)->conclusion();
        }
        function lc_shipment_report($export=false){
            return (new LCShipmentReport())->get_report($export)->conclusion();
        }

        function cold_storage_report($export=false){
            return (new ColdStorageReport())->get_report($export)->conclusion();
        }


        function customer_sale_report($export=false){
            return (new CustomerSaleReport())->get_report($export)->conclusion();
        }
        function overdue_sale_report($export=false){
            return (new OverdueSaleReport())->get_report($export)->conclusion();
        }

        function service_sale_report($export=false){
            return (new ServiceSaleReport())->get_report($export)->conclusion();
        }

        function patient_statement_report($export=false){
            return (new PatientStatementReport())->get_report($export)->conclusion();
        }
        function patient_therapy_report($export=false){
            return (new PatientTherapyReport())->get_report($export)->conclusion();
        }



        function customer_balance_report($export=false){
            return (new CustomerBalanceReport())->get_report($export)->conclusion();
        }
        function supplier_balance_report($export=false){
            return (new SupplierBalanceReport())->get_report($export)->conclusion();
        }



        function audit_report($export=false){
            return (new AuditReport())->get_report($export)->conclusion();
        }

        function document_note_report($export=false){
            return (new DocumentNoteReport())->get_report($export)->conclusion();
        }
        function document_reminder_report($export=false){
            return (new DocumentActionReminderReport())->get_report($export)->conclusion();
        }



        function get_lc_last_update(){
            return (new LastUpdate())->lc_update()->conclusion();
        }




        function get_document_element_maps($business_type_id){
            $debugger = new Debugger();
            $request_instance = new DocumentElementsInAccounts();
            $debugger->data = $request_instance->get_document_element_maps($business_type_id);
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function get_accounts_mask_types($business_type_id){
            $_REQUEST['business_type_id'] = $business_type_id;
            $debugger = new Debugger();
            $request_instance = new AccountsMask();
            $debugger->data = $request_instance->mask_list();
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function get_accounts_report_template($template){
            $debugger = new Debugger();
            $request_instance = new AccountsReportTemplate();
            $debugger->add_property('business_type_id',$request_instance->business_type_id);
            $debugger->data = $request_instance->mask_list($template);
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function get_accounts_report_template_mask_list($template){
            $debugger = new Debugger();
            $request_instance = new AccountsReportTemplate();
            $debugger->data = $request_instance->get_accounts_mask_list($template);
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        function cash_flow_report_data($export=false){
            return (new CashFlowReport())->get_report($export)->conclusion();
        }

        function get_accounts_mask_list($business_type_id){
            $debugger = new Debugger();
            $request_instance = new AccountsMask();
            $debugger->data = $request_instance->get_accounts_mask_list($business_type_id);
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function accounts_types_data($business_type_id){
            $debugger = new Debugger();
            $debugger->data = (new AccountHead())->accounts_types_data($business_type_id);
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function get_stock_account(){
            $debugger = new Debugger();
            $debugger->data = (new AccountsMask())->get_stock_account();
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function accounts_head_maps($account_ids,$document_type_id){
            return (new AccountHeadMap())->get_accounts_head_maps($account_ids,$document_type_id)->conclusion();
        }


        function settings_business_category($id,$document_type_option_id=null){
            $request_instance = new BusinessType();
            $request_instance->update_properties($id,true,array(
                'document_type_option_id' => $document_type_option_id
            ));
            return $request_instance->get_business_type();
        }

        function settings_by_controller(){
            return (new SettingsByProfile())->settings_by_controller()->conclusion();
        }

        function customer_bulk_push_pull_template_types(){
            $debugger = new Debugger();
            $request_instance = new Setting();
            $request_instance->update_customer_bulk_message_template_property();
            $debugger->data = $request_instance->customer_bulk_message_templates;
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function payroll_template_types(){
            $debugger = new Debugger();
            $request_instance = new Setting();
            $request_instance->update_payroll_message_template_property();
            $debugger->data = $request_instance->payroll_message_templates;
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function user_settings_requirement(){
            $debugger = new Debugger();
            $debugger->data['printer_types'] = (new PosPrinter())->printer_types;
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function get_pos_print_data($document_id){
            return (new PosOrder())->get_print_data($document_id)->conclusion();
        }
        function get_pos_sale_order_print_data($document_id){
            return (new PosSaleOrder())->get_print_data($document_id)->conclusion();
        }

        function wallet_data(){
            return (new Referrer())->referrer_wallet_data();
        }

        function get_payment_configuration_models(){
            $debugger = new Debugger();
            $debugger->data = (new AccountHead())->api_configuration_models;
            $debugger->status = 1;
            return $debugger->conclusion();
        }


        function get_auto_transaction($paymentID){
            $debugger = new Debugger();
            $auto_transaction = new AutoTransaction();
            $auto_transaction->update_properties($paymentID);
            $debugger->data = $auto_transaction->active;
            $debugger->status = 1;
            return $debugger->conclusion();
        }

        function get_cloud_authorization($url_after_authorization,$category,$user){
            return (new CloudAuthorization())->get_authorization($url_after_authorization,$category,$user)->conclusion();
        }
        function new_item_set_name(){
            return (new ItemSet())->new_set_name()->conclusion();
        }
        function new_shipment_name(){
            return (new Shipment())->new_shipment_name()->conclusion();
        }
        function new_lc_shipment_name(){
            return (new LCShipment())->new_lCShipment_name()->conclusion();
        }


        function new_qrcode(){
            return (new Item())->new_qrcode()->conclusion();
        }

        function item_set_info($id){
            $instance = new ItemSet();
            $instance->update_properties($id);
            return $instance->get_item_set();
        }
        function shipment_info($id){
            $instance = new Shipment();
            $instance->update_properties($id);
            $response = new Debugger();
            $response->data = $instance->get_shipment();
            $response->status = 1;
            return $response->conclusion();
        }
        function lc_shipment_info($id){
            $instance = new LCShipment();
            $instance->update_properties($id);
            $response = new Debugger();
            $response->data = $instance->get_lCShipment();
            $response->status = 1;
            return $response->conclusion();
        }


        function generate_challan_id(){
            $document_instance = new Document();
            $document_info = $document_instance->create_document(1,3,$document_instance->assistant->client->logged_branch_id(),'');
            $response = new Debugger();

            $document_type_option = $document_instance->document_type_option_info(1,3);

            $response->data = $document_type_option->type_option_name." ".$document_info->member_id;

            $response->status = 1;
            return $response->conclusion();
        }

        function user_last_price($user_id,$branch_item_id){
            $instance = new UserLastPrice();
            $instance->update_properties($user_id,$branch_item_id);
            $response = new Debugger();
            if ($instance->assigned){
                $response->data = $instance->price;
                $response->status = 1;
            }
            return $response->conclusion();
        }



        function get_sale_stickers($document_id){
            return (new Sale())->get_sale_stickers($document_id)->conclusion();
        }
        function get_purchase_stickers($document_id){
            return (new Purchase())->get_purchase_stickers($document_id)->conclusion();
        }

        function api_courier_last_status($document_id){
            $response = new Debugger();
            $response->data = (new DeliveryChallan())->courier_info($document_id,true)['last_api_status'];
            $response->status = 1;
            return $response->conclusion();
        }

        function courier_api_requirement(){
            $response = new Debugger();
            $assistant = new CommonAssistant();
            $bank_info = (new AccountHead($assistant->crud->connection))->bank_type_head((new AccountsMask($assistant->crud->connection))->get_mask_id_by_label("RedX_wallet"));
            $response->data = array(
                "apis" => (new CourierAutoTransaction())->APIs,
                "redx_wallet_balance" => $bank_info['balance'],
            );
            $response->status = 1;
            return $response->conclusion();
        }
        function get_shipment_basic($id){
            $response = new Debugger();
            $shipment = new Shipment();
            $shipment->update_properties($id,true);
            $response->data = $shipment->get_shipment();
            $response->status = 1;
            return $response->conclusion();
        }

        function get_lc_shipment_basic($id){
            $response = new Debugger();
            $shipment = new LCShipment();
            $shipment->update_properties($id,true);
            $response->data = $shipment->get_lCShipment();
            $response->status = 1;
            return $response->conclusion();
        }




        function courier_api_areas($token){
            $response = new Debugger();
            $redex_courier = new RedExCourier(null,$token);
            try{
                if ($token){
                    $response->data = $redex_courier->get_areas();
                }
                else{
                    $response->add_message("Enter token first");
                }

            }catch (Exception $exception){
                $response->add_error($exception->getMessage());
            }

            $response->status = 1;
            return $response->conclusion();
        }


        function courier_reconciliations(){
            return (new CourierReconciliation())->get_report()->conclusion();
        }
        function document_id_by_member_id($member_id){
            $response = new Debugger();
            $document = new Document();
            $document->update_properties_by_member_id($member_id);
            $response->data = $document->document_id;

            $response->status = 1;
            return $response->conclusion();
        }

        function monitoring_areas($type,$parent=""){
            $tag_instance = new MonitoringArea();
            return $tag_instance->get_monitoring_areas($type,$parent)->conclusion();
        }

        function monitoring_permission_areas($type,$parent="",$include_user_id=""){
            $tag_instance = new MonitoringArea();
            return $tag_instance->get_monitoring_permission_areas($type,$parent,$include_user_id)->conclusion();
        }
        function get_counting_categories(){
            $tag_instance = new Blog();
            return $tag_instance->get_counting_categories()->conclusion();
        }
        function recent_posts(){
            $tag_instance = new Blog();
            return $tag_instance->recent_posts()->conclusion();
        }

        function get_comments($blog_id){
            $tag_instance = new BlogComment();
            return $tag_instance->get_comments($blog_id)->conclusion();
        }

        function shifts($institute_id=""){
            $tag_instance = new Shift();
            return $tag_instance->get_shifts(array(
                'institute_id' => $institute_id
            ))->conclusion();
        }

        function shift_info($id){
            $shift_instance = new Shift();
            $shift_instance->update_properties($id,true);
            return $shift_instance->get_shift();
        }
        function pay_structure_template_info($id){
            $shift_instance = new PayStructure();
            $shift_instance->update_properties($id);
            return $shift_instance->get_pay_structure_template();
        }

        function is_application_confirmation_permitted(){
            $debugger = new Debugger();
            $debugger->data = (new Application())->is_application_confirmation_permitted();
            $debugger->status = 1;
            return $debugger->conclusion();
        }
        function get_weeks(){
            $debugger = new Debugger();
            $debugger->data = (new Time())->get_current_years_weeks_data();
            $debugger->status = 1;
            return $debugger->conclusion();
        }



        function calendar_events($calendar_type,$source_id,$start_date,$end_date,$not_auto_generated=0){

            $request_instance = new Calendar();
            $result = $request_instance->get_calendar_data(array(
                "type" => $calendar_type,
                "source_id" => $source_id,
                "start_date" => $start_date,
                "end_date" => $end_date,
                "not_auto_generated" => $not_auto_generated,
            ),0,0)->conclusion();

            return $result;
        }

        function monthly_events_of_institute($institute_id,$year,$month){
            return (new Attendance())->monthly_events_of_institute($institute_id,$year,$month,array(
                "user_id" => $_REQUEST['user_id'] ?? '',
                "user_type" => $_REQUEST['user_type'] ?? '',
                "time_symbol_view" => $_REQUEST['view_mode'] ?? '',
            ))->conclusion();
        }
        function institute_dashboard_data(){
            return (new PayrollDashboard())->get_report()->conclusion();
        }
        function institute_devices($institute_id){
            $response = new Debugger();

            $response->data = (new InstituteDevice())->get_institute_devices($institute_id);
            $response->status = 1;
            return $response->conclusion();

        }
        function manual_attendance($institute_id,$date,$action='save'){
            return (new ManualAttendance())->get_attendance(array(
                "institute_id" => $institute_id,
                "date" => $date,
                "action" => $action,
            ))->conclusion();

        }

        function get_user_shift_name($user_id){
            return (new Shift())->get_user_shift_name($user_id)->conclusion();

        }

        function shipping_address_list($user_id){
            return (new DeliveryChallan())->shipping_address_list($user_id)->conclusion();

        }

        function last_selfie_time($user_id){
            return (new LastDayUserLocationActivity())->last_selfie_time($user_id)->conclusion();

        }
        function get_first_institute_user(){
            return (new UserInstitute())->get_first_user((new Client())->logged_branch_id())->conclusion();

        }







    }
