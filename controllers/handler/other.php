<?php
    use MatthiasMullie\Minify;
    use Rah\Danpu\Dump;
    use Rah\Danpu\Export;
    use Ifsnop\Mysqldump as IMysqldump;

class other{
    public $common;
    public $assistant;
    public function __construct()
    {
        $this->common = new common();
        $this->assistant = new CommonAssistant($this->common->connection);

    }


    function install(){
        $db_host = $db_name = $db_user_name = $db_password = null;
        extract($_REQUEST);
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        if (isset($db_host) and isset($db_name) and isset($db_user_name) and isset($db_password)){

            if (empty($db_host)){
                $return_object['messages'][] = "Host name empty!";
            }
            if (empty($db_name)){
                $return_object['messages'][] = "Database name empty!";
            }
            if (empty($db_user_name)){
                $return_object['messages'][] = "Database user name empty!";
            }

        }
        else{
            $return_object['errors'][] = "Data not defined";
        }
        // Check any error for next execution
        if (count($return_object['errors']) or count($return_object['messages'])){
            return $return_object;
        }

        $config_file = "/controllers/installer/db-config.php";
        $new_data = "";
        $open_file = fopen($config_file,'r+');
        while (!feof($open_file)){
            $line = fgets($open_file);
            $explode = explode('=',$line);
            $variable = trim($explode[0]);
            if ($variable == '$db_host'){
                $new_data .= "\t".'$db_host = "'.$db_host.'";'."\n";
            }
            elseif($variable == '$db_name'){
                $new_data .= "\t".'$db_name = "'.$db_name.'";'."\n";
            }
            elseif($variable == '$db_user_name'){
                $new_data .= "\t".'$db_user_name = "'.$db_user_name.'";'."\n";
            }
            elseif($variable == '$db_password'){
                $new_data .= "\t".'$db_password = "'.$db_password.'";'."\n";
            }
            else{
                $new_data .= $line;
            }
        }
        $new_data .= "";
        file_put_contents($config_file,$new_data);
        $return_object['status'] = 1;
        return $return_object;
    }
    function compress(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );

        $css_source_list = array(
            PROJECT_ROOT."static/app/bower_components/uikit/css/uikit.almost-flat.min.css",
            PROJECT_ROOT."static/app/assets/css/main.css",
            PROJECT_ROOT."static/app/assets/css/themes/themes_combined.min.css",
            PROJECT_ROOT."static/app/assets/css/login_page.min.css",
            PROJECT_ROOT."static/app/assets/css/print.css",
            PROJECT_ROOT."static/app/assets/css/style.css",
        );
        $js_source_list = array(

            PROJECT_ROOT."static/app/assets/js/common.min.js",
            PROJECT_ROOT."static/app/assets/js/js_jquery.scrollTo-min.js",
            PROJECT_ROOT."static/app/assets/js/uikit_custom.js",
            PROJECT_ROOT."static/app/assets/js/altair_admin_common.js",
            PROJECT_ROOT."static/app/assets/js/custom/uikit_fileinput.min.js",
            PROJECT_ROOT."static/app/bower_components/jquery-ui/jquery-ui.min.js",

            PROJECT_ROOT.'static/app/assets/js/angular.min.js',
            PROJECT_ROOT.'static/app/assets/js/angular-route.min.js',
            PROJECT_ROOT.'static/app/assets/js/angular-sanitize.min.js',

            PROJECT_ROOT.'static/app/assets/js/functions.js',
            PROJECT_ROOT.'static/app/assets/js/custom.js',
            PROJECT_ROOT.'static/app/assets/js/plugins/JsStore-master/dist/jsstore.worker.min.js',
            PROJECT_ROOT.'static/app/assets/js/plugins/JsStore-master/dist/jsstore.min.js',

            PROJECT_ROOT.'static/app/assets/js/app.js',

        );
        // Css compress
        // Start with first css element
        $css_minifier = new Minify\CSS($css_source_list[0]);
        // delete first css element in css list
        unset($css_source_list[0]);
        foreach ($css_source_list as $item){
            $css_minifier->add($item);
        }
        $css_save_path = PROJECT_ROOT."static/app/assets/css/compress.min.css";
        $status = $css_minifier->minify($css_save_path);
        if ($status){
            $return_object['messages'][] = "Css compress done";
        }
        else{
            $return_object['errors'][] = "Css compress error";
        }

        // Js compress
        // Start with first js element
        $js_minifier = new Minify\JS($js_source_list[0]);
        // delete first js element in js list
        unset($js_source_list[0]);
        foreach ($js_source_list as $item){
            $js_minifier->add($item);
        }
        $js_save_path = PROJECT_ROOT."static/app/assets/js/compress.min.js";
        $status = $js_minifier->minify($js_save_path);
        if ($status){
            $return_object['messages'][] = "Js compress done";
        }
        else{
            $return_object['errors'][] = "Js compress error";
        }
        $return_object['status'] = 1;
        return $return_object;
    }
    function db_schema_for_offline(){
        $prepare = $this->connection->prepare("show tables");
        $prepare->execute();
        $tables = $prepare->fetchAll(PDO::FETCH_COLUMN);
        $table_schema = array();
        $i = 0;
        $required_tables = array(
            "bank_cashes","branches","controllers","customer_vendors","devices","documents","invoice_bills","branches",
            "invoice_bill_items","invoice_bill_transports","items","item_specifications","item_units","payment_requests",
            "last_updates","special_items","sub_domains","branch_items","transports","payments","invoice_bill_returns",
            "authorized_documents","tags","categories","map_sources"
        );
        foreach ($tables as $table){
            $exist = $this->common->index_number_in_list($required_tables,$table);
            if (strlen($exist)){
                //get table columns
                $prepare = $this->connection->prepare("SHOW COLUMNS FROM $table");
                $prepare->execute();
                $columns = $prepare->fetchAll(PDO::FETCH_ASSOC);
                $column_fields = array();
                if ($columns){
                    $column_fields[] = array(
                        "name" => "new_added",
                        "primaryKey" => false,
                        "autoIncrement" => false,
                        "dataType" => "number"
                    );
                    $column_fields[] = array(
                        "name" => "edited",
                        "primaryKey" => false,
                        "autoIncrement" => false,
                        "dataType" => "number"
                    );
                    $column_fields[] = array(
                        "name" => "deleted",
                        "primaryKey" => false,
                        "autoIncrement" => false,
                        "dataType" => "number"
                    );


                }
                foreach ($columns as $info){
                    $column_name = $info['Field'];
                    $column_type = $info['Type'];
                    $column_key = $info['Key'];
                    $column_extra = $info['Extra'];
                    $type = explode('(',$column_type);
                    $type_name = $type[0];
                    //check data type
                    $data_type = "";
                    if ($type_name == "int"){
                        $data_type = "number";
                    }
                    elseif($type_name == 'varchar'){
                        $data_type = "string";
                    }
                    elseif($type_name == 'double'){
                        $data_type = "number";
                    }

                    if($column_name == "document_row_id" or $column_name == "unit_id" or $column_name == "default_unit_id"  or
                        $column_name == "preview_unit_id" or
                        $column_name == "request_row_id" or $column_name == "parent_id" or $column_name == "category"){
                        $data_type = "number";
                    }


                    /// check auto increment
                    $auto_increment = false;
                    if ($column_extra == 'auto_increment'){
//                            $auto_increment = true;
                    }
                    // check primary key
                    $primary_key = false;
                    if ($column_key == "PRI"){
                        $primary_key = true;
                    }
                    $data = array(
                        "name" => $column_name,
                        "primaryKey" => $primary_key,
                        "autoIncrement" => $auto_increment,
                        "dataType" => $data_type
                    );
                    if ($auto_increment){
                        unset($data['dataType']);
                    }
                    $column_fields[] = $data;

                }
                $table_schema[] = array(
                    "name" => $table,
                    "columns" => $column_fields
                );
            }

        }

        $table_schema[] = array(
            "name" => "basic_requirements",
            "columns" => array(
                array(
                    "name" => "new_added",
                    "primaryKey" => false,
                    "autoIncrement" => false,
                    "dataType" => "number"
                ),
                array(
                    "name" => "edited",
                    "primaryKey" => false,
                    "autoIncrement" => false,
                    "dataType" => "number"
                ),
                array(
                    "name" => "deleted",
                    "primaryKey" => false,
                    "autoIncrement" => false,
                    "dataType" => "number"
                ),
                array(
                    "name" => "type",
                    "primaryKey" => false,
                    "autoIncrement" => false,
                    "dataType" => "string"
                ),
                array(
                    "name" => "value",
                    "primaryKey" => false,
                    "autoIncrement" => false,
                    "dataType" => "string"
                ),

                array(
                    "name" => "data",
                    "primaryKey" => false,
                    "autoIncrement" => false,
                    "dataType" => "object"
                ),
                array(
                    "name" => "list",
                    "primaryKey" => false,
                    "autoIncrement" => false,
                    "dataType" => "array"
                ),


            )
        );
        $filter_keys = array(
            "name" => "controllers"
        );
        $controllers_schema = $this->common->filter_in_array($table_schema,$filter_keys,false);
        if ($controllers_schema){
            $invoice_creator_schema = $controllers_schema;
            $invoice_creator_schema['name'] = "invoice_creators";
            $table_schema[] = $invoice_creator_schema;

            $authorizer_schema = $controllers_schema;
            $authorizer_schema['name'] = "invoice_authorizers";
            $table_schema[] = $authorizer_schema;
        }


        return $table_schema;
    }
    function sub_domain_db_format_backup(){
        $return_object = array(
            "status" => 1,
            "errors" => array(),
            "messages" => array()
        );
        $common = $this->common;
        $requirement = array(
            "latest_db" => array(
                "db_host" => "",
                "db_name" => "",
                "db_user_name" => "",
                "db_password" => "",
            ),
            "old_db" => array(
                "db_host" => "",
                "db_name" => "",
                "db_user_name" => "",
                "db_password" => "",
            ),
        );

        $main_connection = null;
        $backup_connection = null;

        // connection of customer database format
        try {
            $local_format_db_info = new local_format_db();
            $db_host = $local_format_db_info->db_host;
            $db_name = $local_format_db_info->db_name;
            $db_user_name = $local_format_db_info->db_user_name;
            $db_password = $local_format_db_info->db_password;
            if ($common->is_online_host()){
                $format_helper_db = new format_db();
                $db_host = $format_helper_db->db_host;
                $db_name = $format_helper_db->db_name;
                $db_user_name = $format_helper_db->db_user_name;
                $db_password = $format_helper_db->db_password;
            }
            $requirement['old_db']['db_host'] = $db_host;
            $requirement['old_db']['db_name'] = $db_name;
            $requirement['old_db']['db_user_name'] = $db_user_name;
            $requirement['old_db']['db_password'] = $db_password;
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user_name, $db_password);
            $backup_connection = $pdo;

        } catch (PDOException $e) {
            $return_object['errors'][] = "Sub domain format db connection error";
        }
        //connection of main domain database
        if ($common->is_main_domain()) {
            $common->connection = $common->main_domain_connection;
            $main_connection_info = array();
            try{
                $main_connection_info = $common->db_info();
            }catch (Exception $exception){
                $return_object['errors'][] = $exception->getMessage();
            }

            try {
                $db_host = $main_connection_info['db_host'];
                $db_name = $main_connection_info['db_name'];
                $db_user_name = $main_connection_info['db_user_name'];
                $db_password = $main_connection_info['db_password'];
                $requirement['latest_db']['db_host'] = $db_host;
                $requirement['latest_db']['db_name'] = $db_name;
                $requirement['latest_db']['db_user_name'] = $db_user_name;
                $requirement['latest_db']['db_password'] = $db_password;
                $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user_name, $db_password);
                $main_connection = $pdo;
            } catch (PDOException $e) {
                $return_object['errors'][] = "Main db connection error";
            }
        }
        else{
            $return_object['messages'][] = "Not allow from sub domain";
        }

        //// empty for all tables in format helper db
        $db_schema = $common->get_db_tables_schema($backup_connection);
        $truncate_tables = array();
        foreach ($db_schema as $table){
            $table_name = $table['table_name'];
            $truncate_tables[] = "TRUNCATE `".$table_name."`";
        }
        $truncate_sql = join(";",$truncate_tables);
        try{
            $backup_connection->exec($truncate_sql);
        }catch (Exception $exception){
            $return_object['errors'][] = $exception->getMessage();
        }

        if ($common->error_in_object($return_object)){
            return $return_object;
        }
        else{
            $update_customer_format = $common->db_schema_update($requirement);
            if ($update_customer_format['status']){
                $required_data_tables = [
                    "accounts_categories","accounts_maps","business_categories","mapping","map_sources","bank_cashes",
                    ];

                function insert_query_with_data($connection,$table_name){
                    $new_query = "";
                    $other = new other($connection);
                    $table_data = $other->db_table_data($connection,$table_name);
                    if ($table_data){
                        $columns_names = $other->common->column_names_by_table($connection,$table_name);
                        if (!$columns_names){
                            throw new Exception("Column names not found of $table_name");
                        }

                        $last_item = $table_data[count($table_data) - 1];
                        $auto_increment_id = $last_item['id'] + 1;
                        $new_query .= " INSERT INTO `$table_name` (";
                        $columns_for_join  = array();
                        foreach ($columns_names as $column_name){
                            $columns_for_join[] = "`$column_name`";
                        }
                        $new_query .= join(",",$columns_for_join);
                        $new_query .= ") VALUES \n ";
                        $table_data_list = array();
                        foreach ($table_data as $tag_info){
                            $data_string = "(";
                            $data_for_join = array();
                            foreach ($columns_names as $column_name){
                                $column_data = addslashes($tag_info[$column_name]);
                                $data_for_join[] = "'$column_data'";
                            }
                            $data_string .= join(",",$data_for_join);
                            $data_string .= ")";
                            $table_data_list[] = $data_string;
                        }
                        $join_table_data = join(",\n",$table_data_list).";\n";
                        $new_query .= $join_table_data;
                        $new_query .= "ALTER TABLE `$table_name` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=$auto_increment_id;\n";

                    }
                    return $new_query;

                }

                $query = "";

                foreach ($required_data_tables as $table_name){
                    try{
                        $query .= insert_query_with_data($main_connection,$table_name);
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }

                /// update tables
                $backup_connection->exec("START TRANSACTION; ".$query." COMMIT;");

                /// generate format backup

                try {
                    /// get last updates table data only bank cashes of main db
                    $bank_cashes_last_updates = $common->retriever("last_updates","*","where type = :type",array(
                        ":type" => "bank_cash"
                    ),true);
                    $columns = "type,type_option,value,user_row_id,device,time,source";
                    $values = ":type,:type_option,:value,:user_row_id,:device,:time,:source";
                    $save_data = array();
                    foreach ($bank_cashes_last_updates as $last_update){
                        $save_data[] = array(
                            ":type" => $last_update['type'],
                            ":type_option" => $last_update['type_option'],
                            ":value" => $last_update['value'],
                            ":user_row_id" => $last_update['user_row_id'],
                            ":device" => $last_update['device'],
                            ":time" => $last_update['time'],
                            ":source" => $last_update['source'],
                        );
                    }
                    $save_bank_cash_last_updates = $common->creator("last_updates",$columns,$values,$save_data,true,$backup_connection);
                    if (!$save_bank_cash_last_updates){
                        $return_object['errors'][] = "Bank cash last updates not assign";
                        return $return_object;
                    }
                    $db_engine = "mysql";
                    $db_name = $requirement['old_db']['db_name'];
                    $db_host = $requirement['old_db']['db_host'];
                    $db_user_name = $requirement['old_db']['db_user_name'];
                    $db_password = $requirement['old_db']['db_password'];
                    $dump = new IMysqldump\Mysqldump("$db_engine:host=$db_host;dbname=$db_name", $db_user_name, $db_password);
                    $backup_url = project_root.'initializer/customer-db/blank_heeshab_db.sql';
                    if (!$common->file_deleter($backup_url)){
                        $return_object['errors'][] = "Before file not deleted";
                    }
                    $dump->start($backup_url);
                } catch (\Exception $e) {
                    $return_object['errors'][] = 'Backup generate failed with message: ' . $e->getMessage();
                }


            }
            else{
                $return_object['messages'] = array_merge($return_object['messages'],$update_customer_format['messages']);
                $return_object['errors'] = array_merge($return_object['errors'],$update_customer_format['errors']);
            }
        }
        if (!$common->error_in_object($return_object)){
            $return_object['status'] = 1;
            $return_object['messages'][] = "Backup done";
        }


        return $return_object;

    }
    function main_database_backup(){
        $debugger = new Debugger();

        if ($this->assistant->client->is_main_domain()){

            /// generate format backup
            try {
                $main_domain = $this->assistant->client->main_domain();

                $db_info = (new Connection($this->assistant->crud->connection))->db_info();
                $db_engine = "mysql";
                $db_name = $db_info['db_name'];
                $db_host = $db_info['db_host'];
                $db_user_name = $db_info['db_user_name'];
                $db_password = $db_info['db_password'];
                $dump = new IMysqldump\Mysqldump("$db_engine:host=$db_host;dbname=$db_name", $db_user_name, $db_password);

                $backup_url = PROJECT_ROOT.'initializer/'.$main_domain;
                if ((new Server())->is_online_host()){
                    $backup_url .= '-production.sql';
                }
                else{
                    $backup_url .= '-development.sql';
                }

                if (!(new FileAction())->file_deleter($backup_url)){
                    $return_object['errors'][] = "Before file not deleted";
                }

                $dump->start($backup_url);

            } catch (Exception $e) {
                $return_object['errors'][] = 'Backup generate failed with message: ' . $e->getMessage();
            }

        }
        else{
            $return_object['messages'][] = "Only allow from main domain";
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Database backup done");
        }
        return $debugger->conclusion();
    }
    function accounts_requirement_backup(){
        return (new ExportAccountsRequirement())->export()->conclusion();
    }
    function system_normal_reset(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        $common = new common();

        $db_schema = $common->get_db_tables_schema($common->connection);
        $truncate_tables = array();
        $exclude_tables = array("accounts_default_map","accounts_heads","accounts_head_map","accounts_mask","accounts_report_templates",
            "business_categories","document_elements_in_accounts","primary_accounts","secondary_accounts",
            "last_updates","profiles","settings","system_designers",
        );
        foreach ($db_schema as $table){
            $table_name = $table['table_name'];
            if (!strlen($common->index_number_in_list($exclude_tables,$table_name))){
                $truncate_tables[] = "TRUNCATE `".$table_name."`";
            }
        }
        $truncate_sql = join(";",$truncate_tables);
        try{
            $common->connection->exec($truncate_sql);
            //// back cashes balance empty
            $bank_balance_empty = $common->modifier("bank_cashes","balance = :balance",array(
                ":balance" => 0
            ));
            if (!$bank_balance_empty){
                $return_object['errors'][] = "Bank balance not update";
            }



            /// delete tags without designation,blood group
            $exclude_tag_types = array("designation","blood_group");
            $join_exclude_tags = $common->sql_in_maker($exclude_tag_types);
            try{
                $delete = $common->deleter("tags","where type not in($join_exclude_tags)",array());
                if (!$delete){
                    $return_object['errors'][] = "Tags data not delete";
                }
            }catch (Exception $exception){

            }

            /// delete last updates
            $include_types = array("invoice_user_wise_item","bill_user_wise_item");
            $join_include_types = $common->sql_in_maker($include_types);
            try{
                $delete = $common->deleter("last_updates","where type in($join_include_types)",array());
                if (!$delete){
                    $return_object['errors'][] = "Last update data not delete";
                }
            }catch (Exception $exception){

            }

            /// delete controllers without system designer and devices
            try{
                $delete = $common->deleter("profiles","where type != :type",array(
                    ":type" => "system_designer"
                ));
                if (!$delete){
                    $return_object['errors'][] = "profiles data not delete";
                }

            }catch (Exception $exception){

            }

            /// delete settings
            try{
                $delete = $common->deleter("settings","where (type not like :type) or (type like :also_type and source != :empty) ",array(
                    ":type" => "software_%",
                    ":also_type" => "software_%",
                    ":empty" => "",
                ));
                if (!$delete){
                    $return_object['errors'][] = "settings data not delete";
                }

            }catch (Exception $exception){

            }


        }catch (Exception $exception){
            $return_object['errors'][] = $exception->getMessage();
        }

        if (!$common->error_in_object($return_object)){
            $return_object['status'] = 1;
            $return_object['messages'][] = "Done";
        }
        return $return_object;
    }
    function clear_chart_of_accounts(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        $common = $this->common;
        $truncate_tables = array();
        $clear_tables = array("accounts_default_map","accounts_heads","accounts_head_map","accounts_mask","accounts_report_templates",
            "business_categories","document_elements_in_accounts","primary_accounts","secondary_accounts",

        );
        foreach ($clear_tables as $table_name){
            $truncate_tables[] = "TRUNCATE `".$table_name."`";
        }
        $truncate_sql = join(";",$truncate_tables);

        try{

            $common->connection->exec($truncate_sql);

        }catch (Exception $exception){
            $return_object['errors'][] = $exception->getMessage();
        }

        if (!$common->error_in_object($return_object)){
            $return_object['status'] = 1;
            $return_object['messages'][] = "Done";
        }
        return $return_object;
    }

    function device_reset($user_id){
        $debugger = new Debugger();
        (new Device())->reset_devices($user_id);
        $debugger->status = 1;
        $debugger->add_message('reset done');
        return $debugger->conclusion();
    }
    function generated_systemd_file(){
        return (new GenerateSystemdFiles())->generate()->conclusion();
    }

    function remove_default_map($map_id){
        return (new AccountsDefaultMap())->remove_default_map($map_id)->conclusion();
    }
    function remove_map($map_id){
        return (new AccountHeadMap())->remove_map($map_id)->conclusion();
    }


    function document_type_options(){
        $debugger = new Debugger();
        $debugger->status = 1;
        $debugger->data = (new DocumentType())->get_type_options();
        return $debugger->conclusion();
    }
    function items_opening_balance_importer(){
        return (new OpeningBalanceSheetMaker())->make_sheet()->conclusion();
    }
    function send_activation_request(){
        return (new AppActivation())->send_activation_request()->conclusion();
    }
    function confirm_activation_key(){
        return (new AppActivation())->confirm_activation_key()->conclusion();
    }
    function accounts_recalculation(){
        return (new AccountsRecalculation())->execute()->conclusion();
    }




    function document_types(){
        $debugger = new Debugger();
        $debugger->status = 1;
        $debugger->data = (new DocumentType())->document_types;
        return $debugger->conclusion();
    }

    function clear_documents_and_stock(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        $common = $this->common;
        $truncate_tables = array();
        $clear_tables = array("accounts","accounts_ending_balances","accounts_last_updates","activities",
            "bill_damage_outs","bill_damage_out_items","bill_purchases","bill_purchase_items","bill_purchase_returns","bill_purchase_return_items","bill_transfers","bill_transfer_items",
            "bill_draft_purchases","bill_draft_purchase_items",
            "branch_item_increments","doctor_sale_records","checked_documents","documents","document_base_stocks","document_coordinators","document_element_transactions","document_helpers",

            "invoice_delivery_challans","invoice_delivery_challan_items","invoice_delivery_changes","invoice_delivery_change_in_items","invoice_delivery_change_out_items",
            "invoice_draft_sales","invoice_draft_sale_items","invoice_sales","invoice_sale_items","invoice_sale_returns","invoice_sale_return_items","invoice_undelivered_cancel_items","invoice_undelivered_cancel_records",

            "manufacture_pipeline_to_finish_goods","manufacture_pipeline_to_finish_goods_items","manufacture_pipeline_to_finish_goods_material_items","manufacture_raw_to_finish_goods","manufacture_raw_to_finish_goods_items",
            "manufacture_raw_to_finish_goods_material_items","manufacture_raw_to_pipelines","manufacture_raw_to_pipeline_items","manufacture_raw_to_pipeline_material_items",

            "manufacture_refurbished_to_finish_goods","manufacture_refurbished_to_finish_goods_items","manufacture_refurbished_to_finish_goods_material_items",

            "payments","receipts","receipts_contra","receipt_items","requisitions","requisition_drafts","requisition_draft_items","requisition_items","services","service_items",
            "sms_recharges","sms_reports","transfer_earnings","user_sales_records"
        );
        foreach ($clear_tables as $table_name){
            $truncate_tables[] = "TRUNCATE `".$table_name."`";
        }
        $truncate_sql = join(";",$truncate_tables);

        try{

            $common->connection->exec($truncate_sql);
            //// back cashes balance empty
            $bank_balance_empty = $common->modifier("branch_items","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0,
            ));
            $bank_balance_empty = $common->modifier("branch_item_sizes","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0
            ));
            $bank_balance_empty = $common->modifier("branch_item_inventory_types","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0,
            ));
            $bank_balance_empty = $common->modifier("combined_additional_stocks","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0,
            ));

            $bank_balance_empty = $common->modifier("customers","balance = :balance",array(
                ":balance" => 0
            ));
            $bank_balance_empty = $common->modifier("vendors","balance = :balance",array(
                ":balance" => 0
            ));



            if (!$bank_balance_empty){
                $return_object['errors'][] = "Branch items not update";
            }
        }catch (Exception $exception){
            $return_object['errors'][] = $exception->getMessage();
        }

        if (!$common->error_in_object($return_object)){
            $return_object['status'] = 1;
            $return_object['messages'][] = "Done";
        }
        return $return_object;
    }
    function stock_fix_by_generated_data(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        $common = $this->common;
        set_time_limit(0);

        try{
            $common->connection->exec("TRUNCATE `accounts_ending_balances`; TRUNCATE `analytics_last_updates`");

            //// back cashes balance empty
            $limit = 1000;
            while(true){
                $get_new_endings = $common->retriever("generated_accounts_ending_balances","*","limit $limit",array(),true);
                if (!$get_new_endings){
                    break;
                }

                if ($get_new_endings){
                    $total_rows = count($get_new_endings);
                    $first_id = $get_new_endings[0]['id'];
                    $last_id = $get_new_endings[$total_rows - 1]['id'];

                    foreach ($get_new_endings as $index => $item){
                        unset($get_new_endings[$index]['id']);
                    }

                    $columns = "source_id,account_id,amount,time,branch_id,method,document_source_wise_total,total_debit,total_credit";
                    $values = ":source_id,:account_id,:amount,:time,:branch_id,:method,:document_source_wise_total,:total_debit,:total_credit";
                    $save = $common->creator("accounts_ending_balances",$columns,$values,$get_new_endings,true);
                    $delete = $common->deleter("generated_accounts_ending_balances","where id between :start_id and :end_id",array(
                        ":start_id" => $first_id,
                        ":end_id" => $last_id,
                    ));
                }
            }

            while(true){
                $get_new_stocks = $common->retriever("generated_stocks","*","limit $limit",array(),true);
                if (!$get_new_stocks){
                    break;
                }

                if ($get_new_stocks){
                    $total_rows = count($get_new_stocks);
                    $first_id = $get_new_stocks[0]['id'];
                    $last_id = $get_new_stocks[$total_rows - 1]['id'];

                    foreach ($get_new_stocks as $index => $item){
                        unset($get_new_stocks[$index]['id']);
                    }

                    $sql = "stock = :amount where branch_id = :branch_id and branch_item_id = :branch_item_id ";
                    $save = $common->modifier("branch_items",$sql,$get_new_stocks,true);
                    $delete = $common->deleter("generated_stocks","where id between :start_id and :end_id",array(
                        ":start_id" => $first_id,
                        ":end_id" => $last_id,
                    ));
                }

            }

        }catch (Exception $exception){
            $return_object['errors'][] = $exception->getMessage();
        }

        if (!$common->error_in_object($return_object)){
            $return_object['status'] = 1;
            $return_object['messages'][] = "Stock migration done";
        }

        return $return_object;
    }

    function db_table_data($connection,$table_name){
        $sql = "";
        $sql_data = array(
        );
        $columns = "*";
        $prepare = $connection->prepare("select * from $table_name");
        $prepare->execute();
        $finds = $prepare->fetchAll(PDO::FETCH_ASSOC);
        return $finds;
    }

    function sub_domain_database_update($customer_id=""){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        $common = $this->common;
        if ($common->is_main_domain()){
            $common->connection = $common->main_domain_connection;
            // get all companies data
            $companies_sql = "inner join sub_domains on sub_domains.customer_id = customer_vendors.user_id 
             where customer_vendors.active != :delete";
            $companies_sql_data = array(
                ":delete" => 2
            );
            if ($customer_id){
                $companies_sql .= " and customer_vendors.user_id = :customer_id";
                $companies_sql_data[':customer_id'] = $customer_id;
            }
            $companies_columns = "sub_domains.*";
            $companies = $common->retriever("customer_vendors",$companies_columns,$companies_sql,$companies_sql_data,true);

            // update companies database update status as (not update / 0)
            $update_sql = "database_update = :update where active != :delete";
            $update_sql_data = array(
                ":delete" => 2,
                ":update" => 0,
            );
            if ($customer_id){
                $update_sql .= " and user_id = :user_id";
                $update_sql_data[':user_id'] = $customer_id;
            }
            try{
                $update = $common->modifier("customer_vendors",$update_sql,$update_sql_data);
                if (!$update){
                    $return_object['errors'][] = "Database update status failed";
                }
            }catch (Exception $exception){
                $return_object['errors'][] = $exception->getMessage();
            }
            if (!$common->error_in_object($return_object)){
                $main_db_info = array();
                try{
                    $main_db_info = $common->db_info();
                }catch (Exception $exception){
                    $return_object['errors'][] = $exception->getMessage();
                }

                $updates_entries = array();
                $time = $common->custom_time();
                $total_error = 0;
                foreach ($companies as $company){
                    $requirement = array(
                        "latest_db" => array(
                            "db_host" => $main_db_info['db_host'],
                            "db_name" => $main_db_info['db_name'],
                            "db_user_name" => $main_db_info['db_user_name'],
                            "db_password" => $main_db_info['db_password'],
                        ),
                        "old_db" => array(
                            "db_host" => $company['db_host'],
                            "db_name" => $company['db_name'],
                            "db_user_name" => $company['db_user_name'],
                            "db_password" => $company['db_password'],
                        ),
                    );
                    $update_db = $common->db_schema_update($requirement);
                    $return_object['errors'] = $update_db['errors'];
                    $return_object['messages'] = $update_db['messages'];
                    if ($common->error_in_object($return_object)){
                        $messages = array_merge($return_object['errors'],$return_object['messages']);
                        $message = join(".\n",$messages);
                        $updates_entries[] = array(
                            ":database_update_time" => $time,
                            ":database_update" => 0,
                            ":database_update_message" => $message,
                            ":user_id" => $company['customer_id'],
                        );
                        $total_error++;
                    }
                    else{
                        $updates_entries[] = array(
                            ":database_update_time" => $time,
                            ":database_update" => 1,
                            ":database_update_message" => "Up to date",
                            ":user_id" => $company['customer_id'],
                        );
                    }
                }

                // update status
                if ($updates_entries){
                    try{
                        $update_sql = "database_update = :database_update,database_update_time=:database_update_time,
                        database_update_message=:database_update_message where user_id = :user_id";
                        $update_status = $common->modifier("customer_vendors",$update_sql,$updates_entries,true);
                        if (!$update_status){
                            $return_object['errors'][] = "Update status not change";
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }

                if (!$customer_id){
                    // send notification
                    $columns = "type,user_id,sender_id,short_message,message,read_status,branch_id,active,time";
                    $values = ":type,:user_id,:sender_id,:short_message,:message,:read_status,:branch_id,:active,:time";
                    $sql_data = array(
                        ":type" => "database_update",
                        ":user_id" => "",
                        ":sender_id" => "system",
                        ":short_message" => "Error found ($total_error)",
                        ":message" => "Total ($total_error) error found in companies database update",
                        ":read_status" => 0,
                        ":branch_id" => "",
                        ":active" => 1,
                        ":time" => $time
                    );
                    if (!$total_error){
                        $sql_data[':short_message'] = "Database update done";
                        $sql_data[':message'] = "Up to date";
                    }
                    try{
                        $send_notification = $common->creator("notifications",$columns,$values,$sql_data);
                        if (!$send_notification){
                            $return_object['errors'][] = "Error notification not send";
                        }
                        else{
                            $update_message = "<span class='uk-text-bold'>Last update info:</span><br>";
                            $update_message .= $sql_data[':message'];
                            $update_message .= "<br>At : ".$sql_data[':time'];
                            $return_object['update_info'] = $update_message;
                        }
                    }catch (Exception $exception){
                        $return_object['errors'][] = $exception->getMessage();
                    }
                }

            }

        }
        else{
            $return_object['errors'][] = "This option is only for main domain.";
        }
        if (!$common->error_in_object($return_object)){
            $return_object['status'] = 1;
            $return_object['messages'][] = "Done";
        }
        return $return_object;

    }
    function main_domain_database_update(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        $common = $this->common;
        if (true){
            $common->connection = $common->main_domain_connection;
            $main_db_info = array();
            try{
                $main_db_info = $common->db_info();
            }catch (Exception $exception){
                $return_object['errors'][] = $exception->getMessage();
            }

            if ($common->is_online_host()){
                $schema_update_db_info = new latest_db_for_schema_update();
            }
            else{
                $schema_update_db_info = new local_latest_db_for_schema_update();
            }


            $requirement = array(
                "old_db" => array(
                    "db_host" => $main_db_info['db_host'],
                    "db_name" => $main_db_info['db_name'],
                    "db_user_name" => $main_db_info['db_user_name'],
                    "db_password" => $main_db_info['db_password'],
                ),
                "latest_db" => array(
                    "db_host" => $schema_update_db_info->db_host,
                    "db_name" => $schema_update_db_info->db_name,
                    "db_user_name" => $schema_update_db_info->db_user_name,
                    "db_password" => $schema_update_db_info->db_password,
                ),
            );



            try {

                $db_host = $requirement['latest_db']['db_host'];
                $db_name = $requirement['latest_db']['db_name'];
                $db_user_name = $requirement['latest_db']['db_user_name'];;
                $db_password = $requirement['latest_db']['db_password'];;
                $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user_name, $db_password);

            } catch (PDOException $e) {
                $return_object['errors'][] = "Online localhost database connection error";
                $return_object['messages'][] = "Upload localhost database";
            }
            $update_db = $common->db_schema_update($requirement);
            $return_object['messages'] = array_merge($update_db['messages'],$return_object['messages']);
            $return_object['errors'] = array_merge($update_db['errors'],$return_object['errors']);

        }
        else{
            $return_object['errors'][] = "This option is only for main domain.";
        }
        if (!$common->error_in_object($return_object)){
            $return_object['status'] = 1;
            $return_object['messages'][] = "Done";
        }
        return $return_object;

    }

    function logout(){

        $return_object = array(
            "status" => 1,
            "errors" => array(),
            "messages" => array()
        );
        if (isset($_SESSION['sub_domain'])){
            // store sub domain sessions
            $sub_domain = $_SESSION['sub_domain'];
            $is_domain_adjustment = $is_main_domain = null;
            if (isset($_SESSION['is_domain_adjustment'])){
                $is_domain_adjustment = $_SESSION['is_domain_adjustment'];
            }
            if (isset($_SESSION['is_main_domain'])){
                $is_main_domain = $_SESSION['is_main_domain'];
            }

            /// clear all session
            session_unset();
            $_SESSION['sub_domain'] = $sub_domain;
            if ($is_domain_adjustment){
                $_SESSION['is_domain_adjustment'] = $is_domain_adjustment;
            }
            if ($is_main_domain){
                $_SESSION['is_main_domain'] = $is_main_domain;
            }

        }
        else{
            session_unset();
        }

//            session_destroy();
        $protocol = $this->common->site_protocol();
        $main_domain = $this->common->main_domain();
        $root_path = $protocol.'://'.$main_domain.'/login';
//            if ($this->common->sub_domain() and $this->common->is_domain_adjustment()){
//                $root_path = $protocol.'://'.$main_domain.'/login';
//            }

        $return_object['redirect_url'] = $root_path;
        return $return_object;
    }
    function deleter($table_name,$id){

        $result = array();
        if ($table_name == "admins"){
            $request_instance = new Admin();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "system_designers"){
            $request_instance = new SystemDesigner();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "customers"){
            $request_instance = new Customer();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "vendors"){
            $request_instance = new Vendor();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "branches"){
            $request_instance = new Branch();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "about_page_videos"){
            $request_instance = new AboutPageVideo();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "teams"){
            $request_instance = new AboutPageTeam();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "features"){
            $request_instance = new AboutPageFeature();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "about_page_brands"){
            $request_instance = new AboutPageBrand();
            $result = $request_instance->delete($id)->conclusion();

        }




        elseif ($table_name == "business_categories"){
            $request_instance = new BusinessType();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "items"){
            $request_instance = new Item();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "primary_accounts"){
            $request_instance = new PrimaryAccount();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "secondary_accounts"){
            $request_instance = new SecondaryAccount();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "accounts_heads"){
            $request_instance = new AccountHead();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "manufacture_templates"){
            $request_instance = new ManufactureTemplate();
            $result = $request_instance->delete($id)->conclusion();

        }


        return $result;
    }

    function activate_branch($branch_id){
        $request_instance = new Branch();
        return $request_instance->activate_branch($branch_id)->conclusion();
    }
    function deactivate_branch(){
        $return_object = array(
            "status" => 1,
            "errors" => array(),
            "messages" => array()
        );
        unset($_SESSION['logged_branch_id']);

        return $return_object;
    }

    function document_deleter($document_id,$document_sub_type,$document_type){
        $result = array();
        if ($document_sub_type == "draft" and $document_type == "invoice"){
            $request_instance = new SaleDraft();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "change" and $document_type == "invoice"){
            $request_instance = new SaleChange();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "return" and $document_type == "invoice"){
            $request_instance = new SaleReturn();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "cancel" and $document_type == "invoice"){
            $request_instance = new UndeliveredCancel();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "challan" and $document_type == "invoice"){
            $request_instance = new DeliveryChallan();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "sale" and $document_type == "invoice"){
            $request_instance = new Sale();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "purchase" and $document_type == "bill"){
            $request_instance = new Purchase();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "draft" and $document_type == "bill"){
            $request_instance = new PurchaseDraft();
            $result = $request_instance->delete($document_id)->conclusion();
        }


        elseif ($document_sub_type == "return" and $document_type == "bill"){
            $request_instance = new PurchaseReturn();
            $result = $request_instance->delete($document_id)->conclusion();
        }

        elseif ($document_sub_type == "transfer" and $document_type == "bill"){
            $request_instance = new Transfer();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "damage" and $document_type == "bill"){
            $request_instance = new Damage();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "collection" and $document_type == "receipt"){
            $request_instance = new ReceiptCollection();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "payment" and $document_type == "receipt"){
            $request_instance = new ReceiptPayment();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "payment_to_supplier" and $document_type == "receipt"){
            $request_instance = new ReceiptPaymentToSupplier();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "collection_from_customer" and $document_type == "receipt"){
            $request_instance = new ReceiptCollectionFromCustomer();
            $result = $request_instance->delete($document_id)->conclusion();
        }

        elseif ($document_sub_type == "contra" and $document_type == "receipt"){
            $request_instance = new ReceiptContra();
            $result = $request_instance->delete($document_id)->conclusion();
        }

        elseif ($document_sub_type == "stock-in" and $document_type == "requisition"){
            $request_instance = new StockIn();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "stock-out" and $document_type == "requisition"){
            $request_instance = new StockOut();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "stock-in-draft" and $document_type == "requisition"){
            $request_instance = new StockInDraft();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "earning-transfer" and $document_type == "transfer"){
            $request_instance = new EarningTransfer();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "raw_to_finish_goods" and $document_type == "manufacture"){
            $request_instance = new RawToFinishGoods();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "raw_to_pipeline" and $document_type == "manufacture"){
            $request_instance = new RawToPipeLine();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "pipeline_to_finish_goods" and $document_type == "manufacture"){
            $request_instance = new PipeLineToFinishGoods();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "refurbished_to_finish_goods" and $document_type == "manufacture"){
            $request_instance = new RefurbishedToFinishGoods();
            $result = $request_instance->delete($document_id)->conclusion();
        }


        return $result;
    }

    function tags_deleter(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        try{
            if (isset($_REQUEST['tags'])){
                $tags = explode(",",$_REQUEST['tags']);
                $sql = "active=:active where id=:id";
                $delete_data = array();
                foreach ($tags as $tag_id){
                    $delete_data[] = array(
                        ":active" => 2,
                        ":id" => $tag_id
                    );
                }
                $delete = $this->common->modifier("tags",$sql,$delete_data,true);
                if (!$delete){
                    $return_object['errors'][] = "Tags delete failed";
                }
                else{
                    $return_object['status'] = 1;
                }
            }
            else{
                $return_object['errors'][] = "Tags empty";
            }
        }catch (Exception $exception){
            $return_object['errors'][] = $exception->getMessage();
        }
        return $return_object;
    }

}