<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/29/2021
 * Time: 9:09 PM
 */

class AccountsManager
{
    public $assistant;
    public $registries = array();
    public $anti_cogs_registries = array();

    public $business_type_id = "";
    public $document_type_option_id = "";
    public $branch_id = "";
    public $document_id = "";

    //// parent document id for document base stock when delete execute
    public $parent_document_id = "";

    public $account_ids = array();
    public $document_element_ids = array();
    public $user_ids = array();
    public $connector_ids= array();
    public $branch_item_ids = array();
    public $combined_stock_ids = array();
    public $branch_item_stock_type_ids = array();
    public $additional_service_ids = array();
    public $transaction_methods = array();

    public $accounts_entries = array();
    public $time ;
    public $document_base_stock_update_instance;
    public $settings;
    public $array_instance;
    public $elements_map = array();

    public $bank_cash_account_ids = array();
    public $business_category_type = "finance";
    public $element_transaction_record = true;
    public $cogs_generate = true;

    public $item_stock_type_instance;


    public $stock_summery = array();
    public function __construct($connection=null,$document_id,$business_type_id,$branch_id,$document_type_option_id,$element_transaction_record=true,$time=null,$cogs_generate=true)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->element_transaction_record = $element_transaction_record;
        $this->cogs_generate = $cogs_generate;

        $this->item_stock_type_instance = new ItemStockType();

        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();

        $this->time = $this->assistant->time->current_time_stamp();

        if ($this->settings->form_issue_date_is_current_date and isset($_REQUEST['issue_date'])){
            $this->time = $_REQUEST['issue_date']." ".date("H:i:s");
        }
        else if (isset($_REQUEST['issue_date']) and isset($_REQUEST['test_entry'])){
            $this->time = $_REQUEST['issue_date']." ".date("H:i:s");
        }



        if ($time){
            $this->time = $time;
        }

        $this->document_id = $document_id;
        $this->branch_id = $branch_id;
        $this->document_type_option_id  = $document_type_option_id;
        $this->business_type_id = $business_type_id;
        $this->array_instance = new ArrayAction();

        $business_category_instance = new BusinessType($this->assistant->crud->connection);
        $business_category_instance->update_properties($this->business_type_id);
        if ($business_category_instance->stock_category){
            $this->business_category_type = 'stock';
        }

        $this->elements_map = (new DocumentElementsInAccounts($this->assistant->crud->connection))->get_element_maps($this->business_type_id,$this->document_type_option_id);

        $this->document_base_stock_update_instance = new DocumentBaseStockUpdate($this->assistant->crud->connection,$this->branch_id);

        foreach ($this->item_stock_type_instance->types as $type){
            $this->branch_item_stock_type_ids[$type['additional_field_key']] = array();
        }
    }

    public function add_registry($document_element_id,$user_id,$service_id,$amount,$description,$additional_service_id='',$connector_id='',$subjective_amount=0,$secondary_alternate_account_id=0,$tag='',$expire_date="",$batch="",$warranty_serial=0){
        //tag will be cash,cash_equivalent etc
        /// subjection amount ex:
        /// document base stock item rate
        /// vat required amount like sale 100, 10% vat 10 now the subjective amount here is 100
        /** collection,payment, income,expense map করার সময় এ যেহেতু secondary account select করতে হয়। তাই dyamic ভাবে যে account select করা হয়েছে সেটা secondary account এর সাথে replace করে দিতে হবে।*/


        $additional_service_id = join(",",(new ArrayAction())->remove_empty_elements(explode(",",$additional_service_id)));
        $connector_id = join(",",(new ArrayAction())->remove_empty_elements(explode(",",$connector_id)));

        if ($amount){
            if ($this->settings->item_additional_fields['batch']['active'] and $this->business_type_id == $this->settings->stock_business_type_id){
                if (!$batch or !$expire_date){
                    throw new Exception("Batch and expire date required for accounts registry");
                }
            }


            $this->registries[] = (new AccountsRegistryMeta($document_element_id,$user_id,$service_id,$this->assistant->number->amount($amount,2),$description,$additional_service_id,$connector_id,$secondary_alternate_account_id,$this->assistant->number->amount($subjective_amount,2),$tag,$expire_date,$batch ? $batch : 0,$warranty_serial ? $warranty_serial : 0))->get_meta();

        }



    }


    public function prepare_accounts_data(){

        /// document base stock action perform also need this place for optimization
        $accounts_mask_instance = new AccountsMask($this->assistant->crud->connection);
        $get_mask_list = $accounts_mask_instance->get_accounts_mask_list($this->business_type_id);
        $stock_account = $accounts_mask_instance->get_mask_account_id("stock",$get_mask_list);
        $id_information = new IdInformation();
        $document_base_stock_instance =  new DocumentBaseStock($this->assistant->crud->connection);


        foreach ($this->registries as $registry){

            $this->document_element_ids[] = $registry['document_element_id'];

            ////size,inventory type
            $line_additional_service_ids = explode(',',$registry['additional_service_id']);
            if ($registry['additional_service_id']){
                $this->additional_service_ids = array_merge($this->additional_service_ids,$line_additional_service_ids);
            }

            ///admin,sale person,doctor,coordinator
            $line_connector_ids = explode(',',$registry['connector_id']);
            if ($registry['connector_id']){
                $this->connector_ids = array_merge($this->connector_ids,$line_connector_ids);
            }


            if ($registry['user_id']){
                $this->user_ids[] = $registry['user_id'];
            }

            if ($registry['service_id']){
                if ($id_information->id_type_name($registry['service_id']) == "branch_item"){
                    $this->branch_item_ids[] = $registry['service_id'];
                }

            }


            foreach ($line_additional_service_ids as $additional_service_id){

                foreach ($this->item_stock_type_instance->types as $type){
                    if ($id_information->id_type_name($additional_service_id) == "branch_item_".$type['additional_field_key']){
                        $this->branch_item_stock_type_ids[$type['additional_field_key']][] = $additional_service_id;
                    }
                }

                if ($id_information->id_type_name($additional_service_id) == "combined_additional_stock"){
                    $this->combined_stock_ids[] = $additional_service_id;
                }

            }



            $get_maps = $this->array_instance->query_in_array($this->elements_map,array(
                "document_element_id" => $registry['document_element_id']
            ),true);

            foreach ($get_maps as $map){
                $account_id = $map['account_selection_type'] == 'secondary_account' ? $registry['secondary_alternate_account_id'] : $map['accounts_id'];


                foreach (array_unique(array_merge($line_additional_service_ids,array(''))) as $additional_service_id){

                    foreach (array_unique(array_merge($line_connector_ids,array(''))) as $connector_id) {

                        $this->accounts_entries[] = (new AccountsMeta(
                            $account_id,
                            $registry['description'], $registry['amount'], $this->branch_id, $registry['user_id'],
                            $registry['service_id'],$connector_id,$additional_service_id, $this->time, $this->document_id, $map['transaction_method'],
                            $map['transaction_type'],
                            1, 0, $registry['subjective_amount'], $registry['document_element_id']
                        ))->get_meta();

                        //// if its cash type payment/collection then extra cash entry required

                        if ($registry['tag'] == 'cash' and $map['transaction_method'] == 'cash_equivalent') {
                            $this->accounts_entries[] = (new AccountsMeta(
                                $account_id,
                                $registry['description'], $registry['amount'], $this->branch_id, $registry['user_id'],
                                $registry['service_id'],$connector_id,$additional_service_id, $this->time, $this->document_id, 'cash',
                                $map['transaction_type'],
                                1, 0, $registry['subjective_amount'], $registry['document_element_id']
                            ))->get_meta();
                            $this->transaction_methods[] = 'cash';

                        }
                    }
                }


                $this->account_ids[] = $account_id;
                $this->transaction_methods[] = $map['transaction_method'];

                if ($registry['service_id']){
                    $stock_create = false;
                    $stock_update = false;

                    $additional_stock_id = '';
                    foreach ($line_additional_service_ids as $line_additional_service_id){
                        if ($this->settings->item_additional_fields['size']['active'] and $this->settings->is_manufacture_switch_on()){
                            if ($id_information->id_type_name($line_additional_service_id) == 'combined_additional_stock'){
                                $additional_stock_id = $line_additional_service_id;
                            }
                            break;
                        }
                        elseif ($this->settings->item_additional_fields['size']['active']){
                            if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_size'){
                                $additional_stock_id = $line_additional_service_id;
                            }
                            break;
                        }
                        elseif ($this->settings->is_manufacture_switch_on()){
                            if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_inventory_type'){
                                $additional_stock_id = $line_additional_service_id;
                            }
                            break;
                        }



                    }

                    if ($id_information->id_type_name($registry['service_id']) == 'branch_item' and $account_id == $stock_account){
                        if ($map['transaction_type'] == 'debit'){
                            if ($registry['amount'] > 0){
                                $stock_create = true;
                            }
                            else{
                                $stock_update = true;
                            }

                        }
                        elseif ($map['transaction_type'] == 'credit'){

                            if ($registry['amount'] > 0){
                                $stock_update = true;
                            }
                            else{
                                $stock_create = true;
                                $this->anti_cogs_registries[] = array_merge($registry,array(
                                    "amount" => $registry['subjective_amount'] * $registry['amount'],
                                    "subjective_amount" => 0,
                                    "document_element_id" => $this->cogs_document_element_id(),
                                ));
                            }

                        }
                    }



                    if ($stock_create){
                        $document_base_stock_instance->branch_item_id = $registry['service_id'];
                        $document_base_stock_instance->additional_stock_id = $additional_stock_id;
                        $document_base_stock_instance->rate = $registry['subjective_amount'];
                        $document_base_stock_instance->stock = abs($registry['amount']);
                        $document_base_stock_instance->document_id = $this->document_id;
                        $document_base_stock_instance->branch_id = $this->branch_id;
                        $document_base_stock_instance->expire_date = $registry['expire_date'];
                        $document_base_stock_instance->batch = $registry['batch'];
                        $document_base_stock_instance->warranty_serial = $registry['warranty_serial'];
                        $document_base_stock_instance->active = 1;

                        $document_base_stock_instance->create();
                    }
                    if ($stock_update){
                        $this->document_base_stock_update_instance->add_item_requirement($registry['service_id'],abs($registry['amount']),$registry['document_element_id'],$line_additional_service_ids,$registry['description'],$additional_stock_id,$line_connector_ids,$registry['batch'],$registry['warranty_serial']);

                    }



                }


            }

        }

        $this->user_ids[] = "";
        $this->additional_service_ids[] = "";
        $this->connector_ids[] = "";
        $this->branch_item_ids[] = "";

        $this->account_ids = array_unique($this->account_ids);
        $this->additional_service_ids = array_unique($this->additional_service_ids);
        $this->user_ids = array_unique($this->user_ids);
        $this->connector_ids = array_unique($this->connector_ids);
        $this->branch_item_ids = array_unique($this->branch_item_ids);

        $this->document_element_ids = array_unique($this->document_element_ids);

        $this->transaction_methods = array_unique($this->transaction_methods);
        foreach ($this->branch_item_stock_type_ids as $key => $list){
            $this->branch_item_stock_type_ids[$key] = array_unique($list);
        }
    }

    public function cogs_data_prepare(){
        $array_instance = new ArrayAction();
        $expire_errors = array();
        $this->document_base_stock_update_instance->sync_stocks();
//        $this->document_base_stock_update_instance->sync_stocks_without_limit();
//        $this->assistant->print_line("------------------------------------------------cogs data prepare-----------------------------------------------");
//        $this->assistant->print_array($this->document_base_stock_update_instance->sync_data);
        if ($this->document_base_stock_update_instance->sync_data){
            foreach ($array_instance->filter_in_array($this->document_base_stock_update_instance->sync_data,array("expected_amount" => "0"),true,">",true) as $index => $item){
//                $this->assistant->print_array($item);
                //below line for which item pending for stock match

                $pending_index = $array_instance->filter_in_array($this->document_base_stock_update_instance->adjustable_items,array(
                    "branch_item_id" => $item['branch_item_id'],
                    "additional_stock_id" => $item['additional_stock_id'],
                    "batch" => $item['batch'],
                    "warranty_serial" => $item['warranty_serial'],
                    "sync_data_index" => $index,
                ),true,false,true);
                if ($pending_index){
                    foreach ($pending_index as $p_index => $pending){
                        $this->document_base_stock_update_instance->adjustable_items[$p_index]['expected_amount'] = $item['expected_amount'];
                    }
                }
                else{
                    $this->document_base_stock_update_instance->adjustable_items[] = array(
                        "expected_amount" => $item['expected_amount'],
                        "branch_item_id" => $item['branch_item_id'],
                        "additional_stock_id" => $item['additional_stock_id'],
                        "batch" => $item['batch'],
                        "warranty_serial" => $item['warranty_serial'],
                        "sync_data_index" => $index,
                    );
                }




                $document_base_stock_items = $array_instance->filter_in_array($this->document_base_stock_update_instance->stocks,array(
                    "branch_item_id" => $item['branch_item_id'],
                    "additional_stock_id" => $item['additional_stock_id'],
                    "batch" => $item['batch'],
                    "warranty_serial" => $item['warranty_serial'],
                ),true,false,true);

//                $document_base_stock_items_without_limit = $array_instance->filter_in_array($this->document_base_stock_update_instance->without_limit_stocks,array(
//                    "branch_item_id" => $item['branch_item_id'],
//                    "additional_stock_id" => $item['additional_stock_id'],
//                    "batch" => $item['batch'],
//                    "warranty_serial" => $item['warranty_serial'],
//                ),true,false,true);


//                $stock_amounts = array();
//                $net_total_stock = 0;
//
//                foreach ($document_base_stock_items as $istem){
//                    $stock_amounts[] = $istem['stock'];
//                    $net_total_stock += $istem['stock'];
//                }
//
//
//
//                $stock_amounts_without_limit = array();
//                $net_total_stock_without_limit = 0;
//
//                foreach ($document_base_stock_items_without_limit as $istem_without_limit){
//                    $stock_amounts_without_limit[] = $istem_without_limit['stock'];
//                    $net_total_stock_without_limit += $istem_without_limit['stock'];
//                }
//
//
//
//                $this->assistant->print_array(array(
//                    "expected_quantity" => $item['expected_amount'],
//                    "branch_item_id" => $item['branch_item_id'],
//                    "description" => $item['description'],
//                    "dbs_stock" => $stock_amounts,
//                    "net_total_stock" => $net_total_stock,
//
//                    "dbs_stock_without_limit" => $stock_amounts_without_limit,
//                    "net_total_stock_without_limit" => $net_total_stock_without_limit,
//
//                ));


                $this->document_base_stock_update_instance->sync_data[$index]['offset'] = $item['offset'] + $this->document_base_stock_update_instance->item_per_line;


                $have_pending = 0;
                $purchase_price = 0;
                $current_date = $this->assistant->time->text_date_time("Y-m-d",$this->time);
                $branch_item_instance = new BranchItem($this->assistant->crud->connection);
                $id_information_instance = new IdInformation();




                foreach ($document_base_stock_items as $dbsi => $document_base_stock_item){


                    if ($document_base_stock_item['stock'] > 0){
                        if ($this->settings->item_additional_fields['batch']['active'] and isset($_REQUEST['expire_date_validation'])){
                            if ($document_base_stock_item['expire_date'] < $current_date){
                                $batch_instance = new ItemBatch($this->assistant->crud->connection);
                                $batch_instance->update_properties($document_base_stock_item['batch']);
                                $error_message = "";
                                $branch_item_instance->update_properties_by_branch_item_id($document_base_stock_item['branch_item_id']);
                                if ($branch_item_instance->assigned){
                                    $error_message .= $branch_item_instance->item_name;
                                    if ($document_base_stock_item['additional_stock_id']){
                                        $additional_id_type = $id_information_instance->id_type_name($document_base_stock_item['additional_stock_id']);
                                        if ($additional_id_type == "combined_stock"){
                                            $additional_information = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_information($document_base_stock_item['additional_stock_id']);
                                            $error_message .= ' - '.$additional_information['size'];
                                            $error_message .= " - ".$additional_information['inventory_type'];
                                        }
                                        elseif ($additional_id_type == "branch_item_size"){
                                            $additional_information = (new BranchItemSize($this->assistant->crud->connection))->get_information($document_base_stock_item['additional_stock_id']);
                                            $error_message .= ' - '.$additional_information['size'];
                                        }
                                        elseif ($additional_id_type == "branch_item_inventory_type"){
                                            $additional_information = (new BranchItemInventoryType($this->assistant->crud->connection))->get_information($document_base_stock_item['additional_stock_id']);
                                            $error_message .= ' - '.$additional_information['inventory_type'];
                                        }
                                    }
                                    $error_message .= " expire at ". $this->assistant->time->text_date_time("Y-m-d ",$document_base_stock_item['expire_date']);

                                    if ($this->settings->item_additional_fields['batch']['active']) {
                                        $error_message .= ' batch: '.$batch_instance->batch;
                                    }

                                }
                                if ($error_message){
                                    $expire_errors[] = $error_message;
                                }
                            }
                        }


                        if ($document_base_stock_item['stock'] >= $item['expected_amount']){
                            $this->document_base_stock_update_instance->sync_data[$index]['expected_amount'] = 0;

                            $this->document_base_stock_update_instance->sync_data[$index]['adjustment_items'][] = array(
                                "id" => $document_base_stock_item['id'],
                                "amount" => $item['expected_amount'],
                            );



                            $this->document_base_stock_update_instance->total_adjusted++;
                            $purchase_price += $document_base_stock_item['rate'] * $item['expected_amount'];

                            $this->document_base_stock_update_instance->stocks[$dbsi]['stock'] = $document_base_stock_item['stock'] - $item['expected_amount'];
                            $item['expected_amount'] = 0;

                            $have_pending = 0;

                            //below line for clear item pending for stock match
                            $pending_index = $array_instance->filter_in_array($this->document_base_stock_update_instance->adjustable_items,array(
                                "branch_item_id" => $item['branch_item_id'],
                                "additional_stock_id" => $item['additional_stock_id'],
                                "batch" => $item['batch'],
                                "warranty_serial" => $item['warranty_serial'],
                                "sync_data_index" => $index,
                            ),true,false,true);
                            foreach ($pending_index as $p_index => $pending){
                                unset($this->document_base_stock_update_instance->adjustable_items[$p_index]);
                            }




                        }
                        else{


                            $this->document_base_stock_update_instance->sync_data[$index]['expected_amount'] = $item['expected_amount'] - $document_base_stock_item['stock'];

                            $this->document_base_stock_update_instance->sync_data[$index]['adjustment_items'][] = array(
                                "id" => $document_base_stock_item['id'],
                                "amount" => $document_base_stock_item['stock']
                            );

                            $purchase_price += $document_base_stock_item['rate'] * $document_base_stock_item['stock'];

                            $item['expected_amount'] = $item['expected_amount'] - $document_base_stock_item['stock'];

                            $this->document_base_stock_update_instance->stocks[$dbsi]['stock'] = 0;
                            unset($this->document_base_stock_update_instance->stocks[$dbsi]);

                            $have_pending = 1;


                            $pending_index = $array_instance->filter_in_array($this->document_base_stock_update_instance->adjustable_items,array(
                                "branch_item_id" => $item['branch_item_id'],
                                "additional_stock_id" => $item['additional_stock_id'],
                                "batch" => $item['batch'],
                                "warranty_serial" => $item['warranty_serial'],
                                "sync_data_index" => $index,
                            ),true,false,true);
                            foreach ($pending_index as $p_index => $pending){
                                $this->document_base_stock_update_instance->adjustable_items[$p_index]['expected_amount'] = $item['expected_amount'];
                            }


                        }

                        if (!$have_pending){
                            break;
                        }
                    }

                }

                $this->document_base_stock_update_instance->sync_data[$index]['purchase_price'] = $purchase_price;


            }
        }

        if ($expire_errors){
            throw new Exception("Some expired stock found! <br> ".join("<br>",$expire_errors));
        }


        

    }

    public function cogs_document_base_stock_adjustment(){


        $total_item = count($this->document_base_stock_update_instance->sync_data);
        if ($total_item){
            while (true){
                $this->cogs_data_prepare();
                $this->document_base_stock_update_instance->update();

                $this->document_base_stock_update_instance->loop++;

                if ( $total_item == $this->document_base_stock_update_instance->total_adjusted){
                    break;
                }
                if ($this->document_base_stock_update_instance->max_loop == $this->document_base_stock_update_instance->loop){
                    break;
                }

            }


        }
    }

    public function pending_stock_adjustment_checker(){
        $debugger = new Debugger();
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $array_instance = new ArrayAction();

        $total_item = count($this->document_base_stock_update_instance->sync_data);

//        $this->assistant->print_array($this->document_base_stock_update_instance->adjustable_items);
//        $this->assistant->print_array($this->document_base_stock_update_instance->sync_data);
//        throw new Exception("test");
        if ( $total_item != $this->document_base_stock_update_instance->total_adjusted){
            $stock_type_instance = new ItemStockType();
            $branch_instance = new Branch($this->assistant->crud->connection);
            $branch_instance->update_properties($this->branch_id);
            $id_information_instance = new IdInformation();

            $debugger->add_message('Document base stock not matched');
//            $debugger->add_message("Branch name: ".$branch_instance->name);
//            $debugger->add_message("Branch id: ".$branch_instance->branch_id);
//            $debugger->add_message("Accounts entry time: ".$this->time);

            /// error make by item name
            $branch_items_ids = array();
            foreach ($this->document_base_stock_update_instance->adjustable_items as $item){
                $branch_items_ids[] = $item['branch_item_id'];

            }

            $branch_item_sizes = array();
            if ($this->settings->item_additional_fields['size']['active']){
                $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
            }

            $branch_item_inventory_types = array();
            if ($this->settings->is_manufacture_switch_on()){
                $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types($this->branch_item_ids);
            }

            $combined_stocks = array();
            if ($this->settings->is_manufacture_switch_on() and $this->settings->item_additional_fields['size']['active']) {
                $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($this->branch_item_ids);
            }

            $stock_wise_data = array(
                "sizes" => $branch_item_sizes,
                "inventory_types" => $branch_item_inventory_types,
                "combined_stocks" => $combined_stocks,
            );

            $stock_items = $branch_item_instance->get_stocks($branch_items_ids);

            $batch_ids = array();
            $warranty_serial_ids = array();

            foreach ($this->document_base_stock_update_instance->adjustable_items as $adjustable_item){
                $batch_ids[] = $adjustable_item['batch'];
                $warranty_serial_ids[] = $adjustable_item['warranty_serial'];
            }

            $item_batches = array();
            if ($this->settings->item_additional_fields['batch']['active']) {
                $item_batches = (new ItemBatch($this->assistant->crud->connection))->get_multiple_item_batches($batch_ids);
            }

            $warranty_serials = array();
            if ($this->settings->item_warranty) {
                $warranty_serials = (new ItemWarrantySerial($this->assistant->crud->connection))->get_multiple_item_warranty_serials($warranty_serial_ids);
            }

            foreach ($this->document_base_stock_update_instance->adjustable_items as $adjustable_item){

                $stock_item = $array_instance->filter_in_array($stock_items,array(
                    "branch_item_id" => $adjustable_item['branch_item_id']
                ),false);

                $size_id = "";
                $inventory_id = "";

                $registry = $array_instance->query_in_array($this->document_base_stock_update_instance->sync_data,array(
                    "branch_item_id" => $adjustable_item['branch_item_id'],
                    "additional_stock_id" => $adjustable_item['additional_stock_id'],
                ));


                foreach ( ($registry['additional_service_ids'] ?? array()) as $additional_service_id){
                    if ($id_information_instance->id_type_name($additional_service_id) == "branch_item_size"){
                        $size_id = $additional_service_id;
                    }
                    if ($id_information_instance->id_type_name($additional_service_id) == "branch_item_inventory_type"){
                        $inventory_id = $additional_service_id;
                    }
                }

                $stock_ids = array(
                    "branch_item_size_id" => $size_id,
                    "branch_item_id" => $adjustable_item['branch_item_id'],
                    "branch_item_inventory_type_id" => $inventory_id,

                );



                $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$adjustable_item['expected_amount'],false);
                $message = $stock_validation['name']." need ".$this->assistant->number->amount($adjustable_item['expected_amount'])." ".$stock_item['unit_name']. "have ".$stock_item['stock'];
                if ($this->settings->item_additional_fields['batch']['active']) {
                    $batch_info = $array_instance->query_in_array($item_batches,array(
                        "id" => $adjustable_item['batch']
                    ));

                    $message .= " (batch: ";
                    $message .= $batch_info['batch'] ?? '';
                    $message .= ")";

                }

                if ($this->settings->item_warranty and $adjustable_item['warranty_serial']) {
                    $warranty_serial_info = $array_instance->query_in_array($warranty_serials,array(
                        "id" => $adjustable_item['warranty_serial']
                    ));

                    $message .= " (warranty serial: ";
                    $message .= $warranty_serial_info['warranty_serial'] ?? '';
                    $message .= ")";



                }

                $debugger->add_message($message);

            }



        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }



        return $debugger;
    }

    public function stock_notification_alert(){
        $debugger = new Debugger();
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $stock_type_instance = new ItemStockType();


        $branch_instance = new Branch($this->assistant->crud->connection);
        $branch_instance->update_properties($this->branch_id);
        $id_information_instance = new IdInformation();

        /// error make by item name

        $branch_item_sizes = array();
        if ($this->settings->item_additional_fields['size']['active']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }

        $branch_item_inventory_types = array();
        if ($this->settings->is_manufacture_switch_on()){
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types($this->branch_item_ids);
        }

        $combined_stocks = array();
        if ($this->settings->is_manufacture_switch_on() and $this->settings->item_additional_fields['size']['active']) {
            $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($this->branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes,
            "inventory_types" => $branch_item_inventory_types,
            "combined_stocks" => $combined_stocks,
        );

        $stock_items = $branch_item_instance->get_stocks($this->branch_item_ids);


        foreach ($stock_items as $stock_item){

            $registries = $array_instance->query_in_array($this->registries,array(
                "service_id" => $stock_item['branch_item_id'],
            ),true);
            foreach ($registries as $registry){
                $additional_service_ids = explode(',',$registry['additional_service_id']);

                $size_id = "";
                $inventory_id = "";

                foreach ( $additional_service_ids as $additional_service_id){
                    if ($id_information_instance->id_type_name($additional_service_id) == "branch_item_size"){
                        $size_id = $additional_service_id;
                    }
                    if ($id_information_instance->id_type_name($additional_service_id) == "branch_item_inventory_type"){
                        $inventory_id = $additional_service_id;
                    }
                }

                $stock_ids = array(
                    "branch_item_size_id" => $size_id,
                    "branch_item_id" => $stock_item['branch_item_id'],
                    "branch_item_inventory_type_id" => $inventory_id,

                );


                $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$registry['amount'],false);
                $message = "";
                if ($stock_item['min'] and $stock_validation['current_stock'] < $stock_item['min']){
                    $message = $stock_validation['name']." (lower stock out) found and minimum need ".$stock_item['min']."".$stock_item['unit_name'];
                }
                elseif ($stock_item['max'] and $stock_validation['current_stock'] > $stock_item['max']){
                    $message = $stock_validation['name']." (over stock in) found and max need ".$stock_item['max']."".$stock_item['unit_name'];
                }

                if ($message){
                    $debugger->add_message($message);
                }
            }
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }


    public function cogs_document_element_id(){
        $document_element_id = 0;

        if ($this->document_type_option_id == 7){
            $document_element_id = 71;
        }
        elseif ($this->document_type_option_id == 8){
            $document_element_id = 72;
        }
        elseif ($this->document_type_option_id == 10){
            $document_element_id = 70;

        }
        elseif ($this->document_type_option_id == 3){
            $document_element_id = 73;
        }
        elseif ($this->document_type_option_id == 4){
            $document_element_id = 74;
        }
        elseif ($this->document_type_option_id == 13){
            $document_element_id = 75;
        }
        elseif ($this->document_type_option_id == 14){//raw to finish
            $document_element_id = 50;
        }
        elseif ($this->document_type_option_id == 40){//raw to pipeline
            $document_element_id = 106;
        }
        elseif ($this->document_type_option_id == 41){// pipeline to finish
            $document_element_id = 112;
        }
        elseif ($this->document_type_option_id == 43){// refurbish to finish
            $document_element_id = 117;
        }
        return $document_element_id;
    }
    public function cogs_accounts_entry(){
        $debugger = new Debugger();
        $id_information_instance = new IdInformation();

        if ($this->document_base_stock_update_instance->sync_data){
            $array_instance = new ArrayAction();
            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($this->document_id);

            $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$this->settings->business_type_id,$this->branch_id,$this->document_type_option_id,false,$this->time);

            $document_element_id = $this->cogs_document_element_id();

            $id_information = new IdInformation();


            foreach ($this->document_base_stock_update_instance->sync_data as $item){
                ///only branch item not branch item size
                if ($id_information_instance->id_type_name($item['branch_item_id']) == 'branch_item' and $document_element_id){
                    // purchase account entry
                    $accounts_manager_instance->add_registry($document_element_id,$document_instance->receiver_id,$item['branch_item_id'],$item['purchase_price'],"Cost of goods sold price => ".$item['description'],join(",",$item['additional_service_ids']),join(",",$item['connector_ids']),$item['adjustment_quantity']);

                    //// if delivery challan
                    if ($this->document_type_option_id == 3){
                        $delivery_challan = new DeliveryChallan($this->assistant->crud->connection);
                        $delivery_challan->update_properties($this->document_id);

                        $sql = "line_purchase_price = line_purchase_price + :new_price 
                            where document_id = :document_id 
                            and branch_item_id = :branch_item_id
                            
                            ";
                        $sql_data = array(
                            ":new_price" => $item['purchase_price'],
                            ":branch_item_id" => $item['branch_item_id'],
                            ":document_id" => $delivery_challan->document_id_of,
                        );


                        foreach ($item['additional_service_ids'] as $line_additional_service_id){
                            if ($this->settings->item_additional_fields['size']['active'] and $this->settings->is_manufacture_switch_on()){
                                if ($id_information->id_type_name($line_additional_service_id) == 'combined_additional_stock'){
                                    $sql .= " and combined_stock_id = :combined_stock_id ";
                                    $sql_data['combined_stock_id'] = $line_additional_service_id;
                                }
                                break;
                            }
                            elseif ($this->settings->item_additional_fields['size']['active']){
                                if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_size'){
                                    $sql .= " and branch_item_size_id = :branch_item_size_id ";
                                    $sql_data['branch_item_size_id'] = $line_additional_service_id;
                                }
                                break;
                            }
                            elseif ($this->settings->is_manufacture_switch_on()){
                                if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_inventory_type'){
                                    $sql .= " and branch_item_inventory_type_id = :branch_item_inventory_type_id ";
                                    $sql_data['branch_item_inventory_type_id'] = $line_additional_service_id;
                                }
                                break;
                            }

                        }



                        $this->assistant->crud->modifier("invoice_sale_items",$sql,$sql_data);

                    }
                    //// if change
                    elseif ($this->document_type_option_id == 4){

                        $sql = "line_purchase_price = line_purchase_price + :new_price 
                            where document_id = :document_id 
                            and branch_item_id = :branch_item_id
                            
                            ";
                        $sql_data = array(
                            ":new_price" => $item['purchase_price'],
                            ":branch_item_id" => $item['branch_item_id'],
                            ":document_id" => $this->document_id,
                        );


                        foreach ($item['additional_service_ids'] as $line_additional_service_id){
                            if ($this->settings->item_additional_fields['size']['active'] and $this->settings->is_manufacture_switch_on()){
                                if ($id_information->id_type_name($line_additional_service_id) == 'combined_additional_stock'){
                                    $sql .= " and combined_stock_id = :combined_stock_id ";
                                    $sql_data['combined_stock_id'] = $line_additional_service_id;
                                }
                                break;
                            }
                            elseif ($this->settings->item_additional_fields['size']['active']){
                                if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_size'){
                                    $sql .= " and branch_item_size_id = :branch_item_size_id ";
                                    $sql_data['branch_item_size_id'] = $line_additional_service_id;
                                }
                                break;
                            }
                            elseif ($this->settings->is_manufacture_switch_on()){
                                if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_inventory_type'){
                                    $sql .= " and branch_item_inventory_type_id = :branch_item_inventory_type_id ";
                                    $sql_data['branch_item_inventory_type_id'] = $line_additional_service_id;
                                }
                                break;
                            }

                        }



                        $this->assistant->crud->modifier("invoice_delivery_change_out_items", $sql,$sql_data);

                    }
                    /// manufacture item materials
                    elseif ($this->document_type_option_id == 14 or $this->document_type_option_id == 40 or $this->document_type_option_id == 41 or $this->document_type_option_id == 43){

                        $sql = "line_purchase_price = line_purchase_price + :new_price 
                            where document_id = :document_id 
                            and branch_item_id = :branch_item_id
                            
                            ";
                        $sql_data = array(
                            ":new_price" => $item['purchase_price'],
                            ":branch_item_id" => $item['branch_item_id'],
                            ":document_id" => $this->document_id,
                        );


                        foreach ($item['additional_service_ids'] as $line_additional_service_id){
                            if ($this->settings->item_additional_fields['size']['active'] and $this->settings->is_manufacture_switch_on()){
                                if ($id_information->id_type_name($line_additional_service_id) == 'combined_additional_stock'){
                                    $sql .= " and combined_stock_id = :combined_stock_id ";
                                    $sql_data['combined_stock_id'] = $line_additional_service_id;
                                }
                                break;
                            }
                            elseif ($this->settings->item_additional_fields['size']['active']){
                                if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_size'){
                                    $sql .= " and branch_item_size_id = :branch_item_size_id ";
                                    $sql_data['branch_item_size_id'] = $line_additional_service_id;
                                }
                                break;
                            }
                            elseif ($this->settings->is_manufacture_switch_on()){
                                if ($id_information->id_type_name($line_additional_service_id) == 'branch_item_inventory_type'){
                                    $sql .= " and branch_item_inventory_type_id = :branch_item_inventory_type_id ";
                                    $sql_data['branch_item_inventory_type_id'] = $line_additional_service_id;
                                }
                                break;
                            }

                        }
                        $table_name = "";
                        if ($this->document_type_option_id == 14){
                            $table_name = "manufacture_raw_to_finish_goods_material_items";
                        }
                        elseif ($this->document_type_option_id == 40){
                            $table_name = "manufacture_raw_to_pipeline_material_items";
                        }
                        elseif ($this->document_type_option_id == 41){
                            $table_name = "manufacture_pipeline_to_finish_goods_material_items";
                        }
                        elseif ($this->document_type_option_id == 43){
                            $table_name = "manufacture_refurbished_to_finish_goods_material_items";
                        }

                        $this->assistant->crud->modifier($table_name, $sql,$sql_data);

                    }


                }

                //// subjective amount replace by purchase price update of document element record for cost goods sold when delete reverse
                foreach ($array_instance->filter_in_array($this->registries,array(
                    "document_element_id" => $item['document_element_id'],
                    "service_id" => $item['branch_item_id'],
                    "additional_service_id" => join(",",$item['additional_service_ids']),
                    "connector_id" => join(",",$item['connector_ids']),
                ),true,false,true) as $index => $map_item){

                    $subjective_amount = 0;
                    if($this->assistant->number->is_divisional($item['purchase_price'],$item['adjustment_quantity'])){
                        $subjective_amount = $item['purchase_price'] / $item['adjustment_quantity'];
                    }
                    $this->registries[$index]['subjective_amount'] = $subjective_amount;

                }



            }
            $response = $accounts_manager_instance->execute();
            if (!$response->status){
                $debugger->merge_issues_from_other($response);
            }
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }
    
    public function reverse_cogs(){
        $debugger = new Debugger();

        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$this->settings->business_type_id,$this->branch_id,$this->document_type_option_id,false,$this->time);
        foreach ($this->anti_cogs_registries as $registry){
            $accounts_manager_instance->add_registry(
                $registry['document_element_id'],
                $registry['user_id'],$registry['service_id'],
                $registry['amount'],
                "Reverse Cost of goods sold price ".$registry['description'],
                $registry['additional_service_id'],$registry['connector_id'],
                $registry['subjective_amount'],
                $registry['secondary_alternate_account_id'],
                $registry['tag'],
                $registry['expire_date'],
                $registry['batch']
            );

        }

        $response = $accounts_manager_instance->execute();
        if (!$response->status){
            $debugger->merge_issues_from_other($response);
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }
    
    public function insert_accounts(){
        $accounts_instance = new Accounts($this->assistant->crud->connection);
        foreach ($this->accounts_entries as $entry){
            if ($this->assistant->number->amount($entry['amount'])){
                $accounts_instance->document_id = $entry['document_id'];
                $accounts_instance->branch_id = $entry['branch_id'];
                $accounts_instance->time = $entry['time'];
                $accounts_instance->subjective_amount = $this->assistant->number->amount($entry['subjective_amount']);
                $accounts_instance->ending_balance_calculate = $this->assistant->number->amount($entry['ending_balance_calculate']);
                $accounts_instance->active = $entry['active'];
                $accounts_instance->transaction_type = $entry['transaction_type'];
                $accounts_instance->transaction_method = $entry['transaction_method'];

                $accounts_instance->user_id = $entry['user_id'];
                $accounts_instance->service_id = $entry['service_id'];
                $accounts_instance->additional_service_id = $entry['additional_service_id'];
                $accounts_instance->connector_id = $entry['connector_id'];

                $accounts_instance->amount = $this->assistant->number->amount($entry['amount']);
                $accounts_instance->account_id = $entry['account_id'];
                $accounts_instance->description = $entry['description'];
                $accounts_instance->document_element_id = $entry['document_element_id'];
                $accounts_instance->create();
            }

        }
    }

    public function insert_document_element_transaction(){
        $document_element_transaction_instance = new DocumentElementTransaction($this->assistant->crud->connection);
        foreach ($this->registries as $registry){
            if ($this->assistant->number->amount($registry['amount'])){
                $document_element_transaction_instance->document_id = $this->document_id;
                $document_element_transaction_instance->branch_id = $this->branch_id;
                $document_element_transaction_instance->time = $this->time;
                $document_element_transaction_instance->subjective_amount = $this->assistant->number->amount($registry['subjective_amount']);
                $document_element_transaction_instance->amount = $this->assistant->number->amount($registry['amount']);
                $document_element_transaction_instance->description = $registry['description'];
                $document_element_transaction_instance->document_element_id = $registry['document_element_id'];
                $document_element_transaction_instance->secondary_alternate_account_id = $registry['secondary_alternate_account_id'];

                $document_element_transaction_instance->user_id = $registry['user_id'];
                $document_element_transaction_instance->additional_service_id = $registry['additional_service_id'];
                $document_element_transaction_instance->service_id = $registry['service_id'];
                $document_element_transaction_instance->connector_id = $registry['connector_id'];

                $document_element_transaction_instance->business_category_type = $this->business_category_type;
                $document_element_transaction_instance->document_type_option_id = $this->document_type_option_id;
                $document_element_transaction_instance->tag = $registry['tag'];
                $document_element_transaction_instance->expire_date = $registry['expire_date'];
                $document_element_transaction_instance->batch = $registry['batch'];
                $document_element_transaction_instance->warranty_serial = $registry['warranty_serial'];
                $document_element_transaction_instance->create();
            }

        }
    }


    public function change_accounts_last_updates(){
        $array_instance = new ArrayAction();
        $accounts_last_update_instance = new AccountsLastUpdate($this->assistant->crud->connection);
        $accounts_head_instance = new AccountHead($this->assistant->crud->connection);
        $accounts_heads = $accounts_head_instance->get_accounts_parent_names($this->account_ids,$this->business_type_id);
        $account_alternate_names = new AccountsAlternativeName();
        $assets_names = $account_alternate_names->assets_names;
        $expense_names = $account_alternate_names->expense_names;
        foreach ($this->account_ids as $account_id){
            $account = $array_instance->query_in_array($accounts_heads,array(
                "id" => $account_id
            ));

            if ($account){
                foreach ($this->user_ids as $user_id){
                    foreach ($this->branch_item_ids as $branch_item_id) {
                        foreach ($this->connector_ids as $connector_id) {
                            foreach ($this->additional_service_ids as $additional_service_id) {
                                foreach (array_unique(array($this->branch_id, "")) as $branch_id) {
                                    foreach ($this->transaction_methods as $transaction_method) {

                                        //policy 1
                                        $filter_array = array(
                                            "account_id" => $account_id,
                                            "transaction_method" => $transaction_method,
                                            "additional_service_id" => $additional_service_id,
                                            "connector_id" => $connector_id,
                                        );

                                        if ($branch_id) {
                                            $filter_array['branch_id'] = $branch_id;
                                        }
                                        if ($user_id) {
                                            $filter_array['user_id'] = $user_id;
                                        }
                                        if ($branch_item_id) {
                                            $filter_array['service_id'] = $branch_item_id;
                                        }

//
                                        $filter_entries = $array_instance->query_in_array($this->accounts_entries, $filter_array, true);


                                        $total_debit = 0;
                                        $total_credit = 0;
                                        $total_subjective_amount = 0;
                                        $balance = 0;

                                        if (
                                            strlen($array_instance->index_number_in_list($assets_names, strtolower($account['grand_parent_name']))) or
                                            strlen($array_instance->index_number_in_list($expense_names, strtolower($account['grand_parent_name'])))
                                        ) {
                                            foreach ($filter_entries as $entry) {
                                                if ($entry['transaction_type'] == "debit") {
                                                    $total_debit += $entry['amount'];
                                                    $balance += $entry['amount'];
                                                    $total_subjective_amount += $entry['subjective_amount'];
                                                } else {
                                                    $total_credit += $entry['amount'];
                                                    $balance -= $entry['amount'];
                                                    $total_subjective_amount -= $entry['subjective_amount'];
                                                }

                                            }
                                        } else {
                                            foreach ($filter_entries as $entry) {
                                                if ($entry['transaction_type'] == "credit") {
                                                    $total_credit += $entry['amount'];
                                                    $balance += $entry['amount'];
                                                    $total_subjective_amount += $entry['subjective_amount'];
                                                } else {
                                                    $total_debit += $entry['amount'];
                                                    $balance -= $entry['amount'];
                                                    $total_subjective_amount -= $entry['subjective_amount'];
                                                }

                                            }
                                        }


                                        $accounts_last_update_instance->branch_id = $branch_id;
                                        $accounts_last_update_instance->user_id = $user_id;
                                        $accounts_last_update_instance->account_id = $account_id;
                                        $accounts_last_update_instance->service_id = $branch_item_id;
                                        $accounts_last_update_instance->additional_service_id = $additional_service_id;
                                        $accounts_last_update_instance->connector_id = $connector_id;


                                        $accounts_last_update_instance->update_properties($account_id, $branch_id, $user_id,$branch_item_id, $additional_service_id,$connector_id);

                                        if (!$accounts_last_update_instance->assigned) {
                                            $accounts_last_update_instance->add();
                                        }

                                        $balance = $this->assistant->number->amount($balance, 2);
                                        $total_credit = $this->assistant->number->amount($total_credit, 2);
                                        $total_debit = $this->assistant->number->amount($total_debit, 2);
                                        $total_subjective_amount = $this->assistant->number->amount($total_subjective_amount, 2);

                                        if ($transaction_method == "accural") {
                                            $accounts_last_update_instance->increase_values($balance, 0, 0, $total_credit, 0, 0, $total_debit, 0, 0,$total_subjective_amount);
                                        } elseif ($transaction_method == "cash_equivalent") {
                                            $accounts_last_update_instance->increase_values(0, $balance, 0, 0, $total_credit, 0, 0, $total_debit, 0,0);
//
                                        } elseif ($transaction_method == "cash") {
                                            /// cash equivalent will be updated positively
                                            $accounts_last_update_instance->increase_values(0, 0, $balance, 0, 0, $total_credit, 0, 0, $total_debit,0);
//
                                        }

                                    }
                                }
                            }
                        }
                    }


                }


            }
            else{
//                throw new Exception("Account head not found");
            }

        }

    }

    public function insert_accounts_ending_balances(){
        $accounts_last_update_instance = new AccountsLastUpdate($this->assistant->crud->connection);
        $ending_balance_instance = new AccountsEndingBalance($this->assistant->crud->connection);


        foreach ($this->account_ids as $account_id){
            foreach ($this->user_ids as $user_id){
                foreach ($this->additional_service_ids as $additional_service_id){
                    foreach ($this->branch_item_ids as $branch_item_id) {
                        foreach ($this->connector_ids as $connector_id) {
                            foreach (array_unique(array($this->branch_id, "")) as $branch_id) {
                                $accounts_last_update_instance->update_properties($account_id, $branch_id, $user_id,$branch_item_id, $additional_service_id,$connector_id);

                                if ($accounts_last_update_instance->assigned) {
                                    $ending_balance_instance->update_properties($branch_id, $user_id,$branch_item_id, $account_id, $this->assistant->time->text_date_time("Y-m-d", $this->time), $additional_service_id,$connector_id);
                                    $ending_balance_instance->branch_id = $branch_id;
                                    $ending_balance_instance->account_id = $account_id;
                                    $ending_balance_instance->user_id = $user_id;
                                    $ending_balance_instance->service_id = $branch_item_id;
                                    $ending_balance_instance->additional_service_id = $additional_service_id;
                                    $ending_balance_instance->connector_id = $connector_id;
                                    $ending_balance_instance->time = $this->time;


                                    $ending_balance_instance->cash_balance = $accounts_last_update_instance->cash_balance;
                                    $ending_balance_instance->total_cash_balance_credit = $accounts_last_update_instance->total_cash_balance_credit;
                                    $ending_balance_instance->total_cash_balance_debit = $accounts_last_update_instance->total_cash_balance_debit;

                                    $ending_balance_instance->accural_balance = $accounts_last_update_instance->accural_balance;
                                    $ending_balance_instance->total_accural_balance_credit = $accounts_last_update_instance->total_accural_balance_credit;
                                    $ending_balance_instance->total_accural_balance_debit = $accounts_last_update_instance->total_accural_balance_debit;

                                    $ending_balance_instance->cash_equivalent_balance = $accounts_last_update_instance->cash_equivalent_balance;
                                    $ending_balance_instance->total_cash_equivalent_balance_credit = $accounts_last_update_instance->total_cash_equivalent_balance_credit;
                                    $ending_balance_instance->total_cash_equivalent_balance_debit = $accounts_last_update_instance->total_cash_equivalent_balance_debit;
                                    $ending_balance_instance->subjective_amount = $accounts_last_update_instance->subjective_amount;

                                    $ending_balance_instance->assign();


                                }

                            }
                        }
                    }
                }


            }
        }

    }


    public function execute(){
        $debugger = new Debugger();
        $this->prepare_accounts_data();
//        if ($this->business_type_id == $this->settings->stock_business_type_id) {
//            $this->assistant->print_line("------------------------------------------------accounts data preparing-----------------------------------------------");
//        }
        new MysqlTransaction(function ($transaction) use(&$debugger){

            $this->insert_accounts();
            if ($this->business_type_id == $this->settings->stock_business_type_id){
                $this->cogs_document_base_stock_adjustment();
            }



            $this->change_accounts_last_updates();
            $this->insert_accounts_ending_balances();

            if ($this->business_type_id == $this->settings->stock_business_type_id){
                if ($this->cogs_generate){
                    $cogs_result = $this->cogs_accounts_entry();
                    if (!$cogs_result->status){
                        $debugger->merge_issues_from_other($cogs_result);
                    }
                }

                $check = $this->pending_stock_adjustment_checker();
                if (!$check->status){
                    $debugger->merge_issues_from_other($check);
                }

                if ($this->anti_cogs_registries){
                    $reverse_cogs = $this->reverse_cogs();
                    if (!$reverse_cogs->status){
                        $debugger->merge_issues_from_other($reverse_cogs);
                    }
                }

                if ($this->settings->item_additional_fields['stock_alert']['active']  and isset($_REQUEST['stock_alert_validation'])){
                    $notification_alert = $this->stock_notification_alert();
                    if (!$notification_alert->status){
                        $debugger->merge_issues_from_other($notification_alert);
                    }
                }

                //// below code will be deleted
//                $account_last_update = new AccountsLastUpdate($this->assistant->crud->connection);
//                $document_base_stock = new DocumentBaseStock($this->assistant->crud->connection);
//
//                $stock_account = (new AccountsMask($this->assistant->crud->connection))->get_stock_account();
//
//
//                foreach ($this->registries as $registry){
//                    $account_last_update->update_properties($stock_account,$this->branch_id,"",$registry['service_id'],"","");
//                    $net_stock = $document_base_stock->get_net_stock($registry['service_id'],$this->branch_id);
//                    $this->assistant->print_array(array_merge($registry,array(
//                        "accurale_balace" => $account_last_update->accural_balance,
//                        "stock" => $net_stock,
//                        "stock_account" => $stock_account,
//                    )));
//                    if ($net_stock != $account_last_update->accural_balance){
//
//                        throw new Exception("Dose not matched");
//                    }
//                }

//                if (!$debugger->issue_found()){
//
//
//
//                throw new Exception("test failed");
//
//                }

            }



            if ($this->element_transaction_record){
                $this->insert_document_element_transaction();
            }


            if (!$debugger->issue_found()){
                /// if any exception not fire
                $transaction->status = 1;
                $debugger->status = 1;
            }


        },function ($transaction) use(&$debugger){
//            $this->assistant->print_line("accounts execution transaction error ".$transaction->error);

            $debugger->add_error($transaction->error);
            $debugger->status = 0;
        },$this->assistant->crud->connection);

        return $debugger;
    }

}

