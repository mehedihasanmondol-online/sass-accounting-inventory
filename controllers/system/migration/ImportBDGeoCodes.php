<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/31/2021
 * Time: 7:46 PM
 */
use Rah\Danpu\Dump;
use Rah\Danpu\Import;

class ImportBDGeoCodes extends Connection
{
    public $assistant;

    public $file = "";

    public $tables = array();

    public function __construct($connection = null)
    {

        parent::__construct();
        $this->assistant = new CommonAssistant($this->connection);
        $this->tables = array("divisions","districts","upazilas","unions");
    }


    public function save_new_data(){
        $dump = new Dump;
        foreach ($this->tables as $table){

            $dump
                ->file(PROJECT_ROOT."controllers/packages/other/bangladesh-geocodes/".$table."/".$table.".sql")
                ->dsn("$this->db_engine:dbname=$this->name_of_db;host=$this->host_of_db")
                ->user($this->name_of_db_user)
                ->pass($this->password_of_user)
                ->tmp((new ServerManagement())->tmp_directory());

            new Import($dump);
        }

        $last_update_instance = new LastUpdate($this->assistant->crud->connection);
        $last_update_instance->update_properties("bd_geo_code","import");
        $last_update_instance->value = 1;
        $last_update_instance->assign();


    }
    function clear_database($ConnectionClassObject=null){
        $connection = $ConnectionClassObject ? $ConnectionClassObject : new Connection();

        /// clear if before tables found
        $tables = array();

        foreach (array_reverse($this->tables) as $table){
            $tables[] = "`".$table."`";
        }

        if ($tables){
            $drop_sql = "DROP TABLE IF EXISTS ".join(",",$tables).";";
            $connection->connection->exec($drop_sql);
        }

        return true;
    }
    public function import(){
        $debugger_instance = new Debugger();
        try{

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $this->clear_database($this);
                $this->save_new_data();

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message('import done');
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
}