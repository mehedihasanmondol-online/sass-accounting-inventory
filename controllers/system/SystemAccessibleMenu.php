<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class SystemAccessibleMenu
{
    public $model;
    public $assistant;

    use \System\SystemAccessibleMenu\Model\SystemAccessibleMenuTrait;

    public $assigned = 0;
    public $access_menus = array();
    public function __construct($connection = null)
    {

        $this->model = new System\SystemAccessibleMenu\Model\SystemAccessibleMenu();
        $this->assistant = new CommonAssistant($connection);

    }
    public function update_properties($user_id,$type,$type_option,$value,$active=0){
        $columns = $this->assistant->crud->columns_by_model(new System\SystemAccessibleMenu\Model\SystemAccessibleMenuView());
        $sql = "where type = :type  and type_option = :type_option  and user_id = :user_id and value = :value ";
        $data = array(
            ":type" => $type,
            ":type_option" => $type_option,
            ":user_id" => $user_id,
            ":value" => $value
        );
        $result = $this->assistant->crud->retriever("system_accessible_menus",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
            if ($active){
                $this->active = $active;
            }
        }
        else{
            $this->assigned = 0;
            $this->type = $type;
            $this->type_option = $type_option;
            $this->user_id = $user_id;
            $this->value = $value;
            $this->active = $active;
            $this->time = $this->assistant->time->current_time_stamp();
        }
        return true;

    }

    public function get_system_accessible_menus($user_id,$type,$type_option){
        $columns = $this->assistant->crud->columns_by_model(new System\SystemAccessibleMenu\Model\SystemAccessibleMenuListView());
        $sql = "where active = :active ";
        $data = array(
            ":active" => 1,
        );
        return $this->assistant->crud->retriever("system_accessible_menus",$columns,$sql,$data,true);


    }

    public function get_access_values($user_id,$type,$type_option,$values){
        $join_values = $this->assistant->crud->sql_in_maker($values);
        $columns = $this->assistant->crud->columns_by_model(new System\SystemAccessibleMenu\Model\SystemAccessibleMenuStatusView());
        $sql = "where type = :type  and type_option = :type_option  and user_id = :user_id and value in($join_values) ";
        $data = array(
            ":type" => $type,
            ":type_option" => $type_option,
            ":user_id" => $user_id,
        );
        return $this->assistant->crud->retriever("system_accessible_menus",$columns,$sql,$data,true);


    }


    public function clear_system_accessible_menus($user_id,$types=array(),$type_options=array()){
        $join_types = $this->assistant->crud->sql_in_maker($types);
        $join_type_options = $this->assistant->crud->sql_in_maker($type_options);
        $sql = "where type in($join_types) and type_option in($join_type_options) and user_id = :user_id ";
        return $this->assistant->crud->deleter("system_accessible_menus",$sql,array(
            ":user_id" => $user_id
        ));

    }
    public function get_access(){
        return $this->assistant->crud->object_vars_by_model(new System\SystemAccessibleMenu\Model\SystemAccessibleMenuView(),$this);
    }

    public function add(){
       return $this->assistant->crud->creator("system_accessible_menus",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){
        $sql = "where type=:type and type_option=:type_option and user_id=:user_id and value=:value";
        return $this->assistant->crud->modifier("system_accessible_menus",$sql,array(
            'updates' => array(
                "active" => $this->active
            ),
            "condition_data" => array(
                ":type" => $this->type,
                ":type_option" => $this->type_option,
                ":user_id" => $this->user_id,
                ":value" => $this->value,
            )
        ));
    }

    public function assign(){
        $result = false;
        if ($this->assigned){
            $result = $this->update();
        }
        else{
            $result = $this->add();
        }
        return $result;
    }



    public function save_access_menu(){

        $access_instance = $this;

        foreach ($this->access_menus as $menu){
            $access_instance->user_id = $this->user_id;
            $access_instance->type = "access_menu";
            $access_instance->type_option = "admin";
            $access_instance->active = $menu['active'];
            $access_instance->value = $menu['id'];

            $access_instance->update_properties($access_instance->user_id,$access_instance->type,$access_instance->type_option,$access_instance->value,$access_instance->active);
            $access_instance->assign();

        }
        return true;
    }
    public function clear_before_accesses(){
        $this->clear_system_accessible_menus($this->user_id,array(
            "access_menu"
        ),array("admin"));

    }

    public function form_data_access_menu_collection(){
        $menu_instance = new Menu($this->assistant->crud->connection,false);
        $array_instance = new ArrayAction();
        $this->access_menus = array();
        /// access menu  entry
        if (isset($_REQUEST['menu_ids'])){
            $menus_ids = $_REQUEST['menu_ids'];
            $data_for_entry = array();
            $estimate_menu_ids = $menu_instance->estimated_access_menus("admin");
            $user_id = "";
            $type = "access_menu";
            $type_option = "admin";
            $active = 0;
            if ($menus_ids[0] == "all"){
                $active = 1;
            }
            $first_stage_ids = $menu_instance->first_stage_ids;
            $selected_first_stage_ids = array();
            $partial_first_stage_ids = array();
            $second_stage_ids = $menu_instance->second_stage_ids;
            $selected_second_stage_ids = array();
            $partial_second_stage_ids = array();

            $time = $this->assistant->time->current_time_stamp();

            foreach ($estimate_menu_ids as $item){
                $menu_id = $item['id'];
                if ($menus_ids[0] != "all"){
                    if (!in_array($menu_id,$first_stage_ids)){
                        if (in_array($menu_id,$menus_ids)){
                            $menu_info = $array_instance->filter_in_array($estimate_menu_ids,array("id" => $menu_id),false);
                            if ($menu_info){
                                $partial_first_stage_ids[] = $menu_info['parent_id'];
                            }
                            $active = 1;
                        }
                        else{
                            $active = 0;
                        }
                    }
                    else{
                        if (in_array($menu_id,$menus_ids)){
                            $selected_first_stage_ids[] = $menu_id;
                        }
                    }

                    if (!in_array($menu_id,$second_stage_ids)){
                        if (in_array($menu_id,$menus_ids)){
                            $menu_info = $array_instance->filter_in_array($estimate_menu_ids,array("id" => $menu_id),false);
                            if ($menu_info){
                                $partial_second_stage_ids[] = $menu_info['parent_id'];
                            }
                            $active = 1;
                        }
                        else{
                            $active = 0;
                        }
                    }
                    else{
                        if (in_array($menu_id,$menus_ids)){
                            $selected_second_stage_ids[] = $menu_id;
                        }
                    }


                }

                $this->access_menus[] = array(
                    "id" => $menu_id,
                    "active" => $active
                );
            }
            foreach ($selected_first_stage_ids as $id){
                $filter_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                    "parent_id" => $id
                ));
                foreach ($filter_childes as $menu){
                    $this->access_menus[] = array(
                        "id" => $menu['id'],
                        "active" => 1
                    );
                    $filter_grand_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                        "parent_id" => $menu['id']
                    ));

                    foreach ($filter_grand_childes as $g_menu) {
                        $this->access_menus[] = array(
                            "id" => $g_menu['id'],
                            "active" => 1
                        );
                    }
                }
            }

            foreach ($selected_second_stage_ids as $id){
                $filter_childes = $array_instance->filter_in_array($estimate_menu_ids,array(
                    "parent_id" => $id
                ));
                foreach ($filter_childes as $menu){
                    $this->access_menus[] = array(
                        "id" => $menu['id'],
                        "active" => 1
                    );
                }
            }

            $parent_ids = array_merge($selected_first_stage_ids,$selected_second_stage_ids,array_unique($partial_first_stage_ids),array_unique($partial_second_stage_ids));


            foreach (array_unique($parent_ids) as $parent_id){
                $this->access_menus[] = array(
                    "id" => $parent_id,
                    "active" => 1
                );
            }

        }

    }
    public function update_system_accessible_menu(){
        $debugger_instance = new Debugger();
        try{

            $this->form_data_access_menu_collection();

            if (!$this->access_menus){
                $debugger_instance->add_message("At least 1 menu required");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                ///clear before accesses
                $this->clear_before_accesses();

                /// save access
                $this->save_access_menu();

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message("Menu updated");
                    $debugger_instance->status = 1;
                    $transaction->status = 1;

                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
}