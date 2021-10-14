<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/14/2021
 * Time: 3:49 PM
 */

class CashFlowReport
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
            $this->transaction_method = "cash_equivalent";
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

            $accounts_report_template_instance = new AccountsReportTemplate($this->assistant->crud->connection);
            $get_template_mask_list = $accounts_report_template_instance->get_accounts_mask_list("cash_flow");

            $accounts_mask_instance = new AccountsMask($this->assistant->crud->connection);
            $get_mask_list = $accounts_mask_instance->get_accounts_mask_list($this->settings->business_type_id);
            $bank_cash_account = $accounts_mask_instance->get_mask_account_id("bank_cash",$get_mask_list);


            $account_types_data = (new AccountHead($this->assistant->crud->connection))->accounts_types_data($this->settings->business_type_id);

            $secondary_accounts = (new SecondaryAccount($this->assistant->crud->connection))->get_simple_secondary_accounts($this->settings->business_type_id);

            $account_alternate_names = new AccountsAlternativeName();
            $assets_names = $account_alternate_names->assets_names;
            $expense_names = $account_alternate_names->expense_names;


            foreach ($get_template_mask_list as $m_index => $mask_item){
                foreach (explode(",",$mask_item['accounts_ids']) as $s_index => $secondary_account_id){
                    foreach ($array_instance->query_in_array($account_types_data,array("secondary_account_id" => $secondary_account_id),true) as $account){
                        $this->account_ids[] = $account['id'];
                    }

                }
                $get_template_mask_list[$m_index]['total'] = 0;
                $get_template_mask_list[$m_index]['secondary_accounts'] = array();
            }

            //// input bank cash account ids
            foreach ($array_instance->query_in_array($account_types_data,array("secondary_account_id" => $bank_cash_account),true) as $account){
                $this->account_ids[] = $account['id'];
            }
            $this->account_ids = array_unique($this->account_ids);


            $ending_balance_instance = new AccountsEndingBalance($this->assistant->crud->connection);
            $end_date_ending_balances = $ending_balance_instance->get_ending_balances($this->account_ids,$this->branch_ids,array(''),$this->transaction_method,$this->end_date);
            $start_date_ending_balances = $ending_balance_instance->get_ending_balances($this->account_ids,$this->branch_ids,array(''),$this->transaction_method,
                $this->start_date == $this->end_date ? $this->assistant->time->next_time(-1,0,0,"Y-m-d",$this->start_date." 00:00:00") : $this->start_date);

            $total_cash_inflow = 0;
            $total_cash_outflow = 0;
            $overview = array(
                "data" => array(),
                "total_starting_balance" => 0,
                "total_ending_balance" => 0,
                "gross_cash_inflow" => 0,
                "gross_cash_outflow" => 0,
                "net_cash_change" => 0,
            );



            foreach ($get_template_mask_list as $m_index => $mask_item){
                $net_mask_total = 0;
                foreach (explode(",",$mask_item['accounts_ids']) as $s_index => $secondary_account_id){
                    if ($secondary_account_id){
                        $secondary_account_info = $array_instance->query_in_array($secondary_accounts,array("id" => $secondary_account_id));
                        $secondary_total = 0;
                        $secondary_data = array();

                        foreach ($array_instance->query_in_array($account_types_data,array("secondary_account_id" => $secondary_account_id),true) as $account){

                            $account_info = $account;

                            $filter_last_data = $array_instance->query_in_array($end_date_ending_balances,array(
                                "account_id" => $account['id']
                            ));

                            $last_amount = $filter_last_data['amount'] ?? 0;

                            $filter_start_data = $array_instance->query_in_array($start_date_ending_balances,array(
                                "account_id" =>  $account['id']
                            ));

                            $start_amount = $filter_start_data['amount'] ?? 0;
                            $account_total = $last_amount - $start_amount;

                            $flow_type = "in";

                            if (
                                strlen($array_instance->index_number_in_list($assets_names,strtolower($account['grand_parent_name']))) or
                                strlen($array_instance->index_number_in_list($expense_names,strtolower($account['grand_parent_name'])))
                            ){
                                if ($account_total < 0){
                                    $flow_type = "in";

                                }
                                elseif($account_total > 0){
                                    $flow_type = "out";
                                }
                            }
                            else{
                                if ($account_total > 0){
                                    $flow_type = "in";
                                }
                                elseif($account_total < 0){
                                    $flow_type = "out";
                                }

                            }

                            if ($flow_type == "in"){
                                $total_cash_inflow += $this->assistant->number->positive_number($account_total);
                            }
                            else{
                                $total_cash_outflow += $this->assistant->number->positive_number($account_total);
                            }


                            $account_total = ($flow_type == "in" and $account_total < 0) ? $this->assistant->number->positive_number($account_total) : $account_total;

                            $secondary_total += $account_total;
                            $net_mask_total += $account_total;




                            if ($account_total){
                                $secondary_data[] = array(
                                    "id" =>  $account['id'],
                                    "amount" => $account_total,
                                    "name" => $account_info['name']
                                );
                            }
                        }

                        $get_template_mask_list[$m_index]['secondary_accounts'][$s_index] = array(
                            "name" => $secondary_account_info['name'],
                            "total" => $secondary_total,
                            "data" => $secondary_data
                        );
                    }


                }
                $get_template_mask_list[$m_index]['total'] = $net_mask_total;
            }


            foreach ($array_instance->query_in_array($account_types_data,array("secondary_account_id" => $bank_cash_account),true) as $account) {

                $filter_last_data = $array_instance->query_in_array($end_date_ending_balances, array(
                    "account_id" => $account['id']
                ));

                $last_amount = $this->assistant->number->amount($filter_last_data['amount'] ?? 0,2);

                $filter_start_data = $array_instance->query_in_array($start_date_ending_balances, array(
                    "account_id" => $account['id']
                ));

                $start_amount = $this->assistant->number->amount($filter_start_data['amount'] ?? 0,2);

                if ($account['secondary_account_id'] == $bank_cash_account){
                    $overview['data'][] = array(
                        "name" => $account['name'],
                        "id" => $account['id'],
                        "starting_balance" => $start_amount,
                        "ending_balance" => $last_amount,
                    );

                    $overview['total_ending_balance'] += $last_amount;
                    $overview['total_starting_balance'] += $start_amount;
                }
            }





            $overview['gross_cash_inflow'] = $total_cash_inflow;
            $overview['gross_cash_outflow'] = $total_cash_outflow;
            $overview['net_cash_change'] = $total_cash_inflow - $total_cash_outflow;

            $debugger->data = $get_template_mask_list;
            $debugger->add_property('equation',$overview);

            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00"));
            $debugger->add_property('start_date',$this->start_date);
            $debugger->add_property('end_date',$this->end_date);
            $debugger->add_property('report_type',$this->transaction_method);
            $debugger->add_property('branch_id',$_REQUEST['branch_id']);

            $debugger->status = 1;




        }catch (Exception $exception){
            $debugger->add_message($exception->getMessage());
        }


        return $debugger;
    }
}