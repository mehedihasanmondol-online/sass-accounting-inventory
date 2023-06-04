<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 8:29 PM
 */

class ReceiptCollectionFromRecharge extends ReceiptCollection
{
    public $package_type = "invoice";
    public function __construct($connection = null)
    {
        parent::__construct($connection);
        $this->document_type_option_id = 49;
        $this->package_type = $_REQUEST['package_type'] ?? $this->package_type;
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
            $accounts_manager_instance->add_registry(126,$this->receiver_id,'',$item['amount'],($this->package_type == "invoice" ? "Invoice" : "SMS")." balance recharge",'',$this->reference_profile_id,0);


        }

        return $accounts_manager_instance->execute();
    }

    public function get_receipt_document($document_id){
        $document = parent::get_receipt_document($document_id);

        if ($this->assistant->client->logged_user_type() == "customer" or !$this->assistant->client->logged_user_type()){
            $document['public_payment_switch'] = $document['payment_amount'] > 0 ? 1 : 0;
            $document['document_type_option_name'] = "Recharge";

            $payments = (new Payment($this->assistant->crud->connection))->get_payment_records($document_id);

            if ($payments){
                $document['note'] .= " Payment by ".$payments[0]['account_name'].". ". $payments[0]['note'].".";
                $document['note'] .= " Transaction ID: ".$payments[0]['transaction_number'];
            }

        }

        foreach ($document['items'] as $index => $item){
            $document['items'][$index]['account_name'] = ($item['account_id'] == 152847 ? "Invoice" : "SMS")." balance recharge";
        }
        return $document;
    }

}