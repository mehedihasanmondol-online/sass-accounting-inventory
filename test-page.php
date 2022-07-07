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
$cloud_storage->update_cors();
print_r($cloud_storage->cors_info());
?>


