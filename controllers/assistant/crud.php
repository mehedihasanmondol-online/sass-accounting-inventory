<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 3:07 PM
 */

class Crud
{
    public $connection;
    function __construct($connection=null)
    {
        if (!$connection) {
            $connection_obj = new Connection();
            $this->connection = $connection_obj->connection;
        }
        else{
            $this->connection = $connection;
        }
    }

    function retriever($table_name,$columns,$sql,$data=array(),$multiple_data=false){
        $find_data = array();
        $query = $this->connection->prepare("select $columns from $table_name $sql");
        $query->execute($data);

        if ($multiple_data){
            $result = $query->fetchAll(PDO::FETCH_ASSOC);
            $find_data = $result;
        }
        else{
            $result = $query->fetch(PDO::FETCH_ASSOC);
            if (isset($result['active'])){
                $result['active'] = intval($result['active']);
            }
            $find_data = $result;
        }
        return $find_data;
    }
    function data_counter($table_name,$columns,$sql,$data=array()){
        $query = $this->connection->prepare("select $columns from $table_name $sql");
        $query->execute($data);
        $count = $query->rowCount();
        return $count;
    }

    function modifier($table_name,$sql,$data=array(),$multiple=false){
        /*
            new format of $data
            array(
               updates => array(
                        "name" => "value"
                    )
               ),
                condition_data => array(

                )
        */
        $param_sql = $sql;
        if (!$multiple){
            if (isset($data['updates'])){
                $new_data = array();
                $set_columns = array();
                foreach ($data['updates'] as $key => $value){
                    $new_data[":".$key] = $value;
                    $set_columns[] = $key."=:".$key;
                }
                $sql = join(", ",$set_columns)." ";
                $sql .= $param_sql;
                $data = array_merge($new_data,$data['condition_data']);

            }
        }

        $query = $this->connection->prepare("update $table_name set $sql");
        if ($multiple){
            try{
                $total_data = count($data);
                $total_response = 0;
                foreach ($data as $item){
                    /// if table will be dynamic fom item
                    if (isset($item['table_name'])){
                        $table_name = $item['table_name'];
                        unset($item['table_name']);
                        if (isset($item['updates'])){
                            $new_item = array();
                            $set_columns = array();
                            foreach ($item['updates'] as $key => $value){
                                $new_item[":".$key] = $value;
                                $set_columns[] = $key."=:".$key;
                            }
                            $sql = join(", ",$set_columns)." ";
                            $sql .= $param_sql;
                            $item = array_merge($new_item,$item['condition_data']);

                        }
                        $query = $this->connection->prepare("update $table_name set $sql");
                    }

                    $send = $query->execute($item);
                    if (!$send){
                        $error_info = "Error in $table_name when modify";
                        throw new Exception($error_info);
                    }
                    else{
                        $total_response++;
                    }
                }

                if ($total_data == $total_response){
                    return true;
                }

            }catch (Exception $exception){
                throw new Exception("Bulk data not pass for ".$exception->getMessage()." in ".$table_name." when modify");
            }
        }
        $action = $query->execute($data);
        if ($action){
            return true;
        }
        else{
            $error_info = "Error in $table_name when modify";
            throw new Exception($error_info);
        }
    }

    function deleter($table_name,$sql,$data=array(),$multiple=false){

        $query = $this->connection->prepare("delete from $table_name $sql");
        if ($multiple){
            try{
                $total_data = count($data);
                $total_response = 0;
                foreach ($data as $item){
                    $send = $query->execute($item);
                    if (!$send){
                        $error_info = "Error in $table_name when delete";
                        throw new Exception($error_info);
                    }
                    else{
                        $total_response++;
                    }
                }
                if ($total_data == $total_response){
                    return true;
                }

            }catch (Exception $exception){
                throw new Exception("Bulk data not pass for ".$exception->getMessage()." in ".$table_name." when delete");
            }
        }
        $action = $query->execute($data);
        if ($action){
            return true;
        }
        else{
            $error_info = "Error in $table_name when delete";
            throw new Exception($error_info);
        }
    }

    function creator($table_name,$data=array(),$multiple = false,$get_inserted_ids = false){
        $inserted_ids = array();

        $columns = array();
        $values = array();
        if (!$multiple){
            $new_data = array();
            foreach ($data as $key => $value){
                $new_data[":".$key] = $value;
                $columns[] = $key;
                $values[] = ":".$key;
            }
            $columns = join(",",$columns);
            $values = join(",",$values);
            $data = $new_data;
        }

        $query = $this->connection->prepare("insert into $table_name ($columns) values ($values)");
        if ($multiple){
            try{
                $total_data = count($data);
                $total_response = 0;
                foreach ($data as $item){

                    $new_data = array();
                    $columns = array();
                    $values = array();

                    foreach ($item as $key => $value){
                        $new_data[":".$key] = $value;
                        $columns[] = $key;
                        $values[] = ":".$key;
                    }

                    $columns = join(",",$columns);
                    $values = join(",",$values);
                    $item = $new_data;

                    $query = $this->connection->prepare("insert into $table_name ($columns) values ($values)");

                    $send = $query->execute($item);
                    if (!$send){
                        $error_info = "Error in $table_name when create";
                        throw new Exception($error_info);
                    }
                    else{
                        if ($get_inserted_ids){
                            $inserted_ids[] = $this->connection->lastInsertId();

                        }
                        $total_response++;
                    }
                }

                if ($get_inserted_ids){
                    return $inserted_ids;
                }
                if ($total_data == $total_response){
                    return true;
                }

            }catch (Exception $exception){
                throw new Exception("Bulk data not pass for ".$exception->getMessage()." in ".$table_name." when create");
            }
        }

        $action = $query->execute($data);
        if ($action){
            return true;
        }
        else{

            $error_info = "Error in $table_name when create";
            throw new Exception($error_info);
        }
    }
    function sql_in_maker($list){
        $list = array_unique($list);
        $ids_for_join = array();
        foreach ($list as $item){
            $ids_for_join[] = "'".$item."'";
        }
        $join_ids = join(",",$ids_for_join);
        return $join_ids;
    }
    function columns_by_model($model_object){
        $vars = get_object_vars($model_object);
        $columns = array_map(
            function ($value){
                return $value;
            },
            array_values($vars)
        );

        return join(", ",$columns);
    }

    public function prepare_insert_data($model,$object){
        $data = get_object_vars($model);
        unset($data['id']);
        foreach ($data as $key => $value){
            $data[$key] = $object->$key;
        }
        return $data;
    }

}