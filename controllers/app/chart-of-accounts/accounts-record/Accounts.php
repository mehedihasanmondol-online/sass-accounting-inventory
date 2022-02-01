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

    public function get_report_accounts($account_ids,$branch_ids,$source_ids,$transaction_method,$start_date,$end_date){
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

        if ($transaction_method){
            $transaction_methods = array();
            if ($transaction_method == 'cash'){
                $transaction_methods = array('cash');
            }
            elseif ($transaction_method == 'cash_equivalent'){
                $transaction_methods = array('cash_equivalent','cash');
            }

            if ($transaction_methods){
                $join_transaction_methods = $this->assistant->crud->sql_in_maker($transaction_methods);
                $sql .= " and accounts.transaction_method in ($join_transaction_methods) ";
            }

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