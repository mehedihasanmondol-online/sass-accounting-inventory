<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 10:21 AM
 */

class Document
{
    public $model;
    public $assistant;

    use \App\Document\Model\DocumentTrait;

    public $assigned = 0;

    public function __construct($connection=null)
    {
        $this->model = new App\Document\Model\Document();
        $this->assistant = new CommonAssistant($connection);
    }
    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Document\Model\DocumentView());
        $sql = "
        where documents.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("documents",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        return true;

    }
    
    public function update_properties_by_member_id($member_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Document\Model\DocumentView());
        $sql = "
        where documents.member_id = :member_id";
        $data = array(
            ":member_id" => $member_id,
        );

        $result = $this->assistant->crud->retriever("documents",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        return true;

    }


    public function get_unpaid_documents($receiver_id,$document_type_option_id=0){
        $columns = $this->assistant->crud->columns_by_model(new App\Document\Model\DocumentUnpaidView());
        $join_unpaid_ids = $this->assistant->crud->sql_in_maker(array(0,2));
        $sql = "
        where documents.receiver_id = :receiver_id and documents.branch_id = :branch_id and documents.active = :active and documents.payment_status in($join_unpaid_ids)";
        $data = array(
            ":active" => 1,
            ":receiver_id" => $receiver_id,
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );

        if ($document_type_option_id){
            $sql .= " and type_option = :type_option ";
            $data[':type_option'] = $document_type_option_id;
        }

        return $this->assistant->crud->retriever("documents",$columns,$sql,$data,true);


    }

    public function get_user_documents($receiver_id,$document_type_option,$document_type){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $document_type_instance = new DocumentType();
        $document_type_option_data = $array_instance->query_in_array($document_type_instance->get_type_options(),array(
            "label" => $document_type_option
        ));
        $document_type_option_id = $document_type_option_data['id'] ?? 0;

        $columns = $this->assistant->crud->columns_by_model(new App\Document\Model\DocumentSuggestView());
        $sql = "
        where documents.receiver_id = :receiver_id and documents.branch_id = :branch_id and documents.active = :active ";
        $data = array(
            ":active" => 1,
            ":receiver_id" => $receiver_id,
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );

        $sql .= " and type_option = :type_option ";
        $data[':type_option'] = $document_type_option_id;

        $debugger->data = $this->assistant->crud->retriever("documents",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['type_option'] = $document_type_option;
            $debugger->data[$index]['type'] = $document_type;
        }

        $description = "";


        if ((new IdInformation())->id_type_name($receiver_id) == "vendor"){
            $customer_instance = new Vendor($this->assistant->crud->connection);
            $customer_instance->update_properties($receiver_id);
            if ($customer_instance->balance >= 0){
                $description .= "Balance: ".$customer_instance->balance;
            }
            else{
                $description .= "Due: ".abs($customer_instance->balance);
            }
        }
        else{
            $customer_instance = new Customer($this->assistant->crud->connection);
            $customer_instance->update_properties($receiver_id);
            if ($customer_instance->balance >= 0){
                $description .= "Balance: ".$customer_instance->balance;
            }
            else{
                $description .= "Due: ".abs($customer_instance->balance);
            }
        }


        $debugger->add_property('description',$description);
        $debugger->status = 1;
        return $debugger;

    }



    public function get_first_entry_date(){
        $sql = " limit 1";
        $result = $this->assistant->crud->retriever("documents","date(documents.time) as date",$sql);
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $sql = "  order by documents.time desc limit 1";

        $result = $this->assistant->crud->retriever("documents","date(documents.time) as date",$sql);
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_action_reminder_first_entry_date(){
        $sql = " order by reminder_date asc limit 1 ";
        $result = $this->assistant->crud->retriever("documents","documents.reminder_date as date",$sql);
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_action_reminder_last_entry_date(){
        $sql = "  order by documents.reminder_date desc limit 1";

        $result = $this->assistant->crud->retriever("documents","documents.reminder_date as date",$sql);
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_reminder_data($document_id){
        $sql = " where document_id = :document_id";

        return $this->assistant->crud->retriever("documents",
            $this->assistant->crud->columns_by_model(new App\Document\Model\DocumentReminderView())
            ,$sql,array(
                ":document_id" => $document_id
            ));

    }




    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("documents");
        try{
            $data_table->column_update("creator_name","profiles.name");
            $data_table->column_update("status","documents.payment_status");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Document\Model\DocumentDashboardView());

        $sql = " left join profiles on profiles.user_id = documents.creator_id 
        where documents.active != :delete and date(documents.time) = :date 
         ";

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();

        if ($settings->dashboard_only_logged_branch){
            $join_branch_ids = $this->assistant->crud->sql_in_maker(array($this->assistant->client->logged_branch_id()));
            $sql .= " and documents.branch_id in($join_branch_ids) ";
        }
        else{
            $logged_user_type = $this->assistant->client->logged_user_type();
            if ($logged_user_type and $logged_user_type == "admin"){
                $branch_ids = (new Access($this->assistant->crud->connection))->my_permitted_branches();
                $join_branch_ids = $this->assistant->crud->sql_in_maker($branch_ids);
                $sql .= " and documents.branch_id in($join_branch_ids) ";
            }
        }




        $sql .= " and $data_table->like_sql 
         $data_table->order_sql ";


        $data = array(
            ":delete" => 2,
            ":date" => date('Y-m-d'),
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $document_status_definition = new DocumentStatusDefinition();
        $array_instance = new ArrayAction();
        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            $document_type_option = $this->document_type_option_info($item['type'],$item['type_option']);
            $debugger->data['data'][$index]['type_option'] = $document_type_option->type_label == 'payment' ? 'Payment' : $document_type_option->type_option_name;

            $status_array = array();
            if ($array_instance->query_in_array($document_type_option->switches,array("label" => "payment"))){
                $status_array[] = $document_status_definition->payment_status[$item['payment_status']];
            }
            if ($array_instance->query_in_array($document_type_option->switches,array("label" => "delivery"))){
                $status_array[] = $document_status_definition->delivery_status[$item['delivery_status']];
            }
            if ($array_instance->query_in_array($document_type_option->switches,array("label" => "confirm"))){
                $status_array[] = $document_status_definition->requisition_status[$item['requisition_status']];
            }



            $status = join(" - ",$status_array);
            $debugger->data['data'][$index]['status'] = $status;
        }
        $debugger->status = 1;
        return $debugger;

    }
    public function get_action_reminders($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $status = $requirement['status'] ?? '';
        $document_type_id = $requirement['document_type_id'] ?? '';
        $document_type_option_id = $requirement['document_type_option_id'] ?? '';


        $columns = $this->assistant->crud->columns_by_model(new \App\Document\Model\DocumentActionReminderReportView());
        $sql = " left join document_notes on document_notes.document_id = documents.document_id 
        where  documents.active != :delete and documents.reminder_date != :blank_date ";
        $data = array(
            ":delete" => 2,
            ":blank_date" => "0000-00-00",
        );

        if ($start_date){
            $sql .= " and documents.reminder_date>=:start_date ";
            $data[':start_date'] = $start_date;

        }

        if ($end_date){
            $sql .= " and documents.reminder_date<=:end_date ";
            $data[':end_date'] = $end_date;

        }

        if ($branch_id){
            $sql .= " and documents.branch_id = :branch_id ";
            $data[':branch_id'] = $branch_id;

        }

        if ($document_type_id){
            $sql .= " and documents.type = :type ";
            $data[':type'] = $document_type_id;

        }

        if ($status and $status != 'Expired'){
            $sql .= " and documents.reminder_status = :reminder_status ";
            $data[':reminder_status'] = $status;
        }

        if ($status == 'Expired'){
            $sql .= " and documents.reminder_date < :current_date and documents.reminder_status = :pending";
            $data[':current_date'] = date("Y-m-d");
            $data[':pending'] = "Pending";
        }



        if ($document_type_option_id){
            $sql .= " and documents.type_option = :type_option ";
            $data[':type_option'] = $document_type_option_id;

        }

        $sql .= " order by documents.time desc ";

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("documents",$columns,$sql,$data,true);
        $document_types = (new DocumentType($this->assistant->crud->connection))->document_types;
        $array_instance = new ArrayAction();
        $current_date = date("Y-m-d");
        foreach ($debugger->data as $index => $item){
            $type_label = "";
            $type_option_label = "";
            $document_type = $array_instance->query_in_array($document_types,array(
                "id" => $item['type']
            ));
            if ($document_type){
                $type_label = $document_type['label'];
                $option = $array_instance->query_in_array($document_type['options'],array(
                    "id" => $item['type_option']
                ));
                if ($option){
                    $type_option_label = $option['label'];
                }
            }
            $debugger->data[$index]['type'] = $type_label;
            $debugger->data[$index]['type_option'] = $type_option_label;
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            $debugger->data[$index]['reminder_date'] = $this->assistant->time->text_date_time('j M, Y ',$item['reminder_date']." 00:00:00");
            if ($item['reminder_date'] < $current_date and $item['reminder_status'] == "Pending"){
                $debugger->data[$index]['reminder_status'] = "Expired";
            }
        }

        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        return $debugger;

    }

    public function create(){
        //save document
        $this->assistant->crud->creator("documents",$this->assistant->crud->prepare_insert_data($this->model,$this));

        $this->id = $this->assistant->crud->last_insert_id();
    }


    public function create_document($document_type_id,$document_type_option_id,$branch_id,$receiver_id){
        $settings = new Setting($this->assistant->crud->connection);
        $string_instance = new StringAction();

        $id_maker_instance = new IdMaker($this->assistant->crud->connection);
        $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);

        $prefix = "";
        $id_type_name = $document_type_id.$document_type_option_id;
        $document_type_info = $this->document_type_option_info($document_type_id,$document_type_option_id);



        if ($document_type_info){

            $name = $document_type_info->type_name;

            $name .= " ".$document_type_info->type_option_name;
            $prefix = $string_instance->short_form_of_sentence($name);
        }

        /// new member id prefix add dynamically
        $member_id_maker_instance->member_id_prefix[$id_type_name] = $prefix;

        $id_maker_instance->create("document",$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_row_id(),$document_type_option_id);
        $member_id_maker_instance->create($id_type_name,$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_row_id());

        /// prepare data for document
        $this->branch_id = $branch_id;
        $this->receiver_id = $receiver_id;
        $this->creator_id = $this->assistant->client->logged_user_id();
        $this->member_id = $member_id_maker_instance->generated_id;
        $this->document_id = $id_maker_instance->generated_id;
        $this->type = $document_type_id;
        $this->type_option = $document_type_option_id;
        $this->time = $this->assistant->time->current_time_stamp();

        if (isset($_REQUEST['action_reminder_switch'])){
            $validation_instance = new DataValidator();
            $rules = [
                'reminder_date' => 'required|date',
                'reminder_status' => 'required',
                'note' => 'required',
            ];

            $validation = $validation_instance->validate($rules,array());
            if (!$validation->status){
                $debugger = new Debugger();
                $debugger->messages = $validation->messages;
                $debugger->create_server_response();

            }

            $this->reminder_date = $_REQUEST['reminder_date'];
            $this->reminder_status = $_REQUEST['reminder_status'];
        }


        if ($settings->form_issue_date_is_current_date and isset($_REQUEST['issue_date'])){
            $this->time = $_REQUEST['issue_date']." ".date("H:i:s");
        }
        $this->active = 1;
        $this->create();

        return new DocumentMeta($id_maker_instance->generated_id,$member_id_maker_instance->generated_id);
    }

    public function document_type_option_info($document_type_id,$document_type_option_id){
        $array_instance = new ArrayAction();
        $document_type_info = null;
        if ($document_type_id == 1){
            $document_type_info = (new InvoiceType())->get_meta();
        }
        elseif($document_type_id == 2){
            $document_type_info = (new BillType())->get_meta();
        }
        elseif($document_type_id == 3){
            $document_type_info = (new RequisitionType())->get_meta();
        }
        elseif($document_type_id == 4){
            $document_type_info = (new ManufactureType())->get_meta();
        }
        elseif($document_type_id == 5){
            $document_type_info = (new ReceiptType())->get_meta();
        }
        elseif($document_type_id == 6){
            $document_type_info = (new OpeningBalanceType())->get_meta();
        }
        elseif($document_type_id == 7){
            $document_type_info = (new PaymentType())->get_meta();
        }
        elseif($document_type_id == 8){
            $document_type_info = (new TransferType())->get_meta();
        }
        elseif($document_type_id == 9){
            $document_type_info = (new PayrollType())->get_meta();
        }




        $type_name = "";
        $type_label = "";
        $type_option_name = "";
        $type_option_label = "";
        $type_option_elements = array();
        $type_option_switches = array();
        if ($document_type_info){
            $type_name = $document_type_info['name'];
            $type_label = $document_type_info['label'];

            $type_option = $array_instance->query_in_array($document_type_info['options'],array(
                'id' => $document_type_option_id
            ));
            if ($type_option){
                $type_option_name = $type_option['name'];
                $type_option_label = $type_option['label'];
                $type_option_elements = $type_option['options'];
                $type_option_switches = $type_option['switches'];
            }

        }
        return new DocumentTypeOptionInfoMeta($type_name,$type_option_name,$type_label,$type_option_label,$type_option_elements,$type_option_switches);
    }
    public function update_delivery_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "delivery_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }
    public function update_check_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "check_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }
    public function update_payment_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "payment_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }

    public function update_receiver_id($document_id,$receiver_id){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "receiver_id" => $receiver_id
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }

    public function update_requisition_status($document_id,$status){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "requisition_status" => $status
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }

    public function update_fields($document_id,$fields){
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => $fields,
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }



    public function delete($document_id){
        $this->update_properties($document_id);
        if ($this->active == 2){
            throw new Exception("Document already deleted");
        }
        return $this->assistant->crud->modifier("documents","where document_id = :document_id",array(
            "updates" => array(
                "active" => 2
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }


    public function document_maintainer_info($receiver_id,$creator_id,$check_user_id,$sale_person_id,$branch_id=null){
        $data = array(
            "receiver_company_name" => "",
            "receiver_company_bangla_name" => "",
            "receiver_contact_person" => "",
            "receiver_mobile_number" => "",
            "receiver_address" => "",
            "receiver_email" => "",
            "receiver_member_id" => "",
            "receiver_address_in_english" => "",

            "sender_company_name" => "",
            "sender_company_bangla_name" => "",
            "sender_contact_person" => "",
            "sender_mobile_number" => "",
            "sender_address" => "",


            "sale_person_name" => "",
            "sale_person_mobile" => "",

            "check_user_name" => "",
            "check_user_signature" => "",
            "check_user_signature_switch" => 0,

            "creator_user_name" => "",
            "creator_user_mobile" => "",
            "creator_user_email" => "",
            "creator_user_signature" => "",
            "creator_user_signature_switch" => 0,

            "branch_name" => "",
            "branch_address" => "",
            "branch_banner_switch" => 0,
            "branch_footer_banner_switch" => 0,

        );

        if ($sale_person_id){
            $data = array_merge($data,(new Profile($this->assistant->crud->connection))->get_document_sale_person($sale_person_id));
        }
        if ($check_user_id){
            $data = array_merge($data,(new Profile($this->assistant->crud->connection))->user_document_check_info($check_user_id));
        }
        if ($creator_id){
            $data = array_merge($data,(new Profile($this->assistant->crud->connection))->user_document_creator_info($creator_id));
        }
        if ($receiver_id){
            $id_information_instance = new IdInformation();
            $id_type_name = $id_information_instance->id_type_name($receiver_id);
            if ($id_type_name == "customer"){
                $data = array_merge($data,(new Customer($this->assistant->crud->connection))->customer_document_data($receiver_id));
            }
            elseif ($id_type_name == "store"){
                $data = array_merge($data,(new Store($this->assistant->crud->connection))->store_document_data($receiver_id));
            }
            elseif ($id_type_name == "distributor"){
                $data = array_merge($data,(new Distributor($this->assistant->crud->connection))->distributor_document_data($receiver_id));
            }
            elseif ($id_type_name == "referrer"){
                $data = array_merge($data,(new Referrer($this->assistant->crud->connection))->referrer_document_data($receiver_id));
            }
            elseif ($id_type_name == "admin"){
                $data = array_merge($data,(new Admin($this->assistant->crud->connection))->admin_document_data($receiver_id));
            }

            else{
                $data = array_merge($data,(new Vendor($this->assistant->crud->connection))->vendor_document_data($receiver_id));
            }


        }


        if ($branch_id){
            $data = array_merge($data,(new Branch($this->assistant->crud->connection))->branch_document_data($branch_id));
        }
        $data['branch_banner_switch'] = intval($data['branch_banner_switch']);
        $data['branch_footer_banner_switch'] = intval($data['branch_footer_banner_switch']);
        return $data;

    }



}