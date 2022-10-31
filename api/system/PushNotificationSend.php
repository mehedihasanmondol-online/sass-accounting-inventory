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
$response = new Debugger();

try{
    $pwa_instance = new PWAConfiguration();
    $_GET['pwaConfigFile'] = $pwa_instance->pwa_config_file;
    PWAssistCloud::loadConfig();
    PWAssistCloud::setVersion((new Setting())->appVersion);
    PWAssistCloud::createSW();

    $response->status = 1;
}catch (Exception $exception){
    $response->add_error($exception);
}

header('Content-Type: application/json');
echo json_encode($response->conclusion());
