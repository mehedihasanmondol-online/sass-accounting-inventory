<?php
    use MatthiasMullie\Minify;
    use Ifsnop\Mysqldump as IMysqldump;

class other{
    public $common;
    public $assistant;
    public function __construct()
    {
        $this->common = new common();
        $this->assistant = new CommonAssistant($this->common->connection);

    }

    function clear_data_before_important_month(){
        return (new ClearDataBeforeImportantMonth())->execute()->conclusion();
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

    function main_database_backup($domain_force=false){
        $debugger = new Debugger();

        if ($this->assistant->client->is_main_domain()){

            /// generate format backup
            try {
                $db_info = (new Connection($this->assistant->crud->connection))->db_info();
                $db_engine = "mysql";
                $db_name = $db_info['db_name'];
                $db_host = $db_info['db_host'];
                $db_user_name = $db_info['db_user_name'];
                $db_password = $db_info['db_password'];
                $dump = new IMysqldump\Mysqldump("$db_engine:host=$db_host;dbname=$db_name", $db_user_name, $db_password, 
                
                array(
                    'compress' => IMysqldump\Mysqldump::GZIP,
                    'init_commands' => [
                        'SET NAMES utf8',
                        'SET character_set_client = utf8',
                        'SET character_set_connection = utf8',
                        'SET character_set_results = utf8'
                        ],
                    'skip-set-charset' => true
                ));
                $file_instance = new FileAction();

                $file_url = '';

                if ((new Server())->is_online_host() or $domain_force){
                    $folder = 'uploads/export/database';
                    $file_url = $file_instance->folder_maker($folder).(new Client())->main_domain().'_production.sql.gz';
                }
                else{
                    $folder = 'initializer/export/database';
                    $file_url = $file_instance->folder_maker($folder).'development.sql.gz';
                }

                if (!$file_instance->file_deleter(PROJECT_ROOT.$file_url)){
                    $return_object['errors'][] = "Before file not deleted";
                }
                $debugger->data = $file_url;

                $debugger->add_property("file_url",PROJECT_ROOT.$file_url);

                $dump->start(PROJECT_ROOT.$file_url);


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
        $array_instance = new ArrayAction();
        $crud = new Crud($common->connection);

        $db_schema = $common->get_db_tables_schema($common->connection);
        $truncate_tables = array();
        $exclude_tables = array("accounts_default_map","accounts_heads","accounts_head_map","accounts_mask","accounts_report_templates",
            "business_categories","document_elements_in_accounts","primary_accounts","secondary_accounts",
            "last_updates","profiles","settings","system_designers","tags",
        );


        foreach ($db_schema as $table){
            $table_name = $table['table_name'];
            if (!strlen($array_instance->index_number_in_list($exclude_tables,$table_name))){
                $truncate_tables[] = "TRUNCATE `".$table_name."`";
            }
        }
        $truncate_sql = join(";",$truncate_tables);
        try{
            $common->connection->exec($truncate_sql);
            //// back cashes balance empty
            $bank_balance_empty = $crud->modifier("bank_cashes","balance = :balance",array(
                ":balance" => 0
            ));
            if (!$bank_balance_empty){
                $return_object['errors'][] = "Bank balance not update";
            }



            /// delete tags without designation,blood group
            $exclude_tag_types = array("designation","blood_group");
            $join_exclude_tags = $crud->sql_in_maker($exclude_tag_types);
            try{
                $delete = $crud->deleter("tags","where type not in($join_exclude_tags)",array());
                if (!$delete){
                    $return_object['errors'][] = "Tags data not delete";
                }
            }catch (Exception $exception){

            }

            /// delete last updates
            try{
                $delete = $crud->deleter("last_updates","where type != 'system_designer' ",array());
                if (!$delete){
                    $return_object['errors'][] = "Last update data not delete";
                }
            }catch (Exception $exception){

            }

            /// delete controllers without system designer and devices
            try{
                $delete = $crud->deleter("profiles","where type != :type",array(
                    ":type" => "system_designer"
                ));
                if (!$delete){
                    $return_object['errors'][] = "profiles data not delete";
                }

            }catch (Exception $exception){

            }

            /// delete settings
            try{
                $delete = $crud->deleter("settings","where (type not like :type) or (type like :also_type and source != :empty) ",array(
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

    function bangladesh_geocode_import(){
        return (new ImportBDGeoCodes())->import()->conclusion();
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
        $_REQUEST['start_from_new'] = 1;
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
        $crud = new Crud($common->connection);
        $truncate_tables = array();
        $clear_tables = array("accounts","accounts_ending_balances","accounts_last_updates","activities","advance_payment_adjustments","auto_payments",
            "bank_cash_increments",
            "bill_damage_outs","bill_damage_out_items","bill_damage_out_item_warranty_serials","bill_purchases","bill_purchase_items","bill_purchase_returns","bill_purchase_return_items",
            "bill_transfers","bill_transfer_items","bill_receives","bill_receive_items","bill_receive_item_warranty_serials","bill_transfer_item_warranty_serials",
            "bill_draft_purchases","bill_draft_purchase_items","bill_purchase_item_warranty_serials","bill_purchase_return_item_warranty_serials",
            "bill_purchase_receives","bill_purchase_receive_items","bill_purchase_receive_item_warranty_serials","bill_undelivered_cancel_items","bill_undelivered_cancel_records",
            "branch_item_increments","doctor_sale_records","branch_item_increment_warranty_serials",
            "checked_documents","cron_reports","customer_conversation","customer_conversation_bulk","customer_conversation_pairs",

            "doctor_sale_records",
            "documents","document_base_stocks","document_coordinators","document_element_transactions","document_helpers",

            "file_execution_status",

            "invoice_delivery_challans","invoice_delivery_challan_items","invoice_delivery_changes","invoice_delivery_change_in_items","invoice_delivery_change_out_items",
            "invoice_draft_sales","invoice_draft_sale_items","invoice_sales","invoice_sale_items",
            "invoice_sale_orders","invoice_sale_order_items","invoice_sale_services","invoice_sale_service_process_status",
            "invoice_sale_returns","invoice_sale_return_items","invoice_undelivered_cancel_items","invoice_undelivered_cancel_records",
            "item_batches","item_warranty_serials","invoice_delivery_challan_item_warranty_serials","invoice_sale_return_item_warranty_serials",
            "invoice_delivery_change_in_item_warranty_serials","invoice_delivery_change_out_item_warranty_serials",

            "manufacture_pipeline_to_finish_goods","manufacture_pipeline_to_finish_goods_items","manufacture_pipeline_to_finish_goods_material_items","manufacture_raw_to_finish_goods","manufacture_raw_to_finish_goods_items",
            "manufacture_raw_to_finish_goods_material_items","manufacture_raw_to_pipelines","manufacture_raw_to_pipeline_items","manufacture_raw_to_pipeline_material_items",

            "manufacture_refurbished_to_finish_goods","manufacture_refurbished_to_finish_goods_items","manufacture_refurbished_to_finish_goods_material_items",
            "manufacture_templates","manufacture_template_finish_goods","manufacture_template_pipeline_items","manufacture_template_raw_materials","manufacture_workflow_operations","manufacture_workflow_operation_actions",

            "notifications",
            "payments","push_pull_notifications","push_pull_subscriptions",
            "receipts","receipts_contra","receipt_items","receipt_recurring_records","receipt_recurring_items","requisitions","requisition_drafts","requisition_draft_items","requisition_items","services",
            "sms_recharges","sms_reports","transfer_earnings","user_sales_records",
            "shipments","shipment_items",
            "lc_shipments","lc_shipment_items",

            "salaries","salary_items","salary_sheets","attendance","attendance_logs","applications","application_users","manual_attendance","manual_attendance_requests",

            "stock_requisitions","stock_requisition_challans_in","stock_requisition_challan_in_items","stock_requisition_challan_in_item_warranty_serials","stock_requisition_items","stock_requisition_item_warranty_serials"


        );
        foreach ($clear_tables as $table_name){
            $truncate_tables[] = "TRUNCATE `".$table_name."`";
        }
        $truncate_sql = join(";",$truncate_tables);

        try{

            $common->connection->exec($truncate_sql);
            //// back cashes balance empty
            $bank_balance_empty = $crud->modifier("branch_items","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0,
            ));
            $bank_balance_empty = $crud->modifier("branch_item_sizes","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0
            ));
            $bank_balance_empty = $crud->modifier("branch_item_inventory_types","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0,
            ));
            $bank_balance_empty = $crud->modifier("combined_additional_stocks","stock = :stock,stock_value = :stock_value",array(
                ":stock" => 0,
                ":stock_value" => 0,
            ));

            $bank_balance_empty = $crud->modifier("customers","balance = :balance",array(
                ":balance" => 0
            ));
            $bank_balance_empty = $crud->modifier("vendors","balance = :balance",array(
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


    function main_domain_database_update(){
        $return_object = array(
            "status" => 0,
            "errors" => array(),
            "messages" => array()
        );
        $common = $this->common;
        if (true){
            $main_db_info = array();
            try{
                $main_db_info = $common->db_info();
            }catch (Exception $exception){
                $return_object['errors'][] = $exception->getMessage();
            }

            if ((new Server())->is_online_host()){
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
        return (new Login())->logout();
    }
    function deleter($table_name,$id){

        $result = array();
        if ($table_name == "admins"){
            $request_instance = new Admin();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "auditors"){
            $request_instance = new Auditor();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "doctors"){
            $request_instance = new Doctor();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "referrers"){
            $request_instance = new Referrer();
            $result = $request_instance->delete($id)->conclusion();

        }



        elseif ($table_name == "courier_pricing_rules"){
            $request_instance = new CourierPricingRule();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "couriers"){
            $request_instance = new Courier();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "courier_areas"){
            $request_instance = new CourierArea();
            $result = $request_instance->delete($id)->conclusion();

        }

        elseif ($table_name == "ecommerce_page_brands"){
            $request_instance = new EcommercePageBrand();
            $result = $request_instance->delete($id)->conclusion();

        }

        elseif ($table_name == "product_sections"){
            $request_instance = new ProductSection();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "product_section_blocks"){
            $request_instance = new ProductSectionBlock();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "sliders"){
            $request_instance = new Slider();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "dynamic_pages"){
            $request_instance = new DynamicPage();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "blogs"){
            $request_instance = new Blog();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "shifts"){
            $request_instance = new Shift();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "calendar"){
            $request_instance = new Calendar();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "blog_comments"){
            $request_instance = new BlogComment();
            $result = $request_instance->delete($id)->conclusion();

        }


        elseif ($table_name == "footer_sections"){
            $request_instance = new FooterSection();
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
        elseif ($table_name == "services"){
            $request_instance = new Service();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "item_sets"){
            $request_instance = new ItemSet();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "pay_structure_templates"){
            $request_instance = new PayStructure();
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
        elseif ($table_name == "manufacture_workflow_operations"){
            $request_instance = new ManufactureWorkflowOperation();
            $result = $request_instance->delete($id)->conclusion();

        }

        elseif ($table_name == "shipments"){
            $request_instance = new Shipment();
            $result = $request_instance->delete($id)->conclusion();

        }
        elseif ($table_name == "lc_shipments"){
            $request_instance = new LCShipment();
            $result = $request_instance->delete($id)->conclusion();

        }
        
        elseif ($table_name == "institute_devices"){
            $request_instance = new InstituteDevice();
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
    function support_document_deleter($id){
        return (new SupportImage())->delete($id)->conclusion();
    }

    function document_deleter($document_id,$document_sub_type,$document_type){
        $result = array();
        if (($document_sub_type == "draft" or $document_sub_type == "requisition") and $document_type == "invoice"){
            $request_instance = new SaleDraft();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "quotation" and $document_type == "invoice"){
            $request_instance = new SaleQuotation();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "sales_contract" and $document_type == "invoice"){
            $request_instance = new SaleContract();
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
        elseif ($document_sub_type == "requisition" and $document_type == "bill"){
            $request_instance = new PurchaseDraft(null,72);
            $result = $request_instance->delete($document_id)->conclusion();
        }



        elseif ($document_sub_type == "return" and $document_type == "bill"){
            $request_instance = new PurchaseReturn();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "stock_receive" and $document_type == "bill"){
            $request_instance = new PurchaseReceive();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "cancel" and $document_type == "bill"){
            $request_instance = new PurchaseUndeliveredCancel();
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
        elseif ($document_sub_type == "customer_balance_adjustment" and $document_type == "receipt"){
            $request_instance = new ReceiptCustomerBalanceAdjustment();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "supplier_balance_adjustment" and $document_type == "receipt"){
            $request_instance = new ReceiptSupplierBalanceAdjustment();
            $result = $request_instance->delete($document_id)->conclusion();
        }

        elseif ($document_sub_type == "payment_to_customer" and $document_type == "receipt"){
            $request_instance = new ReceiptPaymentToCustomer();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "collection_from_supplier" and $document_type == "receipt"){
            $request_instance = new ReceiptCollectionFromSupplier();
            $result = $request_instance->delete($document_id)->conclusion();
        }




        elseif ($document_sub_type == "contra" and $document_type == "receipt"){
            $request_instance = new ReceiptContra();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "recurring_in" and $document_type == "receipt"){
            $request_instance = new RecurringIn();
            $result = $request_instance->delete($document_id)->conclusion();
        }

        elseif ($document_sub_type == "withdrawal_expense" and $document_type == "receipt"){
            $request_instance = new Withdrawal();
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
        elseif (($document_sub_type == "leave_application" or $document_sub_type == "training_application" or $document_sub_type == "application") and $document_type == "payroll"){
            $request_instance = new Application();
            $result = $request_instance->delete($document_id)->conclusion();
        }
        elseif ($document_sub_type == "salary" and $document_type == "payroll"){
            $request_instance = new Salary();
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

        if (($result['status'] ?? 0)){
            $text_message_sender_instance = new TextMessageSender($this->assistant->crud->connection);
            $settings_instance = new Setting($this->assistant->crud->connection);
            $settings_instance->update_property();
            $settings_instance->update_customer_bulk_message_template_property();
            $template_key = "document_delete_done";
            if ($settings_instance->customer_bulk_promotion_switches[$template_key]){

                $information_instance = new Document($this->assistant->crud->connection);
                $information_instance->update_properties($document_id);

                $profile_instance = new Profile($this->assistant->crud->connection);
                $profile_instance->update_properties($settings_instance->assistant->client->logged_user_id());

                /// mobile number text message
                $text_message_sender_instance->template = $settings_instance->customer_bulk_message_templates[$template_key];

                $text_message_sender_instance->company_name = $settings_instance->company_name;
                $text_message_sender_instance->document_member_id = $information_instance->member_id;
                $text_message_sender_instance->user_name = $profile_instance->name;
                $text_message_sender_instance->user_type = $profile_instance->type;
                $text_message_sender_instance->mobile = $profile_instance->mobile;
                $text_message_sender_instance->issue_date = $this->assistant->time->text_date_time("", $information_instance->time);
                $text_message_sender_instance->send($profile_instance->mobile);

                if ($document_sub_type == "sale" and $document_type == "invoice"){

                    /// chat head and push pull notification
                    $message_instance = new SendCustomerMessageAndNotification($this->assistant->crud->connection);
                    $message_instance->sender = $document_id;
                    $message_instance->receiver = $information_instance->receiver_id;
                    $message_instance->message = $settings_instance->customer_bulk_message_templates[$template_key];
                    $message_instance->message_title = $information_instance->member_id;
                    $message_instance->notification_title = "Invoice Deleted";
                    $message_instance->message_category = 'notify';
                    $message_instance->icon = $settings_instance->logo;

                    $system_notification_params_instance = new SystemNotificationTemplateParams();
                    $system_notification_params_instance->document_member_id = $information_instance->member_id;
                    $system_notification_params_instance->company_name = $settings_instance->company_name;

                    $message_instance->template_render_params = $system_notification_params_instance->get_params();
                    $message_instance->execution();
                }




            }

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
                $delete = (new Crud($this->common->connection))->modifier("tags",$sql,$delete_data,true);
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


    public function app_balance(){
        return (new WebSiteHandShack())->app_balance();

    }
    public function sms_balance_expired_soon(){
        $debugger = new Debugger();
        $sms_balance_expired_soon = 0;
        if ((new AppENV())->S_MODE){

            $balance_info = (new WebSiteHandShack())->app_balance()['data'];
            $sms_balance = $balance_info['sms_balance'] ?? 0;
            $expire_time = $balance_info['sms_balance_expire'] ?? $this->assistant->time->current_time_stamp();
            if ($expire_time <= $this->assistant->time->current_time_stamp()){
                $sms_balance = 0;
            }


            if ($balance_info['sms_balance_notified'] != date("Y-m-d") and $sms_balance > 0){
                if ($this->assistant->time->next_time(-2,0,0,"Y-m-d H:i:s",$expire_time) <= $this->assistant->time->current_time_stamp()){
                    $sms_balance_expired_soon = 2; //2 is not skipable
                }
                else if ($this->assistant->time->next_time(-4,0,0,"Y-m-d H:i:s",$expire_time) <= $this->assistant->time->current_time_stamp()){
                    $sms_balance_expired_soon = 1;//1 is skipable
                }
                else if ($sms_balance < 20){
                    $sms_balance_expired_soon = 2;//2 is not skipable
                }
                else if ($sms_balance < 40){
                    $sms_balance_expired_soon = 1;//1 is skipable
                }
            }
            elseif(!$sms_balance){
                $sms_balance_expired_soon = 3;
            }

        }
        $debugger->status = 1;
        $debugger->data = $sms_balance_expired_soon;
        return $debugger->conclusion();


    }

    public function invoice_balance_notification_off(){
        return (new WebSiteHandShack())->invoice_balance_notification_off();

    }


    public function get_page_videos(){
        return (new WebSiteHandShack())->get_page_videos();

    }


    public function domain_payment_address($mobile){
        return (new WebSiteHandShack())->domain_payment_address($mobile);

    }
    public function database_backup_on_drive(){
        return (new GoogleDriveBackup())->upload()->conclusion();

    }
    public function token_reset($category,$user){
        $debugger = new Debugger();
        try{
            $OTPToken = new OTPToken();
            $OTPToken->update_properties($category,$user);
            $OTPToken->delete($OTPToken->id);
            unset($_SESSION['access_token']);
            $debugger->status = 1;

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger->conclusion();

    }

    function delete_rack($rack,$branch_item_id){
        $item_id = (new IdInformation())->number_to_id((new IdInformation())->id_info($branch_item_id,"option"));
        return (new Item())->delete_rack($item_id,$rack)->conclusion();
    }



}