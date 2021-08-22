<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:41 PM
 */
/** activity icon will based on id type name   **/
class Activity
{
    public $model;
    public $assistant;

    use \Record\Activity\Model\ActivityTrait;


    public function __construct($connection = null)
    {

        $this->model = new Record\Activity\Model\Activity();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("activities",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function get_icon($id_type){
        $icon_list = array(
            "system_designer" => "manage_accounts",
            "admin" =>"account_circle",
            "worker" =>"account_circle",
            "seller" =>"account_circle",
            "item" =>"info",
            "vendor" =>"perm_contact_calendar",
            "raw_item" =>"info",
            "batch" =>"info",
            "document" =>"info",
            "bank_cash" =>"info",
            "branch" =>"info",
            "customer" =>"people",
            "transport" =>"info",
            "special_item" =>"info",
            "branch_item" =>"info",
            "map_source" =>"info",
            "customer_vendor_item" =>"info",
            "recognition_slip" =>"info",
            "customer_controller" =>"info",
            "courier" =>"info",
            "drug" =>"info",
            "delivery_center" =>"info",
            "showroom" =>"info",
            "factory" =>"info",
            "warehouse" =>"info",
            "office" =>"info",
        );
        return $icon_list[$id_type] ?? 'info';
    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $affected_ids = $requirement['affected_ids'] ?? '';
        if (gettype($affected_ids) != 'array'){
            $affected_ids = explode(",",$affected_ids);
        }

        $columns = $this->assistant->crud->columns_by_model(new Record\Activity\Model\ActivityView());
        $sql = "left join profiles on profiles.user_id = activities.user_id 
        where activities.id > :initial ";
        $data = array(
            ":initial" => 0
        );

        if ($affected_ids){
            $join_affected_ids = $this->assistant->crud->sql_in_maker($affected_ids);
            $sql .= " and activities.affected_id in($join_affected_ids) ";
        }

        if ($limit){
            $sql .= " order by activities.time desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("activities",$columns,$sql,$data,true);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("d, F, Y H:i A",$item['time']);
            $debugger->data[$index]['icon'] = $this->get_icon($item['affected_id']);
        }

        $debugger->status = 1;
        return $debugger;

    }


}