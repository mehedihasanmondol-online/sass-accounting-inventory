<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/6/2021
 * Time: 11:19 AM
 */

class TransactionReport
{
    public $model;
    public $assistant;
    public $start_date = "";
    public $end_date = "";
    public $account_ids = array();
    public $source_ids = array();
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
        $this->account_ids = $_REQUEST['accounts_id'] ?? $this->account_ids;
        $this->transaction_method = $_REQUEST['transaction_method'] ?? $this->transaction_method;
        $this->source_ids = $_REQUEST['source_id'] ?? $this->source_ids;
        $this->branch_ids = $_REQUEST['branch_id'] ?? $this->branch_ids;

        if (!$this->account_ids){
            $this->account_ids = 'all';
        }

        if ($this->account_ids == 'all'){
            $this->account_ids = array();
            $accounts_head_instance = new AccountHead($this->assistant->crud->connection);
            $account_types_data = $accounts_head_instance->accounts_types_data($this->settings->business_type_id);
            foreach ($account_types_data as $account){
                $this->account_ids[] = $account['id'];
            }
        }

        if (gettype($this->account_ids) != 'array'){
            $this->account_ids ? array($this->account_ids) : $this->account_ids;
        }

        if (gettype($this->source_ids) != 'array'){
            $this->source_ids ? array($this->source_ids) : $this->source_ids;
        }

        if (gettype($this->branch_ids) != 'array'){
            $this->branch_ids ? array($this->branch_ids) : $this->branch_ids;
        }

        if (!$this->transaction_method){
            $this->transaction_method = "accural";
        }

        if (!$this->branch_ids){
            $this->branch_ids = array($this->assistant->client->logged_branch_id());
        }


        return true;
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

            $get_report_data = (new Accounts($this->assistant->crud->connection))->get_report_accounts($this->account_ids,$this->branch_ids,$this->source_ids,$this->transaction_method,$this->start_date,$this->end_date);


            $ending_balance_date = $this->assistant->time->next_time(-1,0,0,'Y-m-d',$this->start_date." 00:00:00");

            $get_last_ending_balances = (new AccountsEndingBalance($this->assistant->crud->connection))->get_ending_balances($this->account_ids,$this->branch_ids,$this->source_ids ? $this->source_ids : array(''),$this->transaction_method,$ending_balance_date);

            $debugger->add_property('report_data',$get_report_data);
            $debugger->add_property('ending_data',$get_last_ending_balances);

        }catch (Exception $exception){
            $debugger->add_message($exception->getMessage());
        }

        return $debugger;
    }
}