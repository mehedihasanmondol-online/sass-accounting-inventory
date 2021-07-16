<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 11:10 AM
 */

class Item
{
    public $model;
    public $assistant;

    use \App\Item\Model\ItemTrait;

    public $category = "";
    public $brand = "";
    public $group = "";
    public $unit_name = "";

    public function __construct($connection = null)
    {
        $this->model = new App\Item\Model\Item();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($item_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemView());
        $sql = "
        left join tags as brand_tag on brand_tag.id = items.brand_id   
        left join tags as group_tag on group_tag.id = items.group_id   
        left join tags as category_tag on category_tag.id = items.category_id   
        where items.item_id = :item_id";
        $data = array(
            ":item_id" => $item_id,
        );

        $result = $this->assistant->crud->retriever("items",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_item(){
        $properties = get_object_vars($this);
        unset($properties['model']);
        unset($properties['assistant']);
        return $properties;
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


            $image_upload = $this->save_images();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $id_maker_instance = new IdMaker($this->assistant->crud->connection);
                $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);

                /// make item id
                $id_maker_instance->create('item',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->item_id = $id_maker_instance->generated_id;

                // make member id
                $member_id_maker_instance->create('item',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->member_id = $member_id_maker_instance->generated_id;


                //save branch
                $this->assistant->crud->creator("items",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $debugger_instance->data['member_id'] = $this->member_id;
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            });


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'item_name' => 'required',
            'bangla_item_name' => 'required',
            'vat_amount' => 'required|numeric|positive_number',
            'vat_type' => 'required',
            'selling_price' => 'required|numeric|min:1|positive_number',
            'item_unit' => 'required',
            'notification_amount' => 'numeric|positive_number',
            'purchase_price' => 'numeric|positive_number',
            'offer_price' => 'numeric|positive_number',
            'group_id' => 'required',
            'brand' => 'required',
            'model_number' => 'required',
        ];
        $rules = array_merge($rules,$update_rules);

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

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;

        $this->promotion_start_time = $_REQUEST['promotion_start_time'] ?? $this->promotion_start_time;
        $this->promotion_end_time = $_REQUEST['promotion_end_time'] ?? $this->promotion_end_time;
        $this->promotion_status = 0;
        $this->promotion_status = $_REQUEST['promotion_status'] ?? $this->promotion_status;
        $this->promotion_category = $_REQUEST['promotion_category'] ?? $this->promotion_category;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->category_id = $_REQUEST['category'] ?? $this->category_id;
        $this->group_id = $_REQUEST['group_id'] ?? $this->group_id;
        $this->brand_id = $_REQUEST['brand'] ?? $this->brand_id;
        $this->model_number = $_REQUEST['model_number'] ?? $this->model_number;
        $this->bangla_item_name = $_REQUEST['bangla_item_name'] ?? $this->bangla_item_name;
        $this->vat_amount = $_REQUEST['vat_amount'] ?? $this->vat_amount;
        $this->vat_type = $_REQUEST['vat_type'] ?? $this->vat_type;
        $this->selling_price = $_REQUEST['selling_price'] ?? $this->selling_price;
        $this->purchase_price = $_REQUEST['purchase_price'] ?? $this->purchase_price;
        $this->offer_price = $_REQUEST['offer_price'] ?? $this->offer_price;
        $this->unit_name = $_REQUEST['item_unit'] ?? $this->unit_name;
        $this->code = $_REQUEST['item_unit'] ?? $this->code;
        $this->barcode = $_REQUEST['barcode'] ?? $this->barcode;
        $this->notification_switch = 0;
        $this->notification_switch = $_REQUEST['notification_switch'] ?? $this->notification_switch;
        $this->notification_amount = $_REQUEST['notification_amount'] ?? $this->notification_amount;


        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }
    public function save_images(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        $default_image_switch = 1;
        if ($this->item_id){
            $default_image_switch = 0;
        }

        //upload logo image
        $upload_image = $file_instance->image_uploader("logo","item image",$default_image_switch ? 'item' : '');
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

}