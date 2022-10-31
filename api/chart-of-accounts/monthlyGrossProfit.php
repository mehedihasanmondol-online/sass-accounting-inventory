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
    $assistant = new CommonAssistant();
    $response->data = 0;
    $info = array(
        "name" => "",
        "email" => "",
        "mobile" => "",
        "logo" => "",
        "total_user" => "",
        "monthly_gross_profit" => "",
    );

    $current_date = date("Y-m-d");
    $current_day = $assistant->time->text_date_time($current_date." 00:00:00","d");
    $current_month = $assistant->time->text_date_time($current_date." 00:00:00","m");
    if ($current_day > 10){
        if ($current_month == 1){
            $current_month = 13;
        }
        $current_date = date("Y-".($current_month - 1)."-01");
    }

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
        $response->data = $report_data->data['gross_profit'];
    }

    $response->status = 1;


}
else{
    $response->add_error('Unknown request method');
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
