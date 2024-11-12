<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 1:55 PM
 */

class TableDataDecoder
{
    public $number_params = array();
    public $json_params = array();
    public function __construct()
    {
        $this->number_params = array(
            "https",
            "ecommerce",
            "recurring_service",
            "service_notification",
            "due_notification",
            "multiple_branch",
            "pos",
            "engagement",
            "ecommerce_default_price_plan",
            "doctor_and_patient",
            "app_active_status",
            "distribution",
            "store_locator_scan_range",
            "sms_expiration_minute",
            "user_location_activity",
            "app_balance_view",
            "ecommerce_assurance_switch",
            "item_warranty",
            "sale_sticker_print",
            "item_set",
            "invoice_faster_mode",
            "delivery_api",
            "delivery_realtime_tracking",
            "party_statement_report",
            "purchase_stock_reconciliation",
            "item_price_field",
            "purchase_tracking_report",
            "ecommerce_order_login_restriction",
            "dashboard_only_logged_branch",
            "cold_storage_report",
            "drop_shipping",
            "shipment",
            "sms_gateway",
            "blog",
            "payroll",
            "document_action_reminder",
            "manufacture_workflow",
            "payroll_break_time",
        );
        $this->json_params = array(
            "document_terms_and_condition",
            "footer_mark",
            "payroll_extra_benefit",
            "recaptcha",
            "construction_mode",
            "item_additional_fields",
            "customer_bulk_message_templates",
            "customer_bulk_promotion_switches",
            "ecommerce_call_to_action",
            "ecommerce_price_info",
            "ecommerce_thread",
            "branch_types",
            "referral_bonus",
            "sms",
            "invoice_optional_inputs",
            "required_documents",
            "document_authorization",
            "pos_print_width",
            "ecommerce_seo",
            "ecommerce_socials",
            "pos_print_notes",
            "pos_print_logo",
            "pos_print",
            "pos_print_view",
            "offline",
            "balance_sheet_template",
            "cash_flow_template",
            "store_account_template",
            "ecommerce_logo",
            "ecommerce_contact",
            "ecommerce_copyright_section",
            "service",
            "store_locator",
            "ecommerce_assurance",
            "dbid",
            "auto_stock_import",
            "monitoring_positions",
            "dashboard_sections",
            "payroll_message_switches",
            "payroll_message_templates",
            "payroll_message_subjects",
            "stock_requisition_authorizers",
        );

    }

    function settings_merge($new_db_settings_result,$default_settings=array(),$user_settings=false){
        $array_action = new ArrayAction();
        $software_info = $default_settings;

        foreach ($default_settings as $key => $value){
            $filter_keys = array(
                "type" => !$user_settings ? "software_".$key : $key
            );
            $filter = $array_action->filter_in_array($new_db_settings_result,$filter_keys,false);
            if($filter){
                if(strlen($array_action->index_number_in_list($this->number_params,$key))){
                    $software_info[$key] = floatval($filter['value']);
                }
                elseif(strlen($array_action->index_number_in_list($this->json_params,$key))){
                    $software_info[$key] = $array_action->array_merge_recursive_ex($value,json_decode($filter['value'],true));
                }
                else{
                    $software_info[$key] = $filter['value'];
                }

            }

        }

        return $software_info;
    }
}