<?php
    global $db_host,$db_name,$db_user_name,$db_password;
	$db_host = "localhost";
	$db_name = "heeshab";
	$db_user_name = "root";
	$db_password = "";

	class db{
	    protected $db_host = "localhost";
	    protected $db_name = "admin_digitcare";
	    protected $db_user_name = "admin_digitcare";
	    protected $db_password = "x34KxcGsTV";
	    protected $default_db = true;

	    public function __construct()
        {
            if (file_exists(PROJECT_ROOT.'.env')){

                $arr = M1\Env\Parser::parse(file_get_contents(PROJECT_ROOT.'.env'));

                if (($arr['S_MODE'] ?? false) and isset($_REQUEST['server_support'])){
                    return true;
                }

                if(isset($arr['DB_NAME'])){
                    $this->db_host = $arr['DB_HOST'] ?? '';
                    $this->db_name = $arr['DB_NAME'] ?? '';
                    $this->db_user_name = $arr['DB_USER_NAME'] ?? '';
                    $this->db_password = $arr['DB_USER_PASSWORD'] ?? '';
                    $this->default_db = false;
                }
                elseif(($arr['S_MODE'] ?? false)){// SASS mode

                    if (isset($_SESSION['domain_config'])){
                        $this->db_host = $_SESSION['domain_config']['mysql_host_name'];
                        $this->db_name = $_SESSION['domain_config']['db_name'];
                        $this->db_user_name = $_SESSION['domain_config']['db_user_name'];
                        $this->db_password = $_SESSION['domain_config']['db_password'];
                        $this->default_db = false;
                    }
                    else{
                        try{
                            (new WebSiteHandShack());/// session config saved in __construct method

                            $this->db_host = $_SESSION['domain_config']['mysql_host_name'] ?? '';
                            $this->db_name = $_SESSION['domain_config']['db_name'] ?? '';
                            $this->db_user_name = $_SESSION['domain_config']['db_user_name'] ?? '';
                            $this->db_password = $_SESSION['domain_config']['db_password'] ?? '';
                            $this->default_db = false;

                        }catch (Exception $exception){

                        }

                    }
                }

            }



            if ((new Client())->main_domain() == "shwapnoerp.com"){
                (new ExecutionPrintAssistant())->print_array(
                    array(
                        "db_host" => $this->db_host,
                        "db_name" => $this->db_name,
                        "db_user_name" => $this->db_user_name,
                        "db_password" => $this->db_password
                    )
                );
            }

        }
    }
    class latest_db_for_schema_update{
        public $db_host = "localhost";
        public $db_name = "admin_inventory_accounting_schema_updater";
        public $db_user_name = "admin_adm_ac_scm";
        public $db_password = "BwxP5A5nnx";
    }

    class online_test_db{
	    public $db_host = "localhost";
	    public $db_name = "admin_royal_group_test_db";
	    public $db_user_name = "admin_royal_tes";
	    public $db_password = "g9Zy4zgaIE";
    }


    class local_db{
	    public $db_host = "localhost";
	     public $db_name = "accounting_inventory";
//	    public $db_name = "shwapno_online";
	    public $db_user_name = "root";
	    public $db_password = "";
    }



    class local_latest_db_for_schema_update{
	    public $db_host = "localhost";
	    public $db_name = "digitcare_accounting_inventory_schema_updater";
	    public $db_user_name = "root";
	    public $db_password = "";
    }


    class format_db{
        public $db_host = "localhost";
        public $db_name = "admin_digitcare_format_helper";
        public $db_user_name = "admin_d_fmt_uper";
        public $db_password = "D9x3Ox99HL";
    }
    class local_format_db{
        public $db_host = "localhost";
        public $db_name = "heeshab_customer_format";
        public $db_user_name = "root";
        public $db_password = "";
    }

?>