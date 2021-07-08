<?php
set_time_limit(0);
$software_title = "";
$software_favicon = "";
require_once "define.php";
require_once(project_root."controllers/packages/vendor/autoload.php");
$info = $retriever;
$software_info = $info->software_info(false,false,array(),false,true);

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
    <base href="<?php echo project_base;?>"/>
    <link rel="icon" href="<?php echo $software_favicon ?>">

    <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500' rel='stylesheet' type='text/css'>

    <!-- uikit -->
    <link rel="stylesheet" href="static/app/bower_components/uikit/css/uikit.almost-flat.min.css"/>

    <!-- altair admin error page -->
    <link rel="stylesheet" href="static/app/assets/css/error_page.min.css" />
</head>
<body class="error_page">

<div id="page_content" class="left-margin-remove-small" ng-view role="main" ng-if="logged && !denied_page_switch">
    <div id="page_content_inner" class="initial-loading">
        <?php
            if (isset($_REQUEST['branch_id'])){
                $branch_id = $_REQUEST['branch_id'];

                $branch_name = $_REQUEST['branch_name'];


        ?>
            <p>Stock checking....</p>
            <?php
                $start_time = $info->common->custom_time();
                $limit = 50;
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "analytics";
                if ($info->common->is_online_host()){
                    $username = "admin_r_anly";
                    $password = "SSORd5A2Ke";
                    $dbname = "admin_royal_analycies";
                }

                echo "<pre>";
                try {

                    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                    // set the PDO error mode to exception
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    echo "Connected successfully";


                    $serial_assign = 0;
                    $last_sl = 0;
                    if (isset($_SESSION[$branch_id])){
                        $last_sl = $_SESSION[$branch_id];
                        $serial_assign = 1;
                    }
                    else{
                        $last_serial_query = $conn->prepare("select * from analytics_last_updates where branch_id = :branch_id");
                        $last_serial_query->execute(array(
                            ":branch_id" => $branch_id
                        ));
                        $last_serial_query = $last_serial_query->fetch(PDO::FETCH_ASSOC);
                        if ($last_serial_query){
                            $last_sl = $last_serial_query['sl'];
                            $_SESSION[$branch_id] = $last_sl;
                            $serial_assign = 1;
                        }
                    }

                    $offset = $last_sl;
                    $sql = "left join branch_items on branch_items.item_id = items.item_id 
                    left join map_sources on map_sources.dependency = branch_items.branch_item_id 
                    left join tags on tags.id = items.brand 
                    where items.active != :delete and branch_items.branch_id = :branch_id and 
                    map_sources.advance_type = :advance_type and source_type = :source_type limit $offset,$limit";
                    $columns = "items.item_id,items.name,map_sources.id as account_id,branch_items.stock,tags.tag as brand_name";
                    $items = $info->common->retriever("items",$columns,$sql,array(
                        ":delete" => 2,
                        ":advance_type" => "branch_item",
                        ":source_type" => "account",
                        ":branch_id" => $branch_id
                    ),true);
                    if (!$items){
                        echo "<br>Finish<br>";
                    }

                    foreach ($items as $index => $item ){

                        $item_id = $item['item_id'];
                        $account_id = $item['account_id'];
                        $stock = $item['stock'];
                        $_REQUEST['accounts_type'] = "all";
                        $_REQUEST['report_type'] = "accural_paid_unpaid";
                        $_REQUEST['user_id'] = "all";
                        $_REQUEST['start_date'] = "2020-01-01";
                        $_REQUEST['end_date'] = date("Y-m-d");
                        $_REQUEST['item_id'] = $item_id;
                        $_REQUEST['branch_id'] = $branch_id;
                        $_REQUEST['last_update_resolver_data'] = true;
                        $_REQUEST['resolve_account_ids'] = array($account_id);
                        $stock_last_balance = $info->transactions_report("stock");
                        $ending_balances = $stock_last_balance['ending_balances'];
                        $filter = $info->common->filter_in_array($ending_balances,array(
                            "account_id" => $account_id
                        ),false);


                        $last_amount = 0;
                        if ($filter){
                            $last_amount = $filter['amount'];
                        }

                        $query = $conn->prepare("insert into stock_match (item_name,branch_name,available_stock,last_stock,brand_name) values(:item_name,:branch_name,:available_stock,:last_stock,:brand_name)");
                        $query->execute(array(
                            ":item_name" => $item['name'],
                            ":branch_name" => $branch_name,
                            ":brand_name" => $item['brand_name'],
                            ":available_stock" => $stock,
                            ":last_stock" => $last_amount,
                        ));
                        if ($serial_assign){
                            $serial_update = $conn->prepare("update analytics_last_updates set sl = :sl where branch_id = :branch_id");
                            $serial_update->execute(array(
                                ":sl" => $last_sl + 1,
                                ":branch_id" => $branch_id
                            ));
                        }
                        else{
                            $serial_insert = $conn->prepare("insert into analytics_last_updates(sl,branch_id) values(:sl,:branch_id)");
                            $serial_insert->execute(array(
                                ":sl" => $last_sl + 1,
                                ":branch_id" => $branch_id
                            ));
                            $serial_assign = 1;
                        }

                        $last_sl += 1;
                        $_SESSION[$branch_id] = $last_sl;

                        if ($last_amount != $stock){
                            echo "<br> Item name: ".$item['name'].". available stock:".$stock." and Last balance:".$last_amount;
                        }

                        if ($limit and ($index + 1 >= $limit)){
                            break;
                        }

                    }

                } catch(PDOException $e) {
                    echo "Connection failed: " . $e->getMessage();
                }
                echo "<br> Time of process: ".$info->common->date_difference($start_time,$info->common->custom_time())."<br>";





            ?>
        <?php }else {?>
        <?php
            $branches = $info->branches();
            $branches = $branches['find_data'];
        ?>
        <ul class="uk-list">
            <?php foreach ($branches as $branch){ ?>
            <li><a href="stock-analycies.php?branch_id=<?php echo $branch['branch_id'];?>&branch_name=<?php echo $branch['name'];?>"><?php  echo $branch['name']?></a> </li>
            <?php } ?>
        </ul>
        <?php } ?>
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