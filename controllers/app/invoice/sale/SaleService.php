<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:23 PM
 */

class SaleService
{
    public $model;
    public $assistant;

    use \App\SaleService\Model\SaleServiceTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleService\Model\SaleService();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\SaleService\Model\SaleServiceView());
        $sql = "
        where invoice_sale_services.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_sale_services",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function create(){
        return $this->assistant->crud->creator("invoice_sale_services",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_copy_sale_services($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleService\Model\SaleServiceCopyView());
        $sql = " 
        where invoice_sale_services.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        return $result = $this->assistant->crud->retriever("invoice_sale_services",$columns,$sql,$data,true);
    }

    public function get_sale_services($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleService\Model\SaleServiceDocumentView());
        $sql = " left join services on services.id = invoice_sale_services.service_id 
        left join tags on tags.id = invoice_sale_services.last_status_id 
        where invoice_sale_services.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_sale_services",$columns,$sql,$data,true);

        $search_service_ids = array();
        foreach ($result as $service) {
            $search_service_ids[] = $service['service_id'];
        }

        $process_status_list = (new ServiceProcessStatus($this->assistant->crud->connection))->get_multiple_service_process_status($search_service_ids);
        $array_instance = new ArrayAction();
        foreach ($result as $index => $item){
            $result[$index]['cost'] = $this->assistant->number->amount($item['cost'],2);
            $result[$index]['process_status'] = $filter = $array_instance->query_in_array($process_status_list, array(
                "service_id" => $item['service_id']
            ), true);

        }
        return $result;

    }

    public function update_status($id,$status_id,$processor_id){
        return $this->assistant->crud->modifier("invoice_sale_services","where id = :id",array(
            "updates" => array(
                "last_status_id" => $status_id,
                "last_processor_id" => $processor_id,
            ),
            "condition_data" => array(
                ":id" => $id
            )
        ));
    }


}