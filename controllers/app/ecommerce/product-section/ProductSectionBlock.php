<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class ProductSectionBlock
{
    public $model;
    public $assistant;

    use \App\ProductSectionBlock\Model\ProductSectionBlockTrait;

    public $block_type_name = "";
    public $start_date = "";
    public $end_date = "";
    public $start_minute = "";
    public $end_minute = "";
    public function __construct($connection = null)
    {

        $this->model = new App\ProductSectionBlock\Model\ProductSectionBlock();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new \App\ProductSectionBlock\Model\ProductSectionBlockView());
        $sql = "
        where product_section_blocks.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("product_section_blocks",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }

        return true;

    }

    public function get_detail_product_section_block($id){
        $columns = $this->assistant->crud->columns_by_model(new \App\ProductSectionBlock\Model\ProductSectionBlockDetailView());
        $sql = "left join branch_items on branch_items.branch_item_id = product_section_blocks.description  
        left join items on items.item_id = branch_items.item_id 
        left join branches on branches.branch_id = branch_items.branch_id 
        left join product_sections on product_sections.id = product_section_blocks.section_id 
        
        
        where product_section_blocks.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("product_section_blocks",$columns,$sql,$data);
        if ($result){
                if ($result['start_time'] == "0000-00-00 00:00:00"){
                    $result['start_time'] = $this->assistant->time->current_time_stamp();
                    $result['end_time'] = $result['start_time'];
                }
            $result['block_type_name'] = (new StringAction())->readable_text($result['block_type']);
        }
        return $result;

    }

    public function get_product_section_block(){
        return $this->assistant->crud->object_vars_by_model(new \App\ProductSectionBlock\Model\ProductSectionBlockPropertyView(),$this);
    }


    public function get_product_section_blocks($product_section_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ProductSectionBlock\Model\ProductSectionBlockListView());
        $sql = "
        where product_section_blocks.section_id = :product_section_id and 
        product_section_blocks.active = :active 
        and (product_section_blocks.end_time = :empty_time or product_section_blocks.end_time > :current_time) 
        order by product_section_blocks.priority asc";
        $data = array(
            ":product_section_id" => $product_section_id,
            ":active" => 1,
            ":empty_time" => "0000-00-00 00:00:00",
            ":current_time" => $this->assistant->time->current_time_stamp()
        );
        $result = $this->assistant->crud->retriever("product_section_blocks",$columns,$sql,$data,true);

        $branch_item_ids = array();
        foreach ($result as $index => $item){
            if ($item['block_type'] == 'item'){
                $branch_item_ids[] = $item['description'];
            }
        }

        $branch_items = array();
        if ($branch_item_ids){
            $branch_items = (new BranchItem($this->assistant->crud->connection))->estimate_branch_items(array(
                "branch_item_ids" => $branch_item_ids,
                "shopping" => true
            ))->data;
        }

        $array_instance = new ArrayAction();

        foreach ($result as $index => $item){
            $result[$index]['start_time_text'] = $this->assistant->time->text_date_time("",$item['start_time']);
            $result[$index]['end_time_text'] = $this->assistant->time->text_date_time("",$item['end_time']);

            if ($item['block_type'] == "item"){
                $branch_item = $array_instance->query_in_array($branch_items,array(
                    "branch_item_id" => $item['description']
                ));
                $result[$index] = array_merge($item,$branch_item);
                if (!$branch_item){
                    unset($result[$index]);
                }
            }
        }

        return array_values($result);
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("product_section_blocks");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\ProductSectionBlock\Model\ProductSectionBlockDataTableView());

        $section_id = $requirement['section_id'] ?? 0;
        $sql = " left join branch_items on branch_items.branch_item_id = product_section_blocks.description 
        left join items on items.item_id = branch_items.item_id 
         where  product_section_blocks.active != :delete 
         ";

        $data = array(
            ":delete" => 2,
        );

        if ($section_id){
            $sql .= " and product_section_blocks.section_id = :section_id ";
            $data[':section_id'] = $section_id;
        }


        $sql .= " and $data_table->like_sql 
         $data_table->order_sql ";


        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $debugger->status = 1;
        return $debugger;

    }

    public function delete_areas($product_section_block_id){
        return $this->assistant->crud->modifier("product_section_blocks","where product_section_block_id = :product_section_block_id",array(
            "updates" => array(
                "active" => 2
            ),
            "condition_data" => array(
                ":product_section_block_id" => $product_section_block_id
            )
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("product_section_blocks",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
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
        return $this->assistant->crud->retriever("product_section_blocks","id",$sql,$sql_data);

    }

    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".$action."ed. #".$this->id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "product_section_blocks";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "product-section-block/".$this->id;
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

            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->creator("product_section_blocks",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->id = $this->assistant->crud->last_insert_id();

                // update priority
                $this->assistant->crud->modifier("product_section_blocks","where id = :id",array(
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

            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update productSection
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("product_section_blocks",$sql,array(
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
        $rules = [
//            'name' => 'required',
            'block_type' => 'required',
            'link' => 'required',
            'section_id' => 'required',
        ];
        $rules = array_merge($rules,$update_areas);
        if ($_REQUEST['block_type'] == 'item'){
            unset($rules['link']);
        }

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

    public function save_images(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        $default_image_switch = 1;
        if ($this->id){
            $default_image_switch = 0;
        }

        //upload logo image
        $upload_image = $file_instance->image_uploader("image","item image",$default_image_switch ? 'item' : '');
        if ($upload_image->status){
            $upload_data = $upload_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_image);
        }


        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }

    public function form_data_collection(){

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->start_minute = $_REQUEST['start_minute'] ?? $this->start_minute;
        $this->end_minute = $_REQUEST['end_minute'] ?? $this->end_minute;
        $this->block_type = $_REQUEST['block_type'] ?? $this->block_type;
        $this->section_id = $_REQUEST['section_id'] ?? $this->section_id;
        $this->link = $_REQUEST['link'] ?? $this->link;
        $this->button_text = $_REQUEST['button_text'] ?? $this->button_text;
        $this->additional = $_REQUEST['branch_id'] ?? $this->additional;
        $this->description = $_REQUEST['block_type'] == "item" ? $_REQUEST['branch_item_id'] : $_REQUEST['description'];
        $this->time = $this->assistant->time->current_time_stamp();
        $this->start_time = $this->start_date." ".$this->start_minute;
        $this->end_time = $this->end_date." ".$this->end_minute;


        if ($this->block_type != "flash_sale"){
            $this->start_time = "0000-00-00 00:00:00";
            $this->end_time = $this->start_time;
        }


        return true;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("product_section_blocks","where id = :id",array(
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