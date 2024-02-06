<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/25/2021
 * Time: 10:59 AM
 */

class DocumentBaseStock
{
    public $model;
    public $assistant;

    use \App\DocumentBaseStock\Model\DocumentBaseStockTrait;

    public $table_name = "document_base_stocks";
    public $assigned = 0;

    public function __construct($connection = null,$table_name="")
    {
        $this->model = new App\DocumentBaseStock\Model\DocumentBaseStock();
        $this->assistant = new CommonAssistant($connection);

        if ($table_name){
            $this->table_name = $table_name;
        }
    }

    public function update_properties($document_id,$branch_item_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\DocumentBaseStock\Model\DocumentBaseStockView());
        $sql = "
        where document_id = :document_id and branch_item_id = :branch_item_id";
        $result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,array(
            ":document_id" => $document_id,
            ":branch_item_id" => $branch_item_id,
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->document_id = $document_id;
            $this->branch_item_id = $branch_item_id;
        }

        return true;
    }

    public function create(){
        //save
        $this->assistant->crud->creator($this->table_name,$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function get_expected_stock($branch_item_id,$offset,$limit){
        $columns = $this->assistant->crud->columns_by_model(new \App\DocumentBaseStock\Model\DocumentBaseStockView($this->table_name));
        $sql = "where branch_item_id = :branch_item_id and stock > :empty limit $offset,$limit ";
        $data = array(
            ":branch_item_id" => $branch_item_id,
            ":empty" => 0,
        );

        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);

    }

    public function get_net_stock($branch_item_id,$branch_id){
        $sql = "where branch_item_id = :branch_item_id and branch_id = :branch_id and stock > :empty group by branch_item_id ";
        $data = array(
            ":branch_item_id" => $branch_item_id,
            ":branch_id" => $branch_id,
            ":empty" => 0,
        );

        $stock = $this->assistant->crud->retriever($this->table_name,"sum(stock) as total_stock",$sql,$data);
        return $stock['total_stock'] ?? 0;
    }


    public function get_document_base_stocks($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\DocumentBaseStock\Model\DocumentBaseStockView($this->table_name));
        $sql = " where document_id = :document_id  and stock > :empty ";
        $data = array(
            ":document_id" => $document_id,
            ":empty" => 0,
        );

        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);

    }

    public function get_batch_wise_document_base_stocks($batch){
        $columns = $this->assistant->crud->columns_by_model(new \App\DocumentBaseStock\Model\DocumentBaseStockView($this->table_name));
        $sql = " where batch = :batch  and stock > :empty ";
        $data = array(
            ":batch" => $batch,
            ":empty" => 0,
        );

        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);

    }

    public function get_multiple_batch_wise_document_base_stocks($batches){
        $join_batches = $this->assistant->crud->sql_in_maker($batches);
        $columns = $this->assistant->crud->columns_by_model(new \App\DocumentBaseStock\Model\DocumentBaseStockView($this->table_name));
        $sql = " where batch in($join_batches)  and stock > :empty ";
        $data = array(
            ":empty" => 0,
        );

        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);

    }


    public function get_warranty_serial_wise_document_base_stocks($warranty_serials){
        $columns = $this->assistant->crud->columns_by_model(new \App\DocumentBaseStock\Model\DocumentBaseStockView($this->table_name));
        $join_serials = $this->assistant->crud->sql_in_maker($warranty_serials);

        $sql = " where warranty_serial in($join_serials)  and stock > :empty ";
        $data = array(
            ":empty" => 0,
        );

        return $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);

    }



    public function get_multiple_stocks($branch_item_ids){
        $columns = $this->assistant->crud->columns_by_model(new \App\DocumentBaseStock\Model\DocumentBaseBatchStockView($this->table_name));
        $join_branch_item_ids = $this->assistant->crud->sql_in_maker($branch_item_ids);
        $sql = "left join item_batches on item_batches.id = $this->table_name.batch 
        where $this->table_name.branch_item_id in($join_branch_item_ids) and $this->table_name.stock > :empty and $this->table_name.batch != :batch_empty ";
        $data = array(
            ":empty" => 0,
            ":batch_empty" => '',
        );

        $query_result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);
        foreach ($query_result as $index => $item){
            $query_result[$index]['stock'] = $this->assistant->number->amount($item['stock']);
            $query_result[$index]['rate'] = $this->assistant->number->amount($item['rate'],2);
        }
        return $query_result;
    }

    public function get_item_stocks($branch_item_id){
        return $this->get_multiple_stocks(array($branch_item_id));
    }


    public function expected_adjustment_records($registries,$branch_id){
        $document_base_stock_update_instance = new DocumentBaseStockUpdate($this->assistant->crud->connection,$branch_id);
        $array_instance = new ArrayAction();
        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_item_additional_fields_property();
        $settings->update_required_document_property();
        $settings->set_manufacture_item_additional_field();

        foreach ($registries as $registry){
            $additional_stock_id = '';
            if ($settings->item_additional_fields['size']['active'] and $settings->is_manufacture_switch_on()){
                $additional_stock_id = $registry['combined_stock_id'];
            }
            elseif ($settings->item_additional_fields['size']['active']){
                $additional_stock_id = $registry['branch_item_size_id'];

            }
            elseif ($settings->is_manufacture_switch_on()){
                $additional_stock_id = $registry['branch_item_inventory_type_id'];

            }

            $document_base_stock_update_instance->add_item_requirement($registry['branch_item_id'],abs($registry['flat_quantity']),'',array(),"",$additional_stock_id,array(),"","");

        }


        $total_item = count($document_base_stock_update_instance->sync_data);
        if ($total_item){
            while (true){
                
                $document_base_stock_update_instance->sync_stocks();

                //// এখান থেকে নিচের কোড টুকু Account manager এর মত হুবহু হবে। কিন্তু Filter array থেকে batch এবং warranty serial key
                ///  দুটো মুছে ফেলতে হবে।
                /// ‍array(
                ///     "branch_item_id" => $item['branch_item_id'],
                //      "additional_stock_id" => $item['additional_stock_id'],
                //      "batch" => $item['batch'],------------ deletable --------------
                //      "warranty_serial" => $item['warranty_serial'],-------- deletable ----------------
                //      "sync_data_index" => $index,
                ///  )

                if ($document_base_stock_update_instance->sync_data){
                    foreach ($array_instance->filter_in_array($document_base_stock_update_instance->sync_data,array("expected_amount" => "0"),true,">",true) as $index => $item){
//                $this->assistant->print_array($item);
                        //below line for which item pending for stock match

                        $pending_index = $array_instance->filter_in_array($document_base_stock_update_instance->adjustable_items,array(
                            "branch_item_id" => $item['branch_item_id'],
                            "additional_stock_id" => $item['additional_stock_id'],
                            "sync_data_index" => $index,
                        ),true,false,true);
                        if ($pending_index){
                            foreach ($pending_index as $p_index => $pending){
                                $document_base_stock_update_instance->adjustable_items[$p_index]['expected_amount'] = $item['expected_amount'];
                            }
                        }
                        else{
                            $document_base_stock_update_instance->adjustable_items[] = array(
                                "expected_amount" => $item['expected_amount'],
                                "branch_item_id" => $item['branch_item_id'],
                                "additional_stock_id" => $item['additional_stock_id'],
                                "sync_data_index" => $index,
                            );
                        }


                        $document_base_stock_items = $array_instance->filter_in_array($document_base_stock_update_instance->stocks,array(
                            "branch_item_id" => $item['branch_item_id'],
                            "additional_stock_id" => $item['additional_stock_id'],
                        ),true,false,true);


                        $document_base_stock_update_instance->sync_data[$index]['offset'] = $item['offset'] + $document_base_stock_update_instance->item_per_line;


                        $have_pending = 0;
                        $purchase_price = 0;


                        foreach ($document_base_stock_items as $dbsi => $document_base_stock_item){


                            if ($document_base_stock_item['stock'] > 0){
                                if ($document_base_stock_item['stock'] >= $item['expected_amount']){
                                    $document_base_stock_update_instance->sync_data[$index]['expected_amount'] = 0;

                                    $document_base_stock_update_instance->sync_data[$index]['adjustment_items'][] = array(
                                        "id" => $document_base_stock_item['id'],
                                        "amount" => $item['expected_amount'],
                                        "batch" => $document_base_stock_item['batch'],
                                        "expire_date" => $document_base_stock_item['expire_date'],
                                        "warranty_serial" => $document_base_stock_item['warranty_serial'],
                                        "rate" => $document_base_stock_item['rate'],
                                    );



                                    $document_base_stock_update_instance->total_adjusted++;
                                    $purchase_price += $document_base_stock_item['rate'] * $item['expected_amount'];

                                    $document_base_stock_update_instance->stocks[$dbsi]['stock'] = $this->assistant->number->amount($document_base_stock_item['stock'] - $item['expected_amount']);
                                    $item['expected_amount'] = 0;

                                    $have_pending = 0;

                                    //below line for clear item pending for stock match
                                    $pending_index = $array_instance->filter_in_array($document_base_stock_update_instance->adjustable_items,array(
                                        "branch_item_id" => $item['branch_item_id'],
                                        "additional_stock_id" => $item['additional_stock_id'],
                                        "sync_data_index" => $index,
                                    ),true,false,true);
                                    foreach ($pending_index as $p_index => $pending){
                                        unset($document_base_stock_update_instance->adjustable_items[$p_index]);
                                    }

                                }
                                else{


                                    $document_base_stock_update_instance->sync_data[$index]['expected_amount'] = $this->assistant->number->amount($item['expected_amount'] - $document_base_stock_item['stock']);

                                    $document_base_stock_update_instance->sync_data[$index]['adjustment_items'][] = array(
                                        "id" => $document_base_stock_item['id'],
                                        "amount" => $document_base_stock_item['stock'],
                                        "batch" => $document_base_stock_item['batch'],
                                        "expire_date" => $document_base_stock_item['expire_date'],
                                        "warranty_serial" => $document_base_stock_item['warranty_serial'],
                                        "rate" => $document_base_stock_item['rate'],
                                    );

                                    $purchase_price += $document_base_stock_item['rate'] * $document_base_stock_item['stock'];
//
//                                    $org = $item['expected_amount'];
                                    $item['expected_amount'] = $this->assistant->number->amount($item['expected_amount'] - $document_base_stock_item['stock']);


//                                    if ($document_base_stock_item['stock'] == 1.25){
//                                        $this->assistant->print_array(array(
//                                            "exptected_amount" => $org,
//                                            "stock" => $document_base_stock_item['stock'],
//                                            "net" => $item['expected_amount'],
//
//                                        ));
//                                    }
//
//                                    $this->assistant->print_array(array(
//                                        "exptected_amount" => $org,
//                                        "stock" => $document_base_stock_item['stock'],
//                                        "net" => $item['expected_amount'],
//
//                                    ));

//                                    if ()
//
//                                    throw new Exception('test');

                                    $document_base_stock_update_instance->stocks[$dbsi]['stock'] = 0;
                                    unset($document_base_stock_update_instance->stocks[$dbsi]);

                                    $have_pending = 1;


                                    $pending_index = $array_instance->filter_in_array($document_base_stock_update_instance->adjustable_items,array(
                                        "branch_item_id" => $item['branch_item_id'],
                                        "additional_stock_id" => $item['additional_stock_id'],
                                        "sync_data_index" => $index,
                                    ),true,false,true);
                                    foreach ($pending_index as $p_index => $pending){
                                        $document_base_stock_update_instance->adjustable_items[$p_index]['expected_amount'] = $item['expected_amount'];
                                    }


                                }

                                if (!$have_pending){
                                    break;
                                }
                            }

                        }

                        $document_base_stock_update_instance->sync_data[$index]['purchase_price'] = $purchase_price;


                    }
                }

                $document_base_stock_update_instance->loop++;

                if ( $total_item == $document_base_stock_update_instance->total_adjusted){
                    break;
                }
                if ($document_base_stock_update_instance->max_loop == $document_base_stock_update_instance->loop){
                    break;
                }

            }
        }

        if ( count($document_base_stock_update_instance->sync_data) != $document_base_stock_update_instance->total_adjusted){
            $this->assistant->print_array($document_base_stock_update_instance->adjustable_items);

            throw new Exception("Document base stock adjustment data unmatched");
        }
        return $document_base_stock_update_instance->sync_data;
    }

    public function get_first_entry_date(){
        $sql = " where expire_date != :blank_date  and stock > :zero order by expire_date asc 
         limit 1";
        $result = $this->assistant->crud->retriever($this->table_name,"expire_date as date",$sql,array(
            ":blank_date" => "0000-00-00",
            ":zero" => 0
        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $sql = " where expire_date != :blank_date  and stock > :zero
         order by expire_date desc limit 1";
        $result = $this->assistant->crud->retriever($this->table_name,"expire_date as date",$sql,array(
            ":blank_date" => "0000-00-00",
            ":zero" => 0
        ));
        return $result['date'] ?? date("Y-m-d");
    }


}