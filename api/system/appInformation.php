<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

if ($_SERVER["REQUEST_METHOD"] == "POST"){


}
elseif ($_SERVER["REQUEST_METHOD"] == "GET"){
    $info = array(
        "name" => "",
        "email" => "",
        "mobile" => "",
        "logo" => "",
        "total_user" => "",
        "monthly_gross_profit" => "",
    );

    $setting_instance = new Setting();
    $setting_instance->update_property();
    $info['name'] = $setting_instance->company_name;
    $info['email'] = $setting_instance->email;
    $info['logo'] = $setting_instance->logo;
    $info['total_user'] = (new Route($setting_instance->assistant->crud->connection))->total_user();


    $current_date = date("Y-m-d");

    $_REQUEST['start_date'] = $setting_instance->assistant->time->first_date_of_date($current_date);
    $_REQUEST['end_date'] = $setting_instance->assistant->time->last_date_of_date($current_date);
    $_REQUEST['branch_id'] = array('all');

    $ending_balance_instance = new AccountsEndingBalance($setting_instance->assistant->crud->connection);
    $first_date = $ending_balance_instance->get_first_entry_date();
    $last_date = $ending_balance_instance->get_last_entry_date();

    if ($_REQUEST['start_date'] < $first_date){
        $_REQUEST['start_date'] = $first_date;
    }
    if ($_REQUEST['end_date'] > $last_date){
        $_REQUEST['end_date'] = $last_date;
    }

    $report_data = (new ProfitLossReport($setting_instance->assistant->crud->connection))->get_report();
    if ($report_data->status){
        $info['monthly_gross_profit'] = $report_data->data['gross_profit'];
    }


    $response->data = $info;
    $response->status = 1;


}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
