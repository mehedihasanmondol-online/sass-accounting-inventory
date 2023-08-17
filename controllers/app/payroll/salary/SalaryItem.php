<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:36 PM
 */

class SalaryItem
{
    public $model;
    public $assistant;

    use \App\SalaryItem\Model\SalaryItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SalaryItem\Model\SalaryItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("salary_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_salary_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SalaryItem\Model\SalaryItemDocumentView());
        $sql = "
        where salary_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("salary_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $damage_document_item = new \App\SalaryItem\Model\SalaryItemDocumentView();
            foreach ($item as $key => $value){
                $damage_document_item->$key = $value;
            }

            $damage_document_item->amount = $this->assistant->number->amount($damage_document_item->amount,2);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\SalaryItem\Model\SalaryItemDocumentView(),$damage_document_item));

        }
        return $result;

    }


    public function accounts_payment_description($document_id){
        $heads = array();
        foreach ($this->get_salary_items($document_id) as $item){
            $heads[] = $item['account_name'];
        }
        return join(", ",$heads);
    }
}