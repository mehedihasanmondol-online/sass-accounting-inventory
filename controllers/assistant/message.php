<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 3:00 PM
 */

class Message
{
    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);

    }

    function web_mail_sender($from_info, $to_info, $subject, $message){
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = 'digitcare.link'; // Your SMTP server
            $mail->SMTPAuth   = true;
            $mail->Username   = 'notice@digitcare.link'; // Your SMTP username
            $mail->Password   = 'liDdzNmx4M'; // Your SMTP password
            $mail->SMTPSecure = 'tls'; // Enable TLS encryption; `ssl` also accepted
            $mail->Port       = 587; // TCP port to connect to

            //Recipients
            $mail->setFrom($from_info['email'], $from_info['name']);
            $mail->addAddress($to_info['email'], $to_info['name']);

            //Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;

            $mail->send();
            echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }

    function mail_sender($from_info, $to_info, $subject, $message,$attachments=array()){
        $result = 0;
        try{
            if (!isset($from_info)){
                throw new Exception("From info not set");
            }
            else{
                if (!isset($from_info['email'])){
                    throw new Exception("From email not set");
                }
                if (!isset($from_info['name'])){
                    throw new Exception("From name not set");
                }
            }
            if (!isset($to_info)){
                throw new Exception("To info not set");
            }
            else{
                if (!isset($to_info['email'])){
                    throw new Exception("To email not set");
                }
            }
            if (!$message){
                throw new Exception("Message not set");
            }
            try{
                $response_code = $this->third_party_mail_sender($from_info,$to_info,$subject,$message,$attachments);

            }catch (Exception $exception){
                throw new Exception("Mail send failed of third party for ".$exception->getMessage());
            }

            if ($response_code == 200 or $response_code == 202){
                $result = 1;
            }
            else{
                $to = $to_info['email'];
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

                // More headers
                $from_email = $from_info['email'];
                $headers .= "From: <$from_email>" . "\r\n";

                $status = mail($to,$subject,$message,$headers);
                if ($status){
                    $result = 1;
                }
            }
        }catch (Exception $exception){
            throw new Exception("Mail not send for ".$exception->getMessage());
        }
        return $result;
    }
    function third_party_mail_sender($from_info, $to_info, $subject, $message,$attachments=array()){
        $email = new \SendGrid\Mail\Mail();
        $email->setFrom($from_info['email'], $from_info['name']);
        $email->setSubject($subject);
        $email->addTo($to_info['email'], $to_info['name']);
        $email->addContent(
            "text/html", $message
        );

        foreach ($attachments as $file){
            // Using pathinfo
            $pathInfo = pathinfo($file);
            $fileName = $pathInfo['basename'];

            // Create an attachment
            $attachment = new \SendGrid\Mail\Attachment();
            $attachment->setContent(base64_encode(file_get_contents($file)));
            $attachment->setType('application/pdf');
            $attachment->setFilename($fileName);
            $attachment->setDisposition('attachment');
            $email->addAttachment($attachment);

        }
        $sendgrid = new \SendGrid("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");
        try {
            $response = $sendgrid->send($email);
            return $response->statusCode();
        } catch (Exception $e) {
            throw new Exception("Send grid mail send fail for ". $e->getMessage());
        }
    }
    function sms_sender($sms,$numbers){
        $result = array(
            "insertedSmsIds" => 0000,
            "isError" => false,
            "message" => "Success",
            "errorCode" => 1,
        );
        $user_id = "page71";
        $password = "Page71123";
        if ((new Server())->is_online_host()){
            // Prepare POST query
            $postvars = array_merge(array(
                'userId' => $user_id,
                'password' => $password,
                'smsText' => $sms,
                'commaSeperatedReceiverNumbers' => $numbers,
            ));

            $postdata = http_build_query($postvars);

            // Send POST query via cURL
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, 'https://powersms.banglaphone.net.bd/httpapi/sendsms');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);

            $raw_response = curl_exec($curl);
            $server_response=json_decode($raw_response,true);
            if ($server_response){
                $result = array_merge($result,$server_response);
            }

        }
        return $result;

    }

    public function template_render($message,$template_params){
        $template_maker = new Mustache_Engine(array(
            'escape' => function($value) {
                return $value;
            }
        ));

        return $template_maker->render($message,$template_params);
    }

    public function send_message($sms,$numbers){
        $return_data = array(
            "insertedSmsIds" => 0000,
            "isError" => false,
            "message" => "Success",
            "sms_balance" => 1,
            "errorCode" => 1,
        );

        /// add message queue
        if (gettype($numbers) !== 'array'){
            $numbers = (new ArrayAction())->remove_empty_elements(explode(",",$numbers));
        }

        $message_queue_instance = new MessageQueue($this->assistant->crud->connection);
        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_sms_expiration_minute_property();


        foreach ($numbers as $number){
            $message_queue_instance->message = str_replace('&nbsp;', ' ', strip_tags($sms));
            $message_queue_instance->mobile = $number;
            $message_queue_instance->expire_time = $message_queue_instance->assistant->time->next_time(0,0,$settings->sms_expiration_minute,"Y-m-d H:i:s",$message_queue_instance->assistant->time->current_time_stamp());
            $message_queue_instance->create();

            if ($settings->sms_gateway){
                //// message send by sms api


                if ((new AppENV())->S_MODE){

                    $balance_info = (new WebSiteHandShack())->decrement_app_sms_balance(ceil(strlen($message_queue_instance->message) / 160));
                    $return_data['sms_balance'] = $balance_info['data']['sms_balance'];

                    if ($balance_info['status'] && $balance_info['data']['sms_balance'] > 0){
                        $message_queue_instance->id = $message_queue_instance->assistant->crud->last_insert_id();
                        $result = $this->sms_sender($message_queue_instance->message,$message_queue_instance->mobile);

                        if (!$result['isError']) {
                            $message_queue_instance->queue_delivered($message_queue_instance->id);
                        }
                    }
                }
                else{
                    $message_queue_instance->id = $message_queue_instance->assistant->crud->last_insert_id();
                    $result = $this->sms_sender($message_queue_instance->message,$message_queue_instance->mobile);
                    if (!$result['isError']) {
                        $message_queue_instance->queue_delivered($message_queue_instance->id);
                    }
                }
//
//                $message_queue_instance->id = $message_queue_instance->assistant->crud->last_insert_id();
//                $result = $this->sms_sender($message_queue_instance->message,$message_queue_instance->mobile);
//                if (!$result['isError']){
//                    $message_queue_instance->queue_delivered($message_queue_instance->id);
//
//                    if ((new AppENV())->S_MODE){
//                        $balance_info = (new WebSiteHandShack())->decrement_app_sms_balance(ceil(strlen($message_queue_instance->message) / 160));
//                        if ($balance_info['status']){
//                            $return_data['sms_balance'] = $balance_info['sms_balance'];
//                        }
//                    }
//                }


            }


        }

        return $return_data;

    }

    public function send_bulk_message($sms,$numbers,$data=array()){
        /// add message queue
        if (gettype($numbers) !== 'array'){
            $numbers = (new ArrayAction())->remove_empty_elements(explode(",",$numbers));
        }

        $message_queue_instance = new MessageQueue();
        $settings = new Setting($message_queue_instance->assistant->crud->connection);
        $settings->update_sms_expiration_minute_property();


        foreach ($numbers as $number){
            $message_queue_instance->message = str_replace('&nbsp;', ' ', strip_tags($sms));
            $message_queue_instance->mobile = $number;
            $message_queue_instance->expire_time = $message_queue_instance->assistant->time->next_time(0,0,$settings->sms_expiration_minute,"Y-m-d H:i:s",$message_queue_instance->assistant->time->current_time_stamp());
            $message_queue_instance->institute_id = $data['institute_id'] ?? '';
            $message_queue_instance->create();
            $message_queue_instance->id = $message_queue_instance->assistant->crud->last_insert_id();
            $message_queue_instance->queue_delivered($message_queue_instance->id);

        }

        return $this->sms_sender($message_queue_instance->message,join(",",$numbers));


    }

}