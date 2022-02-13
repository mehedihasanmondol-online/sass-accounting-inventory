<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 9:45 PM
 */

class AccountsRegistryMeta
{
    public $secondary_alternate_account_id = "";
    public $source = "";
    public $advance_source = "";
    public $description = "";
    public $amount = "";
    public $document_element_id = "";
    public $subjective_amount = "";
    public $tag = "";

    public function __construct($document_element_id,$source,$amount,$description,$advance_source="",$secondary_alternate_account_id=0,$subjective_amount=0,$tag=null)
    {
        $this->secondary_alternate_account_id = $secondary_alternate_account_id;
        $this->source = $source;
        $this->advance_source = $advance_source;
        $this->amount = $amount;
        $this->description = $description;
        $this->document_element_id = $document_element_id;
        $this->subjective_amount = $subjective_amount;
        $this->tag = $tag;
    }
    public function get_meta(){
        return get_object_vars($this);
    }
}

class AccountsMeta{
    use \App\Accounts\Model\AccountsTrait;
    public function __construct($account_id,$description,$amount,$branch_id,$source_id,$advance_source_id,$time,$document_id,$transaction_method,$transaction_type,$active,$ending_balance_calculate,$subjective_amount,$document_element_id)
    {
        $this->account_id = $account_id;
        $this->description =  $description;
        $this->amount =  $amount;
        $this->branch_id =  $branch_id;
        $this->source_id =  $source_id;
        $this->advance_source_id =  $advance_source_id;
        $this->time =  $time;
        $this->document_id =  $document_id;
        $this->transaction_method =  $transaction_method;
        $this->transaction_type =  $transaction_type;
        $this->active =  $active;
        $this->ending_balance_calculate =  $ending_balance_calculate;
        $this->subjective_amount =  $subjective_amount;
        $this->document_element_id =  $document_element_id;

    }
    public function get_meta(){
        return get_object_vars($this);
    }
}

class AccountsMaskMeta{
    public $mask = "";
    public $name = "";
    public $accounts_selection_type = "";
    public function __construct($mask,$accounts_selection_type="accounts_head")
    {
        $string_instance = new StringAction();
        $this->mask = $mask;
        $this->accounts_selection_type = $accounts_selection_type;
        $this->name = $string_instance->readable_text($this->mask);
    }


    public function get_meta(){
        return get_object_vars($this);
    }
}