<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 9:09 PM
 */

class AccountsManager
{
    public $assistant;
    public $registries = array();

    public $business_type_id = "";
    public $document_type_option_id = "";
    public $branch_id = "";
    public $document_id = "";

    public $account_ids = array();
    public $sources = array();
    public $user_sources = array();
    public $branch_item_sources = array();
    public $advance_sources = array();
    public $transaction_methods = array();

    public $accounts_entries = array();
    public $time ;

    public function __construct($connection=null,$document_id,$business_type_id,$branch_id,$document_type_option_id)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->time = $this->assistant->time->current_time_stamp();

        $this->document_id = $document_id;
        $this->branch_id = $branch_id;
        $this->document_type_option_id  = $document_type_option_id;
        $this->business_type_id = $business_type_id;
    }

    public function add_registry($account_id,$source,$amount,$description,$advance_source=""){
        $this->registries[] = (new AccountsRegistryMeta($account_id,$source,$amount,$description,$advance_source))->get_meta();
    }

    public function get_process_helping_data(){
        $id_information = new IdInformation();
        foreach ($this->registries as $registry){
            $this->account_ids[] = $registry['account_id'];
            $this->sources[] = $registry['source'];
            $this->advance_sources[] = $registry['advance_source'];
            if ($id_information->id_type_name($registry['source']) == "customer" or $id_information->id_type_name($registry['source']) == "vendor"){
                $this->user_sources[] = $registry['source'];
            }
            elseif ($id_information->id_type_name($registry['source']) == "branch_item"){
                $this->branch_item_sources[] = $registry['source'];
            }


        }
        $this->account_ids = array_unique($this->account_ids);
        $this->sources = array_unique($this->sources);
        $this->advance_sources = array_unique($this->advance_sources);
        $this->user_sources = array_unique($this->user_sources);
        $this->branch_item_sources = array_unique($this->branch_item_sources);

        $this->sources[] = "";

    }

    public function prepare_accounts_data(){
        $array_instance = new ArrayAction();
        $account_head_map_instance = new AccountHeadMap($this->assistant->crud->connection);
        $maps = $account_head_map_instance->get_accounts_head_maps($this->account_ids,$this->document_type_option_id)->data;


        foreach ($this->registries as $registry){
            $map = $array_instance->query_in_array($maps,array(
                "account_id" => $registry['account_id']
            ));

            if ($map){
                //double entry formula of chart of accounts
                //entry number 1
                $this->accounts_entries[] = (new AccountsMeta(
                    $registry['account_id'],
                    $registry['description'],$registry['amount'],$this->branch_id,$registry['source'],
                    $registry['advance_source'],$this->time,$this->document_id,$map['transaction_method'],
                    $map['transaction_type'],
                    1,0,0
                ))->get_meta();

                //entry number 2
                $this->accounts_entries[] = (new AccountsMeta(
                    $map['adjustment_account_id'],
                    $registry['description'],$registry['amount'],$this->branch_id,$registry['source'],
                    $registry['advance_source'],$this->time,$this->document_id,
                    $map['transaction_method'],$map['adjustment_transaction_type'],
                    1,0,0
                ))->get_meta();
                $this->account_ids[] = $map['adjustment_account_id'];
                $this->transaction_methods[] = $map['transaction_method'];

            }


        }
        $this->account_ids = array_unique($this->account_ids);
        $this->transaction_methods = array_unique($this->transaction_methods);
    }

    public function insert_accounts(){
        $number_instance = new NumberAction();
        $accounts_instance = new Accounts($this->assistant->crud->connection);
        foreach ($this->accounts_entries as $entry){
            if ($number_instance->number($entry['amount'])){
                $accounts_instance->document_id = $entry['document_id'];
                $accounts_instance->branch_id = $entry['branch_id'];
                $accounts_instance->time = $entry['time'];
                $accounts_instance->subjective_amount = $entry['subjective_amount'];
                $accounts_instance->ending_balance_calculate = $entry['ending_balance_calculate'];
                $accounts_instance->active = $entry['active'];
                $accounts_instance->transaction_type = $entry['transaction_type'];
                $accounts_instance->transaction_method = $entry['transaction_method'];
                $accounts_instance->source_id = $entry['source_id'];
                $accounts_instance->advance_source_id = $entry['advance_source_id'];
                $accounts_instance->amount = $entry['amount'];
                $accounts_instance->account_id = $entry['account_id'];
                $accounts_instance->description = $entry['description'];
                $accounts_instance->create();
            }

        }
    }

    public function assign_accounts_last_updates(){
        $array_instance = new ArrayAction();
        $accounts_last_update_instance = new AccountsLastUpdate($this->assistant->crud->connection);
        $last_updates = $accounts_last_update_instance->get_accounts_last_updates($this->account_ids,$this->branch_id,$this->sources);

        foreach ($this->account_ids as $account_id){
            if ($account_id){
                foreach ($this->sources as $source_id){
                    foreach (array($this->branch_id,"") as $branch_id){
                        $accounts_last_update_instance->branch_id = $branch_id;
                        $accounts_last_update_instance->account_id = $account_id;
                        $accounts_last_update_instance->source_id = $source_id;

                        if (!$array_instance->query_in_array($last_updates,array(
                            "branch_id" => $branch_id,
                            "account_id" => $account_id,
                            "source_id" => $source_id
                        ))){
                            $accounts_last_update_instance->add();
                        }
                    }


//                    if ($source_id){
//                        /// source by all branches
//                        $accounts_last_update_instance->branch_id = '';
//                        $accounts_last_update_instance->account_id = $account_id;
//                        $accounts_last_update_instance->source_id = $source_id;
//
//                        if (!$array_instance->query_in_array($last_updates,array(
//                            "branch_id" => '',
//                            "account_id" => $account_id,
//                            "source_id" => $source_id
//                        ))){
//                            $accounts_last_update_instance->add();
//                        }
//                    }


                }

                //// all branches account value
//                $accounts_last_update_instance->branch_id = '';
//                $accounts_last_update_instance->account_id = $account_id;
//                $accounts_last_update_instance->source_id = '';
//
//                if (!$array_instance->query_in_array($last_updates,array(
//                    "branch_id" => '',
//                    "account_id" => $account_id,
//                    "source_id" => ''
//                ))){
//                    $accounts_last_update_instance->add();
//                }
            }


        }

    }

    public function change_accounts_last_updates(){
        $array_instance = new ArrayAction();
        $number_instance = new NumberAction();
        $accounts_last_update_instance = new AccountsLastUpdate($this->assistant->crud->connection);
        $accounts_head_instance = new AccountHead($this->assistant->crud->connection);
        $accounts_heads = $accounts_head_instance->get_accounts_parent_names($this->account_ids,$this->business_type_id);

        $assets_names = array("assets","asset");
        $expense_names = array("expenses","expense");

        foreach ($this->account_ids as $account_id){
            $account = $array_instance->query_in_array($accounts_heads,array(
                "id" => $account_id
            ));

            if ($account){
                foreach ($this->sources as $source){
                    foreach (array($this->branch_id,"") as $branch_id){
                        foreach ($this->transaction_methods as $transaction_method){
                            $filter_entries = $array_instance->query_in_array($this->accounts_entries,array(
                                "account_id" => $account_id,
                                "transaction_method" => $transaction_method,
                                "source_id" => $source
                            ),true);

                            $total_debit = 0;
                            $total_credit = 0;
                            $balance = 0;

                            if (
                                strlen($array_instance->index_number_in_list($assets_names,strtolower($account['grand_parent_name']))) or
                                strlen($array_instance->index_number_in_list($expense_names,strtolower($account['grand_parent_name'])))
                            ){
                                foreach ($filter_entries as $entry){
                                    if ($entry['transaction_type'] == "debit"){
                                        $total_debit += $entry['amount'];
                                        $balance += $entry['amount'];
                                    }
                                    else{
                                        $total_credit += $entry['amount'];
                                        $balance -= $entry['amount'];
                                    }

                                }
                            }
                            else{
                                foreach ($filter_entries as $entry){
                                    if ($entry['transaction_type'] == "credit"){
                                        $total_credit += $entry['amount'];
                                        $balance += $entry['amount'];
                                    }
                                    else{
                                        $total_debit += $entry['amount'];
                                        $balance -= $entry['amount'];
                                    }

                                }
                            }
                            
                            $accounts_last_update_instance->branch_id = $branch_id;
                            $accounts_last_update_instance->source_id = $source;
                            $accounts_last_update_instance->account_id = $account_id;

                            if ($transaction_method == "accural"){
                                $accounts_last_update_instance->increase_values($balance,0,0,$total_credit,0,0,$total_debit,0,0);
                            }
                            elseif ($transaction_method == "cash_equivalent"){
                                //// accural balance will be updated by oposite amount figure
                                $accounts_last_update_instance->increase_values($number_instance->negative_number($balance),$balance,0,$number_instance->negative_number($total_credit),$total_credit,0,$number_instance->negative_number($total_debit),$total_debit,0);
                            }
                            elseif ($transaction_method == "cash"){
                                //// accural balance will be updated by oposite amount figure
                                /// cash equivalent will be updated positively
                                $accounts_last_update_instance->increase_values($number_instance->negative_number($balance),$balance,$balance,$number_instance->negative_number($total_credit),$total_credit,$total_credit,$number_instance->negative_number($total_debit),$total_debit,$total_debit);
                            }

//                        if ($source){
//                            //// source by all branches
//                            $accounts_last_update_instance->branch_id = '';
//                            $accounts_last_update_instance->source_id = $source;
//                            $accounts_last_update_instance->account_id = $account_id;
//
//                            if ($transaction_method == "accural"){
//                                $accounts_last_update_instance->increase_values($balance,0,0,$total_credit,0,0,$total_debit,0,0);
//                            }
//                            elseif ($transaction_method == "cash_equivalent"){
//                                //// accural balance will be updated by oposite amount figure
//                                $accounts_last_update_instance->increase_values($number_instance->negative_number($balance),$balance,0,$number_instance->negative_number($total_credit),$total_credit,0,$number_instance->negative_number($total_debit),$total_debit,0);
//                            }
//                            elseif ($transaction_method == "cash"){
//                                //// accural balance will be updated by oposite amount figure
//                                /// cash equivalent will be updated positively
//                                $accounts_last_update_instance->increase_values($number_instance->negative_number($balance),$balance,$balance,$number_instance->negative_number($total_credit),$total_credit,$total_credit,$number_instance->negative_number($total_debit),$total_debit,$total_debit);
//                            }
//                        }



                            // all branches account value
//                        $accounts_last_update_instance->branch_id = '';
//                        $accounts_last_update_instance->source_id = '';
//                        $accounts_last_update_instance->account_id = $account_id;
//
//                        if ($transaction_method == "accural"){
//                            $accounts_last_update_instance->increase_values($balance,0,0,$total_credit,0,0,$total_debit,0,0);
//                        }
//                        elseif ($transaction_method == "cash_equivalent"){
//                            //// accural balance will be updated by oposite amount figure
//                            $accounts_last_update_instance->increase_values($number_instance->negative_number($balance),$balance,0,$number_instance->negative_number($total_credit),$total_credit,0,$number_instance->negative_number($total_debit),$total_debit,0);
//                        }
//                        elseif ($transaction_method == "cash"){
//                            //// accural balance will be updated by oposite amount figure
//                            /// cash equivalent will be updated positively
//                            $accounts_last_update_instance->increase_values($number_instance->negative_number($balance),$balance,$balance,$number_instance->negative_number($total_credit),$total_credit,$total_credit,$number_instance->negative_number($total_debit),$total_debit,$total_debit);
//                        }


                        }
                    }

                }


            }
            else{
//                throw new Exception("Account head not found");
            }

        }

    }

    public function insert_accounts_ending_balances(){
        $array_instance = new ArrayAction();
        $accounts_last_update_instance = new AccountsLastUpdate($this->assistant->crud->connection);
        $last_updates = $accounts_last_update_instance->get_accounts_last_updates($this->account_ids,$this->branch_id,$this->sources,"full");

        $ending_balance_instance = new AccountsEndingBalance($this->assistant->crud->connection);

        foreach ($this->account_ids as $account_id){
            foreach ($this->sources as $source_id){
                foreach ($this->transaction_methods as $transaction_method){
                    $last_update = $array_instance->query_in_array($last_updates,array(
                        "account_id" => $account_id,
                        "source_id" => $source_id,
                        "branch_id" => $this->branch_id
                    ));
                    if ($last_update){
                        $ending_balance_instance->branch_id = $this->branch_id;
                        $ending_balance_instance->account_id = $account_id;
                        $ending_balance_instance->source_id = $source_id;
                        $ending_balance_instance->time = $this->time;

                        if ($transaction_method == "accural"){
                            $ending_balance_instance->transaction_method = "accural";
                            $ending_balance_instance->amount = $last_update['accural_balance'];
                            $ending_balance_instance->total_credit = $last_update['total_accural_balance_credit'];
                            $ending_balance_instance->total_debit = $last_update['total_accural_balance_debit'];
                            $ending_balance_instance->create();
                        }
                        elseif ($transaction_method == "cash_equivalent"){
                            $ending_balance_instance->transaction_method = "cash_equivalent";
                            $ending_balance_instance->amount = $last_update['cash_equivalent_balance'];
                            $ending_balance_instance->total_credit = $last_update['total_cash_equivalent_balance_credit'];
                            $ending_balance_instance->total_debit = $last_update['total_cash_equivalent_balance_debit'];
                            $ending_balance_instance->create();
                        }
                        elseif ($transaction_method == "cash"){
                            $ending_balance_instance->transaction_method = "cash";
                            $ending_balance_instance->amount = $last_update['cash_balance'];
                            $ending_balance_instance->total_credit = $last_update['total_cash_balance_credit'];
                            $ending_balance_instance->total_debit = $last_update['total_cash_balance_debit'];
                            $ending_balance_instance->create();
                        }

                    }
                }
            }
        }

    }
    public function user_and_stock_balance_update(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $array_instance = new ArrayAction();
        $number_instance = new NumberAction();
        $accounts_last_update_instance = new AccountsLastUpdate($this->assistant->crud->connection);
        $accounts_mask_instance = new AccountsMask($this->assistant->crud->connection);
        $get_mask_list = $accounts_mask_instance->get_accounts_mask_list($this->business_type_id);


        //user financial balance update
        if ($this->user_sources and ($this->business_type_id != $setting_instance->stock_business_type_id)){
            $accounts_receivable_account = $accounts_mask_instance->get_mask_account_id("accounts_receivable",$get_mask_list);
            $accounts_payable_account = $accounts_mask_instance->get_mask_account_id("accounts_payable",$get_mask_list);

            $user_accounts_last_updates = $accounts_last_update_instance->get_accounts_last_updates(array($accounts_receivable_account,$accounts_payable_account),'',$this->sources,"full");
            $customer_instance = new Customer($this->assistant->crud->connection);
            $vendor_instance = new Vendor($this->assistant->crud->connection);
            $id_information_instance = new IdInformation();
            foreach ($this->user_sources as $user_source){

                if ($id_information_instance->id_type_name($user_source) == "customer"){
                    $filter_account_balance = $array_instance->query_in_array($user_accounts_last_updates,array(
                        "account_id" => $accounts_receivable_account,
                        "source_id" => $user_source
                    ));
                    if ($filter_account_balance){
                        //// account receivable (-) figure is equal to positive number for customer
                        $customer_instance->update_balance($user_source,$number_instance->negative_number($filter_account_balance['accural_balance']));
                    }
                }
                elseif ($id_information_instance->id_type_name($user_source) == "vendor"){
                    $filter_account_balance = $array_instance->query_in_array($user_accounts_last_updates,array(
                        "account_id" => $accounts_payable_account,
                        "source_id" => $user_source
                    ));
                    if ($filter_account_balance){
                        $vendor_instance->update_balance($user_source,$filter_account_balance['accural_balance']);
                    }
                }

            }
        }


        /// item stock update

        if ($this->branch_item_sources and ($this->business_type_id == $setting_instance->stock_business_type_id)){
            $stock_account = $accounts_mask_instance->get_mask_account_id("stock",$get_mask_list);
            $stock_accounts_last_updates = $accounts_last_update_instance->get_accounts_last_updates(array($stock_account),$this->branch_id,$this->sources,"full");
            $branch_item_instance = new BranchItem($this->assistant->crud->connection);
            $id_information_instance = new IdInformation();
            foreach ($this->branch_item_sources as $branch_item_source){
                $filter_account_balance = $array_instance->query_in_array($stock_accounts_last_updates,array(
                    "account_id" => $stock_account,
                    "source_id" => $branch_item_source
                ));

                if ($id_information_instance->id_type_name($branch_item_source) == "branch_item"){
                    if ($filter_account_balance){
                        $branch_item_instance->update_stock($branch_item_source,$filter_account_balance['accural_balance']);
                    }
                }


            }
        }


    }
    public function execute(){
        $debugger = new Debugger();
        $this->get_process_helping_data();
        $this->prepare_accounts_data();
        new MysqlTransaction(function ($transaction) use(&$debugger){
            $this->insert_accounts();
            $this->assign_accounts_last_updates();
            $this->change_accounts_last_updates();
            $this->insert_accounts_ending_balances();
            $this->user_and_stock_balance_update();

            /// if any exception not fire
            $transaction->status = 1;
            $debugger->status = 1;

        },function ($transaction) use(&$debugger){
            $debugger->add_error($transaction->error);
        },$this->assistant->crud->connection);

        return $debugger;
    }

}

