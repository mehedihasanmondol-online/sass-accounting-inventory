<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/11/2021
 * Time: 10:18 AM
 */

class TrialBalanceReport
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
//            'start_date' => 'required|date',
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

            $primary_accounts = (new PrimaryAccount($this->assistant->crud->connection))->get_primary_accounts($this->settings->business_type_id)->data;
            $secondary_accounts = (new SecondaryAccount($this->assistant->crud->connection))->get_simple_secondary_accounts($this->settings->business_type_id);
            $account_heads = (new AccountHead($this->assistant->crud->connection))->get_simple_account_heads($this->settings->business_type_id);

            foreach ($account_heads as $account){
                $this->account_ids[] = $account['id'];
            }

            $ending_balance_instance = new AccountsEndingBalance($this->assistant->crud->connection);
            $end_date_ending_balances = $ending_balance_instance->get_ending_balances($this->account_ids,$this->branch_ids,array(''),$this->transaction_method,$this->end_date);
            $start_date_ending_balances = $ending_balance_instance->get_ending_balances($this->account_ids,$this->branch_ids,array(''),$this->transaction_method,
                $this->start_date == $this->end_date ? $this->assistant->time->next_time(-1,0,0,"Y-m-d",$this->start_date." 00:00:00") : $this->start_date);

            $total_debit = 0;
            $total_credit = 0;
            foreach ($primary_accounts as $p_index => $primary_account){
                $total_primary_debit = 0;
                $total_primary_credit = 0;

                foreach ($array_instance->query_in_array($secondary_accounts,array("primary_account_id" => $primary_account['id']),true) as $s_index => $secondary_account){

                    foreach ($array_instance->query_in_array($account_heads,array("secondary_account_id" => $secondary_account['id']),true) as $account){

                        $filter_last_data = $array_instance->query_in_array($end_date_ending_balances,array(
                            "account_id" => $account['id']
                        ));

                        $last_total_debit = $filter_last_data['total_debit'] ?? 0;
                        $last_total_credit = $filter_last_data['total_credit'] ?? 0;

                        $filter_start_data = $array_instance->query_in_array($start_date_ending_balances,array(
                            "account_id" => $account['id']
                        ));
                        $start_total_debit = $filter_start_data['total_debit'] ?? 0;
                        $start_total_credit = $filter_start_data['total_credit'] ?? 0;
                        
                        $account_total_debit = $last_total_debit - $start_total_debit;
                        $account_total_credit = $last_total_credit - $start_total_credit;

                        $total_primary_debit += $account_total_debit;
                        $total_primary_credit += $account_total_credit;

                        $total_debit += $account_total_debit;
                        $total_credit += $account_total_credit;

                        if ($account_total_debit or $account_total_credit){
                            $account['debit'] = $account_total_debit;
                            $account['credit'] = $account_total_credit;

                            $primary_accounts[$p_index]['items'][] = $account;

                        }
                    }
                }
                $primary_accounts[$p_index]['total_debit'] = $total_primary_debit;
                $primary_accounts[$p_index]['total_credit'] = $total_primary_credit;
            }
            $debugger->add_property('total_debit',$total_debit);
            $debugger->add_property('total_credit',$total_credit);


            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00"));
            $debugger->add_property('start_date',$this->start_date);
            $debugger->add_property('end_date',$this->end_date);
            $debugger->add_property('report_type',$this->transaction_method);
            $debugger->add_property('branch_id',$_REQUEST['branch_id']);

            $debugger->data = $primary_accounts;

            $debugger->status = 1;


        }catch (Exception $exception){
            $debugger->add_message($exception->getMessage());
        }


        return $debugger;
    }
}