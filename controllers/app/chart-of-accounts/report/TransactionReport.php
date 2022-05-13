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
    public $user_ids = array();
    public $branch_ids = array();
    public $transaction_method = '';
    public $settings;
    public $limit = 200;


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
        $this->user_ids = $_REQUEST['user_id'] ?? $this->user_ids;
        $this->branch_ids = $_REQUEST['branch_id'] ?? $this->branch_ids;


        if (!$this->account_ids){
            $this->account_ids = 'all';
        }

        if ($this->user_ids == 'all'){
            $this->user_ids = array();
        }
        if (!$this->user_ids){
            $this->user_ids = array();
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

        if (gettype($this->user_ids) != 'array'){
            $this->user_ids = $this->user_ids ? array($this->user_ids) : $this->user_ids;
        }

        if (gettype($this->branch_ids) != 'array'){
            $this->branch_ids = $this->branch_ids ? array($this->branch_ids) : $this->branch_ids;
        }

        if (!$this->transaction_method){
            $this->transaction_method = "accural";
        }


        return true;
    }

    public function get_report($export=false){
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


            $account_per_loop = 1;
            $new_request = $_REQUEST['new_request'] ?? 1 ;
            $finished_account_index = $_REQUEST['finished_account_index'] ??  0;

            $process_data = array();

            if (!$new_request){
                $process_data = json_decode($_REQUEST['process_data'],true);
            }




            $account_heads_by_parent = (new AccountHead($this->assistant->crud->connection))->get_selected_accounts_heads_with_parent_info($this->account_ids);

            $ending_balance_date = $this->assistant->time->next_time(-1,0,0,'Y-m-d',$this->start_date." 00:00:00");


            $array_instance = new ArrayAction();

            $arranged_data = array();

            $account_alternate_name_instance = new AccountsAlternativeName();

            $assets_names = $account_alternate_name_instance->assets_names;
            $expense_names =$account_alternate_name_instance->expense_names;

            if (!$process_data){
                foreach ($account_heads_by_parent as $account){
                    $process_data[$account['id']] = array(
                        "offset" => 0,
                        "ending_balance" => 0,
                        "starting_balance" => 0,
                        "total_debit" => 0,
                        "total_credit" => 0,
                        "account_change" => 0,
                    );
                }
            }


            $loop_finish = 0;

            while (!$arranged_data){
                $current_loop_accounts = array();
                $current_ending_account_ids = array();


                for ($i=0;$i<$account_per_loop;$i++){
                    $current_account = $account_heads_by_parent[($finished_account_index+$i)] ?? array();
                    if ($current_account){
                        $current_loop_accounts[] = $current_account;
                        if (!$this->assistant->number->amount($process_data[$current_account['id']]['starting_balance'])){
                            $current_ending_account_ids[] = $current_account['id'];
                        }

                    }
                    else{
                        $loop_finish = 1;
                    }

                }

                if (!$loop_finish){
                    $last_ending_balances = array();
                    if ($current_ending_account_ids){
                        $last_ending_balances = (new AccountsEndingBalance($this->assistant->crud->connection))->get_ending_balances($current_ending_account_ids,$this->branch_ids,$this->user_ids,array(), $this->transaction_method,$ending_balance_date,array(),array());

                    }

                    foreach ($current_loop_accounts as $account){

                        $ending_balance_data = $array_instance->query_in_array($last_ending_balances,array(
                            "account_id" => $account['id']
                        ));

                        $ending_balance = $ending_balance_data['amount'] ?? 0;

                        if (!$ending_balance_data){
                            $ending_balance = $process_data[$account['id']]['ending_balance'];
                        }


                        $ending_balance = $this->assistant->number->amount($ending_balance);
                        $starting_balance = $ending_balance;

                        $account_change = 0;

                        $total_debit = 0;
                        $total_credit = 0;



                        $filter_data = (new Accounts($this->assistant->crud->connection))->get_report_accounts(array($account['id']),$this->branch_ids,$this->user_ids,array(),$this->transaction_method,$this->start_date,$this->end_date,array(),array(),false,
                            $process_data[$account['id']]['offset'],
                            $this->limit
                        );

                        if (!$filter_data){
                            $finished_account_index++;
                        }


                        array_multisort(array_column($filter_data, 'time'), SORT_ASC, $filter_data);
                        foreach ($filter_data as $index => $item){
                            $filter_data[$index]['amount'] = $this->assistant->number->amount($item['amount']);
                            $document_type = $array_instance->filter_in_array($document_types,array('id' => $item['document_type']),false);
                            $filter_data[$index]['document_type'] = $document_type['label'] ?? '';

                            $document_type_option = $array_instance->query_in_array($document_type_options,array('id' => $item['document_type_option']));
                            $filter_data[$index]['document_type_option'] = $document_type_option['label'] ?? '';

                            $item['amount'] = $this->assistant->number->amount($item['amount']);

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


                            $filter_data[$index]['line_balance'] = $this->assistant->number->amount($ending_balance);

                            $filter_data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);


                        }

                        if ($filter_data){
                            $arranged_data[] = array(
                                "account_name" => $account['name'],
                                "account_id" => $account['id'],
                                "path" => "Under: ".$account['grand_parent_name']." > ".$account['parent_name'],
                                "total_debit" => $this->assistant->number->amount($total_debit),
                                "total_credit" => $this->assistant->number->amount($total_credit),
                                "ending_balance" => $this->assistant->number->amount($ending_balance),
                                "starting_balance" => $starting_balance,
                                "account_change" => $this->assistant->number->amount($account_change),
                                "rows" => $filter_data,
                            );
                        }
                        $process_data[$account['id']] = array(
                            "starting_balance" => $starting_balance,
                            "ending_balance" => $ending_balance,
                            "total_debit" => $total_debit,
                            "total_credit" => $total_credit,
                            "account_change" => $account_change,
                            "offset" => $process_data[$account['id']]['offset'] + $this->limit,
                        );



                    }
                }

                else{
                    break;
                }

            }


            $debugger->add_property('finished_account_index',$finished_account_index);
            $debugger->add_property('finish',$loop_finish);
            $debugger->add_property("process_data",$process_data);

            $string_instance = new StringAction();
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_property();
            $company_name = $setting_instance->company_name;
            $report_info = "<h4>$company_name</h4>";
            $report_info_array = array($company_name);
            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));


            if ($this->branch_ids){
                $branch_instance = new Branch($this->assistant->crud->connection);
                $branch_instance->update_properties($this->branch_ids[0]);
                $report_info .= "<p>".$string_instance->readable_text($branch_instance->type).": ".$branch_instance->name;
                $report_info_array[] = $string_instance->readable_text($branch_instance->type).": ".$branch_instance->name;
            }
            else{
                $report_info .= "<p>Branch: All";
                $report_info_array[] = "Branch: All";
            }

            $report_info .= "<p>Report type: ".$string_instance->readable_text($this->transaction_method);
            $report_info_array[] = "Report type: ".$string_instance->readable_text($this->transaction_method);

            $profile_instance = new Profile($this->assistant->crud->connection);
            if ($this->user_ids){
                $profile_instance->update_properties($this->user_ids[0]);

                $report_info .= "<p>Contact: ".$profile_instance->name;
                $report_info_array[] = "Contact: ".$profile_instance->name;
            }

            if (count($this->account_ids) == 1){
                $account_head_instance = new AccountHead($this->assistant->crud->connection);
                $account_head_instance->update_properties($this->account_ids[0]);
                $report_info .= "<p>Accounts: ".$account_head_instance->name;
                $report_info_array[] = "Accounts: ".$account_head_instance->name;
                
            }

            $report_info .= "<p>Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
            $report_info_array[] = "Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");


            $debugger->add_property('report_info',$report_info);

            $footer_text = "";
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->assistant->client->logged_user_id());
            $footer_text .= "Generated by ".$profile_instance->name;
            $footer_text .= " - on ".date("M d,Y H:i:s A");
            $debugger->add_property('print_time',$footer_text);
            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));


            $debugger->data = $arranged_data;
            if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $report_title = "Transaction";

                    $excel_rows[] = array("simple_row" => $report_title." report");
                    $excel_rows[] = array("general_row" => array(
                        "Date range",$debugger->date_range_string
                    ));
                    foreach ($arranged_data as $item){
                        $excel_rows[] = array("simple_row" => '');

                        $excel_rows[] = array("simple_row" => $item['account_name']);
                        $excel_rows[] = array("simple_row" => $item['path']);
                        $excel_rows[] = array(
                            "general_row" => array(
                                "Starting balance" , $item['starting_balance']
                            )
                        );
                        $rows = array();
                        foreach ($item['rows'] as $entry){
                            $debit = "";
                            $credit = "";
                            if ($entry['transaction_type'] == "debit"){
                                $debit = $entry['amount'];
                            }
                            else{
                                $credit = $entry['amount'];
                            }

                            $update_entry = array(
                                "date" => $entry['time'],
                                "description" => $entry['description'],
                                "document_id" => $entry['document_member_id'],
                                "in" => $debit,
                                "out" => $credit,
                                "line_balance" => $entry['line_balance'],
                            );

                            $rows[] = $update_entry;

                        }
                        $excel_rows[] = $rows;
                        $excel_rows[] = array("simple_row" => '');
                        $excel_rows[] = array(
                            "general_row" => array(
                                "Totals and Ending Balance" , $item['ending_balance']
                            )
                        );
                        $excel_rows[] = array(
                            "general_row" => array(
                                "Difference between starting and ending balances" , $item['account_change']
                            )
                        );
                        $excel_rows[] = array("simple_row" => '');

                    }
                    $excel_rows[] = array("simple_row" => "Report generate on ".$this->assistant->time->current_time_stamp());


                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,$report_title);
                        if ($result->status){
                            $debugger = $result;

                        }

                    }catch (Exception $exception){
                        $debugger->add_error($exception->getMessage());
                    }
                }
                else{
                    $debugger->add_message("Data not found");
                }
            }

            if (!$debugger->issue_found()){
                $debugger->status = 1;
            }


        }catch (Exception $exception){
            $debugger->add_message($exception->getMessage());
        }


        return $debugger;
    }
}