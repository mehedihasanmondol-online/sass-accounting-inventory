<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/9/2021
 * Time: 1:28 PM
 */

class CronReport
{
    public $model;
    public $assistant;

    use \System\CronReport\Model\CronReportTrait;

    public $cron_types = array(
        array(
            "name" => 'Ending balance',
            "label" => 'ending_balance_update',
            "icon" => "<i class='material-icons'>account_balance</i>",

        ),
    );

    public function __construct($connection = null)
    {

        $this->model = new System\CronReport\Model\CronReport();
        $this->assistant = new CommonAssistant($connection);

    }
    public function create(){
        $result = $this->assistant->crud->creator("cron_reports",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
    }

    public function get_cron_reports($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $type = $requirement['type'] ?? '';

        $columns = $this->assistant->crud->columns_by_model(new System\CronReport\Model\CronReportView());
        $sql = " where  cron_reports.type = :type ";
        $data = array(
            ":type" => $type,
        );

        if ($search_keyword){
            $sql .= " and (branches.name like :name) ";
            $data[':name'] = "%".$search_keyword."%";
        }

        $sql .= " order by cron_reports.active asc limit $skip,$limit ";
        $debugger->data = $this->assistant->crud->retriever("cron_reports",$columns,$sql,$data,true);
        $debugger->status = 1;
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time_string'] = $this->assistant->time->text_date_time("",$item['time']);
            $debugger->data[$index]['fail_case'] = !$item['status'] and $item['active'] ? 1 : 0 ;
            $debugger->data[$index]['report'] = json_decode($item['report'],true) ;
        }

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", true ? 0 : 1);
        return $debugger;

    }
}