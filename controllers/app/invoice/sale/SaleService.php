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

    public function get_sale_report_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $receiver_id = $requirement['receiver_id'] ?? '';
        $sale_person_id = $requirement['sale_person_id'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $service_id = $requirement['service_id'] ?? '';
        $date_type = $requirement['date_type'] ?? '';


        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();

        $join_sql = "";


        $columns = $this->assistant->crud->columns_by_model(new \App\SaleService\Model\SaleServiceActualReportView());
        $sql = "left join documents on documents.document_id = invoice_sale_services.document_id 
        left join invoice_sales on invoice_sales.document_id = invoice_sale_services.document_id 
         left join user_sales_records on user_sales_records.document_id = invoice_sale_services.document_id 
         left join services on services.id = invoice_sale_services.service_id 
        
        $join_sql
        
        where  documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($date_type == 'issue_date'){
            if ($start_date){
                $sql .= " and DATE(invoice_sales.issue_date)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(invoice_sales.issue_date)<=:end_date ";
                $data[':end_date'] = $end_date;

            }
        }
        else{
            if ($start_date){
                $sql .= " and DATE(documents.time)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(documents.time)<=:end_date ";
                $data[':end_date'] = $end_date;

            }
        }




        if ($receiver_id){
            $sql .= " and documents.receiver_id = :user_id ";
            $data[':user_id'] = $receiver_id;

        }
        if ($service_id){
            $sql .= " and invoice_sale_services.service_id = :service_id ";
            $data[':service_id'] = $service_id;

        }

        if ($sale_person_id){
            $sql .= " and user_sales_records.user_id = :sale_person_id ";
            $data[':sale_person_id'] = $sale_person_id;

        }



        if ($branch_id){
            $sql .= " and documents.branch_id = :branch_id ";
            $data[':branch_id'] = $branch_id;

        }

        if ($limit){
            $sql .= " limit $skip,$limit ";

        }
        $debugger->data = $this->assistant->crud->retriever("invoice_sale_services",$columns,$sql,$data,true);
        $document_type_option = (new Document($this->assistant->crud->connection))->document_type_option_info(1,1);

        $total = 0;

        foreach ($debugger->data as $index => $item){
            if ($date_type == 'issue_date'){
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['issue_date']);
            }
            else{
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            }
            $debugger->data[$index]['cost'] = $this->assistant->number->amount($item['cost'],2);
            $debugger->data[$index]['document_type'] = $document_type_option->type_label;
            $debugger->data[$index]['document_type_option'] = $document_type_option->type_option_label;
            $debugger->data[$index]['document_type_option'] = $document_type_option->type_option_label;


            $total += $debugger->data[$index]['cost'];

        }

        $debugger->add_property('total',$total);

        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0 ? 0 : 1);
        return $debugger;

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