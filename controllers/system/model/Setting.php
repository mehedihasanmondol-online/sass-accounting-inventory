<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 1:27 PM
 */

namespace System\Setting\Model;

trait SettingTrait{
    public $id = "";
    public $type = "";
    public $type_option = "";
    public $value = '';
    public $user_id = "";
    public $device = "";
    public $time = "";
}
class Setting{
    use SettingTrait;
}
class SettingSchema implements \ModelInterface
{
    use SettingTrait;

    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class SettingView
{
    public $type = "settings.type";
    public $value = "settings.value";
    public $time = "settings.time";
    public $user_id = "settings.user_id";
    public $device = "settings.device";

}
class SettingPropertyView{
    public $title = true;
    public $currency = true;
    public $time_zone = true;
    public $time_format = true;
    public $logo = true;
    public $login_banner = true;
    public $favicon = true;
    public $email = true;
    public $phone = true;
    public $company_name = true;
    public $construction_mode  =true;
    public $https = true;
    public $host_manager = true;
    public $multiple_branch = true;
    public $business_type_id = true;
    public $stock_business_type_id = true;
    public $app_active_status = true;
    public $invoice_optional_inputs = true;
    public $doctor_and_patient = true;
    public $distribution = true;
    public $external_storage = true;
    public $service = true;
    public $user_location_activity = true;
    public $ecommerce = true;
    public $footer_mark = true;
    public $item_warranty = true;
    public $item_set = true;
    public $invoice_faster_mode = true;
    public $delivery_api = true;
    public $party_statement_report = true;
    public $delivery_realtime_tracking = true;
    public $purchase_stock_reconciliation = true;
    public $item_price_field = true;
    public $purchase_tracking_report = true;
    public $ecommerce_order_login_restriction = true;
    public $dashboard_only_logged_branch = true;
    public $cold_storage_report = true;
    public $recaptcha = true;
    public $drop_shipping = true;
    public $shipment = true;
    public $blog = true;
    public $payroll = true;
    public $dashboard_sections = true;
    public $document_action_reminder = true;
    public $manufacture_workflow = true;
    public $shipping_address_placeholder = true;
    public $document_terms_and_condition = true;
}

class BranchSettingPropertyView{
    public $branch_types = true;
}
class DashboardSectionsSettingPropertyView{
    public $dashboard_sections = true;
}
class PayrollExtraBenefitSettingPropertyView{
    public $payroll_extra_benefit = true;
}

class PayrollSettingPropertyView{
    public $payroll = true;
    public $payroll_break_time = true;
}

class DocumentSettingPropertyView{
    public $required_documents = true;
}


class PosSettingPropertyView{
    public $pos = true;
}
class PosPrintSettingPropertyView{
    public $pos_print = true;
}
class SMSExpirationMinutePropertyView{
    public $sms_expiration_minute = true;
    public $sms_gateway = true;
}
class PaymentTransactionLogoPropertyView{
    public $payment_transaction_logo = true;
}

class StoreLocatorScanRangeSettingPropertyView{
    public $store_locator_scan_range = true;
}


class EngagementSettingPropertyView{
    public $engagement = true;
}

class InvoiceInputSettingPropertyView{
    public $invoice_optional_inputs = true;
}

class ItemAdditionalFieldsSettingPropertyView{
    public $item_additional_fields = true;
}
class StoreLocatorSettingPropertyView{
    public $store_locator = true;
}
class StockRequisitionPropertyView{
    public $stock_requisition_authorizers = true;
}

class DBIDSettingPropertyView{
    public $dbid = true;
}
class AutoStockImportSettingPropertyView{
    public $auto_stock_import = true;
}


class AppBalanceSettingPropertyView{
    public $app_balance_view = true;
}

class DoctorAndPatientSettingPropertyView{
    public $doctor_and_patient = true;
}

class PosPrintViewSettingPropertyView{
    public $pos_print_view = true;
}
class SaleStickerPrintSettingPropertyView{
    public $sale_sticker_print = true;
}

class MonitoringPositionSettingPropertyView{
    public $monitoring_positions = true;
}

class CustomerBulkMessageTemplateSettingPropertyView{
    public $customer_bulk_message_templates = true;
    public $customer_bulk_promotion_switches = true;
}

class PayrollMessageTemplateSettingPropertyView{
    public $payroll_message_templates = true;
    public $payroll_message_switches = true;
    public $payroll_message_subjects = true;
}

class PurchaseSettingPropertyView{
    public $lc_shipment = true;
}


class EcommercePageSettingPropertyView{
    public $ecommerce_seo = true;
    public $ecommerce_logo = true;
    public $ecommerce_socials = true;
    public $ecommerce_assurance = true;
    public $ecommerce_brand_heading = true;
    public $ecommerce_login_banner = true;
    public $ecommerce_assurance_switch = true;
}



