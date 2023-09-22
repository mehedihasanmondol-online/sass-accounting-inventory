<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:35 PM
 */

class Application
{
    public $model;
    public $assistant;

    use \App\Application\Model\ApplicationTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 65;
    public $document_type_id = 9;

    public $table_name = "applications";

    public $users = array();
    public $user_ids = array();
    public $user_names = array();

    public $edit_Application_info;

    public $selected_user_ids = array();

    public function __construct($connection = null)
    {
        $this->model = new App\Application\Model\Application();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Application\Model\ApplicationView());
        $sql = "
        where applications.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("applications",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_application(){
        return $this->assistant->crud->object_vars_by_model(new App\Application\Model\ApplicationView(),$this);
    }

    public function get_application_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Application\Model\ApplicationDocumentView());
        $sql = " left join documents on documents.document_id = applications.document_id 
        left join tags as application_tag_info on application_tag_info.id = applications.application_tag 
        left join checked_documents on checked_documents.document_id = applications.document_id 
        left join profiles as admin on admin.user_id = applications.admin 
        where applications.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $application_document = new \App\Application\Model\ApplicationDocumentView();

        foreach ($this->assistant->crud->retriever("applications",$columns,$sql,$data) as $key => $value){
            $application_document->$key = $value;
        }
        $this->update_properties($document_id);

        $application_document_custom_property_view = new \App\Application\Model\ApplicationDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $number_instance = new NumberAction();
        $application_instance = new PayrollType();
        $application_item_instance = new ApplicationUser($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($application_instance->options,array(
            "id" => $this->document_type_option_id ///
        ));

        if ($filter){
            $application_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($application_document->document_id){
            $application_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$application_document->time);
            $application_document_custom_property_view->date_format_start_date = $this->assistant->time->text_date_time("Y-m-d",$application_document->start_date);
            $application_document_custom_property_view->date_format_end_date = $this->assistant->time->text_date_time("Y-m-d",$application_document->end_date);

            $application_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $application_document_custom_property_view->start_date = $this->assistant->time->text_date_time(TIME_FORMAT,$application_document->start_date);
            $application_document_custom_property_view->end_date = $this->assistant->time->text_date_time(TIME_FORMAT,$application_document->end_date);

            $application_document_custom_property_view->users = $application_item_instance->get_application_users($document_id);

            $user_names = array();
            foreach ($application_document_custom_property_view->users as $user){
                $name = $user['name'];
                if ($user['designation']){
                    $name .= " (".$user['designation'].")";
                }

                $user_names[] = $name;
                $application_document_custom_property_view->user_ids[] = $user['user_id'];
            }
            $application_document_custom_property_view->user_names = join(", ",$user_names);
            $application_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($application_document_custom_property_view->support_images){
                $application_document_custom_property_view->support_image_available = 1;
            }
            if (!$application_document->application_tag_name){
                $application_document->application_tag_name = "";
            }
        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $document_action_instance->payment = 0;

        if ($application_document->check_user_id){
            $document_action_instance->check = 0;
            $document_action_permissions['check'] = 0;
        }

        /*এখানে action permission গুলো pagecomponent permission থেকে নিবো।
        আর dropdown available calculation এর জন্য document action switch ব্যবহার করব, যেহেতু pagecomponent permission দিয়ে
        document action switch update করছি। তাই dropdown এর জন্য যা প্রয়োজন তাছাড়াও অতিরিক্ত switch on হয়ে যাচ্ছে, তাই
         যে switch গুলো প্রয়োজন নেই সেগুলো manually off করে দিচ্ছি।
        */

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info("",$application_document->creator_id,$application_document->check_user_id,"",$this->institute_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\Application\Model\ApplicationDocumentView(),
            $application_document),
            get_object_vars($application_document_custom_property_view),
            $maintainer_info,
            array_merge(array(
                "verifier_user_name" => "",
                "verifier_user_signature" => "",
                "verifier_user_signature_switch" => 0,
            ),$this->assistant->client->logged_user_type() == "system_designer" ? (new SystemDesigner($this->assistant->crud->connection))->get_document_verifier_system_designer($application_document->verifier) :
                (new Admin($this->assistant->crud->connection))->get_document_verifier_admin($application_document->verifier)),
            $document_action_instance->get_action_data(),
            $document_action_permissions);
    }

    public function is_application_confirmation_permitted(){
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

        $columns = $this->assistant->crud->columns_by_model(new App\Application\Model\ApplicationBasicView());

        $sql = "left join documents on documents.document_id = applications.document_id 
        left join tags as application_tag on application_tag.id = applications.application_tag 
        left join branches on branches.branch_id = applications.institute_id 
        left join application_users on application_users.document_id = applications.document_id 
        left join profiles on profiles.user_id = application_users.user_id 
        ";

        $sql .= "$join_sql
         where documents.active != :delete ";


        $data = array(
            ":delete" => 2,
        );

        if ($institute_id){
            if ($institute_id != 'all'){
                $sql .= ' and applications.institute_id = :institute_id ';
                $data[':institute_id'] = $institute_id;
            }

        }
        else{
            $sql .= ' and applications.institute_id = :institute_id ';
            $data[':institute_id'] = $this->assistant->client->logged_branch_id();
        }


        if ($document_id){
            $sql .= ' and applications.document_id = :document_id ';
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
            $sql .= ' and applications.active = :pending ';
            $data[':pending'] = 0;
        }


        if ($search_keyword){

            $sql .= " and 
            ( 
            branches.name like :institute_keyword or 
            documents.member_id like :member_keyword or 
            profiles.name like :user_keyword or
            applications.type like :type_keyword or
            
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
            $sql .= " group by applications.id order by applications.id desc limit $skip,$limit ";
        }

        if ($count){
            $debugger->data = $this->assistant->crud->data_counter("applications",$sql,$data);
        }
        else {

            $debugger->data = $this->assistant->crud->retriever("applications", $columns, $sql, $data, $multiple_result);

            if ($multiple_result) {
                foreach ($debugger->data as $index => $item) {
                    $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M", $item['time']);
                    $debugger->data[$index]['confirm_permission'] = 1;
                    $debugger->data[$index]['recommended_permission'] = 1;
                    $debugger->data[$index]['document_type'] = 1;
                    if (!$item['flag']){
                        $debugger->data[$index]['flag'] = "All";
                    }
                    else{
                        $names = explode(",",$item['flag']);
                        if (count($names) > 1){
                            $debugger->data[$index]['flag'] = $names[0]."...";
                        }
                    }
                }
            } elseif ($debugger->data) {
                $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M", $debugger->data['time']);
                $debugger->data['confirm_permission'] = 1;
                $debugger->data['recommended_permission'] = 1;
                $debugger->data['document_type'] = 1;
                if (! $debugger->data['flag']){
                    $debugger->data['flag'] = "All";
                }
                else{
                    $names = explode(",",$debugger->data['flag']);
                    if (count($names) > 1){
                        $debugger->data['flag'] = $names[0]."...";
                    }
                }
            }
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }

    public function create(){
        //save bill Application
        $this->assistant->crud->creator("applications",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'message' => 'required',
            //// Application users
            'user_ids' => 'array|required',
            "user_ids.*" => "required",
            "admin" => "required",
            "type" => "required",
            "application_tag" => "required",
        ];

        if (!$this->is_application_confirmation_permitted()){
            unset($rules['user_ids']);
            unset($rules['user_ids.*']);
        }
        $validation = $validation_instance->validate($rules,array(
            "application_tag" => 'Subject required'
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
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->institute_id = $this->assistant->client->logged_branch_id();
        $this->application_tag = $_REQUEST['application_tag'] ?? $this->application_tag;
        $this->message = $_REQUEST['message'] ?? $this->message;
        $this->user_ids = $_REQUEST['user_ids'] ?? $this->user_ids;
        $this->admin = $_REQUEST['admin'] ?? $this->admin;
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->type = $_REQUEST['type'] ?? $this->type;

        if (!$this->is_application_confirmation_permitted()){
            $this->user_ids = array($this->assistant->client->logged_user_id());
        }
        $this->active = 1;

        return true;
    }



    public function save_application_users(){
        $application_item_instance = new ApplicationUser($this->assistant->crud->connection);
        $application_item_instance->document_id = $this->document_id;

        foreach ($this->user_ids as $user_id){
            $application_item_instance->user_id = $user_id;
            $application_item_instance->create();
        }
        return true;
    }

    public function save_calendar_event(){
        $application_item_instance = new ApplicationUser($this->assistant->crud->connection);
        $application_item_instance->document_id = $this->document_id;

        $selected_user_ids = array();
        $index = (new ArrayAction())->index_number_in_list($this->user_ids,'all');
        if (strlen($index)){
            $teachers = (new UserInstitute($this->assistant->crud->connection))->get_user_institutes("",$this->institute_id,"admin");
            foreach ($teachers as $teacher){
                $selected_user_ids[] = $teacher['user_id'];
            }
        }
        else{
            $selected_user_ids = $this->user_ids;
        }

//        if ($this->assistant->client->logged_user_type() == "teacher"){
//            if ((new Teacher($this->assistant->crud->connection))->is_head_teacher($this->assistant->client->logged_user_id())){
//                $selected_user_ids = array_diff($selected_user_ids,array((new Teacher())->get_teacher_user_id($this->assistant->client->logged_user_id(),$this->institute_id)));
//
//            }
//        }

        $calendar_instance = new Calendar($this->assistant->crud->connection);
        $event_type = strtolower($this->type."_application");

        $tag_instance = new Tag($this->assistant->crud->connection);
        $tag_instance->update_properties($this->application_tag);
        $event_info = (new CalendarEvent())->event_info($event_type);
        if ($event_info){
            foreach ($selected_user_ids as $user_id){
                $calendar_instance->title = $event_info['name'];
                $calendar_instance->type = 'admin';
                $calendar_instance->source_id = $user_id;
                $calendar_instance->event_type = $event_type;
                $calendar_instance->start_time = $this->start_date." 00:00:00";
                $calendar_instance->end_time = $this->end_date." 00:00:00";
                $calendar_instance->color = $event_info['color'];
                $calendar_instance->active = 1;

//                $calendar_instance->description = $this->message;
//                if ($this->application_tag){
//                    $calendar_instance->description .=" <br> $tag_instance->tag ";
//                }
//                $calendar_instance->description .= "<br> Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

                $calendar_instance->reference_id = $this->document_id;
                $calendar_instance->time = $this->assistant->time->current_time_stamp();
                $calendar_instance->create();

            }
        }
        else{
            throw new Exception("Event info not found");
        }

        return true;
    }

    public function is_day_difference_over_institute(){
        if ($this->assistant->time->date_difference($this->start_date,$this->end_date,"%a") >= 3){
            return true;
        }
        else{
            return false;
        }
    }
    public function authorization_status_assign(){
        $this->active = 0;
//        if ($this->is_day_difference_over_institute()){
//            $this->active = 0;
//        }
//        else{
//            $this->active = 1;
//        }
//
//        if ($this->assistant->client->logged_user_type() == "teacher"){
//            if (!(new Teacher($this->assistant->crud->connection))->is_head_teacher($this->assistant->client->logged_user_id())){
//                $this->active = 0;
//            }
//        }
//        if (count($this->user_ids) == 1){
//            if ($this->user_ids[0] != 'all'){
//                if ((new Teacher($this->assistant->crud->connection))->is_head_teacher(
//                    (new Teacher($this->assistant->crud->connection))->teacher_reference_profile_id($this->user_ids[0])
//                )) {
//                    $this->active = 0;
//                }
//            }
//        }

    }

    public function create_attendance_record_for_current_day(){
        $daily_event_maker = new DailyEventMaker($this->assistant->crud->connection,$this->assistant->time->current_time_stamp());
        return $daily_event_maker->institute_event_assign($this->institute_id);

    }

    public function add_head_master_application(){
//        $_REQUEST['user_ids'] = array(
//            (new Teacher())->get_teacher_user_id($this->assistant->client->logged_user_id(),$this->institute_id)
//        );

//        return $this->add(0);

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

            (new ApplicationUser($this->assistant->crud->connection))->is_exist($this->start_date,$this->end_date,$this->institute_id,null,$this->user_ids,$this->document_type_option_id);

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$split_mode){

                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_branch_id(),'');
                $this->document_id = $document_info->document_id;

                $this->authorization_status_assign();

                /// save bill Application information
                $this->create();

                //save Application users information
                $this->save_application_users();


                /// save calendar events
                if ($this->active){
                    $this->save_calendar_event();
                }

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

//                $attendance_record = $this->create_attendance_record_for_current_day();
//                if (!$attendance_record->status){
//                    $debugger_instance->merge_issues_from_other($attendance_record);
//                }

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
//            if ($split_mode){
//                $head_master_application = $this->add_head_master_application();
//                if (!$head_master_application->status){
//                    $debugger_instance->merge_issues_from_other($head_master_application);
//                }
//                else{
//                    $debugger_instance->add_property("more_application",$head_master_application->data);
//                }
//
//            }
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
        return $this->assistant->crud->modifier("applications","where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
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

            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($this->document_id);
            $this->document_type_option_id = $document_instance->type_option;
            $this->update_properties($_REQUEST['document_id'] ?? $this->document_id);

            $this->active = $_REQUEST['status'] ?? $this->active;

            $application_user_instance = new ApplicationUser($this->assistant->crud->connection);
            $application_user_instance->is_exist($this->start_date,$this->end_date,$this->document_id);

            foreach ($application_user_instance->get_application_users($this->document_id) as $user){
                $this->user_ids[] = $user['user_id'];
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                //update document
                $sql = "where document_id = :document_id ";
                $this->assistant->crud->modifier("applications",$sql,array(
                    "updates" => array(
                        "active" => $this->active,
                        "verifier" => $this->assistant->client->logged_user_id(),
                    ),
                    "condition_data" => array(
                        ":document_id" => $this->document_id
                    )
                ));

                (new Calendar($this->assistant->crud->connection))->clear_events($this->document_id);

                /// save calendar events
                if ($this->active == 1){
                    $this->save_calendar_event();
                    $attendance_record = $this->create_attendance_record_for_current_day();
                    if (!$attendance_record->status){
                        $debugger_instance->merge_issues_from_other($attendance_record);
                    }
                }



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