<?php

$software_title = "";
$software_favicon = "";
require_once "../define.php";
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

$software_title = $software_info['title'];
$software_favicon = $software_info['favicon'];
if ($_SERVER['SERVER_NAME'] != "localhost"){
    $https = $software_info['https'];
    if ($https){
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
        if ($protocol == "http"){
            $https_url = "https". "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            header("location:$https_url");
        }
    }
}


?>

<!doctype html>
<html lang=" en" data-ng-app="heeshab">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="initial-scale=1.0,maximum-scale=2.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Remove Tap Highlight on Windows Phone IE -->
    <meta name="msapplication-tap-highlight" content="no"/>
    <title><?php echo $software_title ?></title>
    <base href="<?php echo PROJECT_BASE;?>"/>
    <link rel="icon" href="<?php echo $software_favicon ?>">

    <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500' rel='stylesheet' type='text/css'>

    <!-- uikit -->
    <link rel="stylesheet" href="../static/app/bower_components/uikit/css/uikit.almost-flat.min.css"/>

    <!-- altair admin error page -->
    <link rel="stylesheet" href="../static/app/assets/css/error_page.min.css" />
</head>
<body class="error_page">

<div class="error_page_header">
    <div class="uk-width-8-10 uk-container-center">
        Blacklisted machines
    </div>
</div>
<div class="error_page_content">
    <div class="uk-width-8-10 uk-container-center">
        <?php
        $file_storage = new FileStorage();


        print_r($file_storage->read());
        if (isset($_REQUEST['id'])){
            $file_storage->delete($_REQUEST['id']);
            header("location:blacklist.php?message=(".$_REQUEST['sn'].") removed from blacklist");
        }

        if (isset($_REQUEST['message'])){
            echo '<div class="uk-alert uk-alert-success" data-uk-alert="">
                                '.$_REQUEST['message'].'
                            </div>';
        }

        ?>
        <table class="uk-table uk-table-striped">


            <tr>
                <th>Machine SN</th>
                <th>Action</th>
            </tr>
            <?php
                foreach ($file_storage->read() as $index => $record){


            ?>

                <tr>
                    <td><?php echo $record ?></td>
                    <td><a href="blacklist.php?id=<?php echo $index ?>&sn=<?php echo $record ?>">Remove</a></td>
                </tr>


            <?php } ?>


            <?php
                if(!count($file_storage->read())){


            ?>

                <tr>
                    <td colspan="2"> Blacklisted device is empty.</td>
                </tr>


            <?php } ?>




        </table>


        <a href="<?php echo (new Server())->site_protocol()."://". (new Client())->main_domain() ?>" >Go back to APP</a>
    </div>
</div>

<script>
    // check for theme
    if (typeof(Storage) !== "undefined") {
        var root = document.getElementsByTagName( 'html' )[0],
            theme = localStorage.getItem("altair_theme");
        if(theme == 'app_theme_dark' || root.classList.contains('app_theme_dark')) {
            root.className += ' app_theme_dark';
        }
    }
</script>

</body>
</html>