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

if (isset($_REQUEST['save'])){
    print_r($_FILES);
    $source_url = $_FILES['image']['tmp_name'];
    $info = getimagesize($source_url);
    echo "<pre>";
    echo print_r($info);

    if ($info['mime'] == 'image/jpeg')
    {
        $image = imagecreatefromjpeg($source_url);

        if ($image){
            ob_start();
            imagewebp($image, null);
            $imagedata = ob_get_contents();
            ob_end_clean();

            echo '<img src="data:image/png;base64,'.base64_encode($imagedata).'"/>';

//        $cloud_storage = new CloudStorageBucket();
//        $cloud_storage->upload_raw_stream($imagedata,"raw_stream_image.webp");


        }
    }
    elseif ($info['mime'] == 'image/png')
    {
        $image = imagecreatefrompng($source_url);

        if ($image){
            ob_start();
            imagewebp($image, null);
            $imagedata = ob_get_contents();
            ob_end_clean();

            echo '<img src="data:image/png;base64,'.base64_encode($imagedata).'"/>';

//        $cloud_storage = new CloudStorageBucket();
//        $cloud_storage->upload_raw_stream($imagedata,"raw_stream_image.webp");


        }
    }


}

$cloud_storage = new CloudStorageBucket();
$cloud_storage->upload_raw_stream('<h1>hellow</h1>',"hellow.html");
?>

<form method="post" action="" enctype="multipart/form-data">
    <input type="file" name="image">
    <button name="save">Save</button>
</form>


