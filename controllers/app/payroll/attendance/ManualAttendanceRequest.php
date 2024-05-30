<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:35 PM
 */

class ManualAttendanceRequest
{
    public $model;
    public $assistant;

    use \App\ManualAttendanceRequest\Model\ManualAttendanceRequestTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 66;
    public $document_type_id = 9;

    public $table_name = "manual_attendance_requests";

    public $users = array();
    public $user_ids = array();
    public $user_names = array();

    public $edit_ManualAttendanceRequest_info;

    public $selected_user_ids = array();

    public $assigned = 0;
    public $institute_id = '';
    public $branch_id = '';

    public function __construct($connection = null)
    {
        $this->model = new App\ManualAttendanceRequest\Model\ManualAttendanceRequest();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendanceRequest\Model\ManualAttendanceRequestView());
        $sql = "left join documents on documents.document_id = manual_attendance_requests.document_id 
        where manual_attendance_requests.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("manual_attendance_requests",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function update_properties_by_date($institute_id,$date,$device_sn){
        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendanceRequest\Model\ManualAttendanceRequestView());
        $sql = "left join documents on documents.document_id = manual_attendance_requests.document_id 
        where manual_attendance_requests.date = :date and documents.branch_id = :institute_id and manual_attendance_requests.device_sn = :device_sn and documents.type_option = :type_option";
        $data = array(
            ":date" => $date,
            ":institute_id" => $institute_id,
            ":device_sn" => $device_sn,
            ":type_option" => $this->document_type_option_id,
        );



        $result = $this->assistant->crud->retriever("manual_attendance_requests",$columns,$sql,$data);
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


    public function get_ManualAttendanceRequest(){
        return $this->assistant->crud->object_vars_by_model(new App\ManualAttendanceRequest\Model\ManualAttendanceRequestView(),$this);
    }

    public function attendance_confirm_permission()
    {
        $debugger = new Debugger();

        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);

        $debugger->data = $document_action_permissions['confirm'];
        $debugger->status = 1;
        return $debugger;
    }
    public function get_ManualAttendanceRequest_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendanceRequest\Model\ManualAttendanceRequestDocumentView());
        $sql = " left join documents on documents.document_id = manual_attendance_requests.document_id 
        left join checked_documents on checked_documents.document_id = manual_attendance_requests.document_id 
        where manual_attendance_requests.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $ManualAttendanceRequest_document = new \App\ManualAttendanceRequest\Model\ManualAttendanceRequestDocumentView();

        foreach ($this->assistant->crud->retriever("manual_attendance_requests",$columns,$sql,$data) as $key => $value){
            $ManualAttendanceRequest_document->$key = $value;
        }
        $this->update_properties($document_id);


        $ManualAttendanceRequest_document_custom_property_view = new \App\ManualAttendanceRequest\Model\ManualAttendanceRequestDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $ManualAttendanceRequest_instance = new PayrollType();
        $ManualAttendanceRequest_item_instance = new ManualAttendance($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($ManualAttendanceRequest_instance->options,array(
            "id" => $this->document_type_option_id ///
        ));

        if ($filter){
            $ManualAttendanceRequest_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($ManualAttendanceRequest_document->document_id){
            $ManualAttendanceRequest_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$ManualAttendanceRequest_document->time);
            $ManualAttendanceRequest_document_custom_property_view->date_string = $this->assistant->time->text_date_time('j M, Y ',$ManualAttendanceRequest_document->date);
            $ManualAttendanceRequest_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();

            $ManualAttendanceRequest_document_custom_property_view->items = $ManualAttendanceRequest_item_instance->get_attendance_data($document_id)->data;

            $ManualAttendanceRequest_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($ManualAttendanceRequest_document_custom_property_view->support_images){
                $ManualAttendanceRequest_document_custom_property_view->support_image_available = 1;
            }

        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $document_action_instance->payment = 0;

        if ($ManualAttendanceRequest_document->check_user_id){
            $document_action_instance->check = 0;
            $document_action_permissions['check'] = 0;
        }

        /*এখানে action permission গুলো pagecomponent permission থেকে নিবো।
        আর dropdown available calculation এর জন্য document action switch ব্যবহার করব, যেহেতু pagecomponent permission দিয়ে
        document action switch update করছি। তাই dropdown এর জন্য যা প্রয়োজন তাছাড়াও অতিরিক্ত switch on হয়ে যাচ্ছে, তাই
         যে switch গুলো প্রয়োজন নেই সেগুলো manually off করে দিচ্ছি।
        */

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info("",$ManualAttendanceRequest_document->creator_id,$ManualAttendanceRequest_document->check_user_id,"",$ManualAttendanceRequest_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\ManualAttendanceRequest\Model\ManualAttendanceRequestDocumentView(),
            $ManualAttendanceRequest_document),
            get_object_vars($ManualAttendanceRequest_document_custom_property_view),
            $maintainer_info,
            array_merge(array(
                "verifier_user_name" => "",
                "verifier_user_signature" => "",
                "verifier_user_signature_switch" => 0,
            ),$this->assistant->client->logged_user_type() == "system_designer" ? (new SystemDesigner($this->assistant->crud->connection))->get_document_verifier_system_designer($ManualAttendanceRequest_document->verifier) :
                (new Admin($this->assistant->crud->connection))->get_document_verifier_admin($ManualAttendanceRequest_document->verifier)),
            $document_action_instance->get_action_data(),
            $document_action_permissions);
    }

    public function is_ManualAttendanceRequest_confirmation_permitted(){
        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);
        return ($document_action_permissions['confirm'] ?? 0) ? 1 : 0;
    }
    public function get_list($requirement=array(),$limit=0,$skip=0,$count=false){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';
        $pending_count = $requirement['pending_count'] ?? 0;
        $type_option_id = $requirement['type_option_id'] ?? $this->document_type_option_id;
        $institute_id = $requirement['institute_id'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $join_sql = "";

        $columns = $this->assistant->crud->columns_by_model(new App\ManualAttendanceRequest\Model\ManualAttendanceRequestBasicView());

        $sql = "left join documents on documents.document_id = manual_attendance_requests.document_id 
        left join branches on branches.branch_id = documents.branch_id 
        ";

        $sql .= "$join_sql
         where documents.active != :delete ";


        $data = array(
            ":delete" => 2,
        );

        if ($institute_id){
            if ($institute_id != 'all'){
                $sql .= ' and branches.branch_id = :institute_id ';
                $data[':institute_id'] = $institute_id;
            }

        }
        else{
            $sql .= ' and branches.branch_id = :institute_id ';
            $data[':institute_id'] = $this->assistant->client->logged_branch_id();
        }


        if ($document_id){
            $sql .= ' and manual_attendance_requests.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }



        if ($type_option_id){
            $sql .= '  and documents.type_option = :type_option ';
            $data[':type_option'] = $type_option_id;
        }


        $logged_user_type = $this->assistant->client->logged_user_type();
        if ($logged_user_type == "monitoring_authority"){
            $join_area_ids = $this->assistant->crud->sql_in_maker((new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id()));
            $sql .= " and branches.cluster_id in($join_area_ids) ";
        }

        if ($pending_count){
            $sql .= ' and manual_attendance_requests.active = :pending ';
            $data[':pending'] = 0;
        }


        if ($search_keyword){

            $sql .= " and 
            ( 
            branches.name like :institute_keyword or 
            documents.member_id like :member_keyword or 
            profiles.name like :user_keyword or
            manual_attendance_requests.type like :type_keyword or
            
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":member_keyword" => "%$search_keyword%",
                ":institute_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
                ":user_keyword" => "%$search_keyword%",
                ":type_keyword" => "%$search_keyword%",
            ));

        }

        if ($limit and !$document_id){
            $sql .= " group by manual_attendance_requests.id order by manual_attendance_requests.id desc limit $skip,$limit ";
        }

        if ($count){
            $debugger->data = $this->assistant->crud->data_counter("manual_attendance_requests",$sql,$data);
        }
        else {

            $debugger->data = $this->assistant->crud->retriever("manual_attendance_requests", $columns, $sql, $data, $multiple_result);

            if ($multiple_result) {
                foreach ($debugger->data as $index => $item) {
                    $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M", $item['time']);
                    $debugger->data[$index]['confirm_permission'] = 1;

                }
            } elseif ($debugger->data) {
                $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M", $debugger->data['time']);
                $debugger->data['confirm_permission'] = 1;
            }
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }

    public function create(){
        //save bill ManualAttendanceRequest
        $this->assistant->crud->creator("manual_attendance_requests",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'date' => 'required|date',
            'institute_device' => 'required',
            'users' => 'array|required',
            "users.*" => "required",
        ];

        $validation = $validation_instance->validate($rules,array(
        ));

        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function authorize_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
            'status' => 'required|integer',
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }



    public function form_data_collection(){
        $this->date = $_REQUEST['date'] ?? $this->date;
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->institute_id = $_REQUEST['institute_id'] ?? $this->institute_id;
        $this->device_sn = $_REQUEST['institute_device'] ?? $this->device_sn;

        return true;
    }



    public function add($split_mode = 1){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$split_mode){

                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->institute_id,'');
                $this->document_id = $document_info->document_id;


                /// save bill ManualAttendanceRequest information
                $this->create();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        if ($debugger_instance->status){
            $debugger_instance->data = $this->get_basic($this->document_id);
        }

        return $debugger_instance;
    }

    public function edit_form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function edit_form_data_collection(){
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        return true;
    }


    public function edit_basic(){
        return $this->assistant->crud->modifier("manual_attendance_requests","where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function update_fields($document_id,$fields){
        return $this->assistant->crud->modifier("manual_attendance_requests","where document_id = :document_id",array(
            "updates" => $fields,
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }


    public function edit(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->edit_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->edit_form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;


                /// update invoice sale information
                $this->edit_basic();
                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $this->save_activity($this->document_id,"edit");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message("Updated");
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function document_authorize(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->authorize_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            $this->document_id = $_REQUEST['document_id'] ?? '';

            $this->update_properties($_REQUEST['document_id'] ?? $this->document_id);

            $this->active = $_REQUEST['status'] ?? $this->active;


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                if ($this->active == 1){
                    $manual_attendance_instance = new ManualAttendance($this->assistant->crud->connection);

                    $manual_attendance_instance->institute_device = $this->device_sn;
                    $manual_attendance_instance->institute_id = $this->branch_id;
                    $manual_attendance_instance->date = $this->date;

                    $_REQUEST['users'] = array();

                    foreach ($manual_attendance_instance->get_attendance_data($this->document_id)->data as $user){
                        $_REQUEST['users'][] = $user['user_id'];
                        $_REQUEST['in_time'][] = $user['event_in_time'];
                        $_REQUEST['out_time'][] = $user['event_out_time'];
                        $_REQUEST['selected_user_id'][$user['user_id']] = 1;
                    }

                    $manual_attendance_instance->send_attendance();
                }


                //update document
                $sql = "where document_id = :document_id ";
                $this->assistant->crud->modifier("manual_attendance_requests",$sql,array(
                    "updates" => array(
                        "active" => $this->active,
                        "verifier" => $this->assistant->client->logged_user_id(),
                    ),
                    "condition_data" => array(
                        ":document_id" => $this->document_id
                    )
                ));

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }


                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message("Updated");
                }

                $debugger_instance->data = $this->active;

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }



    public function delete($document_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $this->update_properties($document_id);

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($document_id);

                $document_instance->delete($document_id);
                (new Calendar($this->assistant->crud->connection))->clear_events($document_id);

                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);



                if (!$debugger->issue_found()){
                    $transaction->status = 1;
                    $debugger->status = 1;
                    $debugger->add_message("Delete successful");
                }

            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }


}