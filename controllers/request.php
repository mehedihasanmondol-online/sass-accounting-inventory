<?php
    require_once "../define.php";
    require_once(PROJECT_ROOT.'controllers/packages/vendor/autoload.php');
    $return_object = array(
        "status" => 0,
        "messages" => array(),
        "errors" => array()
    );

    extract($_REQUEST);

    $ui_branch_id = $ui_branch_id ?? '';



    if ($ui_branch_id and  $request_type != "get"){
        $exclude_methods = array("activate_branch");
        $request_method = explode("(",$request_name)[0];

        if (!strlen((new ArrayAction())->index_number_in_list($exclude_methods,$request_method))){
            if ((new Client())->logged_branch_id() !== "public" and (new Client())->logged_branch_id() !== $ui_branch_id){
                $branch_instance = new Branch($setting_instance->assistant->crud->connection);
                $branch_instance->update_properties((new Client())->logged_branch_id());
                $logged_branch = $branch_instance->get_branch();
                $branch_instance->update_properties($ui_branch_id);
                $ui_branch = $branch_instance->get_branch();
                $return_object['errors'][] = "You are logged as  (".$logged_branch['name'].") branch. But you are requesting for (".$ui_branch['name'].") branch.";
                echo json_encode($return_object);
                return;
            }
        }

    }

    if (isset($request_name) and isset($request_type)){
        $class = "";
        $object_name = "";
        $data = array();
        // try find out class name not empty
        if ($request_type == "get"){
            $class = "retrieve()";
        }
        elseif ($request_type == "update"){
            $class = "modify()";
        }
        elseif ($request_type == "post"){
            $class = "passed()";
        }
        elseif ($request_type == "other"){
            $class = "other()";
        }
        else{
            $return_object['errors'][] = "Request type undefined";
        }
        // if class name not empty
        if ($class){
            $object_name = '$object = new '.$class.';';
            eval($object_name);
            $data_string = '$data = $object->'.$request_name.';';
            eval($data_string);
        }
        else{
            $return_object['errors'][] = "Class name not found!";
        }
        if (isset($data['messages'])){
            $data['messages'] = array_unique($data['messages']);
            $data['errors'] = array_unique($data['errors']);
        }
        echo json_encode($data);
    }
    else{
        $return_object['errors'][] = "Request name or type not found!";
        $return_object['form_data'][] = $_REQUEST;
        echo json_encode($return_object);
    }
?>