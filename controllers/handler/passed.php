<?php
    class passed{


        function add_controller($controller_type,$as_this_sub_domain=null,$connection = null,$just_validation = false){
            if ($controller_type == "admin"){
                $request_instance = new Admin();
                return $request_instance->add()->conclusion();
            }
            elseif ($controller_type == "auditor"){
                $request_instance = new Auditor();
                return $request_instance->add()->conclusion();
            }

            elseif ($controller_type == "system_designer"){
                $request_instance = new SystemDesigner();
                return $request_instance->add()->conclusion();
            }
            elseif ($controller_type == "doctor"){
                $request_instance = new Doctor();
                return $request_instance->add()->conclusion();
            }
            elseif ($controller_type == "referrer"){
                $request_instance = new Referrer();
                return $request_instance->add()->conclusion();
            }

            elseif ($controller_type == "sale_representative"){
                $request_instance = new SaleRepresentative();
                return $request_instance->add()->conclusion();
            }



            $result = new Debugger();
            return $result->conclusion();
        }

        function order(){
            $request_instance = new PosOrder();
            return $request_instance->add()->conclusion();
        }

        function save_single_manual_attendance($approve){
            $request_instance = new ManualAttendance();
            return $request_instance->save_and_approve($approve)->conclusion();
        }

        function save_single_staff_movement($approve){
            $request_instance = new StaffMovement();
            return $request_instance->save_and_approve($approve)->conclusion();
        }




        function save_item_review(){
            $request_instance = new SaleReview();
            return $request_instance->save_review()->conclusion();
        }

        function ecommerce_order(){
            $request_instance = new EcommerceSaleOrder();
            return $request_instance->add()->conclusion();
        }

        function sale_order(){
            $request_instance = new PosSaleOrder();
            return $request_instance->add()->conclusion();
        }

        function add_delete_reason(){
            return (new DeleteReason())->add()->conclusion();
        }


        function add_courier_pricing_rule(){
            return (new CourierPricingRule())->add()->conclusion();
        }
        function login_signup(){
            return (new Login())->login_signup()->conclusion();
        }

        function add_courier(){
            return (new Courier())->add()->conclusion();
        }

        function add_courier_areas(){
            return (new CourierArea())->add()->conclusion();
        }

        function add_product_section(){
            return (new ProductSection())->add()->conclusion();
        }
        function add_product_section_block(){
            return (new ProductSectionBlock())->add()->conclusion();
        }
        function add_slider(){
            return (new Slider())->add()->conclusion();
        }
        function add_dynamic_page(){
            return (new DynamicPage())->add()->conclusion();
        }
        function add_blog(){
            return (new Blog())->add()->conclusion();
        }
        function add_blog_comment(){
            return (new BlogComment())->add()->conclusion();
        }

        function add_footer_section(){
            return (new FooterSection())->add()->conclusion();
        }





        function add_manufacture_template(){
            return (new ManufactureTemplate())->add()->conclusion();
        }



        function add_manufacture_raw_to_finish_goods(){
            return (new RawToFinishGoods())->add()->conclusion();
        }
        function add_manufacture_pipeline_to_finish_goods(){
            return (new PipeLineToFinishGoods())->add()->conclusion();
        }
        function add_manufacture_refurbished_to_finish_goods(){
            return (new RefurbishedToFinishGoods())->add()->conclusion();
        }



        function add_manufacture_raw_to_pipeline(){
            return (new RawToPipeLine())->add()->conclusion();
        }



        function add_customer_vendor($user_type="vendor"){

            $result = array();
            if ($user_type == "vendor"){
                $request_instance = new Vendor();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($user_type == "customer"){
                $request_instance = new Customer();
                $result = $request_instance->add()->conclusion();
            }

            return $result;
        }

        function add_distributor(){
            $request_instance = new Distributor();
            return $request_instance->add()->conclusion();

        }

        function add_tag($type){
            $request_instance = new Tag();
            $tags = $_REQUEST['tags'] ?? '';
            if (gettype($tags) != 'array'){
                $tags = explode(",",$tags);
            }
            return $request_instance->add_multiple($tags,$type)->conclusion();

        }
        function add_item_from_document(){
            $request_instance = new Item();
            $_REQUEST['active'] = 1;
            $_REQUEST['from_document'] = 1;
            $_REQUEST['vat_amount'] = 0;
            $_REQUEST['vat_type'] = 'flat';
            $_REQUEST['permission_branches'] = array('all');

            $result = $request_instance->add()->conclusion();
            if ($result['status']){
                $branch_item_instance = new BranchItem($request_instance->assistant->crud->connection);
                $branch_item_instance->update_properties($result['item_id'],$request_instance->assistant->client->logged_branch_id());
                if (!$branch_item_instance->branch_item_id){
                    $result['status'] = 0;
                }
                else{
                    $branch_items = $branch_item_instance->estimate_branch_items(array("branch_item_ids"=>array($branch_item_instance->branch_item_id)),1);
                    if ($branch_items->data){
                        $result['data'] = $branch_items->data[0];
                        $result['status'] = 1;
                    }
                    else{
                        $result['status'] = 0;
                    }
                }
            }
            return $result;
        }

        function add_service_from_document(){
            $request_instance = new Service();
            $_REQUEST['active'] = 1;
            $_REQUEST['from_document'] = 1;
            $result = $request_instance->add()->conclusion();
            if ($result['status']){
                $request_instance->update_properties($request_instance->id);
                $result['data'] = $request_instance->get_service();
            }
            return $result;
        }

        function add_customer_conversation_message(){
            return (new CustomerConversation())->add()->conclusion();

        }
        function add_sale_process_status(){
            return (new SaleServiceProcessStatus())->add()->conclusion();

        }



        function create_new_pair(){
            return (new CustomerConversationPair())->add()->conclusion();

        }

        function send_customer_bulk_message(){
            return (new CustomerBulkMessage())->add()->conclusion();

        }

        function push_subscription(){
            return (new PushPullSubscription())->subscription()->conclusion();

        }




        function add_item_to_branch_multiple(){
            return (new ItemEnrollment())->multiple_enrollment()->conclusion();
        }

        function import_items(){
            return (new ImportItem())->add()->conclusion();

        }

        function import_admins(){
            return (new ImportPayrollEmployee())->add()->conclusion();

        }



        function import_chart_of_accounts(){
            return (new ImportAccountsRequirement())->import()->conclusion();

        }
        function import_new_db_schema(){
            return (new ImportNewDBSchema())->import()->conclusion();

        }



        function import_customers(){
            return (new ImportCustomer())->add()->conclusion();

        }
        function import_vendors(){
            return (new ImportVendor())->add()->conclusion();

        }

        function import_bank_cash(){
            return (new ImportBankCash())->add()->conclusion();

        }
        function import_stock(){
            return (new ImportOpeningStock())->add()->conclusion();

        }
        function import_roaster_duty_plans(){
            return (new ImportRoasterDuty())->add()->conclusion();

        }




        function accounts_head_map(){
            $document_type_id = $_REQUEST['document_type_option_id'] ?? 0;
            $account_id = $_REQUEST['account_id'] ?? 0;
            $document_element_id = $_REQUEST['document_element_id'] ?? 0;
            $request_instance = new AccountHeadMap();
            $request_instance->update_properties($document_type_id,$account_id,$document_element_id);
            return $request_instance->assign()->conclusion();
        }


        function add_map_source($source_type,$check_exist=false){

            $result = array();
            $parent_id = $_REQUEST['parent_id'] ?? 0;
            if ($parent_id == 'start'){
                $request_instance = new PrimaryAccount();
                $result = $request_instance->add()->conclusion();
            }
            else{
                $request_instance = new SecondaryAccount();
                $result = $request_instance->add()->conclusion();
            }

            return $result;


        }

        function customer_vendor_balance_update(){

            $result = array();
            $user_id = $_REQUEST['user_id'] ?? '';
            if ($user_id){
                $id_information_instance = new IdInformation();
                if ($id_information_instance->id_type_name($user_id) == "customer"){
                    $result = (new Customer())->balance_increment()->conclusion();
                }
                if ($id_information_instance->id_type_name($user_id) == "distributor"){
                    $result = (new Customer())->balance_increment()->conclusion();
                }

                elseif ($id_information_instance->id_type_name($user_id) == "vendor"){
                    $result = (new Vendor())->balance_increment()->conclusion();
                }


            }


            return $result;


        }

        function add_item(){
            $request_instance = new Item();
            return $request_instance->add()->conclusion();
        }

        public function payment(){
            return (new Payment())->add()->conclusion();
        }
        public function salary_payment($document_id){
            return (new Salary())->salary_payment($document_id)->conclusion();
        }
        public function bulk_salary_payment(){
            return (new Salary())->bulk_salary_payment()->conclusion();
        }


        public function bank_balance_increment(){
            return (new BankCashBalanceIncrement())->balance_increment()->conclusion();
        }




        function add_invoice_bill($just_calculation=false,$auto_payment_switch=true,$pos=false,$document_raw_info=array(),$stock_adjustment=true){
            $result = array();
            $document_type = $_REQUEST['document_type'] ?? '';
            $document_type_option = $_REQUEST['type_option'] ?? '';
            if ($document_type == "invoice" and $document_type_option == "sale"){
                $request_instance = new Sale();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type == "bill" and $document_type_option == "purchase"){
                $request_instance = new Purchase();
                $result = $request_instance->add()->conclusion();
            }

            return $result;
        }

        function add_receipt(){
            $result = array();
            $document_type = $_REQUEST['document_type'] ?? '';
            $document_type_option = $_REQUEST['type_option'] ?? '';

            if ($document_type_option == "collection"){
                $request_instance = new ReceiptCollection();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type_option == "collection_from_customer"){
                $request_instance = new ReceiptCollectionFromCustomer();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type_option == "payment_to_customer"){
                $request_instance = new ReceiptPaymentToCustomer();
                $result = $request_instance->add()->conclusion();
            }

            elseif ($document_type_option == "customer_balance_adjustment"){
                $request_instance = new ReceiptCustomerBalanceAdjustment();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type_option == "supplier_balance_adjustment"){
                $request_instance = new ReceiptSupplierBalanceAdjustment();
                $result = $request_instance->add()->conclusion();
            }


            elseif ($document_type_option == "collection_from_recharge"){
                $request_instance = new ReceiptCollectionFromRecharge();
                $result = $request_instance->add()->conclusion();
            }


            elseif ($document_type_option == "payment"){
                $request_instance = new ReceiptPayment();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type_option == "payment_to_supplier"){
                $request_instance = new ReceiptPaymentToSupplier();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type_option == "collection_from_supplier"){
                $request_instance = new ReceiptCollectionFromSupplier();
                $result = $request_instance->add()->conclusion();
            }


            elseif ($document_type_option == "contra"){
                $request_instance = new ReceiptContra();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type_option == "recurring_in"){
                $request_instance = new RecurringIn();
                $result = $request_instance->add()->conclusion();
            }
            elseif ($document_type_option == "recurring_out"){
                $request_instance = new RecurringOut();
                $result = $request_instance->add()->conclusion();
            }



            return $result;
        }

        function add_requisition(){
            $request_instance = new SaleRequisition();
            return $request_instance->add()->conclusion();

        }

        function add_quotation(){
            $_REQUEST['draft_mode'] = 1;
            if (isset($_REQUEST['contract_mode'])){
                $request_instance = new SaleContract();
                return $request_instance->add()->conclusion();
            }
            elseif (isset($_REQUEST['master_pi_mode'])){
                $request_instance = new SaleMasterPI();
                return $request_instance->add()->conclusion();
            }

            else{
                $request_instance = new SaleQuotation();
                return $request_instance->add()->conclusion();
            }

        }
        function add_referrer_withdrawal(){
            $request_instance = new Withdrawal();
            return $request_instance->add()->conclusion();

        }



        function add_invoice_clone(){
            $request_instance = new SaleDraftClone();
            return $request_instance->add()->conclusion();
        }


        function add_purchase_clone(){
            $request_instance = new PurchaseDraftClone();
            return $request_instance->add()->conclusion();
        }


        function add_invoice_draft(){
            $request_instance = new SaleDraft();
            return $request_instance->add()->conclusion();
        }
        function add_bill_draft(){
            $request_instance = new PurchaseDraft(null,72);
            return $request_instance->add()->conclusion();
        }

        function add_requisition_draft(){
            $request_instance = new StockInDraft();
            return $request_instance->add()->conclusion();
        }
        function add_drop_shipping(){
            $request_instance = new DropShipping();
            return $request_instance->add()->conclusion();
        }




        function invoice_customization(){
            $request_instance = new SaleCustomization();
            return $request_instance->invoice_customization()->conclusion();

        }
        function bill_customization(){
            $request_instance = new PurchaseCustomization();
            return $request_instance->purchase_customization()->conclusion();

        }
        function bill_stock_receive(){
            $request_instance = new PurchaseStockReceive();
            return $request_instance->purchase_customization()->conclusion();

        }



        function add_undelivered_cancel(){
            $document_type_option = $_REQUEST['type_option'];
            if ($document_type_option == "sale"){
                $request_instance = new UndeliveredCancel();
            }
            elseif ($document_type_option == "purchase"){
                $request_instance = new PurchaseUndeliveredCancel();

            }
            return $request_instance->add()->conclusion();
        }

        function add_transfer(){
            $request_instance = new Transfer();
            return $request_instance->add()->conclusion();
        }
        function add_stock_requisition(){
            $request_instance = new StockRequisition();
            return $request_instance->add()->conclusion();
        }


        function add_earning_transfer(){
            $request_instance = new EarningTransfer();
            return $request_instance->add()->conclusion();
        }

        function add_damage_out(){
            $request_instance = new Damage();
            return $request_instance->add()->conclusion();
        }





        function draft_to_invoice(){
            $request_instance = new SaleDraftClone();
            return $request_instance->draft_to_sale()->conclusion();
        }

        function quotation_to_invoice(){
            $request_instance = new SaleDraftClone();
            return $request_instance->quotation_to_sale()->conclusion();
        }

        function draft_to_purchase(){
            $request_instance = new PurchaseDraftClone();
            return $request_instance->draft_to_Purchase()->conclusion();
        }


        function draft_to_stock_in(){
            $request_instance = new StockInClone();
            return $request_instance->draft_to_stock_in()->conclusion();
        }


        function item_promotion_adjustment(){
            $request_instance = new PromotionRule();
            return $request_instance->promotion_assign()->conclusion();
        }



        function add_invoice_bill_return(){
            $request_instance = new SaleReturn();
            return $request_instance->add()->conclusion();
        }

        function add_bill_return(){
            $request_instance = new PurchaseReturn();
            return $request_instance->add(true)->conclusion();
        }


        function add_invoice_bill_change(){
            $request_instance = new SaleChange();
            return $request_instance->add()->conclusion();
        }


        function document_check($document_id){
            $_REQUEST['document_id'] = $document_id;
            $request_instance =  new CheckDocument();
            return $request_instance->assign_status()->conclusion();
        }


        function add_item_unit(){
            $request_instance = new Unit();
            return $request_instance->add()->conclusion();
        }
        
        function add_branch($type="branch"){
            $request_instance = new Branch();
            return $request_instance->add($type)->conclusion();
        }
        function add_store(){
            $request_instance = new Store();
            return $request_instance->add()->conclusion();
        }



        function add_item_to_branch(){
            $request_instance = new BranchItem();
            return $request_instance->stock_increment()->conclusion();

        }


        function add_business_category(){
            $request_instance = new BusinessType();
            return $request_instance->add()->conclusion();

        }

        function accounts_type_add_from_chart_of_account($accounts_map){
            $request_instance = new AccountHead();
            return $request_instance->add()->conclusion();
        }

        function add_routed_history(){
            $request_instance = new Route();
            return $request_instance->add_routed_history();
        }
        function add_service(){
            $request_instance = new Service();
            return $request_instance->add()->conclusion();
        }



        function add_brand(){
            return (new EcommercePageBrand())->add()->conclusion();
        }
        function create_payment_url(){
            $api_type = $_REQUEST['api_type'] ?? '';
            if ($api_type == "bkash"){
                return (new AutoTransaction())->create_payment()->conclusion();
            }
            else{
                return (new ShurjoPayAutoTransaction())->create_payment()->conclusion();
            }

        }

        function add_item_set(){
            return (new ItemSet())->add()->conclusion();
        }
        function add_shipment(){
            return (new Shipment())->add()->conclusion();
        }
        function shipment_transfer(){
            return (new ShipmentTransfer())->transfer()->conclusion();
        }

        function shipment_to_invoice(){
            return (new ShipmentTransfer())->shipment_to_invoice_id_save()->conclusion();
        }

        function add_lc_shipment(){
            return (new LCShipment())->add()->conclusion();
        }
        function lc_shipment_transfer(){
            return (new LCShipmentTransfer())->transfer()->conclusion();
        }
        function lc_shipment_to_invoice(){
            return (new LCShipmentTransfer())->lCShipment_to_invoice_id_save()->conclusion();
        }

        


        function import_courier(){
            return (new CourierAutoTransaction())->import()->conclusion();
        }
        function save_courier_reconciliation(){
            return (new CourierReconciliation())->save_reconciliation()->conclusion();
        }

        function add_rack($rack,$branch_item_id){
            $item_id = (new IdInformation())->number_to_id((new IdInformation())->id_info($branch_item_id,"option"));
            return (new Item())->add_rack($item_id,$rack)->conclusion();
        }
        function add_monitoring_area($name,$type,$parent){
            $request_instance = new MonitoringArea();
            return $request_instance->add($name,$type,$parent)->conclusion();
        }
        function add_shift(){
            $request_instance = new Shift();
            return $request_instance->add()->conclusion();
        }
        function add_calendar_event(){
            $request_instance = new Calendar();
            return $request_instance->add()->conclusion();
        }
        function add_salary(){
            $request_instance = new Salary();
            return $request_instance->add()->conclusion();
        }


        function add_application(){
            $result = array();
            $document_type = $_REQUEST['document_type'] ?? '';
            $document_type_option = $_REQUEST['type_option'] ?? '';

//            if ($document_type_option == "leave_application"){
//                $request_instance = new Application();
//                $result = $request_instance->add()->conclusion();
//            }
//            elseif ($document_type_option == "training_application"){
//                $request_instance = new ApplicationTraining();
//                $result = $request_instance->add()->conclusion();
//            }
            $request_instance = new Application();
            $result = $request_instance->add()->conclusion();


            return $result;
        }

        function document_authorize(){
            $request_instance = new Application();
            return $request_instance->document_authorize()->conclusion();
        }
        function requisition_document_authorize(){
            $request_instance = new PurchaseCloneFromDraft();
            return $request_instance->add()->conclusion();
        }


        function attendance_document_authorize(){
            $request_instance = new ManualAttendanceRequest();
            return $request_instance->document_authorize()->conclusion();
        }


        function add_pay_structure_template(){
            $request_instance = new PayStructure();
            return $request_instance->add()->conclusion();
        }
        function bulk_salary_generate(){
            $request_instance = new SalaryGenerate();
            return $request_instance->bulk_salary_generate()->conclusion();
        }


        function manual_attendance(){
            $request_instance = new ManualAttendance();
            return $request_instance->add()->conclusion();
        }
        function add_workflow_operation(){
            $request_instance = new ManufactureWorkflowOperation();
            return $request_instance->add()->conclusion();
        }
        function manufacture_template_copy(){
            $request_instance = new ManufactureTemplateCopy();
            return $request_instance->add()->conclusion();
        }

        function roaster_duty_generate(){
            return (new RoasterDutyPlan())->bulk_generate()->conclusion();
        }
        function stock_requisition_generate(){
            return (new ItemForStockRequisition())->stock_requisition_generate()->conclusion();
        }
        function save_day_off_configuration(){
            return (new DayOffConfiguration())->add()->conclusion();
        }







    }