<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2022
 * Time: 11:51 AM
 */

class AppENV
{
    public $DB_HOST = "";
    public $DB_NAME = "";
    public $DB_USER_NAME = "";
    public $DB_USER_PASSWORD = "";
    public $VESTA_HOST_NAME = "";
    public $VESTA_USER_NAME = "";
    public $VESTA_PASSWORD = "";
    public $S_MODE = false;
    public $EXTERNAL_STORAGE = 0;


    public $db_found = 0;


    public function __construct()
    {
        if (file_exists(PROJECT_ROOT.'.env')){
            $arr = M1\Env\Parser::parse(file_get_contents(PROJECT_ROOT.'.env'));

            foreach (get_object_vars($this) as $key => $value){
                $this->$key = $arr[$key] ?? $value;
            }

            if(isset($arr['DB_NAME'])){
                $this->db_found = 1;
            }


        }

    }

}