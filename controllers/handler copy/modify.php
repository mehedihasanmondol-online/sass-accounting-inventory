<?php
    require_once(project_root."controllers/packages/vendor/autoload.php");
    class modify{
        public $common;
        public $validator;
        public $retriever;
        public $other;
        function __construct($connection_object=null)
        {
            $db = new common($connection_object);
            $this->retriever = new retrieve($connection_object);
            $this->validator = new data_validator($connection_object);
            $this->common = $db;
            $this->other = new other();
        }
        function edit_profile_in_main_db($sub_domain){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;

            $original_user_id = $_REQUEST['user_id'];
            $original_user_info = $this->retriever->simple_controller_info($original_user_id);
            $original_connection = $common->connection;
            $common->connection = $common->main_domain_connection;
            $retriever = $this->retriever;
            $modifier = $this;
            $main_domain_user_info = $retriever->simple_controller_info_by_mobile($original_user_info['mobile']);
            if (!$main_domain_user_info){
                $return_object['errors'][] = "User info not found for main domain copy";
            }
            $_REQUEST['user_id'] = $main_domain_user_info['user_id'];
            $_REQUEST['member_id'] = $main_domain_user_info['member_id'];
            $_REQUEST['before_member_id'] = $main_domain_user_info['member_id'];
            if ($common->logged_user_id() == $original_user_id){
                $_SESSION['logged_user_id'] = $main_domain_user_info['user_id'];
            }
            $sub_domain_info = $retriever->sub_domain_info($sub_domain);
            if ($sub_domain_info){
                $return_object = $modifier->edit_profile($sub_domain);
            }
            else{
                $return_object['errors'][] = "Sub domain info not found";
            }
            if ($common->logged_user_id() == $main_domain_user_info['user_id']){
                $_SESSION['logged_user_id'] = $original_user_id;
            }
            $common->connection = $original_connection;
            return $return_object;
        }
        function edit_profile($sub_domain=null){

            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            require_once project_root."controllers/handler/security.php";
            $user_id = $_REQUEST['user_id'];

            $before_member_id = $_REQUEST['before_member_id'];
            $before_password = $_REQUEST['before_password'];
            $before_image = $_REQUEST['before_image'];
            $before_nid = $_REQUEST['before_nid'];
            $before_signature = $_REQUEST['before_signature'];
            $before_image_delete_path = "";
            $before_nid_delete_path = "";
            $before_signature_delete_path = "";

            $common = $this->common;
            $user_cookies = $common->user_cookies_data();
            $logged_user_id = $user_cookies['logged_user_id'];
            $logged_user_row_id = $user_cookies['logged_user_row_id'];
            $device = $user_cookies['device'];
            $controller_type = $common->id_type_name($user_id);
                /// define some variable
            $id_maker = $member_id_maker = $generate_password = "";
            $update_amount = 0;

            $validation = $this->validator->controller_info_validator($controller_type);
            /// if sub domain active. then check from main domain user validation
            $original_connection = $common->connection;
            $original_user_id = $user_id;
            $original_user_info = $this->retriever->simple_controller_info($original_user_id);
            if ($common->sub_domain() and !$sub_domain){
                $original_member_id = $_REQUEST['member_id'];
                $common->connection = $common->main_domain_connection;
                $main_domain_retriever = $this->retriever;
                $new_validator = $this->validator;
                $main_domain_user_info = $main_domain_retriever->simple_controller_info_by_mobile($original_user_info['mobile']);
                if (!$main_domain_user_info){
                    $return_object['errors'][] = "User info not found of Main domain copy ";
                }
                $_REQUEST['user_id'] = $main_domain_user_info['user_id'];
                $_REQUEST['member_id'] = $main_domain_user_info['member_id'];
                if ($common->logged_user_id() == $original_user_id){
                    $_SESSION['logged_user_id'] = $main_domain_user_info['user_id'];
                }
                $sub_domain_info = $main_domain_retriever->sub_domain_info($sub_domain);
                $step_2_validation = $new_validator->controller_info_validator($controller_type);
                if (!$step_2_validation['status']){
                    $validation = $step_2_validation;
                }

                $common->connection = $original_connection;
                if ($common->logged_user_id() == $main_domain_user_info['user_id']){
                    $_SESSION['logged_user_id'] = $original_user_id;
                }
                $_REQUEST['user_id'] = $original_user_id;
                $_REQUEST['member_id'] = $original_member_id;
            }

            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;
            }
            else{
                $data = $validation['data'];
                $member_id = $data[':member_id'];

                if (!$data){
                    $return_object['errors'][] = "Controller data not set";
                }

                //if member id changed
                if ($member_id !=$before_member_id){
                    // check the member id is duplicate? and update the last value
                    try{
                        $member_id_maker = new member_id_maker($controller_type,$logged_user_row_id,$device,"",$common->connection);
                        $sql = " where member_id = :member_id ";
                        $sql_data = array(
                            ":member_id" => $member_id
                        );
                        try{
                            $checker = $common->retriever("controllers","user_id",$sql,$sql_data);
                            if ($checker){
                                $return_object['errors'][] = "Member id already exist";
                            }
                            else{
                                //update the member id
                                $input_last_amount = $common->get_int_without_row_id($member_id);
                                $last_amount = $member_id_maker->last_amount;
                                if ($input_last_amount>$last_amount){
                                    $update_amount = $input_last_amount;
                                }
                                else{
                                    $update_amount = $last_amount;
                                }
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Member id check error for ".$exception->getMessage();
                        }

                    }catch (Exception $exception){
                        $return_object['errors'][] = 'member id error for '.$exception->getMessage();
                    }
                }

                // check any error or fail message available or not. if error or message 0, then send the data
                if (!$return_object['errors'] and !$return_object['messages']){
                    //upload nid image
                    $nid_file_name = "";
                    if(isset($_FILES['nid']['name']) and  !empty($_FILES['nid']['name'])){
                        $upload_nid = $common->image_uploader("nid",$controller_type."nid");
                        if ($upload_nid['status']){
                            $upload_data = $upload_nid['upload_data'];
                            $nid_file_name = $upload_data['file_path'];
                            $before_nid_delete_path = project_root.$before_nid;
                        }
                    }else{
                        $nid_file_name = $before_nid;
                    }

                    //upload profile image
                    $profile_file_name = "";
                    if (isset($_FILES['image']['name']) and !empty($_FILES['image']['name'])){
                        $upload_profile_image = $common->image_uploader("image",$controller_type."profile",'profile');
                        if ($upload_profile_image['status']){
                            $upload_data = $upload_profile_image['upload_data'];
                            $profile_file_name = $upload_data['file_path'];
                            $before_image_delete_path = project_root.$before_image;
                        }
                    }
                    else{
                        $profile_file_name = $before_image;
                    }
                    
                    //upload signature image
                    $signature_file_name = "";
                    if (isset($_FILES['signature']['name']) and !empty($_FILES['signature']['name'])){
                        $upload_signature_image = $common->image_uploader("signature",$controller_type."signature",'no_image');
                        if ($upload_signature_image['status']){
                            $upload_data = $upload_signature_image['upload_data'];
                            $signature_file_name = $upload_data['file_path'];
                            $before_signature_delete_path = project_root.$before_signature;
                        }
                    }
                    else{
                        $signature_file_name = $before_signature;
                    }

                    //first assign last update for member id maker
                    //member id maker
                    if ($member_id_maker){
                        try{
                            $status = $member_id_maker->update($update_amount);
                            if (!$status->status){
                                $return_object['errors'][] = "Member id maker not update";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "id maker last update assign fail for ".$exception->getMessage();
                        }
                    }



                    // send the user data
                    $more_sql = ",password=:password";
                    if (!$_REQUEST['password']){
                        $more_sql = "";
                        unset($data[":password"]);
                    }
                    $maximum_device_allow = 0;
                    if (isset($_REQUEST['maximum_device_allow'])){
                        $maximum_device_allow = $_REQUEST['maximum_device_allow'];
                        $more_sql .= ",maximum_device_allow=:maximum_device_allow";
                        $data[':maximum_device_allow'] = $maximum_device_allow;
                    }

                    $sql = "member_id=:member_id,name=:name,mobile=:mobile,email=:email$more_sql,
                    active=:active,joining_date=:joining_date,nid=:nid,basic_salary=:basic_salary,designation=:designation,
                    second_contact=:second_contact,blood_group=:blood_group,time=:time,image=:image,department=:department,address=:address,
                    login_schedule_switch=:login_schedule_switch,login_schedule=:login_schedule,signature=:signature,
                    signature_switch=:signature_switch 
                    where user_id=:user_id";
                    $data[':nid'] = $nid_file_name;
                    $data[':image'] = $profile_file_name;
                    $data[':signature'] = $signature_file_name;
                    $data[":user_id"] = $user_id;
                    // set before active for edit same admin
                    if ($_REQUEST['user_id'] == $_SESSION['logged_user_id']){
                        if (isset($_REQUEST['before_active'])){
                            $data[":active"] = $_REQUEST['before_active'];
                        }
                    }
                    if (!$return_object['errors'] and !$return_object['messages']){
                        if ($data){
                            try{
//                                print_r($data);
                                $send = $common->modifier("controllers",$sql,$data);
                                if ($send){
                                    // delete before files
                                    if ($before_image_delete_path){
                                        $delete = $common->file_deleter($before_image_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before image not deleted";
                                        }
                                    }
                                    if ($before_nid_delete_path){
                                        $delete = $common->file_deleter($before_nid_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before nid not deleted";
                                        }
                                    }

                                    if ($before_signature_delete_path){
                                        $delete = $common->file_deleter($before_signature_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before signature not deleted";
                                        }
                                    }

                                    /// if logged user id and editable user id is be same
                                    $logged_user_id = $_SESSION['logged_user_id'];
                                    if ($logged_user_id == $user_id){
                                        $this_profile_info = $this->retriever->controller_info($user_id);
                                        if ($this_profile_info){
                                            $return_object['profile_info'] = $this_profile_info;
                                        }
                                        else{
                                            $return_object['messages'][] = "Profile information failed";
                                        }

                                    }
                                    /// if profile type is mpo then worker territory entry enabled
                                    if (isset($_REQUEST['territory'])){
                                        $territories = $_REQUEST['territory'];
                                        try{
                                            $add_territories = $common->add_worker_territories($user_id,$territories);
                                            if (!$add_territories){
                                                $return_object['errors'][] = "Territory add failed";
                                            }
                                        }catch (Exception $exception){
                                            $return_object['errors'][] = $exception->getMessage();
                                        }
                                    }
                                    $return_object['member_id'] = $member_id;
                                    $return_object['messages'][] = "Data successfully updated.";
                                    $return_object['status'] = 1;
                                    /// record for activities this task
                                    $activity_type = "edit_".$controller_type;

                                    try{
                                        $activity_description = "";
                                        if ($original_user_info){
                                            $activity_description = $common->before_current_template_generator(array(
                                                "name" => array($original_user_info['name'],$data[':name']),
                                                "mobile" => array($original_user_info['mobile'],$data[':mobile']),
                                                "permission device number" => array($original_user_info['maximum_device_allow'],isset($data[':maximum_device_allow']) ? $data[':maximum_device_allow'] : "nothing"),
                                            ));
                                        }
                                        $record = $common->add_activities($activity_type,$user_id,$activity_description);
                                        if (!$record){
                                            $return_object['errors'][] = "Activity record failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                    }
                                    /// access menu and permission part access data entry
                                    if ($_REQUEST['user_id'] !=$_SESSION['logged_user_id']){
                                        if ($controller_type == "admin" or $controller_type == "worker"){
//                                        print_r($validation);
                                            //access menus
                                            if ($controller_type == "admin"){
                                                if (isset($validation['estimate_access_menus'])){
                                                    $menus_data = $validation['estimate_access_menus'];
                                                    // set the user id in estimate access menus
                                                    $i = 0;
                                                    $selected_ids = array();
                                                    foreach ($menus_data as $item){
                                                        $selected_ids[] = "'".$item[':value']."'";
                                                        $menus_data[$i][":user_id"] = $user_id;
                                                        $i++;
                                                    }
                                                    /// check all menu id exist/assigned in accesses
                                                    /// send new data for not existence accesses
                                                    $join = join(",",$selected_ids);
                                                    $check_sql = "where user_id=:user_id and type=:type and type_option=:type_option and value in ($join)";
                                                    $check_sql_data = array(
                                                        ":user_id" => $user_id,
                                                        ":type" => "access_menu",
                                                        ":type_option" => "admin"
                                                    );
                                                    $check_finder = $this->common->retriever("accesses","value",$check_sql,$check_sql_data,true);
                                                    $new_entries = array();
                                                    foreach ($menus_data as $menu_info){
                                                        $menu_id = $menu_info[":value"];
                                                        $filter_keys = array(
                                                            "value" => $menu_id
                                                        );
                                                        $check_in_finder = $common->filter_in_array($check_finder,$filter_keys,false);
                                                        if (!$check_in_finder){
                                                            $new_object = array(
                                                                ":user_id" => $user_id,
                                                                ":type" => "access_menu",
                                                                ":type_option" => "admin",
                                                                ":value" => $menu_id,
                                                                ":active" => 0,
                                                                ":time" => $common->custom_time()
                                                            );
                                                            $new_entries[] = $new_object;
                                                        }
                                                    }

                                                    if ($new_entries){
                                                        $columns = "user_id,type,type_option,value,time,active";
                                                        $values = ":user_id,:type,:type_option,:value,:time,:active";
                                                        try{
                                                            $send = $common->creator("accesses",$columns,$values,$new_entries,true);
                                                            if (!$send){
                                                                $return_object['errors'][] = "New entry failed for access menus";
                                                            }
                                                        }catch (Exception $exception){
                                                            $return_object['errors'][] = "Access menus new entry failed for ".$exception->getMessage();
                                                        }

                                                    }
//                                                  $return_object['menus'] = $menus_data;
                                                    $sql = "active=:active,time=:time where user_id=:user_id and type=:type and 
                                                    type_option=:type_option and value=:value";
                                                    try{
                                                        $send = $common->modifier("accesses",$sql,$menus_data,true);
                                                        if (!$send){
                                                            $return_object['errors'][] = "Access menus data update fail!";
                                                        }
                                                    }catch (Exception $exception){
                                                        $return_object['errors'][] = "Access menus error for ".$exception->getMessage();
                                                    }
                                                }
                                                else{
                                                    $return_object['errors'][] = "Access menus not set";
                                                }

                                                /// permission parts
                                                if (isset($validation['permission_parts'])){
                                                    $menus_data = $validation['permission_parts'];
                                                    // set the user id in permission parts
                                                    $i = 0;
                                                    $selected_ids = array();
                                                    foreach ($menus_data as $item){
                                                        $selected_ids[] = "'".$item[':value']."'";
                                                        $menus_data[$i][":user_id"] = $user_id;
                                                        $i++;
                                                    }
                                                    /// check all menu id exist/assigned in accesses
                                                    /// send new data for not existence accesses
                                                    $join = join(",",$selected_ids);
                                                    $check_sql = "where user_id=:user_id and type=:type and type_option=:type_option and value in ($join)";
                                                    $check_sql_data = array(
                                                        ":user_id" => $user_id,
                                                        ":type" => "permission_part",
                                                        ":type_option" => "admin"
                                                    );
                                                    $check_finder = $this->common->retriever("accesses","value",$check_sql,$check_sql_data,true);
                                                    $new_entries = array();
                                                    foreach ($menus_data as $menu_info){
                                                        $menu_id = $menu_info[":value"];
                                                        $filter_keys = array(
                                                            "value" => $menu_id
                                                        );
                                                        $check_in_finder = $common->filter_in_array($check_finder,$filter_keys,false);
                                                        if (!$check_in_finder){
                                                            $new_object = array(
                                                                ":user_id" => $user_id,
                                                                ":type" => "permission_part",
                                                                ":type_option" => "admin",
                                                                ":value" => $menu_id,
                                                                ":active" => 0,
                                                                ":time" => $common->custom_time()
                                                            );
                                                            $new_entries[] = $new_object;
                                                        }
                                                    }

                                                    if ($new_entries){
                                                        $columns = "user_id,type,type_option,value,time,active";
                                                        $values = ":user_id,:type,:type_option,:value,:time,:active";
                                                        try{
                                                            $send = $common->creator("accesses",$columns,$values,$new_entries,true);
                                                            if (!$send){
                                                                $return_object['errors'][] = "New entry failed for access menus";
                                                            }
                                                        }catch (Exception $exception){
                                                            $return_object['errors'][] = "Permission part new entry failed for ".$exception->getMessage();
                                                        }

                                                    }
//                                                  $return_object['menus'] = $menus_data;
                                                    $sql = "active=:active,time=:time where user_id=:user_id and type=:type and 
                                                    type_option=:type_option and value=:value";
                                                    try{
                                                        $send = $common->modifier("accesses",$sql,$menus_data,true);
                                                        if (!$send){
                                                            $return_object['errors'][] = "Permission parts data update fail!";
                                                        }
                                                    }catch (Exception $exception){
                                                        $return_object['errors'][] = "Permission parts error for ".$exception->getMessage();
                                                    }
                                                }
                                                else{
                                                    $return_object['errors'][] = "Permission parts not set";
                                                }
                                            }

                                            $software_info = $this->retriever->software_info();
                                            $multiple_branch = $software_info['multiple_branch'];
                                            if ($multiple_branch){
                                                /// permission parts
                                                if (isset($validation['permission_branches'])){
                                                    $parts_data = $validation['permission_branches'];
                                                    // set the user id in permission parts
                                                    $i = 0;
                                                    $selected_ids = array();
                                                    foreach ($parts_data as $item){
                                                        $selected_ids[] = "'".$item[':value']."'";
                                                        $parts_data[$i][":user_id"] = $user_id;
                                                        $i++;
                                                    }

                                                    /// check all menu id exist/assigned in permission parts
                                                    /// send new data for not existence accesses
                                                    $join = join(",",$selected_ids);
                                                    $check_sql = "where user_id=:user_id and type=:type and type_option=:type_option and value in ($join)";
                                                    $check_sql_data = array(
                                                        ":user_id" => $user_id,
                                                        ":type" => "permission_branch",
                                                        ":type_option" => "admin"
                                                    );
                                                    $check_finder = $this->common->retriever("accesses","value",$check_sql,$check_sql_data,true);
                                                    $new_entries = array();
                                                    foreach ($parts_data as $menu_info){
                                                        $menu_id = $menu_info[":value"];
                                                        $filter_keys = array(
                                                            "value" => $menu_id
                                                        );
                                                        $check_in_finder = $common->filter_in_array($check_finder,$filter_keys,false);
                                                        if (!$check_in_finder){

                                                            $new_object = array(
                                                                ":user_id" => $user_id,
                                                                ":type" => "permission_branch",
                                                                ":type_option" => "admin",
                                                                ":value" => $menu_id,
                                                                ":active" => 0,
                                                                ":time" => $common->custom_time()
                                                            );
                                                            $new_entries[] = $new_object;
                                                        }
                                                    }
                                                    if ($new_entries){
                                                        $columns = "user_id,type,type_option,value,time,active";
                                                        $values = ":user_id,:type,:type_option,:value,:time,:active";
                                                        try{
                                                            $send = $common->creator("accesses",$columns,$values,$new_entries,true);
                                                            if (!$send){
                                                                $return_object['errors'][] = "New entry failed for access menus";
                                                            }
                                                        }catch (Exception $exception){
                                                            $return_object['errors'][] = "Access menus new entry failed for ".$exception->getMessage();
                                                        }

                                                    }
                                                    $sql = "active=:active,time=:time where user_id=:user_id and type=:type and type_option=:type_option 
                                                    and value=:value";
                                                    try{
                                                        $send = $common->modifier("accesses",$sql,$parts_data,true);
                                                        if (!$send){
                                                            $return_object['errors'][] = "Permission parts data send fail!";
                                                        }
                                                    }catch (Exception $exception){
                                                        $return_object['errors'][] = "Permission parts error for ".$exception->getMessage();
                                                    }
                                                }
                                                else{
                                                    $return_object['errors'][] = "Permission parts not set";
                                                }
                                            }


                                        }
                                    }

                                }
                                else{
                                    $return_object['errors'][] = "Controller data update fail of ".$controller_type;
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Data send fail for ".$exception->getMessage();
                            }

                        }
                        else{
                            $return_object['errors'][] = "User Data empty";
                        }
                    }

                }

            }
            /// create this copy in main domain when sub domain active
            if ($common->sub_domain() and !$sub_domain){
                if ($return_object['status']){
                    $copy_data = $this->edit_profile_in_main_db($common->sub_domain());
                    $return_object['errors'] = array_merge($return_object['errors'],$copy_data['errors']);
                    $return_object['messages'] = array_merge($return_object['messages'],$copy_data['messages']);

                }
            }
            return $return_object;
        }

        function edit_customer_vendor(){

            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            require_once project_root."controllers/handler/security.php";
            $user_id = $_REQUEST['user_id'];

            $before_member_id = $_REQUEST['before_member_id'];
            $before_image = $_REQUEST['before_image'];
            $before_nid = $_REQUEST['before_nid'];
            $before_trade_license = $_REQUEST['before_trade_license'];
            $before_image_delete_path = "";
            $before_nid_delete_path = "";
            $before_trade_license_delete_path = "";

//            print_r($before_nid);
            $common = $this->common;
            $user_type = $common->id_type_name($user_id);
            $user_cookies = $common->user_cookies_data();
            $logged_user_id = $user_cookies['logged_user_id'];
            $logged_user_row_id = $user_cookies['logged_user_row_id'];
            $device = $user_cookies['device'];
            $controller_type = $common->id_type_name($user_id);
            /// define some variable
            $id_maker = $member_id_maker = $generate_password = "";
            $update_amount = 0;
            $validation = $this->validator->vendor_info_validator($controller_type);
            $original_connection = $common->connection;
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;
            }
            else{
                $data = $validation['data'];
                $member_id = $data[':member_id'];

                if (!$data){
                    $return_object['errors'][] = "User data not set";
                }

                //if member id changed
                if ($member_id !=$before_member_id){
                    // check the member id is duplicate? and update the last value
                    try{
                        $member_id_maker = new member_id_maker($controller_type,$logged_user_row_id,$device,"",$common->connection);
                        $sql = " where member_id = :member_id ";
                        $sql_data = array(
                            ":member_id" => $member_id
                        );
                        try{
                            $checker = $common->retriever("customer_vendors","user_id",$sql,$sql_data);
                            if ($checker){
                                $return_object['errors'][] = "Member id already exist";
                            }
                            else{
                                //update the member id
                                $input_last_amount = $common->get_int_without_row_id($member_id);
                                $last_amount = $member_id_maker->last_amount;
                                if ($input_last_amount>$last_amount){
                                    $update_amount = $input_last_amount;
                                }
                                else{
                                    $update_amount = $last_amount;
                                }
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Member id check error for ".$exception->getMessage();
                        }

                    }catch (Exception $exception){
                        $return_object['errors'][] = 'member id error for '.$exception->getMessage();
                    }
                }

                // check any error or fail message available or not. if error or message 0, then send the data
                if (!$return_object['errors'] and !$return_object['messages']){

                    //upload profile image
                    $profile_file_name = "";
                    if (isset($_FILES['image']['name']) and !empty($_FILES['image']['name'])){
                        $upload_profile_image = $common->image_uploader("image",$controller_type."profile",'profile');
                        if ($upload_profile_image['status']){
                            $upload_data = $upload_profile_image['upload_data'];
                            $profile_file_name = $upload_data['file_path'];
                            $before_image_delete_path = project_root.$before_image;
                        }
                    }
                    else{
                        $profile_file_name = $before_image;
                    }
                    
                    //upload nid image
                    $nid_file_name = "";
                    if (isset($_FILES['nid']['name']) and !empty($_FILES['nid']['name'])){
                        $upload_nid_image = $common->image_uploader("nid",$controller_type."nid");
                        if ($upload_nid_image['status']){
                            $upload_data = $upload_nid_image['upload_data'];
                            $nid_file_name = $upload_data['file_path'];
                            if ($before_nid){
                                $before_nid_delete_path = project_root.$before_nid;
                            }

                        }
                    }
                    else{
                        $nid_file_name = $before_nid;
                    }
                    
                    //upload trade_license image
                    $trade_license_file_name = "";
                    if (isset($_FILES['trade_license']['name']) and !empty($_FILES['trade_license']['name'])){
                        $upload_trade_license_image = $common->image_uploader("trade_license",$controller_type."trade_license");
                        if ($upload_trade_license_image['status']){
                            $upload_data = $upload_trade_license_image['upload_data'];
                            $trade_license_file_name = $upload_data['file_path'];
                            if ($before_trade_license){
                                $before_trade_license_delete_path = project_root.$before_trade_license;
                            }

                        }
                    }
                    else{
                        $trade_license_file_name = $before_trade_license;
                    }
                    

                    //first assign last update for member id maker
                    //member id maker
                    if ($member_id_maker){
                        try{
                            $status = $member_id_maker->update($update_amount);
                            if (!$status->status){
                                $return_object['errors'][] = "Member id maker not update";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "id maker last update assign fail for ".$exception->getMessage();
                        }
                    }
                    $before_user_info = $common->retriever("customer_vendors","*","where user_id = :user_id",array(
                        ":user_id" => $user_id
                    ));

                    // send the user data
                    $business_category = "";
                    if (isset($_REQUEST['business_category'])){
                        $business_category = ",business_category=:business_category";
                        $data[':business_category'] = $_REQUEST['business_category'];
                    }
                    $sql = "member_id=:member_id,name=:name,company_name=:company_name,email=:email,mobile=:mobile,alternate_name = :alternate_name,
                    address_line_1=:address_line_1,address_line_2=:address_line_2,active=:active,time=:time,image=:image,
                    area=:area,nid=:nid,trade_license=:trade_license,ware_house_type=:ware_house_type,english_address=:english_address,
                     second_contact=:second_contact,contact_person=:contact_person,bangla_company_name=:bangla_company_name,sales_person=:sales_person
                     $business_category where user_id = :user_id";
                    $data[':image'] = $profile_file_name;
                    $data[':nid'] = $nid_file_name;
                    $data[':trade_license'] = $trade_license_file_name;
                    $data[":user_id"] = $user_id;
                    if (!$return_object['errors'] and !$return_object['messages']){
                        if ($data){
                            try{
//                                print_r($data);
                                $send = $common->modifier("customer_vendors",$sql,$data);
                                if ($send){
//                                    if ($common->is_main_domain() and $user_type == "customer"){
//                                        $sub_domain_info = $this->retriever->sub_domain_info_by_customer($user_id,false);
//                                        if ($sub_domain_info){
//                                            $sub_domain_connection = $common->connection_by_sub_domain($sub_domain_info['db_host'],$sub_domain_info['db_name'],$sub_domain_info['db_user_name'],$sub_domain_info['db_password']);
//                                            if (!$sub_domain_connection){
//                                                $return_object['errors'][] = "Sub domain connection failed";
//                                                return $return_object;
//                                            }
//                                            else{
//                                                $common->connection = $sub_domain_connection;
//                                            }
//                                            $sub_domain_common = $this->common;
//                                            $feature_data = array(
//                                                array(
//                                                    ":type" => "software_email",
//                                                    ":type_option" => "",
//                                                    ":value" => $_REQUEST['email'],
//                                                ),
//                                                array(
//                                                    ":type" => "software_company_name",
//                                                    ":type_option" => "",
//                                                    ":value" => $_REQUEST['company_name'],
//                                                ),
//
//                                            );
//                                            try{
//                                                $sql = "value = :value where type = :type and type_option = :type_option";
//                                                $update_settings = $sub_domain_common->modifier("settings",$sql,$feature_data,true);
//                                                if (!$update_settings){
//                                                    $return_object['errors'][] = "Default settings update failed";
//                                                }
//                                            }catch (Exception $exception){
//                                                $return_object['errors'][] = $exception->getMessage();
//                                            }
//                                            $common->connection = $original_connection;
//
//                                        }
//                                        else{
//                                            $return_object['errors'][] = "Sub domain info not found";
//                                        }
//
//                                        // if company/customer is deactivated
//                                        if (!$data[':active']){
//                                            /// delete crons this company/customer
//                                            $cron_delete = $common->customer_cron_delete($user_id,true);
//                                            $return_object['errors'] = array_merge($return_object['errors'],$cron_delete['errors']);
//                                            $return_object['messages'] = array_merge($return_object['messages'],$cron_delete['messages']);
//                                        }
//
//
//                                    }


                                    // delete before files
                                    if ($before_image_delete_path){
                                        $delete = $common->file_deleter($before_image_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before image not deleted";
                                        }
                                    }
                                    if ($before_nid_delete_path){
                                        $delete = $common->file_deleter($before_nid_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before nid not deleted";
                                        }
                                    }
                                    if ($before_trade_license_delete_path){
                                        $delete = $common->file_deleter($before_trade_license_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before trade license not deleted";
                                        }
                                    }


                                    $return_object['member_id'] = $member_id;
                                    $return_object['messages'][] = "Data successfully updated.";
                                    $return_object['status'] = 1;

                                    $software_info = $this->retriever->software_info();
                                    if ($software_info['offline']['active']) {
                                        /// get user info for offline save
                                        $customer_data_for_offline = $this->other->customer_data_for_offline($user_id);
                                        $return_object = array_merge($return_object, $customer_data_for_offline);
                                    }
                                    /// record for activities this task
                                    try{
                                        $activity_description = "";
                                        if ($before_user_info){
                                            $activity_description = $common->before_current_template_generator(array(
                                                "company name" => array($before_user_info['company_name'],$data[':company_name']),
                                                "contact person" => array($before_user_info['name'],$data[':name']),
                                                "bangla name" => array($before_user_info['bangla_company_name'],$data[':bangla_company_name']),
                                                "mobile" => array($before_user_info['mobile'],$data[':mobile']),
                                            ));

                                        }
                                        $record = $common->add_activities("edit_$user_type",$user_id,$activity_description);
                                        if (!$record){
                                            $return_object['errors'][] = "Activity record failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                    }

                                }
                                else{
                                    $return_object['errors'][] = "User data update fail of ".$controller_type;
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Data send fail for ".$exception->getMessage();
                            }

                        }
                        else{
                            $return_object['errors'][] = "User Data empty";
                        }
                    }

                }

            }
            return $return_object;
        }
        function edit_item(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $item_id = $before_image = $before_image_delete_path = "";
            if (!isset($_REQUEST['item_id'])){
                $return_object['errors'][] = "Item id not defined";
            }
            else{
                $item_id = $_REQUEST['item_id'];
            }
            if (!isset($_REQUEST['before_image'])){
                $return_object['errors'][] = "Before image not defined";
            }
            else{
                $before_image = $_REQUEST['before_image'];
            }


            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }

            $validation = $this->validator->item_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else {
                $data = $validation['data'];
                if (!$data){
                    $return_object['errors'][] = "Item data not set";
                }
                if(!$common->error_in_object($return_object)){
                    $before_item_info = $common->retriever("items","name,alternate_name,bangla_item_name,id","where item_id = :item_id",array(
                        ":item_id" => $item_id
                    ));


                    //item image upload
                    $item_image = "";
                    if (isset($_FILES['image']['name']) and !empty($_FILES['image']['name'])){
                        $upload_image = $common->image_uploader("image","item",'item');
                        if ($upload_image['status']){
                            $upload_data = $upload_image['upload_data'];
                            $item_image = $upload_data['file_path'];
                            $before_image_delete_path = project_root.$before_image;
                        }
                    }
                    else{
                        $item_image = $before_image;
                    }

                    if (!$common->error_in_object($return_object)){
                        /// update default unit name
                        $default_unit_id = $_REQUEST['default_unit_id'];
                        $unit_sql = "unit_name=:unit_name where id = :unit_id";
                        $unit_data = array(
                            ":unit_name" => $_REQUEST['item_unit'],
                            ":unit_id" => $default_unit_id
                        );
                        try{
                            $update_unit = $common->modifier("item_units",$unit_sql,$unit_data);
                            if (!$update_unit){
                                $return_object['errors'][] = "Default unit name update failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }

                        $data[':image'] = $item_image;
                        $data[':item_id'] = $item_id;
                        $sql ="name=:name,code=:code,category=:category,selling_price=:selling_price,purchase_price=:purchase_price,
                        offer_price=:offer_price,barcode=:barcode,image=:image,notification_switch=:notification_switch,
                        notification_amount=:notification_amount,vat_type=:vat_type,vat_amount=:vat_amount,
                        sale_labor_cost_type=:sale_labor_cost_type,sale_labor_cost_amount=:sale_labor_cost_amount,
                        purchase_labor_cost_type=:purchase_labor_cost_type,purchase_labor_cost_amount=:purchase_labor_cost_amount,
                        sale_commission_type=:sale_commission_type,sale_commission_amount=:sale_commission_amount,
                        purchase_commission_type=:purchase_commission_type,purchase_commission_amount=:purchase_commission_amount,
                        active=:active,for_sale=:for_sale,for_purchase=:for_purchase,stock_trace=:stock_trace,first_in_first_out=:first_in_first_out,
                        average_price_day=:average_price_day,tax_account_id = :account_id,brand=:brand,group_id=:group_id,alternate_name=:alternate_name,
                        model_number=:model_number,bangla_item_name=:bangla_item_name      
                         where item_id=:item_id";

                        try {
                            $send = $common->modifier("items", $sql, $data);
                            if ($send) {
                                // delete before files
                                if ($before_image_delete_path){
                                    $delete = $common->file_deleter($before_image_delete_path);
                                    if (!$delete){
                                        $return_object['errors'][] = "Before image not deleted";
                                    }
                                }

                                $branch_ids = array();
                                if (isset($_REQUEST['permission_branches'])){
                                    $branch_ids = $_REQUEST['permission_branches'];
                                    if ($branch_ids){
                                        if ($branch_ids[0] == 'all'){
                                            $branch_ids = array();
                                            $branches = $this->retriever->branches();
                                            if (isset($branches['find_data'])){
                                                $branches = $branches['find_data'];
                                                foreach ($branches as $branch){
                                                    $branch_ids[] = $branch['branch_id'];
                                                }
                                            }


                                        }
                                    }
                                }

                                $before_assigned_data = $common->retriever("branch_items","branch_id","where item_id = :item_id and active != :delete",array(
                                    ":item_id" => $item_id,
                                    ":delete" => 2
                                ),true);

                                foreach ($branch_ids as $line_branch_id){
                                    $filter = $common->filter_in_array($before_assigned_data,array(
                                        "branch_id" => $line_branch_id
                                    ),false);
                                    if (!$filter){
                                        $_REQUEST['item_id'] = $item_id;
                                        $_REQUEST['branch_id'] = $line_branch_id;
                                        $_REQUEST['quantity'] = 0;
                                        $_REQUEST['item_unit'] = $default_unit_id;
                                        $_REQUEST['date'] = date("Y-m-d");
                                        $_REQUEST['assign'] = 0;
                                        $_REQUEST['price'] = $data[':purchase_price'];
                                        $passed = new passed();
                                        $item_to_branch = $passed->add_item_to_branch();
                                        $return_object = $common->merge_return_objects($return_object,$item_to_branch);

                                    }
                                }
                                //// first deactivate all branch items
                                try{
                                    $updates = $common->modifier("branch_items","active  = :status where item_id = :item_id",array(
                                        ":status" => 0,
                                        ":item_id" => $item_id
                                    ));
                                    if ($updates){
                                        $update_entries = array();
                                        foreach ($branch_ids as $line_branch_id){
                                            $update_entries[] = array(
                                                ":branch_id" => $line_branch_id,
                                                ":item_id" => $item_id,
                                                ":active" => 1
                                            );
                                        }
                                        if ($update_entries){
                                            $update = $common->modifier("branch_items","active = :active where branch_id = :branch_id and item_id = :item_id",$update_entries,true);
                                            if (!$update){
                                                $return_object['errors'][] = "Reactive failed of branch items";
                                            }
                                        }
                                    }
                                    else{
                                        $return_object['errors'][] = "Deactive failed of branch items";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = $exception->getMessage();
                                }

                                $return_object['messages'][] = "Data successfully updated.";
                                $return_object['status'] = 1;
                                $return_object['item_id'] = $item_id;

                                $software_info = $this->retriever->software_info();
                                if ($software_info['offline']['active']) {
                                    //// get item data for offline save
                                    $item_data_for_offline = $this->other->item_data_for_offline($item_id);
                                    $return_object = array_merge($return_object, $item_data_for_offline);
                                }

                                /// record for activities this task
                                try{
                                    $activity_description = "";
                                    if ($before_item_info){
                                        $activity_description = $common->before_current_template_generator(array(
                                            "name" => array($before_item_info['name'],$data[':name']),
                                            "alternate_name" => array($before_item_info['alternate_name'],$data[':alternate_name']),
                                            "bangla name" => array($before_item_info['bangla_item_name'],$data[':bangla_item_name']),
                                        ));

                                    }
                                    $record = $common->add_activities("edit_item",$item_id,$activity_description);
                                    if (!$record){
                                        $return_object['errors'][] = "Activity record failed";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                }
                            }
                            else{
                                $return_object['errors'][] = "Item update fail ";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Item data update fail for ".$exception->getMessage();
                        }


                    }

                    if ($before_item_info){
                        $next_sql = "where id < :current_id and active != :delete order by time desc";
                        $next_sql_data = array(
                            ":current_id" => $before_item_info['id'],
                            ":delete" => 2
                        );
                        $next_item_info = $common->retriever("items","item_id",$next_sql,$next_sql_data);
                        if ($next_item_info){
                            $return_object['next_item_id'] = $next_item_info['item_id'];

                        }
                    }
                }

            }
            return $return_object;
        }

        function edit_item_from_pos(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $item_id = $before_image = $before_image_delete_path = "";
            if (!isset($_REQUEST['item_id'])){
                $return_object['errors'][] = "Item id not defined";
            }
            else{
                $item_id = $_REQUEST['item_id'];
            }


            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }

            $validation = $this->validator->pos_item_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else {
                $data = $validation['data'];
                if (!$data){
                    $return_object['errors'][] = "Item data not set";
                }
                if(!$common->error_in_object($return_object)){


                    if (!$common->error_in_object($return_object)){

                        $data[':item_id'] = $item_id;
                        $sql ="name=:name,offer_price=:offer_price,selling_price=:selling_price where item_id=:item_id";

                        try {
                            $send = $common->modifier("items", $sql, $data);
                            if ($send) {
                                $return_object['messages'][] = "Data successfully updated.";
                                $return_object['status'] = 1;
                                $return_object['item_id'] = $item_id;
                                $return_object['data'] = array(
                                    "offer_price" => $data[':offer_price'],
                                    "selling_price" => $data[':selling_price'],
                                    "name" => $data[':name'],
                                    "item_id" => $data[':item_id'],
                                );

                                /// record for activities this task
                                try{
                                    $record = $common->add_activities("edit_item",$item_id);
                                    if (!$record){
                                        $return_object['errors'][] = "Activity record failed";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                }
                            }
                            else{
                                $return_object['errors'][] = "Item update fail ";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Item data update fail for ".$exception->getMessage();
                        }


                    }
                }

            }
            return $return_object;
        }

        function edit_bank_cash(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }
            /// define some variable
            $user_id = "";
            if (isset($_REQUEST['bank_id'])){
                $user_id = $_REQUEST['bank_id'];
            }
            else{
                $return_object['errors'][] = "Bank id undefined";
            }
            $validation = $this->validator->bank_cash_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else {
                $data = $validation['data'];
                $data[":bank_id"] = $user_id;
                if (!$data){
                    $return_object['errors'][] = "Bank data not set";
                }
                if(!$common->error_in_object($return_object)){
                    // send the bank cash data
                    $balance = 0;
                    if (isset($_REQUEST['initial_balance'])) {
                        $balance = $_REQUEST['initial_balance'];
                    }
                    $sql = "balance = balance + :new_balance,name=:name,description=:description,type=:type,time=:time,
                    active=:active,account_number=:account_number   
                    where bank_id=:bank_id";
                    if (isset($validation['data'])){
                        $data[':new_balance'] = $balance;
                        try {
                            $send = $common->modifier("bank_cashes", $sql, $data);
                            if ($send) {
                                $return_object['messages'][] = "Data successfully updated.";
                                $return_object['status'] = 1;
                                $return_object['bank_id'] = $user_id;

                                /// edit accounts type also which name is bank cashes
                                try{
                                    $accounts_sql = "name = :name, comment = :comment where dependency = :dependency";
                                    $update_accounts_type = $common->modifier("map_sources",$accounts_sql,array(
                                        ":name" => $data[':name'],
                                        ":comment" => $data[':description'],
                                        ":dependency" => $user_id,
                                    ));
                                    if (!$update_accounts_type){
                                        $return_object['errors'][] = "Accounts data not update";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = $exception->getMessage();
                                }

                                /// assign this activity
                                try{
                                    $assign_activity = $common->add_activities("edit_bank_cash",$user_id);
                                    if (!$assign_activity){
                                        $return_object['errors'][] = "Activity not saved";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = $exception->getMessage();
                                }

                                // if initiate balance is available

                                if ($balance){
                                    $initial_description = $_REQUEST['initial_description'];
                                    $columns = "bank_id,amount,description,time,active";
                                    $values = ":bank_id,:amount,:description,:time,:active";
                                    $data = array(
                                        ":bank_id" => $user_id,
                                        ":amount" => $balance,
                                        ":description" => $initial_description,
                                        ":time" => $common->custom_time(),
                                        ":active" => 1
                                    );
                                    $save = $common->creator("bank_cash_initial_amounts",$columns,$values,$data);
                                    if (!$save){
                                        $return_object['errors'][] = "Initial balance record failed";
                                    }
                                    else{
                                        // create a document id for accounts
                                        try{
                                            $bank_id = $user_id;
                                            /// get account id by dependency
                                            $sql = "inner join map_sources on map_sources.dependency = bank_cashes.bank_id
                                            where bank_id = :bank_id 
                                            ";

                                            $columns = "bank_cashes.*,map_sources.id as account_id";
                                            $account_info = $common->retriever("bank_cashes",$columns,$sql,array(
                                                ":bank_id" => $bank_id
                                            ));
                                            if ($account_info){
                                                $document_info = $common->document_creator("bank_cash","initial_balance");
                                                if ($document_info){
                                                    $method = "cash_equivalent";
                                                    if ($account_info['type'] == "cash"){
                                                        $method = "cash_only";
                                                    }
                                                    $document_id = $document_info['document_id'];
                                                    $account_model = array(
                                                        "document_type" => "bank_cash",
                                                        "document_id" => $document_id,
                                                        "source" => array(
                                                            array(
                                                                "name" => "amount",
                                                                "amount" => $balance,
                                                                "source_id" => '',
                                                                "account_id" => $account_info['account_id'],
                                                                "method" => $method,
                                                                "note" => $initial_description,
                                                                "advance_source" => $user_id,
                                                            )
                                                        )
                                                    );
                                                    //// record accounts data
                                                    try{
                                                        $status = $common->account_manager($account_model);
                                                        if (!$status){
                                                            $return_object['errors'][] = "Accounts not adjust";
                                                        }
                                                        else{
                                                            /// assign this activity
                                                            try{
                                                                $assign_activity = $common->add_activities("bank_cash_initial_balance",$user_id);
                                                                if (!$assign_activity){
                                                                    $return_object['errors'][] = "Activity not saved";
                                                                }
                                                            }catch (Exception $exception){
                                                                $return_object['errors'][] = $exception->getMessage();
                                                            }
                                                        }
                                                    }catch (Exception $exception){
                                                        $return_object['errors'][] = $exception->getMessage();
                                                    }

                                                }
                                                else{
                                                    $return_object['errors'][] = "DocumentType create fail";
                                                }
                                            }
                                            else{
                                                $return_object['errors'][] = "Account info not found";
                                            }

                                        }catch (Exception $exception){
                                            $return_object['errors'][] = $exception->getMessage();
                                        }
                                    }
                                }

                            }
                            else{
                                $return_object['errors'][] = "Bank cash update fail ";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Bank cash data update fail for ".$exception->getMessage();
                        }
                    }


                }

            }
            return $return_object;
        }
        function software_info_update($non_logged_user = false){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $original_connection = $common->connection;
            $customer_id = "";
            $sub_domain_info = array();
            $crons_model = array(
                "software_recurring_service" => "recurring_service",
                "software_service_notification" => "service_notification",
                "software_due_notification" => "due_notification",
            );
            if (!$non_logged_user){
                require_once project_root."controllers/handler/security.php";
                if ($common->error_in_object($return_object)){
                    return $return_object;
                }
            }

            if (isset($_REQUEST['type']) and isset($_REQUEST['value'])){
                $type = $_REQUEST['type'];
                $value = $_REQUEST['value'];

                $before_image_delete_path = "";
                /// if any other case
                if ($type == "software_pos_print_logo"){
                    $before_image = $_REQUEST['before_image'];
                    $image_file_name = "";
                    if(isset($_FILES['image']['name']) and  !empty($_FILES['image']['name'])){
                        $upload_nid = $common->image_uploader("image","Pos print logo");
                        if ($upload_nid['status']){
                            $upload_data = $upload_nid['upload_data'];
                            $image_file_name = $upload_data['file_path'];
                            $before_image_delete_path = project_root.$before_image;
                        }
                    }
                    else{
                        $image_file_name = $before_image;
                    }
                    $value = array(
                        "logo_switch" => $value,
                        "image" => $image_file_name
                    );
                    $value = json_encode($value);

                }
                /// save in main domain
                $customer_settings_model = array(
                    "software_recurring_service" => "recurring_service_switch",
                    "software_service_notification" => "service_notification_switch",
                    "software_due_notification" => "due_notification_switch",
                    "software_referral_bonus" => "referral_bonus",
                    "software_sms" => "sms",
                );
                $sub_domain = $common->sub_domain();
                $customer_settings = false;
                if (isset($_REQUEST['customer_settings'])){
                    if ($_REQUEST['customer_id']){
                        $customer_settings = true;
                    }
                }
                if ((isset($customer_settings_model[$type]) and $sub_domain) or $customer_settings){

                    $main_domain_common = $main_domain_retriever = null;
                    if ($sub_domain or $customer_settings){
                        if ($sub_domain){
                            $common->connection = $common->main_domain_connection;
                        }

                        $main_domain_common = $this->common;
                        $main_domain_retriever = $this->retriever;
                        if ($customer_settings){
                            $sub_domain_info = $main_domain_retriever->sub_domain_info_by_customer($_REQUEST['customer_id']);
                        }
                        else{
                            $sub_domain_info = $main_domain_retriever->sub_domain_info($sub_domain);
                        }

                        if (!$sub_domain_info){
                            $return_object['errors'][] = "Sub domain info not found";
                            return $return_object;
                        }
                        else{
                            $customer_id = $sub_domain_info['customer_id'];
                            try{
                                $last_update = new assign_last_update($type,"","","",$value,"settings",$customer_id,$common->connection);
                                if ($last_update->status){
                                    $return_object['status'] = 1;
                                    /// record for activities this task
                                    $activity = "change_".$type;
                                    // delete before files
                                    if ($before_image_delete_path){
                                        $delete = $common->file_deleter($before_image_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before image not deleted";
                                        }
                                    }

                                    try{
                                        $record = $common->add_activities($activity,$customer_id);
                                        if (!$record){
                                            $return_object['errors'][] = "Activity record failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                    }

                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = $exception->getMessage();
                            }

                            $common->connection = $original_connection;


                        }

                    }


                }
                else{
                    if ($type == "software_favicon" or $type == "software_logo"  or $type == "software_login_banner" or $type == "software_share_image" ){
                        $before_file = "";
                        if (isset($_REQUEST['before_file'])){
                            $before_file = $_REQUEST['before_file'];
                            /// first upload new file
                            if (isset($_FILES['image']['name']) and !empty($_FILES['image']['name'])){
                                $upload = $common->image_uploader("image","".$type);
                                if ($upload['status']){
                                    $upload_data = $upload['upload_data'];
                                    $value = $upload_data['file_path'];
                                    /// for change of visual front current file
                                    $return_object['file'] = $value;
                                    // don't delete share image. because this public post get an error without image
                                    if ($type != "software_share_image" and $type != "software_logo"){
                                        if ($before_file != "static/app/assets/img/default/heshablogo.png" and $before_file != "favicon.png" ){
                                            $delete_path = project_root.$before_file;
                                            if ($delete_path){
                                                $delete = $common->file_deleter($delete_path);
                                                if (!$delete){
                                                    $return_object['errors'][] = "Before image not deleted";
                                                }
                                            }
                                        }
                                    }

                                }
                            }
                            else{

                                if ($type != "software_share_image"){
                                    $return_object['errors'][] = "File empty";
                                }
                                else{
                                    $value = $before_file;
                                }

                            }

                        }
                        else{
                            $return_object['errors'][] = "Before file not found";
                        }
                    }

                    if (!$common->error_in_object($return_object)){
                        try{
                            $last_update = new assign_last_update($type,"","","",$value,"settings","",$common->connection);
                            if ($last_update->status){
                                $return_object['status'] = 1;
                                /// record for activities this task
                                $activity = "change_".$type;

                                // delete before files
                                if ($before_image_delete_path){
                                    $delete = $common->file_deleter($before_image_delete_path);
                                    if (!$delete){
                                        $return_object['errors'][] = "Before image not deleted";
                                    }
                                }

                                try{
                                    $record = $common->add_activities($activity,"");
                                    if (!$record){
                                        $return_object['errors'][] = "Activity record failed";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                }

                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }
                }

                // if cron model is available then cron setup is continue
                if (isset($crons_model[$type])){
                    $cron_type = $crons_model[$type];
                    if ($value){
                        /// switch  on
                        $cron_add = $common->cron_add($cron_type,$customer_id);
                        if ($cron_add){
                            // if customer id is available then customer connection is on
                            if ($customer_id and $sub_domain_info){
                                if (!$sub_domain){
                                    $sub_domain_connection = $common->connection_by_sub_domain($sub_domain_info['db_host'],$sub_domain_info['db_name'],$sub_domain_info['db_user_name'],$sub_domain_info['db_password']);
                                    if (!$sub_domain_connection){
                                        $return_object['errors'][] = "Sub domain connection failed";
                                    }
                                    else{
                                        $common->connection = $sub_domain_connection;
                                    }
                                }

                            }
                            $current_date = date("Y-m-d");
                            // update recurring date available services
                            if ($cron_type == "recurring_service"){
                                /// check next recurring service from today
                                $sql = "left join documents on documents.id = services.document_row_id  
                                where services.recurring_date < :today and 
                                documents.active != :active and documents.type_option = :type_option";
                                $sql_data = array(
                                    ":today" => $current_date,
                                    ":active" => 2,
                                    ":type_option" => "recurring_service"
                                );
                                $columns = "start_date,document_row_id,days_of_period";
                                $get_data = $common->retriever("services",$columns,$sql,$sql_data,true);
                                if ($get_data){
                                    $update_entries = array();
                                    foreach ($get_data as $document){
                                        $document_row_id = $document['document_row_id'];
                                        $start_date = $document['start_date'];
                                        $days_of_period = $document['days_of_period'];
                                        $next_date = $common->next_recurring_date($start_date,$current_date,$days_of_period);
                                        $update_entries[] = array(
                                            ":recurring_date" => $next_date,
                                            ":document_row_id" => $document_row_id
                                        );

                                    }
                                    $update_sql = "recurring_date = :recurring_date where document_row_id = :document_row_id";
                                    try{
                                        $update = $common->modifier("services",$update_sql,$update_entries,true);
                                        if (!$update){
                                            $return_object['errors'][] = "Next recurring date not update";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = $exception->getMessage();
                                    }
                                    if ($common->error_in_object($return_object)){
                                        $return_object['status'] = 0;
                                    }
                                }
                            }
                            // update notify date available unpaid services
                            elseif ($cron_type == "service_notification"){
                                /// check next service notification from today
                                $sql = "left join documents on documents.id = services.document_row_id  
                                where services.notify_date < :today and  documents.payment_status != :payment_status and 
                                documents.active != :active and documents.type_option = :type_option";
                                $sql_data = array(
                                    ":today" => $current_date,
                                    ":active" => 2,
                                    ":type_option" => "one_time_service",
                                    ":payment_status" => "paid",
                                );
                                $columns = "issue_date,document_row_id";
                                $get_data = $common->retriever("services",$columns,$sql,$sql_data,true);

                                if ($get_data){
                                    $update_entries = array();
                                    foreach ($get_data as $document){
                                        $document_row_id = $document['document_row_id'];
                                        $start_date = $document['issue_date'];
                                        $days_of_period = 7;
                                        $next_date = $this->common->next_recurring_date($start_date,$current_date,$days_of_period);
                                        $update_entries[] = array(
                                            ":notify_date" => $next_date,
                                            ":document_row_id" => $document_row_id
                                        );

                                    }

                                    $update_sql = "notify_date = :notify_date where document_row_id = :document_row_id";
                                    try{
                                        $update = $common->modifier("services",$update_sql,$update_entries,true);
                                        if (!$update){
                                            $return_object['errors'][] = "Next notify date not update";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = $exception->getMessage();
                                    }
                                    if ($common->error_in_object($return_object)){
                                        $return_object['status'] = 0;
                                    }
                                }
                            }
                            elseif ($cron_type == "due_notification"){
                                /// check next due notification service from today
                                $sql = "left join documents on documents.id = invoice_bills.document_row_id  
                                where invoice_bills.notify_date < :today and  documents.payment_status != :payment_status and 
                                documents.active != :active and documents.type_option = :type_option";
                                $sql_data = array(
                                    ":today" => $current_date,
                                    ":active" => 2,
                                    ":type_option" => "cash_sale",
                                    ":payment_status" => "paid",
                                );
                                $columns = "due_date,document_row_id";
                                $get_data = $common->retriever("invoice_bills",$columns,$sql,$sql_data,true);

                                if ($get_data){
                                    $update_entries = array();
                                    foreach ($get_data as $document){
                                        $document_row_id = $document['document_row_id'];
                                        $start_date = $document['due_date'];
                                        $start_date = $this->common->next_time(1,0,0,"Y-m-d",$start_date);
                                        $days_of_period = 7;
                                        $next_date = "0000-00-00";
                                        if ($start_date <= $current_date){
                                            $next_date = $start_date;
                                        }
                                        else{
                                            $next_date = $common->next_recurring_date($start_date,$current_date,$days_of_period);
                                        }
                                        $update_entries[] = array(
                                            ":notify_date" => $next_date,
                                            ":document_row_id" => $document_row_id
                                        );

                                    }

                                    $update_sql = "notify_date = :notify_date where document_row_id = :document_row_id";
                                    try{
                                        $update = $common->modifier("services",$update_sql,$update_entries,true);
                                        if (!$update){
                                            $return_object['errors'][] = "Next notify date not update";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = $exception->getMessage();
                                    }
                                    if ($common->error_in_object($return_object)){
                                        $return_object['status'] = 0;
                                    }
                                }
                            }

                            $common->connection = $original_connection;
                        }

                    }
                    else{
                        // switch off
                        $cron_delete = $common->cron_delete($cron_type,$customer_id);
                        if (!$cron_delete){
                            $return_object['status'] = 0;
                            $return_object['errors'][] = "Cron not delete";
                        }
                    }


                }


            }
            else{
                $return_object['errors'][] = "Data not found";
            }



            return $return_object;
        }
        function user_setting_update(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }

            if (isset($_REQUEST['type']) and isset($_REQUEST['value'])){
                $type = $_REQUEST['type'];
                $value = $_REQUEST['value'];
                $type_option = "controller";
                if (isset($_REQUEST['type_option'])){
                    $type_option = $_REQUEST['type_option'];
                }
                if (!$common->error_in_object($return_object)){
                    try{
                        $last_update = new assign_last_update($type,$type_option,"","",$value,"settings",$common->logged_user_id(),$common->connection);
                        if ($last_update->status){
                            $return_object['status'] = 1;

                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }

            }
            else{
                $return_object['errors'][] = "Data not found";
            }



            return $return_object;
        }
        function balance_sheet_template_adjustment(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }

            $template = array();

            if (isset($_REQUEST['parents'])){
                $parents = $_REQUEST['parents'];
                foreach ($parents as $parent){
                    if (isset($_REQUEST[$parent."_childes"])){
                        $childes = $_REQUEST[$parent."_childes"];
                        foreach ($childes as $child){
                            if (isset($_REQUEST[$parent."_".$child."_account_ids"])){
                                $account_ids = $_REQUEST[$parent."_".$child."_account_ids"];
                                $template[] = array(
                                    "parent" => $parent,
                                    $child => $account_ids,
                                    "key" => $child
                                );
                            }
                        }
                    }

                }
            }
            $before_template = $this->retriever->balance_sheet_template();
            $before_template = $before_template['balance_sheet_template'];
            $new_template = array();

            foreach ($before_template as $field){

                $parent = $field['parent'];
                $keys = array_keys($field);
                $field_key = $keys[1];
                $filter_into_template = $common->filter_in_array($template,array(
                    "parent" => $parent,
                    "key" => $field_key
                ),false);

                if ($filter_into_template){
                    unset($filter_into_template['key']);
                    $new_template[] = $filter_into_template;
                }
                else{
                    $field[$field_key] = array();
                    $new_template[] = $field;
                }

            }

            $type = "software_balance_sheet_template";
            $value = json_encode($new_template);
            $type_option = "";

            if (!$common->error_in_object($return_object)){
                try{
                    $last_update = new assign_last_update($type,$type_option,"","",$value,"settings","",$common->connection);
                    if ($last_update->status){
                        $return_object['status'] = 1;

                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }
            }

            return $return_object;
        }
        function cash_flow_template_adjustment(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }

            $template = array();

            if (isset($_REQUEST['parents'])){
                $parents = $_REQUEST['parents'];
                foreach ($parents as $parent){
                    if (isset($_REQUEST[$parent."_childes"])){
                        $childes = $_REQUEST[$parent."_childes"];
                        foreach ($childes as $child){
                            if (isset($_REQUEST[$parent."_".$child."_account_ids"])){
                                $account_ids = $_REQUEST[$parent."_".$child."_account_ids"];
                                $template[] = array(
                                    "parent" => $parent,
                                    $child => $account_ids,
                                    "key" => $child,
                                );
                            }
                        }
                    }

                }
            }
            $before_template = $this->retriever->cash_flow_template();
            $before_template = $before_template['cash_flow_template'];
            $new_template = array();

            foreach ($before_template as $field){

                $parent = $field['parent'];
                $keys = array_keys($field);
                $field_key = $keys[1];
                $filter_into_template = $common->filter_in_array($template,array(
                    "parent" => $parent,
                    "key" => $field_key
                ),false);

                if ($filter_into_template){
                    unset($filter_into_template['key']);
                    $new_template[] = $filter_into_template;
                }
                else{
                    $field[$field_key] = array();
                    $new_template[] = $field;
                }

            }

            $type = "software_cash_flow_template";
            $value = json_encode($new_template);
            $type_option = "";

            if (!$common->error_in_object($return_object)){
                try{
                    $last_update = new assign_last_update($type,$type_option,"","",$value,"settings","",$common->connection);
                    if ($last_update->status){
                        $return_object['status'] = 1;

                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }
            }

            return $return_object;
        }
        function share_info_update()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $description = $_REQUEST['description'];
            $type = "software_share_description";
            $value = $description;
            $before_file = $_REQUEST['before_file'];
            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            $return_object = array_merge($return_object,$description_update);

            // share image update
            $_REQUEST['type'] = "software_share_image";
            $_REQUEST['value'] = "";
            $image_update = $this->software_info_update();
            $return_object = array_merge($return_object,$image_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
            }

            return $return_object;
        }
        function update_about_seo()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $title = $_REQUEST['title'];
            $content = $_REQUEST['content'];
            $keywords = $_REQUEST['keywords'];
            $image_path = "";
            $before_image = $_REQUEST['before_image'];
            $image_upload = $this->common->image_uploader("image","about page seo");
            if ($image_upload['status']){
                $upload_data = $image_upload['upload_data'];
                $image_path = $upload_data['file_path'];
            }
            if (!$image_path){
                $image_path = $before_image;
            }


            $type = "software_about_page_seo";
            $data = array(
                "title" => $title,
                "content" => $content,
                "keywords" => $keywords,
                "image" => $image_path
            );
            $value = json_encode($data);

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            if (!$this->common->error_in_object($return_object)){
                $description_update = $this->software_info_update();
                $return_object = array_merge($return_object,$description_update);
            }


            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }
        function update_about_banner_bg()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $image_path = "";
            $before_image = $_REQUEST['before_image'];
            $image_upload = $this->common->image_uploader("image","about page banner bg");
            if ($image_upload['status']){
                $upload_data = $image_upload['upload_data'];
                $image_path = $upload_data['file_path'];
            }

            $type = "software_about_page_banner_bg";
            $data = $image_path;
            $value = $data;

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            if ($description_update['status']){
                $delete_path = project_root.$before_image;
                if ($delete_path){
                    $delete = $this->common->file_deleter($delete_path);
                    if (!$delete){
                        $return_object['errors'][] = "Before image not deleted";
                    }
                }
            }
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }
        function update_about_custom_price_logo()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $image_path = "";
            $before_image = $_REQUEST['before_image'];
            $image_upload = $this->common->image_uploader("image","about page custom price logo");
            if ($image_upload['status']){
                $upload_data = $image_upload['upload_data'];
                $image_path = $upload_data['file_path'];
            }

            $type = "software_about_page_custom_price_logo";
            $data = $image_path;
            $value = $data;

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            if ($description_update['status']){
                $delete_path = project_root.$before_image;
                if ($delete_path){
                    $delete = $this->common->file_deleter($delete_path);
                    if (!$delete){
                        $return_object['errors'][] = "Before image not deleted";
                    }
                }
            }
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }

        function update_about_faq_image()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $image_path = "";
            $before_image = $_REQUEST['before_image'];
            $image_upload = $this->common->image_uploader("image","about page faq image");
            if ($image_upload['status']){
                $upload_data = $image_upload['upload_data'];
                $image_path = $upload_data['file_path'];
            }

            $type = "software_about_page_faq_image";
            $data = $image_path;
            $value = $data;

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            if ($description_update['status']){
                $delete_path = project_root.$before_image;
                if ($delete_path){
                    $delete = $this->common->file_deleter($delete_path);
                    if (!$delete){
                        $return_object['errors'][] = "Before image not deleted";
                    }
                }
            }
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }

        function update_about_socials()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $facebook = $_REQUEST['facebook'];
            $twitter = $_REQUEST['twitter'];
            $linkedin = $_REQUEST['linkedin'];
            $youtube = $_REQUEST['youtube'];
            $type = "software_about_page_socials";
            $data = array(
                "facebook" => $facebook,
                "twitter" => $twitter,
                "linkedin" => $linkedin,
                "youtube" => $youtube,
            );
            $value = json_encode($data);

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            if (!$this->common->error_in_object($return_object)){
                $description_update = $this->software_info_update();
                $return_object = array_merge($return_object,$description_update);
            }


            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }
        function update_about_footer_links()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $link_1_name = $_REQUEST['link_1_name'];
            $link_1_link = $_REQUEST['link_1_link'];

            $link_2_name = $_REQUEST['link_2_name'];
            $link_2_link = $_REQUEST['link_2_link'];

            $link_3_name = $_REQUEST['link_3_name'];
            $link_3_link = $_REQUEST['link_3_link'];

            $link_4_name = $_REQUEST['link_4_name'];
            $link_4_link = $_REQUEST['link_4_link'];


            $type = "software_about_page_footer_links";
            $data = array(
                "link_1" => array(
                    "name" => $link_1_name,
                    "link" => $link_1_link
                ),
                "link_2" => array(
                    "name" => $link_2_name,
                    "link" => $link_2_link
                ),
                "link_3" => array(
                    "name" => $link_3_name,
                    "link" => $link_3_link
                ),
                "link_4" => array(
                    "name" => $link_4_name,
                    "link" => $link_4_link
                ),

            );
            $value = json_encode($data);

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            if (!$this->common->error_in_object($return_object)){
                $description_update = $this->software_info_update();
                $return_object = array_merge($return_object,$description_update);
            }


            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }

        function update_about_rsc()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $first_line = $_REQUEST['first_line'];
            $second_line = $_REQUEST['second_line'];
            $third_line = $_REQUEST['third_line'];
            $third_line_icon = $_REQUEST['third_line_icon'];
            $third_line_icon_title = $_REQUEST['third_line_icon_title'];
            $fourth_line = $_REQUEST['fourth_line'];
            $video_title = $_REQUEST['video_title'];
            $video_link = $_REQUEST['video_link'];


            $type = "software_about_page_rsc";
            $data = array(
                "first_line" => $first_line,
                "second_line" => $second_line,
                "third_line" => $third_line,
                "third_line_icon" => $third_line_icon,
                "third_line_icon_title" => $third_line_icon_title,
                "fourth_line" => $fourth_line,
                "video_title" => $video_title,
                "video_link" => $video_link
            );
            $value = json_encode($data);

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }

        function update_about_attention()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $big_size = $_REQUEST['big_size'];
            $small_size = $_REQUEST['small_size'];


            $type = "software_about_page_attention";
            $data = array(
                "big_size" => $big_size,
                "small_size" => $small_size
            );
            $value = json_encode($data);

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }
        function update_about_form_heading()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $message = $_REQUEST['heading'];


            $type = "software_about_page_form_heading";
            $data = $message;
            $value = $data;

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }
        function update_about_price_plan_heading()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $message = $_REQUEST['heading'];


            $type = "software_about_page_price_plan_heading";
            $data = $message;
            $value = $data;

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }
        
        function update_about_script()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $script = $_REQUEST['script'];


            $type = "software_about_page_script";
            $data = $script;
            $value = $data;

            // description update
            $_REQUEST['type'] = $type;
            $_REQUEST['value'] = $value;
            $description_update = $this->software_info_update();
            $return_object = array_merge($return_object,$description_update);

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
                $return_object['data'] = $data;
            }

            return $return_object;
        }

        function new_password(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->new_password_validation();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $original_connection = $this->common->connection;
                if (isset($_SESSION['confirmation'])){
                    $confirmation_info = $_SESSION['confirmation'];
                    $user_id = $confirmation_info['user_id'];
                    $repeat_password = $_REQUEST['repeat_password'];
                    $new_password = $_REQUEST['new_password'];
                    if ($new_password != $repeat_password){
                        $return_object['messages'][] = "Password not matched";
                    }
                    else{
                        $md5_password = md5($new_password);
                        $sql = "password=:password where user_id = :user_id";
                        $sql_data = array(
                            ":password" => $md5_password,
                            ":user_id" => $user_id
                        );

                        try{
                            $update = $this->common->modifier("controllers",$sql,$sql_data);
                            if ($update){
                                $return_object['status'] = 1;
                                unset($_SESSION['confirmation']);
                                if ($this->common->is_main_domain()){
                                    $user_info = $this->retriever->simple_controller_info($user_id);
                                    if ($user_info){
                                        // is this user from sub domain
                                        if ($user_info['sub_domain']){
                                            $sub_domain = $user_info['sub_domain'];
                                            $mobile = $user_info['mobile'];
                                            $common = $this->common;
                                            $retriever = $this->retriever;
                                            $sub_domain_info = $retriever->sub_domain_info($sub_domain);
                                            if ($sub_domain_info){
                                                $sub_domain_connection = $this->common->connection_by_sub_domain($sub_domain_info['db_host'],$sub_domain_info['db_name'],$sub_domain_info['db_user_name'],$sub_domain_info['db_password']);
                                                if (!$sub_domain_connection){
                                                    $return_object['errors'][] = "Sub domain connection failed";
                                                }
                                                else{
                                                    $common->connection = $sub_domain_connection;
                                                }
                                                $sub_domain_user = $retriever->simple_controller_info_by_mobile($mobile);
                                                if ($sub_domain_user){
                                                    $user_id = $sub_domain_user['user_id'];
                                                    $sql_data[':user_id'] = $user_id;
                                                    try {
                                                        $update = $this->common->modifier("controllers", $sql, $sql_data);
                                                        if (!$update){
                                                            $return_object['errors'][] = "Info not update in sub domain";
                                                        }
                                                    }catch (Exception $exception){
                                                        $return_object['errors'][] = $exception->getMessage();
                                                    }
                                                }
                                                $common->connection = $original_connection;
                                            }


                                        }
                                    }
                                }

                            }
                            else{
                                $return_object['errors'][] = "Password recovery fail";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Update fail for ".$exception->getMessage();
                        }
                    }

                }
                else{
                    $return_object['messages'][] = "Token deleted";
                }
            }
            return $return_object;
        }

        function change_payment_request_status(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $receiver_available = true;
            $common = $this->common;
            if (!isset($_REQUEST['request_id'])){
                $return_object['errors'][] = "Request id undefined";
            }
            elseif (!isset($_REQUEST['activity'])){
                $return_object['errors'][] = "Activity undefined";
            }
            else{
                $request_id = $_REQUEST['request_id'];
                $activity = $_REQUEST['activity'];

                // get request document type option
                $document_sql = "left join documents on documents.id = payment_requests.document_row_id 
                            where payment_requests.id = :request_row_id";
                $document_sql_data = array(
                    ":request_row_id" => $request_id
                );
                $document_sub_type = "";
                $document_type = "";
                $document_row_id = "";
                $document_columns = "documents.type_option,documents.type,documents.id";
                $document_info = $common->retriever("payment_requests",$document_columns,$document_sql,$document_sql_data);
                if ($document_info){
                    $document_sub_type = $document_info['type_option'];
                    $document_type = $document_info['type'];
                    $document_row_id = $document_info['id'];
                }
                else{
                    $return_object['errors'][] = "DocumentType type option not found for request status change";
                    return $return_object;
                }
                /// get request info
                $sql = "left join invoice_bills on invoice_bills.document_row_id=payment_requests.document_row_id 
                             where payment_requests.id=:id";
                $sql_data = array(
                    ":id" => $request_id
                );
                $document_table_name = "invoice_bills";
                $columns = "payment_requests.*,invoice_bills.receiver_id";
                if ($document_sub_type == "sale_return" or $document_sub_type == "bill_return"){
                    $sql = "left join invoice_bills on invoice_bill_returns.document_row_id_of = invoice_bills.document_row_id 
                            where invoice_bill_returns.document_row_id=:document_row_id";
                    $columns = "payment_requests.*,invoice_bills.receiver_id";
                    $document_table_name = "invoice_bill_returns";
                }
                elseif ($document_sub_type == "distributed_bill"){
                    $sql = "left join distribute_bills on distribute_bills.document_row_id=payment_requests.document_row_id 
                                where payment_requests.id=:id";
                    $columns = "payment_requests.*,distribute_bills.receiver_id";
                    $document_table_name = "distribute_bills";
                }
                elseif ($document_sub_type == "transferred_bill"){
                    $sql = "left join transfer_bills on transfer_bills.document_row_id=payment_requests.document_row_id 
                                where payment_requests.id=:id";
                    $columns = "payment_requests.*,transfer_bills.receiver_id";
                    $document_table_name = "transfer_bills";
                }
                elseif ($document_type == "receipt"){
                    $sql = "left join receipts on receipts.document_row_id=payment_requests.document_row_id 
                                where payment_requests.id=:id";
                    $columns = "payment_requests.*,receipts.receiver_id";
                    $document_table_name = "receipts";
                }
                elseif ($document_type == "service"){
                    $sql = "left join services on services.document_row_id=payment_requests.document_row_id 
                                where payment_requests.id=:id";
                    $columns = "payment_requests.*,services.receiver_id";
                    $document_table_name = "services";
                }
                elseif ($document_type == "sms"){
                    $document_table_name = "sms_recharges";
                    $sql = "left join sms_recharges on sms_recharges.document_row_id=payment_requests.document_row_id 
                                where payment_requests.id=:id";
                    $columns = "payment_requests.*,sms_recharges.receiver_id";
                }

                $request_info = $common->retriever("payment_requests",$columns,$sql,$sql_data);
                $document_row_id = "";
                if (isset($request_info['document_row_id'])){
                    $document_row_id = $request_info['document_row_id'];
                }

                if ($activity == 1){
                    if ($request_info){
                        $amount = $request_info['amount'];
                        $bank_id = $request_info['bank_id'];
                        // check balance available for bill
                        $document_type_option = $document_sub_type;
                        if ($document_type_option == "cash_bill" or $document_type_option == "sale_return" or
                            $document_type_option == "distributed_bill" or $document_type_option == "transferred_bill" or
                            $document_type_option == "payment"){
                            if (!$common->is_bank_balance_available($amount,$bank_id)){
                                $bank_info = $this->retriever->bank_cash_info($bank_id);
                                $bank_balance = $bank_info['balance'];
                                $return_object['errors'][] = "Amount not more than ".$bank_balance;
                                return $return_object;
                            }
                        }

                        try{
                            $model = array(
                                "amount" => $request_info['amount'],
                                "receiver_id" => $request_info['receiver_id'],
                                "request_row_id" => $request_id,
                                "document_of" => $request_info['document_row_id'],
                                "document_sub_type" => $document_sub_type,
                                "document_type" => $document_type,
                                "receiver_available" => $receiver_available
                            );
                            $payment = $common->payment_assign($model);
                            if (!$payment){
                                $return_object['errors'][] = "Payment assign failed";
                            }
                            else{
                                /// assign this activity
                                try{
                                    $assign_activity = $common->add_activities("accept_bank_reconciliation",$request_id);
                                    if (!$assign_activity){
                                        $return_object['errors'][] = "Activity not saved";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = $exception->getMessage();
                                }

                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Request info empty";
                    }
                }
                else{
                    /// assign this activity
                    try{
                        $assign_activity = $common->add_activities("cancel_bank_reconciliation",$request_id);
                        if (!$assign_activity){
                            $return_object['errors'][] = "Activity not saved";
                        }
                        else{
                            /// deactive bank reconciliation
                            $reconciliation_sql = "bank_reconciliation = :status where document_row_id = :document_row_id";
                            $reconciliation_sql_data = array(
                                ":status" => 0,
                                ":document_row_id" => $document_row_id
                            );
                            try{
                                $reconciliation_update = $common->modifier($document_table_name,$reconciliation_sql,$reconciliation_sql_data);
                                if (!$reconciliation_update){
                                    $return_object['errors'][] = "Reconciliation update failed";
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = $exception->getMessage();
                            }
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }

                try{
                    $update_sql = "active=:active where id=:id";
                    $update_sql_data = array(
                        ":active" => $activity,
                        ":id" => $request_id
                    );

                    $update = $common->modifier("payment_requests",$update_sql,$update_sql_data);
                    if (!$update){
                        $return_object['errors'][] = "Payment request not update";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

                $software_info = $this->retriever->software_info();
                if ($software_info['offline']['active']) {
                    //// get invoice data for offline save
                    $invoice_bill_data_for_offline = $this->other->invoice_bill_data_for_offline($document_row_id);
                    $return_object = array_merge($return_object, $invoice_bill_data_for_offline);
                }
            }
            if (!$common->error_in_object($return_object)){
                $return_object['status'] = 1;
            }
            return $return_object;
        }
        function change_appointment_request_status(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $receiver_available = true;
            $common = $this->common;
            if (!isset($_REQUEST['request_id'])){
                $return_object['errors'][] = "Request id undefined";
            }
            elseif (!isset($_REQUEST['activity'])){
                $return_object['errors'][] = "Activity undefined";
            }
            else{
                $request_id = $_REQUEST['request_id'];
                $activity = $_REQUEST['activity'];

                try{
                    $update_sql = "active=:active where id=:id";
                    $update_sql_data = array(
                        ":active" => $activity,
                        ":id" => $request_id
                    );

                    $update = $common->modifier("custom_software_appointments",$update_sql,$update_sql_data);
                    if (!$update){
                        $return_object['errors'][] = "Appointment request not update";
                    }
                    else{
                        $activity_name = "cancel_appointment";
                        if ($activity == 1){
                            $activity = "done_appointment";
                        }
                        $assign_activity = $common->add_activities($activity_name,$request_id);
                        if (!$assign_activity){
                            $return_object['errors'][] = "Activity not saved";
                        }
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }
            if (!$common->error_in_object($return_object)){
                $return_object['status'] = 1;
            }
            return $return_object;
        }

        function edit_item_unit(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $validation = $this->validator->unit_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $data = $validation['data'];
                if ($data){
                    $sql = "unit_name=:unit_name,unit_amount=:unit_amount where id=:unit_id";
                    try{
                        $update = $this->common->modifier("item_units",$sql,$data);
                        if ($update){
                            $unit_info = $this->retriever->unit_info($data[":unit_id"]);
                            $return_object['data'] = $unit_info;
                            $return_object['status'] = 1;

                            $software_info = $this->retriever->software_info();
                            if ($software_info['offline']['active']){
                                //// get item uni data for offline save
                                $item_unit_data_for_offline = $this->other->item_unit_data_for_offline($data[":unit_id"]);
                                $return_object = array_merge($return_object,$item_unit_data_for_offline);
                            }

                        }
                        else{
                            $return_object['errors'][] = "Unit data update failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }
                else{
                    $return_object['errors'][] = "Unit data empty";
                }
            }
            return $return_object;
        }

        function update_preview_unit(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            $validation = $this->validator->preview_unit_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $data = $validation['data'];
                if ($data){
                    $sql = "preview_unit_id=:preview_unit_id where item_id=:item_id";
                    try{
                        $update = $this->common->modifier("items",$sql,$data);
                        if ($update){
                            $return_object['status'] = 1;
                            $software_info = $this->retriever->software_info();
                            if ($software_info['offline']['active']) {
                                //// get item data for offline save
                                $item_data_for_offline = $this->other->item_data_for_offline($data[':item_id']);
                                $return_object = array_merge($return_object, $item_data_for_offline);
                            }
                        }
                        else{
                            $return_object['errors'][] = "Preview unit update failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }
                else{
                    $return_object['errors'][] = "Preview unit data empty";
                }
            }
            return $return_object;
        }
        function edit_branch(){

            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            require_once project_root."controllers/handler/security.php";
            $branch_id = $_REQUEST['branch_id'];
            $before_member_id = $_REQUEST['member_id'];
            $before_logo = $_REQUEST['before_logo'];
            $before_banner = $_REQUEST['before_banner'];
            $before_logo_delete_path = "";
            $before_banner_delete_path = "";

//            print_r($before_banner);
            $common = $this->common;
            $user_cookies = $common->user_cookies_data();
            $logged_user_id = $user_cookies['logged_user_id'];
            $logged_user_row_id = $user_cookies['logged_user_row_id'];
            $device = $user_cookies['device'];
            $controller_type = $common->id_type_name($branch_id);
            /// define some variable
            $id_maker = $member_id_maker = $generate_password = "";
            $update_amount = 0;
            $validation = $this->validator->branch_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;
            }
            else{
                $data = $validation['data'];
                if (!$data){
                    $return_object['errors'][] = "Controller data not set";
                }
                // check any error or fail message available or not. if error or message 0, then send the data
                if (!$return_object['errors'] and !$return_object['messages']){
                    $before_branch_info = $common->retriever("branches","*","where branch_id = :branch_id",array(
                        ":branch_id" => $branch_id
                    ));

                    //upload banner image
                    $banner_file_name = "";
                    if(isset($_FILES['banner']['name']) and  !empty($_FILES['banner']['name'])){
                        $upload_banner = $common->image_uploader("banner","branch banner");
                        if ($upload_banner['status']){
                            $upload_data = $upload_banner['upload_data'];
                            $banner_file_name = $upload_data['file_path'];
                            $before_banner_delete_path = project_root.$before_banner;
                        }
                    }else{
                        $banner_file_name = $before_banner;
                    }

                    //upload logo image
                    $logo_file_name = "";
                    if (isset($_FILES['logo']['name']) and !empty($_FILES['logo']['name'])){
                        $upload_logo_image = $common->image_uploader("logo","Branch logo");
                        if ($upload_logo_image['status']){
                            $upload_data = $upload_logo_image['upload_data'];
                            $logo_file_name = $upload_data['file_path'];
                            $before_logo_delete_path = project_root.$before_logo;
                        }
                    }
                    else{
                        $logo_file_name = $before_logo;
                    }


                    $sql = "name=:name,contact_number=:contact_number,country=:country,post_code=:post_code,
                    email=:email,web_address=:web_address,address=:address,since=:since,number_of_employee=:number_of_employee,
                    banner=:banner,logo=:logo,active=:active,incharge_person=:incharge_person 
                    where branch_id=:branch_id";

                    $data[':banner'] = $banner_file_name;
                    $data[':logo'] = $logo_file_name;
                    $data[":branch_id"] = $branch_id;
                    if (!$return_object['errors'] and !$return_object['messages']){
                        if ($data){
                            try{
//                                print_r($data);
                                $send = $common->modifier("branches",$sql,$data);
                                if ($send){
                                    // delete before files
                                    if ($before_logo_delete_path){
                                        $delete = $common->file_deleter($before_logo_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before image not deleted";
                                        }
                                    }
                                    if ($before_banner_delete_path){
                                        $delete = $common->file_deleter($before_banner_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before banner not deleted";
                                        }
                                    }


                                    
                                    $return_object['member_id'] = $before_member_id;
                                    $return_object['messages'][] = "Data successfully updated.";
                                    $return_object['status'] = 1;

                                    $software_info = $this->retriever->software_info();
                                    if ($software_info['offline']['active']) {
                                        //// get item data for offline save
                                        $branch_data_for_offline = $this->other->branch_data_for_offline($branch_id);
                                        $return_object = array_merge($return_object, $branch_data_for_offline);
                                    }

                                    /// record for activities this task
                                    $activity_type = "edit_branch";

                                    try{
                                        $activity_description = "";
                                        if ($before_branch_info){
                                            $activity_description = $common->before_current_template_generator(array(
                                                "name" => array($before_branch_info['name'],$data[':name']),
                                            ));
                                        }

                                        $record = $common->add_activities($activity_type,$branch_id,$activity_description);
                                        if (!$record){
                                            $return_object['errors'][] = "Activity record failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                    }
                                }
                                else{
                                    $return_object['errors'][] = "Controller data update fail of ".$controller_type;
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Data send fail for ".$exception->getMessage();
                            }

                        }
                        else{
                            $return_object['errors'][] = "User Data empty";
                        }
                    }

                }

            }
            return $return_object;
        }
        function edit_show_room(){

            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            require_once project_root."controllers/handler/security.php";
            $show_room_id = $_REQUEST['show_room_id'];
            $before_member_id = $_REQUEST['member_id'];
            $before_logo = $_REQUEST['before_logo'];
            $before_banner = $_REQUEST['before_banner'];
            $before_logo_delete_path = "";
            $before_banner_delete_path = "";

//            print_r($before_banner);
            $common = $this->common;
            $user_cookies = $common->user_cookies_data();
            $logged_user_id = $user_cookies['logged_user_id'];
            $logged_user_row_id = $user_cookies['logged_user_row_id'];
            $device = $user_cookies['device'];
            $controller_type = $common->id_type_name($show_room_id);
            /// define some variable
            $id_maker = $member_id_maker = $generate_password = "";
            $update_amount = 0;
            $validation = $this->validator->show_room_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;
            }
            else{
                $data = $validation['data'];
                if (!$data){
                    $return_object['errors'][] = "Controller data not set";
                }
                // check any error or fail message available or not. if error or message 0, then send the data
                if (!$return_object['errors'] and !$return_object['messages']){
                    $before_show_room = $common->retriever("show_rooms","*","where show_room_id = :show_room_id",array(
                        ":show_room_id" => $show_room_id
                    ));
                    //upload banner image
                    $banner_file_name = "";
                    if(isset($_FILES['banner']['name']) and  !empty($_FILES['banner']['name'])){
                        $upload_banner = $common->image_uploader("banner","show_room banner");
                        if ($upload_banner['status']){
                            $upload_data = $upload_banner['upload_data'];
                            $banner_file_name = $upload_data['file_path'];
                            $before_banner_delete_path = project_root.$before_banner;
                        }
                    }else{
                        $banner_file_name = $before_banner;
                    }

                    //upload logo image
                    $logo_file_name = "";
                    if (isset($_FILES['logo']['name']) and !empty($_FILES['logo']['name'])){
                        $upload_logo_image = $common->image_uploader("logo","show_room logo");
                        if ($upload_logo_image['status']){
                            $upload_data = $upload_logo_image['upload_data'];
                            $logo_file_name = $upload_data['file_path'];
                            $before_logo_delete_path = project_root.$before_logo;
                        }
                    }
                    else{
                        $logo_file_name = $before_logo;
                    }


                    $sql = "name=:name,contact_number=:contact_number,country=:country,post_code=:post_code,
                    email=:email,web_address=:web_address,address=:address,since=:since,number_of_employee=:number_of_employee,
                    banner=:banner,logo=:logo,active=:active 
                    where show_room_id=:show_room_id";

                    $data[':banner'] = $banner_file_name;
                    $data[':logo'] = $logo_file_name;
                    $data[":show_room_id"] = $show_room_id;
                    if (!$return_object['errors'] and !$return_object['messages']){
                        if ($data){
                            try{
//                                print_r($data);
                                $send = $common->modifier("show_rooms",$sql,$data);
                                if ($send){
                                    $time = $common->custom_time();
                                    $sales_persons = $_REQUEST['sales_person'];
                                    $before_persons = $this->common->retriever("show_room_users","*","where show_room_id = :show_room_id",array(
                                        ":show_room_id" => $show_room_id
                                    ),true);
                                    $new_entries = array();

                                    foreach ($sales_persons as $person_id){
                                        $check = $common->filter_in_array($before_persons,array(
                                            "user_id" => $person_id
                                        ),false);
                                        if (!$check){
                                            $new_entries[] = array(
                                                ":show_room_id" => $show_room_id,
                                                ":user_id" => $person_id,
                                                ":time" => $time,
                                                ":active" => 1
                                            );
                                        }

                                    }

                                    if ($new_entries){
                                        $sales_persons_columns = "show_room_id,user_id,active,time";
                                        $sales_persons_values = ":show_room_id,:user_id,:active,:time";
                                        try {
                                            $save = $common->creator("show_room_users",$sales_persons_columns,$sales_persons_values,$new_entries,true);
                                            if (!$save){
                                                $return_object['errors'][] = "Show room users data not saved";
                                            }
                                        }catch (Exception $exception){
                                            $return_object['errors'][] = $exception->getMessage();
                                        }
                                    }
                                    /// delete removed sales persons
                                    try {
                                        $join_sales_persons = $common->sql_in_maker($sales_persons);
                                        $delete_sales_persons = $common->deleter("show_room_users","where user_id not in($join_sales_persons) and show_room_id = :show_room_id",array(
                                            ":show_room_id" => $show_room_id
                                        ));
                                        if (!$delete_sales_persons){
                                            $return_object['errors'][] = "Untagged sales person failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = $exception->getMessage();
                                    }

                                    // delete before files
                                    if ($before_logo_delete_path){
                                        $delete = $common->file_deleter($before_logo_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before image not deleted";
                                        }
                                    }
                                    if ($before_banner_delete_path){
                                        $delete = $common->file_deleter($before_banner_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before banner not deleted";
                                        }
                                    }



                                    $return_object['member_id'] = $before_member_id;
                                    $return_object['messages'][] = "Data successfully updated.";
                                    $return_object['status'] = 1;

                                    $software_info = $this->retriever->software_info();
                                    if ($software_info['offline']['active']) {
                                        //// get item data for offline save
                                        $show_room_data_for_offline = $this->other->show_room_data_for_offline($show_room_id);
                                        $return_object = array_merge($return_object, $show_room_data_for_offline);
                                    }

                                    /// record for activities this task
                                    $activity_type = "edit_show_room";

                                    try{
                                        $activity_description = "";
                                        if ($before_show_room){
                                            $activity_description = $common->before_current_template_generator(array(
                                                "name" => array($before_show_room['name'],$data[':name']),
                                            ));
                                        }

                                        $record = $common->add_activities($activity_type,$show_room_id,$activity_description);
                                        if (!$record){
                                            $return_object['errors'][] = "Activity record failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                    }
                                }
                                else{
                                    $return_object['errors'][] = "Controller data update fail of ".$controller_type;
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Data send fail for ".$exception->getMessage();
                            }

                        }
                        else{
                            $return_object['errors'][] = "User Data empty";
                        }
                    }

                }

            }
            return $return_object;
        }

        function edit_transport(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            require_once project_root."controllers/handler/security.php";
            $transport_id = $_REQUEST['transport_id'];
            $before_member_id = $_REQUEST['member_id'];
            $before_image = $_REQUEST['before_image'];
            $before_image_delete_path = "";
            $common = $this->common;
            $user_cookies = $common->user_cookies_data();
            $logged_user_id = $user_cookies['logged_user_id'];
            $logged_user_row_id = $user_cookies['logged_user_row_id'];
            $device = $user_cookies['device'];
            $controller_type = $common->id_type_name($transport_id);
            /// define some variable
            $id_maker = $member_id_maker = $generate_password = "";
            $update_amount = 0;
            $validation = $this->validator->transport_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;
            }
            else{
                $data = $validation['data'];
                if (!$data){
                    $return_object['errors'][] = "Transport data not set";
                }
                // check any error or fail message available or not. if error or message 0, then send the data
                if (!$return_object['errors'] and !$return_object['messages']){
                    //upload image image
                    $image_file_name = "";
                    if (isset($_FILES['image']['name']) and !empty($_FILES['image']['name'])){
                        $upload_image_image = $common->image_uploader("image","transport image");
                        if ($upload_image_image['status']){
                            $upload_data = $upload_image_image['upload_data'];
                            $image_file_name = $upload_data['file_path'];
                            $before_image_delete_path = project_root.$before_image;
                        }
                    }
                    else{
                        $image_file_name = $before_image;
                    }


                    $sql = "name=:name,number=:number,model=:model,driver=:driver,description=:description,image=:image,active=:active 
                    where transport_id=:transport_id";

                    $data[':image'] = $image_file_name;
                    $data[":transport_id"] = $transport_id;
                    if (!$return_object['errors'] and !$return_object['messages']){
                        if ($data){
                            try{
//                                print_r($data);
                                $send = $common->modifier("transports",$sql,$data);
                                if ($send){
                                    // delete before files
                                    if ($before_image_delete_path){
                                        $delete = $common->file_deleter($before_image_delete_path);
                                        if (!$delete){
                                            $return_object['errors'][] = "Before image not deleted";
                                        }
                                    }

                                    $return_object['member_id'] = $before_member_id;
                                    $return_object['messages'][] = "Data successfully updated.";
                                    $return_object['status'] = 1;
                                    /// record for activities this task
                                    $activity_type = "edit_transport";

                                    try{
                                        $record = $common->add_activities($activity_type,$transport_id);
                                        if (!$record){
                                            $return_object['errors'][] = "Activity record failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                    }
                                }
                                else{
                                    $return_object['errors'][] = "Transport data update fail of ".$controller_type;
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Data send fail for ".$exception->getMessage();
                            }

                        }
                        else{
                            $return_object['errors'][] = "User Data empty";
                        }
                    }

                }

            }
            return $return_object;
        }

        function remove_item_in_specification($row_id){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );

            require_once project_root."controllers/handler/security.php";
            $common = $this->common;
            if ($row_id){
                $remove_sql = "item_id=:item_id where id=:id";
                $remove_sql_data = array(
                    ":item_id" => null,
                    ":id" => $row_id
                );
                try{
                    $remove = $common->modifier("item_specifications",$remove_sql,$remove_sql_data);
                    if ($remove){
                        $return_object['status'] = 1;
                    }
                    else{
                        $return_object['errors'][] = "Item remove failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }
            }
            else{
                $return_object['errors'][] = "Specification id empty";
            }



            return $return_object;
        }
        function edit_special_item(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            require_once project_root."controllers/handler/security.php";
            $special_item_id = $_REQUEST['special_item_id'];
            $before_member_id = $_REQUEST['member_id'];
            $common = $this->common;
            $validation = $this->validator->special_item_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;
            }
            else{
                $data = $validation['data'];
                if (!$data){
                    $return_object['errors'][] = "special_item data not set";
                }
                // check any error or fail message available or not. if error or message 0, then send the data
                if (!$return_object['errors'] and !$return_object['messages']){
                    $sql = "name=:name,units=:units 
                    where item_id=:special_item_id";
                    $data[":special_item_id"] = $special_item_id;
                    if (!$return_object['errors'] and !$return_object['messages']){
                        if ($data){
                            try{
//                                print_r($data);
                                $send = $common->modifier("special_items",$sql,$data);
                                if ($send){
                                    //// get before item specifications
                                    $before_specifications_sql = "where special_item_id = :special_item_id and active != :active";
                                    $before_specifications_sql_data = array(
                                        ":special_item_id" => $special_item_id,
                                        ":active" => 2
                                    );
                                    $before_specifications_columns = "*";
                                    $before_specifications = $common->retriever("item_specifications",$before_specifications_columns,$before_specifications_sql,$before_specifications_sql_data,true);

                                    /// get specifications and save
                                    $specification_entries = array();
                                    $update_specification_entries = array();
                                    $delete_specification_entries = array();
                                    if (isset($_REQUEST['specification'])){
                                        $item_ids = $_REQUEST['item_id'];
                                        $i = 0;
                                        foreach($_REQUEST['specification'] as $specification){
                                            $item_id = $item_ids[$i];
                                            $filter_keys = array(
                                                "name" => $specification
                                            );
                                            $filter = $common->filter_in_array($before_specifications,$filter_keys,false);
                                            if (!$filter){
                                                $specification_entries[] = array(
                                                    ":name" => $specification,
                                                    ":item_id" => $item_id,
                                                    ":special_item_id" => $special_item_id,
                                                    ":time" => $common->custom_time(),
                                                    ":active" => 1,
                                                );
                                            }
                                            else{
                                                $row_id = $filter['id'];
                                                $update_specification_entries[] = array(
                                                    ":id" => $row_id,
                                                    ":item_id" => $item_id
                                                );
                                            }

                                            $i++;
                                        }
                                        $j = 0;
                                        foreach ($before_specifications as $specification){
                                            $row_id = $specification['id'];
                                            $name = $specification['name'];
                                            $index_number = $common->index_number_in_list($_REQUEST['specification'],$name);
                                            if (!strlen($index_number)){
                                                $delete_specification_entries[] = array(
                                                    ":id" => $row_id,
                                                    ":active" => 2
                                                );
                                            }

                                        }


                                        if ($specification_entries){
                                            $specification_columns = "name,special_item_id,item_id,time,active";
                                            $specification_values = ":name,:special_item_id,:item_id,:time,:active";
                                            try{
                                                $send_specification = $common->creator("item_specifications",$specification_columns,$specification_values,$specification_entries,true);
                                                if(!$send_specification){
                                                    $return_object['errors'][] = "Specifications data save failed";
                                                }
                                            }catch (Exception $exception){
                                                $return_object['errors'][] = $exception->getMessage();
                                            }
                                        }
                                        if ($update_specification_entries){
                                            $update_specification_sql = "item_id=:item_id where id=:id";

                                            try{
                                                $update_specification = $common->modifier("item_specifications",$update_specification_sql,$update_specification_entries,true);
                                                if(!$update_specification){
                                                    $return_object['errors'][] = "Specifications data update failed";
                                                }
                                            }catch (Exception $exception){
                                                $return_object['errors'][] = $exception->getMessage();
                                            }
                                        }
                                        if ($delete_specification_entries){
                                            $delete_specification_sql = "active=:active where id=:id";

                                            try{
                                                $delete_specification = $common->modifier("item_specifications",$delete_specification_sql,$delete_specification_entries,true);
                                                if(!$delete_specification){
                                                    $return_object['errors'][] = "Specifications data delete failed";
                                                }
                                            }catch (Exception $exception){
                                                $return_object['errors'][] = $exception->getMessage();
                                            }
                                        }


                                    }



                                    $return_object['member_id'] = $before_member_id;
                                    $return_object['messages'][] = "Data successfully updated.";
                                    $return_object['status'] = 1;
                                    /// record for activities this task
                                    $activity_type = "edit_special_item";

                                    try{
                                        $record = $common->add_activities($activity_type,$special_item_id);
                                        if (!$record){
                                            $return_object['errors'][] = "Activity record failed";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                    }
                                }
                                else{
                                    $return_object['errors'][] = "special_item data update fail of ".$controller_type;
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Data send fail for ".$exception->getMessage();
                            }

                        }
                        else{
                            $return_object['errors'][] = "User Data empty";
                        }
                    }

                }

            }
            return $return_object;
        }
        function edit_dynamic_report(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->dynamic_report_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $report_id = $_REQUEST['report_id'];
                if (isset($_REQUEST['stage'])){
                    $stage_data = array();
                    $equation_names = $_REQUEST['equation_name'];
                    $report_name = $_REQUEST['name'];
                    /// every stage
                    foreach ($_REQUEST['stage'] as $stage_name => $stage_list){
                        // stage data
                        foreach ($stage_list as $parent => $stage_params){
                            $equation_name = $equation_names[$stage_name][$parent];
                            $equation_rule = array();
                            $columns = array();
                            $data_show = 0;
                            $line_total = 0;
                            if (isset($_REQUEST['equation_rule'][$stage_name][$parent])){
                                $equation_rule = $_REQUEST['equation_rule'][$stage_name][$parent];
                            }
                            if (isset($_REQUEST['columns'][$stage_name][$parent])){
                                $columns = $_REQUEST['columns'][$stage_name][$parent];
                            }

                            if (isset($_REQUEST['data_show'][$stage_name][$parent])){
                                $data_show = $_REQUEST['data_show'][$stage_name][$parent];
                            }
                            if (isset($_REQUEST['line_total'][$stage_name][$parent])){
                                $line_total = $_REQUEST['line_total'][$stage_name][$parent];
                            }
                            $stage_data[] = array(
                                "stage_parent" => $parent,
                                "stage_params" => $stage_params,
                                "stage_name" => $stage_name,
                                "equation_name" => $equation_name,
                                "equation_rule" => $equation_rule,
                                "columns" => $columns,
                                "data_show" => $data_show,
                                "line_total" => $line_total,
                            );
                        }
                    }
                    if ($stage_data){
                        $stage_sql = "name=:name,template=:template where id = :report_id";
                        $stage_sql_data = array(
                            ":name" => $report_name,
                            ":template" => json_encode($stage_data),
                            ":report_id" => $report_id,
                        );
                        try{
                            $send_stage_data = $this->common->modifier("dynamic_report_templates",$stage_sql,$stage_sql_data);
                            if ($send_stage_data){
                                $return_object['report_id'] = $report_id;
                                $return_object['status'] = 1;

                                /// record for activities this task
                                try{
                                    $record = $this->common->add_activities("edit_dynamic_report",$report_id);
                                    if (!$record){
                                        $return_object['errors'][] = "Activity record failed";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                }
                            }
                            else{
                                $return_object['errors'][] = "Dynamic report data update failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Stage data empty";
                    }


                }
                else{
                    $return_object['messages'][] = " Information  empty";
                }
            }

            return $return_object;

        }
        function cron_error_solve($report_id){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            try{
                $update_sql = "solutioner = :solutioner,status = :status where id = :id";
                $logged_user_id = $this->common->logged_user_id();
                $update_sql_data = array(
                    ":solutioner" => $logged_user_id,
                    ":status" => 1,
                    ":id" => $report_id
                );
                $update = $this->common->modifier("cron_reports",$update_sql,$update_sql_data);
                if ($update){
                    $return_object['status'] = 1;
                    $user_info = $this->retriever->simple_controller_info($logged_user_id,"name");
                    $return_object['solutioner'] = $user_info['name'];
                }
                else{
                    /// record for activities this task
                    try{
                        $record = $this->common->add_activities("cron_error_solve",$report_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }
                }
            }catch (Exception $exception){
                $return_object['errors'][] = $exception->getMessage();
            }

            return $return_object;

        }
        function read_notification($notification_id,$from_main_db=false){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            /// for extra ordinary option
            $sub_domain_info = array();
            $sub_domain = false;
            if (isset($get_query_data['from_main_db'])){
                $from_main_db = true;
            }

            $common = $this->common;
            $original_connection = $common->connection;
            if ($from_main_db){
                $common->connection = $common->main_domain_connection;
                $retriever = $this->retriever;
                $sub_domain = $this->common->sub_domain();
                if ($sub_domain){
                    $sub_domain_info = $retriever->sub_domain_info($sub_domain);

                }

            }
            try{
                $update_sql = "read_status = :status where id = :id";
                $update_sql_data = array(
                    ":id" => $notification_id,
                    ":status" => 1,
                );
                $update = $common->modifier("notifications",$update_sql,$update_sql_data);
                if ($update){
                    $return_object['status'] = 1;
                }
                else{
                    /// record for activities this task
                    try{
                        $record = $this->common->add_activities("read_notification",$notification_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }
                }
            }catch (Exception $exception){
                $return_object['errors'][] = $exception->getMessage();
            }
            $common->connection = $original_connection;

            return $return_object;

        }

        function edit_feature(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->feature_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $before_image_delete_path = "";
                $id = $_REQUEST['id'];
                $before_image = $_REQUEST['before_image'];
                $data = $validation['data'];
                $data[':id'] = $id;
                $data[':image'] = $before_image;
                $upload_feature_image = $this->common->image_uploader("image","feature");
                if ($upload_feature_image['status']){
                    $upload_data = $upload_feature_image['upload_data'];
                    $feature_image = $upload_data['file_path'];
                    $data[':image'] = $feature_image;
                    $before_image_delete_path = project_root.$before_image;
                }
                $sql = "heading=:heading,image=:image,description=:description where id = :id";
                try{
                    $send_data = $this->common->modifier("features",$sql,$data);
                    if ($send_data){
                        $return_object['id'] = $id;
                        $return_object['status'] = 1;
                        $return_object['data'] = array(
                            "image" => $data[':image'],
                            "heading" => $data[':heading'],
                            "description" => $data[':description']
                        );

                        // delete before files
                        if ($before_image_delete_path){
                            $delete = $this->common->file_deleter($before_image_delete_path);
                            if (!$delete){
                                $return_object['errors'][] = "Before image not deleted";
                            }
                        }

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_feature",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Feature data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }
            }

            return $return_object;

        }
        function edit_price_plan(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->price_plan_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $label = $_REQUEST['label'];
                $data = $validation['data'];
                $find_before = $this->common->retriever("price_plans","id","where label = :label",array(
                    ":label" => $label
                ));
                if ($find_before){
                    $sql = "name = :name,rate = :rate, default_amount = :default_amount,required = :required,charge_from = :charge_from,
                    range_option = :range,min = :min,max = :max,start_from = :from,time = :time,active = :active where label = :label";
                    try{
                        $send_data = $this->common->modifier("price_plans",$sql,$data);
                        if ($send_data){
                            $return_object['status'] = 1;
                            /// record for activities this task
                            try{
                                $record = $this->common->add_activities("edit_price_plan",$label);
                                if (!$record){
                                    $return_object['errors'][] = "Activity record failed";
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                            }
                        }
                        else{
                            $return_object['errors'][] = "Price plan data update failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }
                else{
                    $columns = "name,rate,label,default_amount,required,charge_from,range_option,min,max,start_from,time,active";
                    $values = ":name,:rate,:label,:default_amount,:required,:charge_from,:range,:min,:max,:from,:time,:active";
                    try{
                        $send_data = $this->common->creator("price_plans",$columns,$values,$data);
                        if ($send_data){
                            $return_object['status'] = 1;
                            /// record for activities this task
                            try{
                                $record = $this->common->add_activities("edit_price_plan",$label);
                                if (!$record){
                                    $return_object['errors'][] = "Activity record failed";
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                            }
                        }
                        else{
                            $return_object['errors'][] = "Price plan data update failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }
                $find_before = $this->common->retriever("price_plans","*","where label = :label",array(
                    ":label" => $label
                ));
                if ($find_before){
                    $return_object['data'] = array(
                        "label" => $find_before['label'],
                        "name" => $find_before['name'],
                        "default_amount" => $this->common->number($find_before['default_amount']),
                        "required" => $this->common->number($find_before['required']),
                        "rate" => $this->common->number($find_before['rate']),
                        "charge_from" => $this->common->number($find_before['charge_from']),
                    );
                    if ($find_before['range_option']){
                        $return_object['data']['range'] = array(
                            "min" => $find_before['min'],
                            "max" => $find_before['max'],
                            "from" => $find_before['start_from'],
                        );
                    }
                    else{
                        $return_object['data']['range'] = 0;
                    }
                }


            }

            return $return_object;

        }

        function edit_qna(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->qna_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $before_image_delete_path = "";
                $id = $_REQUEST['id'];
                $data = $validation['data'];
                $data[':id'] = $id;
                $sql = "question=:question,answer=:answer where id = :id";
                try{
                    $send_data = $this->common->modifier("qna",$sql,$data);
                    if ($send_data){
                        $return_object['id'] = $id;
                        $return_object['status'] = 1;
                        $return_object['data'] = array(
                            "question" => $data[':question'],
                            "answer" => $data[':answer']
                        );


                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_qna",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Qna data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }
            }

            return $return_object;

        }
        function edit_about_page_videos(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->about_page_video_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $before_image_delete_path = "";
                $id = $_REQUEST['id'];
                $data = $validation['data'];
                $data[':id'] = $id;
                $sql = "title = :title,category = :category,source_key = :source_key where id = :id";
                try{
                    $send_data = $this->common->modifier("about_page_videos",$sql,$data);
                    if ($send_data){
                        $return_object['id'] = $id;
                        $return_object['status'] = 1;
                        $return_object['data'] = array(
                            "title" => $data[':title'],
                            "category" => $data[':category'],
                            "source_key" => $data[':source_key']
                        );


                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_about_page_video",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Video data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }
            }

            return $return_object;

        }

        function edit_team(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->team_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $before_image_delete_path = "";
                $id = $_REQUEST['id'];
                $before_image = $_REQUEST['before_image'];
                $data = $validation['data'];
                $data[':id'] = $id;
                $data[':image'] = $before_image;
                $upload_feature_image = $this->common->image_uploader("image","team");
                if ($upload_feature_image['status']){
                    $upload_data = $upload_feature_image['upload_data'];
                    $feature_image = $upload_data['file_path'];
                    $data[':image'] = $feature_image;
                    $before_image_delete_path = project_root.$before_image;
                }
                $sql = "name=:name,email=:email,mobile=:mobile,image=:image,description=:description,designation=:designation,display_field=:display_field where id = :id";
                try{
                    $send_data = $this->common->modifier("teams",$sql,$data);
                    if ($send_data){
                        $return_object['id'] = $id;
                        $return_object['status'] = 1;
                        $return_object['data'] = $this->retriever->team_info($id);

                        // delete before files
                        if ($before_image_delete_path){
                            $delete = $this->common->file_deleter($before_image_delete_path);
                            if (!$delete){
                                $return_object['errors'][] = "Before image not deleted";
                            }
                        }

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_team_member",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Team member data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }
            }

            return $return_object;

        }
        function edit_business_category(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->business_category_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $string_settings = $_REQUEST['settings'];
                $name = $_REQUEST['name'];
                $accounts_map = $_REQUEST['accounts_map'];
                $settings_decode = json_decode($string_settings,true);
                $id = $_REQUEST['id'];
                if (is_array($settings_decode)){
                    $sql = "name=:name,accounts_map=:accounts_map,settings=:settings where id = :id";
                    $data = array(
                        ":name" => $name,
                        ":id" => $id,
                        ":settings" => $string_settings,
                        ":accounts_map" => $accounts_map,
                    );
                    try{

                        $send_data = $this->common->modifier("business_categories",$sql,$data);
                        if ($send_data){
                            $return_object['id'] = $id;
                            $return_object['status'] = 1;

                            /// record for activities this task
                            try{
                                $record = $this->common->add_activities("edit_business_category",$id);
                                if (!$record){
                                    $return_object['errors'][] = "Activity record failed";
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                            }
                        }
                        else{
                            $return_object['errors'][] = "Business category data update failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }
                else{
                    $return_object['errors'][] = "Settings data empty";
                }

            }

            return $return_object;

        }
        function edit_accounts_map(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->accounts_map_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $name = $_REQUEST['name'];
                $id = $_REQUEST['id'];
                $accounts_category = $_REQUEST['accounts_category'];
                $sql = "name=:name,accounts_category=:accounts_category where id = :id";
                $data = array(
                    ":name" => $name,
                    ":id" => $id,
                    ":accounts_category" => $accounts_category,
                );
                try{
                    $send_data = $this->common->modifier("accounts_maps",$sql,$data);
                    if ($send_data){
                        $return_object['id'] = $id;
                        $return_object['status'] = 1;

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_accounts_map",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Account map data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            return $return_object;

        }
        function edit_accounts_category(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->accounts_category_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $name = $_REQUEST['name'];
                $id = $_REQUEST['id'];
                $sql = "name=:name where id = :id";
                $data = array(
                    ":name" => $name,
                    ":id" => $id,
                );
                try{
                    $send_data = $this->common->modifier("accounts_categories",$sql,$data);
                    if ($send_data){
                        $return_object['id'] = $id;
                        $return_object['status'] = 1;

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_accounts_category",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Account category data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            return $return_object;

        }

        function edit_map_source(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->map_source_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $sql = "name=:name,comment=:comment,source_icon=:icon,additional_name = :additional_name";
                $data = $validation['data'];
                $source_type = $_REQUEST['source_type'];
                $sql .= " where id = :id ";
                try{

                    $send_data = $this->common->modifier("map_sources",$sql,$data);
                    if ($send_data){
                        $return_object['status'] = 1;
                        $return_object['data'] = array(
                            "id" => $data[':id'],
                            "name" => $data[':name'],
                            "comment" => $data[':comment'],
                        );
                        if ($source_type == "account"){
                            //// find out dependency and also modify there
                            $map_sources_by_dependency = $this->common->retriever("map_sources","*","where dependency = :dependency and source_type = :source_type",array(
                                ":dependency" => $data[':id'],
                                ":source_type" => "document",
                            ),true);
                            if ($map_sources_by_dependency){
                                $modify_entries = array();
                                foreach ($map_sources_by_dependency as $source){
                                    $transaction_type = $source['transaction_type'];
                                    $name = $data[':name'];
                                    if ($transaction_type == "debit"){
                                        $name .= " (negative)";
                                    }
                                    elseif ($transaction_type == "credit"){
                                        $name .= " (positive)";
                                    }
                                    $modify_entries[] = array(
                                        ":name" => $name,
                                        ":id" => $source['id']
                                    );

                                }
                                if ($modify_entries){
                                    try{
                                        $sql = "name = :name where id = :id";
                                        $update_dependency = $this->common->modifier("map_sources",$sql,$modify_entries,true);
                                        if (!$update_dependency){
                                            $return_object['errors'][] = "Dependency sources not update";
                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = $exception->getMessage();
                                    }
                                }
                            }

                            //// edit bank cash also when parent name bank cash
                            $sql = "
                            inner join bank_cashes on bank_cashes.bank_id = map_sources.dependency 
                            where map_sources.id = :id 
                            ";
                            $sql_data = array(
                                ":id" => $data[':id']
                            );
                            $columns = "map_sources.*";
                            $find_dependency_in_bank_cashes = $this->common->retriever("map_sources",$columns,$sql,$sql_data);
                            if ($find_dependency_in_bank_cashes){
                                $_REQUEST['description'] = $_REQUEST['comment'];
                                $_REQUEST['bank_id'] = $find_dependency_in_bank_cashes['dependency'];
                                if (!isset($_REQUEST['bank_cash_type'])){
                                    $bank_info = $this->retriever->bank_cash_info($find_dependency_in_bank_cashes['dependency']);
                                    $_REQUEST['bank_cash_type'] = $bank_info['type'];
                                    $_REQUEST['account_number'] = $bank_info['account_number'];
                                }
                                $bank_cash_update = $this->edit_bank_cash();
                                if (!$bank_cash_update['status']){
                                    $return_object = $this->common->merge_return_objects($return_object,$bank_cash_update);
                                }
                            }

                        }


                        /// record for activities this task
                        $activity = "edit_".$source_type."_source";
                        try{
                            $record = $this->common->add_activities($activity,$data[':id']);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Team member data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            return $return_object;

        }
        function domain_adjustment(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->domain_adjustment_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $sql = "domain=:domain where id = :id";
                $data = $validation['data'];
                try{
                    $send_data = $this->common->modifier("sub_domains",$sql,$data);
                    if ($send_data){
                        $return_object['id'] = $data[':id'];
                        $return_object['domain'] = $data[':domain'];
                        $return_object['status'] = 1;

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("domain_adjustment",$data[':id']);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            return $return_object;

        }
        function map_transaction_method_adjustment(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->mapping_transaction_method_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $data = $validation['data'];
                $map_id = 0;
                $method = $data[':transaction_method'];
                unset($data[':transaction_method']);
                $map_info = $this->common->retriever("mapping","id","where document_source = :document_source and account_source = :account_source and accounts_map = :accounts_map",$data);
                if ($map_info){
                    $map_id = $map_info['id'];
                }

                $sql = "transaction_method=:transaction_method where id = :id";
                try{
                    $send_data = $this->common->modifier("mapping",$sql,array(
                        ":transaction_method" => $method,
                        ":id" => $map_id
                    ));
                    if ($send_data){
                        $return_object['status'] = 1;

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("transaction_method_adjustment",$map_id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            return $return_object;

        }
        function edit_dynamic_page(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->dynamic_page_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $data = $validation['data'];
                $id = $_REQUEST['id'];
                $data[':id'] = $id;

                $sql = "name = :name, title = :title, label = :label, description = :description,content = :content,active = :active where id = :id";
                try{
                    $send_data = $this->common->modifier("dynamic_pages",$sql,$data);
                    if ($send_data){
                        $return_object['status'] = 1;
                        $return_object['messages'][] = "Changed has been saved";

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_dynamic_page",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            return $return_object;

        }
        function edit_video(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $validation = $this->validator->video_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $data = $validation['data'];
                $id = $_REQUEST['id'];
                $data[':id'] = $id;

                $sql = "title = :title,page = :page,category = :category,source_key = :source_key,active = :active where id = :id";
                try{
                    $send_data = $this->common->modifier("page_videos",$sql,$data);
                    if ($send_data){
                        $return_object['status'] = 1;
                        $return_object['messages'][] = "Changed has been saved";

                        /// record for activities this task
                        try{
                            $record = $this->common->add_activities("edit_video",$id);
                            if (!$record){
                                $return_object['errors'][] = "Activity record failed";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "Data update failed";
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            return $return_object;

        }

        function change_stock_recognition_status()
        {
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->stock_recognition_status_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $status = $_REQUEST['status'];
                $document_id = $_REQUEST['document_id'];
                $document_row_id = $_REQUEST['document_row_id'];
                $time = $common->custom_time();

                if ($status){
                    $recognition_info = $this->retriever->recognition_slip_info($document_id);
                    if ($recognition_info){
                        if ($recognition_info['recognition_status'] !== "pending"){
                            $return_object['messages'][] = "Status changed";
                            return $return_object;
                        }
                        $recognition_adjustment = $common->retriever("recognition_slip_item_adjustments","id","where document_row_id = :id",array(
                            ":id" => $document_row_id
                        ));
                        if ($recognition_adjustment){
                            $return_object['messages'][] = "Adjustment exist";
                            $return_object['status'] = 1;
                            $update_sql = "active = :active where document_row_id = :document_row_id";
                            try {
                                $update = $common->modifier("recognition_slips", $update_sql, array(
                                    ":document_row_id" => $document_row_id,
                                    ":active" => 1,
                                ));
                            }catch (Exception $exception){
                                $return_object['errors'][] = $exception->getMessage();
                            }
                            return $return_object;

                        }
                        $document_type_option = $recognition_info['type_option'];
                        $document_type = $recognition_info['document_type'];
                        $item_ids = $_REQUEST['item_id'];
                        $quantities = $_REQUEST['quantity'];
                        $unit_ids = $_REQUEST['unit_id'];

                        $document_branch_id = $recognition_info['branch_id'];
                        $join_item_ids = $common->sql_in_maker($item_ids);
                        $branch_items_data_sql = "inner join map_sources on map_sources.dependency = branch_items.branch_item_id 
                        where branch_items.item_id in($join_item_ids) and branch_items.branch_id = :branch_id";
                        $branch_items_data = $common->retriever("branch_items","branch_items.*,map_sources.id as account_id",$branch_items_data_sql,array(
                            ":branch_id" => $document_branch_id
                        ),true);


                        $account_model = array(
                            "document_type" => "recognition",
                            "document_id" => $document_id,
                            "source" => array()
                        );
                        $adjustment_entries = array();
                        $invoice_bill_item_update_entries = array();
                        $delivered_quantities = array();
                        $local_purchase_items = array();


                        foreach ($item_ids as $index => $item_id){
                            $sl = $index + 1;
                            $quantity = $quantities[$index];
                            $unit_id = $unit_ids[$index];
                            if (!$quantity){
//                                $return_object['messages'][] = "Quantity $sl minimum 1";
                            }
                            else{
                                if($recognition_info['ware_house_type'] == 'local purchase'){
                                    $rate = 0;
                                    if (isset($_REQUEST['rate'][$index])){
                                        $rate = $_REQUEST['rate'][$index];
                                    }
                                    if (!$rate){
                                        $return_object['messages'][] = "Rate $sl required";
                                    }
                                    else{
                                        $local_purchase_items[] = array(
                                            "item_id" => $item_id,
                                            "quantity" => $quantity,
                                            "unit_id" => $unit_id,
                                            "rate" => $rate,
                                        );
                                    }
                                }
                                $item_info = $common->filter_in_array($recognition_info['items'],array(
                                    "item_id" => $item_id
                                ),false);
                                if ($item_info){
                                    try {
                                        $adjustment_flat_quantity = $common->item_unit_quantity($quantity,$unit_id,$item_id,"default",$item_info['units']);
                                        $expected_flat_quantity = $item_info['flat_quantity'];
                                        $delivered_quantity = 0;
                                        if ($adjustment_flat_quantity >= $expected_flat_quantity){
                                            $delivered_quantity = $expected_flat_quantity;
                                        }
                                        else{
                                            $delivered_quantity = $adjustment_flat_quantity;
                                        }

                                        $delivered_quantities[] = array(
                                            "document_row_id" => $recognition_info['document_row_id_of'],
                                            "flat_quantity" => $delivered_quantity,
                                            "item_id" => $item_id,
                                            "unit_id" => $unit_id,
                                            "quantity" => $common->item_unit_quantity($delivered_quantity,$item_info['default_unit_id'],$item_id,$unit_id,$item_info['units']),
                                        );



                                        $adjustment_entries[] = array(
                                            ":document_row_id" => $document_row_id,
                                            ":item_id" => $item_id,
                                            ":quantity" => $quantity,
                                            ":unit_id" => $unit_id,
                                            ":flat_quantity" => $adjustment_flat_quantity,
                                            ":time" => $time,
                                            ":active" => 1,
                                        );




                                        /// Formula 1 if usable comment out and comment in formula 2. When 2nd logic come from management.
                                        ///  then we have not need it.
//                                        if ($adjustment_flat_quantity > $expected_flat_quantity){
//
//                                            $extra_quantity = $adjustment_flat_quantity - $expected_flat_quantity;
//
//                                            $filter_branch_item = $common->filter_in_array($branch_items_data,array(
//                                                "item_id" => $item_id,
//                                            ),false);
//                                            if ($filter_branch_item){
//                                                $account_model['source'][] = array(
//                                                    "name" => "recognition_extra_quantity",
//                                                    "amount" => $extra_quantity,
//                                                    "source_id" => $recognition_info['ware_house_id'],
//                                                    "account_id" => $filter_branch_item['account_id'],
//                                                    "advance_source" => $filter_branch_item['branch_item_id'],
//                                                );
//                                            }
//                                            else{
//                                                $return_object['errors'][] = "Branch item not found";
//                                            }
//                                            if ($document_type_option == "stock_out_recognition"){
//                                                $return_object['messages'][] = "Not more than ".$item_info['quantity']." of ".$item_info['name'];
//                                            }
//
//                                        }
//
//                                        if ($document_type_option == "stock_recognition"){
//                                            $filter_branch_item = $common->filter_in_array($branch_items_data,array(
//                                                "item_id" => $item_id,
//                                            ),false);
//                                            if ($filter_branch_item){
//                                                $account_model['source'][] = array(
//                                                    "name" => "stock_recognition_quantity",
//                                                    "amount" => $expected_flat_quantity,
//                                                    "source_id" => $recognition_info['ware_house_id'],
//                                                    "account_id" => $filter_branch_item['account_id'],
//                                                    "advance_source" => $filter_branch_item['branch_item_id'],
//                                                );
//                                            }
//
//                                        }
//                                        elseif ($document_type_option == "stock_out_recognition"){
//                                            $filter_branch_item = $common->filter_in_array($branch_items_data,array(
//                                                "item_id" => $item_id,
//                                            ),false);
//                                            if ($filter_branch_item){
//                                                $account_model['source'][] = array(
//                                                    "name" => "stock_out_recognition_quantity",
//                                                    "amount" => $expected_flat_quantity,
//                                                    "source_id" => $recognition_info['ware_house_id'],
//                                                    "account_id" => $filter_branch_item['account_id'],
//                                                    "advance_source" => $filter_branch_item['branch_item_id'],
//                                                );
//                                            }
//
//                                        }

                                        /// End of Formula 1


                                        // Formula 2 start from here
                                        $stock_account_source_name = "recognition_quantity";
                                        if ($adjustment_flat_quantity > $expected_flat_quantity){
                                            if ($document_type_option == "stock_out_recognition"){
                                                $return_object['messages'][] = "Not more than ".$item_info['quantity']." of ".$item_info['name'];
                                            }
                                        }
                                        if ($document_type_option == "stock_out_recognition"){
                                            $stock_account_source_name = "stock_out_recognition_quantity";
                                        }
                                        $filter_branch_item = $common->filter_in_array($branch_items_data,array(
                                            "item_id" => $item_id,
                                        ),false);
                                        if ($filter_branch_item){
                                            $account_model['source'][] = array(
                                                "name" => $stock_account_source_name,
                                                "amount" => $adjustment_flat_quantity,
                                                "source_id" => $recognition_info['ware_house_id'],
                                                "account_id" => $filter_branch_item['account_id'],
                                                "advance_source" => $filter_branch_item['branch_item_id'],
                                            );
                                        }
                                        /// End of formula 2




                                    }catch (Exception $exception){
                                        $return_object['errors'][] = $exception->getMessage();
                                    }


                                }
                                else{
                                    $return_object['errors'][] = "Item $sl info not found";
                                }
                            }
                        }
                        if (!$common->error_in_object($return_object) and $local_purchase_items){
                            /// add a bill
                            $_REQUEST['issue_date'] = date("Y-m-d");
                            $_REQUEST['due_day'] = 0;
                            $_REQUEST['receiver_id'] = $recognition_info['ware_house_id'];
                            $_REQUEST['note'] = 'Local purchase by requisition';
                            $_REQUEST['discount'] = 0;
                            $_REQUEST['type_option'] = "cash_bill";
                            $_REQUEST['document_type'] = "bill";
                            $_REQUEST['discount_type'] = "flat";
                            $_FILES = array();
                            /// clear before request info by bellow key
                            $_REQUEST['item_id'] = array();
                            $_REQUEST['quantity'] = array();
                            $_REQUEST['item_unit'] = array();
                            $_REQUEST['vat'] = array();
                            $_REQUEST['vat'] = array();
                            $_REQUEST['commission'] = array();
                            foreach ($local_purchase_items as $item){
                                $_REQUEST['item_id'][] = $item['item_id'];
                                $_REQUEST['quantity'][] = $item['quantity'];
                                $_REQUEST['rate'][] = $item['rate'];
                                $_REQUEST['item_unit'][] = $item['unit_id'];
                                $_REQUEST['vat'][] = 0;
                                $_REQUEST['commission'][] = 0;
                            }
                            $_REQUEST['from_recognition'] = true;
                            $passed = new passed();
                            $add_bill = $passed->add_invoice_bill(false,false,false,array(),false);
                            if (!$add_bill['status']){
                                $return_object = $common->merge_return_objects($return_object,$add_bill);
                                return $return_object;
                            }

                        }
                        if (!$common->error_in_object($return_object)){
                            if ($adjustment_entries){
                                try {
                                    $columns = "document_row_id,item_id,quantity,flat_quantity,unit_id,time,active";
                                    $values = ":document_row_id,:item_id,:quantity,:flat_quantity,:unit_id,:time,:active";
                                    $save = $common->creator("recognition_slip_item_adjustments",$columns,$values,$adjustment_entries,true);
                                    if (!$save){
                                        $return_object['errors'][] = "Adjustment data not saved";
                                    }
                                    else{
                                        $update_sql = "active = :active where document_row_id = :document_row_id";
                                        try {
                                            $update = $common->modifier("recognition_slips",$update_sql,array(
                                                ":document_row_id" => $document_row_id,
                                                ":active" => 1,
                                            ));
                                            if (!$update){
                                                $return_object['errors'][] = "Status update failed";
                                            }
                                            else{
                                                $update_sql = "active = :active where document_row_id = :document_row_id";
                                                $update = $common->modifier("recognition_slip_items",$update_sql,array(
                                                    ":document_row_id" => $document_row_id,
                                                    ":active" => 1,
                                                ));
                                                if (!$update){
                                                    $return_object['errors'][] = "Status update failed";
                                                }
                                                else{
                                                    /// record for activities this task
                                                    try{
                                                        $record = $common->add_activities("done_recognition",$document_row_id);
                                                        if (!$record){
                                                            $return_object['errors'][] = "Activity record failed";
                                                        }
                                                    }catch (Exception $exception){
                                                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                                    }
                                                }

                                            }
                                        }catch (Exception $exception){
                                            $return_object['errors'][] = $exception->getMessage();
                                        }
                                        $accounts_assign = $common->account_manager($account_model,$document_branch_id);

                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = $exception->getMessage();
                                }
                            }

                            if (!$common->error_in_object($return_object) and $document_type_option == "sale_recognition"){

                                $delivery_challan_model = array(
                                    "branch_id" => $document_branch_id,
                                    "document_row_id_of" => $recognition_info['document_row_id_of'],
                                    "items" => array(),
                                );
                                foreach ($delivered_quantities as $item){
                                    $invoice_bill_item_update_entries[] = array(
                                        ":document_row_id" => $item['document_row_id'],
                                        ":quantity" => $item['flat_quantity'],
                                        ":item_id" => $item['item_id'],
                                    );
                                    $delivery_challan_model['items'][] = array(
                                        "item_id" => $item['item_id'],
                                        "unit_id" => $item['unit_id'],
                                        "quantity" => $item['quantity'],
                                        "flat_quantity" => $item['flat_quantity'],
                                    );
                                }

                            }
                        }

                        /// update stocks data
                        $join_item_ids = $common->sql_in_maker($item_ids);
                        $last_stock_sql = "left join items on items.item_id = branch_items.item_id 
                        left join item_units on item_units.id = items.default_unit_id 
                        where branch_items.item_id in($join_item_ids) and branch_items.branch_id=:branch_id";
                        $last_stock_sql_data = array(
                            ":branch_id" => $common->logged_branch_id()
                        );
                        $branch_items_columns = "branch_items.*,items.notification_switch,items.notification_amount,items.name,item_units.unit_name";
                        $stock_update_list = $common->retriever("branch_items",$branch_items_columns,$last_stock_sql,$last_stock_sql_data,true);
                        $return_object['stock_updates'] = $stock_update_list;

                    }
                    else{
                        $return_object['errors'][] = "Recognition info not found";
                    }
                }

                elseif (!$status){
                    $update_sql = "active = :active where document_row_id = :document_row_id";
                    try {
                        $update = $common->modifier("recognition_slips",$update_sql,array(
                            ":document_row_id" => $document_row_id,
                            ":active" => 3,
                        ));
                        if (!$update){
                            $return_object['errors'][] = "Status update failed";
                        }
                        else{
                            $update_sql = "active = :active where document_row_id = :document_row_id";
                            $update = $common->modifier("recognition_slip_items",$update_sql,array(
                                ":document_row_id" => $document_row_id,
                                ":active" => 3,
                            ));
                            if (!$update){
                                $return_object['errors'][] = "Status update failed";
                            }
                            else{
                                /// record for activities this task
                                try{
                                    $record = $common->add_activities("cancel_recognition",$document_row_id);
                                    if (!$record){
                                        $return_object['errors'][] = "Activity record failed";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                }
                            }

                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }
                try {
                    $assign_status = $common->assign_recognition_status($document_row_id);
                    if (!$assign_status){
                        $return_object['errors'][] = "Recognition status update undefined";
                    }
                    else{
                        $return_object['recognition_status'] = $assign_status;
                    }
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

            }

            if (!$this->common->error_in_object($return_object)){
                $return_object['status'] = 1;
            }

            return $return_object;
        }
        function edit_invoice_bill(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->edit_invoice_bill_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $data = $validation['data'];
                $document_row_id = $data[":document_row_id"];
                $invoice_bill_info = $common->retriever("invoice_bills","*","where document_row_id = :document_row_id",array(
                    ":document_row_id" => $document_row_id
                ));
                if ($invoice_bill_info){
                    $new_transport_cost = $data[':transport_cost'];
                    $new_labor_cost = $data[':labor_cost'];

                    $grand_total = ($invoice_bill_info['actual_total_price'] + $new_labor_cost + $new_transport_cost + $invoice_bill_info['total_vat']) - $invoice_bill_info['total_commission'] - $invoice_bill_info['bonus_total'];
                    $grand_total = $this->common->amount($grand_total);
                    //// total information
                    $discount = $invoice_bill_info['discount'];
                    $discount = $common->amount($discount);
                    $discount_type = $invoice_bill_info['discount_type'];
                    if ($discount_type == "percent"){
                        $discount = ($grand_total*$discount)/100;
                        $discount = $common->amount($discount);
                    }

                    $net_payable_amount = $grand_total - $discount;
                    /// action for round figure of net payable amount
                    $round_info = $common->round($net_payable_amount);
                    $round_amount = $round_info['round_amount'];
                    $net_payable_amount = $round_info['amount'];

                    $data[':net_payable_amount'] = $net_payable_amount;
                    $data[':grand_total'] = $grand_total;
                    $data[':round_amount'] = $round_amount;
                    $data[':flat_discount'] = $discount;
                    try {
                        $sql = "net_payable_amount = :net_payable_amount,total_transport_cost = :transport_cost,total_labor_cost = :labor_cost,
                        memo_number = :memo_number,grand_total = :grand_total,round_amount = :round_amount,note=:note,flat_discount=:flat_discount 
                        where document_row_id = :document_row_id";
                        $update = $common->modifier("invoice_bills",$sql,$data);
                        if ($update){

                            /// delete before coordinator
                            try{
                                $delete_before_coordinator = $common->deleter("document_coordinators","where document_row_id = :document_row_id",array(
                                    ":document_row_id" => $document_row_id
                                ));
                                if (!$delete_before_coordinator){
                                    $return_object['errors'][] = "Before coordinator not delete";
                                }

                                if (isset($_REQUEST['coordinator'])){

                                    $time = $common->custom_time();
                                    $new_coordinators = array();
                                    foreach ($_REQUEST['coordinator'] as $coordinator){
                                        $new_coordinators[] =array(
                                            ":document_row_id" => $document_row_id,
                                            ":coordinator" => $coordinator,
                                            ":active" => 1,
                                            ":time" => $time,
                                        );
                                    }
                                    if ($new_coordinators){
                                        $c_columns = "document_row_id,coordinator,active,time";
                                        $c_values = ":document_row_id,:coordinator,:active,:time";
                                        $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                        if (!$save_coordinators){
                                            $return_object['errors'][] = "Coordinator data not saved";
                                        }
                                    }
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = $exception->getMessage();
                            }

                            //upload profile image
                            $support_document_files = $common->multiple_image_uploader("image",$_REQUEST['type_option']);
                            if ($support_document_files['status']){
                                $upload_data = $support_document_files['upload_data'];
                                $support_images_entries = array();
                                $time = $common->custom_time();
                                foreach ($upload_data as $file_info){
                                    $support_images_entries[] = array(
                                        ":support_id" => $document_row_id,
                                        ":time" => $time,
                                        ":active" => 1,
                                        ":image" => $file_info['file_path']
                                    );
                                }
                                try {
                                    $columns = "support_id,image,active,time";
                                    $values = ":support_id,:image,:active,:time";
                                    $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                                    if (!$save_images){
                                        $return_object['errors'][] = "Support images data not send";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = $exception->getMessage();
                                }
                            }

                            $return_object['status'] = 1;

                            /// record for activities this task
                            try{
                                $activity_name = "edit_".$_REQUEST['type_option'];
                                $record = $this->common->add_activities($activity_name,$document_row_id);
                                if (!$record){
                                    $return_object['errors'][] = "Activity record failed";
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                            }

                            $note = $data[':note'];
                            /// save note  for last update by this logged user
                            try{
                                $helpers = array(
                                    "note" => $note,
                                );
                                $update = $common->update_document_helpers($helpers,$_REQUEST['document_type'],$_REQUEST['type_option']);
                                if (!$update){
                                    $return_object['errors'][] = "Note not update";
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Last note not updated for ".$exception->getMessage();
                            }

                        }
                        else{
                            $return_object['errors'][] = "Invoice bill update failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                }
                else{
                    $return_object['errors'][] = "Invoice bill info not found";
                }


            }

            return $return_object;

        }
        function edit_cash_sale_draft(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }

            $user_cookies = $common->user_cookies_data();
            $logged_user_id = $user_cookies['logged_user_id'];
            $logged_user_row_id = $user_cookies['logged_user_row_id'];
            $logged_branch_id = $common->logged_branch_id();
            $device = $user_cookies['device'];
            /// define some variable
            $id_maker = $member_id_maker = $user_id = $member_id = "";
            $update_amount = 0;
            $document_type = "";
            $document_sub_type = "";
            $validation = $this->validator->invoice_bill_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else {
                $document_row_id = $_REQUEST['document_row_id'];
                $document_id = $_REQUEST['document_id'];
                $draft_info = $this->retriever->invoice_bill_draft_info($document_id);

                $invoice_bill_data = $validation['data'];
                if (!$invoice_bill_data){
                    $return_object['errors'][] = "DocumentType data not set";
                }
                else{
                    $document_type = $invoice_bill_data['document_type'];
                    $type_option = "cash_sale_draft";

                    $invoice_bill_items = array();
                    $invoice_bill_data['transport_items'] = array();

                    /// validate and get items first
                    $items_validator = $this->other->invoice_bill_items_of_form();
                    if (!$items_validator['status']){
                        $messages = $items_validator['messages'];
                        $errors = $items_validator['errors'];
                        $return_object['errors'] = $errors;
                        $return_object['messages'] = $messages;
                        return $return_object;
                    }
                    else{
                        ////// get items of invoice_bill
                        if (isset($items_validator['data'])){
                            $invoice_bill_items = $items_validator['data'];
                            $invoice_bill_data['items'] = $invoice_bill_items;

                            try{
                                $calculation = $common->invoice_bill_calculation($invoice_bill_data);
                                $invoice_bill_data["total_info"] = $calculation;

                            }catch (Exception $exception){
                                $return_object['errors'][] = $exception->getMessage();
                            }

                        }

                    }


                    /// check required information has been exist
                    if (isset($invoice_bill_data['items']) and isset($invoice_bill_data['total_info'])){
                        /// create document
                        try{

                            $document_sub_type = $type_option;
                            /// document date by issue date
                            $date_time = $common->custom_time();
                            if (isset($_REQUEST['issue_date'])){
                                $time = $common->text_date_time("H:i:s",$date_time);
                                $date_time = $common->text_date_time("Y-m-d H:i:s",$_REQUEST['issue_date']." ".$time);
                            }
                            $support_files = array();
                            $total_info = $invoice_bill_data["total_info"];
                            $invoice_bill_sql_data = array(
                                ":document_row_id" => $document_row_id,
                                ":receiver_id" => $invoice_bill_data['receiver_id'],
                                ":grand_total" => $total_info['grand_total'],
                                ":actual_total_price" => $total_info['actual_total_price'],
                                ":total_vat" => $total_info['total_vat'],
                                ":total_labor_cost" => $total_info['total_labor_cost'],
                                ":total_transport_cost" => $total_info['total_transport_cost'],
                                ":total_commission" => $total_info['total_commission'],
                                ":net_payable_amount" => $total_info['net_payable_amount'],
                                ":round_amount" => $total_info['round_amount'],
                                ":issue_date" => $invoice_bill_data['issue_date'],
                                ":due_day" => $invoice_bill_data['due_day'],
                                ":due_date" => $invoice_bill_data['due_date'],
                                ":note" => $invoice_bill_data['note'],
                                ":memo_number" => $invoice_bill_data['memo_number'],
                                ":sales_coordinator" => $invoice_bill_data['sales_coordinator'],
                                ":discount" => $invoice_bill_data['discount'],
                                ":discount_type" => $invoice_bill_data['discount_type'],
                                ":flat_discount" => $total_info['discount'],
                                ":active" => 1,
                                ":time" => $date_time,
                                ":total_paid_amount" => 0,
                                ":creator_id" => $logged_user_id,
                                ":payment_modes" => "",
                                ":bank_reconciliation" => 0,
                                ":image" => "",
                                ":notify_date" => $invoice_bill_data['notify_date'],
                                ":item_discounts" => json_encode($total_info['item_discounts']),
                                ":total_purchase_price" => $total_info['total_purchase_price'],
                                ":bonus_total" => $total_info['total_bonus_amount'],
                            );



                            //// send invoice_bill data
                            $invoice_bill_sql = "receiver_id=:receiver_id,grand_total=:grand_total,actual_total_price=:actual_total_price,
                                total_labor_cost=:total_labor_cost,total_transport_cost=:total_transport_cost,total_commission=:total_commission,notify_date=:notify_date,
                                net_payable_amount=:net_payable_amount,round_amount=:round_amount,issue_date=:issue_date,due_day=:due_day,due_date=:due_date,note=:note,discount=:discount,discount_type=:discount_type,
                                flat_discount=:flat_discount,active=:active,time=:time,total_paid_amount=:total_paid_amount,creator_id=:creator_id,total_vat=:total_vat,payment_modes=:payment_modes,bank_reconciliation=:bank_reconciliation,
                                item_discounts=:item_discounts,total_purchase_price=:total_purchase_price,image=:image,memo_number=:memo_number,sales_coordinator=:sales_coordinator,bonus_total=:bonus_total 
                                where document_row_id=:document_row_id";


                            try{
                                $send_invoice_bill = $common->modifier("draft_invoice_bills",$invoice_bill_sql,$invoice_bill_sql_data);
                                if (!$send_invoice_bill){
                                    $return_object['errors'][] = "invoice_bill data send failed";
                                }
                                else{
                                    $invoice_bill_items_sql_data = array();
                                    $item_ids = array();

                                    /// deactive before items
                                    $deactive_sql = "active = :active where document_row_id = :document_row_id";
                                    $deactive_sql_data = array(
                                        ":active" => 2,
                                        ":document_row_id" => $document_row_id,
                                    );

                                    $deactive = $common->modifier("draft_invoice_bill_items",$deactive_sql,$deactive_sql_data);


                                    /// too document base stock data for average price/stock value

                                    $new_invoice_bill_items_sql_data = array();
                                    foreach ($invoice_bill_items as $item_info){
                                        $new_object = array(
                                            ":document_row_id" => $document_row_id,
                                            ":item_id" => $item_info['item_id'],
                                            ":unit_id" => $item_info['unit_id'],
                                            ":quantity" => $item_info['quantity'],
                                            ":flat_quantity" => $item_info['flat_quantity'],
                                            ":rate" => $item_info['rate'],
                                            ":line_total" => $item_info['line_total'],
                                            ":tax_account_id" => $item_info['tax_account_id'],
                                            ":labor_cost" => $item_info['labor_cost'],
                                            ":labor_cost_amount" => $item_info['labor_cost_amount'],
                                            ":labor_cost_type" => $item_info['labor_cost_type'],
                                            ":commission" => $item_info['commission'],
                                            ":commission_amount" => $item_info['commission_amount'],
                                            ":commission_type" => $item_info['commission_type'],
                                            ":vat" => $item_info['vat'],
                                            ":vat_amount" => $item_info['vat_amount'],
                                            ":vat_type" => $item_info['vat_type'],
                                            ":grand_line_total" => $item_info['grand_line_total'],
                                            ":rate_per_unit" => $item_info['rate_per_unit'],
                                            ":bonus_quantity" => $item_info['bonus_quantity'],
                                            ":bonus_amount" => $item_info['bonus_amount'],
                                            ":bonus_id" => $item_info['bonus_id'],
                                            ":active" => 1,
                                            ":time" => $date_time,
                                            ":line_purchase_price" => 0,
                                            ":purchase_price_data" => json_encode(array()),
                                        );
                                        if ($document_type == "invoice"){
                                            $new_object[':line_purchase_price'] = $item_info['line_purchase_price'];
                                            $new_object[':purchase_price_data'] = json_encode($item_info['purchase_price_data']);
                                        }


                                        $filter = $common->filter_in_array($draft_info['items'],array(
                                            "item_id" => $item_info['item_id']
                                        ),false);
                                        $new_invoice_bill_items_sql_data[] = $new_object;
                                        $item_ids[] = $item_info['item_id'];



                                    }
                                    /// send invoice_bill items
                                    $invoice_bill_items_columns = "document_row_id,item_id,unit_id,quantity,flat_quantity,bonus_quantity,bonus_amount,bonus_id,
                                        rate,line_total,labor_cost,labor_cost_type,labor_cost_amount,commission,commission_amount,commission_type,vat,vat_amount,vat_type,
                                        active,time,grand_line_total,rate_per_unit,line_purchase_price,purchase_price_data,tax_account_id";

                                    $invoice_bill_items_values = ":document_row_id,:item_id,:unit_id,:quantity,:flat_quantity,:bonus_quantity,:bonus_amount,:bonus_id,
                                        :rate,:line_total,:labor_cost,:labor_cost_type,:labor_cost_amount,:commission,:commission_amount,:commission_type,:vat,:vat_amount,:vat_type,
                                        :active,:time,:grand_line_total,:rate_per_unit,:line_purchase_price,:purchase_price_data,:tax_account_id";



//                                    /// update invoice_bill items
//                                    $invoice_bill_items_sql = "unit_id=:unit_id,quantity=:quantity,flat_quantity=:flat_quantity,bonus_quantity=:bonus_quantity,bonus_amount=:bonus_amount,bonus_id=:bonus_id,
//                                        rate=:rate,line_total=:line_total,labor_cost=:labor_cost,labor_cost_type=:labor_cost_type,labor_cost_amount=:labor_cost_amount,commission=:commission,commission_amount=:commission_amount,commission_type=:commission_type,vat=:vat,vat_amount=:vat_amount,vat_type=:vat_type,
//                                        active=:active,time=:time,grand_line_total=:grand_line_total,rate_per_unit=:rate_per_unit,line_purchase_price=:line_purchase_price,purchase_price_data=:purchase_price_data,tax_account_id=:tax_account_id
//                                        where document_row_id=:document_row_id and item_id=:item_id";

                                    try{
                                        $send_items = $common->creator("draft_invoice_bill_items", $invoice_bill_items_columns, $invoice_bill_items_values, $new_invoice_bill_items_sql_data, true);

                                        if (!$send_items){
                                            $return_object['errors'][] = "invoice_bill items data send failed";
                                        }
                                        else{
                                            $customer_info = $this->retriever->customer_vendor_info($invoice_bill_data['receiver_id']);
                                            if ($customer_info){
                                                if ($customer_info['sales_person']){
                                                    $user_sales_record_columns = "user_id,document_row_id,time,active,show_room_id";
                                                    $user_sales_record_values = ":user_id,:document_row_id,:time,:active,:show_room_id";
                                                    try {
                                                        $record_sales = $common->creator("user_sales_records",$user_sales_record_columns,$user_sales_record_values,array(
                                                            ":user_id" => $customer_info['sales_person'],
                                                            ":show_room_id" => $customer_info['show_room_id'],
                                                            ":document_row_id" => $document_row_id,
                                                            ":time" => $common->custom_time(),
                                                            ":active" => 1
                                                        ));
                                                        if (!$record_sales){
                                                            $return_object['errors'][] = "Sales record data not saved";
                                                        }
                                                    }catch (Exception $exception){
                                                        $return_object['errors'][] = $exception->getMessage();
                                                    }
                                                }
                                            }

                                            if (isset($_REQUEST['coordinator'])){

                                                /// deactive before coordinators
                                                $deactive_sql = "active = :active where document_row_id = :document_row_id";
                                                $deactive_sql_data = array(
                                                    ":active" => 2,
                                                    ":document_row_id" => $document_row_id,
                                                );
                                                $deactive = $common->modifier("document_coordinators",$deactive_sql,$deactive_sql_data);


                                                $time = $common->custom_time();
                                                $new_coordinators = array();
                                                $update_coordinators = array();
                                                foreach ($_REQUEST['coordinator'] as $coordinator){
                                                    $new_coordinators[] =array(
                                                        ":document_row_id" => $document_row_id,
                                                        ":coordinator" => $coordinator,
                                                        ":active" => 1,
                                                        ":time" => $time,
                                                    );
                                                }
                                                if ($new_coordinators){
                                                    $c_columns = "document_row_id,coordinator,active,time";
                                                    $c_values = ":document_row_id,:coordinator,:active,:time";
                                                    $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                                    if (!$save_coordinators){
                                                        $return_object['errors'][] = "Coordinator data not saved";
                                                    }
                                                }

                                            }

                                            //upload support  image
                                            $support_document_files = $common->multiple_image_uploader("image",$type_option);
                                            if ($support_document_files['status']){
                                                $upload_data = $support_document_files['upload_data'];
                                                $support_images_entries = array();
                                                $time = $common->custom_time();
                                                foreach ($upload_data as $file_info){
                                                    $support_images_entries[] = array(
                                                        ":support_id" => $document_row_id,
                                                        ":time" => $time,
                                                        ":active" => 1,
                                                        ":image" => $file_info['file_path']
                                                    );
                                                }
                                                try {
                                                    $columns = "support_id,image,active,time";
                                                    $values = ":support_id,:image,:active,:time";
                                                    $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                                                    if (!$save_images){
                                                        $return_object['errors'][] = "Support images data not send";
                                                    }
                                                }catch (Exception $exception){
                                                    $return_object['errors'][] = $exception->getMessage();
                                                }
                                            }


                                            // get invoice_bill data
                                            $sql = " inner join invoice_bills on invoice_bills.document_row_id=documents.id 
                                                left join customer_vendors on  customer_vendors.user_id = invoice_bills.receiver_id 
                                                left join user_sales_records on user_sales_records.document_row_id = invoice_bills.document_row_id
                                                left join controllers on controllers.user_id = user_sales_records.user_id 
                                                where documents.id=:document_row_id";

                                            $columns = "documents.*,customer_vendors.company_name as receiver_name,controllers.name as flag,
                                                concat(extract(day from documents.time),' ',MONTHNAME(documents.time)) as doc_time
                                                ";
                                            $sql_data = array(
                                                ":document_row_id" => $document_row_id,
                                            );
                                            $find = $common->retriever("documents",$columns,$sql,$sql_data);
                                            $return_object['data'] = $find;
                                            $return_object['net_payable_amount'] = $total_info['net_payable_amount'];


                                            $return_object['last_updates'] = array(
                                                "note" => $invoice_bill_data['note'],
                                            );

                                            /// record for activities this task
                                            try{
                                                $activity_action = "sale_draft_edit";
                                                $record = $common->add_activities($activity_action,$document_id);
                                                if (!$record){
                                                    $return_object['errors'][] = "Activity record failed";
                                                }
                                            }catch (Exception $exception){
                                                $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                            }


                                        }
                                    }catch (Exception $exception){
                                        $return_object['errors'][] = $exception->getMessage();
                                    }

                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = $exception->getMessage();
                            }

                        }catch (Exception $exception){
                            $return_object['errors'][] = "DocumentType creator error for ".$exception->getMessage();
                        }
                    }
                    else{
                        $return_object['errors'][] = "invoice_bill items and total info undefined";
                    }
                }
            }

            //// if any error not found success status 1
            if (!$common->error_in_object($return_object)){
                $return_object['status'] = 1;

            }
            return $return_object;
        }
        function edit_invoice_bill_return(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->edit_invoice_bill_return_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $data = $validation['data'];
                $document_row_id = $data[":document_row_id"];
                $invoice_bill_info = $common->retriever("invoice_bill_returns","*","where document_row_id = :document_row_id",array(
                    ":document_row_id" => $document_row_id
                ));
                if ($invoice_bill_info){
                    $note = "";
                    if (isset($_REQUEST['note'])){
                        $note = $_REQUEST['note'];
                    }
                    try{
                        $update_sql = "note = :note where document_row_id = :document_row_id";
                        $update = $common->modifier("invoice_bill_returns",$update_sql,array(
                            ":note" => $note,
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$update){
                            $return_object['errors'][] = "Return data not update";
                        }

                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    /// save note  for last update by this logged user
                    try{
                        $helpers = array(
                            "note" => $note,
                        );
                        $update = $common->update_document_helpers($helpers,$_REQUEST['document_type'],$_REQUEST['type_option']);
                        if (!$update){
                            $return_object['errors'][] = "Note not update";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Last note not updated for ".$exception->getMessage();
                    }
                    /// delete before coordinator
                    try{
                        $delete_before_coordinator = $common->deleter("document_coordinators","where document_row_id = :document_row_id",array(
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$delete_before_coordinator){
                            $return_object['errors'][] = "Before coordinator not delete";
                        }

                        if (isset($_REQUEST['coordinator'])){

                            $time = $common->custom_time();
                            $new_coordinators = array();
                            foreach ($_REQUEST['coordinator'] as $coordinator){
                                $new_coordinators[] =array(
                                    ":document_row_id" => $document_row_id,
                                    ":coordinator" => $coordinator,
                                    ":active" => 1,
                                    ":time" => $time,
                                );
                            }
                            if ($new_coordinators){
                                $c_columns = "document_row_id,coordinator,active,time";
                                $c_values = ":document_row_id,:coordinator,:active,:time";
                                $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                if (!$save_coordinators){
                                    $return_object['errors'][] = "Coordinator data not saved";
                                }
                            }
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    //upload profile image
                    $support_document_files = $common->multiple_image_uploader("image",$_REQUEST['type_option']);
                    if ($support_document_files['status']){
                        $upload_data = $support_document_files['upload_data'];
                        $support_images_entries = array();
                        $time = $common->custom_time();
                        foreach ($upload_data as $file_info){
                            $support_images_entries[] = array(
                                ":support_id" => $document_row_id,
                                ":time" => $time,
                                ":active" => 1,
                                ":image" => $file_info['file_path']
                            );
                        }
                        try {
                            $columns = "support_id,image,active,time";
                            $values = ":support_id,:image,:active,:time";
                            $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                            if (!$save_images){
                                $return_object['errors'][] = "Support images data not send";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }

                    $return_object['status'] = 1;

                    /// record for activities this task
                    try{
                        $activity_name = "edit_".$_REQUEST['type_option'];
                        $record = $this->common->add_activities($activity_name,$document_row_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }

                }
                else{
                    $return_object['errors'][] = "Invoice bill return info not found";
                }


            }

            return $return_object;

        }
        function edit_stock_recognition_draft(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $time = $common->custom_time();
            require_once project_root."controllers/handler/security.php";
            if ($common->error_in_object($return_object)){
                return $return_object;
            }
            $validation = $this->validator->stock_recognition_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else {
                $document_row_id = $_REQUEST['document_row_id'];
                $document_id = $_REQUEST['document_id'];
                $logged_user_id = $common->logged_user_id();
                $receiver_id = $_REQUEST['receiver_id'];

                $merge_data = array();
                foreach ($_REQUEST['item_id'] as $index => $item_id){
                    $quantity = $_REQUEST['quantity'][$index];
                    if (isset($merge_data[$item_id])){
                        $merge_data[$item_id]['quantity'] += $quantity;
                        $merge_data[$item_id]['time_of_item'] += 1;
                    }
                    else{
                        $merge_data[$item_id] = array(
                            "quantity" => $quantity,
                            "time_of_item" => 1
                        );
                    }
                }

                $_REQUEST['item_id'] = array_unique($_REQUEST['item_id']);

                foreach ($merge_data as $item_id => $item){
                    if ($item['time_of_item'] > 1){
                        $index_of_item = $common->index_number_in_list($_REQUEST['item_id'],$item_id);

                        if (strlen($index_of_item)){
                            $_REQUEST['quantity'][$index_of_item] = $item['quantity'];
                        }
                    }
                }

                $item_ids = $_REQUEST['item_id'];
                $quantities = $_REQUEST['quantity'];
                $units = $_REQUEST['item_unit'];
                $document_type_option = $_REQUEST['type_option'];
                $items_data = array();
                $recognition_slip = array();
                $recognition_slip_item_entries = array();
                foreach ($item_ids as $index => $item_id){
                    $quantity = $quantities[$index];
                    $unit_id = $units[$index];
                    if ($quantity){
                        $items_data[] = array(
                            "item_id" => $item_id,
                            "quantity" => $quantity,
                            "unit_id" => $unit_id
                        );
                    }
                }
                $join_item_ids = $common->sql_in_maker($item_ids);
                $items_information = $common->retriever("items","*","where item_id in($join_item_ids)",array(),true);
                $items_units = $common->retriever("item_units","*","where item_id in($join_item_ids)",array(),true);

                if ($items_data){
                    /// make a recognition slip id
                    try{
                        $recognition_document_row_id = $document_row_id;
                        $note = "";
                        if (isset($_REQUEST['note'])){
                            $note = $_REQUEST['note'];
                        }
                        $memo_number = "";
                        if (isset($_REQUEST['memo_number'])){
                            $memo_number = $_REQUEST['memo_number'];
                        }

                        $issue_date = $time;
                        if (isset($_REQUEST['issue_date'])){
                            $issue_date = $_REQUEST['issue_date'];
                        }
                        $recognition_slip = array(
                            ":document_row_id" => $recognition_document_row_id,
                            ":document_row_id_of" => "",
                            ":ware_house_id" => $receiver_id,
                            ":time" => $time,
                            ":active" => 0,
                            ":creator" => $logged_user_id,
                            ":note" => $note,
                            ":memo_number" => $memo_number,
                            ":issue_date" => $issue_date,
                        );


                        foreach ($items_data as $item){
                            $item_units = $common->filter_in_array($items_units,array(
                                "item_id" => $item['item_id']
                            ));
                            $flat_quantity = $common->item_unit_quantity($item['quantity'],$item['unit_id'],$item['item_id'],"default",$item_units);
                            $recognition_slip_item_entries[] = array(
                                ":document_row_id" => $recognition_document_row_id,
                                ":item_id" => $item['item_id'],
                                ":unit_id" => $item['unit_id'],
                                ":quantity" => $item['quantity'],
                                ":flat_quantity" => $flat_quantity,
                                ":time" => $time,
                                ":active" => 0,
                            );
                        }

                        if ($recognition_slip){
                            $sql = "document_row_id_of=:document_row_id_of,ware_house_id=:ware_house_id,time=:time,active=:active,creator=:creator,note=:note,memo_number=:memo_number,issue_date=:issue_date where document_row_id=:document_row_id";

                            $save = $common->modifier("draft_recognition_slips",$sql,$recognition_slip);
                            if (!$save){
                                $return_object['errors'][] = "Recognition slip data not saved";
                            }
                            else{
                                /// deactive before items
                                $deactive_sql = "active = :active where document_row_id = :document_row_id";
                                $deactive_sql_data = array(
                                    ":active" => 2,
                                    ":document_row_id" => $document_row_id,
                                );

                                $deactive = $common->modifier("draft_recognition_slip_items",$deactive_sql,$deactive_sql_data);


                                $columns = "document_row_id,item_id,unit_id,quantity,flat_quantity,time,active";
                                $values = ":document_row_id,:item_id,:unit_id,:quantity,:flat_quantity,:time,:active";
                                $save = $common->creator("draft_recognition_slip_items",$columns,$values,$recognition_slip_item_entries,true);
                                if (!$save){
                                    $return_object['errors'][] = "Recognition slip item data not saved";
                                }
                            }

                            /// coordinator add
                            if (isset($_REQUEST['coordinator'])){
                                /// deactive before coordinators
                                $deactive_sql = "active = :active where document_row_id = :document_row_id";
                                $deactive_sql_data = array(
                                    ":active" => 2,
                                    ":document_row_id" => $document_row_id,
                                );
                                $deactive = $common->modifier("document_coordinators",$deactive_sql,$deactive_sql_data);

                                $time = $common->custom_time();
                                $new_coordinators = array();
                                foreach ($_REQUEST['coordinator'] as $coordinator){
                                    $new_coordinators[] =array(
                                        ":document_row_id" => $recognition_document_row_id,
                                        ":coordinator" => $coordinator,
                                        ":active" => 1,
                                        ":time" => $time,
                                    );
                                }
                                if ($new_coordinators){
                                    $c_columns = "document_row_id,coordinator,active,time";
                                    $c_values = ":document_row_id,:coordinator,:active,:time";
                                    $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                    if (!$save_coordinators){
                                        $return_object['errors'][] = "Coordinator data not saved";
                                    }
                                }
                            }

                            //upload support  image
                            $support_document_files = $common->multiple_image_uploader("image",$document_type_option);
                            if ($support_document_files['status']){
                                $upload_data = $support_document_files['upload_data'];
                                $support_images_entries = array();
                                $time = $common->custom_time();
                                foreach ($upload_data as $file_info){
                                    $support_images_entries[] = array(
                                        ":support_id" => $recognition_document_row_id,
                                        ":time" => $time,
                                        ":active" => 1,
                                        ":image" => $file_info['file_path']
                                    );
                                }
                                try {
                                    $columns = "support_id,image,active,time";
                                    $values = ":support_id,:image,:active,:time";
                                    $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                                    if (!$save_images){
                                        $return_object['errors'][] = "Support images data not send";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = $exception->getMessage();
                                }
                            }
                            /// save note  for last update by this logged user
                            try{
                                $helpers = array(
                                    "note" => $recognition_slip[':note'],
                                );
                                $update = $common->update_document_helpers($helpers,'recognition',$document_type_option);
                                if (!$update){
                                    $return_object['errors'][] = "Note not update";
                                }
                            }catch (Exception $exception){
                                $return_object['errors'][] = "Last note not updated for ".$exception->getMessage();
                            }


                            $recognition_status = $common->assign_recognition_status($recognition_document_row_id);
                            if (!$recognition_status){
                                $return_object['errors'][] = "Recognition status update failed";
                            }
                            else{
                                // get gdn data
                                $sql = " where documents.id=:document_row_id";

                                $columns = "documents.*,
                                    concat(extract(day from documents.time),' ',MONTHNAME(documents.time)) as doc_time
                                    ";
                                $sql_data = array(
                                    ":document_row_id" => $recognition_document_row_id,
                                );
                                $find = $common->retriever("documents",$columns,$sql,$sql_data);
                                $return_object['data'] = $find;
                                $return_object['status'] = 1;

                                /// record for activities this task
                                try{
                                    $activity_action = "stock_in_draft_edit";

                                    $record = $common->add_activities($activity_action,$recognition_document_row_id);
                                    if (!$record){
                                        $return_object['errors'][] = "Activity record failed";
                                    }
                                }catch (Exception $exception){
                                    $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                                }

                            }
                        }

                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }
                else{
                    $return_object['messages'][] = "At least 1 valid item required";
                }


            }
            return $return_object;

        }
        function edit_recognition(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->edit_recognition_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $document_row_id = $_REQUEST['document_row_id'];
                $invoice_bill_info = $common->retriever("recognition_slips","*","where document_row_id = :document_row_id",array(
                    ":document_row_id" => $document_row_id
                ));
                if ($invoice_bill_info){
                    $note = "";
                    if (isset($_REQUEST['note'])){
                        $note = $_REQUEST['note'];
                    }
                    try{
                        $memo_number = "";
                        if (isset($_REQUEST['memo_number'])){
                            $memo_number = $_REQUEST['memo_number'];
                        }
                        
                        $update = $common->modifier("recognition_slips","memo_number = :memo_number,note = :note where document_row_id = :document_row_id",array(
                            ":memo_number" => $memo_number,
                            ":document_row_id" => $document_row_id,
                            ":note" => $note,
                        ));
                        if (!$update){
                            $return_object['errors'][] = "Recognition slip data not update";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    
                    /// save note  for last update by this logged user
                    try{
                        $helpers = array(
                            "note" => $note,
                        );
                        $update = $common->update_document_helpers($helpers,$_REQUEST['document_type'],$_REQUEST['type_option']);
                        if (!$update){
                            $return_object['errors'][] = "Note not update";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Last note not updated for ".$exception->getMessage();
                    }
                    /// delete before coordinator
                    try{
                        $delete_before_coordinator = $common->deleter("document_coordinators","where document_row_id = :document_row_id",array(
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$delete_before_coordinator){
                            $return_object['errors'][] = "Before coordinator not delete";
                        }

                        if (isset($_REQUEST['coordinator'])){

                            $time = $common->custom_time();
                            $new_coordinators = array();
                            foreach ($_REQUEST['coordinator'] as $coordinator){
                                $new_coordinators[] =array(
                                    ":document_row_id" => $document_row_id,
                                    ":coordinator" => $coordinator,
                                    ":active" => 1,
                                    ":time" => $time,
                                );
                            }
                            if ($new_coordinators){
                                $c_columns = "document_row_id,coordinator,active,time";
                                $c_values = ":document_row_id,:coordinator,:active,:time";
                                $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                if (!$save_coordinators){
                                    $return_object['errors'][] = "Coordinator data not saved";
                                }
                            }
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }


                    //upload profile image
                    $support_document_files = $common->multiple_image_uploader("image",$_REQUEST['type_option']);
                    if ($support_document_files['status']){
                        $upload_data = $support_document_files['upload_data'];
                        $support_images_entries = array();
                        $time = $common->custom_time();
                        foreach ($upload_data as $file_info){
                            $support_images_entries[] = array(
                                ":support_id" => $document_row_id,
                                ":time" => $time,
                                ":active" => 1,
                                ":image" => $file_info['file_path']
                            );
                        }
                        try {
                            $columns = "support_id,image,active,time";
                            $values = ":support_id,:image,:active,:time";
                            $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                            if (!$save_images){
                                $return_object['errors'][] = "Support images data not send";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }

                    $return_object['status'] = 1;

                    /// record for activities this task
                    try{
                        $activity_name = "edit_".$_REQUEST['type_option'];
                        $record = $this->common->add_activities($activity_name,$document_row_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }

                }
                else{
                    $return_object['errors'][] = "Invoice bill info not found";
                }


            }

            return $return_object;

        }
        function edit_undelivered_cancel(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->edit_undelivered_cancel_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $document_row_id = $_REQUEST['document_row_id'];
                $undelivered_cancel_info = $common->retriever("undelivered_cancel_records","*","where document_row_id = :document_row_id",array(
                    ":document_row_id" => $document_row_id
                ));
                if ($undelivered_cancel_info){
                    try{
                        $note = "";
                        if (isset($_REQUEST['note'])){
                            $note = $_REQUEST['note'];
                        }
                        $update = $common->modifier("undelivered_cancel_records","note = :note where document_row_id = :document_row_id",array(
                            ":note" => $note,
                            ":document_row_id" => $document_row_id,
                        ));
                        if (!$update){
                            $return_object['errors'][] = "Undelivered cancel data not update";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }


                    //upload images
                    $support_document_files = $common->multiple_image_uploader("image",$_REQUEST['type_option']);
                    if ($support_document_files['status']){
                        $upload_data = $support_document_files['upload_data'];
                        $support_images_entries = array();
                        $time = $common->custom_time();
                        foreach ($upload_data as $file_info){
                            $support_images_entries[] = array(
                                ":support_id" => $document_row_id,
                                ":time" => $time,
                                ":active" => 1,
                                ":image" => $file_info['file_path']
                            );
                        }
                        try {
                            $columns = "support_id,image,active,time";
                            $values = ":support_id,:image,:active,:time";
                            $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                            if (!$save_images){
                                $return_object['errors'][] = "Support images data not send";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }

                    $return_object['status'] = 1;

                    /// record for activities this task
                    try{
                        $activity_name = "edit_".$_REQUEST['type_option'];
                        $record = $this->common->add_activities($activity_name,$document_row_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }

                }
                else{
                    $return_object['errors'][] = "Undelivered cancel info not found";
                }


            }

            return $return_object;

        }

        function edit_transfer(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->edit_recognition_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $document_row_id = $_REQUEST['document_row_id'];
                $invoice_bill_info = $common->retriever("transfer_bills","*","where document_row_id = :document_row_id",array(
                    ":document_row_id" => $document_row_id
                ));
                if ($invoice_bill_info){
                    $note = "";
                    if (isset($_REQUEST['note'])){
                        $note = $_REQUEST['note'];
                    }
                    try{
                        $update_sql = "note = :note where document_row_id = :document_row_id";
                        $update = $common->modifier("transfer_bills",$update_sql,array(
                            ":note" => $note,
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$update){
                            $return_object['errors'][] = "Transfer data not update";
                        }

                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    /// save note  for last update by this logged user
                    try{
                        $helpers = array(
                            "note" => $note,
                        );
                        $update = $common->update_document_helpers($helpers,$_REQUEST['document_type'],$_REQUEST['type_option']);
                        if (!$update){
                            $return_object['errors'][] = "Note not update";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Last note not updated for ".$exception->getMessage();
                    }

                    /// delete before coordinator
                    try{
                        $delete_before_coordinator = $common->deleter("document_coordinators","where document_row_id = :document_row_id",array(
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$delete_before_coordinator){
                            $return_object['errors'][] = "Before coordinator not delete";
                        }

                        if (isset($_REQUEST['coordinator'])){

                            $time = $common->custom_time();
                            $new_coordinators = array();
                            foreach ($_REQUEST['coordinator'] as $coordinator){
                                $new_coordinators[] =array(
                                    ":document_row_id" => $document_row_id,
                                    ":coordinator" => $coordinator,
                                    ":active" => 1,
                                    ":time" => $time,
                                );
                            }
                            if ($new_coordinators){
                                $c_columns = "document_row_id,coordinator,active,time";
                                $c_values = ":document_row_id,:coordinator,:active,:time";
                                $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                if (!$save_coordinators){
                                    $return_object['errors'][] = "Coordinator data not saved";
                                }
                            }
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    //upload profile image
                    $support_document_files = $common->multiple_image_uploader("image",$_REQUEST['type_option']);
                    if ($support_document_files['status']){
                        $upload_data = $support_document_files['upload_data'];
                        $support_images_entries = array();
                        $time = $common->custom_time();
                        foreach ($upload_data as $file_info){
                            $support_images_entries[] = array(
                                ":support_id" => $document_row_id,
                                ":time" => $time,
                                ":active" => 1,
                                ":image" => $file_info['file_path']
                            );
                        }
                        try {
                            $columns = "support_id,image,active,time";
                            $values = ":support_id,:image,:active,:time";
                            $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                            if (!$save_images){
                                $return_object['errors'][] = "Support images data not send";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }

                    $return_object['status'] = 1;

                    /// record for activities this task
                    try{
                        $activity_name = "edit_".$_REQUEST['type_option'];
                        $record = $this->common->add_activities($activity_name,$document_row_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }

                }
                else{
                    $return_object['errors'][] = "Invoice bill info not found";
                }


            }

            return $return_object;

        }
        function edit_damage_out(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->edit_recognition_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $document_row_id = $_REQUEST['document_row_id'];
                $invoice_bill_info = $common->retriever("damage_outs","*","where document_row_id = :document_row_id",array(
                    ":document_row_id" => $document_row_id
                ));
                if ($invoice_bill_info){
                    $note = "";
                    if (isset($_REQUEST['note'])){
                        $note = $_REQUEST['note'];
                    }
                    try{
                        $update_sql = "note = :note where document_row_id = :document_row_id";
                        $update = $common->modifier("damage_outs",$update_sql,array(
                            ":note" => $note,
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$update){
                            $return_object['errors'][] = "Damage out data not update";
                        }

                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    /// save note  for last update by this logged user
                    try{
                        $helpers = array(
                            "note" => $note,
                        );
                        $update = $common->update_document_helpers($helpers,$_REQUEST['document_type'],$_REQUEST['type_option']);
                        if (!$update){
                            $return_object['errors'][] = "Note not update";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Last note not updated for ".$exception->getMessage();
                    }

                    /// delete before coordinator
                    try{
                        $delete_before_coordinator = $common->deleter("document_coordinators","where document_row_id = :document_row_id",array(
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$delete_before_coordinator){
                            $return_object['errors'][] = "Before coordinator not delete";
                        }

                        if (isset($_REQUEST['coordinator'])){

                            $time = $common->custom_time();
                            $new_coordinators = array();
                            foreach ($_REQUEST['coordinator'] as $coordinator){
                                $new_coordinators[] =array(
                                    ":document_row_id" => $document_row_id,
                                    ":coordinator" => $coordinator,
                                    ":active" => 1,
                                    ":time" => $time,
                                );
                            }
                            if ($new_coordinators){
                                $c_columns = "document_row_id,coordinator,active,time";
                                $c_values = ":document_row_id,:coordinator,:active,:time";
                                $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                if (!$save_coordinators){
                                    $return_object['errors'][] = "Coordinator data not saved";
                                }
                            }
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    //upload profile image
                    $support_document_files = $common->multiple_image_uploader("image",$_REQUEST['type_option']);
                    if ($support_document_files['status']){
                        $upload_data = $support_document_files['upload_data'];
                        $support_images_entries = array();
                        $time = $common->custom_time();
                        foreach ($upload_data as $file_info){
                            $support_images_entries[] = array(
                                ":support_id" => $document_row_id,
                                ":time" => $time,
                                ":active" => 1,
                                ":image" => $file_info['file_path']
                            );
                        }
                        try {
                            $columns = "support_id,image,active,time";
                            $values = ":support_id,:image,:active,:time";
                            $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                            if (!$save_images){
                                $return_object['errors'][] = "Support images data not send";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }

                    $return_object['status'] = 1;

                    /// record for activities this task
                    try{
                        $activity_name = "edit_".$_REQUEST['type_option'];
                        $record = $this->common->add_activities($activity_name,$document_row_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }

                }
                else{
                    $return_object['errors'][] = "Invoice bill info not found";
                }


            }

            return $return_object;

        }
        function edit_delivery_change(){
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            $common = $this->common;
            $validation = $this->validator->edit_recognition_info_validator();
            if (!$validation['status']){
                $messages = $validation['messages'];
                $errors = $validation['errors'];
                $return_object['errors'] = $errors;
                $return_object['messages'] = $messages;

            }
            else{
                $document_row_id = $_REQUEST['document_row_id'];
                $invoice_bill_info = $common->retriever("delivery_changes","*","where document_row_id = :document_row_id",array(
                    ":document_row_id" => $document_row_id
                ));
                if ($invoice_bill_info){

                    $note = "";
                    if (isset($_REQUEST['note'])){
                        $note = $_REQUEST['note'];
                    }
                    try{
                        $update_sql = "note = :note where document_row_id = :document_row_id";
                        $update = $common->modifier("delivery_changes",$update_sql,array(
                            ":note" => $note,
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$update){
                            $return_object['errors'][] = "Delivery change data not update";
                        }

                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    /// save note  for last update by this logged user
                    try{
                        $helpers = array(
                            "note" => $note,
                        );
                        $update = $common->update_document_helpers($helpers,'invoice',"delivery_change");
                        if (!$update){
                            $return_object['errors'][] = "Note not update";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Last note not updated for ".$exception->getMessage();
                    }

                    /// delete before coordinator
                    try{
                        $delete_before_coordinator = $common->deleter("document_coordinators","where document_row_id = :document_row_id",array(
                            ":document_row_id" => $document_row_id
                        ));
                        if (!$delete_before_coordinator){
                            $return_object['errors'][] = "Before coordinator not delete";
                        }

                        if (isset($_REQUEST['coordinator'])){

                            $time = $common->custom_time();
                            $new_coordinators = array();
                            foreach ($_REQUEST['coordinator'] as $coordinator){
                                $new_coordinators[] =array(
                                    ":document_row_id" => $document_row_id,
                                    ":coordinator" => $coordinator,
                                    ":active" => 1,
                                    ":time" => $time,
                                );
                            }
                            if ($new_coordinators){
                                $c_columns = "document_row_id,coordinator,active,time";
                                $c_values = ":document_row_id,:coordinator,:active,:time";
                                $save_coordinators = $common->creator("document_coordinators",$c_columns,$c_values,$new_coordinators,true);
                                if (!$save_coordinators){
                                    $return_object['errors'][] = "Coordinator data not saved";
                                }
                            }
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }

                    //upload profile image
                    $support_document_files = $common->multiple_image_uploader("image",$_REQUEST['type_option']);
                    if ($support_document_files['status']){
                        $upload_data = $support_document_files['upload_data'];
                        $support_images_entries = array();
                        $time = $common->custom_time();
                        foreach ($upload_data as $file_info){
                            $support_images_entries[] = array(
                                ":support_id" => $document_row_id,
                                ":time" => $time,
                                ":active" => 1,
                                ":image" => $file_info['file_path']
                            );
                        }
                        try {
                            $columns = "support_id,image,active,time";
                            $values = ":support_id,:image,:active,:time";
                            $save_images = $common->creator("support_images",$columns,$values,$support_images_entries,true);
                            if (!$save_images){
                                $return_object['errors'][] = "Support images data not send";
                            }
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }

                    $return_object['status'] = 1;

                    /// record for activities this task
                    try{
                        $activity_name = "edit_".$_REQUEST['type_option'];
                        $record = $this->common->add_activities($activity_name,$document_row_id);
                        if (!$record){
                            $return_object['errors'][] = "Activity record failed";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = "Record activities failed for ".$exception->getMessage();
                    }

                }
                else{
                    $return_object['errors'][] = "Invoice bill info not found";
                }


            }

            return $return_object;

        }


    }