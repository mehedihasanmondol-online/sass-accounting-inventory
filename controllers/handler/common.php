<?php
    use Rah\Danpu\Dump;
    use Rah\Danpu\Import;
    use DeviceDetector\DeviceDetector;
    use DeviceDetector\Parser\Device\DeviceParserAbstract;

class common extends db
    {
        protected $host_of_db;
        protected $name_of_db;
        protected $name_of_db_user;
        protected $password_of_user;
        public $connection;
        public $main_domain_connection;
        public $sub_domain_connection;
        public $connection_status = 1;
        public $initial_data;

        function __construct($connection_object=null)
        {
            parent::__construct();
//            global $db_host, $db_name, $db_password, $db_user_name;
            $this->host_of_db = $this->db_host;
            $this->name_of_db = $this->db_name;
            $this->name_of_db_user = $this->db_user_name;
            $this->password_of_user = $this->db_password;
            if ((new Server())->is_localhost()){
                $local_db_info = new local_db();
                $this->host_of_db = $local_db_info->db_host;
                $this->name_of_db = $local_db_info->db_name;
                $this->name_of_db_user = $local_db_info->db_user_name;
                $this->password_of_user = $local_db_info->db_password;
                
            }
            elseif (isset($_SERVER['HTTP_HOST'])){
                if ($_SERVER['HTTP_HOST'] == "digitcaretest.xyz" and (new Server())->is_online_host()){
                    $test_db_info = new online_test_db();
                    $this->host_of_db = $test_db_info->db_host;
                    $this->name_of_db = $test_db_info->db_name;
                    $this->name_of_db_user = $test_db_info->db_user_name;
                    $this->password_of_user = $test_db_info->db_password;
                }
            }

            $this->initial_data = new initial_data();
            /// main domain connection
            try {
                $main_domain_pdo = new PDO("mysql:host=$this->host_of_db;dbname=$this->name_of_db", $this->name_of_db_user, $this->password_of_user);
//                $pdo->exec("set names utf8");
//                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->main_domain_connection = $main_domain_pdo;
                $this->connection = $this->main_domain_connection;
            } catch (PDOException $e) {
                $this->connection_status = 0;
                die("Database connection failed");
            }


            if ($connection_object){
                $this->connection = $connection_object;
            }



        }

        function db_info(){
            $info = array(
                "db_host" => $this->host_of_db,
                "db_name" => $this->name_of_db,
                "db_user_name" => $this->name_of_db_user,
                "db_password" => $this->password_of_user

            );
            return $info;
        }

        function get_db_tables_schema($connection=null)
        {
            if (!$connection){
                $connection = $this->connection;
            }
            $prepare = $connection->prepare("show tables");
            $prepare->execute();
            $tables = $prepare->fetchAll(PDO::FETCH_COLUMN);
            $table_schema = array();
            foreach ($tables as $table) {
                $prepare = $connection->prepare("SHOW INDEXES FROM $table");
                $prepare->execute();
                $indexes = $prepare->fetchAll(PDO::FETCH_ASSOC);

                //get table columns
                $prepare = $connection->prepare("SHOW COLUMNS FROM $table");
                $prepare->execute();
                $columns = $prepare->fetchAll(PDO::FETCH_ASSOC);

                foreach ($indexes as $index => $data){
                    $indexes[$index]['Cardinality'] = 0;
                }
                foreach ($columns as $index => $data){
                    $columns[$index]['Key'] = '';
                }

                $table_schema[] = array(
                    "table_name" => $table,
                    "columns" => $columns,
                    "indexes" => $indexes
                );
            }
            return $table_schema;
        }
        function tables_auto_increment_schema($db_name="",$connection=null)
        {
            if (!$connection){
                $connection = $this->connection;
            }
            $prepare = $connection->prepare("SELECT AUTO_INCREMENT,TABLE_NAME 
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = '$db_name'");
            $prepare->execute();
            $schema = $prepare->fetchAll(PDO::FETCH_ASSOC);

            return $schema;
        }
        function column_names_by_table($connection,$table_name){
            $prepare = $connection->prepare("SHOW COLUMNS FROM $table_name");
            $prepare->execute();
            $columns = $prepare->fetchAll(PDO::FETCH_ASSOC);
            $column_names = array();

            foreach ($columns as $info){
                $column_name = $info['Field'];
                $column_names[] = $column_name;

            }
            return $column_names;
        }

        function db_schema_update($materials){
            $array_instance = new ArrayAction();
            $return_object = array(
                "status" => 0,
                "errors" => array(),
                "messages" => array()
            );
            // latest db is new changes
            // and old db is updatable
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
            $requirement = array_merge($requirement,$materials);
            $latest_connection = $old_connection = null;
            if ($materials){
                // check material is valid
                if (!isset($materials['latest_db'])){
                    $return_object['errors'][] = "Latest database information not set";
                }
                else{
                    foreach ($requirement['latest_db'] as $key => $value){
                        if (!$value and $key != "db_password"){
                            $return_object['errors'][] = "Latest database ($key) not set";
                        }
                    }
                }
                if (!isset($materials['old_db'])){
                    $return_object['errors'][] = "Old database information not set";
                }
                else{
                    foreach ($requirement['old_db'] as $key => $value){
                        if (!$value and $key != "db_password"){
                            $return_object['errors'][] = "Old database ($key) not set";
                        }
                    }
                }
                if (!$this->error_in_object($return_object)){
                    $latest_db_schema = array();
                    $old_db_schema = array();
                    $old_db_auto_increment_data = array();
                    // get latest database schema
                    try {
                        $latest_db_host = $requirement['latest_db']['db_host'];
                        $latest_db_name = $requirement['latest_db']['db_name'];
                        $latest_db_user_name = $requirement['latest_db']['db_user_name'];
                        $latest_db_password = $requirement['latest_db']['db_password'];
                        $latest_connection = new PDO("mysql:host=$latest_db_host;dbname=$latest_db_name", $latest_db_user_name, $latest_db_password);
                        $latest_db_schema = $this->get_db_tables_schema($latest_connection);
                    } catch (PDOException $e) {
                        $return_object['errors'][] = $e->getMessage();
                    }
                    // get old database schema
                    try {
                        $old_db_host = $requirement['old_db']['db_host'];
                        $old_db_name = $requirement['old_db']['db_name'];
                        $old_db_user_name = $requirement['old_db']['db_user_name'];
                        $old_db_password = $requirement['old_db']['db_password'];
                        $old_connection = new PDO("mysql:host=$old_db_host;dbname=$old_db_name", $old_db_user_name, $old_db_password);
                        $old_db_schema = $this->get_db_tables_schema($old_connection);
//                        $old_db_auto_increment_data = $this->tables_auto_increment_schema($old_db_name,$old_connection);

                    } catch (PDOException $e) {
                        $return_object['errors'][] = $e->getMessage();
                    }
                    if (!$latest_db_schema){
                        $return_object['errors'][] = "Latest database schema empty";
                    }
//                    if (!$old_db_schema){
//                        $return_object['errors'][] = "Old database schema empty";
//                    }
    //                print_r($latest_db_schema);
                    if ($this->error_in_object($return_object)){
                        return $return_object;
                    }
                    $update_query = "";
                    // compare together and make expected query
                    foreach ($latest_db_schema as $latest_table_schema){
                        $table_name = $latest_table_schema['table_name'];
                        $filter_keys = array(
                            "table_name" => $table_name
                        );
                        $old_table_schema = $array_instance->filter_in_array($old_db_schema,$filter_keys,false);
                        // if old table not found as current table name
                        if (!$old_table_schema){

                            $create_params = array();
                            $auto_increment = "";

                            foreach ($latest_table_schema['columns'] as $column){
                                $column_name = $column['Field'];
                                $column_type = $column['Type'];
                                $type_explode = explode("(",rtrim($column_type,")"));
                                $type_name = $type_explode[0];
                                $type_length = "";
                                if (isset($type_explode[1])){
                                    $type_length = $type_explode[1];
                                }

                                $column_null = $column['Null'];
                                $column_default = $column['Default'];
                                $column_extra = $column['Extra'];
                                $column_line_sql = "\t $column_name $type_name";
                                if ($type_length){
                                    $column_line_sql .= "($type_length) ";
                                }

                                if ($column_null == "NO"){
                                    $column_line_sql .= " NOT NULL ";
                                }
                                else{
                                    $column_line_sql .= " NULL ";
                                }

                                if ($column_default !== NULL){
                                    $column_line_sql .= " DEFAULT '$column_default'";
                                }

                                if ($column_extra == "auto_increment"){
                                    $auto_increment .= "-- \n";
                                    $auto_increment .= "-- Auto increment for table ($table_name) \n";
                                    $auto_increment .= "-- \n";
                                    $auto_increment .= " ALTER TABLE $table_name \n";
                                    $auto_increment .= "\t MODIFY $column_line_sql AUTO_INCREMENT;\n";
                                }
                                $create_params[] = $column_line_sql;


                            }
                            $join_create_params = join(",\n",$create_params);
                            if ($join_create_params){
                                $update_query .= "-- \n";
                                $update_query .= "-- Add new table ($table_name) schema \n";
                                $update_query .= "-- \n";
                                $update_query .= "CREATE TABLE $table_name (\n";
                                $update_query .= $join_create_params;
                                $update_query .= "\n)";
                                $update_query .= ";\n";
                            }

                            // make index query
                            $index_data_obj = array();
                            $group_of_indexes = array();
                            foreach ($latest_table_schema['indexes'] as $index_data){
                                $index_table_name = $index_data['Table'];
                                $index_key = $index_data['Key_name'];
                                $index_column = $index_data['Column_name'];

                                if ($index_key == "PRIMARY"){
                                    $index_line = "\t ADD PRIMARY KEY  ($index_column)";
                                    $index_data_obj[$index_table_name][] = $index_line;

                                }
                                else{
                                    // add new index
                                    if (!isset($group_of_indexes[$index_key])){
                                        $group_of_indexes[$index_key] = array($index_column);
                                    }
                                    else{
                                        $group_of_indexes[$index_key][] = $index_column;
                                    }
                                }


                            }

                            foreach ($group_of_indexes as $index_key => $columns){
                                $index_line = "\t ADD KEY $index_key (".join(',',$columns).")";
                                $index_data_obj[$table_name][] = $index_line;
                            }

                            foreach ($index_data_obj as $table_name => $lines){
                                $update_query .= "-- \n";
                                $update_query .= "-- Indexes for  ($table_name) \n";
                                $update_query .= "-- \n ";
                                $update_query .= "ALTER TABLE $table_name \n";
                                $update_query .= join(",\n",$lines);
                            }

                            if ($index_data_obj){
                                $update_query .= ";\n";
                            }
                            // add auto increment line if available
                            if ($auto_increment){
                                $update_query .= $auto_increment;
                            }
                            else{
                                $auto_increment = "";
                            }
                        }
                        // if any change into old and latest table schema
                        elseif($latest_table_schema != $old_table_schema){

                            $update_params = array();
                            $auto_increment = "";


                            foreach ($latest_table_schema['columns'] as $column){
                                // get old column data by this column name
                                $column_name = $column['Field'];
                                $old_column_filter_keys = array(
                                    "Field" => $column_name
                                );
                                $old_column = $array_instance->filter_in_array($old_table_schema['columns'],$old_column_filter_keys,false);
                                if ($old_column != $column){
                                    $column_type = $column['Type'];
                                    $type_explode = explode("(",rtrim($column_type,")"));
                                    $type_name = $type_explode[0];
                                    $type_length = "";
                                    if (isset($type_explode[1])){
                                        $type_length = $type_explode[1];
                                    }

                                    $column_null = $column['Null'];
                                    $column_default = $column['Default'];
                                    $column_extra = $column['Extra'];
                                    $column_line_sql = " $column_name $type_name";
                                    if ($type_length){
                                        $column_line_sql .= "($type_length) ";
                                    }

                                    if ($column_null == "NO"){
                                        $column_line_sql .= " NOT NULL ";
                                    }
                                    else{
                                        $column_line_sql .= " NULL ";
                                    }

                                    if ($column_default !== NULL){
                                        $column_line_sql .= " DEFAULT '$column_default'";
                                    }
                                    if ($column_extra == "auto_increment"){
                                        $auto_increment .= "-- \n";
                                        $auto_increment .= "-- Auto increment for table ($table_name) \n";
                                        $auto_increment .= "-- \n";
                                        $auto_increment .= " ALTER TABLE $table_name \n";
                                        $auto_increment .= "\t MODIFY $column_line_sql AUTO_INCREMENT;\n";
                                    }
                                    // if latest  column not exist. then add this column at old table
                                    if (!$old_column){
                                        $update_params[] = "\t ADD ".$column_line_sql;
                                    }
                                    // if column exist into latest version but something changed. then update this column at old table
                                    elseif($old_column != $column){
                                        $update_params[] = "\t MODIFY ".$column_line_sql;
                                    }
                                }



                            }
                            $join_update_params = join(",\n",$update_params);
                            if ($join_update_params){
                                $update_query .= "-- \n";
                                $update_query .= "-- Update table ($table_name) schema \n";
                                $update_query .= "-- \n";
                                $update_query .= "ALTER TABLE $table_name \n";
                                $update_query .= $join_update_params;
                                $update_query .= ";\n";
                            }
                            // add auto increment line if available
                            if ($auto_increment){
                                //check auto increment column in old table
                                $increment_filter_keys = array(
                                    "Extra" => "auto_increment"
                                );
                                $check_increment = $array_instance->filter_in_array($old_table_schema['columns'],$increment_filter_keys,false);
                                if (!$check_increment){
                                    $update_query .= $auto_increment;
                                }

                            }
                            else{
                                $auto_increment = "";
                            }

                            // make index query


                            if ($latest_table_schema['indexes'] and ( $latest_table_schema['indexes'] != $old_table_schema['indexes'])){

                                $index_data_obj = array();

                                foreach ($old_table_schema['indexes'] as $index_data){
                                    $index_table_name = $index_data['Table'];
                                    $index_key = $index_data['Key_name'];
                                    if ($index_key != "PRIMARY"){
                                        $index_line = "\t DROP INDEX $index_key";
                                        $index_data_obj[$index_table_name][] = $index_line;
                                    }

                                }
                                $group_of_indexes = array();
                                foreach ($latest_table_schema['indexes'] as $index_data){

                                    $index_table_name = $index_data['Table'];
                                    $index_key = $index_data['Key_name'];
                                    $index_column = $index_data['Column_name'];

                                    if ($index_key == "PRIMARY"){
                                        $old_primary_index_data = $array_instance->filter_in_array($old_table_schema['indexes'],array(
                                            "Key_name" => "PRIMARY"
                                        ),false);

                                        if (!$old_primary_index_data){
                                            $index_line = "\t ADD PRIMARY KEY  ($index_column)";
                                            $index_data_obj[$index_table_name][] = $index_line;
                                        }


                                    }

                                    else{

                                        // add new index
                                        if (!isset($group_of_indexes[$index_key])){
                                            $group_of_indexes[$index_key] = array($index_column);
                                        }
                                        else{
                                            $group_of_indexes[$index_key][] = $index_column;
                                        }

                                    }

                                }
                                foreach ($group_of_indexes as $index_key => $columns){
                                    $index_line = "\t ADD KEY $index_key (".join(',',$columns).")";
                                    $index_data_obj[$table_name][] = $index_line;
                                }
                                foreach ($index_data_obj as $table_name => $lines){
                                    if ($lines){
                                        $update_query .= "--\n";
                                        $update_query .= "-- Indexes for  ($table_name) \n";
                                        $update_query .= "--\n";
                                        $update_query .= "ALTER TABLE $table_name \n";
                                        $update_query .= join(",\n",array_unique($lines));
                                    }

                                }
                                if ($index_data_obj){
                                    $update_query .= ";\n";
                                }


                            }

                        }

                    }

//                    echo "<pre>".$update_query;
                    if ($update_query){
                        try{
                            $old_connection->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING );
                            $update_status = $old_connection->exec("START TRANSACTION; ".$update_query." COMMIT;");
                            
                        }catch (Exception $exception){
                            $return_object['errors'][] = $exception->getMessage();
                        }
                    }


                }

            }
            else{
                $return_object['errors'][] = "Material empty";
            }
            if (!$this->error_in_object($return_object)){
                $return_object['status'] = 1;
            }
            return $return_object;
        }

        function request()
        {
            extract($_REQUEST);

        }


        function get_ip_id(){
            return 0;
        }


        function mail_sender($from_info, $to_info, $subject, $message){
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
//                    if (!isset($to_info['name'])){
//                        throw new Exception("To name not set");
//                    }
                }
                if (!$message){
                    throw new Exception("Message not set");
                }
                try{
                    $response_code = $this->third_party_mail_sender($from_info,$to_info,$subject,$message);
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
        function third_party_mail_sender($from_info, $to_info, $subject, $message){
            $email = new \SendGrid\Mail\Mail();
            $email->setFrom($from_info['email'], $from_info['name']);
            $email->setSubject($subject);
            $email->addTo($to_info['email'], $to_info['name']);
            $email->addContent(
                "text/html", $message
            );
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
                "errorCode" => 0,
            );
            $user_id = "page71";
            $password = "Page71123";
            if ((new Server())->is_online_host()){
                $url = "https://powersms.banglaphone.net.bd/httpapi/sendsms?userId=$user_id&password=$password&smsText=$sms&commaSeperatedReceiverNumbers=$numbers";
                $server_response=file_get_contents($url);
                $server_response=json_decode($server_response,true);
                if ($server_response){
                    $result = array_merge($result,$server_response);
                }
            }
            return $result;

        }

        function get_int($string){
            return preg_replace('/\D/', '', $string);
        }



        function error_in_object($object_data){
            $result = false;
            if ($object_data['errors'] or $object_data['messages']){
                $result = true;
            }
            return $result;
        }
        function merge_return_objects($object_data,$object_data_2){
            $status = $object_data['status'];
            $errors = array_merge($object_data['errors'],$object_data_2['errors']);
            $messages = array_merge($object_data['messages'],$object_data_2['messages']);
            $object_data = array_merge($object_data,$object_data_2);
            $object_data['status'] = $status;
            $object_data['errors'] = $errors;
            $object_data['messages'] = $messages;
            return $object_data;
        }

        function public_pages(){
            $public_pages = array(
                "add-controller/system_designer",
                "login",
                "logout",
                "profile",
                "registration",
                "customer",
                "company",
                "forgot-password",
                "switch-site",
//                "invoice",
//                "bill",
//                "receipt",
//                "service",
            );
            return $public_pages;
        }
        function is_public_page($request_uri){
            $array_instance = new ArrayAction();
            $result = false;
            $request_page = $request_uri;
            $request_page = trim($request_page,"/");
            $explode_page = explode("/",$request_page);
            $root_page = $explode_page[0];
            $public_pages = $this->public_pages();
            if (strlen($array_instance->index_number_in_list($public_pages,$request_page)) or  strlen($array_instance->index_number_in_list($public_pages,$root_page))){
                $result = true;
            }
            return $result;
        }

}
