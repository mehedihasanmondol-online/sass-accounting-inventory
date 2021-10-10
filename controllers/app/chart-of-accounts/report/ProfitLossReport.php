<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/10/2021
 * Time: 11:17 AM
 */

class ProfitLossReport
{
    public $model;
    public $assistant;
    public $start_date = "";
    public $end_date = "";
    public $account_ids = array();
    public $branch_ids = array();
    public $transaction_method = '';
    public $settings;


    public function __construct($connection = null)
    {

        $this->model = new App\Branch\Model\Branch();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
    }
    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ];
        $rules = array_merge($rules,$update_rules);

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){

        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->transaction_method = $_REQUEST['transaction_method'] ?? $this->transaction_method;
        $this->branch_ids = $_REQUEST['branch_id'] ?? $this->branch_ids;

        if ($this->branch_ids == 'all'){
            $this->branch_ids = array();
        }
        elseif (!$this->branch_ids){
            $this->branch_ids = array($this->assistant->client->logged_branch_id());
        }

        if (gettype($this->account_ids) != 'array'){
            $this->account_ids = $this->account_ids ? array($this->account_ids) : $this->account_ids;
        }


        if (gettype($this->branch_ids) != 'array'){
            $this->branch_ids = $this->branch_ids ? array($this->branch_ids) : $this->branch_ids;
        }

        if (!$this->transaction_method){
            $this->transaction_method = "accural";
        }


        return true;
    }

    public function amount_collector($items){
        $amount = 0;
        foreach ($items as $item){
            $amount += $item['amount'];
        }

        return $amount;
    }

    public function get_report(){
        $debugger = new Debugger();
        try{

            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger->merge_issues_from_other($validation_result);
                return $debugger;
            }

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            $array_instance = new ArrayAction();

            $document_type_instance = new DocumentType();
            $document_types = $document_type_instance->document_types;
            $document_type_options = array();
            foreach ($document_types as $document_type){
                $document_type_options = array_merge($document_type_options,$document_type['options']);
            }

            $account_ids_by_heads = array();

            $accounts_mask_instance = new AccountsMask($this->assistant->crud->connection);
            $get_mask_list = $accounts_mask_instance->get_accounts_mask_list($this->settings->business_type_id);
            $cost_of_goods_sold_account = $accounts_mask_instance->get_mask_account_id("cost_of_goods_sold",$get_mask_list);
            $operating_expense_account = $accounts_mask_instance->get_mask_account_id("operating_expense",$get_mask_list);

            $account_types_data = (new AccountHead($this->assistant->crud->connection))->accounts_types_data($this->settings->business_type_id);

            foreach ($account_types_data as $account){
                if ($account['secondary_account_id'] == $operating_expense_account ){
                    $this->account_ids[] = $account['id'];
                    $account_ids_by_heads['operating_expense'][] = $account['id'];
                }

                if ($account['secondary_account_id'] == $cost_of_goods_sold_account ){
                    $this->account_ids[] = $account['id'];
                    $account_ids_by_heads['cost_of_goods_sold'][] = $account['id'];
                }

                if (strtolower($account['grand_parent_name']) == "income"){
                    $this->account_ids[] = $account['id'];
                    $account_ids_by_heads['income'][] = $account['id'];
                }


            }



            $ending_balance_instance = new AccountsEndingBalance($this->assistant->crud->connection);
            $end_date_ending_balances = $ending_balance_instance->get_ending_balances($this->account_ids,$this->branch_ids,array(''),$this->transaction_method,$this->end_date);
            $start_date_ending_balances = $ending_balance_instance->get_ending_balances($this->account_ids,$this->branch_ids,array(''),$this->transaction_method,
                $this->start_date == $this->end_date ? $this->assistant->time->next_time(-1,0,0,"Y-m-d",$this->start_date." 00:00:00") : $this->start_date);


            $summery_data = array(
                "income" => 0,
                "operating_expense" => 0,
                "cost_of_goods_sold" => 0,
            );
            $details_data = array(
                "income" => array(),
                "cost_of_goods_sold" => array(),
                "operating_expense" => array(),
            );

            foreach ($account_ids_by_heads as $head => $ids){
                $head_total = 0;
                foreach ($ids as $account_id){
                    $account_info = $array_instance->query_in_array($account_types_data,array(
                        "id" => $account_id
                    ));

                    $filter_last_data = $array_instance->query_in_array($end_date_ending_balances,array(
                        "account_id" => $account_id
                    ));

                    $last_amount = $filter_last_data['amount'] ?? 0;

                    $filter_start_data = $array_instance->query_in_array($start_date_ending_balances,array(
                        "account_id" => $account_id
                    ));
                    $start_amount = $filter_start_data['amount'] ?? 0;
                    $account_total = $last_amount - $start_amount;
                    $head_total += $account_total;
                    if ($account_total){
                        $details_data[$head][] = array(
                            "id" => $account_id,
                            "amount" => $account_total,
                            "name" => $account_info['name']
                        );
                    }

                }
                $summery_data[$head] = $head_total;
            }

            $debugger->add_property('summery_data',$summery_data);
            $details_data['cogs'] = $details_data['cost_of_goods_sold'];
            $debugger->add_property('details',$details_data);

            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00"));
            $debugger->add_property('start_date',$this->start_date);
            $debugger->add_property('end_date',$this->end_date);
            $debugger->add_property('report_type',$this->transaction_method);
            $debugger->add_property('branch_id',$_REQUEST['branch_id']);

            ///equation of gross profit (total income - cogs)
            $total_income = $summery_data['income'];
            $total_cogs = $summery_data['cost_of_goods_sold'];
            $total_operating_expense = $summery_data['operating_expense'];
            $gross_profit = $total_income - $total_cogs;
            ///equation of loss profit (total income - cogs - operating expense)
            $net_profit = $total_income - $total_cogs - $total_operating_expense;
            /// percent of gross profit
            $gross_profit_percent = "0%";

            if ($this->assistant->number->is_divisional($gross_profit,$total_income)){
                $gross_profit_percent = ($gross_profit / $total_income) * 100;
                $gross_profit_percent = $this->assistant->number->amount($gross_profit_percent);
                $gross_profit_percent .= "%";
            }
            /// percent of net profit
            $net_profit_percent = "0%";

            if ($this->assistant->number->is_divisional($net_profit,$total_income)){
                $net_profit_percent = ($net_profit / $total_income) * 100;
                $net_profit_percent = $this->assistant->number->amount($net_profit_percent);
                $net_profit_percent .= "%";
            }

            $debugger->data = array(
                "total_income" => $this->assistant->number->amount($total_income),
                "total_cogs" => $this->assistant->number->amount($total_cogs),
                "total_operating_expense" => $this->assistant->number->amount($total_operating_expense),
                "net_profit" => $this->assistant->number->amount($net_profit),
                "gross_profit" => $this->assistant->number->amount($gross_profit),
                "net_profit_percent" => $net_profit_percent,
                "gross_profit_percent" => $gross_profit_percent,
            );

            $debugger->status = 1;


        }catch (Exception $exception){
            $debugger->add_message($exception->getMessage());
        }


        return $debugger;
    }
}