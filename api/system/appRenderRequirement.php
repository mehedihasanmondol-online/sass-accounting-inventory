<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$return_object = array(
    "status" => 0,
    "errors" => array(),
    "messages" => array()
);
$request_instance = new AppRenderRequirement();
$return_object = $request_instance->get();

header('Content-Type: application/json');
echo json_encode($return_object);
