<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 7:24 PM
 */

class Setting
{
    public $model;
    public $assistant;

    use \System\Setting\Model\SettingTrait;

    public $appVersion = 40.5;


    public $title = "digitCare ERP";
    public $currency = "$";
    public $time_zone = "Asia/Dhaka";
    public $time_format = "d m Y";
    public $logo = "static/app/assets/img/default/default-logo.png";
    public $login_banner = "static/app/assets/img/default/no-image.png";
    public $favicon = "favicon.ico";
    public $email = "info@page71.org";
    public $shipping_address_placeholder = "Shipping address";
    public $phone = "01312345653";
    public $company_name = "page71.org";
    public $construction_mode;
    public $https = 0;
    public $ecommerce = 0;
    public $payroll_break_time = 0;
    public $host_manager = 'vesta';
    public $multiple_branch = 1;
    public $business_type_id = 0;
    public $stock_business_type_id = 0;
    public $branch_types = array();
    public $dashboard_sections = array();
    public $item_additional_fields = array();
    public $required_documents = array();
    public $assigned = 0;
    public $pos = 0;
    public $engagement = 0;
    public $app_active_status = 0;
    public $invoice_optional_inputs = array();
    public $customer_bulk_message_templates = array();
    public $customer_bulk_promotion_switches = array();


    public $payroll_message_templates = array();
    public $payroll_message_switches = array();
    public $payroll_message_subjects = array();


    public $form_issue_date_is_current_date = 0;
    public $doctor_and_patient = 0;
    public $distribution = 0;
    public $user_location_activity = 0;
    public $external_storage = 1;

    public $service = array();
    public $pos_print_view = array();
    public $store_locator = array();
    public $stock_requisition_authorizers = array();
    public $footer_mark = array();
    public $payroll_extra_benefit = array();
    public $recaptcha = array();
    public $dbid = array();
    public $auto_stock_import = array();
    public $sms_expiration_minute = 5;
    public $sms_gateway = 0;
    public $app_balance_view = 1;
    public $item_warranty = 0;
    public $sale_sticker_print = 0;
    public $item_set = 0;
    public $invoice_faster_mode = 0;
    public $delivery_api = 0;
    public $delivery_realtime_tracking = 0;
    public $party_statement_report = 0;
    public $purchase_stock_reconciliation = 0;
    public $item_price_field = 1;
    public $purchase_tracking_report = 0;
    public $ecommerce_order_login_restriction = 1;
    public $dashboard_only_logged_branch = 0;
    public $cold_storage_report = 0;
    public $drop_shipping = 0;
    public $shipment = 0;
    public $blog = 0;
    public $payroll = 0;
    public $document_action_reminder = 0;
    public $lc_shipment = 0;
    public $manufacture_workflow = 0;
    public $file = "";
    public $payment_transaction_logo = "static/app/assets/img/default/no-image.png";
    public $monitoring_positions = array();
    public $document_terms_and_condition = array();

    function __construct($connection=null)
    {
        $this->model = new System\Setting\Model\Setting();
        $this->assistant = new CommonAssistant($connection);

        $this->construction_mode = array(
            "active" => 0,
            "date" => date("Y-m-d"),
            "time" => date("H:i"),
        );
        $this->service = array(
            "active" => 0,
            "item" => 0,
            "process" => 0,
            "default_process_status" => array(),
        );
        $this->footer_mark = array(
            "active" => 1,
            "mark" => "Powered by digitCare",
            "link" => "https://digit.care",
        );

        $this->invoice_optional_inputs = array(
            "vat_type" => "item", // invoice,item
            "vat" => 0,
            "add_item" => 0,
            "last_purchase_cost" => 0,
            "item_name_mask" => 0,
            "ecommerce_courier" => 1,
            "different_shipping_address" => 0,
            "po_number" => 0,
            "challan_mode" => 0,
            "last_price_recommendation" => 0,
            "challan_if_paid" => 0,
            "item_preview" => 0,
            "manual_delivery_status" => 0,
            "customer_total_due" => 0,
            "customer_total_due_print" => 0,
            "total_paid_amount" => 0,
            "customer_id_show" => 0,
            "customer_contact_show" => 1,
            "discount_control" => 0,
            "footer_banner" => 0,
            "stock_hint" => 0,
            "promotion_hint" => 0,
        );

        $this->recaptcha = array(
            "ecommerce_login" => 0,
            "order" => 0,
        );

        $this->document_terms_and_condition = array(
            "sales_contract" => '',
            "master_pi" => '',
        );





    }

    function update_property(){
        $default_setting = $this->get_setting();
        return $this->property_updater($default_setting);
    }

    function property_updater($default_setting){
        $query_labels = array();
        foreach ($default_setting as $key => $value){
            $query_labels[] = "software_".$key;
        }


        $sql = "where type_option = :type_option and (user_id = :user_id or user_id = :empty)  and type in(".$this->assistant->crud->sql_in_maker($query_labels).")";
        $sql_data = array(
            ":type_option" => "",
            ":user_id" => "",
            ":empty" => "",
        );

        $columns = $this->assistant->crud->columns_by_model(new System\Setting\Model\SettingView);
        $find = $this->assistant->crud->retriever("settings",$columns,$sql,$sql_data,true);

        /// task for backdated setting
        //service
        $task_index = (new ArrayAction())->index_number_in_array($find,"type","software_service");
        if (strlen($task_index)){
            if ($find[$task_index]['time'] < '2022-08-24 00:00:01'){
                unset($find[$task_index]);
                $find = array_values($find);
            }

        }

        //item additional fields
        $task_index = (new ArrayAction())->index_number_in_array($find,"type","software_item_additional_fields");
        if (strlen($task_index)){
            if ($find[$task_index]['time'] < '2022-09-28 00:00:01'){
                unset($find[$task_index]);
                $find = array_values($find);
            }

        }
        //dbid
        $task_index = (new ArrayAction())->index_number_in_array($find,"type","dbid");
        if (strlen($task_index)){
            if ($find[$task_index]['time'] < '2023-02-01 00:00:01'){
                unset($find[$task_index]);
                $find = array_values($find);
            }

        }





        ///***end task***///
        $decoder = new TableDataDecoder();
        $new_setting = $decoder->settings_merge($find,$default_setting);
        foreach ($new_setting as $key => $value){
            $this->$key = $value;
        }
        return true;
    }


    function update_branch_types_property(){
        foreach ((new Branch($this->assistant->crud->connection))->branch_types as $branch_type){
            $this->branch_types[$branch_type['label']] = 0;
        }
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\BranchSettingPropertyView(),$this);
        
        return $this->property_updater($default_setting);
    }

    function update_dashboard_sections_property(){
        $this->dashboard_sections = array(
            "default" => 1,
            "payroll" => 0
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\DashboardSectionsSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function update_payroll_extra_benefit_property(){
        $this->payroll_extra_benefit = array(
            "hour" => 9.50,
            "amount" => 20,
        );

        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PayrollExtraBenefitSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }


    function update_sms_expiration_minute_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SMSExpirationMinutePropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function update_lc_shipment_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PurchaseSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function update_payment_transaction_logo_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PaymentTransactionLogoPropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function update_payroll_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PayrollSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }


    function update_item_additional_fields_property(){
        $this->item_additional_fields = array(
            "model_number" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "size" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "bag_size" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            
            "style" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "rack" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "parts_number" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "country_of_origin" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "group" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "brand" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "category" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "code" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "barcode" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "qrcode" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),

            "stock_alert" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "batch" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "delivery_time" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "extra_image" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),
            "feature" => array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            ),









        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\ItemAdditionalFieldsSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function update_store_locator_property(){
        $this->store_locator = array(
            "active" => 1,
            "scan_range" => 1,
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\StoreLocatorSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }

    function update_stock_requisition_authorizers_property(){
        $this->stock_requisition_authorizers = array(
            "active" => 1,
            "authorizer_1" => 0,
            "authorizer_2" => 0,
            "authorizer_3" => 0,
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\StockRequisitionPropertyView(),$this);

        return $this->property_updater($default_setting);
    }


    function update_monitoring_positions_property(){
        $this->monitoring_positions = array(
            array(
                "position" => "CMO",
                "name" => "Country manager officer"
            ),
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\MonitoringPositionSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }


    function update_dbid_property(){
        $this->dbid = array(
            "active" => 0,
            "id" => '',
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\DBIDSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }
    
    function update_auto_stock_import_property(){
        $this->auto_stock_import = array(
            "active" => 0,
            "stock_amount" => 0,
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\AutoStockImportSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }




    function update_app_balance_view_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\AppBalanceSettingPropertyView(),$this);
        return $this->property_updater($default_setting);
    }




    function update_required_document_property(){
        $document_types = (new DocumentTypeSetter($this->assistant->crud->connection,false))->document_types;

        foreach ($document_types as $document_type){

            $option_data = array();
            foreach ($document_type['options'] as $option){
                $option_data[$option['label']] = 0;
            }
            $this->required_documents[$document_type['label']] = $option_data;
        }

        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\DocumentSettingPropertyView(),$this);


        return $this->property_updater($default_setting);
    }
    function update_pos_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PosSettingPropertyView(),$this);
        return $this->property_updater($default_setting);
    }

    function update_doctor_and_patient_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\DoctorAndPatientSettingPropertyView(),$this);
        return $this->property_updater($default_setting);
    }
    function update_sale_sticker_print_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SaleStickerPrintSettingPropertyView(),$this);
        return $this->property_updater($default_setting);
    }


    function update_engagement_property(){
        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\EngagementSettingPropertyView(),$this);
        return $this->property_updater($default_setting);
    }

    function update_pos_print_view_property(){
        $this->pos_print_view = array(
            "logo_switch" => 0,
            "image" => "",
            "notes" => array(),
        );
        $default_setting = $this->assistant->crud->object_vars_by_model(new \System\Setting\Model\PosPrintViewSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }


    function update_customer_bulk_message_template_property(){
        $this->customer_bulk_message_templates = array(
            "admin_registration" => "admin_registration",
            "customer_registration" => "customer_registration",
            "supplier_registration" => "supplier_registration",
            "distributor_registration" => "distributor_registration",
            "sale_representative_registration" => "sale_representative_registration",
            "payment_done" => "payment_done",
            "delivery_done" => "delivery_done",
            "sale_return_done" => "sale_return_done",
            "due_date_arrived" => "due_date_arrived",
            "customer_balance_due" => "customer_balance_due",
            "invoice_canceled" => "invoice_canceled",
//            "bank_reconciliation_date_arrived" => "bank_reconciliation_date_arrived",
            "document_delete_done" => "document_delete_done",
            "stock_expire_notification" => "stock_expire_notification",
            "admin_suspend" => "admin_suspend"
        );

        foreach ($this->customer_bulk_message_templates as $key => $value){
            $this->customer_bulk_promotion_switches[$key] = 0;
        }

        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\CustomerBulkMessageTemplateSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }
    function update_payroll_message_template_property(){
        $this->payroll_message_templates = array(
            "working_hour_report" => "working_hour_report",
            "guide" => "guide",
        );

        foreach ($this->payroll_message_templates as $key => $value){
            $this->payroll_message_switches[$key] = 0;
        }
        foreach ($this->payroll_message_templates as $key => $value){
            $this->payroll_message_subjects[$key] = 'working_hour_subject';
        }


        $default_setting = $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PayrollMessageTemplateSettingPropertyView(),$this);

        return $this->property_updater($default_setting);
    }




    function get_setting(){
        return $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SettingPropertyView(),$this);
    }

    function get_all_setting(){
        return array_merge(
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\BranchSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\DocumentSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PosSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PosPrintViewSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\EngagementSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\StoreLocatorSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SMSExpirationMinutePropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\AppBalanceSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\DBIDSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PaymentTransactionLogoPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\ItemAdditionalFieldsSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\MonitoringPositionSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PayrollSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PurchaseSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SaleStickerPrintSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\StockRequisitionPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PayrollExtraBenefitSettingPropertyView(),$this),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\AutoStockImportSettingPropertyView(),$this)
        );
    }


    public function create(){
        return $this->assistant->crud->creator("settings",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){

        $array_action = new ArrayAction();
        $data_decoder = new TableDataDecoder();
        $setting_type = str_replace("software_","",$this->type);
        if(strlen($array_action->index_number_in_list($data_decoder->json_params,$setting_type))){
            $method_name = 'update_'.$setting_type.'_property';
            if (method_exists($this,$method_name)){
                $this->$method_name();
            }

            $current_value = json_decode($this->value,true);
            $default_value = $this->$setting_type;
            $replaceable_keys = array("monitoring_positions");
            if(!strlen($array_action->index_number_in_list($replaceable_keys,$setting_type))){
                $this->value = json_encode(array_merge($default_value,$current_value));
            }

        }

        $sql = "where type=:type and type_option=:type_option and user_id=:user_id and device=:device";
        return $this->assistant->crud->modifier("settings",$sql,array(
            'updates' => array(
                "value" => $this->value,
                "time" => $this->assistant->time->current_time_stamp(),
            ),
            "condition_data" => array(
                ":type" => $this->type,
                ":type_option" => $this->type_option,
                ":user_id" => $this->user_id,
                ":device" => $this->device,

            )
        ));
    }

    public function update_properties($type,$type_option,$user_id,$device){
        $columns = $this->assistant->crud->columns_by_model(new System\Setting\Model\SettingView());
        $sql = "where type = :type  and type_option = :type_option  and user_id = :user_id and device = :device ";
        $data = array(
            ":type" => $type,
            ":type_option" => $type_option,
            ":user_id" => $user_id,
            ":device" => $device
        );

        $result = $this->assistant->crud->retriever("settings",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->type = $type;
            $this->type_option = $type_option;
            $this->user_id = $user_id;
            $this->device = $device;
            $this->time = $this->assistant->time->current_time_stamp();
        }
        return true;

    }

    public function assign(){
        $result = false;
        if ($this->assigned){
            $result = $this->update();
        }
        else{
            $result = $this->create();
        }
        return $result;
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'type'                  => 'required',
//            'value'                 => 'required',
        ];

        $rules = array_merge($rules,$update_rules);


        $validation = $validation_instance->validate($rules);
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){
        $this->type = $_REQUEST['type'] ?? $this->type;
        $this->value = $_REQUEST['value'] ?? $this->value;
        return true;
    }

    public function save_images(){
        $debugger = new Debugger();
        if (!isset($this->ecommerce_seo)){
            if ($this->type == "software_favicon"  or $this->type == "software_logo"  or $this->type == "software_login_banner" or $this->type == "software_share_image" ) {
                $file_instance = new FileAction();
                $before_file = $_REQUEST['before_file'] ?? '';
                //upload  image
                $upload__image = $file_instance->image_uploader("image",$this->type);
                if ($upload__image->status){
                    $upload_data = $upload__image->data;
                    $this->value = $upload_data['file_path'];
                }
                else{
                    $this->value = $before_file;
                }
                $this->file = $this->value;

            }
            elseif ($this->type == "software_payment_transaction_logo" ) {
                $file_instance = new FileAction();
                $before_file = $_REQUEST['before_file'] ?? '';
                //upload  image
                $upload__image = $file_instance->image_uploader("image",$this->type,"",false);
                if ($upload__image->status){
                    $upload_data = $upload__image->data;
                    $this->value = $upload_data['file_path'];
                }
                else{
                    $this->value = $before_file;
                }
                $this->file = $this->value;

            }

            elseif ($this->type == "software_pos_print_view") {
                $file_instance = new FileAction();
                $before_file = $_REQUEST['before_file'] ?? '';


                //upload  image
                $upload__image = $file_instance->image_uploader("image",$this->type,'',false);
                if ($upload__image->status){
                    $upload_data = $upload__image->data;
                    $this->file = $upload_data['file_path'];
                }
                else{
                    $this->file = $before_file;
                }

                $decode_value = json_decode($this->value,true);
                $decode_value['image'] = $this->file;
                $this->value = json_encode($decode_value);
                $this->file = '';

            }

        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }
    public function update_from_request($by_user=false){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation(array(
                "password" => "min:8"
            ));
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে type field আছে
            // Default value দিয়ে দিলাম
            $user_id = "";
            $device = "";
            $type_option = "";
            if ($by_user){
                $user_id = $this->assistant->client->logged_user_id();
                $device = $this->assistant->client->logged_user_device();
                $type_option = 'controller';
            }

            $this->update_properties($_REQUEST['type'] ?? $this->type,$type_option,$user_id,$device);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assign();

                if ($this->file){
                    $debugger_instance->add_property("file",$this->file);
                }

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message('updated');
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }


    public function stock_additional_filed_switch($item_additional_fields_setting_data,$stock_type_data){
        $result = false;
        foreach ($stock_type_data as $item){
            if (($item_additional_fields_setting_data[$item['additional_field_key']]['active'] ?? '')){
                $result = true;
                break;
            }
        }
        return $result;
    }

    public function is_manufacture_switch_on(){
        $result = 0;
        foreach (($this->required_documents['manufacture'] ?? array()) as $key => $value){
            if ($value){
                $result = 1;
                break;
            }

        }
        return $result;
    }

    public function is_all_additional_stock_active(){
        $result = 0;
        $stock_type_data = (new ItemStockType())->types;
        $total_active = 0;
        foreach ($stock_type_data as $stock_type){
            if (($this->item_additional_fields[$stock_type['additional_field_key']]['active'] ?? '')){
                $total_active++;
            }
        }
        if ($total_active == count($stock_type_data)){
            $result = 1;
        }

        return $result;
    }


    public function set_manufacture_item_additional_field(){
        if ($this->is_manufacture_switch_on()){
            if (!isset($this->item_additional_fields['inventory_type'])){
                $this->item_additional_fields['inventory_type'] = array(
                    "active" => 1,
                    "required" => 0,
                    "unique" => 0,
                    "selectize_view" => 0,
                    "document_view" => 0,
                );
            }

        }
        else{
            $this->item_additional_fields['inventory_type'] = array(
                "active" => 0,
                "required" => 0,
                "unique" => 0,
                "selectize_view" => 0,
                "document_view" => 0,
            );
        }
        return true;
    }

    public function enrol_system_accessible_menu_requirement(){
        $debugger = new Debugger();
        $menu_instance = new Menu($this->assistant->crud->connection,false);
        $estimate_access_menus = $menu_instance->estimated_access_menus("admin");
        $debugger->data['estimate_access_menus'] = $estimate_access_menus;
        $debugger->data['access_menus'] = (new SystemAccessibleMenu($this->assistant->crud->connection))->get_system_accessible_menus($this->user_id,"access_menu","admin");
        $debugger->status = 1;
        return $debugger;
    }

}