<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/9/2022
 * Time: 2:06 PM
 */


class TextMessageSender extends SystemNotificationTemplateParams
{
    public $assistant;

    public $template = "";

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function send($mobile_number){
        $template_param_instance = new SystemNotificationTemplateParams();
        foreach ($template_param_instance->get_params() as $key => $value){
            $template_param_instance->$key = $this->$key;
        }
        $message_instance = new Message($this->assistant->crud->connection);
        if ($this->assistant->client->main_domain() == 'alhaj.digitcare.click'){
            $this->assistant->print_line($this->template);
        }
        $message = $message_instance->template_render($this->template,$template_param_instance->get_params());
        return $message_instance->send_message($message,$mobile_number);
    }

}