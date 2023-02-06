<?php
    $server_instance = new Server();
    $client_instance = new Client();
    $page_instance = new Page();
    $array_instance = new ArrayAction();
    $software_title = "";
    $software_favicon = "";
    $request_page = $_SERVER['REQUEST_URI'];
    $request_page = trim($request_page,"/");
    $explode_page = explode("/",$request_page);
    $root_page = $explode_page[0];

    $protocol = $server_instance->site_protocol();
    $main_domain = $client_instance->main_domain();

    if ((new AppENV())->S_MODE){
        if (!$page_instance->is_insufficient_allow($_SERVER['REQUEST_URI'])){
            $balance_info = (new WebSiteHandShack())->app_balance()['data'];
            $company_balance = $balance_info['invoice_balance'] ?? 0;
            $expire_time = $balance_info['invoice_balance_expire'] ?? $setting_instance->assistant->time->current_time_stamp();
            if ($expire_time <= $setting_instance->assistant->time->current_time_stamp()){
                $company_balance = 0;
            }

            if ($company_balance <= 0){
                header("location:/insufficient-balance.php");
            }
        }

    }

    $software_title = $software_info['title'];
    $software_favicon = $software_info['favicon'];
    if ($setting_instance->assistant->client->logged_user_type() !== 'system_designer' and $setting_instance->assistant->client->logged_user_id()){
        $non_requirement_pages = array("login","logout");

        if (!strlen((new ArrayAction())->index_number_in_list($non_requirement_pages,$root_page))){
            if ($software_info['app_active_status'] == 3){
                header("location:/suspend-domain.php");
            }
            elseif ($software_info['app_active_status'] == 0){
                header("location:/unregister-domain.php");


            }
        }

    }

    $local_servers = array(
        "accounting-inventory.com",
        "localhost",
    );

    $software_offline_switch = 0;
    if (!strlen($array_instance->index_number_in_list($local_servers,$_SERVER['SERVER_NAME']))){
        $https = $software_info['https'];
        if ($https){
            $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
            if ($protocol == "http"){
                $https_url = "https". "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                header("location:$https_url");
                die();
            }
        }
    }


    $server_name = $_SERVER['SERVER_NAME'];
    /// is unlogged user redirect login page
    $logged_user_id = $client_instance->logged_user_id();

    if (!$page_instance->is_public_page($_SERVER['REQUEST_URI'])){
        if (!$logged_user_id){
            $location = $protocol."://".$main_domain."/login";
            header("location:$location");
            die();
        }

    }

    $web_site_hand_shack = new WebSiteHandShack();

    $browser_name = $client_instance->getBrowser()['name'];
    $service_worker = 0;
    $compress = 0;

    if (file_exists($web_site_hand_shack->customer_id."-sw.js")){
        $service_worker = 1;
    }





//    if (strlen($array_instance->index_number_in_list($local_servers,$server_name)) and $browser_name == "Mozilla Firefox"){
    if (strlen($array_instance->index_number_in_list($local_servers,$server_name)) and strtolower($protocol) != "https"){
        $service_worker = 0;
        $compress = 0;
    }

$service_worker = 0;



?>

<!doctype html>
<html lang=" en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="initial-scale=1.0,maximum-scale=2.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Remove Tap Highlight on Windows Phone IE -->
        <meta name="msapplication-tap-highlight" content="no"/>
        <meta name="theme-color" content="#2196f3"/>
        <title><?php echo $software_title ?></title>
        <base href="<?php echo PROJECT_BASE;?>"/>
        <link rel="icon" href="<?php echo $software_favicon ?>?version=<?php echo $software_info['appVersion'] ?>">
        <?php if (strlen($setting_instance->external_storage)): ?>
        <link rel="apple-touch-icon" href="<?php echo (new CloudStorageBucket())->file_prefix.$web_site_hand_shack->customer_id ?>/uploads/media/icons/pwa/icon-192.png?version=<?php echo $software_info['appVersion'] ?>">
        <?php else: ?>

        <link rel="apple-touch-icon" href="static/app/assets/icons/pwa/icon-192.png?version=<?php echo $software_info['appVersion'] ?>">

        <?php endif; ?>

        <?php




        if ($setting_instance->ecommerce) {
            $ecommerce_setting_instance = new EcommerceOtherSetting($setting_instance->assistant->crud->connection);
            $ecommerce_setting_instance->update_ecommerce_property();
            $software_info = array_merge($software_info,$ecommerce_setting_instance->get_ecommerce_setting());

            if((new Page())->get_page_name() == "item-details"){
                $item_instance = new Item($setting_instance->assistant->crud->connection);
                $item_instance->update_seo_properties((new Page())->get_page_property());
                $item_instance->short_description = strip_tags($item_instance->short_description);

                ?>
                <meta property="og:url"           content="<?php echo $protocol.'://'.$main_domain.$_SERVER['REQUEST_URI']; ?>" />
                <meta property="og:type"          content="website" />
                <meta property="og:title"         content="<?php echo $item_instance->name?>" />
                <meta property="og:description"   content="<?php echo $item_instance->short_description; ?>" />
                <meta property="og:image"         content="<?php echo (new FileAction())->file_url($item_instance->image);?>?version=<?php echo $software_info['appVersion'] ?>" />
                <meta name="description" content="<?php echo $item_instance->short_description?>" />
                <?php
            }
            elseif((new Page())->get_page_name() == "invoice"  or (new Page())->get_page_name() == "bill" ){
                $seo_info = array();
                if ((new Page())->get_page_property() == "sale" and (new Page())->get_page_property("",2)){
                    $seo_info = (new Sale($setting_instance->assistant->crud->connection))->get_seo_information((new Page())->get_page_property("",2));

                }
                elseif ((new Page())->get_page_property() == "quotation" and (new Page())->get_page_property("",2)){
                    $seo_info = (new SaleQuotation($setting_instance->assistant->crud->connection))->get_seo_information((new Page())->get_page_property("",2));

                }
                elseif ((new Page())->get_page_property() == "purchase" and (new Page())->get_page_property("",2)){
                    $seo_info = (new Purchase($setting_instance->assistant->crud->connection))->get_seo_information((new Page())->get_page_property("",2));

                }


                if ($seo_info){


                ?>
                <meta property="og:url"           content="<?php echo $protocol.'://'.$main_domain.$_SERVER['REQUEST_URI']; ?>" />
                <meta property="og:type"          content="website" />
                <meta property="og:title"         content="<?php echo $seo_info['title']?>" />
                <meta property="og:description"   content="<?php echo $seo_info['description']; ?>" />
                <meta property="og:image"         content="<?php echo $seo_info['image'];?>" />
                <meta name="description" content="<?php echo $seo_info['description']?>" />
                <?php }
            }


            else{
            ?>



            <meta property="og:url"           content="<?php echo $protocol.'://'.$main_domain.'' ?>" />
            <meta property="og:type"          content="website" />
            <meta property="og:title"         content="<?php echo $software_info['ecommerce_seo']['title']?>" />
            <meta property="og:description"   content="<?php echo $software_info['ecommerce_seo']['content']?>" />
            <meta property="og:image"         content="<?php echo (new FileAction())->file_url($software_info['ecommerce_seo']['image']);?>?version=<?php echo $ecommerce_setting_instance->appVersion ?>" />
            <meta name="description" content="<?php echo $software_info['ecommerce_seo']['content']?>" />
            <?php } ?>

            <meta name="keywords" content="<?php echo $software_info['ecommerce_seo']['keywords']?>" />
            <?php echo $software_info['ecommerce_seo']['script'] ?? ''?>
        <?php }

        elseif((new Page())->get_page_name() == "invoice"  or (new Page())->get_page_name() == "bill" ){

                $seo_info = array();
                if ((new Page())->get_page_property() == "sale" and (new Page())->get_page_property("",2)){
                    $seo_info = (new Sale($setting_instance->assistant->crud->connection))->get_seo_information((new Page())->get_page_property("",2));

                }
                elseif ((new Page())->get_page_property() == "quotation" and (new Page())->get_page_property("",2)){
                    $seo_info = (new SaleQuotation($setting_instance->assistant->crud->connection))->get_seo_information((new Page())->get_page_property("",2));

                }
                elseif ((new Page())->get_page_property() == "purchase" and (new Page())->get_page_property("",2)){
                    $seo_info = (new Purchase($setting_instance->assistant->crud->connection))->get_seo_information((new Page())->get_page_property("",2));

                }


                if ($seo_info){

                    ?>
                    <meta property="og:url"           content="<?php echo $protocol.'://'.$main_domain.$_SERVER['REQUEST_URI']; ?>" />
                    <meta property="og:type"          content="website" />
                    <meta property="og:title"         content="<?php echo $seo_info['title']?>" />
                    <meta property="og:description"   content="<?php echo $seo_info['description']; ?>" />
                    <meta property="og:image"         content="<?php echo $seo_info['image'];?>" />
                    <meta name="description" content="<?php echo $seo_info['description']?>" />
                <?php } ?>

        <?php } ?>


        <style>
            @media (max-width: 767px) {
                .uk-visible-medium {
                    display: none !important;
                }
                .uk-visible-large {
                    display: none !important;
                }
                .uk-hidden-small {
                    display: none !important;
                }
            }
            .message-box.active{
                right: 0;
                top: 52px;
            }
            .message-box {
                position: fixed;
                right: -350px;
                top: 70px;
                width: 350px;
                transition: right 0.3s;
                z-index: 99999;
            }
            .message-box .md-card-content{
                overflow: auto;
            }
            .material-icons.message-box-close {
                position: absolute;
                right: 20px;
                top: 9px;
            }

            @media only screen and (max-width: 767px) {
                .left-margin-remove-small {
                    margin-left: 0px !important;
                }
                .uk-hidden-small {
                    display: none !important;
                }
            }

            .uk-float-left {
                float: left;
            }
            .initial-loading span {
                font-size: 18px;
                margin-top: 15px;
                display: inline-block;
            }
            .initial-loading h1 {
                margin: 0px;
            }


        </style>

        <style class="consider">
            html{font:400 14px/20px "Helvetica Neue", Helvetica, Arial, sans-serif;text-size-adjust:100%;background:rgb(236, 236, 236);color:rgb(68, 68, 68);height:100%;overflow:hidden auto;}body{margin:0px;min-height:100%;font:400 14px/1.42857 Roboto, sans-serif;padding-top:48px;box-sizing:border-box;}article, aside, details, figcaption, figure, footer, header, main, nav, section, summary{display:block;}#header_main{background:rgb(25, 118, 210);box-shadow:rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;padding:0px 25px;height:48px;left:0px;position:fixed;right:0px;top:0px;z-index:1104;}#header_main, #page_content, #top_bar{will-change:margin;transition:margin 280ms ease 0s;}.sidebar_main_open #header_main, .sidebar_main_open #page_content, .sidebar_main_open #top_bar{margin-left:240px;}.disable_transitions #header_main, .disable_transitions #header_main .sSwitch .sSwitchIcon, .disable_transitions #header_main .sSwitch .sSwitchIcon::after, .disable_transitions #header_main .sSwitch .sSwitchIcon::before, .disable_transitions #page_content, .disable_transitions #sidebar_main, .disable_transitions #top_bar{transition:none 0s ease 0s !important;}.uk-navbar{background:rgb(245, 245, 245);color:rgb(68, 68, 68);border:1px solid rgba(0, 0, 0, 0.06);border-radius:4px;}#header_main .uk-navbar{border:none;background:0px 0px;}#sidebar_main{width:240px;border-right:1px solid rgba(0, 0, 0, 0.12);position:fixed;height:100%;top:0px;bottom:0px;left:0px;transform:translate3d(-240px, 0px, 0px);z-index:1204;background:rgb(255, 255, 255);transition:all 280ms cubic-bezier(0.4, 0, 0.2, 1) 0s;}#sidebar_main, #sidebar_main *, #sidebar_main ::after, #sidebar_main ::before, #sidebar_main::after, #sidebar_main::before{box-sizing:border-box;}.sidebar_main_open #sidebar_main{transform:translate3d(0px, 0px, 0px);}#sidebar_main .sidebar_main_header{height:89px;border-bottom:1px solid rgba(0, 0, 0, 0.12);margin-bottom:20px;background-image:url("static/app/assets/img/sidebar_head_bg.png");background-repeat:no-repeat;background-position:0px 0px;position:relative;}#page_content_inner{padding:24px 24px 100px;}h1, h2, h3, h4, h5, h6{margin:0px 0px 15px;font-family:Roboto, "Helvetica Neue", Helvetica, Arial, sans-serif;font-weight:500;color:rgb(68, 68, 68);text-transform:none;}.uk-h1, h1{font-size:36px;line-height:42px;}

        </style>
        <?php if (!$compress):?>
            <link rel="stylesheet" href="static/app/bower_components/uikit/css/uikit.almost-flat.min.css?version=<?php echo $software_info['appVersion'] ?>" media="all">
            <!-- altair admin -->
            <link rel="stylesheet" href="static/app/assets/css/main.css?version=<?php echo $software_info['appVersion'] ?>" media="all">
            <!-- themes -->
            <link rel="stylesheet" href="static/app/assets/css/themes/themes_combined.min.css?version=<?php echo $software_info['appVersion'] ?>" media="all">
            <link rel="stylesheet" href="static/app/assets/css/login_page.min.css?version=<?php echo $software_info['appVersion'] ?>" media="all">



            <link rel="stylesheet" href="static/app/assets/css/print.css?version=<?php echo $software_info['appVersion'] ?>" media="all">
            <link rel="stylesheet" href="static/app/assets/css/style.css?version=<?php echo $software_info['appVersion'] ?>" media="all">

        <?php endif ?>
        <?php if ($service_worker): ?>
        <link rel="manifest" href="<?php echo $web_site_hand_shack->customer_id; ?>-manifest.json?version=<?php echo $software_info['appVersion'] ?>">
        <?php endif; ?>
    </head>
    <body class="disable_transitions   page_heading_active ((document_switch | if : 'header_double_height'))  ((logged | if : '' : '' : 'login_page login_page_v2'))" ng-controller="basic">

        <div ng-if="ecommerce_mode" ng-init="ecommerce_mode_event()"></div>
        <div ng-if="!ecommerce_mode" ng-init="ecommerce_mode_event()"></div>
        <!-- main header -->
        <header id="header_main" class="uk-hidden-small ((ecommerce_mode | if : 'ecommerce_header'))">
            <div class="header_main_content">
                <nav class="uk-navbar" ng-if="nav_switch"  ng-include="index_resources.nav_url" onload="nav_init()">
                    <!-- nav bar -->
                </nav>
                <div ng-if="ecommerce_mode && ecommerce_search_switch"  ng-include="index_resources.ecommerce_search_bar" onload="ecommerce_serach_bar_init()">
                    <!-- ecommerce search bar -->
                </div>

            </div>
            <div class="header_main_search_form" ng-if="search_switch" ng-include="index_resources.search_bar_url" onload="search_bar_init()">

            </div>
        </header><!-- main header end -->
        <!-- main sidebar -->
        <aside id="sidebar_main" class="uk-hidden-small" >
            <div class="sidebar_main_header" ng-if="main_header_switch" ng-include="index_resources.main_header_url" onload="main_header_init()">
                <!-- side bar main -->
            </div>
            <div class="menu_section" ng-if="main_menu_switch" ng-include="index_resources.main_menu_url" onload="main_menu_init()">
                <!-- main menu -->
            </div>

        </aside>
        <!-- main sidebar end -->

        <div id="page_content" class="left-margin-remove-small" ng-view role="main" ng-if="logged && !denied_page_switch">
            <div id="page_content_inner" class="initial-loading">
                <h1>Please wait </h1>

                <div id="load-message">
                    <div id="css-load"></div>
                    <div id="js-load"></div>
                </div>

                <div class="uk-float-left">
                    <span>processing</span>
                </div>

                <div class="uk-float-left">
                    <img class="dotted-login" src="static/app/assets/img/spinners/dotted.gif?version=<?php echo $software_info['appVersion'] ?>" alt="Loading image">
                </div>

            </div>
        </div>
        <div id="page_content" class="left-margin-remove-small" ng-if="!page_access && logged">
            <div ng-if="denied_page_switch" ng-include="index_resources.denied_url"></div>
        </div>

        <div ng-if="!logged && !denied_page_switch" >
            <div ng-include="index_resources.login_recommended_url" onload="login_init()"></div>
        </div>

        <!-- cart init -->
        <div class="uk-hidden shopping-cart-content" ng-include="'templates/app/body-parts/shopping-cart.html?version=((AppVersion))'" onload="load_cart()" ng-if="ecommerce_mode && ecommerce_cart_switch && content_loading_permission"></div>


        <div>
            <ng-include src="'templates/app/body-parts/footer.html'" onload="footer_init()" ng-if="content_loading_permission"></ng-include>
        </div>

        <div  id="footer" class="uk-hidden uk-margin-top" ng-if="basic_info.software_info.footer_mark.active && ecommerce_mode">
            <a target="_blank" href="((basic_info.software_info.footer_mark.link))">((basic_info.software_info.footer_mark.mark))</a>
        </div>


        <!-- message box error -->
        <div class="md-card message-box uk-hidden-small hidden-print" >
            <i class="material-icons message-box-close md-icon">close</i>
            <div class="md-card-content">

            </div>
        </div>
        <div class="footer-informer hidden-print">
            <div class="content">

            </div>

        </div>

        <div id="page_video_modal" class="uk-modal hidden-print">
            <div class="uk-modal-dialog">
                <button type="button" class="uk-modal-close uk-close"></button>
                <div class="md-card-head md-bg-grey-900 about-page-video-box">
                    <div class="uk-cover  uk-height-1-1 transform-origin-50">
                        <iframe width="100%" src="about:blank" frameborder="0" allowfullscreen style="max-height:100%;min-height: 300px" title="Brand video player"></iframe width="100">
                    </div>
                </div>

            </div>
        </div>


        <script type="process-template" class="process-template">
            <i class="material-icons close-button">close</i>
            <div class="download-process display-table">
                <div class="display-table-row">
                    <div class="display-table-cell display-table-cell-nowrap">{{file_name}} downloading </div>
                    <div class="display-table-cell display-table-cell-full">
                        <div class="uk-progress uk-progress-striped uk-active uk-margin-remove">
                            <div class="uk-progress-bar" style="width: 0%;"><span>0</span>%</div>
                        </div>
                    </div>

                </div>
            </div>
        </script>

        <script type="offline-symbol" class="offline-pin-symbol">
            <li class="offline-symbol"><a data-uk-tooltip="" title="Offline activated" class="user_action_icon allow-offline"><i class="material-icons md-24 md-light">offline_pin</i></a></li>
        </script>
        <script>
            var AppVersion = <?php echo $software_info['appVersion'] ?>;
        </script>

        <?php
            echo "<script> let offline_switch = $software_offline_switch;  </script>";
        ?>

        <?php if ($service_worker):?>
            <script>
                if("serviceWorker" in navigator){
                    navigator.serviceWorker.ready.then( registration => {
                        <?php if ($compress): ?>
                        /// initial load
                        var js_element = document.createElement("script");
                        js_element.src =  "static/app/assets/js/index.js?version="+AppVersion;
                        var body = document.getElementsByTagName('body')[0];
                        body.appendChild(js_element);
                        <?php endif; ?>
                        /// initial load end

                    });

                    navigator.serviceWorker.register("<?php echo $web_site_hand_shack->customer_id; ?>-sw.js")
                        .then(function (reg) {
                            console.log("Service worker registered");


                        }).catch(function (result) {
                        console.log("Service worker registration failed");
                        console.log(result);
                    });
                }
            </script>
        <?php endif;?>

        <?php if(!$compress):?>

        <!-- common functions -->

        <script src="static/app/assets/js/common.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/js_jquery.scrollTo-min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <!-- uikit functions -->
        <script src="static/app/assets/js/uikit_custom.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <!-- altair common functions/helpers -->
        <script src="static/app/assets/js/altair_admin_common.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <!-- plugins -->
        <script src="static/app/assets/js/custom/uikit_fileinput.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/bower_components/jquery-ui/jquery-ui.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/angular.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/angular-route.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/angular-sanitize.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/functions.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/custom.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/plugins/JsStore-master/dist/jsstore.worker.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/plugins/JsStore-master/dist/jsstore.min.js?version=<?php echo $software_info['appVersion'] ?>"></script>
        <script src="static/app/assets/js/app.js?version=<?php echo $software_info['appVersion'] ?>"></script>

        <?php elseif (!$service_worker and $compress):?>
        <script>

            /// initial load
            var js_element = document.createElement("script");
            js_element.src =  "static/app/assets/js/index.js?version="+AppVersion;
            var body = document.getElementsByTagName('body')[0];
            body.appendChild(js_element);
        </script>

        <?php endif ?>
        <style class="dynamic-class"></style>
    </body>
</html>
