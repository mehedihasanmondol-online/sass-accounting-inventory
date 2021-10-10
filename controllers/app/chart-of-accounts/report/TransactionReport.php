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

        if ($this->branch_ids == 'all'){
            $this->branch_ids = array();
        }
        elseif (!$this->branch_ids){
            $this->branch_ids = array($this->assistant->client->logged_branch_id());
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
            $this->account_ids = $this->account_ids ? array($this->account_ids) : $this->account_ids;
        }

        if (gettype($this->source_ids) != 'array'){
            $this->source_ids = $this->source_ids ? array($this->source_ids) : $this->source_ids;
        }

        if (gettype($this->branch_ids) != 'array'){
            $this->branch_ids = $this->branch_ids ? array($this->branch_ids) : $this->branch_ids;
        }

        if (!$this->transaction_method){
            $this->transaction_method = "accural";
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
            $document_type_instance = new DocumentType();
            $document_types = $document_type_instance->document_types;
            $document_type_options = array();
            foreach ($document_types as $document_type){
                $document_type_options = array_merge($document_type_options,$document_type['options']);
            }


            $account_heads_by_parent = (new AccountHead($this->assistant->crud->connection))->get_selected_accounts_heads_with_parent_info($this->account_ids);

            $reports_data = (new Accounts($this->assistant->crud->connection))->get_report_accounts($this->account_ids,$this->branch_ids,$this->source_ids,$this->transaction_method,$this->start_date,$this->end_date);


            $ending_balance_date = $this->assistant->time->next_time(-1,0,0,'Y-m-d',$this->start_date." 00:00:00");

            $last_ending_balances = (new AccountsEndingBalance($this->assistant->crud->connection))->get_ending_balances($this->account_ids,$this->branch_ids,$this->source_ids ? $this->source_ids : array(''),$this->transaction_method,$ending_balance_date);


            $array_instance = new ArrayAction();

            $arranged_data = array();


            $assets_names = array("assets","asset");
            $expense_names = array("expenses","expense");

            foreach ($account_heads_by_parent as $account){


                $ending_balance_data = $array_instance->query_in_array($last_ending_balances,array(
                    "account_id" => $account['id']
                ));
                $ending_balance = $ending_balance_data['amount'] ?? 0;
                $ending_balance = $this->assistant->number->amount($ending_balance,2);
                $starting_balance = $ending_balance;

                $account_change = 0;

                $total_debit = 0;
                $total_credit = 0;


                $filter_data = $array_instance->query_in_array($reports_data,array(
                    "account_id" => $account['id']
                ),true);
                array_multisort(array_column($filter_data, 'time'), SORT_ASC, $filter_data);
                foreach ($filter_data as $index => $item){
                    $filter_data[$index]['amount'] = $this->assistant->number->amount($item['amount'],2);
                    $document_type = $array_instance->query_in_array($document_types,array('id' => $item['document_type']));
                    $filter_data[$index]['document_type'] = $document_type['label'] ?? '';

                    $document_type_option = $array_instance->query_in_array($document_type_options,array('id' => $item['document_type_option']));
                    $filter_data[$index]['document_type_option'] = $document_type_option['label'] ?? '';

                    $item['amount'] = $this->assistant->number->amount($item['amount'],2);

                    if (
                        strlen($array_instance->index_number_in_list($assets_names,strtolower($account['grand_parent_name']))) or
                        strlen($array_instance->index_number_in_list($expense_names,strtolower($account['grand_parent_name'])))
                    ){
                        if ($item['transaction_type'] == "debit"){
                            $ending_balance += $item['amount'];
                            $total_debit += $item['amount'];
                            $account_change += $item['amount'];
                        }
                        else{
                            $ending_balance -= $item['amount'];
                            $account_change -= $item['amount'];
                            $total_credit += $item['amount'];
                        }
                    }
                    else{
                        if ($item['transaction_type'] == "credit"){
                            $ending_balance += $item['amount'];
                            $account_change += $item['amount'];
                            $total_credit += $item['amount'];
                        }
                        else{
                            $ending_balance -= $item['amount'];
                            $account_change -= $item['amount'];
                            $total_debit += $item['amount'];
                        }
                    }


                    $filter_data[$index]['line_balance'] = $ending_balance;

                    $filter_data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);


                }

                if ($filter_data){
                    $arranged_data[] = array(
                        "account_name" => $account['name'],
                        "account_id" => $account['id'],
                        "path" => "Under: ".$account['grand_parent_name']." > ".$account['parent_name'],
                        "total_debit" => $total_debit,
                        "total_credit" => $total_credit,
                        "ending_balance" => $ending_balance,
                        "starting_balance" => $starting_balance,
                        "account_change" => $account_change,
                        "rows" => $filter_data,
                    );
                }
            }

            $debugger->data = $arranged_data;
            $debugger->status = 1;


        }catch (Exception $exception){
            $debugger->add_message($exception->getMessage());
        }


        return $debugger;
    }
}