var base_path = '';
var template_dir = base_path+"templates/app/pages/";
var template_script_dir = base_path+"static/app/assets/js/ng-pages/";
var static_dir = "static/app/assets/";
var app = angular.module("heeshab",["ngRoute","ngSanitize"]);


/// url key for find location / keyword like /home and page is html file for which is content of this page
var urls = {
    home:{"url":"/","page":"home","controllers":["home","data-table"]},
    test:{"url":"/test","page":"test"},
    home2:{"url":"/home","page":"home","controllers":["home","data-table"]},
    home3:{"url":"/index","page":"home","controllers":["home","data-table"]},
    customer_support:{"url":"/customer-support","page":"customer-support","controllers":['customer-support','customer-home']},
    customer_bulk_push_pull:{"url":"/customer-bulk-push-pull","page":"customer-bulk-push-pull","controllers":["customer-bulk-push-pull","data-table"]},
    system_notification_settings:{"url":"/system-notification-settings","page":"system-notification-settings"},
    logout:{"url":"/logout","page":"logout"},
    not_found:{"url":"/404","page":"404"},
    offline:{"url":"/offline","page":"offline"},
    undefined_branch:{"url":"/branch-error","page":"branch-error"},
    login:{"url":"/login","page":"login"},
    initiate:{"url":"/initiate","page":"initiate"},
    support:{"url":"/support","page":"customer-home"},
    import_items:{"url":"/import-items","page":"import-items"},
    import_opening_stock:{"url":"/import-opening-stock","page":"import-opening-stock"},
    import_customers:{"url":"/import-customers","page":"import-customers"},
    import_vendors:{"url":"/import-vendors","page":"import-vendors"},
    import_bank_cash:{"url":"/import-bank-cash","page":"import-bank-cash"},
    import_chart_of_accounts:{"url":"/import-chart-of-accounts","page":"import-chart-of-accounts"},
    pwa_configuration:{"url":"/pwa-configuration","page":"pwa-configuration"},
    add_controller:{"url":"/add-controller/:controller_type/:reference_id?","page":"add-controller"},
    profile:{"url":"/profile/:member_id","page":"profile"},
    recognition_slip:{"url":"/recognition-slip/:member_id","page":"recognition-slip"},
    edit_profile:{"url":"/edit-profile/:user_id","page":"edit-profile"},
    login_info_helper:{"url":"/login-info-helper","page":"login-info-helper"},
    controllers:{"url":"/handlers/:controller_type?/:reference_id?","page":"handlers"},
    add_item:{"url":"/add-item","page":"add-item"},
    sale_representative_location:{"url":"/sale-representative-location","page":"sale-representative-location"},
    user_location_activity:{"url":"/user-location-activity","page":"user-location-activity"},

    item:{"url":"/item/:item_id","page":"item"},
    edit_item:{"url":"/edit-item/:item_id","page":"edit-item"},
    add_service:{"url":"/add-service","page":"add-service"},
    service:{"url":"/service/:id","page":"service"},
    edit_service:{"url":"/edit-service/:id","page":"edit-service"},
    settings:{"url":"/settings","page":"settings"},
    items:{"url":"/items","page":"data-table"},

    vendors:{"url":"/vendors","page":"data-table"},
    customers:{"url":"/customers","page":"data-table"},
    distributors:{"url":"/distributors","page":"data-table"},
    companies:{"url":"/companies","page":"data-table"},
    transports:{"url":"/transports","page":"data-table"},
    bank_cashes:{"url":"/bank-cashes","page":"data-table"},
    branch_items:{"url":"/branch-items","page":"data-table"},
    manufacture_templates:{"url":"/manufacture-templates","page":"data-table"},
    ware_house_items:{"url":"/warehouse-items/:ware_house_id?","page":"data-table"},
    recognition_slips:{"url":"/recognition-slips","page":"data-table"},
    special_items:{"url":"/special-items","page":"data-table"},
    branch_bank_cashes:{"url":"/branch-bank-cashes","page":"data-table"},
    appointments:{"url":"/appointments","page":"data-table"},
    contact_requests:{"url":"/contact-requests","page":"data-table"},
    dynamic_report_templates:{"url":"/dynamic-report-templates","page":"data-table"},
    bank_reconciliations:{"url":"/payment-reconciliations","page":"data-table"},
    mobile_bank_reconciliations:{"url":"/mobile-bank-reconciliations","page":"data-table"},
    business_categories:{"url":"/business-categories","page":"data-table"},
    accounts_maps:{"url":"/accounts-maps","page":"data-table"},
    accounts_categories:{"url":"/accounts-categories","page":"data-table"},
    dynamic_page_manager:{"url":"/dynamic-page-manager","page":"data-table"},
    video_manager:{"url":"/video-manager","page":"data-table"},
    services:{"url":"/services","page":"data-table"},
    sms_logs:{"url":"/sms-logs","page":"sms-logs"},
    batch_maker:{"url":"/batch-maker","page":"data-table"},
    forgot_password:{"url":"/forgot-password","page":"forgot-password"},
    construction_mode:{"url":"/construction-mode","page":"construction-mode"},
    account_source:{"url":"/account-source/:id?","page":"account-source"},
    document_source:{"url":"/document-source","page":"document-source"},
    mapping:{"url":"/mapping/:id?","page":"mapping"},
    invoice:{"url":"/invoice/:document_sub_type?/:document_id?/:public_view?/:from_main_db?/:with_delete?","page":"document"},
    bill:{"url":"/bill/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    receipt:{"url":"/receipt/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    transfer:{"url":"/transfer/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    sms:{"url":"/sms/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    manufacture:{"url":"/manufacture/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    requisition:{"url":"/requisition/:document_sub_type?/:document_id?/:public_view?/:from_main_db?/:with_delete?","page":"document"},
    add_vendor:{"url":"/add-vendor","page":"add-customer-vendor"},
    add_customer:{"url":"/add-customer","page":"add-customer-vendor"},
    add_distributor:{"url":"/add-distributor","page":"add-distributor"},
    add_company:{"url":"/add-company/:referral_token?","page":"add-customer-vendor"},
    customer_registration:{"url":"/registration/:referral_token?","page":"add-customer-vendor"},
    vendor:{"url":"/vendor/:member_id","page":"customer-vendor"},
    customer:{"url":"/customer/:member_id","page":"customer-vendor"},
    distributor:{"url":"/distributor/:member_id","page":"distributor"},
    company:{"url":"/company/:member_id","page":"customer-vendor"},
    edit_vendor:{"url":"/edit-vendor/:user_id","page":"edit-customer-vendor"},
    edit_customer:{"url":"/edit-customer/:user_id","page":"edit-customer-vendor"},
    edit_distributor:{"url":"/edit-distributor/:user_id","page":"edit-distributor"},
    edit_company:{"url":"/edit-company/:user_id","page":"edit-customer-vendor"},
    tree:{"url":"/network/:user_id?","page":"tree"},
    activities:{"url":"/activities","page":"activities"},
    edit_bank_cash:{"url":"/edit-bank-cash/:bank_cash_id","page":"edit-bank-cash"},
    bank_cash:{"url":"/bank-cash/:bank_cash_id","page":"bank-cash"},
    report_generate:{"url":"/report-generate","page":"report-generate"},
    add_branch:{"url":"/add-branch/:type","page":"add-branch"},
    edit_branch:{"url":"/edit-branch/:branch_id","page":"edit-branch"},

    add_store:{"url":"/add-store/:reference_id?","page":"add-store"},
    edit_store:{"url":"/edit-store/:store_id","page":"edit-store"},
    store:{"url":"/store/:member_id","page":"store"},

    edit_show_room:{"url":"/edit-show-room/:show_room_id","page":"edit-show-room"},
    edit_my_company:{"url":"/edit-my-company/:branch_id","page":"edit-branch"},
    branch:{"url":"/branch/:type/:member_id","page":"branch"},
    show_room:{"url":"/show-room/:member_id","page":"show-room"},
    branches:{"url":"/branches/:type","page":"branches"},
    stores:{"url":"/stores/:reference_id?","page":"stores"},
    show_rooms:{"url":"/show-rooms","page":"show-rooms"},
    add_transport:{"url":"/add-transport","page":"add-transport"},
    edit_transport:{"url":"/edit-transport/:transport_id","page":"edit-transport"},
    transport:{"url":"/transport/:member_id","page":"transport"},
    add_special_item:{"url":"/add-special-item","page":"add-special-item"},
    edit_special_item:{"url":"/edit-special-item/:special_item_id","page":"edit-special-item"},
    special_item:{"url":"/special-item/:member_id","page":"special-item"},
    dynamic_report_maker:{"url":"/dynamic-report-maker/","page":"dynamic-report-maker"},
    report:{"url":"/report/:report_id","page":"report"},
    payment_reducer:{"url":"/payment-reducer","page":"payment-reducer"},
    notification_templates:{"url":"/notification-templates","page":"notification-templates"},
    mail_templates:{"url":"/mail-templates","page":"mail-templates"},
    sms_templates:{"url":"/sms-templates","page":"sms-templates"},
    edit_dynamic_report_template:{"url":"/edit-dynamic-report-template/:report_id","page":"edit-dynamic-report-template"},
    switch_site:{"url":"/switch-site/:token","page":"switch-site"},
    db_settings:{"url":"/db-settings/:company_id","page":"db-settings"},
    payments:{"url":"/payments/:document_sub_type?/:document_id?","page":"document"},
    corns:{"url":"/crons/:cron_type?","page":"crons"},
    self_corns:{"url":"/crons/:company_id?/:cron_type?","page":"crons"},
    notifications:{"url":"/notifications/:type?","page":"notifications"},
    pos:{"url":"/pos/:layout?","page":"pos"},
    sale_order:{"url":"/sale-order/:layout?","page":"sale-order"},
    pos_print:{"url":"/pos-print/:order_id","page":"pos-print"},
    about_page_settings:{"url":"/about-page-settings","page":"about-page-settings"},
    add_business_category:{"url":"/add-business-category","page":"add-business-category"},
    edit_business_category:{"url":"/edit-business-category/:id","page":"edit-business-category"},
    my_company:{"url":"/my-company/:member_id?","page":"my-company"},
    user_settings:{"url":"/user-settings","page":"user-settings"},
    add_accounts_map:{"url":"/add-accounts-map","page":"add-accounts-map"},
    edit_accounts_map:{"url":"/edit-accounts-map/:id","page":"edit-accounts-map"},
    add_accounts_category:{"url":"/add-accounts-category","page":"add-accounts-category"},
    edit_accounts_category:{"url":"/edit-accounts-category/:id","page":"edit-accounts-category"},
    reports:{"url":"/reports","page":"reports"},
    profit_and_loss_report:{"url":"/profit-and-loss-report/:transactions_type?/:start_date?/:end_date?/:branch_id?","page":"profit-and-loss-report"},
    balance_sheet:{"url":"/balance-sheet-report","page":"balance-sheet-report"},
    transactions_report:{"url":"/transactions-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"transactions-report"},
    sales_taxes_report:{"url":"/sales-tax-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"sales-tax-report","controllers":['sales-tax-report','transactions-report']},
    customer_statement_report:{"url":"/customer-statement-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"customer-statement-report","controllers":['customer-statement-report','transactions-report']},
    supplier_statement_report:{"url":"/supplier-statement-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"supplier-statement-report","controllers":['supplier-statement-report','transactions-report']},
    stock_transactions_report:{"url":"/stock-transactions-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"stock-transactions-report"},
    income_by_customer_report:{"url":"/income-by-customer-report","page":"income-by-customer-report"},
    expense_by_vendor_report:{"url":"/expense-by-vendor-report","page":"income-by-customer-report"},
    trial_balance_report:{"url":"/trial-balance-report","page":"trial-balance-report"},
    cash_flow_report:{"url":"/cash-flow-report","page":"cash-flow-report"},
    chart_of_accounts:{"url":"/chart-of-accounts/:id?","page":"chart-of-accounts"},
    chart_of_accounts_settings:{"url":"/chart-of-accounts/settings/:id?","page":"chart-of-accounts-settings"},
    domain_adjustment:{"url":"/domain-adjustment","page":"domain-adjustment"},
    balance_sheet_template_adjustment:{"url":"/balance-sheet-template-adjustment","page":"balance-sheet-template-adjustment"},
    cash_flow_template_adjustment:{"url":"/cash-flow-template-adjustment","page":"cash-flow-template-adjustment"},
    voucher_accounts_mask:{"url":"/voucher-accounts-mask/:business_type_id","page":"voucher-accounts-mask"},
    account_balances_report:{"url":"/account-balances-report","page":"account-balances-report"},
    cash_book_report:{"url":"/cash-book-report","page":"cash-book-report"},
    item_barcode_report:{"url":"/item-barcode-report","page":"item-barcode-report"},
    add_new_dynamic_page:{"url":"/add-new-dynamic-page","page":"add-new-dynamic-page"},
    edit_dynamic_page:{"url":"/edit-dynamic-page/:id","page":"edit-dynamic-page"},
    add_new_video:{"url":"/add-new-video","page":"add-new-video"},
    edit_video:{"url":"/edit-video/:id","page":"edit-video"},
    sale_report:{"url":"/sales-report/:report_type","page":"sales-report","controllers":["sales-report","sale-report","customer-sale-report","service-sale-report"]},
    patient_report:{"url":"/patient-report/:report_type","page":"patient-report","controllers":["patient-report","patient-statement-report","new-patient-statement-report","patient-therapy-report"]},
    customer_balance_report:{"url":"/customer-balance-report","page":"customer-balance-report"},
    supplier_balance_report:{"url":"/supplier-balance-report","page":"supplier-balance-report"},
    sale_delete_report:{"url":"/sales-delete-report","page":"sales-delete-report"},
    customer_report:{"url":"/customer-report","page":"customer-report"},
    vendor_report:{"url":"/vendor-report","page":"vendor-report"},
    transfer_report:{"url":"/transfer-report","page":"transfer-report"},
    receive_report:{"url":"/receive-report","page":"receive-report"},
    damage_out_report:{"url":"/damage-out-report","page":"damage-out-report"},
    sale_return_report:{"url":"/sales-return-report","page":"sales-return-report"},
    undelivered_report:{"url":"/undelivered-report","page":"undelivered-report"},
    average_sale_report:{"url":"/average-sales-report","page":"average-sales-report"},
    delete_report:{"url":"/delete-report","page":"delete-report"},
    route_history_report:{"url":"/route-history-report","page":"route-history-report"},
    logged_device_report:{"url":"/logged-device-report","page":"logged-device-report"},
    delivered_report:{"url":"/delivered-report","page":"delivered-report"},
    promotion_delivered_report:{"url":"/promotion-delivered-report","page":"promotion-delivered-report"},
    promotion_item_report:{"url":"/promotion-item-report","page":"promotion-item-report"},
    stock_in_report:{"url":"/stock-in-report","page":"stock-in-report"},
    audit_report:{"url":"/audit-report","page":"audit-report"},
    document_note_report:{"url":"/document-note-report","page":"document-note-report"},
    stock_in_delete_report:{"url":"/stock-in-delete-report","page":"stock-in-delete-report"},
    delivered_delete_report:{"url":"/delivered-delete-report","page":"delivered-delete-report"},
    stock_out_report:{"url":"/stock-out-report","page":"stock-out-report"},
    sale_recognition_report:{"url":"/sales-recognition-report","page":"sales-recognition-report"},
    stock_increment_report:{"url":"/stock-increment-report","page":"stock-increment-report"},
    bank_cash_transfer_report:{"url":"/bank-cash-transfer-report","page":"bank-cash-transfer-report"},
    stock_report:{"url":"/stock-report/:stock_sort?/:stock_sort_order?/:rate_sort?/:rate_sort_order?","page":"stock-report"},
    item_report:{"url":"/item-report","page":"item-report"},
    local_purchase_report:{"url":"/local-purchase-report","page":"local-purchase-report"},
    document_elements_in_accounts:{"url":"/document-elements-in-accounts/:business_type_id","page":"document-elements-in-accounts"},
    accounts_mask:{"url":"/accounts-mask/:business_type_id","page":"accounts-mask"},
    app_activation:{"url":"/app-activation","page":"app-activation"},
    manufacture_template:{"url":"/manufacture-template","page":"manufacture-template"},
    add_manufacture_template:{"url":"/add-manufacture-template","page":"add-manufacture-template"},
    edit_manufacture_template:{"url":"/edit-manufacture-template/:id","page":"edit-manufacture-template"},
    manufacture_temaplate:{"url":"/manufacture-template/:id","page":"manufacture-template"},

    add_courier_pricing_rule:{"url":"/add-courier-pricing-rule","page":"add-courier-pricing-rule"},
    edit_courier_pricing_rule:{"url":"/edit-courier-pricing-rule/:id","page":"edit-courier-pricing-rule"},
    courier_pricing_rules:{"url":"/courier-pricing-rules","page":"data-table"},
    courier_pricing_rule:{"url":"/courier-pricing-rule/:id","page":"courier-pricing-rule"},


    add_courier:{"url":"/add-courier","page":"add-courier"},
    edit_courier:{"url":"/edit-courier/:id","page":"edit-courier"},
    courier:{"url":"/courier/:id","page":"courier"},
    couriers:{"url":"/couriers","page":"data-table"},


    product_sections:{"url":"/product-sections","page":"data-table"},
    add_product_section:{"url":"/add-product-section","page":"add-product-section"},
    product_section:{"url":"/product-section/:id","page":"product-section"},
    edit_product_section:{"url":"/edit-product-section/:id","page":"edit-product-section"},


    product_section_blocks:{"url":"/product-section-blocks/:section_id","page":"data-table"},
    add_product_section_block:{"url":"/add-product-section-block/:section_id","page":"add-product-section-block"},
    product_section_block:{"url":"/product-section-block/:id","page":"product-section-block"},
    edit_product_section_block:{"url":"/edit-product-section-block/:id","page":"edit-product-section-block"},


    footer_section_sorting:{"url":"/footer-section-sorting/:id","page":"footer-section-sorting"},
    section_sorting:{"url":"/section-sorting","page":"section-sorting"},
    section_block_sorting:{"url":"/section-block-sorting/:id","page":"section-block-sorting"},

    add_slider:{"url":"/add-slider","page":"add-slider"},
    slider:{"url":"/slider/:id","page":"slider"},
    edit_slider:{"url":"/edit-slider/:id","page":"edit-slider"},
    sliders:{"url":"/sliders","page":"data-table"},
    slider_sorting:{"url":"/slider-sorting/:id","page":"slider-sorting"},

    dynamic_page:{"url":"/dynamic-page/:id","page":"dynamic-page"},
    add_footer_section:{"url":"/add-footer-section","page":"add-footer-section"},
    footer_section:{"url":"/footer-section/:id","page":"footer-section"},
    edit_footer_section:{"url":"/edit-footer-section/:id","page":"edit-footer-section"},
    footer_sections:{"url":"/footer-sections","page":"data-table"},

    shopping:{"url":"/shopping","page":"shopping"},
};


app.config(['$interpolateProvider','$routeProvider','$locationProvider','$httpProvider','$controllerProvider',function($interpolateProvider,$routeProvider,$locationProvider,$httpProvider,$controllerProvider) {
    $interpolateProvider.startSymbol('((');
    $interpolateProvider.endSymbol('))');

    // $httpProvider.defaults.headers.common['Cache-Control'] = 'no-store, no-cache, must-revalidate, proxy-revalidate, max-age=0';
    // $httpProvider.defaults.headers.common['Pragma'] = 'no-cache';
    // $httpProvider.defaults.headers.common['Expires'] = 0;

    $locationProvider.html5Mode(true);
    //provider for csft token security reason
    $httpProvider.defaults.xsrfCookieName = 'csrftoken';
    $httpProvider.defaults.xsrfHeaderName = 'X-CSRFToken';

    app.register =
    {
        controller: $controllerProvider.register,
    };

    //single page development
    for (let url_info in urls){
        let url = urls[url_info].url;
        let page = urls[url_info].page;

        $routeProvider
            .when(url, {
                templateUrl : template_dir+page+".html?version="+AppVersion,
                resolve:{
                    script_load:function () {
                        return new Promise(function (resolve,reject) {
                            let list_of_script = [template_script_dir+page+".js"];
                            if (urls[url_info].controllers !== undefined){
                                list_of_script = [];
                                for (let controller_name of urls[url_info].controllers){
                                    list_of_script.push(template_script_dir+controller_name+".js")
                                }
                            }

                            Models.multiple_script_loader(list_of_script,function () {
                                resolve();
                            });
                        })
                    }
                }
            })
    }
    $routeProvider
    .otherwise(urls.not_found.url,{
        redirect: urls.not_found.page
    });
}]);

app.run(['$rootScope','$location',function ($rootScope,$location) {
   $rootScope.currency = "৳";
   $rootScope.AppVersion = AppVersion;
    $rootScope.cart_switch = 0;
   $rootScope.site_logo = "static/app/assets/img/default/logo.png?version="+AppVersion;
   $rootScope.rows = [];
   $rootScope.require = function(){

   };
   $rootScope.error_page = function(){
        let url = "/404";
        $location.path(url);
    };
   $rootScope.bag_switch = function(){
       $(".cart").toggleClass("cart-hidden");
   };
   $rootScope.bag_open = function(){
       $(".cart").removeClass("cart-hidden");
   };

    $rootScope.branch_selectize_hidden = function () {
        $(".sidebar_actions").addClass("uk-hidden");
    };

    $rootScope.branch_selectize_visible = function () {
        $(".sidebar_actions").removeClass("uk-hidden");
    };


   $rootScope.registration_complete = 0;
   $rootScope.rows_load = function(){};
   $rootScope.stores = [];
   $rootScope.basic_info = undefined;
   $rootScope.main_menus = undefined;
   $rootScope.reload = function () {
        window.location = window.location.href;
   };

   $rootScope.previous_page = function () {
        window.history.back();
   };

   $rootScope.menu_called = 0;
   $rootScope.page_access = 1;
   $rootScope.logged = 1;
   $rootScope.denied_page_switch = 0;
   $rootScope.notification_switch = 0;
   $rootScope.total_notification = 0;
   $rootScope.notification_signal = 1;

   $rootScope.branch_undo_switch = 0;
   $rootScope.previous_page_url = "";
   $rootScope.redirectable_url = "";
   $rootScope.ecommerce_mode = 1;
   $rootScope.notification_informer = function () {}
   $rootScope.index_resources = {
       nav_url:'templates/app/body-parts/nav.html?version='+AppVersion,
       search_bar_url:'templates/app/body-parts/search-bar.html?version='+AppVersion,
       main_header_url:'templates/app/body-parts/main-header.html?version='+AppVersion,
       main_menu_url:'templates/app/body-parts/main-menu.html?version='+AppVersion,
       loading_image_url:'static/app/assets/img/spinners/dotted.gif?version='+AppVersion,
       denied_url:'templates/app/pages/505.html?version='+AppVersion,
       login_recommended_url:'templates/app/pages/login-recommend.html?version='+AppVersion,
       ecommerce_category:'templates/app/body-parts/ecommerce-category.html?version='+AppVersion,
       ecommerce_search_bar:'templates/app/body-parts/ecommerce-search-bar.html?version='+AppVersion,
   };

   $rootScope.active_status_action = function (exclude_pages=null) {
       let result = true;
       if ($rootScope.logged_user_type !== 'system_designer' && $rootScope.logged_user_type && Models.software_setting_by_key('app_active_status',$rootScope) == 3){
           let free_pages = ['login','logout'];
           if (exclude_pages){
               free_pages = exclude_pages;
           }
           if (free_pages.indexOf(Models.page_name($location)) === -1){
               window.location = 'suspend-domain.php';
               result = false;
           }
       }
       return result;
   };

}]);

app.filter('range', [function() {
  return function(input, total) {
    total = parseInt(total);

    for (let i=0; i<total; i++) {
        if (i>0){
            input.push(i);
        }

    }

    return input;
  };
}]);

app.filter('if', [function() {
  return function(input, result, comparism='',else_result) {
      if (comparism !== ""){
          if (input==comparism) {
              return result;
          }
          else{
              return else_result;
          }
      }
      else{
          if(input){
              return result;
          }
          else{
              return else_result;
          }
      }
  };
}]);

app.filter('item_size', [function() {
  return function(input,sizes) {
      let size = Models.filter_in_array(sizes || [],{branch_item_size_id:input});
      if (size){
          return size.size || 'Unknown';
      }
      else{
          return "Unknown";
      }

  };
}]);

app.filter('time', [function() {
  return function(input) {
      return moment(input).format("MMMM Do YYYY, h:mm:ss a");
  };
}]);

app.filter('activity_icon', ['$rootScope',function($rootScope) {
  return function(input) {
      let type_of_activities = $rootScope.type_of_activities;
      if (type_of_activities !== undefined){
          let filter = Models.custom_filter(type_of_activities,"label",input);
          if(filter !== undefined){
              return filter.icon;
          }
      }
  };
}]);

app.filter('activity_template', ['$rootScope',function($rootScope) {
  return function(input) {
        return Models.activity_template(input,$rootScope);
  };
}]);

app.filter('controller_type_name', ['$rootScope',function($rootScope) {
  return function(input) {
        let id_type_name = Models.id_type_name(input,$rootScope);
        let text = Models.readable_text(id_type_name);
        return text;
  };
}]);

app.filter('activate_worker', ['$rootScope',function($rootScope) {
  return function(input, result="",else_result="") {
      let activate_worker_id = Models.activate_worker_id($rootScope);
      if (activate_worker_id === input){
          return result;
      }
      else{
          return else_result;
      }
  };
}]);

app.filter('default', [function() {
  return function(input, result) {
      if (input === undefined){
          return result
      }
  };
}]);
app.filter('line_total', function() {
    return function(input, objects,key_name) {
        let item = Models.custom_filter(objects,key_name,input);
        if(item !== undefined){
            let price = Models.amount(item.selling_price * item.quantity);
            return price;
        }
        else{
            return 0;
        }

    };
});
app.filter('line_quantity', function() {
    return function(input, objects,key_name) {
        let item = Models.custom_filter(objects,key_name,input);
        if(item !== undefined){
            return item.quantity;
        }
        else{
            return 0;
        }

    };
});

app.filter('net_stock', function() {
    return function(item_id,stock, cart) {
        let item_info = Models.filter_in_array(cart,{item_id:item_id});
        if (item_info){
            let reserve = item_info.quantity;
            let net_quantity = stock - reserve;
            return net_quantity;
        }
        else{
            return stock;
        }

    };
});

app.filter('object_line_total', [function() {
  return function(input) {
      let item = input;
      let price = item.price;
      let sale = item.sale;
      let vat = item.vat;
      let quantity = item.quantity;

      //for gather rice grand total
      let line_total = 0;
      if (item.sale){
          line_total = item.sale*item.quantity;
      }
      else{
          line_total = item.price*item.quantity;
      }
      let line_vat = line_total*(vat/100);
      let line_total_with_vat = line_total+line_vat;
      return line_total_with_vat;

  };
}]);

app.filter('object_exist', function() {
    return function(input, objects,key_name, result = 0,else_result='not found') {
        let item = Models.custom_filter(objects,key_name,input);
        if (item !== undefined){
            if (result){
                return result;
            }
            else{
                return item;
            }
        }
        else{
            return else_result;
        }

    };
});

app.filter('point', ['$rootScope',function($rootScope) {
  return function(input,quantity=0) {
      return  Models.point_maker($rootScope,input,quantity);
  };
}]);

app.filter('user_tooltip', function() {
    return function(input) {
        let html = $(".user-tooltip").html();
        let compile = Handlebars.compile(html)(input);
        return compile;
    };
});
app.filter('readable_text', function() {
    return function(input) {
        return Models.readable_text(input);
    };
});

app.filter('readable_number', function() {
    return function(input,fraction_digit) {
        input = input || 0;
        return Models.readable_number(input,fraction_digit);
    };
});
app.filter('image_type_by_block', [function() {
    return function(input) {
        return Models.image_type_by_block(input);
    };
}]);
app.filter('branch_item_size_id', function() {
    return function(branch_item_id,sizes,cart_items) {

        let branch_item_size_id = 0;
        let cart_item = Models.filter_in_array(cart_items,{branch_item_id:branch_item_id});
        if (cart_item){
            branch_item_size_id = cart_item.branch_item_size_id;
        }
        else if (sizes.length) {
            branch_item_size_id = sizes[0].branch_item_size_id;
        }
        return branch_item_size_id;

    };
});



app.directive("stalks",function () {
    let template  = ""+
        "<ul ng-if=\"stalk.stalk.length>0\">\n" +
        '<li data-info="((stalk))" ng-repeat="stalk in stalk.stalk">'+
        '<div class="tree-user">'+
        '<a class="" href="network/((stalk.user_id))" data-uk-tooltip="{pos:\'right\'}" title="((stalk | user_tooltip))">'+
        '<img src="((stalk.image))">'+
        '<span>((stalk.name))</span>'+
        '</a>'+
        '</div>'+
        '<!-- directive: stalks -->'+
        '</li>'+
        "</ul>\n";
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});
app.service('service',['$rootScope',function ($rootScope) {
    this.basic_info = {};
    this.set_basic_info = function () {
        $rootScope.$emit("set_basic_info");
        this.basic_info = $rootScope.basic_info;
    };
    this.get_basic_info = function () {
        return this.basic_info;
    };

    this.main_menu_reload = function () {
        $rootScope.$emit("main_menu_reload");
    };



}]);


app.directive("subMenus",function () {
    let template  = ''+
        '<ul ng-if="menu.menus.length>0">\n' +
        '<li title="((menu.menu_name))" ng-repeat="menu in menu.menus " >\n' +
        '<a href="((menu.link))">\n' +
        '<span class="menu_title">((menu.menu_name))</span>\n' +
        '</a>\n' +
        '\n' +
        '<!-- directive: sub-menus -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

app.directive("subTree",function () {
    let template  = ''+
        '<ul ng-if="item.tree.length>0">\n' +
        '<li id="((item.id))" ng-repeat="item in item.tree " >\n' +
        '((item.menu_name))\n' +
        '<!-- directive: sub-tree -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});
app.directive("subPartsTree",function () {
    let template  = ''+
        '<ul ng-if="item.tree.length>0">\n' +
        '<li id="((item.id))" ng-repeat="item in item.tree " >\n' +
        '((item.name))\n' +
        '<!-- directive: sub-parts-tree -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

app.directive("subCategories",function () {
    let template  = ''+
        '<ul ng-if="category.categories.length>0">\n' +
        '<li id="((category.id))" ng-repeat="category in category.categories " >\n' +
        '((category.name))\n' +
        '<!-- directive: sub-categories -->' +
        '</li>\n' +
        '</ul>\n';
    return {
        restrict : "M",
        replace : true,
        template : template
    };
});
/// sub document source
app.directive("subDocumentSource",function () {
    let template = '<ul class="md-list md-list-addon" data-uk-sortable="{group:\'connected-group\'}">\n' +
        '                        <li id="((source.id))" ng-repeat="source in source.children">\n' +
        '                            <div class="md-list-addon-element sortable-handler" ng-bind-html="source.icon">\n' +
        '\n' +
        '                            </div>\n' +
        '                            <div class="md-list-content">\n' +
        '                                <span class="md-list-heading">((source.name))</span>\n' +
        '                                <span class="uk-text-small uk-text-muted">((source.description))</span>\n' +
        '                            </div>\n' +
        '<!-- directive: sub-document-source -->' +
        '                        </li>\n' +
        '                    </ul>';

    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

//sub account source
app.directive("subAccountSource",function () {
    let template = '<ul class="md-list md-list-addon uk-sortable" data-uk-sortable="{group:\'connected-group\'}">\n' +
        '                        <li id="((source.id))" ng-repeat="source in source.children">\n' +
        '                            <div class="md-list-addon-element sortable-handler" ng-bind-html="source.icon">\n' +
        '\n' +
        '                            </div>\n' +
        '                            <div class="md-list-content">\n' +
        '                                <span class="md-list-heading">((source.name))</span>\n' +
        '                                <span class="uk-text-small uk-text-muted">((source.description))</span>\n' +
        '                            </div>\n' +
        '<!-- directive: sub-account-source -->' +
        '                        </li>\n' +
        '                    </ul>';

    return {
        restrict : "M",
        replace : true,
        template : template
    };
});

/// install or import collections
app.controller("install",['$scope','$http','$rootScope','service','$timeout',function ($scope,$http,$rootScope,service,$timeout) {
    let function_name = "installed_collections()";
    let extra_data = Models.retrive_request_object(function_name);
    let form_data = Models.form_data_maker("",extra_data);
    $scope.collections = [
    ];
    Models.$http($http,form_data,function (response,status) {
        let find_data = response.find_data;
        for(let collection in find_data){
            $scope.collections.push(find_data[collection]);

        }
    });

    ///upload new collection
    let  token = Models.csrftoken;
    let params = {
        request_type: "post",
        request_name: "upload_collection(request)",
        csrfmiddlewaretoken: token
    };
    Models.drug_drop_upload(params,function (response) {
        let new_data = response.new_collection;
        let collection_name = new_data.collection_name;
        let available = Models.find_index($scope.collections,"collection_name",collection_name);
        $scope.$apply(function () {
            if (available === -1) {
                $scope.collections.push(new_data);
            }else{
                $scope.collections[available] = new_data;
            }
        })
    });



}]);

// Page header to footer basic controller
app.controller("basic",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    let non_requirement_pages = [
        'profile',
        'login',
        'logout',
        "add-controller/system_designer",
        "forgot-password",
        "login-info-helper",
        "branch-error",
        "offline",
        "user-settings",
    ];

    let public_pages = [
        "index",
        "",
        "home",
        "registration",
        "customer",
        "company",
        "switch-site",
        "shopping",
    ];
    public_pages = public_pages.concat(non_requirement_pages);
    let branch_less_pages = [
        "index",
        "",
        "home",
        "branch",
        "add-branch",
        "add-controller/admin",
        "add-controller/worker",
        "add-customer",
        "edit-customer",
        "edit-vendor",
        "edit-company",
        "add-company",
        "company",
        "add-vendor",
        "add-transport",
        "edit-branch",
        "edit-profile",
        "branches",
        "branch-error",
        "add-special-item",
        "edit-special-item",
        "special-items",
        "special-item",
        "add-item",
        "edit-item",
        "items",
        "item",
        "registration",
        "customer",
        "vendor",
        "customers",
        "transports",
        "bank-reconciliations",
        "bank-cashes",
        "vendors",
        "handlers/worker",
        "handlers/admin",
        "reports",
        "initiate",
        "companies",
        "payment-reducer",
        "switch-site",
        "db-settings",
        "payments",
        "company_crons",
        "notification-templates",
        "mail-templates",
        "sms-templates",
        "sms-logs",
        "account-source",
        "document-source",
        "mapping",
        "manufacture-template"
    ];
    let initial_pages = [
        "add-controller/system_designer",
        "settings",
        "account-source",
        "document-source",
        "mapping",
        "handlers/system_designer",
        "activities",
        "profile",
    ];
    initial_pages = initial_pages.concat(branch_less_pages);



    $scope.non_requirement_pages = non_requirement_pages;
    $scope.public_pages = public_pages;
    $scope.initial_pages = initial_pages;
    $scope.branch_less_pages = branch_less_pages;

    $rootScope.document_switch = 0;
    $rootScope.shortcut_important_list_switch = 0;
    $scope.nav_switch = 1;
    $scope.main_header_switch = 0;
    $scope.main_menu_switch = 0;
    $scope.rootScope = $rootScope;
    $rootScope.category_switch = 0;

    $rootScope.category_slide_init = function(){
        Models.script_load("static/app/assets/js/ng-functions/category-tag.js",function () {
            Models.get_categories($http,$rootScope,function (categories) {
                $scope.$applyAsync(function () {
                    $rootScope.item_categories = categories;
                    $timeout(function () {
                        Models.css_load("static/app/assets/js/plugins/splide-4.1.3/dist/css/splide.min.css",function () {
                            Models.script_load("static/app/assets/js/plugins/splide-4.1.3/dist/js/splide.min.js",function () {
                                $timeout(function () {
                                    new Splide( '.splide',{
                                        autoWidth: true,
                                        pagination: false,
                                    } ).mount();

                                    $(".category-button").click(function () {
                                        $(".category-button").removeClass("uk-active");
                                        $(this).addClass("uk-active");
                                    });

                                    $("#ecommerce_category_bar").on("active.uk.sticky",function (e) {
                                        $("#ecommerce_category_bar").closest(".uk-sticky-placeholder").css("margin-bottom","0");
                                        $("#ecommerce_category_bar .pos-item-category-container").css("margin-left",$(".uk-navbar-brand").outerWidth());
                                    });

                                    $("#ecommerce_category_bar").on("inactive.uk.sticky",function (e) {
                                        $("#ecommerce_category_bar").closest(".uk-sticky-placeholder").css("margin-bottom","15px");
                                        $("#ecommerce_category_bar .pos-item-category-container").css("margin-left",0);
                                    });

                                    altair_uikit.reinitialize_grid_margin();



                                });
                            });
                        });
                    });
                });

            });
        });

    };
    $rootScope.ecommerce_serach_bar_init = function(){
        Models.custom_selectize(".category-selectize",{
            onInitialize:function () {
                let that = this;
                Models.script_load("static/app/assets/js/ng-functions/category-tag.js",function () {
                    Models.get_categories($http,$rootScope,function (categories) {
                        categories.forEach(function (item) {
                            item.label = item.tag;
                            item.value = item.id;
                            that.addOption(item);
                        });
                        that.setValue("","silent");
                    });

                });


            },
            plugins: [],
            onChange:function (value) {
                let search_instance = Models.get_selectize_instance("select.item-search-selectize");
                if (search_instance){
                    search_instance.clearOptions();
                }
            }
        });

        let item_search_options = {
            search:function (that,keyword,call_back=function () {}){
                let other = {
                    data:{
                        category_id:$(".category-selectize").val()
                    }
                };

                Models.request_sender($http,"get","item_keywords",function (response) {
                    if (response.data.length){
                        for (let item of response.data){
                            item.label = item.name;
                            item.value = item.name;
                            that.addOption(item);
                        }
                        if (keyword !== ""){
                            that.refreshOptions();
                        }

                        call_back();

                    }
                },["'"+keyword+"'"],other);
            }
        };

        Models.custom_selectize(".item-search-selectize",{
            onInitialize:function(){
                item_search_options.search(this,"")
            },
            plugins: ["restore_on_backspace"],
            onType:function (value) {
                item_search_options.search(this,value)

            },
        });

        $(".ecommerce-search-bar .md-top-bar").css("margin-left",$(".uk-navbar-brand").outerWidth());



    };

    $rootScope.footer_sections = [];
    $rootScope.dynamic_page_path = "";
    $rootScope.footer_init_permission_checker = function(){
        $scope.footer_switch = 0;
        if (!Models.logged_user_id($rootScope) || Models.logged_user_type($rootScope) === "customer"){
            $scope.footer_switch = 1;
        }
        let page_name = Models.page_name($location);
        if (page_name === "login" || page_name === "logout" || page_name === "order"){
            $scope.footer_switch = 0;
        }

        if (page_name === "shopping"){
            $scope.footer_switch = 1;
        }

        if ($scope.footer_switch){
            $("footer").removeClass("uk-hidden");
        }
        else{
            $("footer").addClass("uk-hidden");
        }

    };

    $rootScope.footer_init = function(){
        Models.request_sender($http,"get","footer_sections",function (response) {
            if (response.data.length){
                $rootScope.footer_sections = response.data;
                $timeout(function () {
                    $rootScope.footer_init_permission_checker();
                });
            }
        })
    };

    // When nav template data loaded
    $scope.nav_init = function(){
        $scope.main_header_switch = 1;
    };
    // When main header / logo and branch selector template data loaded
    $scope.main_header_init = function(){
        $scope.main_menu_switch = 1;
    };
    // When main menu template data loaded
    $scope.main_menu_init = function(){
        // altair_main_header.init();
        altair_helpers.full_screen();
        $scope.basic_info_init();

    };
    $scope.login_init = function(){
        $location.path("/login");
    };

    $rootScope.ecommerce_mode_checker = function(){
        if ($rootScope.logged_user_type === 'customer' || !$rootScope.logged_user_type){
            Models.css_load("static/app/assets/css/pages/ecommerce.css",function () {
                $("#page_content_inner").css("padding-top","50px");
                Models.init_requirement();
            });
            $rootScope.ecommerce_mode = 1;
        }
        else{
            $rootScope.ecommerce_mode = 0;
        }
    };

    $scope.basic_info_init = function(){
        $("#sidebar_main,#header_main,.message-box").removeClass("uk-hidden-small");
        $("#page_content").removeClass("left-margin-remove-small");
        $(".menu_section").addClass("uk-hidden");
        /// When default information available asynchronously
        // Models.estimate_storage(function (space) {
        //     Models.smart_informer(1,"Net storage is "+space+" MB");
        // });
        // console.log(result);


        Models.offline_db_init($scope,$http,function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function (data) {


                    let offline_settings = Models.user_setting_by_key("offline",$rootScope);

                    if (Models.connection){
                        Models.offline_connection.remove({
                            from:"server_responses",
                            where:{
                                method_name:'basic_info'
                            }
                        }).then(function (delete_rows) {
                            Models.offline_connection.insert({
                                into:"server_responses",
                                values:[
                                    {
                                        response:{
                                            status:1,
                                            messages:[],
                                            errors:[],
                                            data:{},
                                            basic_info:data
                                        },
                                        method_name:'basic_info'
                                    }
                                ]
                            }).then(function (inserted_rows) {
                                if (!inserted_rows){
                                    console.log("Basic info save failed");
                                }

                            })
                        });
                    }






                    let basic_info = data;
                    $rootScope.logged_user_type = Models.logged_user_type($rootScope);
                    $rootScope.engagement_switch = Models.software_setting_by_key("engagement",$rootScope);

                    if (!$rootScope.active_status_action()){
                        return;
                    }

                    if ($rootScope.logged_user_type !== 'customer'){
                        $rootScope.branch_selectize_visible();
                    }

                    if ($rootScope.logged_user_type === 'distributor' || $rootScope.logged_user_type === 'sale_representative'){
                        $rootScope.branch_selectize_hidden();
                    }

                    if ($rootScope.logged_user_type === 'customer' && $rootScope.engagement_switch){
                        Models.script_load("static/app/assets/js/ng-functions/push_pull_notification.js",function () {
                            PushPullNotification.init($http);
                        });
                    }
                    $rootScope.ecommerce_mode_checker();


                    // branch selectize for switch branch for admin/system designer/employee
                    $scope.deactive_branch = function(instance){
                        $rootScope.basic_info.logged_branch_id = undefined;
                        $rootScope.basic_info.logged_branch = undefined;
                        let software_info = basic_info.software_info;
                        $(".sidebar_logo img").attr("src",software_info.logo);
                        instance.setValue("","silent");
                        $route.reload();
                    };

                    // if multiple branch switch off . the branch selectize hidden
                    let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
                    if (!multiple_branch_setting){
                        $(".branch-selectize").addClass("uk-hidden");
                        $rootScope.branch_undo_switch = 0;
                    }
                    else{
                        $rootScope.branch_undo_switch = 1;
                    }

                    $(".branch-selectize").attr("data-default-value",basic_info.logged_branch_id);


                    Models.branch_finder($http,$rootScope,{
                        element:".branch-selectize",
                        onInitialize:function (instance) {
                            if ($rootScope.logged_user_type !== 'customer' && $rootScope.logged_user_type){
                                this.add_options(instance,data.branches);
                                $(document).on("click",".return-normal",function () {
                                    Models.request_sender($http,"other","deactivate_branch",function (response) {
                                        if (response.status){
                                            $scope.deactive_branch(instance);
                                        }
                                    })
                                });

                                let logged_branch_id = basic_info.logged_branch_id;

                                if (logged_branch_id !== undefined){
                                    instance.setValue(logged_branch_id,"silent");
                                    $timeout(function () {
                                        if ($rootScope.basic_info !== undefined && $rootScope.basic_info.logged_branch !== undefined){
                                            $(".sidebar_logo img").attr("src",$rootScope.basic_info.logged_branch.logo);
                                        }

                                    });

                                }
                                else{
                                    let last_activate_branch = basic_info.last_activate_branch;
                                    instance.setValue(last_activate_branch);
                                }
                            }

                        },
                        onChange:function (value,instance) {
                            if ($rootScope.logged_user_type !== 'customer'){
                                if ($rootScope.basic_info.logged_branch_id !== value){
                                    if (value !== ""){
                                        Models.request_sender($http,"other","activate_branch",function (response) {
                                            if (response.status){
                                                if (response.basic_info !== undefined){
                                                    $rootScope.basic_info = response.basic_info;

                                                }
                                                else{
                                                    Models.notify("Basic info not found when activate branch");
                                                }

                                                if ($rootScope.basic_info !== undefined && $rootScope.basic_info.logged_branch !== undefined){
                                                    $(".sidebar_logo img").attr("src",$rootScope.basic_info.logged_branch.logo);
                                                }

                                                let page_name = Models.page_name($location);
                                                if (page_name === "branch-error") {
                                                    $rootScope.previous_page();
                                                }
                                                else{
                                                    window.location = $location.path();
                                                }

                                                /// empty before branch wise data
                                                $rootScope.document_save_items = [];
                                                $rootScope.bank_cashes = undefined;

                                            }
                                            else{
                                                Models.notify("Activate failed");
                                            }
                                        },["'"+value+"'"]);
                                    }
                                    else{
                                        $scope.$applyAsync(function () {
                                            $scope.deactive_branch(instance);
                                        });

                                    }
                                }
                                else{
                                    if ($rootScope.basic_info !== undefined && $rootScope.basic_info.logged_branch !== undefined){
                                        $(".sidebar_logo img").attr("src",$rootScope.basic_info.logged_branch.logo);
                                    }
                                }
                            }




                        },
                        initial_load:false,
                        address_view:false

                    });


                    // let db_config = Models.db_init($rootScope.basic_info.tables_schema);

                    // Get main menus data and initiate main menu
                    $scope.menu_init = function(){
                        if ($rootScope.basic_info!== undefined){
                            Models.user_menu_init($http,$rootScope,function (menu_list) {
                                $scope.menus = menu_list;
                                $timeout(function () {
                                    Models.active_menu($location);
                                    altair_main_sidebar.init();
                                    $(".menu_section").removeClass("uk-hidden");
                                    setConnected(Models.connection);

                                });

                            });
                        }
                        else{
                            $scope.menus = [];
                        }

                    };
                    Models.get_main_menus($http,$rootScope,function (menu_list) {
                        $timeout(function () {
                            $scope.menu_init();

                            /// save menu list in offline db
                            if (Models.connection){
                                Models.offline_connection.remove({
                                    from:"server_responses",
                                    where:{
                                        method_name:'main_menus'
                                    }
                                }).then(function (delete_rows) {
                                    Models.offline_connection.insert({
                                        into:"server_responses",
                                        values:[
                                            {
                                                response:{
                                                    status:1,
                                                    messages:[],
                                                    errors:[],
                                                    data:{},
                                                    find_data:menu_list
                                                },
                                                method_name:'main_menus'
                                            }
                                        ]
                                    }).then(function (inserted_rows) {
                                        if (!inserted_rows){
                                            console.log("Main menus save failed");
                                        }

                                    })
                                });
                            }
                        });

                    });

                    if ($rootScope.basic_info !== undefined) {
                        if ($rootScope.basic_info.software_info !== undefined){
                            let software_info = $rootScope.basic_info.software_info;
                            $(".sidebar_logo img").attr('src',software_info.logo);
                            $rootScope.currency = software_info.currency;
                        }
                    }
                    $rootScope.$on("main_menu_reload",function () {
                        $scope.menu_init();
                    });

                    $scope.login_check();

                    // get unread notifications
                    $rootScope.notification_informer($http);



                });
            });


        });



    };

    $scope.ecommerce_mode_event = function(){
        if ($rootScope.ecommerce_mode){

        }
        else{
            $body.addClass('sidebar_main_open sidebar_main_swipe');
            altair_main_sidebar.init();
        }
    };




    $scope.login_check = function(){
        ///public page
        let page_name = Models.page_name($location,[2]);
        let root_page_name = Models.page_name($location);

        for (let p of public_pages){
            if (page_name === p || p === root_page_name){
                $rootScope.logged = 1;
                return true;
            }
        }

        if(!$rootScope.basic_info.logged_user_id){
            // $location.path("/login");
            $rootScope.logged = 0;
            return false;
        }
        else{
            $rootScope.logged = 1;
            return true;
        }
    };
    $scope.page_controller = function(){
        Models.offline_db_init($scope,$http,function () {
           $scope.$applyAsync(function () {
               Models.get_basic_info($http,$rootScope,function (basic_data) {


                   Models.get_main_menus($http,$rootScope,function (menu_list) {
                       if (Models.logged_user_type($rootScope) !== 'admin'){
                           menu_list.forEach(function (item) {
                               $scope.public_pages.push(item.link.split('/')[0]);
                           });
                       }



                       let page = Models.page_name($location);
                       let page_name = Models.page_name($location,[2]);
                       let controller_type = Models.logged_user_type($rootScope);

                       $scope.denied_page = function () {
                           $rootScope.page_access = 0;
                           $rootScope.denied_page_switch = 1;
                           $rootScope.document_switch = 0;
                           $rootScope.logged = 1;
                           return false;
                       };


                       $scope.access_open = function () {
                           $rootScope.page_access = 1;
                           $rootScope.logged = 1;
                           $rootScope.denied_page_switch = 0;
                       };
                       $scope.payment_check = function(){
                           // check company balance is available if the site is sub domain
                           if (Number(basic_data.company_balance) < 0 && !basic_data.is_main_domain){
                               $scope.non_requirement_pages.push("payments");
                               let optional_page = $scope.non_requirement_pages.indexOf(page_name);
                               let root_optional_page = $scope.non_requirement_pages.indexOf(page);
                               if (optional_page === -1 || root_optional_page === -1 ){
                                   Models.request_sender($http,"get","sub_domain_balance",function (balance_info) {
                                       if (Number(balance_info.company_balance < 0)){
                                           $location.path("/payments");
                                       }
                                       else{
                                           $rootScope.basic_info.company_balance = balance_info.company_balance;
                                       }
                                   });
                               }
                           }
                       };

                       let logged_user_id = $rootScope.basic_info.logged_user_id;

                       let public_page = $scope.public_pages.indexOf(page_name);
                       let root_public_page = $scope.public_pages.indexOf(page);

                       if (public_page !== -1){
                           $scope.access_open();
                           $scope.payment_check();
                           return false;
                       }
                       else if (root_public_page !== -1 ){
                           $scope.access_open();
                           $scope.payment_check();
                           return false;
                       }
                       else{
                           $scope.payment_check();
                           basic_data = $rootScope.basic_info;
                           if (controller_type === "system_designer"){
                               let root_initial_page = $scope.initial_pages.indexOf(page_name);
                               let initial_page = $scope.initial_pages.indexOf(page);
                               if ((initial_page === -1) && (root_initial_page === -1)){
                                   /// if branch not selected
                                   let logged_branch_id = basic_data.logged_branch_id;
                                   if (logged_branch_id === undefined){
                                       if ($scope.login_check()) {
                                           $location.path("/branch-error");
                                       }

                                   }
                               }
                           }
                           else{
                               /// if branch not selected
                               let root_initial_page = $scope.branch_less_pages.indexOf(page_name);
                               let initial_page = $scope.branch_less_pages.indexOf(page);
                               if ((initial_page === -1) && (root_initial_page === -1)){
                                   /// if branch not selected
                                   let logged_branch_id = basic_data.logged_branch_id;
                                   if (logged_branch_id === undefined){
                                       if ($scope.login_check()) {
                                           $location.path("/branch-error");
                                       }

                                   }
                               }

                           }
                       }

                       if (controller_type === "system_designer"){
                           return ;
                       }
                       else{
                           let software_info = basic_data.software_info;
                           if (software_info !== undefined){
                               let construction_mode = software_info.construction_mode;
                               if (construction_mode !== undefined){
                                   let status = construction_mode.active;
                                   if (status){
                                       $rootScope.construction_time = construction_mode.date +" "+ construction_mode.time;
                                       // console.log($rootScope.construction_time);
                                       if (Date.parse($rootScope.construction_time) > Date.now()) {
                                           $location.path('/construction-mode');
                                           let logged_user = $rootScope.basic_info.logged_user;
                                           if (logged_user!==undefined){
                                               let access_menus = logged_user.access_menus;
                                               if (access_menus !== undefined){
                                                   $rootScope.basic_info.logged_user.access_menus = [];
                                                   service.main_menu_reload();
                                               }
                                           }
                                       }

                                   }
                                   else{
                                       $rootScope.construction_time = null;
                                   }
                               }
                           }
                       }
                       if (page === "profile"){
                           $rootScope.logged = 1;
                           return ;
                       }
                       let user_access_menus = Models.user_access_menus($rootScope);
                       let get_access_keys = [];

                       if ($rootScope.basic_info !== undefined && user_access_menus !== undefined){
                           for (let x of user_access_menus){
                               get_access_keys.push(Number(x.value));
                           }
                           Models.get_main_menus($http,$rootScope,function (main_menus) {
                               let menu_info = Models.custom_filter(main_menus,"link",page_name);
                               if (menu_info !== undefined){
                                   let menu_id = menu_info.id;
                                   let exist = get_access_keys.indexOf(menu_id);
                                   if (exist === -1){
                                       $scope.denied_page();

                                   }
                                   else{
                                       $scope.access_open();
                                   }
                               }
                               // else if (menu_info === undefined) {
                               //     $scope.denied_page();
                               // }
                               else{
                                   $scope.access_open();
                               }
                           })
                       }
                       else if(user_access_menus === undefined){
                           $scope.denied_page();
                       }


                   });

                   Models.script_load('static/app/assets/js/ng-functions/user-location-activity.js',function () {
                       Models.user_location_activity($http,$scope,$rootScope);
                   });
               });
           }) ;
        });



    };
    $scope.sidebar_manage = function(){
        let window_width = $(window).width();
        if (window_width <= 1220){
            altair_main_sidebar.hide_sidebar();
        }
    };


    $scope.$on('$routeChangeStart', function($event, next, current,prev) {
        Models.ng_page_nivigation_on();
        let invoice_content_open = $("#document_form #invoice-form-content:visible").length;
        let page_name = Models.page_name($location,[2],$rootScope.previous_page_url);
        let leave_confirm = false;
        if (invoice_content_open && (page_name === "invoice" || page_name === "invoice/sale")){
            leave_confirm = true;
        }
        else if (invoice_content_open && (page_name === "recognition/stock_recognition")){
            leave_confirm = true;
        }

        if (leave_confirm){
            if (!confirm("The draft dosen't save yet, save draft.")) {
                // $rootScope.redirectable_url = $location.path();
                // $event.preventDefault();
            }
            else{
                $rootScope.redirectable_url = $location.path();
                $event.preventDefault();
                $("#document_form [data-button-name='save_draft']").eq(0).click();
            }
        }
        else{
            feature_set();
        }
        function feature_set(){
            if (Models.intervals.length){
                for (let item of Models.intervals){
                    clearInterval(item.id);
                }
            }

            $scope.page_controller();
            $scope.sidebar_manage();
            Models.page_title_generator($location,$scope,$rootScope);
            /// destroy the before initiate data table for error handle of invoice/document page
            if ($( '#dt_tableHeeshab' ).length){
                let table = $( '#dt_tableHeeshab' ).dataTable().api();
                if (table.context.length){
                    table.destroy();
                }
            }





        }



    });
    $scope.$on('$routeChangeSuccess', function($event, next, current) {
        $rootScope.previous_page_url = $location.path();
        $rootScope.redirectable_url = "";
        $("body").click();
        $timeout(function () {
            Models.active_menu($location,true);
        });
        $("#page_content").removeClass("left-margin-remove-small");

        $rootScope.search_switch = 0;
        $rootScope.shortcut_important_list_switch = 0;
        $rootScope.document_switch = 0;
        if (!Models.connection && Models.offline_switch){
            setConnected(false);
        }
        if (Models.connection){
            let page_name = Models.page_name($location,[2]);
            let other = {
                data:{
                    page:page_name
                }
            };
            Models.request_sender($http,"post","add_routed_history",function (response) {

            },[],other);



        }

        setTimeout(function () {
            Models.ng_page_nivigation_off();
        },500);



    });

}]);


// Home page
app.controller("test",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    Models.init_requirement();
    let elem = $('#price_required').data("ObjSwitchery");
    $('#price_required').change(function () {
        // console.los("dfd");
    })
    // console.log(elem);
}]);


// Shortcut important list like items,customer,invoices in secondary sidebar
app.controller("shortcut_important_list",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.shortcut_list_on = function () {
        altair_secondary_sidebar.init();
        // console.log("side initiage");
    }
}]);

// Help
app.controller("help",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $timeout(function () {
        altair_md.video_player();
    });
}]);

// compress



angular.bootstrap(document, ['heeshab']);

