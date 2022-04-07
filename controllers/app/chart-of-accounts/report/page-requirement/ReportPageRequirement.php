<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/7/2022
 * Time: 6:45 AM
 */

class ReportPageRequirement
{
    public $assistant;


    public $requirements = array(
        "sales_tax" => array()
    );

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->set_sales_tax_requirement();

    }

    public function set_sales_tax_requirement(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();

        $accounts_mask_instance = new AccountsMask($this->assistant->crud->connection);
        $get_mask_list = $accounts_mask_instance->get_accounts_mask_list($setting_instance->business_type_id);
        $account_id = $accounts_mask_instance->get_mask_account_id("sales_tax",$get_mask_list);
        $branch_id = "all";
        $user_id = "all";
        $transaction_type = "accural";
        $start_date = date("Y-m-d");
        $end_date = $start_date;

        $this->requirements['sales_tax'] = (new PageRequirementModel($transaction_type,$user_id,$start_date,$end_date,$account_id,$branch_id))->get_data();
    }

    public function get_report_requirement($page_label){
        return $this->requirements[$page_label] ?? (new PageRequirementModel("","","","","",""))->get_data();
    }

}