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

    );

    public function __construct($connection = null)
    {

        $this->model = new System\CronReport\Model\CronReport();
        $this->assistant = new CommonAssistant($connection);
        $server_domain = $this->assistant->client->main_domain();

        $this->cron_types = array(
            array(
                "name" => 'Overdue reminder',
                "label" => 'invoice_overdue_reminder',
                "icon" => "<i class='material-icons'>add_alert</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/due-notification.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "wday" => "*",
                    "day" => "*",
                    "hour" => 1,
                    "minute" => 1
                )

            ),
            array(
                "name" => 'Adv. due reminder',
                "label" => 'customer_balance_due',
                "icon" => "<i class='material-icons'>add_alert</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/advance-due-notification.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "wday" => "*",
                    "day" => "*",
                    "hour" => 12,
                    "minute" => 1
                )

            ),
            array(
                "name" => 'Stock expire notification',
                "label" => 'stock_expire_notification',
                "icon" => "<i class='material-icons'>add_alert</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/stock-expire-notification.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "wday" => "*",
                    "day" => "*",
                    "hour" => 1,
                    "minute" => 1
                )

            ),


            array(
                "name" => 'Recurring',
                "label" => 'receipt_recurring',
                "icon" => "<i class='material-icons'>add_circle_outline</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/receipt-recurring.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "wday" => "*",
                    "day" => "*",
                    "hour" => 2,
                    "minute" => 1
                )

            ),

            array(
                "name" => 'Database backup',
                "label" => 'database_backup',
                "icon" => "<i class='material-icons'>backup</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/database-backup.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "wday" => "*",
                    "day" => "*",
                    "hour" => 3,
                    "minute" => 1
                )

            ),
            array(
                "name" => 'Calendar event maker',
                "label" => 'event_maker',
                "icon" => "<i class='material-icons'>add_alarm</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/event-maker.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "day" => "*",
                    "wday" => "*",
                    "hour" => 1,
                    "minute" => 1
                )

            ),
            array(
                "name" => 'Working hour report',
                "label" => 'working_hour_report',
                "icon" => "<i class='material-icons'>add_alarm</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/payroll-working-hour-report.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "day" => "*",
                    "wday" => "*",
                    "hour" => "3",
                    "minute" => 0
                )

            ),
            array(
                "name" => 'Duplicate absent fix',
                "label" => 'duplicate_absent_fix',
                "icon" => "<i class='material-icons'>add_alarm</i>",
                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cli-file/fix-files/payroll-duplicate-absent-remove.php domain='.$this->assistant->client->main_domain(),
                "time" => array(
                    "day" => "*",
                    "wday" => "*",
                    "hour" => "*",
                    "minute" => 0
                )

            ),



//
//            array(
//                "name" => 'Cron test',
//                "label" => 'test',
//                "icon" => "<i class='material-icons'>account_balance</i>",
//                "command" => 'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/test.php domain='.$this->assistant->client->main_domain(),
//                "time" => array(
//                    "day" => "*",
//                    "hour" => "*",
//                    "minute" => "*/5"
//                )
//
//            ),


        );
        //// convert hour to server timezone if hour and minute available
        foreach ($this->cron_types as $index => $cron_type){
            if ($cron_type['time']['hour'] !== '*' and $cron_type['time']['minute'] !== '*'){
                $cron_time = date("Y-m-d ").str_pad($cron_type['time']['hour'],2,0,STR_PAD_LEFT).":".str_pad($cron_type['time']['minute'],2,0,STR_PAD_LEFT).":00";
                $server_time = $this->assistant->time->time_convert_by_zone($cron_time);
                $this->cron_types[$index]['time']['hour'] = $this->assistant->time->text_date_time("G",$server_time);

            }
        }

    }

    public function create(){
        $result = $this->assistant->crud->creator("cron_reports",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
    }
    public function generate_shift_time_cron_type(){
        $server_domain = $this->assistant->client->main_domain();
        $shift_times = (new ShiftSetting($this->assistant->crud->connection))->shift_times_for_cron();

        foreach ($shift_times as $shift_time){
            $cron_type_label = "shift_time_".$shift_time['day_of_week']."_".$shift_time['out_to_scan_time'];
            $this->add_cron_type("Shift time - ".$shift_time['day_string']." - ".date("h:i A", strtotime($shift_time['out_to_scan_time'])),$cron_type_label,"<i class='material-icons'>access_time</i>",
                'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/shift-time-scheduler.php domain='.$this->assistant->client->main_domain().' shift_id='.$shift_time['shift_id'].' day_of_week='.$shift_time['day_of_week'],
                array(
                    "day" => "*",
                    "wday" => $shift_time['day_of_week'],
                    "hour" => date("H", strtotime($shift_time['out_to_scan_time'])),
                    "minute" => date("i", strtotime($shift_time['out_to_scan_time']))
                )
            );

        }




    }
    public function add_cron_type($name,$label,$icon,$command,$time){

        $cron_time = date("Y-m-d ").str_pad($time['hour'],2,0,STR_PAD_LEFT).":".str_pad($time['minute'],2,0,STR_PAD_LEFT).":00";
        $server_time = $this->assistant->time->time_convert_by_zone($cron_time);
        $time['hour'] = $this->assistant->time->text_date_time("G",$server_time);


        $this->cron_types[] = array(
            "name" => $name,
            "label" => $label,
            "icon" => $icon,
            "command" => $command,
            "time" => $time
        );

        return true;
    }
    public function update_cron($cron_type,$status){
        $array_instance = new ArrayAction();
        $cron_manager = new ServerManagement();
        $cron_info = $array_instance->query_in_array($this->cron_types,array(
            "label" => $cron_type
        ));

        if (!$cron_info){
            $this->generate_shift_time_cron_type();
            $cron_info = $array_instance->query_in_array($this->cron_types,array(
                "label" => $cron_type
            ));
        }
        if ($cron_info and (new Server())->is_online_host()){
            $cron_list = $cron_manager->cron_list();
            if ($array_instance->query_in_array($cron_list,array("CMD" => $cron_info['command']))){
                $cron_manager->cron_delete($cron_info['command']);
            }

            if ($status){
                $cron_manager->cron_add($cron_info['command'],array(
                    "hour" => $cron_info['time']['hour'],
                    "day" => $cron_info['time']['day'],
                    "minute" => $cron_info['time']['minute'],
                ));
            }


        }
        return true;
    }

    public function update_cron_status($cron_type,$status){
        $debugger_instance = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$cron_type,$status){
                $this->assistant->crud->connection = $transaction->connection;
                $this->update_cron($cron_type,$status);

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message('updated');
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

        $sql .= " order by cron_reports.status asc,cron_reports.active asc,cron_reports.time desc limit $skip,$limit ";
        $debugger->data = $this->assistant->crud->retriever("cron_reports",$columns,$sql,$data,true);
        $debugger->status = 1;
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time_string'] = $this->assistant->time->text_date_time("",$item['time']);
            $debugger->data[$index]['report'] = json_decode($item['report'],true) ;
        }

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", true ? 0 : 1);
        return $debugger;

    }

    public function cron_error_solve($report_id){
        $debugger = new Debugger();
        try{
            $update = $this->assistant->crud->modifier("cron_reports","where id = :id",array(
                "updates" => array(
                    "active" => 1,
                    "solutioner" => $this->assistant->client->logged_user_id(),
                ),
                "condition_data" => array(
                    ":id" => $report_id
                )
            ));

            if ($update){
                $profile_instance = new Profile($this->assistant->crud->connection);
                $profile_instance->update_properties($this->assistant->client->logged_user_id());
                $debugger->add_property('solutioner',$profile_instance->name);
                $debugger->add_message('Status updated');
                $debugger->status = 1;
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }

    public function cron_status($type){
        $debugger = new Debugger();
        try{
            $array_instance = new ArrayAction();
            $cron_info = $array_instance->query_in_array($this->cron_types,array(
                "label" => $type
            ));

            if (!$cron_info){
                $this->generate_shift_time_cron_type();
                $cron_info = $array_instance->query_in_array($this->cron_types,array(
                    "label" => $type
                ));
            }

            if ($cron_info){
                $cron_manager = new ServerManagement();
                $cron_list = $cron_manager->cron_list();
                $debugger->add_property('cron_list',$cron_list);
                if ($array_instance->query_in_array($cron_list,array("CMD" => $cron_info['command']))){
                    $debugger->data = 1;
                }
                else{
                    $debugger->data = 0;
                }
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;
    }
}