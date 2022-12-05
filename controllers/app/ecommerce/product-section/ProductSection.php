<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class ProductSection
{
    public $model;
    public $assistant;

    use \App\ProductSection\Model\ProductSectionTrait;

    public $blocks = array();
    public $layout_type_name = '';
    public function __construct($connection = null)
    {

        $this->model = new App\ProductSection\Model\ProductSection();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\ProductSection\Model\ProductSectionView());
        $sql = "
        where product_sections.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("product_sections",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }

        $block_instance = new ProductSectionBlock($this->assistant->crud->connection);
        $this->blocks = $block_instance->get_product_section_blocks($id);
        $this->layout_type_name = (new StringAction())->readable_text($this->layout_type);

        return true;

    }

    public function get_product_section(){
        return $this->assistant->crud->object_vars_by_model(new App\ProductSection\Model\ProductSectionPropertyView(),$this);
    }
   
    public function get_product_sections($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $search_keyword = $requirement['search_keyword'] ?? '';
        $valid_block_data = $requirement['valid_block_data'] ?? 0;
        $ids = $requirement['ids'] ?? '';
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }

        $ids = $array_instance->remove_empty_elements($ids);

        $columns = $this->assistant->crud->columns_by_model(new App\ProductSection\Model\ProductSectionListView());
        $sql = " where  product_sections.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($search_keyword){
            $sql .= " and (product_sections.name like :name) ";
            $data[':name'] = "%".$search_keyword."%";
        }

        if ($ids){
            $join_ids = $this->assistant->crud->sql_in_maker($ids);
            $sql .= " and product_sections.id in($join_ids) ";
        }

        if ($valid_block_data){
            $sql .= " order by priority asc ";
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("product_sections",$columns,$sql,$data,true);

        if ($valid_block_data){
            $block_instance = new ProductSectionBlock($this->assistant->crud->connection);
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['blocks'] = $block_instance->get_product_section_blocks($item['id']);
                $debugger->data[$index]['block_per_line_sm'] = round($item['block_per_line'] / 2);
                if ($array_instance->filter_in_array($debugger->data[$index]['blocks'],array("block_type" => "item"))){
                    $debugger->data[$index]['block_per_line_xs'] = round($item['block_per_line'] / 3);
                    if ($item['block_per_line'] > 1 and $debugger->data[$index]['block_per_line_xs'] < 2){
                        $debugger->data[$index]['block_per_line_xs'] = 2;
                    }

                    if ($debugger->data[$index]['block_per_line_xs'] > 2){
                        $debugger->data[$index]['block_per_line_xs'] = 2;
                    }
                }

            }


        }





        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $ids ? 0 : 1);
        return $debugger;

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("product_sections");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\ProductSection\Model\ProductSectionListView());

        $sql = " 
         where  product_sections.active != :delete and $data_table->like_sql 
         $data_table->order_sql
         ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $debugger->status = 1;
        return $debugger;

    }

    public function is_name_exist(){
        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );
        /// editable is true name will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("product_sections","id",$sql,$sql_data);

    }

    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".$action."ed. #".$this->id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "product_sections";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "product-section/".$this->id;
        $activity_instance->create();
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

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
//            $name_exist = $this->is_name_exist();
//            if ($name_exist){
//                $debugger_instance->add_message("Name already used");
//            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->creator("product_sections",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->id = $this->assistant->crud->last_insert_id();

                // update priority
                $this->assistant->crud->modifier("product_sections","where id = :id",array(
                    "updates" => array(
                        "priority" => $this->id
                    ),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                //save activity
                $this->save_activity("add");

                $debugger_instance->data['id'] = $this->id;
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

            // যেহেতু edit request তাই Form data এর মধ্যে id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
//            $name_exist = $this->is_name_exist();
//            if ($name_exist){
//                $debugger_instance->add_message("Name already used");
//            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update productSection
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("product_sections",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));
                //save activity
                $this->save_activity("edit");

                $debugger_instance->data['id'] = $this->id;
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

        return $debugger_instance;
    }



    public function form_data_validation($update_areas=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $areas = [
//            'name' => 'required',
            'layout_type' => 'required',
            'block_per_line' => 'required|positive_number|min_value:1|max_value:6',
            'small_device_width' => 'required|integer|min_value:1|max_value:10',
            'medium_device_width' => 'required|integer|min_value:1|max_value:10',
            'large_device_width' => 'required|integer|min_value:1|max_value:10',
        ];
        $areas = array_merge($areas,$update_areas);

        $validation = $validation_instance->validate($areas,array(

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

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->layout_type = $_REQUEST['layout_type'] ?? $this->layout_type;
        $this->block_per_line = $_REQUEST['block_per_line'] ?? $this->block_per_line;
        $this->small_device_width = $_REQUEST['small_device_width'] ?? $this->small_device_width;
        $this->medium_device_width = $_REQUEST['medium_device_width'] ?? $this->medium_device_width;
        $this->large_device_width = $_REQUEST['large_device_width'] ?? $this->large_device_width;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("product_sections","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));
                $this->save_activity("delete");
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