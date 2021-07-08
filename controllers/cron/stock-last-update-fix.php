<?php
/**
    php stock-last-update-fix.php branch_id=011000000000100000000010000000002000000000000000000000000000000000 server_address=127.0.0.1
                ^
                |
            cron file path


**/
set_time_limit(0);
$branch_id = "";
$server_address = "127.0.0.1";
if (isset($argv)){
    parse_str($argv[1],$params);
    $branch_id=$params['branch_id'];

    parse_str($argv[2],$server_address);
    $server_address=$server_address['server_address'];
    define("SERVER_ADDR",$server_address);
}

$software_title = "";
$software_favicon = "";
require_once(dirname(__FILE__) . '/../../define.php');
require_once(project_root."controllers/packages/vendor/autoload.php");
$info = $retriever;



//die();
if ($branch_id) {
    $start_time = $info->common->custom_time();
    $limit = 3000;

    $serial_assign = 0;
    $last_sl = 0;

    $last_serial_query = $info->common->retriever("analytics_last_updates", "*", "where branch_id = :branch_id", array(
        ":branch_id" => $branch_id
    ));

    if ($last_serial_query) {
        $last_sl = $last_serial_query['sl'];
        $serial_assign = 1;
    }

    $offset = $last_sl;
    $sql = "left join branch_items on branch_items.item_id = items.item_id 
    left join map_sources on map_sources.dependency = branch_items.branch_item_id 
    left join tags on tags.id = items.brand 
    where items.active != :delete and branch_items.branch_id = :branch_id and 
    map_sources.advance_type = :advance_type and source_type = :source_type limit $offset,$limit";
    $columns = "items.item_id,items.name,map_sources.id as account_id,branch_items.stock,tags.tag as brand_name,branch_items.branch_item_id";
    $items = $info->common->retriever("items", $columns, $sql, array(
        ":delete" => 2,
        ":advance_type" => "branch_item",
        ":source_type" => "account",
        ":branch_id" => $branch_id
    ), true);

    if (!$items) {
        echo "Finish \n";
    }

    foreach ($items as $index => $item) {
        $item_id = $item['item_id'];
        $account_id = $item['account_id'];
        $stock = $item['stock'];
        $_REQUEST['accounts_type'] = "all";
        $_REQUEST['report_type'] = "accural_paid_unpaid";
        $_REQUEST['user_id'] = "all";
        $_REQUEST['start_date'] = "2020-01-01";
        $_REQUEST['end_date'] = date("Y-m-d");
        $_REQUEST['item_id'] = $item_id;
        $_REQUEST['branch_id'] = $branch_id;
        $_REQUEST['last_update_resolver_data'] = true;
        $_REQUEST['resolve_account_ids'] = array($account_id);
        $stock_last_balance = $info->transactions_report("stock");
        $report_data = $stock_last_balance['report_data'];


        $new_ending_model = array(
            ":source_id" => "",
            ":account_id" => $account_id,
            ":amount" => 0,
            ":time" => $info->common->custom_time(),
            ":branch_id" => $branch_id,
            ":method" => "accural_paid_unpaid",
            ":document_source_wise_total" => "",
            ":total_debit" => 0,
            ":total_credit" => 0,

        );
        $new_stock = array(
            ":branch_id" => $branch_id,
            ":branch_item_id" => $item['branch_item_id'],
            ":amount" => 0
        );
        $new_ending_entries = array();

        $filter = $info->common->filter_in_array($report_data, array(
            "account_id" => $account_id
        ), false);

        $dates = array();
        if ($filter) {
            $new_stock[':amount'] = $filter['ending_balance'];
            $rows = $filter['rows'];
            array_multisort(array_column($rows, 'timestamp'), SORT_DESC, $rows);
            foreach ($rows as $row){
                $line_date = $info->common->text_date_time("Y-m-d",$row['timestamp']);
                if (!isset($dates[$line_date])){
                    $dates[$line_date] = true;
                    $new_ending_entries[] = array_merge($new_ending_model,array(
                        ":amount" => $row['line_balance'],
                        ":total_debit" => $row['total_debit'],
                        ":total_credit" => $row['total_credit'],
                        ":time" => $line_date." ".date("H:i:s"),
                    ));
                }
            }
        }
        if (!$new_ending_entries){
            $new_ending_entries[] = $new_ending_model;
        }
        array_multisort(array_column($new_ending_entries, ':time'), SORT_ASC, $new_ending_entries);

        // save all new entries
        $columns = "source_id,account_id,amount,time,branch_id,method,document_source_wise_total,total_debit,total_credit";
        $values = ":source_id,:account_id,:amount,:time,:branch_id,:method,:document_source_wise_total,:total_debit,:total_credit";
        $save = $info->common->creator("generated_accounts_ending_balances",$columns,$values,$new_ending_entries,true);

        $columns = "branch_id,branch_item_id,amount";
        $values = ":branch_id,:branch_item_id,:amount";
        $save = $info->common->creator("generated_stocks",$columns,$values,$new_stock);


        if ($serial_assign) {
            $serial_update = $info->common->modifier("analytics_last_updates", "sl = :sl where branch_id = :branch_id", array(
                ":sl" => $last_sl + 1,
                ":branch_id" => $branch_id
            ));
        } else {
            $serial_insert = $info->common->creator("analytics_last_updates", "sl,branch_id", ":sl,:branch_id", array(
                ":sl" => $last_sl + 1,
                ":branch_id" => $branch_id
            ));
            $serial_assign = 1;
        }

        $last_sl += 1;

    }

    echo "Time of process: " . $info->common->date_difference($start_time, $info->common->custom_time()) . "\n";


}
?>
