<?php

set_time_limit(0);

require_once(dirname(__FILE__) . '/../../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$assistant = new CommonAssistant($setting_instance->assistant->crud->connection);
$limit = 500;

$debugger = new Debugger();

$search_date = $assistant->time->next_time(-1,0,0,"Y-m-d",date("Y-m-d")." 00:00:00");
$current_time = $assistant->time->current_time_stamp();
$setting_instance = new Setting($assistant->crud->connection);

$setting_instance->update_payroll_message_template_property();
$setting_instance->update_property();
$send_message_instance = new SendCustomerMessageAndNotification($assistant->crud->connection);

$template_params_instance = new SystemNotificationTemplateParams();

$text_message_sender_instance = new TextMessageSender($assistant->crud->connection);
$template_key = "working_hour_report";

if (!$setting_instance->payroll_message_switches[$template_key]){
    $debugger->add_message("Working hour report switch off");
    $debugger->status = 1;
    return $debugger;
}

$message_instance = new Message($assistant->crud->connection);
$branches = (new Branch($assistant->crud->connection))->get_branches(array(
//    "type" => "outlet",
));


foreach ($branches->data as $branch){

    if (($branch['contact_email_1'] and $branch['contact_email_1_switch'] ) or ($branch['contact_email_2'] and $branch['contact_email_2_switch'] )){

        $_REQUEST['branch_id'] = $branch['branch_id'];
        $_REQUEST['template'] = 'details';
        $_REQUEST['start_date'] = $search_date;
        $_REQUEST['end_date'] = $search_date;
        $report_instance = new WorkingHourReport($assistant->crud->connection);
        $report = $report_instance->get_report("pdf");

        $from_info = array(
            "email" => "connection.mahadihasan@gmail.com",
            "name" => "Developer Mehedi hasan"
        );

        if ($report->status){






            if ($report->record_exist){
                $message = (new Mustache_Engine(array(
                    'escape' => function($value) {
                        return $value;
                    }
                )))->render($setting_instance->payroll_message_templates[$template_key],array(
                    "branch_name" => $branch['name'],
                    "preview_link" => "<p><a href='".$report->file_path."'><button>Preview</button></a> </p>",
                    "date" => $assistant->time->text_date_time("j M, Y",$search_date." 00:00:00")
                ));

                $subject = (new Mustache_Engine(array(
                    'escape' => function($value) {
                        return $value;
                    }
                )))->render($setting_instance->payroll_message_subjects[$template_key],array(
                    "branch_name" => $branch['name'],
                    "preview_link" => "<p><a href='".$report->file_path."'><button>Preview</button></a> </p>",
                    "date" => $assistant->time->text_date_time("j M, Y",$search_date." 00:00:00")
                ));


                try{



                    if ($branch['contact_email_1'] and $branch['contact_email_1_switch']){
                        $to_info = array(
                            "email" => $branch['contact_email_1'],
                            "name" => "Dear concern"
                        );

                        $send_mail = $message_instance->mail_sender($from_info,$to_info,$subject,$message,array($report->file_path));
                        if (!$send_mail){
                            $debugger->add_error("Working hour report mail send fail email 1");
                        }

                    }

                    if ($branch['contact_email_2'] and $branch['contact_email_2_switch']){
                        $to_info = array(
                            "email" => $branch['contact_email_2'],
                            "name" => "Dear concern"
                        );

                        $send_mail = $message_instance->mail_sender($from_info,$to_info,$subject,$message,array($report->file_path));
                        if (!$send_mail){
                            $debugger->add_error("Working hour report mail send fail email 1");
                        }

                    }



                }catch (Exception $exception){
                    $debugger->add_error( "Working hour report mail send fail for ".$exception->getMessage());
                }
            }

        }
        else if($setting_instance->payroll_message_switches['guide']){

            $message = (new Mustache_Engine(array(
                'escape' => function($value) {
                    return $value;
                }
            )))->render($setting_instance->payroll_message_templates['guide'],array(
                "branch_name" => $branch['name'],
                "date" => $assistant->time->text_date_time("j M, Y",$search_date." 00:00:00")
            ));

            $subject = (new Mustache_Engine(array(
                'escape' => function($value) {
                    return $value;
                }
            )))->render($setting_instance->payroll_message_subjects[$template_key],array(
                "branch_name" => $branch['name'],
                "preview_link" => "<p><a href='".$report->file_path."'><button>Preview</button></a> </p>",
                "date" => $assistant->time->text_date_time("j M, Y",$search_date." 00:00:00")
            ));



            try{


                if ($branch['contact_email_1'] and $branch['contact_email_1_switch']){
                    $to_info = array(
                        "email" => $branch['contact_email_1'],
                        "name" => "Dear concern"
                    );

                    $send_mail = $message_instance->mail_sender($from_info,$to_info,$subject,$message);
                    if (!$send_mail){
                        $debugger->add_error("Working hour report guideline mail send fail email 1");
                    }

                }

                if ($branch['contact_email_2'] and $branch['contact_email_2_switch']){
                    $to_info = array(
                        "email" => $branch['contact_email_2'],
                        "name" => "Dear concern"
                    );

                    $send_mail = $message_instance->mail_sender($from_info,$to_info,$subject,$message);
                    if (!$send_mail){
                        $debugger->add_error("Working hour report guideline mail send fail email 1");
                    }

                }



            }catch (Exception $exception){
                $debugger->add_error( "Working hour report guideline mail send fail for ".$exception->getMessage());
            }
        }
    }

}

$debugger->add_property('limit',$limit);
$debugger->add_property('current_date',$current_time);
$debugger->add_property('search_date',$search_date);
if (!$debugger->issue_found()){
    $debugger->status = 1;
}

$cron_report_instance = new CronReport($assistant->crud->connection);
$cron_report_instance->type = 'working_hour_report';
$cron_report_instance->status = $debugger->status;
$cron_report_instance->report = json_encode($debugger->conclusion());
$cron_report_instance->time = $current_time;
$cron_report_instance->short_message = $debugger->status ? 'Done' : 'Failed';
$cron_report_instance->active = $debugger->status ? 1 : 0;
$cron_report_instance->create();

if ($debugger->status){
    echo "Working hour report notify done";
}

?>
