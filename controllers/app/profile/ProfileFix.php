<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 3/29/2023
 * Time: 4:19 PM
 */

class ProfileFix
{
    public $assistant;
    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }
    public function access_menu(){
        $debugger = new Debugger();
        try{
            $access_instance = new Access($this->assistant->crud->connection);
            $menu_instance = new Menu($this->assistant->crud->connection);
            $admins = $this->assistant->crud->retriever("admins","user_id",
                "where user_id like :user_id and active != :delete",array(
                    ":delete" => 2,
                    ":user_id" => (new IdInformation())->id_type("admin")."%"
                ),true);

            foreach ($admins as $admin){
                foreach ($menu_instance->second_stage_ids as $menu_id){
                    $access_instance->update_properties($admin['user_id'],"access_menu","admin",$menu_id,1);
                    $access_instance->assign();

                }

            }

            $debugger->status = 1;
            $debugger->add_message("Access menu update done");

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;
    }
}