<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 8:29 PM
 */

class ReceiptPaymentToSupplier extends ReceiptCollection
{
    public function __construct($connection = null)
    {
        parent::__construct($connection);
        $this->document_type_option_id = 30;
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

}