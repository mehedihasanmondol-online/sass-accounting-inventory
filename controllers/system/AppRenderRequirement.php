<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 7:28 PM
 */
use System\Setting\Model;

class AppRenderRequirement
{
    public $model;
    public $assistant;

    public $is_main_domain = 1;
    public $is_online_host = 0;
    public $main_domain = "digitcare.click";
    public $site_protocol = "http";
    public $sub_domain = null;
    public $company_balance = 0;
    public $accounts_map = 0;
    public $accounts_category = 0;
    public $sales_taxes_category_id = 0;
    public $id_types = array();
    public $id_type_option = array();
    public $member_id_prefix = array();
    public $referral_token = '';
    public $access_page_components = array();
    public $software_info = array();
    public $user_settings = array();
    public $document_types = array();
    public $cron_types = array();
    public $bank_cash_types = array();
    public $payment_modes = array();
    public $logged_user;
    public $logged_user_id;
    public $logged_customer_id;
    public $activate_worker;
    public $logged_branch_id;
    public $logged_distributor_id;
    public $branches = array();
    public $last_activate_branch;
    public $logged_branch;
    public $status = 0;
    public $document_status_list = array();
    public $profile_tag_types = array();
    public $inventory_types = array();
    public $stock_types = array();
    public $default_branch_names = array();
    public $invoice_balance_expired_soon = 0;
    public $invoice_sms_balance_expired_soon = 0;
    public $bd_geo_code_imported = 0;
    public $monitoring_positions = array();
    public $last_monitoring_position = "";
    public $event_types = array();

    public function __construct($connection=null)
    {
        $this->model = new System\AppRenderRequirement\Model\AppRenderRequirement();
        $this->assistant = new CommonAssistant($connection);

    }

    function get_requirement(){
        return $this->assistant->crud->object_vars_by_model(new System\AppRenderRequirement\Model\AppRenderRequirementPropertyView(),$this);
    }

    function update_properties(){
        $client_instance = new Client();
        $id_generate_instance = new IdInformation();
        $setting_instance = new Setting($this->assistant->crud->connection);
        $document_instance = new DocumentType($this->assistant->crud->connection,true);
        $bank_cash_instance = new BankCash();
        $profile_instance = new Profile($this->assistant->crud->connection);
        $branch_instance = new Branch($this->assistant->crud->connection);
        $last_update_instance = new LastUpdate($this->assistant->crud->connection);


        $this->is_main_domain = $client_instance->is_main_domain();
        $this->is_online_host = (new Server())->is_online_host();
        $this->main_domain = $client_instance->main_domain();
        $this->id_types = $id_generate_instance->id_type();
        $this->id_type_option = $id_generate_instance->id_type_option();
        $this->member_id_prefix = $id_generate_instance->member_id_prefix();
        $this->profile_tag_types = (new ProfileTag($this->assistant->crud->connection))->recommended_tags;
        $this->inventory_types = (new ItemInventoryType($this->assistant->crud->connection))->recommended_tags;
        $this->event_types = (new CalendarEvent())->event_types;

        $this->bd_geo_code_imported = $bd_geo_initiated = (new LastUpdate($this->assistant->crud->connection))->get_value("bd_geo_code","import");
        $this->bd_geo_code_imported = intval($this->bd_geo_code_imported);
        if ((new AppENV())->S_MODE){

            $balance_info = (new WebSiteHandShack())->app_balance()['data'];
            $this->company_balance = $balance_info['invoice_balance'] ?? 0;
            $expire_time = $balance_info['invoice_balance_expire'] ?? $this->assistant->time->current_time_stamp();
            if ($expire_time <= $this->assistant->time->current_time_stamp()){
                $this->company_balance = 0;
            }


            if ($balance_info['invoice_balance_notified'] != date("Y-m-d") and $this->company_balance > 0){
                if ($this->assistant->time->next_time(-2,0,0,"Y-m-d H:i:s",$expire_time) <= $this->assistant->time->current_time_stamp()){
                    $this->invoice_balance_expired_soon = 2; //1 is not skipable
                }
                else if ($this->assistant->time->next_time(-4,0,0,"Y-m-d H:i:s",$expire_time) <= $this->assistant->time->current_time_stamp()){
                    $this->invoice_balance_expired_soon = 1;//1 is skipable
                }
                else if ($this->company_balance < 20){
                    $this->invoice_balance_expired_soon = 2;//1 is not skipable
                }
                else if ($this->company_balance < 40){
                    $this->invoice_balance_expired_soon = 1;//1 is skipable
                }

            }


        }
        else{
            $this->company_balance = 1;
        }

        $this->default_branch_names = $branch_instance->recommended_names;

        $setting_instance->update_property();
        $setting_instance->update_item_additional_fields_property();
        $setting_instance->update_required_document_property();
        $setting_instance->update_pos_property();
        $setting_instance->update_engagement_property();
        $setting_instance->update_sms_expiration_minute_property();
        $setting_instance->update_dashboard_sections_property();
        $setting_instance->set_manufacture_item_additional_field();

        $this->software_info = $setting_instance->get_setting();
        $this->software_info = array_merge(
            $this->software_info,
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\ItemAdditionalFieldsSettingPropertyView(),$setting_instance),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\PosSettingPropertyView(),$setting_instance),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\EngagementSettingPropertyView(),$setting_instance),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\SMSExpirationMinutePropertyView(),$setting_instance),
            $this->assistant->crud->object_vars_by_model(new System\Setting\Model\DocumentSettingPropertyView(),$setting_instance)
        );

        if ($setting_instance->ecommerce){
            $ecommerce_setting_instance = new EcommerceOtherSetting($setting_instance->assistant->crud->connection);
            $ecommerce_setting_instance->update_ecommerce_property();
            $this->software_info = array_merge($this->software_info,$ecommerce_setting_instance->get_ecommerce_setting());

        }

        $this->document_types = $document_instance->document_types;
        $this->bank_cash_types = $bank_cash_instance->bank_cash_types();
        $this->logged_user_id = $client_instance->logged_user_id();
        $this->user_settings = (new SettingsByProfile($this->assistant->crud->connection))->settings_by_controller()->data;


        $this->logged_user = $profile_instance->user_info($this->logged_user_id);

        $last_update_instance->update_properties("activate_branch","",$this->logged_user_id,$this->assistant->client->logged_user_device());

        if ($this->assistant->client->logged_user_type() == 'distributor' or $this->assistant->client->logged_user_type() == 'sale_representative'){
            /// last branch not need for distributor and sale representative
            $this->branches = array($branch_instance->default_branch());
            $last_update_instance->value = "";
        }
        else{
            $this->branches = $branch_instance->all_type_branches()->data;
        }

        if ($last_update_instance->value){
            $this->assistant->client->set_logged_branch($last_update_instance->value);
        }
        else if($this->branches){
            $this->assistant->client->set_logged_branch($this->branches[0]['branch_id']);
        }

        if (!$this->logged_user){
            $this->assistant->client->unset_logged_branch();
        }

        if (($this->assistant->client->logged_user_type() == "customer" or !$this->assistant->client->logged_user_type()) and $setting_instance->ecommerce ){
            $default_branch = (new Branch($this->assistant->crud->connection))->default_branch((new Branch($this->assistant->crud->connection))->ecommerce_branch_name);
            $this->logged_branch_id = $default_branch['branch_id'] ?? '';
            $this->assistant->client->set_logged_branch($this->logged_branch_id);
        }

        $this->logged_branch_id = $this->assistant->client->logged_branch_id();


        if ($this->logged_branch_id){
            $branch_instance->update_properties($this->logged_branch_id);
            $this->logged_branch = $branch_instance->get_branch();
        }

        $this->logged_distributor_id = $this->assistant->client->logged_distributor_id();

        if (!$this->logged_distributor_id and (new IdInformation())->id_type_name($this->logged_user_id) == 'sale_representative'){
            $sr_distributor = new SaleRepresentativeDistributor($this->assistant->crud->connection);
            $sr_distributor->update_properties($this->logged_user_id);
            $this->logged_distributor_id = $sr_distributor->distributor_id;
            $this->assistant->client->set_distributor_id($this->logged_distributor_id);

        }


        $this->last_activate_branch = $this->logged_branch_id;
        $this->document_status_list = (new DocumentStatusDefinition())->get_status_list();
        $cron_instance = new CronReport($this->assistant->crud->connection);
        if ($setting_instance->payroll){
            $cron_instance->generate_shift_time_cron_type();
        }

        $this->cron_types = $cron_instance->cron_types;

        $this->access_page_components = (new PageComponent($this->assistant->crud->connection))->get_components();

        $this->main_domain = $this->assistant->client->main_domain();
        $this->site_protocol = (new Server())->site_protocol();
        $this->stock_types = (new ItemStockType())->types;

        if ($setting_instance->distribution){
            $this->monitoring_positions = (new MonitoringPosition($this->assistant->crud->connection))->positions;
            foreach ($this->monitoring_positions as $key => $value){
                $this->last_monitoring_position = $key;
            }
        }

        return true;
    }

}