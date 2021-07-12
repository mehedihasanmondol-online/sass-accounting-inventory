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


    function login(){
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
                        $user_type = $find['type'];
                        $user_info = array();
                        if ($user_type == "admin"){
                            $admin_instance = new Admin($this->assistant->crud->connection);
                            $admin_instance->update_properties($user_id);
                            $user_info = $admin_instance->get_admin();
                        }
                        elseif($user_type == "system_designer"){
                            $system_designer_instance = new SystemDesigner($this->assistant->crud->connection);
                            $system_designer_instance->update_properties($user_id);
                            $user_info = $system_designer_instance->get_system_designer();
                        }
                        $find['login_schedule_switch'] = $user_info['login_schedule_switch'] ?? 0;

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


                        $_SESSION['logged_user_id'] = $user_id;

                        //assign device ip address
                        try{
                            $device = new Device();
                            $device->update_properties($user_id);
                            $device_id = $device->id;
                            if ($device_id){
                                $debugger_instance->status = 1;

                                $_SESSION['logged_user_row_id'] = $user_row_id;
                                $_SESSION['device'] = $device_id;
                                $app_render_requirement = new AppRenderRequirement();
                                $app_render_requirement->update_properties();
                                $get_basic_info = $app_render_requirement->get_requirement();
                                $basic_info = $get_basic_info['basic_info'];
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
                                $debugger_instance->data['last_routed_page'] = $last_routed_page;
                                $debugger_instance->data['basic_info'] = $basic_info;
                                $id_type_name = $id_generator->id_type_name($user_id);
                                if ($id_type_name == "customer_controller"){
                                    if (isset($basic_info['logged_user']['customer_id'])){
                                        $_SESSION['logged_customer_id'] = $basic_info['logged_user']['customer_id'];
                                    }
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
}