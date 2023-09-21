<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class LCShipmentItem
{
    public $model;
    public $assistant;

    use \App\LCShipmentItem\Model\LCShipmentItemTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\LCShipmentItem\Model\LCShipmentItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("lc_shipment_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_lc_shipment_items($lCShipment_row_id){
        $columns = $this->assistant->crud->columns_by_model(new App\LCShipmentItem\Model\LCShipmentItemView());
        $sql = " 
        left join items on items.item_id = lc_shipment_items.item_id 
        where lc_shipment_items.shipment_id = :shipment_id";
        $data = array(
            ":shipment_id" => $lCShipment_row_id,
        );

        return $this->assistant->crud->retriever("lc_shipment_items",$columns,$sql,$data,true);

    }

    public function total_item_by_status($lCShipment_row_id,$status=1){
        $sql = " 
        where lc_shipment_items.shipment_id = :shipment_id and status = :status";
        $data = array(
            ":shipment_id" => $lCShipment_row_id,
            ":status" => $status,
        );

        return $this->assistant->crud->data_counter("lc_shipment_items",$sql,$data);

    }


    public function get_lc_shipment_items_by_ids($lCShipment_item_row_ids){
        $columns = $this->assistant->crud->columns_by_model(new App\LCShipmentItem\Model\LCShipmentItemDraftView());
        $join_ids = $this->assistant->crud->sql_in_maker($lCShipment_item_row_ids);
        $sql = " 
        left join items on items.item_id = lc_shipment_items.item_id 
        left join branch_items on branch_items.item_id = lc_shipment_items.item_id 
        where lc_shipment_items.id in($join_ids) and branch_items.branch_id = :branch_id ";
        $data = array(
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );

        return $this->assistant->crud->retriever("lc_shipment_items",$columns,$sql,$data,true);

    }
    public function get_shipment_report_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $customer_id = $requirement['customer_id'] ?? '';
        $supplier_id = $requirement['supplier_id'] ?? '';
        $sale_person_id = $requirement['sale_person_id'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $item_id = $requirement['item_id'] ?? '';
        $date_type = $requirement['date_type'] ?? '';
        $group_id = $requirement['group_id'] ?? '';
        $category_id = $requirement['category_id'] ?? '';
        $size_id = $requirement['size_id'] ?? '';
        $inventory_type_id = $requirement['inventory_type_id'] ?? '';
        $brand_id = $requirement['brand_id'] ?? '';

        $container_number = $requirement['container_number'] ?? '';
        $variety = $requirement['variety'] ?? '';
        $bl_number = $requirement['bl_number'] ?? '';
        $arrival_date = $requirement['arrival_date'] ?? '';
        $cnf = $requirement['cnf'] ?? '';
        $dhl = $requirement['dhl'] ?? '';

        $status = $requirement['status'] ?? 'all';
        $memo_number = $requirement['memo_number'] ?? '';

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();
        $settings->update_property();
        $settings->update_item_additional_fields_property();
        $settings->update_required_document_property();
        $settings->set_manufacture_item_additional_field();

        $join_sql = "";

        if ($settings->item_additional_fields['size']){
            $join_sql .= " left join branch_item_sizes on branch_item_sizes.branch_item_size_id = lc_shipment_items.branch_item_size_id 
            left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
            left join tags as size_tag on size_tag.id = item_sizes.size_id ";
        }
        if ($settings->is_manufacture_switch_on()){
            $join_sql .= " left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = lc_shipment_items.branch_item_inventory_type_id 
            left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
            left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id ";
        }


        $columns = $this->assistant->crud->columns_by_model(new \App\LCShipmentItem\Model\LCShipmentItemReportView());

        $sql = "
        left join lc_shipments on lc_shipments.id = lc_shipment_items.shipment_id 
        left join bill_purchases on bill_purchases.drop_shipping_sale_id = lc_shipments.id  
        left join bill_purchase_items on bill_purchase_items.shipment_item_row_id = lc_shipment_items.id  
        left join documents on documents.document_id = bill_purchases.document_id 
        left join user_sales_records on user_sales_records.document_id = bill_purchase_items.document_id 
        left join branch_items on branch_items.branch_item_id = lc_shipment_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join item_units on item_units.id = lc_shipment_items.unit_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
        
        left join profiles as customer_profile on customer_profile.user_id = lc_shipment_items.customer_id 
        left join profiles as supplier_profile on supplier_profile.user_id = lc_shipments.supplier_id  
        
        left join bill_purchase_receive_items on lc_shipment_items.id = bill_purchase_receive_items.shipment_item_row_id 
        
        
        $join_sql
        
        where  documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($date_type == 'issue_date'){
            if ($start_date){
                $sql .= " and DATE(bill_purchases.issue_date)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(bill_purchases.issue_date)<=:end_date ";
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




        if ($supplier_id){
            $sql .= " and lc_shipments.supplier_id = :supplier_id ";
            $data[':supplier_id'] = $supplier_id;

        }
        if ($customer_id){
            $sql .= " and lc_shipment_items.customer_id = :customer_id ";
            $data[':customer_id'] = $customer_id;

        }

        if ($item_id){
            $sql .= " and items.item_id = :item_id ";
            $data[':item_id'] = $item_id;

        }

        if ($sale_person_id){
            $sql .= " and user_sales_records.user_id = :sale_person_id ";
            $data[':sale_person_id'] = $sale_person_id;

        }

        if ($branch_id){
            $sql .= " and documents.branch_id = :branch_id ";
            $data[':branch_id'] = $branch_id;

        }

        if ($group_id){
            $sql .= " and items.group_id = :group_id ";
            $data[':group_id'] = $group_id;

        }

        if ($brand_id){
            $sql .= " and items.brand_id = :brand_id ";
            $data[':brand_id'] = $brand_id;

        }

        if ($category_id){
            $sql .= " and items.category_id = :category_id ";
            $data[':category_id'] = $category_id;

        }

        if ($size_id){
            $sql .= " and item_sizes.size_id = :size_id ";
            $data[':size_id'] = $size_id;

        }

        if ($inventory_type_id){
            $sql .= " and item_inventory_types.inventory_type_id like :inventory_type_id ";
            $data[':inventory_type_id'] = "%".$inventory_type_id."%";

        }
        if ($container_number){
            $sql .= " and lc_shipment_items.container_number like :container_number ";
            $data[':container_number'] = "%".$container_number."%";

        }
        if ($variety){
            $sql .= " and lc_shipment_items.variety like :variety ";
            $data[':variety'] = "%".$variety."%";

        }
        if ($bl_number){
            $sql .= " and lc_shipment_items.bl_number like :bl_number ";
            $data[':bl_number'] = "%".$bl_number."%";

        }
        if ($arrival_date){
            $sql .= " and lc_shipment_items.arrival_date like :arrival_date ";
            $data[':arrival_date'] = "%".$arrival_date."%";

        }
        if ($cnf){
            $sql .= " and lc_shipment_items.cnf like :cnf ";
            $data[':cnf'] = "%".$cnf."%";

        }

        if ($dhl){
            $sql .= " and lc_shipment_items.dhl like :dhl ";
            $data[':dhl'] = "%".$dhl."%";

        }



        if ($memo_number){
            $sql .= " and bill_purchases.memo_number like :memo_number ";
            $data[':memo_number'] = "%".$memo_number."%";

        }
        if ($status != 'all' and $status != '' ){
            $sql .= " and lc_shipments.status_text = :status_text ";
            $data[':status_text'] = $status;

        }



        $sql .= ' group by lc_shipment_items.id ';




        if ($limit){
            $sql .= " limit $skip,$limit ";

        }

        $debugger->data = $this->assistant->crud->retriever("lc_shipment_items",$columns,$sql,$data,true);

        $invoice_total = 0;
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['mark'] = 0;
            if ($date_type == 'issue_date'){
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['issue_date']);
            }
            else{
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            }

            $debugger->data[$index]['rate'] = $this->assistant->number->amount($item['rate'],2);
            $debugger->data[$index]['line_total'] = $this->assistant->number->amount($item['line_total'],2);
            $debugger->data[$index]['lc_line_total'] = $this->assistant->number->amount($item['quantity'] * $item['lc_price'],2);
            $debugger->data[$index]['quantity'] = $this->assistant->number->amount($item['quantity']);

            $invoice_total += $debugger->data[$index]['line_total'];

        }

        $debugger->add_property('bill_total',$invoice_total);


        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0 ? 0 : 1);
        return $debugger;

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $shipment_id = $requirement['shipment_id'] ?? 0;
        $include_ids = $requirement['include_ids'] ?? '';
        $lCShipment_to_invoice = $requirement['lCShipment_to_invoice'] ?? false;

        if (gettype($include_ids) != 'array'){
            $include_ids = (new ArrayAction())->remove_empty_elements(explode(",",$include_ids));
        }
        $data_table = new DataTable("lc_shipment_items");
        try{
            $data_table->column_update("item_name", "items.name");
            $data_table->column_update("customer_name", "profiles.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\LCShipmentItem\Model\LCShipmentItemDataTableView());

        $sql = "
        left join branch_items on branch_items.branch_item_id = lc_shipment_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join item_units on item_units.id = lc_shipment_items.unit_id  
        left join profiles on profiles.user_id = lc_shipment_items.customer_id 
        left join lc_shipments on lc_shipments.id = lc_shipment_items.shipment_id 
        
        left join bill_purchase_receive_items on lc_shipment_items.id = bill_purchase_receive_items.shipment_item_row_id 
        ";

        $sql .= "where  lc_shipment_items.active != :delete and lc_shipment_items.shipment_id = :shipment_id ";
        $data = array(
            ":delete" => 2,
            ":shipment_id" => $shipment_id,
        );

        if ($lCShipment_to_invoice){
            $data[':pending'] = 1;
        }


        $include_data_sql = $sql;

        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }


        if ($include_ids){
            $join_ids = $this->assistant->crud->sql_in_maker($include_ids);
            $include_data_sql .= " and lc_shipment_items.id in($join_ids) ";
        }
        if ($include_ids){
            $join_ids = $this->assistant->crud->sql_in_maker($include_ids);
            $sql .= " and lc_shipment_items.id not in($join_ids) ";
        }


        $sql .= " group by lc_shipment_items.id $data_table->order_sql ";

        $include_data = $data;
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['checked'] = 0;
        }

        if ($include_ids){
            $include_rows = $this->assistant->crud->retriever($data_table->table_name,$columns,$include_data_sql,$include_data,true);

            foreach ($include_rows as $index => $item){
                $include_rows[$index]['checked'] = 1;
            }

            if ($include_rows){
                $debugger->data['data'] = array_merge($include_rows,$debugger->data['data']);
            }
        }

        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$item['time']);
        }



        $debugger->status = 1;
        return $debugger;

    }



    public function remove_lc_shipment_items($shipment_id){
        return $this->assistant->crud->deleter("lc_shipment_items","where shipment_id = :shipment_id",array(
            ":shipment_id" => $shipment_id
        ));
    }

    public function update_status($id,$status=1){
        return $this->assistant->crud->modifier("lc_shipment_items","where id = :id",array(
            "updates" => array(
                "status" => $status
            ),
            "condition_data" => array(
                ":id" => $id
            ),
        ));
    }

}