<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 6:14 PM
 */

class AccountsEndingBalance
{
    public $model;
    public $assistant;

    use \App\AccountsEndingBalance\Model\AccountsEndingBalanceTrait;

    public $assigned = 0;
    public function __construct($connection=null)
    {
        $this->model = new App\AccountsEndingBalance\Model\AccountsEndingBalance();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($branch_id,$source_id,$account_id,$date,$advance_source_id){

        $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceView());
        $sql = "
        where accounts_ending_balances.branch_id = :branch_id and accounts_ending_balances.source_id = :source_id and accounts_ending_balances.advance_source_id = :advance_source_id and 
        accounts_ending_balances.account_id = :account_id and  
        date(accounts_ending_balances.time) = :date ";
        $result = $this->assistant->crud->retriever("accounts_ending_balances",$columns,$sql,array(
            ":branch_id" => $branch_id,
            ":source_id" => $source_id,
            ":advance_source_id" => $advance_source_id,
            ":account_id" => $account_id,
            ":date" => $date,
        ));


        foreach ($result as $key => $value){
            $this->$key = $value;
        }


        if ($result){
            $this->assigned = 1;

        }
        else{
            $this->assigned = 0;
            $this->branch_id = $branch_id;
            $this->source_id = $source_id;
            $this->account_id = $account_id;
            $this->advance_source_id = $advance_source_id;

            $this->accural_balance = 0;
            $this->cash_balance = 0;
            $this->cash_equivalent_balance = 0;
            $this->total_accural_balance_credit = 0;
            $this->total_accural_balance_debit = 0;
            $this->total_cash_equivalent_balance_credit = 0;
            $this->total_cash_equivalent_balance_debit = 0;
            $this->total_cash_balance_credit = 0;
            $this->total_cash_balance_debit = 0;

        }


        return true;
    }
    public function get_first_entry_date(){
        $result = $this->assistant->crud->retriever("accounts_ending_balances","date(time) as date","limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $result = $this->assistant->crud->retriever("accounts_ending_balances","date(time) as date","order by time desc limit 1");
        return $result['date'] ?? date("Y-m-d");
    }

//    public function get_ending_balances($account_ids,$branch_ids,$source_ids,$transaction_method,$date,$advance_source_ids=array()){
//        $columns = "*";
//        if ($transaction_method == 'accural'){
//            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceAccuralReportView());
//        }
//        elseif ($transaction_method == 'cash'){
//            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceCashReportView());
//        }
//        elseif ($transaction_method == 'cash_equivalent'){
//            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceCashEquivalentReportView());
//        }
//
//
//        $sql = "
//
//            where accounts_ending_balances.id > :initial
//            ";
//        $sql_data = array(
//            ":initial" => 0,
//        );
//
//        if (!$advance_source_ids){
//            $advance_source_ids[] = "";
//        }
//        if (!$branch_ids){
//            $branch_ids[] = "";
//        }
//        if (!$source_ids){
//            $source_ids[] = "";
//        }
//
//
//        if ($account_ids){
//            $join_account_ids = $this->assistant->crud->sql_in_maker($account_ids);
//            $sql .= " and accounts_ending_balances.account_id in ($join_account_ids) ";
//        }
//
//
//        if ($branch_ids){
//            $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
//            $sql .= " and accounts_ending_balances.branch_id in ($join_branch_ids) ";
//        }
//
//        if ($source_ids){
//            $join_source_ids = $this->assistant->crud->sql_in_maker($source_ids);
//            $sql .= " and accounts_ending_balances.source_id in ($join_source_ids) ";
//        }
//
//
//        if ($advance_source_ids){
//            $join_advance_source_ids = $this->assistant->crud->sql_in_maker($advance_source_ids);
//            $sql .= " and accounts_ending_balances.advance_source_id in ($join_advance_source_ids) ";
//        }
//
//        if ($date){
//            $sql .= ' and DATE(accounts_ending_balances.time) = :date ';
//            $sql_data[':date'] = $date;
//        }
//        else{
//            throw new Exception("Date empty");
//        }
//
//
//        $last_ending_balances = $this->assistant->crud->retriever("accounts_ending_balances",$columns,$sql,$sql_data,true);
//
//        return $last_ending_balances;
//    }

    public function get_ending_balances($account_ids,$branch_ids,$source_ids,$transaction_method,$date,$advance_source_ids=array()){

        return $this->v3_get_ending_balances($account_ids,$branch_ids,$source_ids,$transaction_method,$date,$advance_source_ids);
    }

    public function v2_get_ending_balances($account_ids,$branch_ids,$source_ids,$transaction_method,$date,$advance_source_ids=array()){

        $columns = "*";
        if ($transaction_method == 'accural'){
            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceAccuralReportView());
        }
        elseif ($transaction_method == 'cash'){
            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceCashReportView());
        }
        elseif ($transaction_method == 'cash_equivalent'){
            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceCashEquivalentReportView());
        }



        if (!$advance_source_ids){
            $advance_source_ids[] = "";
        }
        if (!$branch_ids){
            $branch_ids[] = "";
        }
        if (!$source_ids){
            $source_ids[] = "";
        }


        if ($date){
        }
        else{
            throw new Exception("Date empty");
        }

        $additional_sql_array = array();


        foreach ($account_ids as $account_id){
            foreach ($branch_ids as $branch_id){
                foreach ($source_ids as $source_id){
                    foreach ($advance_source_ids as $advance_source_id){
                        $additional_sql_array[] = " id in( select id from (
                        select id from accounts_ending_balances where account_id = '$account_id' and branch_id = '$branch_id' and source_id = '$source_id' and advance_source_id = '$advance_source_id' and DATE(accounts_ending_balances.time) <= '$date'  order by time desc limit 1 
                         ) as ids )";
                    }

                }

            }


        }

        $additional_sql = join(" or ",$additional_sql_array);

        $sql = " where $additional_sql ";
        $data = array(
        );
        if (!$account_ids){
            return array();
        }
        $last_ending_balances = $this->assistant->crud->retriever("accounts_ending_balances",$columns,$sql,$data,true);

        return $last_ending_balances;
    }
    public function v3_get_ending_balances($account_ids,$branch_ids,$source_ids,$transaction_method,$date,$advance_source_ids=array()){
        $columns = "*";
        if ($transaction_method == 'accural'){
            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceAccuralReportView());
        }
        elseif ($transaction_method == 'cash'){
            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceCashReportView());
        }
        elseif ($transaction_method == 'cash_equivalent'){
            $columns = $this->assistant->crud->columns_by_model(new App\AccountsEndingBalance\Model\AccountsEndingBalanceCashEquivalentReportView());
        }


        $sql = "
            
            where sub_table.id > :initial
            ";
        $sql_data = array(
            ":initial" => 0,
        );

        if (!$advance_source_ids){
            $advance_source_ids[] = "";
        }
        if (!$branch_ids){
            $branch_ids[] = "";
        }
        if (!$source_ids){
            $source_ids[] = "";
        }


        if ($account_ids){
            $join_account_ids = $this->assistant->crud->sql_in_maker($account_ids);
            $sql .= " and sub_table.account_id in ($join_account_ids) ";
        }


        if ($branch_ids){
            $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
            $sql .= " and sub_table.branch_id in ($join_branch_ids) ";
        }

        if ($source_ids){
            $join_source_ids = $this->assistant->crud->sql_in_maker($source_ids);
            $sql .= " and sub_table.source_id in ($join_source_ids) ";
        }


        if ($advance_source_ids){
            $join_advance_source_ids = $this->assistant->crud->sql_in_maker($advance_source_ids);
            $sql .= " and sub_table.advance_source_id in ($join_advance_source_ids) ";
        }

        if ($date){
            $sql .= ' and DATE(sub_table.time) <= :date ';
            $sql_data[':date'] = $date;
        }
        else{
            throw new Exception("Date empty");
        }

        $sql = " where id in( select max(sub_table.id) as m_id from accounts_ending_balances as sub_table $sql group by sub_table.account_id ) ";


        $last_ending_balances = $this->assistant->crud->retriever("accounts_ending_balances",$columns,$sql,$sql_data,true);

        return $last_ending_balances;
    }

    public function create(){
        //save accounts ending balances
        $this->assistant->crud->creator("accounts_ending_balances",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
        return true;
    }

    public function update(){
        return $this->assistant->crud->modifier("accounts_ending_balances","where id = :id",array(
            "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
            "condition_data" => array(
                ":id" => $this->id
            )
        ));
    }

    public function assign(){
        if ($this->assigned){
            return $this->update();
        }
        else{
            return $this->create();
        }
    }

    public function ending_balance_updater($limit,$search_date){
        $debugger = new Debugger();
        $last_sl = 0;
        $continue = 1;
        $assistant = $this->assistant;
        $ending_balance_instance = $this;
        $just_time = date("H:i:s");

        try{
            while (true){
                new MysqlTransaction(function ($transaction) use(&$debugger,&$last_sl,$limit,&$continue,$assistant,$ending_balance_instance,$search_date,$just_time){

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

                        $ending_balance_instance->update_properties($item['branch_id'],$item['source_id'],$item['account_id'],$search_date,$item['advance_source_id']);

                        $ending_balance_instance->account_id = $item['account_id'];
                        $ending_balance_instance->branch_id = $item['branch_id'];
                        $ending_balance_instance->source_id = $item['source_id'];
                        $ending_balance_instance->advance_source_id = $item['advance_source_id'];
                        if (!$ending_balance_instance->assigned){
                            $ending_balance_instance->time = $search_date." ".$just_time;
                            $ending_balance_instance->cash_balance = $item['cash_balance'];
                            $ending_balance_instance->total_cash_balance_credit = $item['total_cash_balance_credit'];
                            $ending_balance_instance->total_cash_balance_debit= $item['total_cash_balance_debit'];
                            $ending_balance_instance->accural_balance= $item['accural_balance'];
                            $ending_balance_instance->total_accural_balance_credit = $item['total_accural_balance_credit'];
                            $ending_balance_instance->total_accural_balance_debit = $item['total_accural_balance_debit'];
                            $ending_balance_instance->cash_equivalent_balance = $item['cash_equivalent_balance'];
                            $ending_balance_instance->total_cash_equivalent_balance_credit = $item['total_cash_equivalent_balance_credit'];
                            $ending_balance_instance->total_cash_equivalent_balance_debit = $item['total_cash_equivalent_balance_debit'];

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
        }catch (Exception $exception){
            $debugger->add_message($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;

    }

}