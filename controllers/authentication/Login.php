<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 5:06 PM
 */

class Login
{
    public $assistant;
    function __construct()
    {
        $this->assistant = new CommonAssistant();
    }


    function login($from_api=false){
        $debugger_instance = new Debugger();

        $rule = [
            "mobile" => "required|integer|min:10",
            "password" => "required|min:8"
        ];
        $validator = new DataValidator();
        $validation = $validator->validate($rule);

        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $mobile = $_REQUEST['mobile'];
            $original_password = $_REQUEST['password'];
            $password = md5($_REQUEST['password']);
            $min_mobile = substr($mobile,-10);
            $sql = " where mobile like :mobile and password = :password and active != :delete";
            $data = array(
                ":mobile" => "%".$min_mobile,
                ":password" => $password,
                ":delete" => 2,
            );
            $expected_columns = "*";
            $find = $this->assistant->crud->retriever("profiles",$expected_columns,$sql,$data);

            if ($find){
                $active = $find['active'];
                $user_id = $find['user_id'];
                $user_row_id = $find['id'];
                if (!$debugger_instance->issue_found()){
                    if ($active){
                        $array_assistant = new ArrayAction();
                        $number_assistant = new NumberAction();
                        $string_assistant = new StringAction();
                        $id_generator = new IdInformation();
                        $profile_instance = new Profile($this->assistant->crud->connection);

                        $user_info = $profile_instance->user_info($user_id);
                        $find['login_schedule_switch'] = $user_info['login_schedule_switch'] ?? 0;
                        $find['login_expire_switch'] = $user_info['login_expire_switch'] ?? 0;

                        /// check login schedule
                        if ($find['login_schedule_switch']){
                            $schedules = json_decode($find['login_schedule'],true);
                            $current_day = date("w");
                            $filter_keys = array(
                                "day" => $current_day
                            );
                            $filter_schedule = $array_assistant->filter_in_array($schedules, $filter_keys,false);
                            $login_permission_at_this_time = 0;
                            if ($filter_schedule){
                                $periods = $filter_schedule['periods'];
                                foreach ($periods as $period){
                                    if ($period){
                                        $start_hour_minute = $period[0];
                                        $end_hour_minute = $period[1];
                                        /// make start time
                                        $start_hour_text = $number_assistant->number_from_text($start_hour_minute);
                                        $start_label = $string_assistant->string_from_text($start_hour_minute);
                                        $start_hour_text_split = explode(":",$start_hour_text);
                                        $start_hour = $start_hour_text_split[0];
                                        $start_minute = 0;
                                        if (count($start_hour_text_split)== 2){
                                            $start_minute = $start_hour_text_split[1];
                                        }
                                        if ($start_label){
                                            $start_hour = $start_hour + 12;
                                        }
                                        elseif($start_hour == 12){
                                            $start_hour = 0;
                                        }
                                        $start_time = mktime(floatval($start_hour),floatval($start_minute),0);

                                        /// make end time
                                        $end_hour_text = $number_assistant->number_from_text($end_hour_minute);
                                        $end_label = $string_assistant->string_from_text($end_hour_minute);
                                        $end_hour_text_split = explode(":",$end_hour_text);
                                        $end_hour = $end_hour_text_split[0];
                                        $end_minute = 0;
                                        if (count($end_hour_text_split) == 2){
                                            $end_minute = $end_hour_text_split[1];
                                        }
                                        if ($end_label){
                                            $end_hour = $end_hour + 12;
                                        }
                                        elseif($end_hour == 12){
                                            if ($end_minute == 0)
                                                $end_hour = 24;
                                            else{
                                                $end_hour = 0;
                                            }
                                        }

                                        $end_time = mktime(floatval($end_hour),floatval($end_minute),0);
                                        $current_time = time();
                                        if ($start_time <= $current_time and $current_time <= $end_time){
                                            $login_permission_at_this_time = 1;
                                            break;
                                        }
                                    }

                                }

                            }

                            if (!$login_permission_at_this_time){
                                $debugger_instance->add_message("Sorry you are not permitted at this time!");
                                return $debugger_instance;
                            }
                        }

                        /// check login expire switch is on
                        if ($find['login_expire_switch']){
                            if (date("Y-m-d") > $user_info['login_expire_date']){
                                $debugger_instance->add_message("Sorry, Your login session has been expired!");
                                return $debugger_instance;
                            }
                        }



                        $_SESSION['logged_user_id'] = $user_id;

                        //assign device ip address
                        try{
                            $device = new Device();
                            $device->update_properties($user_id);
                            if (!$device->id){

                                if ($this->assistant->client->logged_user_type() == 'admin'){
                                    $assigned_devices = $device->get_devices($user_id);
                                    ///suspend maximum devices connected
                                    if (count($assigned_devices) >= ($user_info['maximum_device_allow'] ?? 0)){
                                        (new Admin($this->assistant->crud->connection))->active_status_update(0,$user_id);
                                        (new Profile($this->assistant->crud->connection))->active_status_update(0,$user_id);


                                        /// send a text message for acknowledgement
                                        $text_message_sender_instance = new TextMessageSender($this->assistant->crud->connection);
                                        $settings_instance = new Setting($this->assistant->crud->connection);
                                        $settings_instance->update_property();
                                        $settings_instance->update_customer_bulk_message_template_property();
                                        $template_key = "admin_suspend";
                                        if ($settings_instance->customer_bulk_promotion_switches[$template_key]){

                                            $profile_instance = new Profile($this->assistant->crud->connection);
                                            $profile_instance->update_properties($user_id);

                                            $text_message_sender_instance->template = $settings_instance->customer_bulk_message_templates[$template_key];

                                            $text_message_sender_instance->company_name = $settings_instance->company_name;
                                            $text_message_sender_instance->user_name = $profile_instance->name;
                                            $text_message_sender_instance->user_type = $profile_instance->type;
                                            $text_message_sender_instance->mobile = $profile_instance->mobile;
                                            $text_message_sender_instance->send($profile_instance->mobile);


                                        }


                                        unset($_SESSION['logged_user_id']);
                                        $debugger_instance->add_message("You have cross your device limit");
                                        return $debugger_instance;

                                    }
                                }

                                $device->assign();
                                $device->update_properties($user_id);
                            }
                            $device_id = $device->id;
                            if ($device_id){
                                $debugger_instance->status = 1;

                                $_SESSION['logged_user_row_id'] = $user_row_id;
                                $_SESSION['device'] = $device_id;

                                if (!$from_api){
                                    $app_render_requirement = new AppRenderRequirement();
                                    $app_render_requirement->update_properties();
                                    $basic_info = $app_render_requirement->get_requirement();
                                    /// last routed page
                                    $excluded_pages = $this->assistant->crud->sql_in_maker(array("logout","login","login-info-helper","branch-error","switch-site"));
                                    $routed_page_sql = "where page not in ($excluded_pages) and page not like :edit_page and user_id  = :user_id order by id desc";
                                    $routed_page_info = $this->assistant->crud->retriever("routed_history","page",$routed_page_sql,array(
                                        ":edit_page" => "edit%",
                                        ":user_id" => $user_id,
                                    ));

                                    $last_routed_page = null;
                                    if ($routed_page_info){
                                        $last_routed_page = $routed_page_info['page'];
                                    }

                                    $debugger_instance->add_property('last_routed_page',$last_routed_page);
                                    $debugger_instance->add_property('basic_info',$basic_info);

                                    $id_type_name = $id_generator->id_type_name($user_id);
                                    if ($id_type_name == "customer_controller"){
                                        if (isset($basic_info['logged_user']['customer_id'])){
                                            $_SESSION['logged_customer_id'] = $basic_info['logged_user']['customer_id'];
                                        }
                                    }
                                }
                                else{
                                    $debugger_instance->add_property('basic_info',array(
                                        "logged_user_id" => $this->assistant->client->logged_user_id()
                                    ));
                                }

                            }
                            else{
                                unset($_SESSION['logged_user_id']);
                                $debugger_instance->add_error("Device id not set");
                            }
                        }catch (Exception $exception){
                            unset($_SESSION['logged_user_id']);
                            $debugger_instance->add_error($exception->getMessage());
                        }
                    }else{
                        $debugger_instance->add_message("You are suspended now!");
                    }
                }
            }
            else{
                $debugger_instance->add_message("Mobile or password not correct!");
            }

        }
        return $debugger_instance;
    }
    function logout(){

        $return_object = array(
            "status" => 1,
            "errors" => array(),
            "messages" => array()
        );

        session_unset();
        $protocol = (new Server())->site_protocol();
        $main_domain = (new Client())->main_domain();
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $root_path = $protocol.'://'.$main_domain.'/'.($setting_instance->ecommerce ? 'shopping' : 'login');
        $return_object['redirect_url'] = $root_path;
        return $return_object;
    }

    function login_signup(){
        $debugger_instance = new Debugger();

        $rule = [
            "mobile" => "required|integer|min:10",
            "password" => "required|min:8"
        ];
        $validator = new DataValidator();
        $validation = $validator->validate($rule);

        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $settings = new Setting($this->assistant->crud->connection);
            $settings->update_property();

            if ($settings->recaptcha['ecommerce_login']){
                try{
                    if (!(new RecaptchaValidation())->check_validity()){
                        $debugger_instance->add_message("Recaptcha not matched");
                        $debugger_instance->add_property("recaptcha_regenerate",1);
                        return $debugger_instance;
                    }
                }catch (Exception $exception){
                    $debugger_instance->add_message($exception->getMessage());
                    return $debugger_instance;
                }
            }

            $mobile = $_REQUEST['mobile'];
            $min_mobile = substr($mobile,-10);
            $sql = " where mobile like :mobile and active != :delete";
            $data = array(
                ":mobile" => "%".$min_mobile,
                ":delete" => 2,
            );
            $expected_columns = "*";
            $find = $this->assistant->crud->retriever("profiles",$expected_columns,$sql,$data);

            $explode_redirection = (new ArrayAction())->remove_empty_elements(explode("?",$_REQUEST['redirection'] ?? ''));
            if ($explode_redirection){
                $debugger_instance->add_property("redirection",$explode_redirection[0]);
            }

            if ($find){
                if ($find['type'] == "customer"){
                    $debugger_instance = $this->login();
                }
                else{
                    $debugger_instance->add_message('You are not permitted');
                }
            }
            else{
                $_REQUEST['name'] = $_REQUEST['mobile'];
                $_REQUEST['simple_registration'] = 1;
                $_REQUEST['active'] = 1;

                $registration = (new Customer($this->assistant->crud->connection))->add();
                if ($registration->status){
                    $debugger_instance = $this->login();
                }
            }


        }
        return $debugger_instance;
    }
}