<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant();
$limit = 500;

$last_sl = 0;
$ending_balance_instance = new AccountsEndingBalance($assistant->crud->connection);
$debugger = new Debugger();
$continue = 1;
$search_date = $assistant->time->next_time(-1,0,0,"Y-m-d");
$current_time = $assistant->time->current_time_stamp();
$setting_instance = new Setting($assistant->crud->connection);
$construction_value = array(
    "date" => $assistant->time->next_time(20,0,0,"Y-m-d"),
    "time" => "20:00",
    "active" => 1,
);

$construction_type = 'software_construction_mode';

$setting_instance->update_properties($construction_type,'','','');

$setting_instance->type = $construction_type;
$setting_instance->value = json_encode($construction_value);

$setting_instance->assign();

while (true){
    new MysqlTransaction(function ($transaction) use(&$debugger,&$last_sl,$limit,&$continue,$assistant,$ending_balance_instance,$search_date,$current_time){

        $offset = $last_sl;

        $sql = " limit $offset,$limit";
        $columns = $assistant->crud->columns_by_model(new App\AccountsLastUpdate\Model\AccountsLastUpdateListView());
        $items = $assistant->crud->retriever("accounts_last_updates", $columns, $sql, array(

        ), true);

        if (!$items){
            $continue = 0;
        }
        else{
            $last_sl += $limit;
        }


        foreach ($items as $item){

            $transaction_methods = array("accural","cash_equivalent","cash");

            foreach ($transaction_methods as $method){
                $ending_balance_instance->update_properties($item['branch_id'],$item['source_id'],$item['account_id'],$method,$search_date);

                $ending_balance_instance->account_id = $item['account_id'];
                $ending_balance_instance->branch_id = $item['branch_id'];
                $ending_balance_instance->source_id = $item['source_id'];
                $ending_balance_instance->time = $search_date." 00:00:01";
                $ending_balance_instance->transaction_method = $method;
                $ending_balance_instance->amount = $assistant->number->amount($item[$method.'_balance']);
                $ending_balance_instance->total_credit = $assistant->number->amount($item['total_'.$method.'_balance_credit']);
                $ending_balance_instance->total_debit = $assistant->number->amount($item['total_'.$method.'_balance_debit']);

                $ending_balance_instance->assign();
            }
        }
        $transaction->status = 1;

    },function ($transaction) use (&$debugger){ /// on error call back
        $debugger->add_error($transaction->error);
    },$assistant->crud->connection);

    if ($debugger->issue_found()){
        $continue = 0;
    }

    if (!$continue){
        break;
    }

}

$debugger->add_property('limit',$limit);
$debugger->add_property('last_sl',$last_sl);
$debugger->add_property('current_date',$current_time);
$debugger->add_property('search_date',$search_date);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = 'ending_balance_update';
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();

if ($debugger->status){
    $construction_value['active'] = 0;
    $setting_instance->value = json_encode($construction_value);
    $setting_instance->assign();

}
if ($debugger->status){
    echo "Ending balance update done";
}
?>
