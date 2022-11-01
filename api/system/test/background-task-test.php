<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 9:37 AM
 */

require_once __DIR__.'/../../../define.php';
require_once PROJECT_ROOT."api/security.php";
require_once PROJECT_ROOT . "controllers/packages/vendor/autoload.php";
$response = new Debugger();

$push_instance = new PushPullNotification();
$push_instance->message = (new Client())->main_domain();

for ($i = 1 ; $i <= 100000 ; $i++){
    $push_instance->create();
}
