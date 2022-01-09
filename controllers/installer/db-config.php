<?php
    global $db_host,$db_name,$db_user_name,$db_password;
	$db_host = "localhost";
	$db_name = "heeshab";
	$db_user_name = "root";
	$db_password = "";

	class db{
	    protected $db_host = "localhost";
	    protected $db_name = "admin_inventory_accounting";
	    protected $db_user_name = "admin_invent_acc";
	    protected $db_password = "sIdWL46u9l";

	    public function __construct()
        {
            $dotenv = Dotenv\Dotenv::createImmutable(PROJECT_ROOT);
            $dotenv->load();
            if(isset($_ENV['DB_NAME'])){
                $this->db_host = $_ENV['DB_HOST'] ?? '';
                $this->db_name = $_ENV['DB_NAME'] ?? '';
                $this->db_user_name = $_ENV['DB_USER_NAME'] ?? '';
                $this->db_password = $_ENV['DB_USER_PASSWORD'] ?? '';
            }
        }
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
//	    public $db_name = "royal_group_online";
	    public $db_user_name = "root";
	    public $db_password = "";
    }
    class latest_db_for_schema_update{
	    public $db_host = "localhost";
	    public $db_name = "admin_inventory_accounting_schema_updater";
	    public $db_user_name = "admin_adm_ac_scm";
	    public $db_password = "BwxP5A5nnx";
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