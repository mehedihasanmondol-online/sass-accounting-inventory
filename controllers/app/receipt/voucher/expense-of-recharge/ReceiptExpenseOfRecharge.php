<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 8:29 PM
 */

class ReceiptExpenseOfRecharge extends ReceiptCollection
{
    public function __construct($connection = null)
    {
        parent::__construct($connection);
        $this->document_type_option_id = 50;
    }


    public function dashboard_card($requirement=array(),$limit=0,$skip=0){
        $report_instance = new ReportAction();

        $sale_data = $this->referrer_commissions($requirement,$limit,$skip);
        $report_data = $report_instance->make_peity_visitor_data($sale_data);
        return (new DashboardCardMeta("Total_commission",$report_data->data,$report_data->total))->get_meta();


    }

    public function referrer_commissions($requirement=array(),$limit=0,$skip=0){
        $columns = $this->assistant->crud->columns_by_model(new App\Voucher\Model\VoucherDashboardView());
        $sql = "left join documents on documents.document_id = receipts.document_id 
        
        where documents.active != :delete and documents.receiver_id = :receiver_id ";
        $data = array(
            ":delete" => 2,
            ":receiver_id" => $this->assistant->client->logged_user_id(),
        );


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

        return $this->assistant->crud->retriever("receipts",$columns,$sql,$data,true);
    }

    public function form_item_data_collection(){
        $this->account_ids = $_REQUEST['account_id'] ?? array();
        $item_amounts = $_REQUEST['amount'] ?? array();
        foreach ($this->account_ids as $index => $account_id){
            $this->items[] = array(
                "account_id" => $account_id,
                "amount" => $item_amounts[$index],

            );



        }


    }
    public function generate_financial_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);

        foreach ($this->items as $item){
            // item account entry
            $accounts_manager_instance->add_registry(128,$this->receiver_id,'',$item['amount'],"Reference commission of recharge",'',$this->reference_profile_id,0);


        }

        return $accounts_manager_instance->execute();
    }

    public function get_receipt_document($document_id){
        $document = parent::get_receipt_document($document_id);
        foreach ($document['items'] as $index => $item){
            $document['items'][$index]['account_name'] = "Reference commission of recharge";
        }
        return $document;
    }

}