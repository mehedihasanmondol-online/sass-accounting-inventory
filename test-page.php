<style>
    body{
        background: yellow;
    }
    img{
        border: 1px solid;
    }
</style>
<?php
//require_once "define.php";
//try{
//    $status = (new ServerManagement())->add_db();
//    print_r($status);
//}catch (Exception $exception){
//    echo $exception->getMessage();
//}
//

require_once 'define.php';
echo "<pre>";
$cloud_storage = new CloudStorageBucket();
print_r($cloud_storage->get_file_updated_uri('0/initializer/pwa-config/pwa_config.xml'));
?>


