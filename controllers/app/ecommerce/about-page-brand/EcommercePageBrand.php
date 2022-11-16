<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 12:44 PM
 */

class EcommercePageBrand
{
    public $model;
    public $assistant;

    public $designation_id = 0;

    use \System\EcommercePageBrand\Model\EcommercePageBrandTrait;

    public function __construct($connection = null)
    {

        $this->model = new System\EcommercePageBrand\Model\EcommercePageBrand();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new System\EcommercePageBrand\Model\EcommercePageBrandView());
        $sql = "
        where ecommerce_page_brands.id = :id ";
        $data = array(
            ":id" => $id,
        );
        $result = $this->assistant->crud->retriever("ecommerce_page_brands",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }
    public function get_brand(){
        return $this->assistant->crud->object_vars_by_model(new \System\EcommercePageBrand\Model\EcommercePageBrandView(),$this);
    }

    public function get_brands(){
        $columns = $this->assistant->crud->columns_by_model(new \System\EcommercePageBrand\Model\EcommercePageBrandView());
        $sql = "
        where ecommerce_page_brands.active != :delete order by ecommerce_page_brands.priority";
        $data = array(
            ":delete" => 2,
        );
        return $this->assistant->crud->retriever("ecommerce_page_brands",$columns,$sql,$data,true);


    }

    public function brands_data(){
        $debugger = new Debugger();
        $debugger->data = $this->get_brands();
        $debugger->status = 1;

        return $debugger;
    }


    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'image' => 'array',
            'image.name' => 'required',
            'heading' => 'required',
        ];

        $rules = array_merge($rules,$update_rules);

        if (isset($_REQUEST['id'])){
            unset($rules['image.name']);
        }

        $validation = $validation_instance->validate($rules);
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){
        $this->description = $_REQUEST['description'] ?? $this->description;
        $this->heading = $_REQUEST['heading'] ?? $this->heading;
        $this->link = $_REQUEST['link'] ?? $this->link;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->active = 1;

        return true;
    }
    public function save_images(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        //upload profile image
        $upload_profile_image = $file_instance->image_uploader("image","brand ");
        if ($upload_profile_image->status){
            $upload_data = $upload_profile_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_profile_image);
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }


    public function is_heading_exist(){
        $sql = " where heading = :heading and active != :active ";

        $sql_data = array(
            ":heading" => $this->heading,
            ":active" => 2,
        );

        /// editable is true heading will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("ecommerce_page_brands","id",$sql,$sql_data);

    }

    public function create(){
        return $this->assistant->crud->creator("ecommerce_page_brands",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }
    public function update_priority($id,$priority){
        return $this->assistant->crud->modifier("ecommerce_page_brands","where id = :id",array(
            "updates" => array(
                "priority" => $priority
            ),
            "condition_data" => array(
                ":id" => $id
            )
        ));
    }


    public function add(){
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

            /// name duplicate  কিনা চেক করে নিতে হবে। // step 3
            if ($this->is_heading_exist()){
                $debugger_instance->add_message("Heading already exist");
            }

            $save_image = $this->save_images();
            if (!$save_image->status){
                $debugger_instance->merge_issues_from_other($save_image);
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save
                $this->create();
                $this->id = $this->assistant->crud->last_insert_id();

                $this->update_priority($this->id,$this->id);
                $debugger_instance->add_property('id',$this->id);


                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_brand();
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

    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে user_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// name duplicate  কিনা চেক করে নিতে হবে। // step 3
            if ($this->is_heading_exist()){
                $debugger_instance->add_message("Heading already exist");
            }

            $save_image = $this->save_images();
            if (!$save_image->status){
                $debugger_instance->merge_issues_from_other($save_image);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update vendor
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("ecommerce_page_brands",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                $debugger_instance->add_property('id',$this->id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_brand();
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

    public function branch_priority_update(){
        $debugger = new Debugger();
        try{
            $list_of_data = array();
            $ids = $_REQUEST['id'] ?? array();
            $priorities = $_REQUEST['priority'] ?? array();

            foreach ($ids as $index => $id){
                $list_of_data[] = array(
                    "priority" => $priorities[$index] ?? 0,
                    "id" => $id,
                );
            }
            new MysqlTransaction(function ($transaction) use($list_of_data){
                $this->assistant->crud->connection = $transaction->connection;
                foreach ($list_of_data as $item){
                    $this->update_priority($item['id'],$item['priority']);
                }

                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Priority updated");
        }
        return $debugger;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->modifier("ecommerce_page_brands","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));

                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }
}