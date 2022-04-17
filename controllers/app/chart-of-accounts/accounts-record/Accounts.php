<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 4:58 PM
 */

class Accounts
{
    public $model;
    public $assistant;

    use \App\Accounts\Model\AccountsTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\Accounts\Model\Accounts();
        $this->assistant = new CommonAssistant($connection);
    }



    public function create(){
        //save accounts
        $this->assistant->crud->creator("accounts",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
    }

    public function get_document_accounts($document_id,$business_type_id=null){
        $columns = $this->assistant->crud->columns_by_model(new App\Accounts\Model\AccountsDocumentView());
        $sql = "left join accounts_heads on accounts_heads.id = accounts.account_id 
        where document_id = :document_id ";
        $data = array(
            ":document_id" => $document_id,
        );

        if ($business_type_id){
            $sql .= " and accounts_heads.business_type_id = :business_type_id ";
            $data[':business_type_id'] = $business_type_id;
        }
        return $this->assistant->crud->retriever("accounts",$columns,$sql,$data,true);
    }

    public function get_accounts($account_id,$transaction_method,$advance_source_id,$branch_id="",$source_id=""){


        $columns = $this->assistant->crud->columns_by_model(new App\Accounts\Model\AccountsView());
        $sql = " left join accounts_heads on accounts_heads.id = accounts.account_id 
        where accounts.account_id = :account_id and accounts.transaction_method = :transaction_method  and accounts.advance_source_id = :advance_source_id  ";
        $data = array(
            ":account_id" => $account_id,
            ":transaction_method" => $transaction_method == "cash" ? "cash_equivalent" : $transaction_method,
            ":advance_source_id" => $advance_source_id,
        );

        if ($branch_id){
            $sql .= " and accounts.branch_id = :branch_id ";
            $data[':branch_id'] = $branch_id;
        }
        if ($transaction_method == "cash"){
            $sql .= " and accounts_heads.bank_type = :bank_type ";
            $sql_data[':bank_type'] = $transaction_method;
        }
        if ($source_id){
            $sql .= " and accounts.source_id = :source_id ";
            $data[':source_id'] = $source_id;
        }

        return $this->assistant->crud->retriever("accounts",$columns,$sql,$data,true);
    }


    public function get_report_accounts($account_ids,$branch_ids,$source_ids,$transaction_method,$start_date,$end_date,$advance_source_ids=array()){


        $columns = $this->assistant->crud->columns_by_model(new App\Accounts\Model\AccountsReportView());
        $sql = "left join accounts_heads on accounts_heads.id = accounts.account_id
                left join secondary_accounts on secondary_accounts.id = accounts_heads.secondary_account_id  
                left join primary_accounts on primary_accounts.id = secondary_accounts.primary_account_id 
                left join documents on documents.document_id = accounts.document_id 
                
                where accounts.id > :initial
                ";
        $sql_data = array(
            ":initial" => 0,
        );


        if ($transaction_method == "cash"){
            $sql .= " and accounts_heads.bank_type = :bank_type ";
            $sql_data[':bank_type'] = $transaction_method;
        }


        if ($account_ids){
            $join_account_ids = $this->assistant->crud->sql_in_maker($account_ids);
            $sql .= " and accounts.account_id in ($join_account_ids) ";
        }


        if ($branch_ids){
            $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
            $sql .= " and accounts.branch_id in ($join_branch_ids) ";
        }

        if ($source_ids){
            $join_source_ids = $this->assistant->crud->sql_in_maker($source_ids);
            $sql .= " and accounts.source_id in ($join_source_ids) ";
        }

        if (!$advance_source_ids){
            $advance_source_ids[] = "";
        }

        if ($advance_source_ids){
            $join_advance_source_ids = $this->assistant->crud->sql_in_maker($advance_source_ids);
            $sql .= " and accounts.advance_source_id in ($join_advance_source_ids) ";
        }

        if ($transaction_method == 'cash'){
            $transaction_method = "cash_equivalent";
        }


        if ($transaction_method){
            $sql .= " and accounts.transaction_method = :transaction_method ";
            $sql_data[':transaction_method'] = $transaction_method;
        }

        if ($start_date){
            $sql .= ' and DATE(accounts.time)>=:start_date ';
            $sql_data[':start_date'] = $start_date;
        }

        if ($end_date){
            $sql .= ' and DATE(accounts.time)<=:end_date ';
            $sql_data[':end_date'] = $end_date;
        }

        return $this->assistant->crud->retriever("accounts",$columns,$sql,$sql_data,true);
    }

    public function get_branch_item_source_ids_by_date($start_date,$end_date){
        $columns = $this->assistant->crud->columns_by_model(new App\Accounts\Model\AccountsSourceIdView());
        $sql = "where  DATE(accounts.time)>=:start_date and DATE(accounts.time)<=:end_date  and accounts.source_id like :source_id group by accounts.source_id";
        $sql_data = array(
            ":start_date" => $start_date,
            ":end_date" => $end_date,
            ":source_id" => (new IdInformation())->id_type('branch_item')."%",
        );
        $source_ids = array();
        foreach ($this->assistant->crud->retriever("accounts",$columns,$sql,$sql_data,true) as $item){
            $source_ids[] = $item['source_id'];
        }
        return $source_ids;
    }

    public function get_branch_item_size_source_ids_by_date($start_date,$end_date){
        $columns = $this->assistant->crud->columns_by_model(new App\Accounts\Model\AccountsSourceIdView());
        $sql = "where  DATE(accounts.time)>=:start_date and DATE(accounts.time)<=:end_date  and accounts.source_id like :source_id group by accounts.source_id";
        $sql_data = array(
            ":start_date" => $start_date,
            ":end_date" => $end_date,
            ":source_id" => (new IdInformation())->id_type('branch_item_size')."%",
        );
        $source_ids = array();
        foreach ($this->assistant->crud->retriever("accounts",$columns,$sql,$sql_data,true) as $item){
            $source_ids[] = $item['source_id'];
        }
        return $source_ids;
    }







}