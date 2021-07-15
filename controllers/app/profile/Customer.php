<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/14/2021
 * Time: 5:31 PM
 */

class Customer extends Profile
{
    public $model;
    public $assistant;


    public $user_id = "";
    public $company_name = "";
    public $company_bangla_name= "";
    public $address =  "";
    public $address_in_english =  "";
    public $contact_person =  "";
    public $location =  "";
    public $second_contact =  "";
    public $active =  "";
    public $sale_person =  "";
    public $image =  "";
    public $time =  "";
    public $sale_person_id = "";
    public $location_id = "";
    public $generated_password = "";

    public function __construct($connection=null)
    {
        parent::__construct($connection);
        $this->model = new App\Vendor\Model\Vendor();
        $this->assistant = new CommonAssistant($connection);
        $this->type = "customer";
    }

    public function update_properties($user_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Vendor\Model\VendorView());
        $sql = "left join profiles on customers.user_id = profiles.user_id 
        left join admins as sale_person_profile on sale_person_profile.user_id = customers.sale_person 
        left join tags as location_tag on location_tag.id = vendors.location  
        where customers.user_id = :user_id ";
        $result = $this->assistant->crud->retriever("customers",$columns,$sql,array(
            ":user_id" => $user_id
        ));

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;
    }
    public function get_customer(){
        $properties = get_object_vars($this);
        unset($properties['model']);
        unset($properties['assistant']);
        unset($properties['password']);
        unset($properties['generated_password']);
        return $properties;
    }
    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("customers");
        try{
            $data_table->column_update("member_id","profiles.member_id");
            $data_table->column_update("sales_person_name","sale_person_profile.name");
            $data_table->column_update("area","location_tag.tag");
            $data_table->column_update("mobile","profiles.mobile");
            $data_table->column_update("name","customers.contact_person");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\Customer\Model\CustomerListDataTableView());

        $sql = " left join profiles on customers.user_id = profiles.user_id 
        left join admins as sale_person_profile on sale_person_profile.user_id = customers.sale_person 
        left join tags as location_tag on location_tag.id = customers.location  
         where  customers.active != :delete and $data_table->like_sql 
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



}