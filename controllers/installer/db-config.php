<?php
    global $db_host,$db_name,$db_user_name,$db_password;
	$db_host = "localhost";
	$db_name = "heeshab";
	$db_user_name = "root";
	$db_password = "";

	class db{
	    protected $db_host = "localhost";
	    protected $db_name = "admin_inventory_accountingdfdfdf";
	    protected $db_user_name = "admin_invent_accdfdf";
	    protected $db_password = "sIdWL46u9l";

	    public function __construct()
        {
            if (file_exists(PROJECT_ROOT.'.env')){
                $arr = M1\Env\Parser::parse(file_get_contents(PROJECT_ROOT.'.env'));
                if(isset($arr['DB_NAME'])){
                    $this->db_host = $arr['DB_HOST'] ?? '';
                    $this->db_name = $arr['DB_NAME'] ?? '';
                    $this->db_user_name = $arr['DB_USER_NAME'] ?? '';
                    $this->db_password = $arr['DB_USER_PASSWORD'] ?? '';
                }
                else{
                    if ((new Server())->is_online_host()){
                        if (isset($_SESSION['domain_config'])){
                            $this->db_host = $_SESSION['mysql_host_name'];
                            $this->db_name = $_SESSION['db_name'];
                            $this->db_user_name = $_SESSION['db_user_name'];
                            $this->db_password = $_SESSION['db_password'];
                        }
                        else{
                            try{

                                // Send POST query via cURL
                                $curl = curl_init();
                                curl_setopt($curl, CURLOPT_URL, 'https://digit.care/api/system/CustomerDomainConfig.php?domain='.(new Client())->main_domain());
                                curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

                                $raw_response = curl_exec($curl);
                                $response = json_decode($raw_response,true);
                                $status = $response['status'] ?? 0;
                                if ($status){
                                    $_SESSION['domain_config'] = $response['data'];

                                    $this->db_host = $_SESSION['mysql_host_name'];
                                    $this->db_name = $_SESSION['db_name'];
                                    $this->db_user_name = $_SESSION['db_user_name'];
                                    $this->db_password = $_SESSION['db_password'];
                                }
                                else{
                                    die($raw_response);
                                }
                            }catch (Exception $exception){
                                die($exception->getMessage());
                            }

                        }
                    }

                }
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
//	    public $db_name = "online_emterp";
	    public $db_user_name = "root";
	    public $db_password = "";
    }

    class latest_db_for_schema_update{
	    public $db_host = "localhost";
	    public $db_name = "admin_inventory_accounting_schema_updater";
	    public $db_user_name = "admin_adm_ac_scm";
	    public $db_password = "BwxP5A5nnx";
    }

    class local_latest_db_for_schema_update{
	    public $db_host = "localhost";
	    public $db_name = "accounting_inventory";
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