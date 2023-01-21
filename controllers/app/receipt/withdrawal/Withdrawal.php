<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/3/2021
 * Time: 11:24 AM
 */

class Withdrawal
{
    public $model;
    public $assistant;

    use \App\Withdrawal\Model\WithdrawalTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 47;
    public $document_type_id = 5;
    public $branch_id = '';
    public $receiver_id = '';

    public $table_name = "withdrawals";

    public function __construct($connection = null)
    {
        $this->model = new App\Withdrawal\Model\Withdrawal();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Withdrawal\Model\WithdrawalView());
        $sql = "
        where withdrawals.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("withdrawals",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_withdrawal(){
        return $this->assistant->crud->object_vars_by_model(new App\Withdrawal\Model\WithdrawalView(),$this);
    }

    public function get_activities($document_id){
        $payment_records = (new Payment($this->assistant->crud->connection))->get_payments_basic($document_id);
        $affected_ids = array($document_id);
        foreach ($payment_records as $item){
            $affected_ids[] = $item['document_id'];
        }

        $affected_ids = array_unique($affected_ids);

        return (new Activity($this->assistant->crud->connection))->get_list(array('affected_ids'=>$affected_ids))->data;


    }

    public function get_net_payable_amount(){
        return $this->assistant->number->amount($this->amount - $this->total_paid_amount);
    }

    public function get_withdrawal_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Withdrawal\Model\WithdrawalDocumentView());
        $sql = " left join documents on documents.document_id = withdrawals.document_id 
        left join checked_documents on checked_documents.document_id = withdrawals.document_id 
        left join referrer_payment_methods as bank_info on bank_info.id = withdrawals.bank_id 
        
        where withdrawals.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $withdrawal_document = new \App\Withdrawal\Model\WithdrawalDocumentView();

        foreach ($this->assistant->crud->retriever("withdrawals",$columns,$sql,$data) as $key => $value){
            $withdrawal_document->$key = $value;
        }
        $this->update_properties($document_id);


        $withdrawal_document->amount = $this->assistant->number->amount($withdrawal_document->amount,2);
        $withdrawal_document->active = intval($this->active);


        $withdrawal_document_custom_property_view = new \App\Withdrawal\Model\WithdrawalDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $bill_instance = new ReceiptType();
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($bill_instance->options,array(
            "id" => $this->document_type_option_id
        ));

        if ($filter){
            $withdrawal_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($withdrawal_document->document_id){
            $withdrawal_document_custom_property_view->different_date = 0;
            $withdrawal_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$withdrawal_document->time);
            $withdrawal_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$withdrawal_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$withdrawal_document->time) != $this->assistant->time->text_date_time("Y-m-d",$withdrawal_document->issue_date)){
                $withdrawal_document_custom_property_view->different_date = 1;
                $withdrawal_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$withdrawal_document->time);

            }
            $withdrawal_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $withdrawal_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$withdrawal_document->issue_date);

            if ($withdrawal_document->check_status_text){
                $withdrawal_document->check_status_text = $string_instance->readable_text($withdrawal_document->check_status_text);
            }
            $withdrawal_document_custom_property_view->amount_as_words = $number_instance->convertNumberToWordEn($withdrawal_document->amount);
            $withdrawal_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($withdrawal_document_custom_property_view->support_images){
                $withdrawal_document_custom_property_view->support_image_available = 1;
            }
            $withdrawal_document_custom_property_view->activities = $this->get_activities($document_id);

            $withdrawal_document_custom_property_view->payment_amount = $this->assistant->number->amount($this->get_net_payable_amount());
            $withdrawal_document_custom_property_view->payment_switch = 1;
            if ($withdrawal_document_custom_property_view->payment_amount <= 0){
                $withdrawal_document_custom_property_view->payment_switch = 0;
            }
            $withdrawal_document_custom_property_view->payment_button_text = "Payment";

            $withdrawal_document_custom_property_view->payments = (new Payment($this->assistant->crud->connection))->get_payment_records($withdrawal_document->document_id);



        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $document_action_instance->payment = 0;

        if (!($document_action_permissions['payment'] ?? 0)){
            $withdrawal_document_custom_property_view->payment_switch = 0;
        }
        if ($this->active == 3){
            $withdrawal_document_custom_property_view->payment_switch = 0;
        }


        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($withdrawal_document->receiver_id,$withdrawal_document->creator_id,$withdrawal_document->check_user_id,"",$withdrawal_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\Withdrawal\Model\WithdrawalDocumentView(),
            $withdrawal_document),
            get_object_vars($withdrawal_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions);
    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Withdrawal\Model\WithdrawalBasicView());

        $sql = "left join documents on documents.document_id = withdrawals.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  ";

        $sql .= "
        where documents.active != :delete  ";

        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= ' and withdrawals.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }

        if (!$document_id){
            $sql .= ' and documents.branch_id = :branch_id ';
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
        }

        if ($search_keyword){
            $sql .= " and 
            ( 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":member_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }


        if ($limit and !$document_id){
            $sql .= " order by withdrawals.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("withdrawals",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['document_check_switch'] = 1;
                $debugger->data[$index]['payment_status_switch'] = 1;
                $debugger->data[$index]['cancel_switch'] = 1;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
            $debugger->data['payment_status_switch'] = 1;
            $debugger->data['cancel_switch'] = 1;
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }


    public function get_first_entry_date(){
        $sql = "left join documents on documents.document_id = withdrawals.document_id 
         order by time asc 
         limit 1";
        $result = $this->assistant->crud->retriever("withdrawals","date(time) as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function pending_withdrawal($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Withdrawal\Model\WithdrawalPendingView());
        $sql = "left join documents on documents.document_id = withdrawals.document_id 
        left join referrer_payment_methods on referrer_payment_methods.id = withdrawals.bank_id 
         where documents.receiver_id = :receiver_id and withdrawals.active = :pending
         limit 1";
        return $this->assistant->crud->retriever("withdrawals",$columns,$sql,array(
            ":receiver_id" => $user_id,
            ":pending" => 0,
        ));


    }


    public function get_last_entry_date(){
        $sql = "left join documents on documents.document_id = withdrawals.document_id 
         order by time desc limit 1";
        $result = $this->assistant->crud->retriever("withdrawals","date(time) as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_report_data($requirement=array(),$limit=0,$skip=0){

        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $from_branch = $requirement['from_branch'] ?? '';
        $from_bank = $requirement['from_bank'] ?? '';
        $to_branch = $requirement['to_branch'] ?? '';
        $to_bank = $requirement['to_bank'] ?? '';
        $columns = $this->assistant->crud->columns_by_model(new \App\Withdrawal\Model\WithdrawalReportView());
        $sql = "
        left join documents as from_document on from_document.document_id = withdrawals.document_id 
        left join documents as to_document on to_document.document_id = withdrawals.receive_document_id 
        
        left join branches as from_branch on from_branch.branch_id = from_document.branch_id 
        left join branches as to_branch on to_branch.branch_id = to_document.branch_id 
        
        left join accounts_heads as from_bank on from_bank.id = withdrawals.bank_id 
        left join accounts_heads as to_bank on to_bank.id = withdrawals.receive_bank_id 
        left join profiles on profiles.user_id = from_document.creator_id 
        
         where from_document.active = :active 
        ";


        $sql_data = array(
            ":active" => 1,
        );

        if ($from_branch){
            $sql .= " and from_document.branch_id = :from_branch_id ";
            $sql_data[':from_branch_id'] = $from_branch;
        }

        if ($to_branch){
            $sql .= " and to_document.branch_id = :to_branch_id ";
            $sql_data[':to_branch_id'] = $to_branch;
        }

        if ($from_bank){
            $sql .= " and withdrawals.bank_id = :from_bank_id ";
            $sql_data[':from_bank_id'] = $from_bank;
        }

        if ($to_bank){
            $sql .= " and withdrawals.receive_bank_id = :to_bank_id ";
            $sql_data[':to_bank_id'] = $to_bank;
        }


        if ($start_date){
            $sql .= " and DATE(from_document.time)>=:start_date ";
            $sql_data[':start_date'] = $start_date;

        }

        if ($end_date){
            $sql .= " and DATE(from_document.time)<=:end_date ";
            $sql_data[':end_date'] = $end_date;

        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("withdrawals",$columns,$sql,$sql_data,true);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['amount'] = $this->assistant->number->amount($item['amount']);
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
        }

        $debugger->status = 1;

        return $debugger;
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $receiver_id = $requirement['receiver_id'] ?? "";
        $data_table = new DataTable("withdrawals");
        try{
            $data_table->column_update("member_id","documents.member_id");
            $data_table->column_update("time","documents.time");
            $data_table->column_update("bank_account_name","referrer_payment_methods.account_name");
            $data_table->column_update("bank_account_number","referrer_payment_methods.account_number");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Withdrawal\Model\WithdrawalDataTableView());

        $sql = " left join documents on documents.document_id = withdrawals.document_id 
        left join referrer_payment_methods on referrer_payment_methods.id = withdrawals.bank_id 
        where documents.active != :delete and date(documents.time) = :date 
         ";



        $data = array(
            ":delete" => 2,
            ":date" => date('Y-m-d'),
        );

        if ($receiver_id){
            $sql .= " and documents.receiver_id = :receiver_id ";
            $data[':receiver_id'] = $receiver_id;
        }

        $sql .= " and $data_table->like_sql 
         ";

        $sql .= $data_table->order_sql ;



        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            $debugger->data['data'][$index]['amount'] = $this->assistant->number->amount($item['amount']);
            $debugger->data['data'][$index]['total_paid_amount'] = $this->assistant->number->amount($item['total_paid_amount']);
        }
        $debugger->status = 1;
        return $debugger;

    }


    public function create(){
        //save bill withdrawal
        $this->assistant->crud->creator("withdrawals",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'bank_id' => 'required',
            "amount" => "required|numeric|positive_number",
        ];

        $validation = $validation_instance->validate($rules,array());
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }
    public function form_data_collection(){
        $this->issue_date = date("Y-m-d");
        $this->note = $_REQUEST['note'] ?? $this->note;

        $this->amount = $_REQUEST['amount'] ?? $this->amount;
        $this->bank_id = $_REQUEST['bank_id'] ?? $this->bank_id;
        $this->receiver_id = $this->assistant->client->logged_user_id();

        return true;
    }

    public function bank_balance_validation(){
        $wallet = (new Referrer($this->assistant->crud->connection))->referrer_wallet_data($this->receiver_id);
        $current_balance = $wallet['balance'] ?? 0;
//        if ($current_balance < $this->amount){
//            throw new Exception("Insufficient balance and not more than ".$current_balance);
//        }
        return true;
    }

    public function add(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            $this->bank_balance_validation();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }


            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_branch_id(),$this->receiver_id);
                $this->document_id = $document_info->document_id;

                /// save  information
                $this->create();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $this->save_activity($this->document_id,"add");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        if ($debugger_instance->status){

            $debugger_instance->data = $this->get_basic($this->document_id);
        }

        return $debugger_instance;
    }

    public function edit_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
        ];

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

    public function edit_form_data_collection(){
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        return true;
    }



    public function edit_basic(){
        return $this->assistant->crud->modifier("withdrawals","where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->edit_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->edit_form_data_collection();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;


                /// update invoice sale information
                $this->edit_basic();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $this->save_activity($this->document_id,"edit");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message("Updated");
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function paid_amount_increment($amount,$document_id){
        return $this->assistant->crud->modifier("withdrawals","total_paid_amount = total_paid_amount + :amount where document_id = :document_id",array(
            ":amount" => $amount,
            ":document_id" => $document_id
        ));

    }
    public function assign_payment_status($document_id){
        $this->update_properties($document_id);
        $status = 0;

        $net_payable_amount = $this->get_net_payable_amount();

        if ($net_payable_amount <= 0){
            $status = 1;
        }
        else if ($net_payable_amount > 0 and $this->total_paid_amount > 0){
            $status = 2;
        }

        (new Document($this->assistant->crud->connection))->update_payment_status($document_id,$status);

        if ($status == 1){
            $this->update_active_status($document_id,1);
        }

        return $status;

    }

    public function update_reconciliation_status($document_id,$status){
        return $this->assistant->crud->modifier("withdrawals","where document_id = :document_id",array(
            "updates" => array(
                "bank_reconciliation" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }

    public function update_active_status($document_id,$status){
        return $this->assistant->crud->modifier("withdrawals","where document_id = :document_id",array(
            "updates" => array(
                "active" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }


    public function delete($document_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $this->update_properties($document_id);

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($document_id);
                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $document_instance->delete($document_id);
                    $this->update_active_status($document_id,3);
                    $this->save_activity($document_id,"delete");

                }


                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);


                if (!$debugger->issue_found()){
                    $transaction->status = 1;
                    $debugger->status = 1;
                    $debugger->add_message("Delete successful");
                }

            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }

    public function withdrawal_cancel($document_id){
        $debugger = new Debugger();
        try{

            $this->assistant->crud->modifier("withdrawals","where document_id = :document_id",array(
                "updates" => array(
                    "active" => 3
                ),
                "condition_data" => array(
                    ":document_id" => $document_id
                )
            ));

            $debugger->status = 1;
            $debugger->add_message("Cancel successful");

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }


}