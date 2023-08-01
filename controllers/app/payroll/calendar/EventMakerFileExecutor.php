<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 11/2/2022
 * Time: 1:02 PM
 */

class EventMakerFileExecutor
{

    public $push_pull_command = "";

    public function __construct()
    {
        $file_path = PROJECT_ROOT."controllers/cron/event-maker.php";
        if ((new Server())->is_localhost()){
            //it means when system running on development
            $this->push_pull_command = "php ".$file_path;
        }
        else{
            /// it means system running as production on linux server
            $this->push_pull_command = "php ".$file_path." > /dev/null &";
        }
    }

    public function execute(){
        exec($this->push_pull_command);
    }
}