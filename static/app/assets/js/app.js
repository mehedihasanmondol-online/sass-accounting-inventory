let base_path = '';
let template_dir = base_path+"templates/app/pages/";
let static_dir = "static/app/assets/";
let app = angular.module("heeshab",["ngRoute","ngSanitize"]);
/// url key for find location / keyword like /home and page is html file for which is content of this page
let urls = {
    home:{"url":"/","page":"home"},
    test:{"url":"/test","page":"test"},
    home2:{"url":"/home","page":"home"},
    home3:{"url":"/index","page":"home"},
    logout:{"url":"/logout","page":"logout"},
    not_found:{"url":"/404","page":"404"},
    undefined_branch:{"url":"/branch-error","page":"branch-error"},
    login:{"url":"/login","page":"login"},
    initiate:{"url":"/initiate","page":"initiate"},
    import_items:{"url":"/import-items","page":"import-items"},
    import_customers:{"url":"/import-customers","page":"import-customers"},
    add_controller:{"url":"/add-controller/:controller_type","page":"add-controller"},
    profile:{"url":"/profile/:member_id","page":"profile"},
    recognition_slip:{"url":"/recognition-slip/:member_id","page":"recognition-slip"},
    edit_profile:{"url":"/edit-profile/:user_id","page":"edit-profile"},
    login_info_helper:{"url":"/login-info-helper","page":"login-info-helper"},
    controllers:{"url":"/handlers/:controller_type?","page":"handlers"},
    add_item:{"url":"/add-item","page":"add-item"},
    item:{"url":"/item/:item_id","page":"item"},
    edit_item:{"url":"/edit-item/:item_id","page":"edit-item"},
    settings:{"url":"/settings","page":"settings"},
    items:{"url":"/items","page":"data-table"},
    vendors:{"url":"/vendors","page":"data-table"},
    customers:{"url":"/customers","page":"data-table"},
    companies:{"url":"/companies","page":"data-table"},
    transports:{"url":"/transports","page":"data-table"},
    bank_cashes:{"url":"/bank-cashes","page":"data-table"},
    branch_items:{"url":"/branch-items","page":"data-table"},
    ware_house_items:{"url":"/warehouse-items/:ware_house_id?","page":"data-table"},
    recognition_slips:{"url":"/recognition-slips","page":"data-table"},
    special_items:{"url":"/special-items","page":"data-table"},
    branch_bank_cashes:{"url":"/branch-bank-cashes","page":"data-table"},
    appointments:{"url":"/appointments","page":"data-table"},
    registration_requests:{"url":"/registration-requests","page":"data-table"},
    dynamic_report_templates:{"url":"/dynamic-report-templates","page":"data-table"},
    bank_reconciliations:{"url":"/bank-reconciliations","page":"data-table"},
    mobile_bank_reconciliations:{"url":"/mobile-bank-reconciliations","page":"data-table"},
    business_categories:{"url":"/business-categories","page":"data-table"},
    accounts_maps:{"url":"/accounts-maps","page":"data-table"},
    accounts_categories:{"url":"/accounts-categories","page":"data-table"},
    dynamic_page_manager:{"url":"/dynamic-page-manager","page":"data-table"},
    video_manager:{"url":"/video-manager","page":"data-table"},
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
    service:{"url":"/service/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    sms:{"url":"/sms/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    manufacture:{"url":"/manufacture/:document_sub_type?/:document_id?/:public_view?/:from_main_db?","page":"document"},
    recognition:{"url":"/recognition/:document_sub_type?/:document_id?/:public_view?/:from_main_db?/:with_delete?","page":"document"},
    add_vendor:{"url":"/add-vendor","page":"add-customer-vendor"},
    add_customer:{"url":"/add-customer","page":"add-customer-vendor"},
    add_company:{"url":"/add-company/:referral_token?","page":"add-customer-vendor"},
    customer_registration:{"url":"/registration/:referral_token?","page":"add-customer-vendor"},
    vendor:{"url":"/vendor/:member_id","page":"customer-vendor"},
    customer:{"url":"/customer/:member_id","page":"customer-vendor"},
    company:{"url":"/company/:member_id","page":"customer-vendor"},
    edit_vendor:{"url":"/edit-vendor/:user_id","page":"edit-customer-vendor"},
    edit_customer:{"url":"/edit-customer/:user_id","page":"edit-customer-vendor"},
    edit_company:{"url":"/edit-company/:user_id","page":"edit-customer-vendor"},
    tree:{"url":"/network/:user_id?","page":"tree"},
    activities:{"url":"/activities","page":"activities"},
    edit_bank_cash:{"url":"/edit-bank-cash/:bank_cash_id","page":"edit-bank-cash"},
    bank_cash:{"url":"/bank-cash/:bank_cash_id","page":"bank-cash"},
    report_generate:{"url":"/report-generate","page":"report-generate"},
    add_branch:{"url":"/add-branch","page":"add-branch"},
    add_show_room:{"url":"/add-show-room","page":"add-show-room"},
    edit_branch:{"url":"/edit-branch/:branch_id","page":"edit-branch"},
    edit_show_room:{"url":"/edit-show-room/:show_room_id","page":"edit-show-room"},
    edit_my_company:{"url":"/edit-my-company/:branch_id","page":"edit-branch"},
    branch:{"url":"/branch/:member_id","page":"branch"},
    show_room:{"url":"/show-room/:member_id","page":"show-room"},
    branches:{"url":"/branches","page":"branches"},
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
    stock_transactions_report:{"url":"/stock-transactions-report/:transactions_type?/:user_id?/:start_date?/:end_date?/:account_id?/:branch_id?","page":"stock-transactions-report"},
    income_by_customer_report:{"url":"/income-by-customer-report","page":"income-by-customer-report"},
    expense_by_vendor_report:{"url":"/expense-by-vendor-report","page":"income-by-customer-report"},
    trial_balance_report:{"url":"/trial-balance-report","page":"trial-balance-report"},
    cash_flow_report:{"url":"/cash-flow-report","page":"cash-flow-report"},
    chart_of_accounts:{"url":"/chart-of-accounts/:id?","page":"chart-of-accounts"},
    domain_adjustment:{"url":"/domain-adjustment","page":"domain-adjustment"},
    balance_sheet_template_adjustment:{"url":"/balance-sheet-template-adjustment","page":"balance-sheet-template-adjustment"},
    cash_flow_template_adjustment:{"url":"/cash-flow-template-adjustment","page":"cash-flow-template-adjustment"},
    sales_taxes_report:{"url":"/sales-taxes-report","page":"sales-taxes-report"},
    account_balances_report:{"url":"/account-balances-report","page":"account-balances-report"},
    add_new_dynamic_page:{"url":"/add-new-dynamic-page","page":"add-new-dynamic-page"},
    edit_dynamic_page:{"url":"/edit-dynamic-page/:id","page":"edit-dynamic-page"},
    add_new_video:{"url":"/add-new-video","page":"add-new-video"},
    edit_video:{"url":"/edit-video/:id","page":"edit-video"},
    sale_report:{"url":"/sale-report","page":"sale-report"},
    sale_delete_report:{"url":"/sale-delete-report","page":"sale-delete-report"},
    customer_report:{"url":"/customer-report","page":"customer-report"},
    vendor_report:{"url":"/vendor-report","page":"vendor-report"},
    transfer_report:{"url":"/transfer-report","page":"transfer-report"},
    receive_report:{"url":"/receive-report","page":"receive-report"},
    damage_out_report:{"url":"/damage-out-report","page":"damage-out-report"},
    sale_return_report:{"url":"/sale-return-report","page":"sale-return-report"},
    undelivered_report:{"url":"/undelivered-report","page":"undelivered-report"},
    average_sale_report:{"url":"/average-sale-report","page":"average-sale-report"},
    delete_report:{"url":"/delete-report","page":"delete-report"},
    route_history_report:{"url":"/route-history-report","page":"route-history-report"},
    delivered_report:{"url":"/delivered-report","page":"delivered-report"},
    promotion_delivered_report:{"url":"/promotion-delivered-report","page":"promotion-delivered-report"},
    promotion_item_report:{"url":"/promotion-item-report","page":"promotion-item-report"},
    stock_in_report:{"url":"/stock-in-report","page":"stock-in-report"},
    audit_report:{"url":"/audit-report","page":"audit-report"},
    stock_in_delete_report:{"url":"/stock-in-delete-report","page":"stock-in-delete-report"},
    delivered_delete_report:{"url":"/delivered-delete-report","page":"delivered-delete-report"},
    stock_out_report:{"url":"/stock-out-report","page":"stock-out-report"},
    sale_recognition_report:{"url":"/sale-recognition-report","page":"sale-recognition-report"},
    stock_report:{"url":"/stock-report","page":"stock-report"},
    item_report:{"url":"/item-report","page":"item-report"},
    local_purchase_report:{"url":"/local-purchase-report","page":"local-purchase-report"},




};


app.config(['$interpolateProvider','$routeProvider','$locationProvider','$httpProvider',function($interpolateProvider,$routeProvider,$locationProvider,$httpProvider) {
    $interpolateProvider.startSymbol('((');
    $interpolateProvider.endSymbol('))');

    $locationProvider.html5Mode(true);
    //provider for csft token security reason
    $httpProvider.defaults.xsrfCookieName = 'csrftoken';
    $httpProvider.defaults.xsrfHeaderName = 'X-CSRFToken';

    //single page development
    for (let url_info in urls){
        let url = urls[url_info].url;
        let page = urls[url_info].page;

        $routeProvider
        .when(url, {
            templateUrl : template_dir+page+".html",

        })
    }
    $routeProvider
    .otherwise(urls.not_found.url,{
        redirect: urls.not_found.page
    });
}]);
app.run(['$rootScope','$location',function ($rootScope,$location) {
   $rootScope.currency = "৳";
    $rootScope.cart_switch = 0;
   $rootScope.site_logo = "/base/media/default/om-bazar-logo.png";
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


   $rootScope.registration_complete = 0;
   $rootScope.rows_load = function(){};
   $rootScope.stores = [];
   $rootScope.basic_info = undefined;
   $rootScope.main_menus = undefined;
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
    $rootScope.notification_informer = function () {
        
    }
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
    ];

    let public_pages = [
        "index",
        "",
        "home",
        "registration",
        "customer",
        "company",
        "switch-site",
        // "invoice",
        // "bill",
        // "receipt",
        // "service",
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

        // console.log('menu init all ok')
    };
    $scope.login_init = function(){
        $location.path("/login");
    };

    $scope.basic_info_init = function(){
        $("#sidebar_main,#header_main,.message-box").removeClass("uk-hidden-small");
        $("#page_content").removeClass("left-margin-remove-small");
        /// When default information available asynchronously
        // Models.estimate_storage(function (space) {
        //     Models.smart_informer(1,"Net storage is "+space+" MB");
        // });
        // console.log(result);

        Models.get_basic_info($http,$rootScope,function (data) {
            // console.log(data);
            let offline_settings = Models.user_setting_by_key("offline",$rootScope);

            let basic_info = data;
            let logged_user_id = basic_info.logged_user_id;
            if (logged_user_id !== undefined){
                $(".sidebar_actions").removeClass("uk-hidden");
            }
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
            Models.custom_selectize(".branch-selectize",{
                onInitialize:function () {
                    let instance = this;
                    let branches = data.branches;
                    for (let branch of branches){
                        branch.label = branch.name;
                        branch.value = branch.branch_id;
                        instance.addOption(branch);
                    }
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
                        if (offline_settings){
                            if (Models.logged_user_id($rootScope) && Number(offline_settings.active)){
                                Models.offline_init(function () {
                                    offline_instance.init($scope,$http);
                                });
                            }
                        }
                    }
                    else{
                        let last_activate_branch = basic_info.last_activate_branch;
                        instance.setValue(last_activate_branch);
                    }
                },
                onChange:function (value) {
                    let instance = this;
                    if (value !== ""){
                        Models.request_sender($http,"other","activate_branch",function (response) {
                            if (response.status){
                                if (response.basic_info !== undefined){
                                    $rootScope.basic_info = response.basic_info;
                                    if (offline_settings){
                                        if (Models.logged_user_id($rootScope) && Number(offline_settings.active)){
                                            Models.offline_init(function () {
                                                offline_instance.init($scope,$http,true);
                                            });
                                        }
                                    }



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
                                    $route.reload();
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
            });



            // let db_config = Models.db_init($rootScope.basic_info.tables_schema);
            $rootScope.logged_user_type = Models.logged_user_type($rootScope);
            // Get main menus data and initiate main menu
            $scope.menu_init = function(){
                if ($rootScope.basic_info!== undefined){
                    Models.user_menu_init($http,$rootScope,function (menu_list) {
                        $scope.menus = menu_list;
                        $timeout(function () {
                            Models.active_menu($location);
                            altair_main_sidebar.init();
                            if (Models.offline_switch)
                            {
                                if(navigator.onLine){
                                    // set the connection status to true
                                    setConnected(true);
                                } else {
                                    // Not online, set the connection status to false
                                    setConnected(false);
                                }
                            }

                        });

                    });
                }
                else{
                    $scope.menus = [];
                }

            };
            $scope.menu_init();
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

            if (offline_settings){
                ///if logged user available then preparing offline notice on
                if (Models.logged_user_id($rootScope) && Number(offline_settings.active)){
                    if (Models.connection && Models.offline_switch){
                        Models.main_header_status(1, "Preparing for offline mode...");
                    }

                }
            }
            if (Models.offline_switch && Number(offline_switch)) {
                Models.offline_init(function () {
                    $(window).bind('online', function () {
                        /// auto data sync when navigator is online
                        offline_settings = Models.user_setting_by_key("offline", $rootScope);
                        if (offline_settings) {
                            if (Models.logged_user_id($rootScope) && Number(offline_settings.active)) {
                                offline_instance.init($scope, $http, true);
                            }
                        }
                    });
                });
            }



        });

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
        Models.get_basic_info($http,$rootScope,function (basic_data) {
            // if(!$rootScope.basic_info.logged_user_id){
            //     $location.path("/login");
            // }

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


    };
    $scope.sidebar_manage = function(){
        let window_width = $(window).width();
        if (window_width <= 1220){
            altair_main_sidebar.hide_sidebar();
        }
    };


    $scope.$on('$routeChangeStart', function($event, next, current,prev) {
        let invoice_content_open = $("#document_form #invoice-form-content:visible").length;
        let page_name = Models.page_name($location,[2],$rootScope.previous_page_url);
        let leave_confirm = false;
        if (invoice_content_open && (page_name === "invoice" || page_name === "invoice/cash_sale")){
            leave_confirm = true;
        }
        else if (invoice_content_open && (page_name === "recognition/stock_recognition")){
            leave_confirm = true;
        }

        if (leave_confirm){
            if (!confirm("The draft dosen't save yet, save draft.")) {
                $rootScope.redirectable_url = $location.path();
                $event.preventDefault();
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

            if (Models.intervals.length){
                for (let item of Models.intervals){
                    clearInterval(item.id);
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

        $rootScope.search_switch = false;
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


    });

}]);

// Home page
app.controller("home",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.loading = true;
    $scope.load_status = 0;
    $scope.page_permission = 1;
    Models.get_basic_info($http,$rootScope,function () {

        if (!Models.logged_user_id($rootScope)){
            window.location = "login";
        }
        else{
            let page_permission = Models.permission_of_part("dashboard",$rootScope);
            if (page_permission){
                Models.request_sender($http,"get","dashboard_data",function (respopnse) {
                    $scope.loading = false;
                    if (respopnse.status){
                        $scope.load_status = 1;
                        $timeout(function () {
                            let target_events = [
                                {
                                    name: "Sales amounts",
                                    total: respopnse.total_sale.total,
                                    data: respopnse.total_sale.data,
                                    link: "#",
                                    card_type: "peity_visitors",
                                },
                                {
                                    name: "Total invoice",
                                    total: respopnse.total_invoice.total,
                                    data: respopnse.total_invoice.data,
                                    link: "#",
                                    card_type: "peity_visitors",
                                },
                                {
                                    name: "Total requisition",
                                    total: respopnse.total_recognition.total,
                                    data: respopnse.total_recognition.data,
                                    link: "#",
                                    card_type: "peity_visitors",
                                },
                                {
                                    name: "Total bill(local)",
                                    total: respopnse.total_bill.total,
                                    data: respopnse.total_bill.data,
                                    link: "#",
                                    card_type: "peity_visitors",
                                },

                            ];
                            let peity_chart = Models.peity_charts_init();
                            let card_template = $(".info-card").html();

                            if (card_template !== undefined){
                                let template_output = Models.compiler(card_template,target_events);
                                $(".top-cards").html(template_output);
                                altair_helpers.hierarchical_show();
                                peity_chart.init();
                            }


                        });

                    }
                    else{
                        $scope.load_status = 2;
                    }
                })

            }
            else{
                $scope.loading = 0;
                $scope.load_status = 1;
                $scope.page_permission = 0;
            }

        }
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

// Invoice bill reciept
app.controller("document",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.timeout = $timeout;
    $rootScope.document_switch = 1;

    Models.get_basic_info($http,$rootScope,function () {
        Models.get_main_menus($http,$rootScope,function () {
            $scope.software_info = Models.software_info($rootScope);
            $timeout(function () {
                let logged_user_type = Models.logged_user_type($rootScope);
                $scope.root = $rootScope;
                $scope.rootScope = $rootScope;
                // $rootScope.document_save_items = [];
                $scope.route_params = $routeParams;
                $scope.doc_type = 'invoice';
                let current_date = moment().format("YYYY-MM-DD");
                $scope.current_date = current_date;

                // console.log(current_date);
                let page_name = Models.page_name($location);
                if (page_name !== ""){
                    $scope.doc_type = page_name;
                }

                /// for customer payment
                $scope.customer_payments = 0;
                $scope.public_view = false;
                $scope.from_main_db = false;
                if (page_name === "payments"){
                    $scope.doc_type = "service";
                    $scope.customer_payments = 1;
                }
                else if (page_name === "sms" && !$rootScope.basic_info.is_main_domain){
                    $scope.from_main_db = 1;
                }

                if ($routeParams.public_view !== undefined){
                    if (Number($routeParams.public_view)){
                        $scope.public_view = true;
                    }

                }
                if ($routeParams.from_main_db !== undefined){
                    if (Number($routeParams.from_main_db)){
                        $scope.from_main_db = true;
                    }

                }

                let logged_user_id = Models.logged_user_id($rootScope);
                if (!logged_user_id){
                    $scope.public_view = true;
                }

                ///model for  documents
                $scope.document_manager = {
                    cash_sale:0,
                    cash_bill:0,
                    gdn:0,
                    due_sale:0,
                    cash_memo:0,
                    bill_memo:0,
                    sale_return:0,
                    bill_return:0,
                    sale_delete:0,
                    bill_delete:0,
                    return_cash_memo:0,
                    return_bill_memo:0,
                    distribution_bill:0,
                    distributed_bill:0,
                    distribution_bill_memo:0,
                    transfer_bill:0,
                    transferred_bill:0,
                    transferred_bill_memo:0,
                    collection:0,
                    payment:0,
                    receipt_memo:0,
                    one_time_service:0,
                    recurring_service:0,
                    service_memo:0,
                    sms_recharge:0,
                    sms_memo:0,
                    tax_payment:0,
                    materials_and_finished_goods:0,
                    sale_recognition:0,
                    delivery_challan:0,
                    stock_recognition:0,
                    stock_out_recognition:0,
                    damage_out:0,
                    undelivered_cash_sale:0,
                    delivery_change:0,
                    undelivered_cancel:0,
                    cash_sale_draft:0,
                    stock_recognition_draft:0,
                };
                $scope.document_add_permission = 0;
                if (logged_user_type === "system_designer"){
                    $scope.default_document_sub_type = "cash_sale";
                    if ($scope.doc_type === "bill"){
                        $scope.default_document_sub_type = "cash_bill";
                    }
                    else if ($scope.doc_type === "receipt"){
                        $scope.default_document_sub_type = "payment";
                    }
                    else if ($scope.doc_type === "service"){
                        $scope.default_document_sub_type = "one_time_service";
                    }
                    else if ($scope.doc_type === "sms"){
                        $scope.default_document_sub_type = "sms_recharge";
                    }
                    else if ($scope.doc_type === "manufacture"){
                        $scope.default_document_sub_type = "materials_and_finished_goods";
                    }
                    else if ($scope.doc_type === "recognition"){
                        // $scope.default_document_sub_type = "sale_recognition";
                        $scope.default_document_sub_type = "stock_out_recognition";
                    }


                }


                if ($scope.customer_payments){
                    $scope.default_document_sub_type = "one_time_service";
                }
                let url_document_sub_type = $routeParams.document_sub_type;
                if (url_document_sub_type !== undefined){
                    if (logged_user_type !== "system_designer"){

                        if (Models.menu_permission($scope.doc_type+"/"+url_document_sub_type,$rootScope)){
                            $scope.default_document_sub_type = url_document_sub_type;
                        }
                        else{
                            Models.notify("Your are not permitted this page");
                        }
                    }
                    else{
                        $scope.default_document_sub_type = url_document_sub_type;
                    }

                }
                else{

                    let main_menus = $rootScope.main_menus;
                    for(let menu of main_menus){
                        let link = menu.link;
                        if (Models.menu_permission(link,$rootScope)){
                            let split = link.split("/");
                            if (split.length >= 2){
                                if ($scope.doc_type === split[0]){
                                    $scope.default_document_sub_type = split[1];
                                    break;
                                }

                            }
                        }


                    }
                }

                $scope.document_switch_on = function(type){
                    for (let x in $scope.document_manager){
                        $scope.document_manager[x] = 0;
                    }
                    $scope.document_manager[type] = 1;
                };
                let without_add = [
                    "cash_memo",
                    "distributed_bill",
                    "return_cash_memo",
                    "bill_memo",
                    "return_bill_memo",
                    "transferred_bill",
                    "transferred_bill_memo",
                    "receipt_memo",
                    "sms_recharge",
                    "sms_memo",
                    "delivery_challan",
                    "sale_return",
                    "bill_return",
                    "sale_recognition",
                    "undelivered_cash_sale",
                    "delivery_change",
                    "undelivered_cancel",
                    "cash_sale_draft",
                    "stock_recognition_draft",
                ];
                $scope.document_add_permission_checker = function(document_sub_type){
                    let index = without_add.indexOf(document_sub_type);
                    if (index === -1){
                        let permission = Models.permission_of_part(document_sub_type+"_add",$rootScope);

                        if (permission){
                            $scope.document_add_permission = 1;
                        }

                    }
                    else{
                        $scope.document_add_permission = 0;
                    }

                };
                $scope.document_add_permission_checker($scope.default_document_sub_type);
                let sub_type_selector = $(".document-sub-types");
                let md_list = $(".md-list");
                if ($scope.customer_payments){
                    $scope.document_add_permission = 0;
                    sub_type_selector.closest("li").addClass("uk-hidden");
                }
                if ($scope.public_view){
                    $scope.document_add_permission = false;
                    md_list.addClass("uk-hidden");
                }
                else{
                    if (md_list.hasClass("uk-hidden")){
                        md_list.removeClass("uk-hidden");
                        $scope.document_add_permission_checker($scope.default_document_sub_type);
                    }


                }
                $scope.document_type_selector = function (mini_sidebar=null) {
                    // $scope.document_type_option_name = Models.document_type_option_name($scope.doc_type,$scope.default_document_sub_type,$rootScope);
                    let basic_info = $rootScope.basic_info;
                    Models.custom_selectize(".document-sub-types",{
                        onInitialize:function () {
                            if (basic_info !== undefined){
                                let document_types = basic_info.document_types;
                                if (document_types !== undefined){
                                    let doc_type_info = Models.custom_filter(document_types,"label",$scope.doc_type);
                                    if (doc_type_info !== undefined){
                                        let doc_type_options = doc_type_info.options;
                                        if (doc_type_options !== undefined){
                                            let i = 0;
                                            for (let x of doc_type_options){

                                                let select_object = {
                                                    label:x.name,
                                                    value:x.label
                                                };
                                                if (Models.logged_user_type($rootScope) !== 'system_designer'){
                                                    let type_link = doc_type_info.label+"/"+x.label;
                                                    if (Models.menu_permission(type_link,$rootScope)){
                                                        this.addOption(select_object);
                                                    }
                                                }
                                                else{
                                                    this.addOption(select_object);
                                                }

                                                let default_value = $scope.default_document_sub_type;
                                                if (mini_sidebar){
                                                    default_value = mini_sidebar;
                                                }
                                                if (x.label === default_value){
                                                    this.setValue(x.label,"silent");
                                                    $scope.document_sub_type = x.label;
                                                    $scope.document_type_option_name = x.name;
                                                    $(".md-list-outside-search").each(function () {
                                                        $(this).find("#invoice-filtering").attr("placeholder","Search...");
                                                    });
                                                }
                                                i++;
                                            }
                                            this.removeOption("sale_delete");
                                            this.removeOption("cash_memo");
                                            this.removeOption("bill_memo");
                                            this.removeOption("distribution_bill");
                                            this.removeOption("distributed_bill");
                                            this.removeOption("distributed_bill_memo");
                                            this.removeOption("transferred_bill_memo");
                                            this.removeOption("bill_delete");
                                            this.removeOption("return_bill_delete");
                                        }
                                        else{
                                            Models.notify("Document type options undefined");
                                        }
                                    }
                                    // else{
                                    //     Models.notify("Document type undefined");
                                    // }
                                }
                            }
                        },
                        onChange:function (value) {
                            if ($routeParams.document_sub_type !== undefined){
                                let page_name = "/"+Models.page_name($location)+"/"+value;
                                $scope.$apply(function () {
                                    $location.path(page_name);
                                });

                                return;
                            }
                            $scope.$apply(function () {
                                $scope.document_sub_type = value;
                            });

                            let options = Models.get_list_from_selectize(this);
                            let filter = Models.custom_filter(options,"value",value);

                            if (filter !== undefined){
                                $scope.$apply(function () {
                                    $scope.document_switch_on(value);
                                    $scope.document_add_permission_checker(value);
                                    $scope.document_type_option_name = filter.label;
                                    $(".md-list-outside-search").each(function () {
                                        $(this).find("#invoice-filtering").attr("placeholder","Search...");
                                    });

                                });
                            }
                            altair_secondary_sidebar.hide_sidebar();
                        }
                    });

                    /// new line maker by ctrl+enter button
                    $(document).on("keyup keydown","#document_form .service-item input",function (e) {
                        let that = this;
                        let keyCode = e.keyCode || e.which;
                        /// new service add by ctrl+enter
                        // if (e.type === "keyup"){
                        //     if (e.ctrlKey && e.keyCode === 13) {
                        //         // Ctrl-Enter pressed
                        //         let empty = Models.empty_service_item();
                        //         if(!empty){
                        //             $("#document_form_append_service_btn").click();
                        //         }
                        //
                        //     }
                        // }
                        // enter button submit off
                        if (keyCode === 13) {
                            e.preventDefault();
                            return false;
                        }
                    });
                };
                $scope.clone_side_bar = function(){
                    $timeout(function () {
                        let clone = $("#documents_list .documents_list").html();
                        $("#documents_list_sidebar .documents_list").html(clone);
                    });
                };

                /// new line maker by ctrl+enter button
                $("#page_content").on("keyup","#document_form [name='row_number'],#document_edit_form [name='row_number']",function (e) {
                    if ($("#document_form").hasClass("disabled")){
                        return;
                    }

                    e.stopImmediatePropagation();
                    let keyCode = e.keyCode || e.which;
                    if (e.type === "keyup"){
                        if (keyCode === 13) {
                            e.preventDefault();
                            $("#faster_switch").next(".switchery").click();
                            return false;
                        }
                    }
                });

                $("#page_content").on("keyup keydown","#document_form .service-item input,#document_edit_form .service-item input",function (e) {
                    if ($("#document_form").hasClass("disabled")){
                        return;
                    }

                    let that = this;
                    let keyCode = e.keyCode || e.which;
                    /// new service add by ctrl+enter
                    if (e.type === "keyup"){
                        if (keyCode === 13 || keyCode === 40) {
                            e.stopImmediatePropagation();
                            // Enter pressed
                            let field_name = $(this).attr("name");
                            if (field_name === 'quantity[]'){
                                let rate_field = $(this).closest(".service-item").find("[name='rate[]']:visible");

                                if (rate_field.length){
                                    rate_field.focus().select();
                                }
                                else{
                                    let next_service_item = Models.next_service_item_elem($(this).closest(".service-item"));

                                    if (next_service_item.length){
                                        let next_selector = next_service_item.find(".document-service-name");
                                        if (next_selector.get(0) !== undefined){
                                            if (next_selector.get(0).selectize !== undefined){
                                                let next_service_item = next_selector.get(0).selectize;
                                                next_service_item.focus();
                                                let previous_service_item = Models.previous_service_item_elem($(this).closest(".service-item"));
                                                if (previous_service_item) {
                                                    Models.scroll_by_document_service(previous_service_item);
                                                }
                                                else{
                                                    Models.scroll_by_document_service($(this).closest(".service-item"));
                                                }

                                            }
                                        }

                                    }
                                }

                            }
                            else if(field_name === 'rate[]'){
                                let next_service_item = Models.next_service_item_elem($(this).closest(".service-item"));
                                if (next_service_item.length){
                                    let next_selector = next_service_item.find(".document-service-name");
                                    if (next_selector.get(0) !== undefined){
                                        if (next_selector.get(0).selectize !== undefined){
                                            let next_service_item = next_selector.get(0).selectize;
                                            next_service_item.focus();
                                            let previous_service_item = Models.previous_service_item_elem($(this).closest(".service-item"));
                                            if (previous_service_item) {
                                                Models.scroll_by_document_service(previous_service_item);
                                            }
                                            else{
                                                Models.scroll_by_document_service($(this).closest(".service-item"));
                                            }

                                        }
                                    }

                                }
                            }

                        }
                        else if (keyCode === 38) {
                            e.stopImmediatePropagation();
                            // Up key pressed
                            let field_name = $(this).attr("name");
                            if (field_name === 'rate[]'){
                                $(this).closest(".service-item").find("[name='quantity[]']").focus().select();
                            }
                            else if(field_name === 'quantity[]'){
                                let previous_service_item = Models.previous_service_item_elem($(this).closest(".service-item"));
                                if (previous_service_item.length){
                                    Models.scroll_by_document_service(previous_service_item);
                                    let rate_field = previous_service_item.find("[name='rate[]']:visible");
                                    if (rate_field.length){
                                        rate_field.focus().select();
                                    }
                                    else{
                                        previous_service_item.find("[name='quantity[]']").focus().select();
                                    }
                                }
                            }

                        }


                    }
                    else if(e.type === "keydown") {
                        if (e.ctrlKey && keyCode === 13) {
                            e.stopImmediatePropagation();
                            e.preventDefault();
                            $("#document_form_append_service_btn").click();
                            return false;

                        }
                        else if (e.ctrlKey && keyCode === 83) {
                            e.stopImmediatePropagation();
                            e.preventDefault();
                            // Ctrl-s pressed
                            $("#document_form [data-button-name='save_draft']").eq(0).click();
                            return false;
                        }
                    }

                    // enter button submit off
                    if (keyCode === 13 || keyCode === 9) {
                        e.stopImmediatePropagation();
                        e.preventDefault();
                        return false;
                    }
                });

                $(document).on("keyup keydown","body",function (e) {
                    if ($("#document_form").hasClass("disabled")){
                        return;
                    }
                    e.stopImmediatePropagation();
                    let keyCode = e.keyCode || e.which;
                    if (e.type === "keydown"){
                        if (e.ctrlKey && keyCode === 83) {
                            e.preventDefault();
                            // Ctrl-s pressed
                            $("#document_form [data-button-name='save_draft']").eq(0).click();
                            return false;
                        }
                        else if (e.altKey && e.ctrlKey && keyCode === 78) {
                            e.preventDefault();
                            // Ctrl+Shift+n pressed
                            $("#document_add").click();
                            return false;
                        }
                        else if (e.shiftKey && e.ctrlKey && keyCode === 67) {
                            e.preventDefault();
                            // Ctrl+Shift+c pressed
                            $(".calculate-button").click();
                            return false;
                        }


                        else if (e.ctrlKey && keyCode === 13) {
                            e.preventDefault();
                            if (e.target.nodeName.toLowerCase() !== 'input') {
                                // Ctrl-enter pressed
                                $("#document_form_append_service_btn").click();
                                return false;
                            }

                        }

                    }
                });




                //requirement for document list
                $scope.other = {
                    data:{}
                };
                $scope.function_name = "documents";
                $scope.limit = 50;
                $scope.skip = 0;
                $scope.rows = [];
                $scope.total = 0;
                $scope.initial_current_date = moment().format("YYYY-MM-DD");

                // initiate common function
                $scope.load_data = function(call_back=function () {},finish_call_back=function () {},search_by_date=true){

                    let keyword_input = $("#invoice-filtering");
                    if(keyword_input.length){
                        $scope.other.data.keyword = keyword_input.val();

                        if ($scope.other.data.keyword.length){
                            search_by_date = false;
                        }
                    }


                    Models.load_data_with_limit($http,$scope,$timeout,function (data) {
                        call_back(data);
                        if (search_by_date){
                            $scope.left_date_data_load();
                        }

                    },function () {
                        finish_call_back();
                    });

                };
                $scope.left_date_data_load = function(by_scroll=false){

                    let keyword_available = false;
                    let keyword_input = $("#invoice-filtering");
                    if(keyword_input.length){
                        if (keyword_input.val().length){
                            keyword_available = true;
                        }

                    }

                    if (!by_scroll && !keyword_available){
                        if ((!$scope.total && $scope.rows.length < 50) || ($scope.skip === $scope.total && $scope.rows.length < 50)){
                            let current_search_date = $scope.other.data.current_search_date;
                            // $scope.other.data.current_search_date = moment(current_search_date, "YYYY-MM-DD").subtract('days', 1).format("YYYY-MM-DD");
                            Models.request_sender($http,"get","documents",function (data) {
                                if (data.next_query_date !== undefined){
                                    $scope.other.data.current_search_date = data.next_query_date;
                                    $scope.document_list_maker(function () {

                                    });

                                }

                            },[0,0,false,true],{
                                data:{
                                    document_type:$scope.doc_type,
                                    check_next_query_date:true,
                                    current_search_date:current_search_date,
                                    type_option:$scope.document_sub_type
                                }
                            });


                        }
                    }
                    else{
                        if($scope.rows.length > 50 && $scope.skip === $scope.total){
                            let current_search_date = $scope.other.data.current_search_date;
                            // $scope.other.data.current_search_date = moment(current_search_date, "YYYY-MM-DD").subtract('days', 1).format("YYYY-MM-DD");
                            Models.request_sender($http,"get","documents",function (data) {
                                if (data.next_query_date !== undefined){
                                    $scope.other.data.current_search_date = data.next_query_date;
                                    $scope.document_list_maker(function () {

                                    });

                                }

                            },[0,0,false,true],{
                                data:{
                                    document_type:$scope.doc_type,
                                    check_next_query_date:true,
                                    current_search_date:current_search_date,
                                    type_option:$scope.document_sub_type
                                }
                            });
                        }
                    }




                };
                $scope.document_list_maker = function(call_back,empty_call_back=function () {},search_by_date=true){
                    let keyword_input = $("#invoice-filtering");
                    if(keyword_input.length){
                        $scope.other.data.keyword = keyword_input.val();
                    }
                    $scope.total = 0;
                    $scope.skip = 0;
                    Models.load_data_with_limit_total_counter($http,$scope,function (data) {
                        let total = data.total;
                        $scope.total = total;
                        if (total){
                            $scope.load_data(function (data) {
                                call_back(data);
                            },function () {

                            },search_by_date)
                        }
                        else{
                            if (search_by_date){
                                $scope.left_date_data_load();
                            }

                            empty_call_back();
                        }


                    });


                };

                $scope.default_actions = function(){
                    $scope.document_type_selector();
                    altair_md.card_single();
                    altair_md.list_outside(function () {
                        if ($scope.rows.length){
                            $scope.load_data(function (data) {

                            },function () {
                                $scope.left_date_data_load(true);
                            });
                        }

                    });
                    altair_secondary_sidebar.init();
                    $sidebar_secondary_toggle.attr("sidebar-active",true);

                    $scope.document_switch_on($scope.default_document_sub_type);
                    $scope.document_sub_type = $scope.default_document_sub_type;

                };
                $timeout(function () {
                    $scope.default_actions();

                });

                let document_sub_type = null;
                $scope.keyword = "";
                $scope.search = function(){
                };

                let search_field = Models.search_field_init(".invoice-filtering");
                search_field.init({
                    onAfter:function (element) {
                        let val = $(element).val();
                        let input = $(element);
                        if (document_sub_type){
                            $scope.$apply(function () {
                                $scope.rows = [];
                                $scope.skip = 0;
                                $scope.total = 1;
                                $scope.other.data.keyword = val;
                                $scope.other.data.current_search_date = $scope.initial_current_date;
                                let search_labels = $(".search-label").eq(0).val();
                                $scope.other.data.keyword_labels = search_labels;
                            });

                            input.attr("readonly","");
                            // $scope.load_data(function () {
                            //     input.removeAttr("readonly");
                            // });
                            $scope.document_list_maker(function () {
                                input.removeAttr("readonly");
                            },function () {
                                input.removeAttr("readonly");
                            });
                        }

                    },
                    delay:700
                });

                $scope.autorization_flag = 0;
                let document_save_process = 0;
                $scope.templates_init = function () {
                    document_sub_type = $scope.document_sub_type;
                    document_save_process = 0;
                    $timeout(function () {
                        let labels = [];
                        if ($scope.document_sub_type === "cash_sale"){
                            labels = [
                                {
                                    label:"Contact person",
                                    value:"receiver_name"
                                },
                                {
                                    label:"Company name",
                                    value:"company_name"
                                },
                                {
                                    label:"Bangla company name",
                                    value:"bangla_company_name"
                                },
                                {
                                    label:"Sales person name",
                                    value:"sales_person_name"
                                },
                                {
                                    label:"Delivery id",
                                    value:"delivery_member_id"
                                },
                                {
                                    label:"Return id",
                                    value:"return_member_id"
                                },
                                {
                                    label:"Change id",
                                    value:"change_member_id"
                                },
                                {
                                    label:"Requisition id",
                                    value:"recognition_member_id"
                                },
                                {
                                    label:"Cancel id",
                                    value:"cancel_member_id"
                                },
                                {
                                    label:"Memo number",
                                    value:"memo_number"
                                },
                                {
                                    label:"Date",
                                    value:"date_search"
                                },
                                {
                                    label:"Issue date",
                                    value:"issue_date_search"
                                },

                                {
                                    label:"Document id",
                                    value:"document_member_id"
                                },
                                {
                                    label:"Audit status",
                                    value:"audit_status"
                                },


                            ];
                            $(".search-label-helper").removeClass("uk-hidden");
                        }
                        else if ($scope.document_sub_type === "cash_bill"){
                            labels = [

                                {
                                    label:"Company name",
                                    value:"company_name"
                                },
                                {
                                    label:"Bangla company name",
                                    value:"bangla_company_name"
                                },

                                {
                                    label:"Return id",
                                    value:"return_member_id"
                                },

                                {
                                    label:"Memo number",
                                    value:"memo_number"
                                },
                                {
                                    label:"Date",
                                    value:"date_search"
                                },
                                {
                                    label:"Issue date",
                                    value:"issue_date_search"
                                },

                                {
                                    label:"Document id",
                                    value:"document_member_id"
                                },
                                {
                                    label:"Audit status",
                                    value:"audit_status"
                                },


                            ];
                            $(".search-label-helper").removeClass("uk-hidden");
                        }

                        else if ($scope.document_sub_type === "sale_recognition" || $scope.document_sub_type === "stock_recognition"){
                            labels = [
                                {
                                    label:"Requisition slip",
                                    value:"memo_number"
                                },
                                {
                                    label:"Date",
                                    value:"date_search"
                                },
                                {
                                    label:"Document id",
                                    value:"document_member_id"
                                },
                                {
                                    label:"Creator",
                                    value:"creator_name"
                                },
                                {
                                    label:"Issue date",
                                    value:"issue_date_search"
                                },


                            ];
                            $(".search-label-helper").removeClass("uk-hidden");
                        }

                        else{
                            $(".search-label-helper").addClass("uk-hidden");

                        }
                        let search_label_instance = Models.get_selectize_instance(".search-label");
                        if (!search_label_instance){
                            Models.tags_maker(".search-label",{
                                create: false,
                                placeholder: "Search key",
                                plugins: {
                                    'remove_button': {
                                        label: ''
                                    }
                                },
                                onChange:function () {
                                    Models.selectize_height_reinitialized(this);
                                    let other_input = $("input.search-label").not(this.$input);
                                    let other_selectize = Models.get_selectize_instance(other_input);
                                    let select_values = this.getValue().split(",");
                                    if (other_selectize){
                                        other_selectize.clear("silent");
                                        for (let value of select_values){
                                            other_selectize.addItem(value,"silent");
                                        }
                                    }
                                },
                                onInitialize:function () {
                                    let instance = this;
                                    instance.clearOptions();
                                    for (let option of labels){
                                        instance.addOption(option);
                                    }
                                    if ($scope.document_sub_type === "cash_sale" || $scope.document_sub_type === "cash_bill"){
                                        // instance.addItem("document_member_id","silent");
                                        instance.addItem("memo_number","silent");
                                        instance.addItem("company_name","silent");
                                    }
                                    else if ($scope.document_sub_type === "sale_recognition" || $scope.document_sub_type === "stock_recognition"){
                                        instance.addItem("document_member_id","silent");
                                        instance.addItem("issue_date_search","silent");
                                        instance.addItem("memo_number","silent");
                                    }


                                    $(instance.$input).closest(".uk-button-dropdown").on("show.uk.dropdown",function (e) {
                                        Models.selectize_height_reinitialized(instance);

                                    });
                                }
                            });
                        }
                        $("input.search-label").next(".selectize-control").find(".items").on("click", "a", function (e) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                        });


                        if ($routeParams.document_id === undefined){
                            Models.request_sender($http,"get","documents",function (data) {
                                if (data.first_date !== undefined && data.last_date !== undefined){

                                    let authorization_settings = Models.software_setting_by_key("document_authorization",$rootScope);
                                    if (authorization_settings){
                                        let authorize_switch = authorization_settings[document_sub_type];
                                        if (authorize_switch !== undefined && authorize_switch == 1){
                                            $scope.autorization_flag = 1;
                                        }
                                        else{
                                            $scope.autorization_flag = 0;
                                        }
                                    }
                                    $scope.rows = [];
                                    $scope.total = 0;
                                    $scope.skip = 0;
                                    $scope.other.data = {
                                        document_type:$scope.doc_type,
                                        type_option: document_sub_type
                                    };
                                    if ($scope.customer_payments){
                                        $scope.other.data.customer_payments = true;
                                    }
                                    if ($scope.from_main_db){
                                        $scope.other.data.from_main_db = true;
                                    }

                                    $scope.other.data.last_search_date = data.first_date;
                                    $scope.other.data.current_search_date = data.last_date;

                                    $scope.initial_current_date = data.last_date;

                                    $scope.document_list_maker(function (data) {
                                        // console.log(data);
                                        //if data available
                                        $timeout(function () {
                                            altair_documents.init($http,$scope);
                                        });

                                    },function () {
                                        // if data not available
                                        $timeout(function () {
                                            altair_documents.init($http,$scope);
                                        });
                                    });
                                }
                                else{
                                    $timeout(function () {
                                        altair_documents.init($http,$scope);
                                    });
                                }


                            },[0,0,false,true],{
                                data:{
                                    document_type:$scope.doc_type,
                                    type_option:$scope.document_sub_type
                                }
                            });
                        }
                        else{
                            $timeout(function () {
                                altair_documents.init($http,$scope);
                                $(".md-list-outside-search,#document_add").addClass("uk-hidden");
                                $("#documents_list .document-sub-types").addClass("disabled");
                            });
                        }



                    });

                };

                //// save the invoice in server
                $("#page_content").on("click","#document_form [data-button-name]",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let button_name = $(this).attr("data-button-name");
                    // console.log($scope.document_sub_type);

                    if ($scope.document_sub_type){
                        /// add cash sale invoice
                        if ($scope.document_sub_type === "cash_sale" || $scope.document_sub_type === "cash_bill"){
                            let logged_user_type = Models.logged_user_type($rootScope);
                            let worker_id = null;
                            /// check then new customer / vendor data saved
                            let user_selectize = $(".user-selector").get(0).selectize;
                            let selected_value = user_selectize.getValue();
                            if (selected_value !== ""){
                                let user_options = Models.get_list_from_selectize(user_selectize);
                                let user_filter_keys = {
                                    value: selected_value
                                };
                                let filter_user = Models.filter_in_array(user_options,user_filter_keys);
                                if (filter_user){
                                    let user_label = filter_user.label;
                                    if (user_label === selected_value){
                                        Models.notify("Save new user data first");
                                        return ;
                                    }
                                }
                            }

                            let discount_type = "flat";
                            if ($(".discount-type").length){
                                let discount_attr = $(".discount-type button.uk-active").attr('data-type');
                                if (discount_attr === "percent"){
                                    discount_type = "percent";
                                }
                            }


                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    discount_type:discount_type,
                                    document_type:$scope.doc_type
                                }
                            };
                            let special_items_form_data = Models.special_items_form_data($scope);

                            if (!$("[name='discount']").length){
                                other.data.discount = 0;
                            }

                            if (special_items_form_data.length){
                                other.data_list = special_items_form_data;
                            }
                            $scope.rootScope = $rootScope;
                            if (!document_save_process) {
                                document_save_process = 1;
                                let function_name = "add_invoice_bill";
                                if (button_name === "save_draft"){
                                    function_name = "add_invoice_draft";
                                }
                                Models.request_sender($http,"post",function_name,function (data) {
                                    document_save_process = 0;
                                    if (data.status){
                                        if ($rootScope.redirectable_url !== ""){
                                            $location.path($rootScope.redirectable_url);
                                            $rootScope.redirectable_url = "";
                                        }
                                        $scope.initial_current_date = moment().format("YYYY-MM-DD");
                                        if (button_name !== "save_draft"){
                                            let new_document_data = data.data;
                                            $scope.rows.unshift(new_document_data);
                                            $timeout(function () {
                                                if (button_name === "save"){
                                                    altair_documents.open_document($http,$scope);
                                                }
                                                else{
                                                    $("#document_add").click();
                                                }

                                            });

                                            if ($scope.document_sub_type === "cash_bill"){
                                                /// update stock by last stock updates from response data
                                                Models.update_stocks($rootScope,data.stock_updates);
                                            }

                                            if (Models.connection){
                                                // update user wise data
                                                let user_wise_data = data.user_wise_data;
                                                if (user_wise_data !== undefined){
                                                    let receiver_id = data.receiver_id;
                                                    if (receiver_id !== undefined){
                                                        Models.update_user_wise_data($rootScope,receiver_id,user_wise_data,function () {
                                                            Models.get_document_save_users($scope.root,function (users) {
                                                                // console.log(users);
                                                            })
                                                        })
                                                    }
                                                    else{
                                                        Models.notify("Receiver id undefined");
                                                    }

                                                }
                                                else{
                                                    Models.notify("User wise data undefined");
                                                }
                                            }

                                            Models.insert_invoice_bill_data_by_response_in_offline(data,$rootScope);

                                        }
                                        else{
                                            Models.notify("Saved as draft");
                                            $("#document_add").click();
                                        }
                                    }
                                    // console.log(data);

                                },[],other,$scope);
                            }


                        }

                        /// end cash sale condition

                        /// add recognition
                        else if ($scope.document_sub_type === "stock_recognition" || $scope.document_sub_type === "stock_out_recognition"){
                            let logged_user_type = Models.logged_user_type($rootScope);
                            let worker_id = null;
                            /// check then new customer / vendor data saved
                            let user_selectize = $(".user-selector").get(0).selectize;
                            let selected_value = user_selectize.getValue();
                            if (selected_value !== ""){
                                let user_options = Models.get_list_from_selectize(user_selectize);
                                let user_filter_keys = {
                                    value: selected_value
                                };
                                let filter_user = Models.filter_in_array(user_options,user_filter_keys);
                                if (filter_user){
                                    let user_label = filter_user.label;
                                    if (user_label === selected_value){
                                        Models.notify("Save new user data first");
                                        return ;
                                    }
                                }
                            }

                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type
                                }
                            };

                            $scope.rootScope = $rootScope;
                            if (!document_save_process) {
                                document_save_process = 1;

                                let function_name = "add_stock_recognition";
                                if (button_name === "save_draft"){
                                    function_name = "add_stock_recognition_draft";
                                }

                                Models.request_sender($http, "post", function_name, function (data) {
                                    document_save_process = 0;
                                    if (data.status) {
                                        if ($rootScope.redirectable_url !== ""){
                                            $location.path($rootScope.redirectable_url);
                                            $rootScope.redirectable_url = "";
                                        }

                                        $scope.initial_current_date = moment().format("YYYY-MM-DD");
                                        if (button_name !== "save_draft"){
                                            let new_document_data = data.data;
                                            $scope.rows.unshift(new_document_data);
                                            $timeout(function () {
                                                if (button_name === "save") {
                                                    altair_documents.open_document($http, $scope);
                                                }
                                                else {
                                                    $("#document_add").click();
                                                }

                                            });
                                        }
                                        else{
                                            Models.notify("Saved as draft");
                                            $("#document_add").click();
                                        }


                                    }
                                    // console.log(data);

                                }, [], other, $scope);
                            }
                        }
                        /// end recognition condition

                        /// add damage out
                        else if ($scope.document_sub_type === "damage_out"){
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type
                                }
                            };

                            $scope.rootScope = $rootScope;
                            if (!document_save_process) {
                                document_save_process = 1;
                                Models.request_sender($http,"post","add_damage_out",function (data) {
                                    document_save_process = 0;
                                    if (data.status){
                                        $scope.initial_current_date = moment().format("YYYY-MM-DD");

                                        let new_document_data = data.data;
                                        $scope.rows.unshift(new_document_data);
                                        $timeout(function () {
                                            if (button_name === "save"){
                                                altair_documents.open_document($http,$scope);
                                            }
                                            else{
                                                $("#document_add").click();
                                            }

                                        });
                                        /// update stock by last stock updates from response data
                                        Models.update_stocks($rootScope,data.stock_updates);

                                    }
                                    // console.log(data);

                                },[],other,$scope);

                            }

                        }
                        /// end recognition condition

                        /// add manufacture
                        else if ($scope.document_sub_type === "materials_and_finished_goods"){
                            let logged_user_type = Models.logged_user_type($rootScope);

                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type
                                }
                            };

                            $scope.rootScope = $rootScope;
                            if (!document_save_process) {
                                document_save_process = 1;
                                Models.request_sender($http,"post","add_manufacture",function (data) {
                                    document_save_process = 0;
                                    if (data.status){
                                        $scope.initial_current_date = moment().format("YYYY-MM-DD");

                                        let new_document_data = data.data;
                                        $scope.rows.unshift(new_document_data);
                                        $timeout(function () {
                                            if (button_name === "save"){
                                                altair_documents.open_document($http,$scope);
                                            }
                                            else{
                                                $("#document_add").click();
                                            }

                                        });
                                        /// update stock by last stock updates from response data
                                        Models.update_stocks($rootScope,data.stock_updates);
                                    }
                                    // console.log(data);

                                },[],other,$scope);

                            }

                        }
                        /// end manufacture condition

                        // add sale return
                        else if($scope.document_sub_type === "sale_return" || $scope.document_sub_type === "bill_return"){
                            let other = {
                                form_name:$(this).closest("form"),
                            };
                            Models.request_sender($http,"post","add_invoice_bill_return",function (data) {
                                if (data.status) {
                                    let new_document_data = data.data;
                                    $scope.rows.unshift(new_document_data);
                                    $timeout(function () {
                                        altair_documents.open_document($http, $scope);
                                    });
                                }
                            },[],other);

                        }

                        // end sale return condition
                        else if($scope.document_sub_type === "distribution_bill"){
                            let other = {
                                form_name:$(this).closest("form"),
                            };
                            Models.request_sender($http,"post","add_distribution_bill",function (data) {
                                if (data.status){
                                    let new_document_data = data.data;
                                    $scope.rows.unshift(new_document_data);
                                    $timeout(function () {
                                        if (button_name === "save"){
                                            altair_documents.open_document($http,$scope);
                                        }
                                        else{
                                            $("#document_add").click();
                                        }

                                    });
                                }

                            },[],other);
                        }
                        // end transfer bill condition
                        else if($scope.document_sub_type === "transfer_bill"){
                            let other = {
                                form_name:$(this).closest("form"),
                            };
                            if (!document_save_process) {
                                document_save_process = 1;
                                Models.request_sender($http,"post","add_transfer_bill",function (data) {
                                    document_save_process = 0;
                                    if (data.status){
                                        $scope.initial_current_date = moment().format("YYYY-MM-DD");

                                        let new_document_data = data.data;
                                        $scope.rows.unshift(new_document_data);
                                        $timeout(function () {
                                            if (button_name === "save"){
                                                altair_documents.open_document($http,$scope);
                                            }
                                            else{
                                                $("#document_add").click();
                                            }

                                        });
                                        /// update stock by last stock updates from response data
                                        Models.update_stocks($rootScope,data.stock_updates);
                                    }

                                },[],other);

                            }

                        }
                        // end transfer bill condition

                        else if($scope.doc_type === "receipt"){
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    document_sub_type:$scope.document_sub_type,
                                    document_type:$scope.doc_type
                                }
                            };
                            Models.request_sender($http,"post","add_receipt",function (data) {
                                if (data.status){
                                    let new_document_data = data.data;
                                    $scope.rows.unshift(new_document_data);
                                    $timeout(function () {
                                        if (button_name === "save"){
                                            altair_documents.open_document($http,$scope);
                                        }
                                        else{
                                            $("#document_add").click();
                                        }

                                    });
                                }

                            },[],other);
                        }
                        // end receipt condition
                        else if($scope.doc_type === "service"){
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    document_sub_type:$scope.document_sub_type,
                                    document_type:$scope.doc_type
                                }
                            };
                            Models.request_sender($http,"post","add_service",function (data) {
                                if (data.status){
                                    let new_document_data = data.data;
                                    $scope.rows.unshift(new_document_data);
                                    $timeout(function () {
                                        if (button_name === "save"){
                                            altair_documents.open_document($http,$scope);
                                        }
                                        else{
                                            $("#document_add").click();
                                        }

                                    });
                                }

                            },[],other);
                        }
                        // end receipt condition


                    }
                    else{
                        Models.notify("Document sub type undefined");
                    }
                });

                ///update document data
                $("#page_content").on("click","#document_edit_form [data-button-name]",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let button_name = $(this).attr("data-button-name");

                    if ($scope.document_sub_type){
                        if($scope.document_sub_type === "cash_sale" && button_name === 'undelivered_cancel'){
                            let edit_data = $('#document_edit_form').data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:edit_data.document_row_id,
                                }
                            };
                            Models.request_sender($http,"post","add_undelivered_cancel",function (data) {
                                if (data.status){
                                    let document_id = edit_data.document_id;
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_id);
                                        let delivery_status = data.delivery_status;
                                        let color_class = Models.delivery_status_class(delivery_status);
                                        let status_name = Models.delivery_status_name(delivery_status);
                                        let status_element = $("[data-document-id="+document_id+"]").find(".payment-status");
                                        Models.remove_badge_class(status_element);
                                        status_element.addClass(color_class).text(status_name);
                                    });


                                }

                            },[],other);
                        }

                        /// edit cash sale draft
                        else if ($scope.document_sub_type === "cash_sale_draft"){
                            let edit_data = $('#document_edit_form').data();
                            let document_id = edit_data.document_id;
                            let logged_user_type = Models.logged_user_type($rootScope);
                            let worker_id = null;
                            /// check then new customer / vendor data saved
                            let user_selectize = $(".user-selector").get(0).selectize;
                            let selected_value = user_selectize.getValue();
                            if (selected_value !== ""){
                                let user_options = Models.get_list_from_selectize(user_selectize);
                                let user_filter_keys = {
                                    value: selected_value
                                };
                                let filter_user = Models.filter_in_array(user_options,user_filter_keys);
                                if (filter_user){
                                    let user_label = filter_user.label;
                                    if (user_label === selected_value){
                                        Models.notify("Save new user data first");
                                        return ;
                                    }
                                }
                            }

                            let discount_type = "flat";
                            if ($(".discount-type").length){
                                let discount_attr = $(".discount-type button.uk-active").attr('data-type');
                                if (discount_attr === "percent"){
                                    discount_type = "percent";
                                }
                            }


                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    discount_type:discount_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:edit_data.document_row_id,
                                    document_id:edit_data.document_id,
                                }
                            };
                            let special_items_form_data = Models.special_items_form_data($scope);

                            if (!$("[name='discount']").length){
                                other.data.discount = 0;
                            }

                            if (special_items_form_data.length){
                                other.data_list = special_items_form_data;
                            }
                            $scope.rootScope = $rootScope;
                            if (!document_save_process) {
                                document_save_process = 1;
                                let function_name = "edit_cash_sale_draft";
                                let send_type = "update";
                                if (button_name === "save_invoice"){
                                    function_name = "draft_to_invoice";
                                    send_type = "post";
                                }
                                Models.request_sender($http,send_type,function_name,function (data) {
                                    document_save_process = 0;
                                    if (data.status){
                                        $scope.initial_current_date = moment().format("YYYY-MM-DD");
                                        if(send_type === "update"){
                                            altair_documents.open_document($http,$scope,document_id);
                                        }
                                        else{
                                            let index = Models.index_number($scope.rows, "document_id", document_id);
                                            if (index !== -1) {
                                                $scope.rows.splice(index, 1);
                                                $timeout(function () {
                                                    altair_documents.open_document($http, $scope);
                                                });
                                            }
                                            // else {
                                            //     Models.notify("Delete row item not found");
                                            // }
                                        }

                                    }
                                    // console.log(data);

                                },[],other,$scope);
                            }


                        }
                        /// edit stock recognition draft
                        else if ($scope.document_sub_type === "stock_recognition_draft"){
                            let edit_data = $('#document_edit_form').data();
                            let document_id = edit_data.document_id;
                            let logged_user_type = Models.logged_user_type($rootScope);
                            let worker_id = null;
                            /// check then new customer / vendor data saved
                            let user_selectize = $(".user-selector").get(0).selectize;
                            let selected_value = user_selectize.getValue();
                            if (selected_value !== ""){
                                let user_options = Models.get_list_from_selectize(user_selectize);
                                let user_filter_keys = {
                                    value: selected_value
                                };
                                let filter_user = Models.filter_in_array(user_options,user_filter_keys);
                                if (filter_user){
                                    let user_label = filter_user.label;
                                    if (user_label === selected_value){
                                        Models.notify("Save new user data first");
                                        return ;
                                    }
                                }
                            }

                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:edit_data.document_row_id,
                                    document_id:edit_data.document_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            if (!document_save_process) {
                                document_save_process = 1;

                                let function_name = "edit_stock_recognition_draft";
                                let send_type = "update";
                                if (button_name === "save_stock_in"){
                                    function_name = "draft_to_stock_in";
                                    send_type = "post";
                                }

                                Models.request_sender($http, send_type, function_name, function (data) {
                                    document_save_process = 0;
                                    if (data.status) {
                                        if(send_type === "update"){
                                            altair_documents.open_document($http,$scope,document_id);
                                        }
                                        else{
                                            let index = Models.index_number($scope.rows, "document_id", document_id);
                                            if (index !== -1) {
                                                $scope.rows.splice(index, 1);
                                                $timeout(function () {
                                                    altair_documents.open_document($http, $scope);
                                                });
                                            }
                                            // else {
                                            //     Models.notify("Delete row item not found");
                                            // }
                                        }


                                    }
                                    // console.log(data);

                                }, [], other, $scope);
                            }
                        }

                        /// edit cash sale invoice
                        else if ($scope.document_sub_type === "cash_sale" || $scope.document_sub_type === "cash_bill"){
                            let document_info = $("#document_edit_form").data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:document_info.document_row_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            Models.request_sender($http,"update","edit_invoice_bill",function (data) {
                                if (data.status){
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_info.document_id);
                                    });

                                }
                                // console.log(data);

                            },[],other,$scope);

                        }
                        /// end cash sale condition

                        /// edit undelivered cancel
                        else if ($scope.document_sub_type === "undelivered_cancel"){
                            let document_info = $("#document_edit_form").data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:document_info.document_row_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            Models.request_sender($http,"update","edit_undelivered_cancel",function (data) {
                                if (data.status){
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_info.document_id);
                                    });


                                }
                                // console.log(data);

                            },[],other,$scope);

                        }
                        /// end undelivered cancel condition

                        /// edit return
                        else if ($scope.document_sub_type === "sale_return" || $scope.document_sub_type === "bill_return"){
                            let document_info = $("#document_edit_form").data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:document_info.document_row_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            Models.request_sender($http,"update","edit_invoice_bill_return",function (data) {
                                if (data.status){
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_info.document_id);
                                    });

                                }
                                // console.log(data);

                            },[],other,$scope);

                        }
                        /// end cash sale condition


                        /// edit recognition
                        else if ($scope.document_sub_type === "sale_recognition" || $scope.document_sub_type === "stock_recognition" || $scope.document_sub_type === "stock_out_recognition"){
                            let document_info = $("#document_edit_form").data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:document_info.document_row_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            Models.request_sender($http,"update","edit_recognition",function (data) {
                                if (data.status){
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_info.document_id);
                                    });

                                }
                                // console.log(data);

                            },[],other,$scope);

                        }
                        /// end cash sale condition

                        /// edit transfer
                        else if ($scope.document_sub_type === "transfer_bill"){
                            let document_info = $("#document_edit_form").data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:document_info.document_row_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            Models.request_sender($http,"update","edit_transfer",function (data) {
                                if (data.status){
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_info.document_id);
                                    });

                                }
                                // console.log(data);

                            },[],other,$scope);

                        }
                        /// end transfer condition

                        /// edit damage out
                        else if ($scope.document_sub_type === "damage_out"){
                            let document_info = $("#document_edit_form").data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:document_info.document_row_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            Models.request_sender($http,"update","edit_damage_out",function (data) {
                                if (data.status){
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_info.document_id);
                                    });

                                }
                                // console.log(data);

                            },[],other,$scope);

                        }
                        /// end damage out condition

                        /// edit delivery change
                        else if ($scope.document_sub_type === "delivery_change"){
                            let document_info = $("#document_edit_form").data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:document_info.document_row_id,
                                }
                            };

                            $scope.rootScope = $rootScope;
                            Models.request_sender($http,"update","edit_delivery_change",function (data) {
                                if (data.status){
                                    $timeout(function () {
                                        altair_documents.open_document($http,$scope,document_info.document_id);
                                    });

                                }
                                // console.log(data);

                            },[],other,$scope);

                        }
                        /// end delivery change condition


                        // delivery change add condition
                        else if($scope.document_sub_type === "delivery_challan" && button_name === 'change'){
                            let edit_data = $('#document_edit_form').data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:edit_data.document_row_id,
                                }
                            };
                            Models.request_sender($http,"post","add_delivery_change",function (data) {
                                if (data.status){
                                    $timeout(function () {

                                        altair_documents.open_document($http,$scope,edit_data.document_id);
                                    });
                                    /// update stock by last stock updates from response data
                                    Models.update_stocks($rootScope,data.stock_updates);
                                }

                            },[],other);
                        }
                        // end delivery change condition

                        // delivery return add condition
                        else if($scope.document_sub_type === "delivery_challan" && button_name === 'return'){
                            let edit_data = $('#document_edit_form').data();
                            let other = {
                                form_name:$(this).closest("form"),
                                data:{
                                    type_option:$scope.document_sub_type,
                                    document_type:$scope.doc_type,
                                    document_row_id:edit_data.document_row_id,
                                }
                            };
                            Models.request_sender($http,"post","add_delivery_return",function (data) {
                                if (data.status){
                                    $timeout(function () {

                                        altair_documents.open_document($http,$scope,edit_data.document_id);
                                    });
                                    /// update stock by last stock updates from response data
                                    Models.update_stocks($rootScope,data.stock_updates);
                                }

                            },[],other);
                        }
                        // end delivery return condition


                    }
                    else{
                        Models.notify("Document sub type undefined");
                    }
                });

                /// document delete
                $("#page_content").on("click",".document-delete",function () {
                    let document_id = $(this).attr("data-id");
                    let other = {};
                    let document_data = $("#document_preview").data();
                    if ($scope.document_sub_type === "cash_sale" || $scope.document_sub_type === "cash_bill"){
                        if (document_data.sale_return){
                            Models.notify("Delete not possible. Because return is available");
                            return false;
                        }

                    }
                    else if ($scope.document_sub_type === "sale_return" || $scope.document_sub_type === "bill_return"){
                        // if (document_data.support_document_id !== ""){
                        //     Models.notify("Delete not possible. Withdrawal receipt is available");
                        //     return false;
                        // }

                    }


                    let logged_user_type = Models.logged_user_type($rootScope);
                    if (logged_user_type !== "system_designer"){
                        Models.delete_confirm(function () {
                            let form_content = $(".modal-with-delete-reason");
                            let password = form_content.find("[name='password']").val();
                            let reason = form_content.find("[name='reason']").val();
                            let password_confirm_data = {
                                data:{
                                    password:password,
                                    reason:reason,
                                }
                            };
                            Models.request_sender($http,"get","password_checker",function (response) {
                                if (response.status) {
                                    Models.request_sender($http, "other", "document_deleter", function (data) {
                                        if (data.status) {
                                            let delete_type = $scope.document_sub_type+"_delete";

                                            password_confirm_data.data.table_name = "documents";
                                            password_confirm_data.data.affected_id = data.document_row_id;
                                            password_confirm_data.data.delete_type = delete_type;
                                            Models.request_sender($http, "post", "add_delete_reason", function (reason_response) {
                                                if (reason_response.status) {

                                                }
                                            }, [], password_confirm_data);

                                            let index = Models.index_number($scope.rows, "document_id", document_id);
                                            if (index !== -1) {
                                                $scope.rows.splice(index, 1);
                                                $timeout(function () {
                                                    altair_documents.open_document($http, $scope);
                                                });
                                            }
                                            else {
                                                Models.notify("Delete row item not found");
                                            }
                                            Models.document_delete_in_offline_by_response(Number(data.document_row_id), $rootScope);
                                        }
                                    }, ["'" + document_id + "'", "'" + $scope.document_sub_type + "'"]);
                                }

                            },[],password_confirm_data);

                        },function () {

                        },{onModalShow:function (modal) {
                                $(".modal-with-delete-reason").css({"font-size":"14px"});
                                Models.init_requirement()
                            }});
                    }
                    else{
                        Models.confirm(function () {
                            Models.request_sender($http, "other", "document_deleter", function (data) {
                                if (data.status) {

                                    let index = Models.index_number($scope.rows, "document_id", document_id);
                                    if (index !== -1) {
                                        $scope.rows.splice(index, 1);
                                        $timeout(function () {
                                            altair_documents.open_document($http, $scope);
                                        });
                                    }
                                    else {
                                        Models.notify("Delete row item not found");
                                    }
                                    Models.document_delete_in_offline_by_response(Number(data.document_row_id), $rootScope);
                                }
                            }, ["'" + document_id + "'", "'" + $scope.document_sub_type + "'"]);
                        });

                    }
                });

                /// edit cancel
                $("#page_content").on("click",".edit-cancel-button,.delivery-challan-cancel-button,.undelivered-cancel-cancel-button",function () {
                    let document_id = $(this).attr("data-cancel-id");
                    altair_documents.open_document($http,$scope,document_id);
                });

                $("#page_content").on("click","#document .cancel-button",function () {
                    if ($scope.rows.length){
                        altair_documents.open_document($http,$scope);
                    }
                    else{
                        altair_documents.open_empty_document($http,$scope);
                    }

                });



                ///support document delete
                $("#page_content").on("click",".support-document-deleter",function () {
                    let target_element = $(this);
                    let id = $(this).attr("data-id");
                    Models.confirm(function () {
                        Models.request_sender($http,"other","support_document_deleter",function (data) {
                            if (data.status){
                                target_element.closest(".support-document-item").remove();
                                if (!$(".support-document-item").length){
                                    $(".support-document-heading").after('<div class="uk-badge uk-badge-warning  uk-margin-bottom">Empty</div>');
                                }
                            }
                        },["'"+id+"'"]);
                    });

                });

                /// document authorized
                $("#page_content").on("click",".document-authorize",function () {
                    let document_row_id = $(this).attr("data-id");
                    let preview_element = $("#document_preview");
                    let document_id = preview_element.data().document_id;
                    let other = {
                        data:{
                            logged_user_id:logged_user_id
                        }
                    };
                    Models.confirm(function () {
                        Models.request_sender($http,"post","document_authorize",function (data) {
                            if (data.status){
                                altair_documents.open_document($http,$scope,document_id);
                                let document_element = $("#documents_list").find("[data-document-row-id='"+document_row_id+"']");
                                document_element.find(".authorize-status").addClass("uk-badge-success").removeClass("uk-badge-danger").text("Authorized");
                            }
                        },["'"+document_row_id+"'"]);
                    });

                });

                /// document checked
                $("#page_content").on("click",".document-check",function () {
                    let document_row_id = $(this).attr("data-id");
                    let preview_element = $("#document_preview");
                    let document_id = preview_element.data().document_id;
                    let other = {
                        data:{
                            logged_user_id:logged_user_id
                        },
                        form_name:".document-check-form"
                    };
                    let template = $("#check_template").html();
                    if (template !== undefined){
                        Models.confirm_positive(template,function () {
                            Models.request_sender($http,"post","document_check",function (data) {
                                if (data.status){
                                    altair_documents.open_document($http,$scope,document_id);
                                    let document_element = $("#documents_list").find("[data-document-row-id='"+document_row_id+"']");
                                    let status_class = "uk-badge-danger";
                                    if (data.check_digit === 1){
                                        status_class = "uk-badge-info";
                                    }
                                    else if (data.check_digit === 3){
                                        status_class = "uk-badge-warning";
                                    }

                                    document_element.find(".check-status").removeClass("uk-badge-danger uk-badge-warning uk-badge-info").addClass(status_class).text(data.check_text);
                                }
                            },["'"+document_row_id+"'"],other);
                        },function () {
                            /// on cancel action
                        },{
                            onModalShow:function (modal) {
                                let elem = $(modal.dialog);
                                elem.addClass("content-modal");
                                Models.init_requirement();

                                $(".check-radios [type='radio']").on('ifChecked', function(event){
                                    let target = $(this);
                                    let id = target.attr("id");
                                    if (id === "check_type_3"){
                                        $(".other-status-field").removeClass("uk-hidden");
                                    }
                                    else{
                                        $(".other-status-field").addClass("uk-hidden");
                                    }
                                });
                            }
                        });
                    }


                });
                /// document clone
                $("#page_content").on("click",".document-clone",function () {
                    let document_row_id = $(this).attr("data-id");
                    let other = {
                        data:{
                            document_row_id:document_row_id
                        },
                    };
                    let function_name = "";
                    if ($scope.document_sub_type === "cash_sale"){
                        function_name = "add_invoice_clone";
                    }
                    else if ($scope.document_sub_type === "stock_recognition"){
                        function_name = "add_stock_recognition_clone";
                    }


                    Models.request_sender($http,"post",function_name,function (data) {
                        if (data.status){
                            Models.notify("Cloned to draft");
                        }
                    },[],other);


                });


                /// document pos print
                $("#page_content").on("click",".pos-print",function () {
                    let document_id = $(this).attr("data-id");
                    let pos_print_active = Models.software_setting_by_key("pos",$rootScope);
                    if (pos_print_active){
                        let form_data = Models.form_data_maker("",{document_id:document_id});
                        Models.$http($http,form_data,function (data) {
                            let print_setting = Models.user_setting_by_key("pos_print",$rootScope);
                            if (typeof data == "object"){
                                Models.informer(data);
                            }
                            else{
                                if(print_setting){
                                    if (print_setting.printer_type === "mobile_bluetooth"){
                                        window.location.href = data;
                                    }
                                    else{
                                        Models.server_response(data);
                                    }

                                }
                                else{
                                    Models.notify("Pos print setting not found");
                                }
                            }
                        },true,"pos-print",false);
                    }

                });

                /// document payment details
                $("#page_content").on("click",".payment-button,.payment-form-cancel",function (e) {
                    e.stopPropagation();
                    let form_parent = $(".payment-form");
                    if (form_parent.hasClass("uk-hidden")){
                        form_parent.removeClass("uk-hidden");

                        let preview_element = $("#document_preview");
                        let data = preview_element.data();
                        let payment_amount = data.payment_amount;
                        // $(".payment-form [name='amount']").val(payment_amount);
                        altair_uikit.reinitialize_grid_margin();
                        Models.init_requirement();
                        altair_md.checkbox_radio();

                        if (!Number(data.bank_reconciliation)){
                            if (Models.connection){
                                $(".reconciliation-box").removeClass("hidden");
                            }
                            else{
                                $(".reconciliation-box").addClass("hidden");
                            }

                            let selectize = $(".payment-method-selectize").get(0).selectize;
                            if (selectize === undefined){
                                Models.custom_selectize(".payment-method-selectize",{
                                    onInitialize: function () {
                                        selectize = this;
                                        let branch_id = null;
                                        let customer_payments = false;
                                        if ($scope.customer_payments){
                                            let document_data = $("#document_preview").data();
                                            branch_id = document_data.branch_id;
                                            $(".bank-details p,.mobile-bank-details p").addClass("uk-hidden");
                                            customer_payments = true;
                                        }
                                        if ($scope.public_view){
                                            let document_data = $("#document_preview").data();
                                            branch_id = document_data.branch_id;
                                            $(".bank-details p,.mobile-bank-details p").addClass("uk-hidden");
                                        }
                                        if ($scope.from_main_db){
                                            customer_payments = true;
                                        }

                                        Models.get_bank_cashes($http,$rootScope,function (data) {

                                            for (let item of data){
                                                let new_object = new Object();
                                                Object.assign(new_object,item);
                                                if (!item.account_number){
                                                    item.account_number = '';
                                                }
                                                if (item.type === "cash"){
                                                    new_object.account_number = "";
                                                }
                                                else{
                                                    new_object.account_number = "Ac: "+item.account_number;
                                                }

                                                new_object.label = item.name;
                                                new_object.value = item.bank_id;

                                                if (item.type !== "self"){
                                                    if ($scope.customer_payments){
                                                        if (new_object.type !== "cash"){
                                                            selectize.addOption(new_object);
                                                        }
                                                    }
                                                    else{
                                                        selectize.addOption(new_object);
                                                    }
                                                }

                                            }
                                        },branch_id,customer_payments);

                                    },
                                    onChange:function (value) {
                                        let bank_reconciliation_checkbox = $("#bank_reconciliation");
                                        let mobile_bank_reconciliation_checkbox = $("#mobile_bank_reconciliation");
                                        mobile_bank_reconciliation_checkbox.iCheck("uncheck");
                                        bank_reconciliation_checkbox.iCheck("uncheck");
                                        let reconciliation_required = false;
                                        if ($scope.customer_payments){
                                            reconciliation_required = true;
                                        }
                                        else if ($scope.public_view){
                                            reconciliation_required = true;
                                        }

                                        let bank_id_selectize = this;
                                        let options = Models.get_list_from_selectize(bank_id_selectize);
                                        let bank_id = bank_id_selectize.getValue();
                                        // get this bank info
                                        let bank_info = Models.custom_filter(options,"value",bank_id);
                                        if (bank_info !== undefined){
                                            let type_name = bank_info.type;
                                            Models.payment_details_switch(type_name,reconciliation_required);
                                        }
                                        else{
                                            // Models.notify("Bank type undefined");
                                        }

                                    },
                                    render: {
                                        option: function(data, escape) {
                                            return  '<div class="option">' +
                                                '' + escape(data.name) +
                                                '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                                '</div>';
                                        },
                                        item: function(data, escape) {
                                            return '<div class="item">' +
                                                '' + escape(data.name) +
                                                '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                                '</div>';
                                        }
                                    },
                                });
                            }

                            if($scope.document_sub_type === "distributed_bill" || $scope.document_sub_type === "transferred_bill"){
                                Models.custom_selectize(".to-payment-method-selectize",{
                                    onInitialize:function () {
                                        let that = this;
                                        Models.request_sender($http,"get","bank_cashes",function (response) {
                                            if (response.find_data !== undefined){
                                                for (let item of response.find_data){
                                                    let new_object = new Object();
                                                    Object.assign(new_object,item);
                                                    if (!item.account_number){
                                                        item.account_number = '';
                                                    }
                                                    if (item.type === "cash"){
                                                        new_object.account_number = "";
                                                    }
                                                    else{
                                                        new_object.account_number = "Ac: "+item.account_number;
                                                    }

                                                    new_object.label = item.name;
                                                    new_object.value = item.bank_id;
                                                    if (item.type !== "self"){
                                                        if ($scope.customer_payments){
                                                            if (new_object.type !== "cash"){
                                                                that.addOption(new_object);
                                                            }
                                                        }
                                                        else{
                                                            that.addOption(new_object);
                                                        }
                                                    }


                                                }
                                            }
                                        },["'"+data.distribution_branch_id+"'"]);
                                    },
                                    render: {
                                        option: function(data, escape) {
                                            return  '<div class="option">' +
                                                '' + escape(data.name) +
                                                '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                                '</div>';
                                        },
                                        item: function(data, escape) {
                                            return '<div class="item">' +
                                                '' + escape(data.name) +
                                                '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                                '</div>';
                                        }
                                    },
                                });
                            }

                        }
                    }
                    else{
                        form_parent.addClass("uk-hidden");
                    }

                });

                $("#page_content").on("submit",".payment-form form",function (e) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    let this_form = this;
                    let preview_element = $("#document_preview");
                    let document_row_id = preview_element.data().document_row_id;
                    let document_id = preview_element.data().document_id;
                    let payment_amount = preview_element.data().payment_amount;
                    payment_amount = Number(payment_amount);
                    let input_amount = $(".payment-form [name='amount']").val();
                    input_amount = Number(input_amount);
                    if (input_amount > payment_amount){
                        Models.notify("Amount not more than "+ payment_amount);
                        return;
                    }
                    else if(input_amount <= 0){
                        Models.notify("Amount not less than 0");
                        return;
                    }

                    Models.confirm(function () {
                        let other = {
                            form_name: this_form,
                            data: {
                                document_row_id: document_row_id,
                                document_type:$scope.doc_type,
                                document_sub_type: $scope.document_sub_type
                            }
                        };
                        if ($scope.customer_payments){
                            other.data.customer_payments = true;
                        }
                        if ($scope.from_main_db){
                            other.data.from_main_db = true;
                        }
                        if ($scope.public_view){
                            other.data.public_view = true;
                        }
                        let bank_id_selectize = $(".payment-method-selectize").get(0).selectize;
                        let options = Models.get_list_from_selectize(bank_id_selectize);
                        let bank_id = bank_id_selectize.getValue();
                        // get this bank info
                        let bank_info = Models.custom_filter(options,"value",bank_id);
                        if (bank_info !== undefined){
                            let type_name = bank_info.type;
                            other.data.bank_type = type_name;
                            other.data.payment_mode = type_name;
                        }
                        else{
                            Models.notify("Bank type undefined");
                            return ;
                        }
                        $scope.rootScope = $rootScope;
                        Models.request_sender($http,"post","payment",function (data) {
                            if (data.status){
                                if ($scope.public_view){
                                    altair_documents.open_document($http,$scope,document_id);
                                }
                                else{
                                    $("[data-document-id="+document_id+"]").eq(0).trigger("click");
                                }


                                Models.notify("Done");
                                if (data.payment_status !== undefined){
                                    let payment_status = data.payment_status;
                                    let color_class = Models.payment_status_class(payment_status);
                                    let status_name = Models.payment_status_name(payment_status);
                                    let status_element = $("[data-document-id="+document_id+"]").find(".payment-status");
                                    Models.remove_badge_class(status_element);
                                    status_element.addClass(color_class).text(status_name);

                                }
                                Models.insert_invoice_bill_data_by_response_in_offline(data,$rootScope);
                            }
                            else{
                                Models.notify("Payment failed");
                            }

                        },[],other,$scope);
                    })
                });

                $("#page_content").on("click",".user-save",function (e) {
                    let user_type = "customer";
                    if ($scope.doc_type === "bill"){
                        user_type = "vendor";
                    }
                    e.stopImmediatePropagation();
                    let user_form = $(".new-user-form");
                    let name_field = user_form.find("[name='name']");
                    let company_name_field = user_form.find("[name='company_name']");
                    let bangla_company_name_field = user_form.find("[name='bangla_company_name']");
                    let mobile_field = user_form.find("[name='mobile']");
                    let email_field = user_form.find("[name='email']");
                    let address_line_1_field = user_form.find("[name='address_line_1']");
                    let address_line_2_field = user_form.find("[name='address_line_2']");
                    let english_address_field = user_form.find("[name='english_address']");
                    let area_field = user_form.find("[name='area']");
                    let sales_person = user_form.find("[name='sales_person']");
                    let name = name_field.val();
                    let company_name = company_name_field.val();
                    let email = email_field.val();
                    let mobile = mobile_field.val();
                    let address_line_1 = address_line_1_field.val();
                    let address_line_2 = address_line_2_field.val();
                    let english_address = english_address_field.val();
                    let area = area_field.val();
                    let bangla_company_name = bangla_company_name_field.val();
                    let other = {
                        data:{
                            name:name,
                            email:email,
                            company_name:company_name,
                            bangla_company_name:bangla_company_name,
                            mobile:mobile,
                            address_line_1:address_line_1,
                            address_line_2:address_line_2,
                            english_address:english_address,
                            area:area,
                            active:1,
                            from_document:1
                        }
                    };
                    if (sales_person.length){
                        other.data.sales_person = sales_person.val();
                    }
                    $scope.rootScope = $rootScope;
                    Models.request_sender($http,"post","add_customer_vendor",function (data) {
                        if (data.status){
                            Models.insert_customer_data_by_response_in_offline(data,$rootScope);
                            let member_id = data.member_id;
                            let other = {

                            };
                            Models.request_sender($http,"get","customer_vendor_info",function (data) {
                                if (data.user_id !== undefined) {
                                    let user_selectize = $(".user-selector").get(0).selectize;
                                    let user_name = data.company_name;
                                    data.label = user_name;
                                    data.value = data.user_id;
                                    user_selectize.removeOption(user_name);
                                    user_selectize.addOption(data);
                                    user_selectize.setValue(data.user_id,"silent");
                                    name_field.val("");
                                    company_name_field.val("");
                                    email_field.val("");
                                    mobile_field.val("");
                                    address_line_1_field.val("");
                                    address_line_2_field.val("");
                                    english_address_field.val("");
                                    bangla_company_name_field.val("");
                                    user_form.addClass("uk-hidden");

                                    let template = $(".user-template").html();
                                    let compile = Handlebars.compile(template)(data);
                                    $(".user-info").html(compile);
                                    Models.empty_service_item();
                                }
                                else{
                                    Models.notify("user info not found");
                                }
                            },["'"+member_id+"'",true]);
                        }

                        // console.log(data);
                    },["'"+user_type+"'"],other,$scope);
                });
                $("#page_content").on("click",".user-cancel",function () {
                    let user_form = $(".new-user-form");
                    let user_selectize = $(".user-selector").get(0).selectize;
                    let options = Models.get_list_from_selectize(user_selectize);
                    user_selectize.setValue("","silent");
                    $(".user-info").html("");
                    for (let item of options){
                        let user_id = item.user_id;
                        let value = item.value;
                        if (user_id === undefined){
                            user_selectize.removeOption(value);
                        }
                    }

                    user_form.addClass("uk-hidden");
                });
                $("#page_content").on("click",".mail-sender",function (e) {
                    let ckeditor;
                    let element = $(e.target);
                    let template_type = element.attr("data-type");
                    let template = $("#mailer_sender_template").html();
                    let document_data = $("#document_preview").data();
                    if (template !== undefined){
                        Models.request_sender($http,"get","software_info",function (data) {
                            let template_content = data[template_type];
                            let context = {
                                title: Models.readable_text("Send "+template_type),
                                email: document_data.receiver_email,
                                document_id: document_data.document_id,
                                template: template_content
                            };
                            template = Models.compiler(template,context);
                            Models.confirm(function () {
                                //on confirm
                                let other = {
                                    form_name:".mail-sender-form",
                                    data:{
                                        email: context.email,
                                        document_type_option: $scope.document_sub_type,
                                        document_type:$scope.doc_type,
                                        document_id:context.document_id,
                                        template_type:template_type
                                    }
                                };
                                Models.request_sender($http,"post","document_mail_send",function (response) {
                                    if (response.status){
                                        Models.notify("Mail send done");
                                    }
                                    else{
                                        Models.notify("Mail send failed!");
                                    }
                                },[],other);
                            },template,function () {
                                //on cancel
                            },{
                                onModalShow:function (modal) {
                                    setTimeout(function() {
                                        // reinitialize uikit margin
                                        altair_uikit.reinitialize_grid_margin();
                                    },290);
                                    Models.init_requirement();

                                    let element = $(modal.dialog);
                                    let editor = Models.ck_editor_init();
                                    let template_params = Models.template_params();
                                    editor.init({
                                        onInit:function (instance) {
                                            ckeditor = instance;
                                        },
                                        template_params_option:true,
                                        template_params:template_params,
                                    });
                                },
                                labels:{Ok:"Send"}
                            })
                        });
                    }



                });
            });
        });



    });
}]);

// Help
app.controller("help",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $timeout(function () {
        altair_md.video_player();
    });
}]);
// compress
app.controller("initiate",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","initiative_info",function (response) {
            $scope.initiate_data = response;
            $timeout(function () {
                Models.init_requirement();
                altair_md.card_overlay();
            });
        });


    });

    $scope.script_compress = function () {
        Models.request_sender($http,'get','initiate',function (data,status) {
            Models.add_action(data,$location);
        });
    };
    $scope.backup_format = function () {
        Models.request_sender($http,'other','sub_domain_db_format_backup',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);
            }

        });
    };

    $scope.update_databases = function () {
        Models.request_sender($http,'other','sub_domain_database_update',function (data,status) {
            if(data.status){
                $scope.initiate_data.database_update = data.update_info;
                Models.add_action(data,$location);
            }

        });
    };
    $scope.main_domain_database_update = function () {
        Models.request_sender($http,'other','main_domain_database_update',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);
            }

        });
    };
    $scope.main_database_backup = function () {
        Models.request_sender($http,'other','main_database_backup',function (data,status) {
            if (data.status){
                Models.add_action(data,$location);

                let main_domain = Models.main_domain($rootScope);
                let site_protocol = Models.site_protocol($rootScope);
                let link = site_protocol + "://" + main_domain + "/initializer/royal-group-production.sql";

                Models.file_downloader($http,{
                    file_path:link,
                    file_name:"Database file "
                },function () {

                },true);

            }

        });
    };

    $scope.system_normal_reset = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','system_normal_reset',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Your system data will be permanently deleted.");

    };
    $scope.clear_documents_and_stock = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','clear_documents_and_stock',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Your Documents and stock permanently clear.");

    };

    $scope.stock_fix_by_generated_data = function () {
        Models.confirm(function () {
            Models.request_sender($http,'other','stock_fix_by_generated_data',function (data,status) {
                if (data.status){
                    Models.add_action(data,$location);
                }

            });
        },"Are you sure? Last ending balance will be clear and stock has been changed.");

    };







}]);

app.controller("add_controller",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "";
    $scope.controller_type = undefined;
    $scope.access_menus_switch = 0;
    $scope.permission_parts_switch = 0;
    $scope.permission_parts_branches = 0;
    $scope.device_permission = 0;
    $scope.mpo_switch = 0;
    $scope.mpo_switch_on = function(){
        // assign territory selector
        let options = {
            type:"territory",
            class_name:".territory-chooser",
            multiple:true

        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);
    };

    let controller_type = $routeParams.controller_type;

    if (controller_type === "admin"){
        $scope.page_title = "Add new admin";
    }
    else if(controller_type === "promoter"){
        $scope.page_title = "Add new promoter";
    }
    else if(controller_type === "worker"){
        $scope.page_title = "Add new worker";
    }
    else if(controller_type === "system_designer"){
        $scope.page_title = "Add new system designer";
    }
    if ($scope.page_title !== ""){
        $scope.controller_type = controller_type;
    }

    Models.get_basic_info($http,$rootScope,function () {
        if ($scope.controller_type){

            if ($scope.controller_type === "admin"){
                $scope.access_menus_switch = 1;
                $scope.permission_parts_switch = 1;
                $scope.permission_branches_switch = 1;
                $scope.device_permission = 1;
            }
            else if ($scope.controller_type === "worker"){
                $scope.permission_parts_switch = 1;
            }

            // if multiple branch switch off . the branch selector hidden
            let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
            if (!multiple_branch_setting){
                $scope.permission_parts_switch = 0;
            }



            Models.request_sender($http,"get","controller_enrol_basic_info",function (data) {
                // console.log(data);
                if (data.status){
                    let member_id = data.member_id;
                    $scope.member_id = member_id;
                    $scope.estimate_access_menus = Models.tree_maker(data.access_menus);
                    $scope.permission_parts = Models.tree_maker(data.permission_parts);
                    $scope.permission_branches = data.permission_branches;

                    if ($scope.controller_type === "admin"){
                        $timeout(function () {
                            altair_tree.tree_a();
                            altair_tree.tree_a(".access-permission-parts");
                            altair_tree.tree_a(".access-permission-branches");
                        });
                    }
                    else if ($scope.controller_type === "worker"){
                        $timeout(function () {
                            altair_tree.tree_a(".access-permission-parts");
                        });
                    }
                    Models.init_requirement();


                }

            },["'"+$scope.controller_type+"'"]);

            /// let's work here for add information
            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
                Models.dropify({
                    error: {
                        'minWidth': 'The image width is too small 50px min.',
                        'maxWidth': 'The image width is too big 50px max.',
                        'minHeight': 'The image height is too small 120px min).',
                        'maxHeight': 'The image height is too big 120px max.',
                    }
                },".signature-dropify");
                Models.dropify({
                    messages: {
                        'default': 'Upload',
                        'replace': '',
                        'remove':  'x',
                        'error':   'Ooops'
                    }
                },".profile-dropify");
                /// assign designation selector
                let options = {
                    type:"designation",
                    onChange:function (value,instance) {
                        let options = Models.get_list_from_selectize(instance);
                        let option_info = Models.custom_filter(options,"value",value);
                        if (option_info !== undefined){
                            let tag_name = option_info.label;
                            if (tag_name === "MPO"){
                                $scope.$applyAsync(function () {
                                    $scope.mpo_switch = 1;
                                });
                            }
                            else{
                                $scope.$applyAsync(function () {
                                    $scope.mpo_switch = 0;
                                });
                            }
                        }
                    }
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                // assign blood group selector
                options = {
                    type:"blood_group",
                    class_name:".blood-tag-chooser"

                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                // assign department selector
                options = {
                    type:"department",
                    class_name:".department-tag-chooser"

                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                let weekly_calender = null;
                let weekly_calender_init = null;
                $(".login-schedule [data-switchery]").change(function () {
                    let status = $(this).prop("checked");
                    if (status){
                        if (!weekly_calender){
                            weekly_calender = Models.working_schedule_calendar_init();
                        }
                        if (!weekly_calender_init){
                            let calender_option = {};
                            weekly_calender_init = weekly_calender.init($(".scheduler").not(".jqs"),calender_option);
                        }

                        $(".schedule-container").removeClass("uk-hidden");
                    }
                    else{
                        $(".schedule-container").addClass("uk-hidden");
                    }

                });


            });
            $scope.submit = function () {
                let others = {
                    form_name:".add-controller",
                    data:{}
                };
                // others.data.login_schedule_switch = 0;
                // others.data.login_schedule = "";
                // let login_schedule_switch = $(".login-schedule [data-switchery]").prop("checked");
                // if (login_schedule_switch){
                //     others.data.login_schedule_switch = 1;
                //     if ($(".scheduler:visible").length){
                //         let export_data = $(".scheduler").jqs('export');
                //         let json_data = JSON.parse(export_data);
                //         let readable_data = [];
                //         for (let item of json_data){
                //             let new_periods = [];
                //             for (let period of item.periods){
                //                 let new_period = [period.start,period.end];
                //                 new_periods.push(new_period);
                //             }
                //             let new_schedule = {
                //                 day: item.day,
                //                 periods: new_periods
                //             };
                //             readable_data.push(new_schedule);
                //         }
                //
                //         others.data.login_schedule = JSON.stringify(readable_data);
                //     }
                //
                // }
                // let tree = [];
                // if ($scope.controller_type === "admin"){
                //     tree = [
                //         {
                //             element_name:".tree-checkbox" ,
                //             selected_name:"menu_ids[]" ,
                //             active_name:"parent"
                //         },
                //         {
                //             element_name: ".access-permission-parts",
                //             selected_name: "permission_parts[]",
                //             active_name: "parent"
                //         },
                //
                //     ];
                //     others.fancy_tree = tree;
                // }
                // else if ($scope.controller_type === "worker"){
                //     tree = [
                //
                //     ];
                //     others.fancy_tree = tree;
                // }
                // if ($scope.controller_type === "worker" || $scope.controller_type === "admin"){
                //     // if multiple branch switch off . the branch selector hidden
                //     let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
                //     if(multiple_branch_setting){
                //         tree.push(
                //             {
                //                 element_name:".access-permission-branches" ,
                //                 selected_name:"permission_branches[]" ,
                //                 active_name:"parent"
                //             }
                //         );
                //     }
                // }


                Models.request_sender($http,'post',"add_controller",function (data) {
                    // console.log(data);
                    if (data.status){

                        if ($scope.controller_type === "system_designer"){
                            $location.path("/login-info-helper");
                            Models.add_action(data,$location);
                        }
                        else{
                            let url = "/profile/"+data.member_id;
                            Models.add_action(data,$location,url);
                        }

                    }

                },["'"+$scope.controller_type+"'"],others)
            };
        }
    })



}]);
//add customer vendor
app.controller("add_customer_vendor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.sub_domain_generator = false;
    $scope.main_domain = "";
    $scope.user_type = "vendor";
    $scope.registration = false;
    $scope.referrer_field = false;
    $scope.is_main_domain = false;
    $scope.page_title = "Add vendor";
    let page_name = Models.page_name($location);
    $scope.rootScope = $rootScope;
    Models.get_basic_info($http,$rootScope,function () {

        if (page_name === "add-customer"){
            $scope.page_title = "Add customer";
            $scope.user_type = 'customer';
        }
        else if (page_name === "add-company"){
            $scope.page_title = "Add company";
            $scope.user_type = 'customer';
        }

        else if (page_name === "registration"){
            $scope.page_title = "Registration";
            $scope.user_type = 'customer';
            $scope.registration = true;
            $scope.referrer_field = true;
            let referral_token_from_link = $routeParams.referral_token;
            if(referral_token_from_link !== undefined){
                $scope.referrer = referral_token_from_link;
            }
        }
        $scope.is_main_domain = Models.is_main_domain($rootScope);
        $timeout(function () {
            if ($scope.is_main_domain){
                // business category
                Models.custom_selectize(".business_category",{
                    onInitialize:function () {
                        let instance = this;
                        Models.request_sender($http,"get","business_categories",function (business_categories) {
                            if(business_categories.find_data !== undefined){
                                for (let item of business_categories.find_data){
                                    item.label = item.name;
                                    item.value = item.id;
                                    instance.addOption(item);
                                }

                            }
                        });
                    },
                });
            }
        });

        if (Models.is_main_domain($rootScope)){

        }
        else{
            if (page_name === "registration"){
                $location.path("/404");
            }
        }

        let vendor_other = {
            data:{}
        };

        if (Models.connection){
            Models.request_sender($http,"get","customer_vendor_enrol_basic_info",function (data) {
                if (data.status){
                    let member_id = data.member_id;
                    $scope.member_id = member_id;
                    $scope.estimate_access_menus = data.access_menus;
                    $scope.permission_parts = data.permission_parts;
                    $timeout(function () {
                        Models.init_requirement();
                        altair_uikit.reinitialize_grid_margin();
                    });

                }

            },["'"+$scope.user_type+"'"],vendor_other);
        }


        /// let's work here for add information
        $timeout(function () {
            Models.init_requirement();
            Models.dropify({
                messages: {
                    'default': 'Upload',
                    'replace': '',
                    'remove':  'x',
                    'error':   'Ooops'
                }
            },".profile-dropify");
            Models.dropify({});

            let options = {
                type:"customer_vendor_area",
            };
            Models.tag_chooser($http,$scope,function (element) {

            },options);

            options = {
                type:"ware_house_type",
                class_name:".ware-house-type",
            };
            Models.tag_chooser($http,$scope,function (element) {

            },options);
            Models.custom_selectize(".sales-person-selectize",{
                onInitialize:function () {
                    let that = this;
                    Models.get_save_admins($rootScope,function (data) {
                        let items = data;
                        for (let item_info of items){
                            item_info.label = item_info.name;
                            item_info.value = item_info.user_id;
                            that.addOption(item_info);
                        }
                        if (!items.length){

                            Models.request_sender($http,"get","estimate_admins",function (data) {
                                // console.log(data);
                                if (data.find_data !== undefined){
                                    let items = data.find_data;

                                    for (let item_info of items){
                                        $rootScope.save_admins.push(item_info);
                                        item_info.label = item_info.name;
                                        item_info.value = item_info.user_id;
                                        that.addOption(item_info);
                                    }

                                }

                            },["''"]);
                        }
                    });
                },
                onType:function (value) {
                    let that = this;
                    if (!that.currentResults.total){
                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.item_id;
                                    that.addOption(item_info);
                                }
                                that.refreshOptions();


                            }

                        },["'"+value+"'"]);
                    }

                },
                render: {
                    option: function(data, escape) {
                        return  '<div class="option">' +
                            '' + escape(data.name) +
                            '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                            '</div>';
                    },
                    item: function(data, escape) {
                        return '<div class="item">' +
                            '' + escape(data.name) +
                            '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                            '</div>';
                    }
                },
                onChange:function () {
                    Models.selectize_height_reinitialized(this);
                }
            })


        });
        if ($scope.sub_domain_generator){
            $("#page_content").on("change keyup blur input","[name='company_name']",function () {
                let this_value = $(this).val();
                this_value = this_value.toLowerCase();
                this_value = this_value.replace(/[^\w\s-]+/gi, '');
                this_value = this_value.replace(/[\s]+/gi,"-");
                let sub_domain_field = $("#sub_domain");
                sub_domain_field.val(this_value).keyup();
                altair_md.update_input(sub_domain_field);
            });
            $("#page_content").on("change keyup blur input","#sub_domain",function () {
                let value = $(this).val();
                Models.domain_validation(value);
            });
            $scope.domain_check = function (callback=function () {}) {
                let value = $("#sub_domain").val();
                let status = Models.domain_validation(value);
                if (status){
                    Models.sub_domain_exist($http,value,function (status) {
                        if (status){
                            callback(false);
                        }
                        else{
                            callback(true);
                        }
                    })
                }
                else{
                    callback(false);
                }
            }
        }

    });

    $scope.submit = function () {
        let other_data = {
            form_name:".add-vendor",
            data:{
                member_id:$scope.member_id
            }
        };
        Models.request_sender($http,'post',"add_customer_vendor",function (data) {
            // console.log(data);
            if (data.status){
                let url = "/"+$scope.user_type+"/"+data.member_id;
                Models.add_action(data,$location,url);
                Models.insert_customer_data_by_response_in_offline(data,$rootScope);
            }

        },["'"+$scope.user_type+"'"],other_data,$scope)

    };


}]);

// profile of customer / vendor
app.controller("customer_vendor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Vendor profile";
    let page_name = Models.page_name($location);
    let user_type = "vendor";
    if (page_name === "customer"){
        $scope.page_title = "Customer profile";
        user_type = 'customer';
    }
    else if (page_name === "company"){
        $scope.page_title = "Company profile";
        user_type = 'company';
    }

    $scope.user_type = user_type;
    $scope.main_domain = false;
    $scope.business_category_switch = 0;
    if (page_name === "company"){
        $scope.business_category_switch = 1;
    }
    Models.get_basic_info($http,$rootScope,function () {
        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","customer_vendor_info",function (data) {
            // console.log(data);
            if (user_type === "company"){
                if (Models.is_main_domain($rootScope)){
                    $scope.main_domain = true;
                    $timeout(function () {
                        let clipboard = Models.clipboard_init();
                        clipboard.init();
                    });
                }
            }

            // console.log(data);
            $scope.user = data;
            Models.init_requirement();
        },["'"+member_id+"'",true]);
    });
}]);

// recognition slip
app.controller("recognition_slip",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Recognition slip";

    Models.get_basic_info($http,$rootScope,function () {
        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","recognition_slip_info",function (data) {
            // console.log(data);
            $scope.slip = data;
            $timeout(function () {
                if ($scope.slip.member_id !== undefined){
                    $scope.page_title += " of "+ data.member_id;
                }
                Models.init_requirement();
                Models.custom_selectize(".unit-selectize",{
                    onInitialize:function () {
                        let instance = this;
                        let item_id = $(instance.$input).attr('data-item-id');
                        let default_unit = $(instance.$input).attr('data-default-value');
                        let units = Models.filter_in_array($scope.slip.items,{item_id:item_id},true);
                        for (let item of units){
                            instance.addOption({
                                label:item.unit_name,
                                value:item.id
                            });
                        }
                        instance.setValue(default_unit);
                    }
                });

                let sl = 1;
                $(".heading-row th").each(function () {
                    let heading_width = $(this).outerWidth();
                    $(".sub-table tr").each(function () {
                        $(this).find("td:nth-of-type("+sl+")").width(heading_width+"px");
                    });
                    sl++;
                });

                $("#page_content").on("click",".stock-recognition-cancel,.stock-recognition-accept",function () {
                    let form = $(this).closest(".line-recognition-form");
                    let status = 0;
                    if ($(this).hasClass("stock-recognition-accept")){
                        status = 1;
                    }
                    let other = {
                        form_name:form,
                        data:{
                            status:status
                        }
                    };
                    Models.request_sender($http,"post","")
                })

            });


        },["'"+member_id+"'",true]);
    });
}]);

// Bank cash info
app.controller("bank_cash",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        let bank_id = $routeParams.bank_cash_id;
        Models.request_sender($http,"get","bank_cash_info",function (data) {
            // console.log(data);
            $scope.bank_cash = data;
        },["'"+bank_id+"'"]);
    });
}]);

// customer vendor edit
app.controller("edit_customer_vendor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let page_name = Models.page_name($location);
    $scope.is_main_domain = false;
    $scope.page_title = Models.readable_text(page_name);
    $scope.business_category_switch = 0;
    if (page_name === "edit-company"){
        $scope.business_category_switch = 1;
    }
    $scope.rootScope = $rootScope;
    Models.get_basic_info($http,$rootScope,function () {
        let user_id = $routeParams.user_id;
        $scope.is_main_domain = Models.is_main_domain($rootScope);
        Models.request_sender($http,"get","customer_vendor_info",function (data) {
            $scope.user = data;
            $scope.user_type = Models.id_type_name(data.user_id,$rootScope);
            $scope.name = data.name;
            if (Models.connection){
                $scope.member_id = data.member_id;
            }



            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
                Models.dropify({
                    messages: {
                        'default': 'Upload',
                        'replace': '',
                        'remove': 'x',
                        'error': 'Ooops'
                    }
                }, ".profile-dropify");
                let options = {
                    type:"customer_vendor_area",
                    default_value: $scope.user.area
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                options = {
                    type:"ware_house_type",
                    class_name:".ware-house-type",
                    default_value: $scope.user.ware_house_type
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);


                if ($scope.business_category_switch){
                    // business category
                    Models.custom_selectize(".business_category",{
                        onInitialize:function () {
                            let instance = this;
                            Models.request_sender($http,"get","business_categories",function (business_categories) {
                                if(business_categories.find_data !== undefined){
                                    for (let item of business_categories.find_data){
                                        item.label = item.name;
                                        item.value = item.id;
                                        instance.addOption(item);
                                    }
                                    instance.setValue(data.business_category);

                                }
                            });
                        },
                    });
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                }
                Models.custom_selectize(".sales-person-selectize",{
                    onInitialize:function () {
                        let that = this;
                        Models.get_save_admins($rootScope,function (data) {
                            let items = data;
                            for (let item_info of items){
                                item_info.label = item_info.name;
                                item_info.value = item_info.user_id;
                                that.addOption(item_info);
                            }
                            that.setValue($scope.user.sales_person);
                            if (!items.length){

                                Models.request_sender($http,"get","estimate_admins",function (data) {
                                    // console.log(data);
                                    if (data.find_data !== undefined){
                                        let items = data.find_data;

                                        for (let item_info of items){
                                            $rootScope.save_admins.push(item_info);
                                            item_info.label = item_info.name;
                                            item_info.value = item_info.user_id;
                                            that.addOption(item_info);
                                        }
                                        that.setValue($scope.user.sales_person);

                                    }

                                },["''"]);
                            }
                        });
                    },
                    onType:function (value) {
                        let that = this;
                        if (!that.currentResults.total){
                            Models.request_sender($http,"get","estimate_admins",function (data) {
                                // console.log(data);
                                if (data.find_data !== undefined){
                                    let items = data.find_data;

                                    for (let item_info of items){
                                        $rootScope.save_admins.push(item_info);
                                        item_info.label = item_info.name;
                                        item_info.value = item_info.item_id;
                                        that.addOption(item_info);
                                    }
                                    that.refreshOptions();
                                    that.setValue($scope.user.sales_person);

                                }

                            },["'"+value+"'"]);
                        }

                    },
                    render: {
                        option: function(data, escape) {
                            return  '<div class="option">' +
                                '' + escape(data.name) +
                                '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                                '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item">' +
                                '' + escape(data.name) +
                                '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                                '</div>';
                        }
                    },
                    onChange:function () {
                        Models.selectize_height_reinitialized(this);
                    }
                })
                setTimeout(function() {
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                },290);

            });
        },["'"+user_id+"'"]);
        $scope.submit = function () {
            let others = {
                form_name:".edit-vendor",
                data: {
                    user_id:user_id,
                    before_member_id: $scope.user.member_id,
                    before_image:$scope.user.image,
                    before_nid:$scope.user.nid,
                    before_trade_license:$scope.user.trade_license,
                    before_active: $scope.user.active,
                    edit:1
                }
            };

            if (!Models.connection){
                others.data.member_id = $scope.user.member_id;
            }

            Models.request_sender($http,"update","edit_customer_vendor",function (data) {
                if (data.status){
                    let user_type = Models.id_type_name(user_id,$rootScope);
                    if (page_name === "edit-company"){
                        user_type = "company";
                    }
                    let url = "/"+user_type+"/"+data.member_id;
                    Models.add_action(data,$location,url);
                }
            },[],others,$scope);
        };
    });
}]);


// profile
app.controller("profile",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.get_profile_content($http,$rootScope,$routeParams,function (data) {
            $scope.user = data;
            // console.log(data);
            // reformat joining date for date picker
            let joining_date = $scope.user.joining_date;
            let split = joining_date.split(" ");
            let date = split[0];
            $scope.user.joining_date = date;
            $scope.user_type = Models.id_type_name($scope.user.user_id,$rootScope);
        },true);
    });
}]);

// profile edit
app.controller("edit-profile",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        let user_id = $routeParams.user_id;
        let member_id = "";
        let controller_type = Models.id_type_name(user_id,$rootScope);
        $scope.controller_type = controller_type;
        $scope.mpo_switch = 0;
        $scope.mpo_switch_on = function(){
            // assign territory selector
            options = {
                type:"territory",
                class_name:".territory-chooser",
                default_value:$scope.user.territory_ids,
                multiple:true

            };
            Models.tag_chooser($http,$scope,function (element) {

            },options);
        };

        Models.get_profile_content($http,$rootScope,$routeParams,function (data) {
            $scope.user = data;
            if ($scope.user.login_schedule === ""){
                $scope.user.login_schedule = null;
            }
            $scope.name = data.name;
            $scope.member_id = data.member_id;
            member_id = data.member_id;
            // reformat joining date for date picker
            let joining_date = $scope.user.joining_date;
            let split = joining_date.split(" ");
            let date = split[0];
            $scope.user.joining_date = date;
            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
                Models.dropify({
                    error: {
                        'minWidth': 'The image width is too small 50px min.',
                        'maxWidth': 'The image width is too big 50px max.',
                        'minHeight': 'The image height is too small 120px min).',
                        'maxHeight': 'The image height is too big 120px max.',
                    }
                },".signature-dropify");
                Models.dropify({
                    messages: {
                        'default': 'Upload',
                        'replace': '',
                        'remove':  'x',
                        'error':   'Ooops'
                    }
                },".profile-dropify");
                /// assign designation selector
                let options = {
                    type:"designation",
                    default_value:data.designation_id,
                    // onChange:function (value,instance) {
                    //     let options = Models.get_list_from_selectize(instance);
                    //     let option_info = Models.custom_filter(options,"value",value);
                    //     if (option_info !== undefined){
                    //         let tag_name = option_info.label;
                    //         if (tag_name === "MPO"){
                    //             $scope.$apply(function () {
                    //                 $scope.mpo_switch = 1;
                    //             });
                    //         }
                    //         else{
                    //             $scope.$apply(function () {
                    //                 $scope.mpo_switch = 0;
                    //             });
                    //         }
                    //     }
                    // }
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                // assign blood group selector
                options = {
                    type:"blood_group",
                    class_name:".blood-tag-chooser",
                    default_value:data.blood_group_id

                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                // assign department selector
                options = {
                    type:"department",
                    class_name:".department-tag-chooser",
                    default_value:data.department_id

                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                // if (data.designation === "MPO"){
                //     $scope.mpo_switch = 1;
                // }
                let weekly_calender = null;
                let weekly_calender_init = null;
                if (Number($scope.user.login_schedule_switch)){
                    $(".schedule-container").removeClass("uk-hidden");
                    weekly_calender = Models.working_schedule_calendar_init();
                    let schedule_data = $scope.user.login_schedule;
                    schedule_data = JSON.parse(schedule_data);
                    let calender_option = {};
                    if (schedule_data){
                        calender_option.data = schedule_data;
                    }
                    weekly_calender_init = weekly_calender.init($(".scheduler").not(".jqs"),calender_option);
                }
                $(".login-schedule [data-switchery]").change(function () {
                    let status = $(this).prop("checked");
                    if (status){
                        if (!weekly_calender){
                            weekly_calender = Models.working_schedule_calendar_init();
                        }
                        if (!weekly_calender_init){
                            let schedule_data = $scope.user.login_schedule;
                                schedule_data = JSON.parse(schedule_data);
                            let calender_option = {};
                            if (schedule_data){
                                calender_option.data = schedule_data;
                            }
                            weekly_calender_init = weekly_calender.init($(".scheduler").not(".jqs"),calender_option);
                        }

                        $(".schedule-container").removeClass("uk-hidden");
                    }
                    else{
                        $(".schedule-container").addClass("uk-hidden");
                    }

                });

            });
            if ($rootScope.basic_info.logged_user_id !== $scope.user.user_id){
                // access menu and permission parts switch on
                if ($scope.controller_type === "admin"){
                    $scope.access_menus_switch = 1;
                    $scope.permission_parts_switch = 1;
                    $scope.permission_branches_switch = 1;
                    if (Models.permission_of_part("reset_device_information",$rootScope)){
                        $scope.device_permission = 1;
                    }


                }
                else if ($scope.controller_type === "worker"){
                    $scope.permission_parts_switch = 1;
                }
                // if multiple branch switch off . the branch selector hidden
                let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
                if (!multiple_branch_setting){
                    $scope.permission_parts_switch = 0;
                }

                //get initial data for access menus and permission parts
                Models.request_sender($http,"get","controller_enrol_basic_info",function (data) {
                    if (data.status){
                        $scope.estimate_access_menus = Models.tree_maker(data.access_menus);
                        $scope.permission_parts = Models.tree_maker(data.permission_parts);
                        // console.log($scope.permission_parts);
                        $scope.permission_branches = data.permission_branches;
                        $timeout(function () {
                            altair_tree.tree_a();
                            if ($scope.controller_type === "admin" || $scope.controller_type === "worker"){
                                altair_tree.tree_a(".access-permission-branches");
                                altair_tree.tree_a(".access-permission-parts");
                                if ($scope.controller_type === "admin"){
                                    //// initial checked items for access menus
                                    let access_menus = $scope.user.access_menus;

                                    let tree = $(".tree-checkbox").fancytree("getTree");
                                    for (let x of access_menus) {
                                        let node = tree.getNodeByKey(x.value);
                                        if (node && !node.children){
                                            node.setSelected(true);
                                        }

                                    }

                                    //// initial checked items for permission parts
                                    let permission_parts = $scope.user.permission_parts;

                                    tree = $(".access-permission-parts").fancytree("getTree");
                                    for (let x of permission_parts) {
                                        let node = tree.getNodeByKey(x.value);
                                        if (node && !node.children){
                                            node.setSelected(true);
                                        }

                                    }

                                }

                                //// initial checked items for access menus
                                let permission_branches = $scope.user.permission_branches;

                                let tree = $(".access-permission-branches").fancytree("getTree");
                                for (let x of permission_branches) {
                                    let node = tree.getNodeByKey(x.value);
                                    if (node && !node.children){
                                        node.setSelected(true);
                                    }

                                }


                            }

                        });
                    }

                },["'"+$scope.controller_type+"'"]);
            }

        });
        $scope.device_reset = function(user_id){
            Models.confirm(function () {
                Models.request_sender($http,"other","device_reset",function (response) {
                    if (response.status){
                        Models.notify("Device reset done");
                    }
                },["'"+user_id+"'"]);
            },"Are you sure? Reset device information.");

        };


        $scope.submit = function () {
            let others = {
                form_name:".edit-profile",
                data: {
                    user_id:user_id,
                    before_member_id: member_id,
                    before_password:$scope.user.password,
                    before_mobile:$scope.user.mobile,
                    before_image:$scope.user.image,
                    before_nid: $scope.user.nid,
                    before_signature: $scope.user.signature,
                    before_active: $scope.user.active,
                    before_login_schedule: "",
                    login_schedule: "",
                    edit:1
                }
            };
            if ($scope.user.login_schedule){
                others.data.login_schedule = $scope.user.login_schedule;
            }
            others.data.login_schedule_switch = 0;
            if ($rootScope.basic_info.logged_user_id !== $scope.user.user_id) {
                let tree = [];
                if ($scope.controller_type === "admin") {
                    tree = [
                        {
                            element_name: ".tree-checkbox",
                            selected_name: "menu_ids[]",
                            active_name: "parent"
                        },
                        {
                            element_name: ".access-permission-parts",
                            selected_name: "permission_parts[]",
                            active_name: "parent"
                        },

                    ];
                    others.fancy_tree = tree;


                }
                else if ($scope.controller_type === "worker") {
                    tree = [

                    ];
                    others.fancy_tree = tree;
                }

                if ($scope.controller_type === "worker" || $scope.controller_type === "admin"){
                    // if multiple branch switch off . the branch selector hidden
                    let multiple_branch_setting = Models.software_setting_by_key("multiple_branch",$rootScope);
                    if(multiple_branch_setting){
                        tree.push(
                            {
                                element_name:".access-permission-branches" ,
                                selected_name:"permission_branches[]" ,
                                active_name:"parent"
                            }
                        );
                    }
                }

                others.data.login_schedule = "";
                let login_schedule_switch = $(".login-schedule [data-switchery]").prop("checked");
                if (login_schedule_switch){
                    others.data.login_schedule_switch = 1;
                    if ($(".scheduler:visible").length){
                        let export_data = $(".scheduler").jqs('export');
                        let json_data = JSON.parse(export_data);
                        let readable_data = [];
                        for (let item of json_data){
                            let new_periods = [];
                            for (let period of item.periods){
                                let new_period = [period.start,period.end];
                                new_periods.push(new_period);
                            }
                            let new_schedule = {
                                day: item.day,
                                periods: new_periods
                            };
                            readable_data.push(new_schedule);
                        }

                        others.data.login_schedule = JSON.stringify(readable_data);
                    }

                }
            }
            // console.log(others);
            // return;
            Models.request_sender($http,"update","edit_profile",function (data) {
                // console.log(data);
                if (data.status){
                    if (data.profile_info !== undefined){
                        $rootScope.basic_info.logged_user = data.profile_info;
                    }
                    let url = "/profile/"+data.member_id;
                    Models.add_action(data,$location,url);
                }
            },[],others);
        };
    });
}]);
// login
app.controller("login",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    let elements,body,page_content;
    let page_name = Models.page_name($location);
    $timeout(function () {
        elements = $("#header_main,#sidebar_main");
        body = $("body");
        page_content = $("#page_content");
        elements.addClass("uk-hidden");
        page_content.removeAttr("id");
        body.addClass("login_page login_page_v2");

        Models.init_requirement();
        $scope.login_card_in_middle = function () {
            let height_of_window = $(window).height();
            let card_height = $(".uk-container-center").closest("div").outerHeight();
            if (height_of_window > card_height){
                let net_height = height_of_window - card_height;
                if (Models.is_divisional(net_height,2)){
                    let one_side_height = net_height / 2;
                    // $(".login_page").css({
                    //     padding:one_side_height+"px 24px"
                    // });

                    $(".login_page").addClass("middle-padding");
                    $(".dynamic-class").append(" .login_page.middle-padding{padding:"+one_side_height+"px 24px} ");

                }
            }
        };
        $scope.login_card_in_middle();

        $(window).resize(function () {
            if ($(".login_page_info ").length){
                $scope.login_card_in_middle();
            }
        });

    });
    $scope.login = function () {
        let others = {
            form_name: ".login-form"
        };
        Models.request_sender($http,"get","login",function (data) {
            // console.log(data);
            if (data.status){
                $(".login_page").removeClass("middle-padding");

                if (data.redirect_url !== undefined){
                    window.location = data.data.redirect_url;
                    return true;
                }
                $rootScope.basic_info = data.data.basic_info;
                $rootScope.main_menus = undefined;

                let logged_user = $rootScope.basic_info.logged_user;
                let member_id = logged_user.member_id;

                $scope.main_menu_switch = 0;
                service.main_menu_reload();
                $rootScope.logged_user_type = Models.logged_user_type($rootScope);


                let branch_selectize = $(".branch-selectize").get(0).selectize;
                let available_branches = $rootScope.basic_info.branches;
                branch_selectize.clear("silent");
                branch_selectize.clearOptions();

                for (let branch of available_branches){
                    branch.label = branch.name;
                    branch.value = branch.branch_id;
                    branch_selectize.addOption(branch);
                }
                let last_active_branch = $rootScope.basic_info.last_activate_branch;
                branch_selectize.setValue(last_active_branch);
                $(".sidebar_actions").removeClass("uk-hidden");

                elements.removeClass("uk-hidden");
                page_content.attr("id","page_content");
                body.removeClass("login_page login_page_v2");

                let redirect_page = "/profile/"+member_id;
                if (data.last_routed_page){
                    redirect_page = data.last_routed_page;
                }
                $location.path(redirect_page);


                altair_main_sidebar.init();
                $timeout(function () {
                    let offline_settings = Models.user_setting_by_key("offline",$rootScope);
                    if (offline_settings && Models.connection && Models.offline_switch){
                        ///if logged user available then preparing offline notice on
                        if (Models.logged_user_id($rootScope) && Number(offline_settings.active)){
                            Models.main_header_status(1, "Preparing for offline mode...");
                        }
                    }
                });


            }

        },[],others);
    }

}]);

// logout
app.controller("logout",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.request_sender($http,"other","logout",function (data) {
        if (data.status){
            window.location = data.redirect_url;
            // $location.path("/login");
            let software_info = $rootScope.basic_info.software_info;
            $(".sidebar_logo img").attr("src",software_info.logo);
            $rootScope.basic_info = undefined;
            $rootScope.main_menus = undefined;
            service.main_menu_reload();

            $(".sidebar_actions").addClass("uk-hidden");
            // $rootScope.logged = 0;
            // $location.path("/login");


        }
    })
}]);
/// forgot password
app.controller("forgot_password",['$scope','$http','$routeParams','$rootScope','$location','$timeout',function ($scope,$http,$routeParams,$rootScope,$location,$timeout) {
    $scope.all_off = function(){
        $scope.find_form_switch = 0;
        $scope.confirmation_switch = 0;
        $scope.find_list_switch = 0;
        $scope.new_password_switch = 0;
        $scope.not_found_switch = 0;
    };
    $scope.all_off();
    $scope.find_form_switch = 1;

    $timeout(function () {
        Models.init_requirement();
        // console.log($("body"));
        $("body").removeClass("middle-padding");
    });


    $scope.find_forgots = function () {
        let other = {
            form_name:".find-form"
        };
        Models.request_sender($http,"get","find_users",function (response) {
            if (response.find_data !== undefined){
                if (response.find_data.length){
                    $scope.find_list = response.find_data;
                    $scope.all_off();
                    $scope.find_list_switch = 1;
                }
                else {
                    $scope.all_off();
                    $scope.not_found_switch = 1;
                }
            }
        },[],other);
    };
    $scope.user_select = function (user_id, user_email, mobile) {
        let other = {
            data:{
                email:user_email,
                user_id: user_id,
                mobile:mobile
            }
        };
        Models.request_sender($http,"other","send_code_forgot_user",function (response) {
            if(response.status){
                $scope.code_sender_email = user_email;
                $scope.all_off();
                $scope.confirmation_switch = 1;
                $timeout(function () {
                    Models.init_requirement();
                })
            }
        },[],other);
    };
    $scope.confirm_code = function () {
        let other = {
            form_name:".confirm-form"
        };
        Models.request_sender($http,"other","confirm_code",function (response) {
            // console.log(response);
            if (response.status){
                $scope.all_off();
                $scope.new_password_switch = 1;
            }
            $timeout(function () {
                Models.init_requirement();
            })
        },[],other);
    };
    $scope.new_password = function () {
        let other = {
            form_name:".new-password-form"
        };
        Models.request_sender($http,"update","new_password",function (response) {
            // console.log(response);
            if (response.status){
                $scope.all_off();
                $scope.done_switch = 1;
            }
            $timeout(function () {
                Models.init_requirement();
            })
        },[],other);
    };
    $scope.back_to_find = function () {
        $scope.all_off();
        $scope.find_form_switch = 1;
        $timeout(function () {
            Models.init_requirement();
        })
    }

}]);

// controller list
app.controller("controllers-contact-list",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.query_data = {};
    $scope.collection_name = "controllers";
    $scope.rows = [];
    $scope.all_switch = 1;
    $scope.admin_switch = 0;
    $scope.promoter_switch = 0;
    $scope.worker_switch = 0;
    $scope.system_designer_switch = 0;
    $scope.all_switch_off = function(){
        $scope.all_switch = 0;
        $scope.admin_switch = 0;
        $scope.promoter_switch = 0;
        $scope.worker_switch = 0;
        $scope.system_designer_switch = 0;
    };
    let controller_type = $routeParams.controller_type;
    $scope.controller_type = controller_type;
    if (controller_type === undefined){
        $scope.all_switch_off();
        $scope.all_switch = 1;
    }
    else if(controller_type === "admin"){
        $scope.all_switch_off();
        $scope.admin_switch = 1;
    }
    else if(controller_type === "promoter"){
        $scope.all_switch_off();
        $scope.promoter_switch = 1;
    }
    else if(controller_type === "worker"){
        $scope.all_switch_off();
        $scope.worker_switch = 1;
    }
    else if(controller_type === "system_designer"){
        $scope.all_switch_off();
        $scope.system_designer_switch = 1;
    }



    Models.get_basic_info($http,$rootScope,function (data) {
        // console.log(Models.id_types);
        let sql = "";
        let sql_data = {};
        if (controller_type !== undefined){
            let type_id = Models.id_type(controller_type,$rootScope);
            sql = "left join tags on tags.id = controllers.designation " +
                " where controllers.user_id like :match_id ";
            sql_data[":match_id"] = type_id+"%";
        }

        if (Models.logged_user_type($rootScope) !== "system_designer"){
            let system_designer_type = Models.id_type("system_designer",$rootScope);
            if (sql === ""){
                sql = "left join tags on tags.id = controllers.designation " +
                    " where controllers.user_id not like :match_id ";
                sql_data[":match_id"] = system_designer_type+"%";
            }
            else{
                sql += " and controllers.user_id not like :not_match_id ";
                sql_data[":not_match_id"] = system_designer_type+"%";
            }
        }
        // if (Models.is_main_domain($rootScope)){
        //     if (sql === ""){
        //         sql += " where (controllers.sub_domain is null or controllers.sub_domain = :empty) ";
        //         sql_data[':empty'] = "";
        //     }
        //     else{
        //         sql += " and (controllers.sub_domain is null or controllers.sub_domain = :empty) ";
        //         sql_data[':empty'] = "";
        //     }
        //
        // }
        $scope.query_data.sql = sql;
        $scope.query_data.sql_data = sql_data;
        $scope.contact_list_init = function(){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                $timeout(function () {
                    Models.scroll_finish(".handlers",function () {
                        $scope.$apply(function () {
                            $scope.contact_list_load(function () {
                            });
                        });
                    });

                });
            })
        };
        $scope.contact_list_load = function(call_back=function () {}){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                call_back(data);
            })
        };
        Models.total_counter($http,$scope,function (data) {
            // console.log(data);
            $scope.total = data.total;
            $scope.contact_list_init();
        });

        $timeout(function () {
            Models.init_requirement();
        });

        $scope.search_value = "";
        let joining = 0;
        $scope.search = function () {
            if ($scope.search_value.length >= 0){
                let search_sql = "";
                let search_sql_data = {};
                if (sql === ""){
                    if (!joining){
                        search_sql = " left join tags on tags.id = controllers.designation " +
                            "where controllers.name like :name or controllers.mobile like :mobile  or tags.tag like :designation ";
                    }
                    search_sql_data[":name"] = "%"+$scope.search_value+"%";
                    search_sql_data[":mobile"] = "%"+$scope.search_value+"%";
                    search_sql_data[":designation"] = "%"+$scope.search_value+"%";
                }
                else{
                    if (!joining){
                        search_sql = " and (controllers.name like :name or controllers.mobile like :mobile or tags.tag like :designation )";
                    }
                    search_sql_data[":name"] = "%"+$scope.search_value+"%";
                    search_sql_data[":mobile"] = "%"+$scope.search_value+"%";
                    search_sql_data[":designation"] = "%"+$scope.search_value+"%";
                }
                joining = 1;
                sql = sql+search_sql;
                Object.assign(sql_data,search_sql_data);
                $scope.query_data.sql = sql;
                $scope.query_data.sql_data = sql_data;
                $scope.rows = [];
                $scope.skip = 0;
                $scope.contact_list_load();
            }

        };
        $scope.delete = function (id) {
            Models.deleter($http,$rootScope,$scope.collection_name,id,function (data) {
                if (data.status){
                    let index = Models.index_number($scope.rows,"id",id);
                    if (index !==-1){
                        $scope.rows.splice(index, 1);
                    }
                }
                // console.log(data);
            })

        };
        $scope.activate = function (user_id,$event) {
            let target = $event.target;
            let user_elem = $(target).closest(".md-card");
            Models.request_sender($http,"other","activate_as_worker",function (data) {
                if (data.status){
                    let activate_worker = data.activate_worker;
                    $rootScope.basic_info.activate_worker = activate_worker;
                    Models.notify("Activated.");
                    $("body").click();
                    /// deactivate before user
                    $(".active-worker").removeClass("active-worker");
                    user_elem.addClass("active-worker");
                }
            },["'"+user_id+"'"]);
        };

        $scope.export = function () {
            let prefix = $("#contact_list_filter li.uk-active a").text();
            let options = {
                table_name:"controllers",
                data:{},
                sql:$scope.query_data.sql,
                sql_data:$scope.query_data.sql_data,
                data:{
                    prefix: prefix
                }
            };

            Models.export_data_from_data_table($http,options);
        }
    });


}]);

// add item
app.controller("add_item",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    $scope.rootScope = $rootScope;
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","branches",function (response) {
            if (response.find_data !== undefined){
                $scope.permission_branches = response.find_data;
                $timeout(function () {
                    altair_tree.tree_a(".access-permission-branches");
                });
            }
        });


        let invoice_bill_options = Models.software_setting_by_key("invoice_bill_options",$rootScope);
        if (invoice_bill_options){
            if (invoice_bill_options.vat == 1){
                $scope.vat_switch = 1;
            }
            if (invoice_bill_options.commission == 1){
                $scope.commission_switch = 1;
            }
            if (invoice_bill_options.labor_cost == 1){
                $scope.labor_cost_switch = 1;
            }

        }
        $timeout(function () {
            Models.init_requirement();
            Models.dropify();

            Models.category_manager($http,$rootScope,$scope,$timeout);
            altair_forms.dynamic_fields_2();

            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            },290);
            let options = {
                type:"item_brand",
                class_name:".brand-chooser",
            };
            Models.tag_chooser($http,$scope,function (element) {

            },options);

            options = {
                type:"item_group",
                class_name:".group-chooser",
            };
            Models.tag_chooser($http,$scope,function (element) {

            },options);

            $(".notification-switch").on('ifChecked', function(event){
                $(".notification-amount-field").removeClass("uk-hidden");
            });
            $(".notification-switch").on('ifUnchecked', function(event){
                $(".notification-amount-field").addClass("uk-hidden");
            });
            $("#first_in_first_out").on('change', function(event){
                let status = $(this).prop("checked");
                if (!status){
                    $(".average-price-day").removeClass("uk-hidden");
                }
                else{
                    $(".average-price-day").addClass("uk-hidden");
                }
            });
            Models.item_vat_adjustment($http,$rootScope);

        });
    });
    $scope.submit = function () {
        let other = {
            form_name:".add-item"
        };
        let tree = [
            {
                element_name: ".tree-radio",
                selected_name: "category",
                active_name: "parent"
            },
            {
                element_name:".access-permission-branches" ,
                selected_name:"permission_branches[]" ,
                active_name:"parent"
            }
        ];
        other.fancy_tree = tree;
        let vat_type = "flat";
        let vat_data_type = $(".vat-type .uk-active").attr("data-type");
        if (vat_data_type){
            if (vat_data_type === "percent"){
                vat_type = "percent";
            }
        }


        other.data = {
            vat_type:vat_type,
        };
        if (!$scope.vat_switch){
            other.data.vat_amount = 0;
        }
        if (!$scope.commission_switch){
            other.data.sale_commission_amount = 0;
            other.data.purchase_commission_amount = 0;
        }
        if (!$scope.labor_cost_switch){
            other.data.sale_labor_cost_amount = 0;
            other.data.purchase_labor_cost_amount = 0;
        }
        // sale labor cost type
        let sale_labor_cost_type = "flat";
        let sale_labor_cost_data_type = $(".sale-labor-cost-type .uk-active").attr("data-type");
        if (sale_labor_cost_data_type){
            if (sale_labor_cost_data_type === "percent"){
                sale_labor_cost_type = "percent";
            }
        }
        other.data.sale_labor_cost_type = sale_labor_cost_type;
        
        // purchase labor cost type
        let purchase_labor_cost_type = "flat";
        let purchase_labor_cost_data_type = $(".purchase-labor-cost-type .uk-active").attr("data-type");
        if (purchase_labor_cost_data_type){
            if (purchase_labor_cost_data_type === "percent"){
                purchase_labor_cost_type = "percent";
            }
        }

        other.data.purchase_labor_cost_type = purchase_labor_cost_type;

        // sale commission type
        let sale_commission_type = "flat";
        let sale_commission_data_type = $(".sale-commission-type .uk-active").attr("data-type");
        if (sale_commission_data_type){
            if (sale_commission_data_type === "percent"){
                sale_commission_type = "percent";
            }
        }

        other.data.sale_commission_type = sale_commission_type;

        // purchase commission type
        let purchase_commission_type = "flat";
        let purchase_commission_data_type = $(".purchase-commission-type .uk-active").attr("data-type");
        if (purchase_commission_data_type){
            if (purchase_commission_data_type === "percent"){
                purchase_commission_type = "percent";
            }
        }

        other.data.purchase_commission_type = purchase_commission_type;
        $scope.rootScope = $rootScope;
        Models.request_sender($http,"post","add_item",function (data) {
            if (data.status){
                let url = "/item/"+data.item_id;
                Models.add_action(data,$location,url);
                Models.insert_item_data_by_response_in_offline(data,$rootScope);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);

// edit item
app.controller("edit_item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    $scope.rootScope = $rootScope;
    Models.get_basic_info($http,$rootScope,function () {
        let invoice_bill_options = Models.software_setting_by_key("invoice_bill_options",$rootScope);
        if (invoice_bill_options){
            if (invoice_bill_options.vat == 1){
                $scope.vat_switch = 1;
            }
            if (invoice_bill_options.commission == 1){
                $scope.commission_switch = 1;
            }
            if (invoice_bill_options.labor_cost == 1){
                $scope.labor_cost_switch = 1;
            }

        }

        let item_id = $routeParams.item_id;
        Models.request_sender($http,"get","item_info",function (data) {
            data.promotion_status = Number(data.promotion_status);
            $scope.item = data;
            let current_date = moment().format("YYYY-MM-DD");
            if (data.start_date === "0000-00-00"){
                $scope.item.start_date = current_date;
            }
            if (data.end_date === "0000-00-00"){
                $scope.item.end_date = current_date;
            }

            $scope.permission_branches = data.permission_branches;
            $timeout(function () {
                Models.init_requirement();
                Models.dropify();
                altair_forms.dynamic_fields_2(function () {

                });
                Models.custom_selectize(".unit-selectize",{
                    onInitialize:function () {
                        let instance = this;
                        for(let unit of $scope.item.item_units){
                            instance.addOption({
                                label:unit.unit_name,
                                value:unit.id
                            });
                        }
                        instance.setValue($scope.item.default_unit_id);
                    }
                });

                altair_tree.tree_a(".access-permission-branches",{
                    select: function(event, data) {
                        // Display list of selected nodes
                        let selected_nodes = data.tree.getSelectedNodes();
                        let stock_customization_elem = $(".stock-customization");
                        if (selected_nodes.length === 1){
                            let tree_info = selected_nodes[0];
                            let branch_id = tree_info.key;

                            Models.request_sender($http,"get","stock_info",function (response) {
                                let stock_info = {
                                    average_rate: 0,
                                    item_id: item_id,
                                    branch_id: branch_id,
                                    stock: 0,
                                    assign: 0,
                                    branch_item_id: "",
                                    increment_string: "",
                                };

                                if (response.item_id !== undefined){
                                    response.assign = 1;
                                    Object.assign(stock_info,response);
                                }
                                $(".stock-customization [name='rate']").val(stock_info.average_rate);
                                $(".stock-customization [name='quantity']").val(0);
                                $(".stock-customization [name='item_id']").val(stock_info.item_id);
                                $(".stock-customization [name='branch_id']").val(stock_info.branch_id);
                                $(".stock-customization [name='assign']").val(stock_info.assign);
                                $(".stock-customization [name='branch_item_id']").val(stock_info.branch_item_id);
                                $(".stock-customization .stock").text(stock_info.stock+" "+$scope.item.default_unit_name);
                                $(".stock-customization .increment-string").html(stock_info.increment_string);
                                Models.init_requirement();
                                setTimeout(function() {
                                    // reinitialize uikit margin
                                    altair_uikit.reinitialize_grid_margin();
                                },290);

                            },["'"+item_id+"'","'"+branch_id+"'"]);
                            stock_customization_elem.removeClass("uk-hidden");
                        }
                        else{
                            stock_customization_elem.addClass("uk-hidden");
                        }


                    }
                });
                $(".update-stock-button").click(function () {
                    Models.confirm(function () {
                        let branch_id = $(".stock-customization [name='branch_id']").val();
                        let item_id = $(".stock-customization [name='item_id']").val();
                        let rate = $(".stock-customization [name='rate']").val();
                        let quantity = $(".stock-customization [name='quantity']").val();
                        let assign = $(".stock-customization [name='assign']").val();
                        let branch_item_id = $(".stock-customization [name='branch_item_id']").val();
                        let unit_id = $(".unit-selectize").val();
                        let date = moment().format("YYYY-MM-DD");
                        let other_option= {
                            data:{
                                item_id:item_id,
                                quantity:quantity,
                                item_unit:unit_id,
                                date:date,
                                assign:assign,
                                price:rate,
                                branch_id:branch_id,
                                branch_item_id:branch_item_id
                            }
                        };

                        let request_name = "add_item_to_branch";
                        Models.request_sender($http,"post",request_name,function (data) {
                            if (data.status){
                                let tree = $(".access-permission-branches").fancytree("getTree");
                                tree._triggerTreeEvent("select");

                                Models.notify("Add to delivery center done.");
                                if (Models.is_offline_permission($rootScope)){
                                    // save the new data into offline database
                                    Models.set_offline_connection($rootScope,function (connection) {
                                        let prepare_data = {
                                            branch_items: data.offline_branch_item_info,
                                        };

                                        Models.insert_offline_data(connection,prepare_data,function (status,error) {
                                            if (!status){
                                                Models.notify(error);
                                            }

                                        });

                                    });
                                }
                            }
                        },[],other_option);

                    })
                });


                $(".promotion-update-button").click(function () {
                    Models.confirm(function () {
                        let start_date = $(".promotion [name='start_date']").val();
                        let end_date = $(".promotion [name='end_date']").val();
                        let start_time = $(".promotion [name='start_time']").val();
                        let end_time = $(".promotion [name='end_time']").val();
                        let promotion_status = 0;
                        if ($("#promotion_active").prop("checked")){
                            promotion_status = 1;
                        }
                        let item_id = $(".promotion [name='item_id']").val();
                        let active_tab = "ratio";
                        let active_tab_elem = $("#promotion_form li.uk-active");
                        if (active_tab_elem.length){
                            active_tab = active_tab_elem.attr("data-name");
                        }


                        let date = moment().format("YYYY-MM-DD");
                        let other_option= {
                            data:{
                                item_id:item_id,
                                start_date:start_date,
                                start_time:start_time,
                                end_date:end_date,
                                end_time:end_time,
                                promotion_status:promotion_status,
                                promotion_category:active_tab,
                            }
                        };

                        let bonus_rules = [];
                        if (active_tab === "ratio"){
                            let sale_quantity = active_tab_elem.find("[name='sale_quantity']").val();
                            let bonus_category = "ratio";
                            let bonus_type = "quantity";
                            let amount = 0;
                            if (active_tab_elem.find("#bonus_type2").prop("checked")){
                                bonus_type = "amount";
                                amount = active_tab_elem.find("[name='promotion_discount']").val();
                            }
                            else{
                                amount = active_tab_elem.find("[name='bonus_quantity']").val();
                            }
                            bonus_rules.push({
                                bonus_category:bonus_category,
                                bonus_type:bonus_type,
                                sale_quantity:sale_quantity,
                                amount:amount,
                            });
                        }
                        else{
                            $(".form_section").each(function () {
                                let line_elem = $(this);
                                let sale_quantity = line_elem.find("[name='minimum_sale_quantity']").val();
                                let bonus_category = "manual";
                                let bonus_type = "quantity";
                                let amount = 0;
                                if (line_elem.find("#bonus_type2").prop("checked")){
                                    bonus_type = "amount";
                                    amount = line_elem.find("[name='promotion_discount']").val();
                                }
                                else{
                                    amount = line_elem.find("[name='bonus_quantity']").val();
                                }

                                bonus_rules.push({
                                    bonus_category:bonus_category,
                                    bonus_type:bonus_type,
                                    sale_quantity:sale_quantity,
                                    amount:amount,
                                });
                            })
                        }
                        let multiple_data_list = [];
                        for (let item of bonus_rules){
                            for(let key in item){
                                multiple_data_list.push({
                                    name:key+"[]",
                                    value:item[key]
                                });
                            }
                        }
                        other_option.data_list = multiple_data_list;

                        console.log(bonus_rules);
                        console.log(multiple_data_list);
                        let request_name = "item_promotion_adjustment";

                        Models.request_sender($http,"post",request_name,function (data) {
                            if (data.status){
                                Models.notify("Updated");
                            }
                        },[],other_option,);

                    })
                });
                $("#promotion_active").on("change",function () {
                    let status = $(this).prop("checked");
                    if (status){
                        $(".promotion .md-card").removeClass("uk-hidden");
                    }
                    else{
                        let item_id = $(".promotion [name='item_id']").val();
                        let other = {
                            data:{
                                item_id:item_id,
                                promotion_status:0,
                            }

                        };
                        Models.request_sender($http,"post","item_promotion_adjustment",function (data) {
                            if (data.status){
                                Models.notify("Promotion off");
                                $(".promotion .md-card").addClass("uk-hidden");
                            }
                        },[],other);
                    }
                });

                let before_rules = $scope.item.promotion_rules;
                $scope.last_manual_id = 1;
                $('[data-name="manual"]').attr("data-last-id",$scope.last_manual_id);
                $scope.manual_rules_initiate = function(){
                    if (before_rules.length){

                        let template = $(".bonus-rules-template").html();
                        if (template !== undefined){
                            let output = Models.compiler(template,before_rules);
                            $(".promotion #promotion_form li:nth-of-type(2)").html(output);
                            Models.init_requirement();
                            altair_uikit.reinitialize_grid_margin();
                            altair_forms.dynamic_fields_2(function (last_item) {
                                let next_id = $scope.last_manual_id + 1;
                                $scope.$apply(function () {
                                    $scope.last_manual_id = next_id;
                                });
                                let single_rule_template = $(".single-rule-template").html();
                                if (single_rule_template !== undefined){
                                    let output = Models.compiler(single_rule_template,{id:next_id});
                                    last_item.html(output);
                                    Models.init_requirement();
                                }

                            });
                        }
                    }

                };
                $("#promotion_tabs").on("change.uk.tab",function (event,active) {
                    let default_check_id = "bonus_type";

                    let tab_name = active.find("a").attr("data-name");
                    if (tab_name === "ratio" && $scope.item.promotion_category === "ratio"){
                        let ratio_tab = $("li[data-name='ratio']");
                        if (before_rules.length){
                            let bonus_type = before_rules[0].bonus_type;
                            if (bonus_type === "amount"){
                                default_check_id = "bonus_type2";
                            }
                        }
                        ratio_tab.find("#"+default_check_id).iCheck("check");

                    }
                    else if(tab_name === "manual" && $scope.item.promotion_category === "manual"){
                        $scope.manual_rules_initiate();
                    }
                });


                if (Number($scope.item.promotion_status)){
                    $(".promotion .md-card").removeClass("uk-hidden");
                }

                if (Number($scope.item.promotion_category === "manual")){
                    $(".promotion #promotion_tabs li:nth-of-type(2)").click();
                    $scope.manual_rules_initiate();
                }
                else{
                    if (before_rules.length){
                        let ratio_elem = $("#promotion_form [data-name='ratio']");
                        ratio_elem.find("[name='sale_quantity']").val(before_rules[0].sale_quantity);
                        let bonus_type = before_rules[0].bonus_type;
                        if (bonus_type === "quantity"){
                            ratio_elem.find('#bonus_type').iCheck('check');
                            ratio_elem.find("[name='bonus_quantity']").val(before_rules[0].amount);
                        }
                        else{
                            ratio_elem.find('#bonus_type2').iCheck('check');
                            ratio_elem.find("[name='promotion_discount']").val(before_rules[0].amount);
                        }
                        Models.init_requirement();
                    }
                }

                let tree = $(".access-permission-branches").fancytree("getTree");
                for (let x of $scope.item.assign_data) {
                    if (Number(x.active)){
                        let node = tree.getNodeByKey(x.branch_id);
                        if (node && !node.children){
                            node.setSelected(true);
                        }
                    }


                }
                let category_options = {
                    default_key:data.category
                };
                Models.category_manager($http,$rootScope,$scope,$timeout,category_options);

                Models.item_unit_manager($http,$scope,{
                    item_id:$scope.item.item_id
                });

                let options = {
                    type:"item_brand",
                    class_name:".brand-chooser",
                    default_value: $scope.item.brand
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                options = {
                    type:"item_group",
                    class_name:".group-chooser",
                    default_value: $scope.item.group_id
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);

                setTimeout(function() {
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                },290);
                $(".notification-switch").on('ifChecked', function(event){
                    $(".notification-amount-field").removeClass("uk-hidden");
                });
                $(".notification-switch").on('ifUnchecked', function(event){
                    $(".notification-amount-field").addClass("uk-hidden");
                });

                // $(document).pos({
                //     scan_dependencies: ".add-item"
                // });
                // $(document).on('scan.pos.barcode', function(event){
                //     $("[name='barcode']").val(event.code);
                //     Models.init_requirement();
                // });
                // $timeout(function () {
                //     $("[name='barcode']").focus();
                // },500);

                if (data.first_in_first_out == 0){
                    $(".average-price-day").removeClass("uk-hidden");
                }
                $("#first_in_first_out").on('change', function(event){
                    let status = $(this).prop("checked");
                    if (!status){
                        $(".average-price-day").removeClass("uk-hidden");
                    }
                    else{
                        $(".average-price-day").addClass("uk-hidden");
                    }
                });
                Models.item_vat_adjustment($http,$rootScope,data.tax_account_id);
                
            });

        },["'"+item_id+"'",false,true]);
        $scope.delete = function(id){
            Models.request_sender($http,"other","deleter",function (data) {
                if (!data.status){
                    Models.notify("Delete failed!");
                }
            },["'item_bonus_quantities'",id]);
        }


    });
    $scope.submit = function (edit_and_next=false) {
        let other = {
            form_name:".add-item"
        };
        let tree = [
            {
                element_name: ".tree-radio",
                selected_name: "category",
                active_name: "parent"
            },
            {
                element_name:".access-permission-branches" ,
                selected_name:"permission_branches[]" ,
                active_name:"parent"
            }

        ];

        other.fancy_tree = tree;
        let vat_type = "flat";
        let type = $(".vat-type .uk-active").attr("data-type");
        if (type){
            if (type === "percent"){
                vat_type = "percent";
            }
        }

        other.data = {
            vat_type:vat_type,
            item_id:$scope.item.item_id,
            before_image:$scope.item.image,
            default_unit_id:$scope.item.default_unit_id,
            edit:true
        };
        if (!$scope.vat_switch){
            other.data.vat_amount = 0;
        }
        if (!$scope.commission_switch){
            other.data.sale_commission_amount = 0;
            other.data.purchase_commission_amount = 0;
        }
        if (!$scope.labor_cost_switch){
            other.data.sale_labor_cost_amount = 0;
            other.data.purchase_labor_cost_amount = 0;
        }

        // sale labor cost type
        let sale_labor_cost_type = "flat";
        let sale_labor_cost_data_type = $(".sale-labor-cost-type .uk-active").attr("data-type");
        if (sale_labor_cost_data_type){
            if (sale_labor_cost_data_type === "percent"){
                sale_labor_cost_type = "percent";
            }
        }

        other.data.sale_labor_cost_type = sale_labor_cost_type;

        // purchase labor cost type
        let purchase_labor_cost_type = "flat";
        let purchase_labor_cost_data_type = $(".purchase-labor-cost-type .uk-active").attr("data-type");
        if (purchase_labor_cost_data_type){
            if (purchase_labor_cost_data_type === "percent"){
                purchase_labor_cost_type = "percent";
            }
        }

        other.data.purchase_labor_cost_type = purchase_labor_cost_type;

        // sale commission type
        let sale_commission_type = "flat";
        let sale_commission_data_type = $(".sale-commission-type .uk-active").attr("data-type");
        if (sale_commission_data_type){
            if (sale_commission_data_type === "percent"){
                sale_commission_type = "percent";
            }
        }

        other.data.sale_commission_type = sale_commission_type;

        // purchase commission type
        let purchase_commission_type = "flat";
        let purchase_commission_data_type = $(".purchase-commission-type .uk-active").attr("data-type");
        if (purchase_commission_data_type){
            if (purchase_commission_data_type === "percent"){
                purchase_commission_type = "percent";
            }
        }

        other.data.purchase_commission_type = purchase_commission_type;

        $scope.rootScope = $rootScope;
        Models.request_sender($http,"update","edit_item",function (data) {
            if (data.status){
                if (data.next_item_id !== undefined && edit_and_next){
                    let url = "/edit-item/"+data.next_item_id;
                    Models.add_action(data,$location,url);
                    Models.insert_item_data_by_response_in_offline(data,$rootScope);
                }
                else{
                    let url = "/item/"+data.item_id;
                    Models.add_action(data,$location,url);
                    Models.insert_item_data_by_response_in_offline(data,$rootScope);
                }

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);

// item view
app.controller("item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    let item_id = $routeParams.item_id;
    Models.get_basic_info($http,$rootScope,function () {
        let invoice_bill_options = Models.software_setting_by_key("invoice_bill_options",$rootScope);
        if (invoice_bill_options){
            if (invoice_bill_options.vat == 1){
                $scope.vat_switch = 1;
            }
            if (invoice_bill_options.commission == 1){
                $scope.commission_switch = 1;
            }
            if (invoice_bill_options.labor_cost == 1){
                $scope.labor_cost_switch = 1;
            }

        }

        Models.request_sender($http,"get","item_info",function (data) {
            $scope.item = data;
            $timeout(function () {
                altair_md.checkbox_radio();
                altair_forms.switches();
            });
        },["'"+item_id+"'"]);
    });


}]);



// account source manager
app.controller("account_source",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","accounts_category_info",function (category_info) {
            $scope.category_info = category_info;
            if (category_info.id !== undefined){
                $timeout(function () {
                    Models.init_requirement();
                    let option = {
                        source_type:"account",
                        tree_element:".account-source-tree",
                        section_element:".account-source-add-section",
                        accounts_category:id,
                    };
                    if (!Models.is_main_domain($rootScope)){
                        option.delete = false;
                    }
                    // console.log(option);
                    Models.map_source_manager($http,$rootScope,$scope,$timeout,option);
                });
            }
        },["'"+id+"'"]);

    });

}]);

// document source manager
app.controller("document_source",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();
            let option = {
                source_type:"document",
                tree_element:".document-source-tree",
                section_element:".document-source-add-section",
                advance_type:true
            };
            if (!Models.is_main_domain($rootScope)){
                option.delete = false;
            }
            Models.map_source_manager($http,$rootScope,$scope,$timeout,option);
        });
    });
}]);

// mapping
app.controller("mapping",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let accounts_map_id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        /// let accounts map info
        Models.request_sender($http,"get","accounts_map_info",function (accounts_map_info) {
            if(accounts_map_info.id !== undefined){
                $timeout(function () {
                    let drag_options = {
                        autoExpandMS: 400,
                        draggable: { // modify default jQuery draggable options
                            zIndex: 1000,
                            scroll: false,
                            containment: "parent",
                            revert: "invalid"
                        },
                        preventRecursiveMoves: false, // Prevent dropping nodes on own descendants
                        preventVoidMoves: false, // Prevent dropping nodes 'before self', etc.

                        dragStart: function (node, data) {
                            let node_data = node.data;
                            let tree = data.tree;
                            if (node_data.transaction_type === "debit" || node_data.transaction_type === "credit"){
                                // get parent id
                                let parent_id = node_data.parent_id;
                                let parent_node = tree.getNodeByKey(parent_id);
                                if (parent_node){
                                    // parent_node.setActive(true);
                                    parent_node.setSelected(true);
                                }

                                return true;
                            }
                            else{
                                Models.notify("Only (positive) or (negative) allow");
                                return false;
                            }
                        },
                        dragEnter: function (node, data) {
                            return true;
                        },
                        dragExpand: function (node, data) {
                            // return false to prevent auto-expanding data.node on hover
                        },
                        dragOver: function (node, data) {
                        },
                        dragLeave: function (node, data) {
                        },
                        dragStop: function (node, data) {
                        },
                        dragDrop: function (node, data) {
                            // console.log(data);
                            let container = data.tree.$div;
                            let left_node = data.otherNode;
                            let left_tree = left_node.tree;
                            let right_tree = data.tree;
                            let node_data = node.data;
                            let drag_element_data = left_node.data;

                            /// check its account tree . else drop false
                            if (node_data.source_type === "document"){
                                Models.notify("Leave on account source");
                                return false;
                            }
                            else{
                                let node_parent_id = node_data.parent_id;
                                if (Number(node_parent_id)){
                                    if (node.children){
                                        if (node.children.length >= 1){
                                            Models.notify("Already assigned");
                                            return false;
                                        }
                                    }

                                    let node_id = node.data.id;
                                    let list = Models.map_helper(node_data.parent_id,data,node_data.transaction_type);

                                    // move
                                    let delete_icon = ' <i class="material-icons remove" data-uk-tooltip="" title="Remove">delete_forever</i> ';
                                    /// add transaction method
                                    let transaction_method_template = $(".transaction-method-template").html();
                                    if (transaction_method_template !== undefined){
                                        transaction_method_template = Models.compiler(transaction_method_template,{
                                            transaction_method:"accural_paid_unpaid"
                                        });
                                        delete_icon += transaction_method_template;
                                    }
                                    else{
                                        Models.notify("Transaction method template not found");
                                    }

                                    data.otherNode.copyTo(node,"over",function (n) {
                                        n.title = n.title+" "+delete_icon+" <span class='transaction-method-symbol'>"+0+"</span>";;
                                    });

                                    node.setExpanded();
                                    node.setFocus();
                                    list.push(node_id);
                                    Models.transaction_method_adjustment($http,accounts_map_id);
                                    let document_source_id = drag_element_data.id;
                                    let account_source_ids = Models.unique_array(list);
                                    // console.log(list);
                                    // send data this map
                                    let other = {
                                        data:{
                                            document_source_id:document_source_id,
                                            account_source_ids:JSON.stringify(account_source_ids),
                                            accounts_map:accounts_map_id
                                        }
                                    };
                                    Models.request_sender($http,"post","mapping",function (response) {
                                        if (response.status){
                                            /// check debit and credit adjust

                                            let left_node_parent_id = drag_element_data.parent_id;
                                            let parent_node = left_tree.getNodeByKey(left_node_parent_id);
                                            if (parent_node){
                                                Models.map_error_finder(parent_node);
                                                // console.log(parent_node)
                                            }
                                            else{
                                                // console.log(left_node_parent_id);
                                            }
                                        }
                                    },[],other);
                                }
                                else{
                                    Models.notify("Only child allow");
                                }
                            }


                        }
                    };
                    let option = {
                        delete:false,
                        source_type: "document",
                        map_exclude:false,
                        edit:false,
                        advance_type:false
                    };
                    Models.map_source_tree_init($http,$rootScope,function (data) {
                        // console.log(data);
                        altair_tree.tree_a(".document-source-tree",{
                            source:data,
                            selectMode:1,
                            checkbox:false,
                            dnd: drag_options,
                            click:function (event,data) {
                                let node = data.node;
                                // node.setActive();
                                // node.setSelected();

                                // load account source
                                let node_data = node.data;
                                let node_parent_id = node_data.parent_id;
                                let node_id = node_data.id;
                                let transaction_type = node_data.transaction_type;
                                if (Number(node_parent_id) && (transaction_type !== "debit" && transaction_type!=="credit")) {
                                    $scope.load_account_source(Number(node_id),true);
                                }
                                else{
                                    $scope.load_account_source(0,true);
                                }
                            },
                            init:function (event,tree_data) {

                            },
                            renderNode:function (e,data) {
                                let node = data.node;
                                let node_data = node.data;
                                let transaction_type = node_data.transaction_type;
                                if (transaction_type === "debit"){
                                    node.addClass("debit");
                                }
                                else if (transaction_type === "credit"){
                                    node.addClass("credit");
                                }
                                Models.map_error_finder(node);

                            },
                            // select:function (event,data) {
                            //     let node = data.node;
                            //     if (!node.isSelected()){
                            //         node.setSelected();
                            //     }
                            //
                            // }
                        });
                    },option);
                    let account_tree = null;
                    $scope.load_account_source = function(document_source_id = 0,reload = 0){
                        let option = {
                            delete:false,
                            edit:false,
                            source_type: "account",
                            accounts_category: accounts_map_info.accounts_category,
                            advance_type:false
                        };

                        Models.map_source_tree_init($http,$rootScope,function (data) {
                            if (!reload){
                                account_tree = altair_tree.tree_a(".account-source-tree",{
                                    source:data,
                                    selectMode:1,
                                    checkbox:false,
                                    dnd: drag_options,
                                    select:function (event,data) {
                                        let node = data.node;
                                        if (node.selected){
                                            node.setActive();
                                        }
                                    },
                                    init:function (event,tree_data) {
                                        $(document).on("click",".remove",function (event) {
                                            event.stopImmediatePropagation();
                                            let node = $.ui.fancytree.getNode(event);
                                            let node_id = node.key;
                                            if (node_id !== undefined){
                                                let parent_id = node.parent.key;
                                                if (parent_id === undefined){
                                                    Models.notify("Node parent undefined");
                                                }
                                                Models.confirm(function () {
                                                    Models.map_remover(node,tree_data.tree);
                                                    let document_tree = $(".document-source-tree").fancytree("getTree");
                                                    let delete_node_data = node.data;
                                                    let delete_node_parent_id = delete_node_data.parent_id;
                                                    let parent_node = document_tree.getNodeByKey(delete_node_parent_id);
                                                    // return this node before position
                                                    if (parent_node){
                                                        // node.data['key'] = node.data.id;
                                                        // node.data['title'] = node.data.name;
                                                        // parent_node.addChildren(node.data);
                                                        // parent_node.setExpanded();
                                                        // parent_node.setFocus();
                                                        Models.request_sender($http,"other","map_remover",function (data) {
                                                            if (data.status){
                                                                Models.map_error_finder(parent_node);
                                                            }

                                                        },["'"+node_id+"'","'"+parent_id+"'","'"+accounts_map_id+"'"]);
                                                    }

                                                });
                                            }


                                        });

                                    },
                                    renderNode:function (e,data) {
                                        let node = data.node;
                                        let node_data = node.data;
                                        let transaction_type = node_data.transaction_type;
                                        if (transaction_type === "debit"){
                                            node.addClass("debit");
                                        }
                                        else if (transaction_type === "credit"){
                                            node.addClass("credit");
                                        }

                                    }
                                });
                            }
                            else{
                                account_tree.reload().done(function () {
                                    if (document_source_id) {
                                        let tree = account_tree;
                                        // set before adjustable map
                                        if (document_source_id){
                                            Models.request_sender($http,"get","before_map",function (data) {
                                                // console.log(data);
                                                if (data.find_data !== undefined){
                                                    let child_data = data.find_child;
                                                    let delete_icon = ' <i class="material-icons remove" data-uk-tooltip="" title="Remove">delete_forever</i> ';

                                                    let find_data = data.find_data;
                                                    let i = 0;
                                                    let total_data = find_data.length;
                                                    if (find_data.length){
                                                        // get debit and credit source info
                                                        let credit_source = Models.custom_filter(child_data,"transaction_type","credit");
                                                        let debit_source = Models.custom_filter(child_data,"transaction_type","debit");
                                                        let credit_id = 0;
                                                        let debit_id = 0;
                                                        if (credit_source !== undefined){
                                                            credit_id = credit_source.id;
                                                        }
                                                        if (debit_source !== undefined){
                                                            debit_id = debit_source.id;
                                                        }
                                                        // get debit and credit id document source id
                                                        let debit_account_source = Models.custom_filter(find_data,"document_source",debit_id,true);
                                                        let credit_account_source = Models.custom_filter(find_data,"document_source",credit_id,true);
                                                        let debit_sl = 0;
                                                        let credit_sl = 0;
                                                        // total amount by debit and credit
                                                        let total_debit_account_source = 0;
                                                        let total_credit_account_source = 0;
                                                        if (debit_account_source !== undefined){
                                                            total_debit_account_source = debit_account_source.length;
                                                            total_credit_account_source = credit_account_source.length;
                                                        }
                                                        // console.log(child_data);
                                                        // console.log(find_data);

                                                        // let get_document =
                                                        let transaction_methods = Models.transaction_methods();
                                                        for (let x of find_data){
                                                            let document_source_id = x.document_source;
                                                            let account_source_id = x.account_source;
                                                            let transaction_method = 0;
                                                            if (x.transaction_method){
                                                                transaction_method = transaction_methods[x.transaction_method];
                                                            }

                                                            // this loop last value , then delete button will be active
                                                            let icon = "";
                                                            //debit account source
                                                            if (document_source_id === debit_id){
                                                                if (total_debit_account_source){
                                                                    if (debit_sl !== total_debit_account_source-1){
                                                                        icon = delete_icon;
                                                                    }
                                                                    else{
                                                                        icon = delete_icon;
                                                                    }
                                                                }
                                                                debit_sl++;
                                                            }
                                                            else if(document_source_id === credit_id){
                                                                if (total_credit_account_source){
                                                                    if (credit_sl !== total_credit_account_source-1){
                                                                        icon = delete_icon;
                                                                    }
                                                                    else{
                                                                        icon = delete_icon;
                                                                    }
                                                                }
                                                                credit_sl++;
                                                            }

                                                            /// add transaction method
                                                            let transaction_method_template = $(".transaction-method-template").html();
                                                            if (transaction_method_template !== undefined){
                                                                transaction_method_template = Models.compiler(transaction_method_template,{
                                                                    transaction_method:x.transaction_method
                                                                });
                                                                icon += transaction_method_template+" <span class='transaction-method-symbol'>"+transaction_method+"</span>";
                                                            }
                                                            else{
                                                                Models.notify("Transaction method template not found");
                                                            }

                                                            // get account source node
                                                            let account_source_node = tree.getNodeByKey(account_source_id);

                                                            if (account_source_node){
                                                                let childrens = [];
                                                                if (account_source_node.children){
                                                                    for(let child of account_source_node.children){
                                                                        childrens.push(child.data);
                                                                    }
                                                                }
                                                                let child_available = Models.filter_in_array(childrens,{source_type:"account"});
                                                                let advance_option = false;
                                                                if (child_available && child_available.advance_type){
                                                                    advance_option = true;
                                                                }

                                                                if (!child_available || advance_option){
                                                                    let document_node_info = Models.custom_filter(child_data,"id",document_source_id);
                                                                    if (document_node_info !== undefined){
                                                                        document_node_info.title = document_node_info.name+" "+icon;
                                                                        document_node_info.key = document_node_info.id;
                                                                        account_source_node.addChildren(document_node_info);
                                                                        account_source_node.setExpanded();
                                                                        account_source_node.setFocus();

                                                                    }
                                                                }
                                                                Models.transaction_method_adjustment($http,accounts_map_id);


                                                            }

                                                        }
                                                    }

                                                }
                                            },[document_source_id,"'"+accounts_map_id+"'"]);
                                        }
                                    }

                                });
                            }

                        },option)
                    };
                    $scope.load_account_source();

                });
            }
        },["'"+accounts_map_id+"'"]);

    });
    $("#page_content").on("show.uk.dropdown",".transaction-method-dropdown",function (e,t) {
        let target = e.target;
        let title_element = $(target).closest(".fancytree-title");
        let document_li = title_element.closest(".fancytree-node").closest("li");
        let account_li = document_li.closest("ul").closest("li");
        let document_node = $.ui.fancytree.getNode(document_li);
        let account_node = $.ui.fancytree.getNode(account_li);
        let dropdown_title = "";
        if (document_node){
            dropdown_title += document_node.data.name;
        }
        if (account_node){
            dropdown_title += " & "+account_node.data.name + " join";
        }
        let dropdown_title_elem = $(target).find(".uk-dropdown p");
        if (!dropdown_title_elem.length){
            $(target).find(".uk-dropdown").prepend("<p>"+dropdown_title+"</p>");
        }

        title_element.addClass('high-z-index');
    });
    $("#page_content").on("hide.uk.dropdown",".transaction-method-dropdown",function (e,t) {
        let target = e.target;
        let title_element = $(target).closest(".fancytree-title").removeClass('high-z-index');
    });

}]);

// payment reducer
app.controller("payment_reducer",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let ck_instance_1 = null;
        let ck_instance_2 = null;
        Models.request_sender($http,"get","software_info",function (data) {
            $scope.software = data;
            $timeout(function () {
                let main_domain = Models.main_domain($rootScope);
                let site_protocol = Models.site_protocol($rootScope);
                let share_link = site_protocol + "://" + main_domain + "/registration/"+basic_info.referral_token;
                $scope.share_link = share_link;
                let editor = Models.ck_editor_init();
                editor.init({
                    referral_option: true,
                    referral_link: share_link,
                    onInit:function (instance) {
                        ck_instance_1 = instance;
                    },
                    anchor:false
                });

                editor.init({
                    referral_option: true,
                    referral_link: share_link,
                    element:"mail_ckeditor",
                    onInit:function (instance) {
                        ck_instance_2 = instance;
                    },
                });

                Models.dropify({
                    messages: {
                        'default': 'Upload share image',

                    }
                });
                Models.tags_maker(".email-field",{
                    plugins: {
                        'remove_button': {
                            label: ''
                        }
                    },
                    placeholder:"Enter email"
                });
                Models.init_requirement();

            });

        });

        $scope.submit = function () {
            let other_data = {
                form_name:".save-facebook",
                data:{
                    before_file: $scope.software.share_image,
                    description:ck_instance_1.getData()
                },
            };

            Models.request_sender($http,'update',"share_info_update",function (data) {
                if (data.status){
                    Models.notify("Updated");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };
        $scope.mail_submit = function () {
            let other_data = {
                form_name:".send-mail",
                data:{
                    referral_link:$scope.share_link,
                    before_file:$scope.software.share_image,
                    description:ck_instance_2.getData()
                }
            };
            Models.request_sender($http,'post',"referral_email",function (data) {
                if (data.status){
                    Models.notify("Done");
                }

            },[],other_data)
        };

        $("#page_content").on("click",".share-link",function (e) {
            e.preventDefault();
            let this_link = $(this).attr("href");
            window.open(this_link,"","width=800,height=300");
        });

    });


}]);

// notification templates
app.controller("notification_templates",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let ck_instance_1 = null;
        let ck_instance_2 = null;
        Models.request_sender($http,"get","software_info",function (data) {
            $scope.software = data;
            $timeout(function () {
                let editor = Models.ck_editor_init();
                let template_params = Models.template_params();
                editor.init({
                    element:"service_notification",
                    onInit:function (instance) {
                        ck_instance_1 = instance;
                    },
                    template_params_option:true,
                    template_params:template_params,
                });

                editor.init({
                    element:"due_notification",
                    onInit:function (instance) {
                        ck_instance_2 = instance;
                    },
                    template_params_option:true,
                    template_params:template_params,
                });

                Models.init_requirement();

            });

        });

        $scope.submit = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            let other_data = {
                form_name:form,
                data:{

                }
            };
            if (template_type === "service_notification"){
                other_data.data.value = ck_instance_1.getData();
            }
            else if (template_type === "due_notification"){
                other_data.data.value = ck_instance_2.getData();
            }
            Models.request_sender($http,'update',"software_info_update",function (data) {
                if (data.status){
                    Models.notify("Updated");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };
        $scope.reset = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            Models.request_sender($http,'get',"software_info",function (data) {
                if (data.title !== undefined){
                    if (template_type === "service_notification"){
                        ck_instance_1.setData(data.service_notification_template);
                    }
                    else if (template_type === "due_notification"){
                        ck_instance_2.setData(data.due_notification_template);
                    }
                }
                else{
                    Models.notify("Data not found");
                }

            },[true]);
        }


    });


}]);

// mail templates
app.controller("mail_templates",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let ck_instance_1 = null;
        let ck_instance_2 = null;
        let ck_instance_3 = null;
        Models.request_sender($http,"get","software_info",function (data) {
            $scope.software = data;
            $timeout(function () {
                let editor = Models.ck_editor_init();
                let template_params = Models.template_params();
                editor.init({
                    element:"document_created",
                    onInit:function (instance) {
                        ck_instance_1 = instance;
                    },
                    template_params_option:true,
                    template_params:template_params,
                });

                editor.init({
                    element:"due_alert",
                    onInit:function (instance) {
                        ck_instance_2 = instance;
                    },
                    template_params_option:true,
                    template_params:template_params,
                });
                editor.init({
                    element:"payment_confirmation",
                    onInit:function (instance) {
                        ck_instance_3 = instance;
                    },
                    template_params_option:true,
                    template_params:template_params,
                });


                Models.init_requirement();

            });

        });

        $scope.submit = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            let other_data = {
                form_name:form,
                data:{

                }
            };
            if (template_type === "document_created"){
                other_data.data.value = ck_instance_1.getData();
            }
            else if (template_type === "due_alert"){
                other_data.data.value = ck_instance_2.getData();
            }
            else if (template_type === "payment_confirmation"){
                other_data.data.value = ck_instance_3.getData();
            }

            Models.request_sender($http,'update',"software_info_update",function (data) {
                if (data.status){
                    Models.notify("Updated");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };
        $scope.reset = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            Models.request_sender($http,'get',"software_info",function (data) {
                if (data.title !== undefined){
                    if (template_type === "service_notification"){
                        ck_instance_1.setData(data.service_notification_template);
                    }
                    else if (template_type === "due_notification"){
                        ck_instance_2.setData(data.due_notification_template);
                    }
                }
                else{
                    Models.notify("Data not found");
                }

            },[true]);
        }


    });


}]);

// sms templates
app.controller("sms_templates",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let ck_instance_1 = null;
        let ck_instance_2 = null;
        Models.request_sender($http,"get","software_info",function (data) {
            $scope.software = data;
            $timeout(function () {
                let editor = Models.ck_editor_init();
                let template_params = Models.template_params();
                editor.init({
                    element:"invoice",
                    onInit:function (instance) {
                        ck_instance_1 = instance;
                    },
                    template_params_option:true,
                    template_params:template_params,
                });

                editor.init({
                    element:"service",
                    onInit:function (instance) {
                        ck_instance_2 = instance;
                    },
                    template_params_option:true,
                    template_params:template_params,
                });


                Models.init_requirement();

            });

        });

        $scope.submit = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            let other_data = {
                form_name:form,
                data:{

                }
            };
            if (template_type === "invoice_sms_template"){
                other_data.data.value = ck_instance_1.getData();
            }
            else if (template_type === "service_sms_template"){
                other_data.data.value = ck_instance_2.getData();
            }

            Models.request_sender($http,'update',"software_info_update",function (data) {
                if (data.status){
                    Models.notify("Updated");
                }
                else{
                    Models.notify("Update failed");
                }

            },[],other_data)
        };
        $scope.reset = function ($event) {
            let form = $($event.target).closest("form");
            let template_type = form.attr("data-type");
            Models.request_sender($http,'get',"software_info",function (data) {
                if (data.title !== undefined){
                    if (template_type === "invoice_sms_template"){
                        ck_instance_1.setData(data.invoice_sms_template);
                    }
                    else if (template_type === "service_sms_template"){
                        ck_instance_2.setData(data.service_sms_template);
                    }
                }
                else{
                    Models.notify("Data not found");
                }

            },[true]);
        }


    });


}]);


// software settings
app.controller("settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.is_main_domain = false;
    $scope.is_sub_domain = false;
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        $scope.is_main_domain = Models.is_main_domain($rootScope);
        if (!$scope.is_main_domain){
            $scope.is_sub_domain = true;
        }
        Models.request_sender($http,"get","software_info",function (data) {
            $scope.software = data;
            // console.log(data);
            $timeout(function () {
                Models.init_requirement();
                let overlay = altair_md.card_overlay();
                Models.dropify({},".dropify-logo");
                Models.dropify({},".dropify-favicon");
                altair_forms.dynamic_fields_2(function () {
                    overlay.rearrange();
                },function () {
                    overlay.rearrange();
                });
                // if ($scope.is_main_domain){
                if (Models.logged_user_type($rootScope) === 'system_designer'){
                    // accounts_maps
                    Models.custom_selectize(".accounts_map",{
                        onInitialize:function () {
                            let instance = this;
                            Models.request_sender($http,"get","accounts_maps",function (accounts_maps) {
                                if(accounts_maps.find_data !== undefined){
                                    for (let item of accounts_maps.find_data){
                                        item.label = item.name;
                                        item.value = item.id;
                                        instance.addOption(item);
                                    }
                                    instance.setValue(data.accounts_map);

                                }
                            });
                            $(window).resize();
                        },
                    });

                }
            });
        });
        /// update settings
        $scope.submit = function(event){
            let target_elem = $(event.target);
            let this_form = target_elem.closest("form");
            let form_type = this_form.attr("data-type");
            let function_name = "software_info_update";
            let other = {};
            Models.small_loading(target_elem);
            let common_types = ["title","currency","time_zone","time_format","email","company_name","company_db_prefix"];
            let common_index = common_types.indexOf(form_type);
            if(common_index === -1){
                let image_file_available = this_form.find("[name='image']").length;
                let checkbox_available = this_form.find("[type='checkbox']").length;
                if (form_type === 'pos_print_logo'){
                    other.form_name = this_form;
                    let logo_switch = 0;
                    let active = $("#pos_print_logo").prop("checked");
                    if (active){
                        logo_switch = 1;
                    }

                    let data = {
                        type: "software_"+form_type,
                        value: logo_switch,
                        before_image:$scope.software[form_type].image
                    };
                    other.data = data;
                }
                else if (form_type === 'accounts_map'){
                    other.form_name = this_form;
                    let accounts_maps_selectize = $(".accounts_map").get(0).selectize;
                    let selected_option = accounts_maps_selectize.getValue();

                    let data = {
                        type: "software_"+form_type,
                        value: selected_option
                    };
                    other.data = data;
                }

                else if (image_file_available){
                    other.form_name = this_form;
                    let data = {
                        type: "software_"+form_type,
                        value: "",
                        before_file:$scope.software[form_type]
                    };
                    other.data = data;
                }
                else if (form_type === 'pos_print_notes'){
                    other.form_name = this_form;
                    let notes = [];
                    this_form.find("[name='notes[]']").each(function () {
                        notes.push($(this).val());
                    });
                    let data = {
                        type: "software_"+form_type,
                        value: JSON.stringify(notes),
                    };
                    other.data = data;
                }

                else if (form_type === 'construction_mode'){
                    other.form_name = this_form;
                    let active = 0;
                    let status = this_form.find("[name='active']").prop("checked");
                    if (status){
                        active = 1;
                    }
                    let date = this_form.find("[name='date']").val();
                    let time = this_form.find("[name='time']").val();
                    let obj = {
                        date:date,
                        time:time,
                        active:active
                    };
                    let value = JSON.stringify(obj);
                    let data = {
                        type: "software_"+form_type,
                        value: value,
                    };
                    other.data = data;
                }
                else if (form_type === 'offline'){
                    other.form_name = this_form;
                    let active = 0;
                    let status = this_form.find("[name='active']").prop("checked");
                    if (status){
                        active = 1;
                    }
                    let customer_limit = this_form.find("[name='customer_limit']").val();
                    let invoice_limit = this_form.find("[name='invoice_limit']").val();
                    let obj = {
                        customer_limit:customer_limit,
                        invoice_limit:invoice_limit,
                        active:active
                    };
                    let value = JSON.stringify(obj);
                    let data = {
                        type: "software_"+form_type,
                        value: value,
                    };
                    other.data = data;
                }

                else if (form_type === 'referral_bonus'){
                    other.form_name = this_form;
                    let value_data = {};
                    this_form.find("input[name]").each(function () {
                        let input = $(this);
                        let name = input.attr("name");
                        let name_value = input.val();
                        value_data[name] = name_value;
                    });
                    let data = {
                        type: "software_"+form_type,
                        value: JSON.stringify(value_data),
                    };
                    other.data = data;
                }
                else if (form_type === 'sms'){
                    other.form_name = this_form;
                    let rate = this_form.find("input[name='rate']").val();
                    let invoice_minimum_amount = this_form.find("input[name='invoice_minimum_amount']").val();
                    let service_minimum_amount = this_form.find("input[name='service_minimum_amount']").val();
                    let handler = 0;
                    let invoice = 0;
                    let service = 0;
                    if (this_form.find("input#handler").prop("checked")){
                        handler = 1;
                    }
                    if (this_form.find("input#invoice").prop("checked")){
                        invoice = 1;
                    }
                    if (this_form.find("input#service").prop("checked")){
                        service = 1;
                    }

                    let value_data = {
                        handler:handler,
                        rate:rate,
                        invoice:invoice,
                        service:service,
                        service_minimum_amount:service_minimum_amount,
                        invoice_minimum_amount:invoice_minimum_amount,
                    };
                    let data = {
                        type: "software_"+form_type,
                        value: JSON.stringify(value_data),
                    };
                    other.data = data;
                }
                else if (form_type === 'host_manager'){
                    other.form_name = this_form;

                    let regular_width = this_form.find("input[name='regular']").val();
                    let custom_width = this_form.find("input[name='custom']").val();
                    let host_manager = "vesta";
                    let vesta = $("#vesta").prop("checked");
                    let cpanel = $("#cpanel").prop("checked");
                    if (cpanel){
                        host_manager = "cpanel";
                    }

                    let data = {
                        type: "software_"+form_type,
                        value: host_manager,
                    };
                    other.data = data;
                }

                else if (form_type === 'invoice_bill_options'){
                    other.form_name = this_form;
                    let vat = 0;
                    let commission = 0;
                    let labor_cost = 0;
                    let special_item = 0;
                    let transport = 0;

                    if (this_form.find("input#vat").prop("checked")){
                        vat = 1;
                    }
                    if (this_form.find("input#commission").prop("checked")){
                        commission = 1;
                    }
                    if (this_form.find("input#labor_cost").prop("checked")){
                        labor_cost = 1;
                    }
                    if (this_form.find("input#special_item").prop("checked")){
                        special_item = 1;
                    }
                    if (this_form.find("input#transport").prop("checked")){
                        transport = 1;
                    }


                    let value_data = {
                        vat:vat,
                        commission:commission,
                        labor_cost:labor_cost,
                        special_item:special_item,
                        transport:transport,
                    };
                    let data = {
                        type: "software_"+form_type,
                        value: JSON.stringify(value_data),
                    };
                    other.data = data;
                }
                else if (form_type === 'required_documents'){
                    other.form_name = this_form;
                    let cash_sale = 0;
                    let sale_return = 0;
                    let cash_bill = 0;
                    let bill_return = 0;
                    let distribution_bill = 0;
                    let transfer_bill = 0;
                    let receipt = 0;
                    let service = 0;

                    if (this_form.find("input#cash_sale").prop("checked")){
                        cash_sale = 1;
                    }
                    if (this_form.find("input#sale_return").prop("checked")){
                        sale_return = 1;
                    }
                    if (this_form.find("input#cash_bill").prop("checked")){
                        cash_bill = 1;
                    }
                    if (this_form.find("input#bill_return").prop("checked")){
                        bill_return = 1;
                    }
                    if (this_form.find("input#distribution_bill").prop("checked")){
                        distribution_bill = 1;
                    }
                    if (this_form.find("input#transfer_bill").prop("checked")){
                        transfer_bill = 1;
                    }
                    if (this_form.find("input#receipt").prop("checked")){
                        receipt = 1;
                    }
                    if (this_form.find("input#service").prop("checked")){
                        service = 1;
                    }




                    let value_data = {
                        cash_sale:cash_sale,
                        sale_return:sale_return,
                        cash_bill:cash_bill,
                        bill_return:bill_return,
                        distribution_bill:distribution_bill,
                        transfer_bill:transfer_bill,
                        receipt:receipt,
                        service:service,
                    };
                    let data = {
                        type: "software_"+form_type,
                        value: JSON.stringify(value_data),
                    };
                    other.data = data;
                }
                else if (form_type === 'document_authorization'){
                    other.form_name = this_form;
                    let cash_sale = 0;
                    let sale_return = 0;
                    let cash_bill = 0;
                    let bill_return = 0;
                    let distribution_bill = 0;
                    let transfer_bill = 0;
                    let receipt = 0;
                    let collection = 0;
                    let payment = 0;
                    let service = 0;

                    if (this_form.find("input#cash_sale").prop("checked")){
                        cash_sale = 1;
                    }
                    if (this_form.find("input#sale_return").prop("checked")){
                        sale_return = 1;
                    }
                    if (this_form.find("input#cash_bill").prop("checked")){
                        cash_bill = 1;
                    }
                    if (this_form.find("input#bill_return").prop("checked")){
                        bill_return = 1;
                    }
                    if (this_form.find("input#distribution_bill").prop("checked")){
                        distribution_bill = 1;
                    }
                    if (this_form.find("input#transfer_bill").prop("checked")){
                        transfer_bill = 1;
                    }
                    if (this_form.find("input#collection").prop("checked")){
                        collection = 1;
                    }
                    if (this_form.find("input#payment").prop("checked")){
                        payment = 1;
                    }

                    if (this_form.find("input#service").prop("checked")){
                        service = 1;
                    }




                    let value_data = {
                        cash_sale:cash_sale,
                        sale_return:sale_return,
                        cash_bill:cash_bill,
                        bill_return:bill_return,
                        distribution_bill:distribution_bill,
                        transfer_bill:transfer_bill,
                        collection:collection,
                        payment:payment,
                        service:service,
                    };
                    let data = {
                        type: "software_"+form_type,
                        value: JSON.stringify(value_data),
                    };
                    other.data = data;
                }

                else if (checkbox_available){
                    other.form_name = this_form;
                    let active = 0;
                    let status = this_form.find("[name='active']").prop("checked");
                    if (status){
                        active = 1;
                    }
                    let data = {
                        type: "software_"+form_type,
                        value: active,
                    };
                    other.data = data;
                }

            }
            else{
                let value = this_form.find("[name='"+form_type+"']").val();
                other.form_name = this_form;
                let data = {
                    type: "software_"+form_type,
                    value: value
                };
                other.data = data;
            }
            Models.request_sender($http,"update",function_name,function (data) {
                if (data.status){
                    Models.small_loading(target_elem,0,"Updated");
                    if (data.file !== undefined){
                        $scope.software[form_type] = data.file;
                    }
                }
                else{
                    Models.small_loading(target_elem, 0, "Failed");
                }
            },[],other);
        };
    });


}]);
app.controller("user_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {

        Models.request_sender($http,"get","settings_by_controller",function (data) {
            $scope.settings = data;
            // console.log(data);
            $timeout(function () {
                Models.init_requirement();
                let overlay = altair_md.card_overlay();
                let printer_types = data.printer_types;
                // console.log(data);
                Models.custom_selectize(".printer-type-selector",{
                    onInitialize:function () {
                        for (let item of printer_types){
                            item.label = item.name;
                            this.addOption(item);
                        }
                        if (data.pos_print.printer_type !== ""){
                            this.setValue(data.pos_print.printer_type);
                            $("[name='printer_value']").val(data.pos_print.printer_value);
                        }
                    },
                    onChange:function (value) {
                        $("[name='printer_value']").val("");
                        let printer_info = Models.filter_in_array(printer_types,{value:value});
                        let printer_value_element = $(".printer-value");
                        if (printer_info){
                            printer_value_element.removeClass("uk-hidden");
                            printer_value_element.find("label").text(printer_info.placeholder);
                            if (printer_info.value === "mobile_bluetooth"){
                                printer_value_element.addClass("uk-hidden");
                            }
                            else if(printer_info.value === data.pos_print.printer_type){
                                $("[name='printer_value']").val(data.pos_print.printer_value);
                            }
                        }
                        else{
                            printer_value_element.addClass("uk-hidden");
                        }
                        setTimeout(function() {
                            // reinitialize uikit margin
                            altair_uikit.reinitialize_grid_margin();
                            Models.init_requirement();
                        },290);
                        overlay.rearrange();
                    }
                });
            });
        });
        /// update settings
        $scope.submit = function(event){
            let target_elem = $(event.target);
            let this_form = target_elem.closest("form");
            let form_type = this_form.attr("data-type");
            let function_name = "user_setting_update";
            let other = {};
            Models.small_loading(target_elem);
            let common_types = ["title","currency","time_zone","email","company_name","company_db_prefix"];
            let common_index = common_types.indexOf(form_type);
            let current_data;
            if(common_index === -1){
                let image_file_available = this_form.find("[name='image']").length;
                let checkbox_available = this_form.find("[type='checkbox']").length;
                if (form_type === 'pos_print'){
                    other.form_name = this_form;
                    let printer_type = $(".printer-type-selector").val();
                    let printer_value = this_form.find("[name='printer_value']").val();
                    let paper_size = this_form.find("[name='paper_size']").val();
                    let obj = {
                        printer_type:printer_type,
                        printer_value:printer_value,
                        paper_size:paper_size
                    };

                    let value = JSON.stringify(obj);
                    let data = {
                        type: form_type,
                        value: value,
                    };
                    other.data = data;
                    current_data = obj;
                }
                else if (form_type === 'offline'){
                    other.form_name = this_form;
                    let active = 0;
                    let status = this_form.find("[name='active']").prop("checked");
                    if (status){
                        active = 1;
                    }
                    let customer_limit = this_form.find("[name='customer_limit']").val();
                    let invoice_limit = this_form.find("[name='invoice_limit']").val();
                    let obj = {
                        customer_limit:customer_limit,
                        invoice_limit:invoice_limit,
                        active:active
                    };
                    let value = JSON.stringify(obj);
                    let data = {
                        type: form_type,
                        value: value,
                    };
                    other.data = data;
                }



            }
            else{
                let value = this_form.find("[name='"+form_type+"']").val();
                other.form_name = this_form;
                let data = {
                    type: form_type,
                    value: value
                };
                other.data = data;
            }
            Models.request_sender($http,"update",function_name,function (data) {
                if (data.status){
                    Models.small_loading(target_elem,0,"Updated");
                    $rootScope.basic_info.user_settings[form_type] = current_data;

                }
                else{
                    Models.small_loading(target_elem, 0, "Failed");
                }
            },[],other);
        };
    });


}]);


/// tree
app.controller("tree",['$scope','$http','$routeParams','$rootScope','$location','$timeout',function ($scope,$http,$routeParams,$rootScope,$location,$timeout) {
    Models.get_basic_info($http,$rootScope,function () {
        $scope.tree_init = function(){
            $timeout(function(){
                Models.tree(".network",{
                    'class_name': 'network',
                    'exchange_option': $scope.exchange,
                    'drag_disabled': true,
                    init:function (tree) {
                        let this_tree = this;
                        $(".add_action").click(function (e) {
                            e.stopPropagation();
                            let parent_li = $(this).closest("li");
                            let template = $(".add-child-template").html();
                            let user_elem = parent_li.children(".tree-user");
                            user_elem.addClass("zindex");
                            user_elem.append(template);
                            let selectize = user_elem.children("form").find("select");
                            let user_info = parent_li.data();
                            let user_designation = user_info.designation;
                            let tree_id = user_info.tree_id;
                            let estimate_worker = Models.estimate_worker_type(user_designation,$rootScope);

                            Models.custom_selectize(selectize,{
                                onInitialize:function () {
                                    let that = this;
                                    let option = {
                                        exclude:tree_id
                                    };
                                    if (estimate_worker){
                                        Models.get_workers($http,estimate_worker,function (data) {
                                            // console.log(data);
                                            for (let user of data){
                                                let user_object = {
                                                    label:user.name,
                                                    value:user.user_id
                                                };
                                                that.addOption(user_object);
                                            }
                                        },option);
                                    }

                                }
                            });
                                // console.log(template)
                        });

                    }
                });


            });
        };
        let user_id = $routeParams.user_id;
        Models.user_tree(user_id,$http,function (data) {
            $scope.tree = data;
            $scope.tree_init();
            // console.log(data);
        });

        $("body").on("click",".tree-user form .close-button",function (e) {
            e.stopPropagation();
            let parent_form = $(this).closest("form");
            let user_div = $(this).closest(".tree-user");
            user_div.removeClass("zindex");
            parent_form.remove();
        });

        $("body").on("submit",".tree-user form",function (e) {
            e.stopPropagation();
            let form = $(this);
            let user_div = $(this).closest(".tree-user");
            let parent_li = $(this).closest("li");
            let user_data = parent_li.data();
            let tree_id = user_data.tree_id;
            let parent_id = user_data.user_id;
            let stalk = user_data.stalk;
            //// save this user as child
            let other = {
                form_name:form,
                data:{
                    "tree_id":tree_id,
                    "parent_id":parent_id
                }
            };
            Models.request_sender($http,"post","add_tree",function (data) {
                if (data.status){
                    let parent_index = Models.index_number($scope.tree,"user_id",parent_id);
                    if (parent_index !== -1){
                        $scope.tree[parent_index].tree_id= data.tree_id;
                        if (stalk === undefined){
                            $scope.tree[parent_index].stalk = [data.child];
                        }
                        else{
                            $scope.tree[parent_index].stalk.push(data.child);
                        }
                        $scope.tree_init();
                    }
                }
                // console.log(data);
            },[],other);
            user_div.removeClass("zindex");
            form.remove();
        });

    })

}]);

//add bank cash
app.controller("add_bank_cash",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        /// let's work here for add information
        $timeout(function () {
            Models.init_requirement();
            Models.custom_selectize(".bank-cash-selectize",{
                onInitialize:function () {
                    let that = this;
                    Models.get_bank_cash_types($http,$rootScope,function (data) {
                        for(let item of data){
                            let new_object = {
                                label: item.name,
                                value:item.label
                            };
                            that.addOption(new_object);
                        }
                    })
                }
            })
        });
        $scope.submit = function () {
            let other_data = {
                form_name:".add-bank-cash"
            };
            Models.request_sender($http,'post',"add_bank_cash",function (data) {
                // console.log(data);
                if (data.status){
                    let url = "/bank-cash/"+data.bank_id;
                    Models.add_action(data,$location,url);
                }

            },[],other_data)
        };
        $scope.initial_balance = 0;
        $scope.initial_description_switch = function () {
            let desc_element = $(".initial-description");
            let amount = Number($scope.initial_balance);
            if (amount){
                desc_element.removeClass("uk-hidden");
            }
            else{
                desc_element.addClass("uk-hidden");
            }
        }
    });

}]);

//edit vendor
app.controller("edit_bank_cash",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        let bank_id = $routeParams.bank_cash_id;
        Models.request_sender($http,"get","bank_cash_info",function (data) {
            $scope.bank_cash = data;

            /// let's work here for add information
            $timeout(function () {
                Models.init_requirement();
                Models.custom_selectize(".bank-cash-selectize",{
                    onInitialize:function () {
                        let that = this;
                        Models.get_bank_cash_types($http,$rootScope,function (data) {
                            for(let item of data){
                                let new_object = {
                                    label: item.name,
                                    value:item.label
                                };
                                that.addOption(new_object);
                            }
                            that.setValue($scope.bank_cash.type);
                        })
                    }
                })
            });
            $scope.submit = function () {
                let other_data = {
                    form_name:".edit-bank-cash",
                    data: {
                        bank_id:$scope.bank_cash.bank_id,
                        edit:true
                    }
                };
                Models.request_sender($http,'update',"edit_bank_cash",function (data) {
                    // console.log(data);
                    if (data.status){
                        let url = "/bank-cash/"+$scope.bank_cash.bank_id;
                        Models.add_action(data,$location,url);
                    }

                },[],other_data)
            };
            $scope.initial_balance = 0;
            $scope.initial_description_switch = function () {
                let desc_element = $(".initial-description");
                let amount = Number($scope.initial_balance);
                if (amount){
                    desc_element.removeClass("uk-hidden");
                }
                else{
                    desc_element.addClass("uk-hidden");
                }
            }

        },["'"+bank_id+"'"]);

    });

}]);



// Activities
app.controller("activities",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.get_type_of_activities($http,$rootScope,function (data) {
            let type_of_activities = data;
            //requirement for activities
            $scope.other = {};
            $scope.function_name = "activities";
            $scope.limit = 50;
            $scope.skip = 0;
            $scope.rows = [];
            $scope.total = 0;
            $scope.other.data = {};
            // initiate common function
            $scope.load_data = function(call_back=function () {}){
                Models.load_data_with_limit($http,$scope,$timeout,function (data) {
                    call_back(data);
                });
            };
            $scope.activities_maker = function(call_back){
                Models.load_data_with_limit_total_counter($http,$scope,function (data) {
                    let total = data.total;
                    $scope.total = total;
                    $scope.load_data(function (data) {
                        call_back(data);

                    })

                })
            };
            $scope.activities_maker(function (data) {
                $scope.activity_switch = 1;
            });
            Models.scroll_finish(window,function () {
                $scope.load_data();
            });
            $scope.search = function () {
                $scope.rows = [];
                $scope.skip = 0;
                $scope.activity_switch = 0;
                let start_date = $("[name='start_date']").val();
                let end_date = $("[name='end_date']").val();
                $scope.other.data.start_date = start_date;
                $scope.other.data.end_date = end_date;
                $scope.activities_maker(function () {
                    $scope.activity_switch = 1;
                });

            }

        });

    });
}]);

// Add branch
app.controller("add_branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Add new delivery center";
    $timeout(function () {
        Models.init_requirement();
        Models.dropify({
            messages: {
                'default': 'Upload banner (1650 x 290)',
            }
        });
        Models.dropify({
            messages: {
                'default': 'Upload',
                'replace': '',
                'remove':  'x',
                'error':   'Ooops'
            }
        },".profile-dropify");

        let tag_options = {
            class_name: ".country-tag-chooser",
            type: "country"
        };
        Models.tag_chooser($http,$scope,function () {

        },tag_options);
        Models.custom_selectize(".incharge-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();
                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function () {
                Models.selectize_height_reinitialized(this);
            }
        })
    });
    $scope.submit = function () {
        let other_data = {
            form_name:".add-branch",
        };
        Models.request_sender($http,'post',"add_branch",function (data) {
            if (data.status){
                let url = "/branch/"+data.member_id;
                Models.add_action(data,$location,url);
                Models.insert_branch_data_by_response_in_offline(data,$rootScope);
            }

        },[],other_data)
    };


}]);

// Add show room
app.controller("add_show_room",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Add new showroom";
    $timeout(function () {
        Models.init_requirement();
        Models.dropify({
            messages: {
                'default': 'Upload banner (1650 x 290)',
            }
        });
        Models.dropify({
            messages: {
                'default': 'Upload',
                'replace': '',
                'remove':  'x',
                'error':   'Ooops'
            }
        },".profile-dropify");

        let tag_options = {
            class_name: ".country-tag-chooser",
            type: "country"
        };
        Models.tag_chooser($http,$scope,function () {

        },tag_options);
        Models.custom_selectize(".sales-person-selectize",{
            plugins: {
                'remove_button': {
                    label: ''
                }
            },
            onInitialize:function () {
                let that = this;
                Models.request_sender($http,"get","estimate_show_room_admins",function (data) {
                    // console.log(data);
                    if (data.find_data !== undefined){
                        let items = data.find_data;

                        for (let item_info of items){
                            item_info.label = item_info.name;
                            item_info.value = item_info.user_id;
                            that.addOption(item_info);
                        }

                    }

                },["''"]);

            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_show_room_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;
                            for (let item_info of items){
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();
                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function () {
                Models.selectize_height_reinitialized(this);
            }
        })

    });
    $scope.submit = function () {
        let other_data = {
            form_name:".add-branch",
        };
        Models.request_sender($http,'post',"add_show_room",function (data) {
            if (data.status){
                let url = "/show-room/"+data.member_id;
                Models.add_action(data,$location,url);
            }

        },[],other_data)
    };


}]);

// branch
app.controller("branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Delivery center info";
    $scope.edit_page_name = "edit-branch";
    Models.get_basic_info($http,$rootScope,function () {
        let page_name = Models.page_name($location);
        if (page_name === "my-company"){
            $scope.page_title = "Company info";
            $scope.edit_page_name = "edit-my-company";
        }

        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","branch_info",function (data) {
            $scope.branch = data;
            // console.log(data);
        },["'"+member_id+"'",1]);
    })
}]);

// showroom
app.controller("show_room",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Showroom info";
    $scope.edit_page_name = "edit-show-room";
    Models.get_basic_info($http,$rootScope,function () {
        let page_name = Models.page_name($location);
        if (page_name === "my-company"){
            $scope.page_title = "Company info";
            $scope.edit_page_name = "edit-my-company";
        }

        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","show_room_info",function (data) {
            $scope.branch = data;
            $scope.sales_persons = "";
            let sales_persons = [];
            for(let item of data.sales_persons){
                sales_persons.push(item.name);
            }
            $scope.sales_persons = sales_persons.join(", ");
            // console.log(data);
        },["'"+member_id+"'",1]);
    })
}]);

// my comapny
app.controller("my_company",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.message = "Requesting for company information...";
    $scope.company_info = 0;
    if ($routeParams.member_id === undefined){
        Models.request_sender($http,"get","first_branch_info",function (branch_info) {
            if (branch_info.id !== undefined){
                $location.path("/my-company/"+branch_info.member_id);

            }
            else{
                $scope.message = "Company info not found";
            }
        })
    }
    else{
        $scope.company_info = 1;
    }

}]);

// branch edit
app.controller("edit_branch",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Edit delivery center";
    let latitude = 0;
    let longitude = 0;
    Models.get_basic_info($http,$rootScope,function () {
        let page_name = Models.page_name($location);
        if (page_name === "edit-my-company"){
            $scope.page_title = "Edit my company";
        }

        let branch_id = $routeParams.branch_id;
        let member_id = "";

        // Get profile information
        Models.request_sender($http,"get","branch_info",function (data) {
            // console.log(data);
            $scope.branch = data;
            $scope.name = data.name;
            $scope.member_id = data.member_id;
            member_id = data.member_id;
            $timeout(function () {
                Models.init_requirement();
                Models.dropify({
                    messages: {
                        'default': 'Upload banner (1650 x 290)',
                    }
                });
                Models.dropify({
                    messages: {
                        'default': 'Upload',
                        'replace': '',
                        'remove':  'x',
                        'error':   'Ooops'
                    }
                },".profile-dropify");
                let tag_options = {
                    class_name: ".country-tag-chooser",
                    type: "country",
                    default_value: $scope.branch.country
                };
                Models.tag_chooser($http,$scope,function () {

                },tag_options);

                Models.custom_selectize(".incharge-person-selectize",{
                    onInitialize:function () {
                        let that = this;
                        Models.get_save_admins($rootScope,function (data) {
                            let items = data;
                            for (let item_info of items){
                                item_info.label = item_info.name;
                                item_info.value = item_info.user_id;
                                that.addOption(item_info);
                            }
                            that.setValue($scope.branch.incharge_person);
                            if (!items.length){

                                Models.request_sender($http,"get","estimate_admins",function (data) {
                                    // console.log(data);
                                    if (data.find_data !== undefined){
                                        let items = data.find_data;

                                        for (let item_info of items){
                                            $rootScope.save_admins.push(item_info);
                                            item_info.label = item_info.name;
                                            item_info.value = item_info.user_id;
                                            that.addOption(item_info);
                                        }
                                        that.setValue($scope.branch.incharge_person);

                                    }

                                },["''"]);
                            }
                        });
                    },
                    onType:function (value) {
                        let that = this;
                        if (!that.currentResults.total){
                            Models.request_sender($http,"get","estimate_admins",function (data) {
                                // console.log(data);
                                if (data.find_data !== undefined){
                                    let items = data.find_data;

                                    for (let item_info of items){
                                        $rootScope.save_admins.push(item_info);
                                        item_info.label = item_info.name;
                                        item_info.value = item_info.item_id;
                                        that.addOption(item_info);
                                    }
                                    that.refreshOptions();
                                    that.setValue($scope.branch.incharge_person);


                                }

                            },["'"+value+"'"]);
                        }

                    },
                    render: {
                        option: function(data, escape) {
                            return  '<div class="option">' +
                                '' + escape(data.name) +
                                '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                                '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item">' +
                                '' + escape(data.name) +
                                '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                                '</div>';
                        }
                    },
                    onChange:function () {
                        Models.selectize_height_reinitialized(this);
                    }
                })

            });

        },["'"+branch_id+"'"]);

        $scope.submit = function () {
            let others = {
                form_name:".edit-branch",
                data: {
                    branch_id:branch_id,
                    member_id:$scope.member_id,
                    before_banner:$scope.branch.banner,
                    before_logo:$scope.branch.logo,
                    edit:1,
                }
            };

            Models.request_sender($http,"update","edit_branch",function (data) {
                if (data.status){
                    if (page_name === "edit-my-company"){
                        let url = "/my-company/"+data.member_id;
                        Models.add_action(data,$location,url);
                    }
                    else{
                        let url = "/branch/"+data.member_id;
                        Models.add_action(data,$location,url);
                    }
                    Models.insert_branch_data_by_response_in_offline(data,$rootScope);

                }
            },[],others);
        };
    });
}]);
// showroom edit
app.controller("edit_show_room",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Edit showroom";
    let latitude = 0;
    let longitude = 0;
    Models.get_basic_info($http,$rootScope,function () {
        let page_name = Models.page_name($location);
        if (page_name === "edit-my-company"){
            $scope.page_title = "Edit my company";
        }

        let branch_id = $routeParams.show_room_id;
        let member_id = "";

        // Get profile information
        Models.request_sender($http,"get","show_room_info",function (data) {
            // console.log(data);
            $scope.branch = data;
            $scope.name = data.name;
            $scope.member_id = data.member_id;
            member_id = data.member_id;
            $timeout(function () {
                Models.init_requirement();
                Models.dropify({
                    messages: {
                        'default': 'Upload banner (1650 x 290)',
                    }
                });
                Models.dropify({
                    messages: {
                        'default': 'Upload',
                        'replace': '',
                        'remove':  'x',
                        'error':   'Ooops'
                    }
                },".profile-dropify");
                let tag_options = {
                    class_name: ".country-tag-chooser",
                    type: "country",
                    default_value: $scope.branch.country
                };
                Models.tag_chooser($http,$scope,function () {

                },tag_options);

                Models.custom_selectize(".sales-person-selectize",{
                    plugins: {
                        'remove_button': {
                            label: ''
                        }
                    },
                    onInitialize:function () {
                        let that = this;
                        Models.request_sender($http,"get","estimate_show_room_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);

                        for(let user of $scope.branch.sales_persons){
                            user.label = user.name;
                            user.value = user.user_id;
                            that.addOption(user);
                            that.addItem(user.user_id);
                        }
                    },
                    onType:function (value) {
                        let that = this;
                        if (!that.currentResults.total){
                            Models.request_sender($http,"get","estimate_show_room_admins",function (data) {
                                // console.log(data);
                                if (data.find_data !== undefined){
                                    let items = data.find_data;

                                    for (let item_info of items){
                                        item_info.label = item_info.name;
                                        item_info.value = item_info.item_id;
                                        that.addOption(item_info);
                                    }
                                    that.refreshOptions();


                                }

                            },["'"+value+"'"]);
                        }

                    },
                    render: {
                        option: function(data, escape) {
                            return  '<div class="option">' +
                                '' + escape(data.name) +
                                '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                                '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item">' +
                                '' + escape(data.name) +
                                '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                                '</div>';
                        }
                    },
                    onChange:function () {
                        Models.selectize_height_reinitialized(this);
                    }
                })

            });

        },["'"+branch_id+"'"]);

        $scope.submit = function () {
            let others = {
                form_name:".edit-branch",
                data: {
                    show_room_id:branch_id,
                    member_id:$scope.member_id,
                    before_banner:$scope.branch.banner,
                    before_logo:$scope.branch.logo,
                    edit:1,
                }
            };

            Models.request_sender($http,"update","edit_show_room",function (data) {
                if (data.status){
                    if (page_name === "edit-my-company"){
                        let url = "/my-company/"+data.member_id;
                        Models.add_action(data,$location,url);
                    }
                    else{
                        let url = "/show-room/"+data.member_id;
                        Models.add_action(data,$location,url);
                    }
                }
            },[],others);
        };
    });
}]);

// branches list
app.controller("branches",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.query_data = {};
    $scope.collection_name = "branches";
    $scope.rows = [];
    Models.get_basic_info($http,$rootScope,function (data) {
        // console.log(Models.id_types);
        let sql = "";
        let sql_data = {};
        $scope.query_data.sql = sql;
        $scope.query_data.sql_data = sql_data;
        $scope.contact_list_init = function(){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                $timeout(function () {
                    Models.scroll_finish(".branches",function () {
                        $scope.$apply(function () {
                            $scope.contact_list_load(function () {
                            });
                        });
                    });

                });
            })
        };
        $scope.contact_list_load = function(call_back=function () {}){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                call_back(data);
            })
        };
        Models.total_counter($http,$scope,function (data) {
            // console.log(data);
            $scope.total = data.total;
            $scope.contact_list_init();
        });

        $timeout(function () {
            Models.init_requirement();
        });

        $scope.search_value = "";
        let joining = 0;
        $scope.search = function () {
            if ($scope.search_value.length >= 0){
                let search_sql = "";
                let search_sql_data = {};
                if (sql === ""){
                    if (!joining){
                        search_sql = "where branches.name like :name";
                    }
                    search_sql_data[":name"] = "%"+$scope.search_value+"%";
                }
                else{
                    if (!joining){
                        search_sql = " and branches.name like :name";
                    }
                    search_sql_data[":name"] = "%"+$scope.search_value+"%";
                }
                joining = 1;
                sql = sql+search_sql;
                Object.assign(sql_data,search_sql_data);
                $scope.query_data.sql = sql;
                $scope.query_data.sql_data = sql_data;
                $scope.rows = [];
                $scope.skip = 0;
                $scope.contact_list_load();
            }

        };
        $scope.delete = function (id) {
            Models.deleter($http,$rootScope,$scope.collection_name,id,function (data) {
                if (data.status){
                    let index = Models.index_number($scope.rows,"id",id);
                    if (index !==-1){
                        $scope.rows.splice(index, 1);
                    }
                }
                // console.log(data);
            })

        };
        $scope.activate = function (user_id,$event) {
            let target = $event.target;
            let user_elem = $(target).closest(".md-card");
            Models.request_sender($http,"other","activate_as_worker",function (data) {
                if (data.status){
                    let activate_worker = data.activate_worker;
                    $rootScope.basic_info.activate_worker = activate_worker;
                    Models.notify("Activated.");
                    $("body").click();
                    /// deactivate before user
                    $(".active-worker").removeClass("active-worker");
                    user_elem.addClass("active-worker");
                }
            },["'"+user_id+"'"]);
        };

        $scope.export = function () {
            let prefix = $("#contact_list_filter li.uk-active a").text();
            let options = {
                table_name:"controllers",
                data:{},
                sql:$scope.query_data.sql,
                sql_data:$scope.query_data.sql_data,
                data:{
                    prefix: prefix
                }
            };
            Models.export_data_from_data_table($http,options);
        }
    });


}]);
// showroom list
app.controller("show_rooms",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.query_data = {};
    $scope.collection_name = "show_rooms";
    $scope.rows = [];
    Models.get_basic_info($http,$rootScope,function (data) {
        // console.log(Models.id_types);
        let sql = "";
        let sql_data = {};
        $scope.query_data.sql = sql;
        $scope.query_data.sql_data = sql_data;
        $scope.contact_list_init = function(){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                $timeout(function () {
                    Models.scroll_finish(".branches",function () {
                        $scope.$apply(function () {
                            $scope.contact_list_load(function () {
                            });
                        });
                    });

                });
            })
        };
        $scope.contact_list_load = function(call_back=function () {}){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                call_back(data);
            })
        };
        Models.total_counter($http,$scope,function (data) {
            // console.log(data);
            $scope.total = data.total;
            $scope.contact_list_init();
        });

        $timeout(function () {
            Models.init_requirement();
        });

        $scope.search_value = "";
        let joining = 0;
        $scope.search = function () {
            if ($scope.search_value.length >= 0){
                let search_sql = "";
                let search_sql_data = {};
                if (sql === ""){
                    if (!joining){
                        search_sql = "where name like :name";
                    }
                    search_sql_data[":name"] = "%"+$scope.search_value+"%";
                }
                else{
                    if (!joining){
                        search_sql = " and name like :name";
                    }
                    search_sql_data[":name"] = "%"+$scope.search_value+"%";
                }
                joining = 1;
                sql = sql+search_sql;
                Object.assign(sql_data,search_sql_data);
                $scope.query_data.sql = sql;
                $scope.query_data.sql_data = sql_data;
                $scope.rows = [];
                $scope.skip = 0;
                $scope.contact_list_load();
            }

        };
        $scope.delete = function (id) {
            Models.deleter($http,$rootScope,$scope.collection_name,id,function (data) {
                if (data.status){
                    let index = Models.index_number($scope.rows,"id",id);
                    if (index !==-1){
                        $scope.rows.splice(index, 1);
                    }
                }
                // console.log(data);
            })

        };
        $scope.activate = function (user_id,$event) {
            let target = $event.target;
            let user_elem = $(target).closest(".md-card");
            Models.request_sender($http,"other","activate_as_worker",function (data) {
                if (data.status){
                    let activate_worker = data.activate_worker;
                    $rootScope.basic_info.activate_worker = activate_worker;
                    Models.notify("Activated.");
                    $("body").click();
                    /// deactivate before user
                    $(".active-worker").removeClass("active-worker");
                    user_elem.addClass("active-worker");
                }
            },["'"+user_id+"'"]);
        };

        $scope.export = function () {
            let prefix = $("#contact_list_filter li.uk-active a").text();
            let options = {
                table_name:"controllers",
                data:{},
                sql:$scope.query_data.sql,
                sql_data:$scope.query_data.sql_data,
                data:{
                    prefix: prefix
                }
            };
            Models.export_data_from_data_table($http,options);
        }
    });


}]);

// add transport
app.controller("add_transport",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $timeout(function () {
        Models.init_requirement();
        Models.dropify({});
    });
    $scope.submit = function () {
        let other_data = {
            form_name:".add-transport",
        };
        Models.request_sender($http,'post',"add_transport",function (data) {
            // console.log(data);
            if (data.status){
                let url = "/transport/"+data.member_id;
                Models.add_action(data,$location,url);
            }

        },[],other_data)
    };

}]);

// transport
app.controller("transport",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","transport_info",function (data) {
            $scope.transport = data;
            // console.log(data);
        },["'"+member_id+"'",1]);
    })
}]);

// transport
app.controller("edit_transport",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let transport_id = $routeParams.transport_id;
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","transport_info",function (data) {
            $scope.transport = data;
            $timeout(function () {
                Models.dropify({});
                Models.init_requirement();
            });
            // console.log(data);
        },["'"+transport_id+"'"]);

        $scope.submit = function () {
            let others = {
                form_name:".edit-transport",
                data: {
                    transport_id:transport_id,
                    member_id:$scope.transport.member_id,
                    before_image:$scope.transport.image,
                    edit:1,
                }
            };

            Models.request_sender($http,"update","edit_transport",function (data) {
                if (data.status){
                    let url = "/transport/"+data.member_id;
                    Models.add_action(data,$location,url);
                }
            },[],others);
        };
    })
}]);

/// import items
app.controller("import_items",['$scope','$http','$rootScope','service','$timeout',function ($scope,$http,$rootScope,service,$timeout) {

    ///upload new collection
    let  token = Models.csrftoken;
    let params = {
        request_type: "post",
        request_name: "import_items()",
    };
    Models.drug_drop_upload(params,function (response) {
        if (response.status){
            Models.notify("Import done");
        }
        else{
            Models.notify("Import failed");
        }
    },{allow : '*.(xlsx)',param:"file"});



}]);
/// import customers
app.controller("import_customers",['$scope','$http','$rootScope','service','$timeout',function ($scope,$http,$rootScope,service,$timeout) {

    ///upload new collection
    let  token = Models.csrftoken;
    let params = {
        request_type: "post",
        request_name: "import_customers()",
    };
    Models.drug_drop_upload(params,function (response) {
        if (response.status){
            Models.notify("Import done");
        }
        else{
            Models.notify("Import failed");
        }
    },{allow : '*.(xlsx)',param:"file"});



}]);

// add transport
app.controller("add_special_item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $timeout(function () {
        Models.init_requirement();
        altair_forms.dynamic_fields_2(function () {
            Models.special_item_specification_manager($scope,$http,$rootScope);
        });

        Models.special_item_specification_manager($scope,$http,$rootScope);
        Models.tags_maker(".units-selectize",{
            plugins: {
                'remove_button': {
                    label: ''
                }
            },
        });
    });
    $scope.submit = function () {
        let other_data = {
            form_name:".add-special-item",
        };
        Models.request_sender($http,'post',"add_special_item",function (data) {
            if (data.status){
                let url = "/special-item/"+data.member_id;
                Models.add_action(data,$location,url);

            }

        },[],other_data)
    };

}]);
// special item
app.controller("special_item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","special_item_info",function (data) {
            $scope.item = data;
            // console.log(data);
        },["'"+member_id+"'",1]);
    })
}]);
// edit special item
app.controller("edit_special_item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let special_item_id = $routeParams.special_item_id;
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","special_item_info",function (data) {
            $scope.item = data;
            $timeout(function () {
                Models.init_requirement();
                altair_forms.dynamic_fields_2(function () {
                    Models.special_item_specification_manager($scope,$http,$rootScope);
                });
                if (data.specifications.length) {
                    let i = 0;
                    // console.log(data.specifications);
                    $("select.item-selectize").each(function () {
                        let element = this;
                        let specification = data.specifications[i];
                        specification.label = specification.item_name;
                        specification.value = specification.item_id;

                        let manager_option = {
                            options: [specification],
                            default_value:specification.item_id,
                            element:element
                        }
                        // console.log(manager_option);
                        Models.special_item_specification_manager($scope,$http,$rootScope,manager_option);
                        i++;
                    });
                }
                else{
                    Models.special_item_specification_manager($scope,$http,$rootScope);
                }
                Models.tags_maker(".units-selectize",{
                    plugins: {
                        'remove_button': {
                            label: ''
                        }
                    },
                });


            });
            // console.log(data);
        },["'"+special_item_id+"'"]);

        $scope.submit = function () {
            let others = {
                form_name:".edit-special-item",
                data: {
                    special_item_id:special_item_id,
                    member_id:$scope.item.member_id,
                    edit:1,
                }
            };

            Models.request_sender($http,"update","edit_special_item",function (data) {
                if (data.status){
                    let url = "/special-item/"+data.member_id;
                    Models.add_action(data,$location,url);
                }
                // console.log(data);
            },[],others);
        };
    })
}]);

// edit dynamic report template
app.controller("add_dynamic_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.dynamic_report_manager($http,$rootScope,$timeout);
    $timeout(function () {
        Models.init_requirement();
    });
    $scope.submit = function () {
        let other_data = {
            form_name:".add-dynamic-report",
        };
        Models.request_sender($http,'post',"add_dynamic_report",function (data) {
            // console.log(data);
            // if (data.status){
            //     let url = "/dynamic-report/"+data.report_id;
            //     Models.add_action(data,$location,url);
            // }

        },[],other_data)
    };

}]);



// add dynamic report
app.controller("edit_dynamic_report_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let report_id = $routeParams.report_id;
    Models.request_sender($http,"get","dynamic_report_template_info",function (data) {
        let template_data = data.template;
        $scope.template = data;
        Models.dynamic_report_manager($http,$rootScope,$timeout,template_data);
    },["'"+report_id+"'"]);

    $scope.submit = function () {
        let other_data = {
            form_name:".edit-dynamic-report-template",
            data:{
                report_id:$scope.template.id,
                edit:true
            }
        };
        Models.request_sender($http,'update',"edit_dynamic_report",function (data) {
            // console.log(data);
            // if (data.status){
            //     let url = "/dynamic-report/"+data.report_id;
            //     Models.add_action(data,$location,url);
            // }

        },[],other_data)
    };

}]);

// report generate
app.controller("report_generate",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $timeout(function () {
        Models.init_requirement();
        Models.custom_selectize(".report-template",{
            onInitialize:function () {
                let instance = this;
                // dynamic report templates
                Models.get_dynamic_report_templates($http,$rootScope,function (data) {

                    for (let item of data){
                        item.label = item.name;
                        item.value = item.id;
                        item.report_type = "dynamic";
                        item.date_rage_switch = 1;
                        item.source_switch = 1;
                        item.branch_switch = 1;
                        instance.addOption(item);
                    }
                });
                // manual report templates
                Models.get_report_templates($http,$rootScope,function (data) {

                    for (let item of data){
                        item.label = item.name;
                        instance.addOption(item);
                    }
                });
                /// source selectize
                Models.custom_selectize(".source-selectize",{

                });
                // branch selectize
                Models.custom_selectize(".branch-selectize",{
                    onInitialize:function () {
                        let that = this;
                        Models.get_branches($http,$rootScope,function (data) {
                            for (let branch of data){
                                that.addOption({
                                    label: branch.name,
                                    value:branch.branch_id
                                });
                            }
                            let logged_branch_id = Models.logged_branch_id($rootScope);
                            that.setValue(logged_branch_id);
                        })
                    }
                });
            },
            onChange:function (value) {
                let report_type = "";
                $(".date-range").addClass("uk-hidden");
                $(".source").addClass("uk-hidden");
                $(".branch").addClass("uk-hidden");
                let source_instance = $(".source-selectize").get(0).selectize;
                source_instance.clearOptions();
                if (value !== ""){
                    let options = Models.get_list_from_selectize(this);
                    let filter = Models.filter_in_array(options,{value:value});
                    if (filter){
                        if (filter.date_rage_switch){
                            $(".date-range").removeClass("uk-hidden");
                        }
                        if (filter.source_switch){
                            $(".source").removeClass("uk-hidden");
                        }
                        if (filter.branch_switch){
                            $(".branch").removeClass("uk-hidden");
                        }
                        report_type = filter.report_type;

                        /// initialize source options
                        // source_instance.updatePlaceholder(filter.source_tooltip);
                        // source_instance.refreshOptions();
                        // source_instance.refreshItems();
                        if (report_type === "sale" || report_type == "bill"){
                            let user_type = "customer";
                            if (report_type === "bill"){
                                user_type = "vendor";
                            }
                            Models.get_document_save_users($rootScope,function (data) {
                                let users = data;
                                /// filter by user type
                                users = Models.filter_in_array(users,{user_type:user_type},true);

                                for (let user_info of users){
                                    user_info.label = user_info.name;
                                    user_info.value = user_info.user_id;
                                    source_instance.addOption(user_info);
                                }
                            });

                        }

                        source_instance.on("type",function (value) {
                            let that = this;
                            if (report_type === "sale" || report_type === "bill")
                            if (!that.currentResults.total){
                                let user_type = "customer";
                                if (report_type === "bill"){
                                    user_type = "vendor";
                                }
                                Models.request_sender($http,"get","estimate_customer_vendors",function (data) {
                                    // console.log(data);
                                    if (data.find_data !== undefined){
                                        for (let user_info of data.find_data){
                                            $rootScope.document_save_users.push(user_info);
                                            user_info.label = user_info.name;
                                            user_info.value = user_info.user_id;
                                            that.addOption(user_info);
                                        }
                                        that.refreshOptions();
                                    }

                                },["'"+user_type+"'","'"+value+"'"]);
                            }
                        });
                    }
                    else{
                        Models.notify("Option not found");
                    }

                }

                $(".report-type").val(report_type);
            }
        });
    });
    $scope.submit = function () {
        let other_data = {
            form_name:".report-generate",
        };
        Models.request_sender($http,'post',"report_generate",function (data) {
            // console.log(data);
            if (data.status){
                let url = "/report/"+data.report_id;
                Models.add_action(data,$location,url);
            }

        },[],other_data)
    };

}]);

// profit and loss report
app.controller("profit_and_loss_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let report_type = $routeParams.transactions_type;
    let start_date = $routeParams.start_date;
    let end_date = $routeParams.end_date;
    let branch_id = $routeParams.branch_id;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(call_back = function () {},default_data = {}){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            let required_data = {};
            Object.assign(required_data,default_data);
            other.data = required_data;
            Models.request_sender($http,"get","profit_and_loss_report_data",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.equation = response.equation;
                    $scope.details = response.details;
                    $scope.date_range_string = response.date_range_string;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_type = response.report_type;
                    $scope.branch_id = response.branch_id;
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let report_view_type = $(".report-view-type button.uk-active").attr("data-type");
                    $("."+report_view_type).removeClass("uk-hidden");
                });
                call_back();
            },[],other);
        };
        Models.init_requirement();
        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
            }
        });

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
            }
        });


        Models.date_shortcut_of_report(function () {
            let required_data = {};
            let report_type_selectize = $(".report-type-selectize").get(0).selectize;
            let date_shortcut_selectize = $(".date-shortcut-selectize").get(0).selectize;
            let branch_selectize = $(".report-branch-selectize").get(0).selectize;
            let date_shortcut_options = Models.get_list_from_selectize(date_shortcut_selectize);

            if (report_type !== undefined){
                report_type_selectize.setValue(report_type);
                required_data.report_type = report_type;
            }
            if (start_date !== undefined){
                $("[name='start_date']").val(start_date);
                required_data.start_date = start_date;
            }
            if (end_date !== undefined){
                $("[name='end_date']").val(end_date);
                required_data.end_date = end_date;
            }
            let shortcut_option = Models.filter_in_array(date_shortcut_options,{
                start_date:start_date,
                end_date:end_date,
            });
            if (shortcut_option){
                date_shortcut_selectize.setValue(shortcut_option.value,"silent");
            }
            else if(start_date !== undefined || end_date !== undefined){
                date_shortcut_selectize.setValue("Custom","silent");
            }

            if (branch_id !== undefined){
                branch_selectize.setValue(branch_id);
                required_data.branch_id = branch_id;
            }


            $scope.update_report(function () {

            },required_data);
        },"This month");


        $("#page_content").on("click",".report-view-type button",function () {
            let report_view_type = $(this).attr("data-type");
            $(".summary,.details").addClass("uk-hidden");
            $("."+report_view_type).removeClass("uk-hidden");

        });

    });
}]);
//balance sheet report
app.controller("balance_sheet_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","balance_sheet_report_data",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.summery = response.summery;
                    $scope.details = response.details;
                    $scope.equation = response.equation;
                    $scope.date_range_string = response.date_range_string;


                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let summery_template = $(".summery-view-template").html();
                    if (summery_template !== undefined){
                        let summery_output = Models.compiler(summery_template,{
                            summery:$scope.summery,
                            currency:$rootScope.currency
                        });
                        $(".summary table tbody").html(summery_output);
                    }
                    
                    let details_template = $(".details-view-template").html();
                    if (details_template !== undefined){
                        let details_output = Models.compiler(details_template,{
                            details:$scope.summery,
                            currency:$rootScope.currency,
                            start_date:response.start_date,
                            end_date:response.end_date,
                            branch_id:response.branch_id,
                            report_type:response.report_type,
                        });
                        $(".details table tbody").html(details_output);
                    }


                    let report_view_type = $(".report-view-type button.uk-active").attr("data-type");
                    $("."+report_view_type).removeClass("uk-hidden");
                });
            },[],other);
        };
        Models.init_requirement();
        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
            }
        });

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        },"This month");


        $("#page_content").on("click",".report-view-type button",function () {
            let report_view_type = $(this).attr("data-type");
            $(".summary,.details").addClass("uk-hidden");
            $("."+report_view_type).removeClass("uk-hidden");

        });

    });
}]);
//cash flow report
app.controller("cash_flow_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","cash_flow_report_data",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.summery = response.summery;
                    $scope.details = response.details;
                    $scope.equation = response.equation;
                    $scope.date_range_string = response.date_range_string;


                }
                $scope.report_switch = 1;
                $timeout(function () {
                    /// cash inflow outflow template output
                    let summery_template = $(".summery-view-template.in-out-flow").html();
                    if (summery_template !== undefined){
                        let summery_output = Models.compiler(summery_template,{
                            summery:$scope.summery,
                            currency:$rootScope.currency,
                            start_date:response.start_date,
                            end_date:response.end_date,
                        });
                        $(".summary.in-out-flow table tbody").html(summery_output);
                    }

                    let details_template = $(".details-view-template.in-out-flow").html();
                    if (details_template !== undefined){
                        let details_output = Models.compiler(details_template,{
                            details:$scope.summery,
                            currency:$rootScope.currency,
                            start_date:response.start_date,
                            end_date:response.end_date,
                            branch_id:response.branch_id,
                            report_type:response.report_type,
                        });
                        $(".details.in-out-flow table tbody").html(details_output);
                    }
                    /// overview template output
                    let overview_summery_template = $(".summery-view-template.overview").html();
                    if (overview_summery_template !== undefined){
                        let overview_summery_output = Models.compiler(overview_summery_template,{
                            equation:$scope.equation,
                            currency:$rootScope.currency,
                            start_date:response.start_date,
                            end_date:response.end_date,
                        });
                        $(".summary.overview table tbody").html(overview_summery_output);
                    }

                    let overview_details_template = $(".details-view-template.overview").html();
                    if (overview_details_template !== undefined){
                        let overview_details_output = Models.compiler(overview_details_template,{
                            equation:$scope.equation,
                            currency:$rootScope.currency,
                            start_date:response.start_date,
                            end_date:response.end_date,
                            branch_id:response.branch_id,
                            report_type:response.report_type,
                        });
                        $(".details.overview table tbody").html(overview_details_output);
                    }



                    let report_view_type = $(".report-view-type button.uk-active").attr("data-type");
                    $("."+report_view_type).removeClass("uk-hidden");
                });
            },[],other);
        };
        Models.init_requirement();
        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
            }
        });

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        },"This month");


        $("#page_content").on("click",".report-view-type button",function () {
            let report_view_type = $(this).attr("data-type");
            $(".summary,.details").addClass("uk-hidden");
            $("."+report_view_type).removeClass("uk-hidden");

        });

    });
}]);

//trial balance report
app.controller("trial_balance_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","trial_balance_report_data",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.date_range_string = response.date_range_string;
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let details_template = $(".details-view-template").html();

                    if (details_template !== undefined){
                        let details_output = Models.compiler(details_template,{
                            details:response.details,
                            currency:$rootScope.currency,
                            start_date:response.start_date,
                            end_date:response.end_date,
                            branch_id:response.branch_id,
                            report_type:response.report_type,
                            total_credit:response.total_credit,
                            total_debit:response.total_debit,
                        });
                        $(".details table tbody").html(details_output);

                    }
                });
            },[],other);
        };
        Models.init_requirement();
        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
            }
        });

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        },"This month");


        $("#page_content").on("click",".report-view-type button",function () {
            let report_view_type = $(this).attr("data-type");
            $(".summary,.details").addClass("uk-hidden");
            $("."+report_view_type).removeClass("uk-hidden");

        });

    });
}]);
//sales taxes report
app.controller("sales_taxes_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","sales_taxes_report_data",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.date_range_string = response.date_range_string;
                    $scope.start_date_string = response.start_date_string;
                    $scope.end_date_string = response.end_date_string;
                    $scope.sales_and_purchases = response.sales_and_purchases;
                    $scope.payments_and_balances = response.payments_and_balances;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_type = response.report_type;
                    $scope.branch_id = response.branch_id;
                }
                $scope.report_switch = 1;
                $timeout(function () {

                });
            },[],other);
        };
        Models.init_requirement();
        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
            }
        });

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        },"This month");


        $("#page_content").on("click",".report-view-type button",function () {
            let report_view_type = $(this).attr("data-type");
            $(".summary,.details").addClass("uk-hidden");
            $("."+report_view_type).removeClass("uk-hidden");

        });

    });
}]);
//account balances report
app.controller("account_balances_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","account_balances_report_data",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.date_range_string = response.date_range_string;
                    // $scope.rows = response.rows;
                    // $scope.equation = response.equation;
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let details_template = $(".details-view-template").html();
                    if (details_template !== undefined){
                        let details_output = Models.compiler(details_template,{
                            rows:response.rows,
                            currency:$rootScope.currency,
                            start_date:response.start_date,
                            end_date:response.end_date,
                            branch_id:response.branch_id,
                            report_type:response.report_type,
                            total_credit:response.equation.total_credit,
                            total_debit:response.equation.total_debit,
                        });
                        $(".details table tbody").html(details_output);

                    }
                });
            },[],other);
        };
        Models.init_requirement();
        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
            }
        });

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        },"This month");


        $("#page_content").on("click",".report-view-type button",function () {
            let report_view_type = $(this).attr("data-type");
            $(".summary,.details").addClass("uk-hidden");
            $("."+report_view_type).removeClass("uk-hidden");

        });

    });
}]);

// transactions report
app.controller("transactions_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let report_type = $routeParams.transactions_type;
    let user_id = $routeParams.user_id;
    let start_date = $routeParams.start_date;
    let end_date = $routeParams.end_date;
    let account_id = $routeParams.account_id;
    let branch_id = $routeParams.branch_id;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(call_back = function () {},default_data = {}){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            let required_data = {};
            Object.assign(required_data,default_data);
            other.data = required_data;
            Models.request_sender($http,"get","transactions_report",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.report_data = response.report_data;
                    let template = $(".report-template").html();
                    if (template !== undefined){
                        let data = {
                            currency:$rootScope.currency,
                            items:response.report_data
                        };
                        let output = Models.compiler(template,data);
                        $(".report-view-table tbody").html(output);
                    }
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let report_view_type = $(".report-view-type button.uk-active").attr("data-type");
                    $("."+report_view_type).removeClass("uk-hidden");
                });
                call_back();
            },[],other);
        };
        Models.init_requirement();

        Models.custom_selectize(".accounts-type-selectize",{
            optgroupField:"grand_parent_name",
            searchField:["label","grand_parent_name"],
            options:[
                {
                    label:"All accounts",
                    value:"all",
                    grand_parent_name:"All accounts"
                }
            ],
            onInitialize:function () {
                let that = this;
                Models.request_sender($http,"get","accounts_types_data",function (response) {
                    if (response.find_data !== undefined){
                        let groups = ["All accounts"];
                        for (let item_info of response.find_data){
                            let new_option = {
                                label:item_info.name,
                                value:item_info.id,
                                grand_parent_name:item_info.grand_parent_name,

                            };
                            that.addOption(new_option);
                            groups.push(item_info.grand_parent_name);

                        }
                        groups = Models.unique_array(groups);
                        for (let group_name of groups){
                            that.addOptionGroup(group_name,{
                                value:group_name,
                                label:group_name,
                            });
                        }
                        that.setValue("all");
                        if (account_id !== undefined){
                            that.setValue(account_id);
                        }
                    }
                },[false]);
            }
        });

        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
                if (report_type !== undefined){
                    this.setValue(report_type);
                }
            }
        });
        Models.custom_selectize(".user-selectize",{
            optgroupField:"user_type",
            optgroups: [
                {
                    label:"Customer",
                    value:"Customer",
                },
                {
                    label:"Vendor",
                    value:"Vendor",
                },
                {
                    label:"All contacts",
                    value:"all",
                },


            ],
            searchField:["label","member_id","name","mobile","company_name"],
            onInitialize:function () {
                let that = this;
                that.addOption({
                    label:"All contacts",
                    value:"all"
                });
                that.setValue("all");
                Models.request_sender($http,"get","user_search",function (data) {
                    // console.log(data);
                    if (data.find_data !== undefined){
                        for (let user_info of data.find_data){
                            user_info.label = user_info.name;
                            user_info.value = user_info.user_id;
                            that.addOption(user_info);
                        }
                    }
                    if (user_id !== undefined){
                        that.setValue(user_id);
                    }

                },["''"]);

            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","user_search",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            for (let user_info of data.find_data){
                                user_info.label = user_info.name;
                                user_info.value = user_info.user_id;
                                that.addOption(user_info);
                            }
                            that.refreshOptions();
                        }

                    },["'"+value+"'"]);
                }

            },
        });
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                    if (branch_id !== undefined){
                        instance.setValue(branch_id);
                    }
                });

            }
        });


        Models.date_shortcut_of_report(function () {
            let required_data = {};
            let user_selectize = $(".user-selectize").get(0).selectize;
            let report_type_selectize = $(".report-type-selectize").get(0).selectize;
            let date_shortcut_selectize = $(".date-shortcut-selectize").get(0).selectize;
            let accounts_type_selectize = $(".accounts-type-selectize").get(0).selectize;
            let branch_selectize = $(".report-branch-selectize").get(0).selectize;
            let date_shortcut_options = Models.get_list_from_selectize(date_shortcut_selectize);
            if (user_id !== undefined){
                user_selectize.setValue(user_id);
                required_data.user_id = user_id;
            }
            if (report_type !== undefined){
                report_type_selectize.setValue(report_type);
                required_data.report_type = report_type;
            }
            if (start_date !== undefined){
                $("[name='start_date']").val(start_date);
                required_data.start_date = start_date;
            }
            if (end_date !== undefined){
                $("[name='end_date']").val(end_date);
                required_data.end_date = end_date;
            }
            let shortcut_option = Models.filter_in_array(date_shortcut_options,{
                start_date:start_date,
                end_date:end_date,
            });
            if (shortcut_option){
                date_shortcut_selectize.setValue(shortcut_option.value,"silent");
            }
            else if(start_date !== undefined || end_date !== undefined){
                date_shortcut_selectize.setValue("Custom","silent");
            }
            if (account_id !== undefined){
                accounts_type_selectize.setValue(account_id);
                required_data.accounts_type = account_id;
            }
            if (branch_id !== undefined){
                branch_selectize.setValue(branch_id);
                required_data.branch_id = branch_id;
            }


            $scope.update_report(function () {

            },required_data);
        });

    });
}]);

// stock report
app.controller("stock_transactions_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let report_type = $routeParams.transactions_type;
    let user_id = $routeParams.user_id;
    let start_date = $routeParams.start_date;
    let end_date = $routeParams.end_date;
    let account_id = $routeParams.account_id;
    let branch_id = $routeParams.branch_id;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(call_back = function () {},default_data = {}){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            let required_data = {};
            Object.assign(required_data,default_data);
            other.data = required_data;
            Models.request_sender($http,"get","transactions_report",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.report_data = response.report_data;
                    let template = $(".report-template").html();
                    if (template !== undefined){
                        let data = {
                            currency:$rootScope.currency,
                            items:response.report_data
                        };
                        let output = Models.compiler(template,data);
                        $(".report-view-table tbody").html(output);
                    }
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let report_view_type = $(".report-view-type button.uk-active").attr("data-type");
                    $("."+report_view_type).removeClass("uk-hidden");
                });
                call_back();
            },["'stock'"],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","transactions_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },["'stock'",true],other);

        };
        Models.init_requirement();

        Models.item_selectize($http,$rootScope,function (instance) {
            let options = Models.get_list_from_selectize(instance);
            if (options.length){
                instance.setValue(options[0].item_id);
                Models.date_shortcut_of_report(function () {
                    let required_data = {};
                    let user_selectize = $(".user-selectize").get(0).selectize;
                    let report_type_selectize = $(".report-type-selectize").get(0).selectize;
                    let date_shortcut_selectize = $(".date-shortcut-selectize").get(0).selectize;
                    let accounts_type_selectize = $(".accounts-type-selectize").get(0).selectize;
                    let branch_selectize = $(".report-branch-selectize").get(0).selectize;
                    let date_shortcut_options = Models.get_list_from_selectize(date_shortcut_selectize);
                    if (user_id !== undefined){
                        user_selectize.setValue(user_id);
                        required_data.user_id = user_id;
                    }
                    if (report_type !== undefined){
                        report_type_selectize.setValue(report_type);
                        required_data.report_type = report_type;
                    }
                    if (start_date !== undefined){
                        $("[name='start_date']").val(start_date);
                        required_data.start_date = start_date;
                    }
                    if (end_date !== undefined){
                        $("[name='end_date']").val(end_date);
                        required_data.end_date = end_date;
                    }
                    let shortcut_option = Models.filter_in_array(date_shortcut_options,{
                        start_date:start_date,
                        end_date:end_date,
                    });
                    if (shortcut_option){
                        date_shortcut_selectize.setValue(shortcut_option.value,"silent");
                    }
                    else if(start_date !== undefined || end_date !== undefined){
                        date_shortcut_selectize.setValue("Custom","silent");
                    }
                    if (account_id !== undefined){
                        accounts_type_selectize.setValue(account_id);
                        required_data.accounts_type = account_id;
                    }
                    if (branch_id !== undefined){
                        branch_selectize.setValue(branch_id);
                        required_data.branch_id = branch_id;
                    }
                    Models.init_requirement();

                    $scope.update_report(function () {

                    },required_data);
                });
            }


        });
        Models.custom_selectize(".accounts-type-selectize",{
            optgroupField:"grand_parent_name",
            searchField:["label","grand_parent_name"],
            options:[
                {
                    label:"All accounts",
                    value:"all",
                    grand_parent_name:"All accounts"
                }
            ],
            onInitialize:function () {
                let that = this;
                Models.request_sender($http,"get","accounts_types_data",function (response) {
                    if (response.find_data !== undefined){
                        let groups = ["All accounts"];
                        for (let item_info of response.find_data){
                            let new_option = {
                                label:item_info.name,
                                value:item_info.id,
                                grand_parent_name:item_info.grand_parent_name,

                            };
                            that.addOption(new_option);
                            groups.push(item_info.grand_parent_name);

                        }
                        groups = Models.unique_array(groups);
                        for (let group_name of groups){
                            that.addOptionGroup(group_name,{
                                value:group_name,
                                label:group_name,
                            });
                        }
                        that.setValue("all");
                        if (account_id !== undefined){
                            that.setValue(account_id);
                        }
                    }
                },[false]);
            }
        });

        Models.custom_selectize(".report-type-selectize",{
            options:[
                {
                    label:"Accural (Paid and unpaid)",
                    value:"accural_paid_unpaid"
                },
                {
                    label:"Cash and cash equivalents",
                    value:"cash_equivalent"
                },
                {
                    label:"Cash only",
                    value:"cash_only"
                },


            ],
            onInitialize:function () {
                this.setValue("accural_paid_unpaid");
                if (report_type !== undefined){
                    this.setValue(report_type);
                }
            }
        });
        Models.custom_selectize(".user-selectize",{
            optgroupField:"user_type",
            optgroups: [
                {
                    label:"Customer",
                    value:"Customer",
                },
                {
                    label:"Vendor",
                    value:"Vendor",
                },
                {
                    label:"All contacts",
                    value:"all",
                },


            ],
            searchField:["label","member_id","name","mobile","company_name"],
            onInitialize:function () {
                let that = this;
                that.addOption({
                    label:"All contacts",
                    value:"all"
                });
                that.setValue("all");
                Models.request_sender($http,"get","user_search",function (data) {
                    // console.log(data);
                    if (data.find_data !== undefined){
                        for (let user_info of data.find_data){
                            user_info.label = user_info.name;
                            user_info.value = user_info.user_id;
                            that.addOption(user_info);
                        }
                    }
                    if (user_id !== undefined){
                        that.setValue(user_id);
                    }

                },["''"]);

            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","user_search",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            for (let user_info of data.find_data){
                                user_info.label = user_info.name;
                                user_info.value = user_info.user_id;
                                that.addOption(user_info);
                            }
                            that.refreshOptions();
                        }

                    },["'"+value+"'"]);
                }

            },
        });
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                    if (branch_id !== undefined){
                        instance.setValue(branch_id);
                    }
                });

            }
        });




    });
}]);

// income by customer report
app.controller("income_expense_by_user_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    let report_type = "income";
    $scope.page_title = "Income by customer";
    if (page_name === "expense-by-vendor-report"){
        report_type = "expense";
        $scope.page_title = "Expense by vendor";
    }
    $scope.type = report_type;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","income_expense_by_user_report",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.rows = response.rows;
                    $scope.grand_total_income = response.grand_total_income;
                    $scope.grand_total_paid_income = response.grand_total_paid_income;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                }
                $scope.report_switch = 1;
            },["'"+report_type+"'"],other);
        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All branch",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

    });
}]);


// sale report
app.controller("sale_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Sale report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","sale_report",function (response) {
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.change_in_data = response.change_in_data;
                    $scope.change_out_data = response.change_out_data;
                    $scope.total = response.total;
                    $scope.return_total = response.return_total;
                    $scope.change_in_total = response.change_in_total;
                    $scope.change_out_total = response.change_out_total;
                    $scope.invoice_total = response.invoice_total;
                    $scope.cancel_total = response.cancel_total;
                    $scope.bonus_total = response.bonus_total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);

        };

        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","sale_report",function (response) {
                if (response.status){
                    Models.file_downloader($http,response,function () {
                        
                    })
                } 
            },[true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        let options = {
            type:"customer_vendor_area",
            editable:false
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);
        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);
        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                if (customer_finder.instance){
                    customer_finder.instance.clearOptions();
                    if(value !== ""){
                        customer_finder.key_name = "customer_sales_person_"+value;
                        customer_finder.initial_load = true;
                        customer_finder.sales_person = value;
                        customer_finder.key_assign(customer_finder.key_name);
                        customer_finder.instance.trigger("initialize");

                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);
// sale delete report
app.controller("sale_delete_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Sale delete report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","sale_report",function (response) {
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.change_in_data = response.change_in_data;
                    $scope.change_out_data = response.change_out_data;
                    $scope.total = response.total;
                    $scope.return_total = response.return_total;
                    $scope.change_in_total = response.change_in_total;
                    $scope.change_out_total = response.change_out_total;
                    $scope.invoice_total = response.invoice_total;
                    $scope.cancel_total = response.cancel_total;
                    $scope.bonus_total = response.bonus_total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[false,true],other);

        };

        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","sale_report",function (response) {
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true,true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        let options = {
            type:"customer_vendor_area",
            editable:false
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);
        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);

        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                if (customer_finder.instance){
                    customer_finder.instance.clearOptions();
                    if(value !== ""){
                        customer_finder.key_name = "customer_sales_person_"+value;
                        customer_finder.initial_load = true;
                        customer_finder.sales_person = value;
                        customer_finder.key_assign(customer_finder.key_name);
                        customer_finder.instance.trigger("initialize");

                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.report_content_copier();
    });
}]);

// customer report
app.controller("customer_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Customer report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","customer_report",function (response) {
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);

        };

        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","customer_report",function (response) {
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();

        let options = {
            type:"customer_vendor_area",
            editable:false
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);

        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                                $scope.update_report();

                            }

                        },["''"]);
                    }
                    else{
                        $scope.update_report();
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                let user_selector = $(".user-selector");
                if (user_selector.length && user_selector.get(0) !== undefined){
                    if(value !== ""){
                        let user_selectize = user_selector.get(0).selectize;
                        user_selectize.clearOptions();
                        user_selectize.trigger("initialize");
                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });
        Models.report_content_copier();



    });
}]);
// vendor report
app.controller("vendor_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Vendor report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","vendor_report",function (response) {
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);

        };

        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","vendor_report",function (response) {
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();

        let options = {
            type:"ware_house_type",
            editable:false
        };
        Models.tag_chooser($http,$scope,function (element) {
            $scope.update_report();
        },options);


        Models.report_content_copier();



    });
}]);

// sale return report
app.controller("sale_return_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Sale return report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","sale_return_report",function (response) {
                // console.log(response);

                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","sale_return_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);
        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                if (customer_finder.instance){
                    customer_finder.instance.clearOptions();
                    if(value !== ""){
                        customer_finder.key_name = "customer_sales_person_"+value;
                        customer_finder.initial_load = true;
                        customer_finder.sales_person = value;
                        customer_finder.key_assign(customer_finder.key_name);
                        customer_finder.instance.trigger("initialize");

                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        let options = {
            type:"customer_vendor_area",
            editable:false
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);
        Models.report_content_copier();



    });
}]);

// delete report
app.controller("delete_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Delete report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","delete_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {
                        if (response.status){
                            $scope.$apply(function () {
                                // $scope.rows = response.rows;
                                $scope.start_date = response.start_date;
                                $scope.end_date = response.end_date;
                                $scope.report_info = response.report_info;
                                $scope.print_time = response.print_time;
                            })

                        }
                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","delete_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.report_content_copier();



    });
}]);
// route history report
app.controller("route_history_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Route history report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","route_history_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {
                        if (response.status){
                            $scope.$apply(function () {
                                // $scope.rows = response.rows;
                                $scope.start_date = response.start_date;
                                $scope.end_date = response.end_date;
                                $scope.report_info = response.report_info;
                                $scope.print_time = response.print_time;
                            })

                        }
                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","route_history_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                let user_selector = $(".user-selector");
                if (user_selector.length && user_selector.get(0) !== undefined){
                    if(value !== ""){
                        let user_selectize = user_selector.get(0).selectize;
                        user_selectize.clearOptions();
                        user_selectize.trigger("initialize");
                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.report_content_copier();



    });
}]);

// undelivered report
app.controller("undelivered_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Undelivered report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","undelivered_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    $scope.total_data_action = response.total_data_action;
                    $scope.total_data = response.total_data;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","undelivered_report",function (response) {
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            // initial_load:false,
        },$scope);

        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                // if (customer_finder.instance){
                //     customer_finder.instance.clearOptions();
                //     if(value !== ""){
                //         customer_finder.key_name = "customer_sales_person_"+value;
                //         customer_finder.initial_load = true;
                //         customer_finder.sales_person = value;
                //         customer_finder.key_assign(customer_finder.key_name);
                //         customer_finder.instance.trigger("initialize");
                //
                //     }
                // }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });
        Models.custom_selectize(".status-type-selectize",{
            options:[
                {
                    label:"All Pending",
                    value:"all",
                },
                {
                    label:"Absolutely undelivered",
                    value:"undelivered",
                },
                {
                    label:"Partial undelivered",
                    value:"partial_delivered",
                },
            ],
            onInitialize:function () {
                this.setValue("all");
            }
        });

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);
// average sale report
app.controller("average_sale_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Sales insight report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","average_sale_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    $scope.total_data_action = response.total_data_action;
                    $scope.total_data = response.total_data;
                    $scope.grand_average_price = response.grand_average_price;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","average_sale_report",function (response) {
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });

        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                let user_selector = $(".user-selector");
                if (user_selector.length && user_selector.get(0) !== undefined){
                    if(value !== ""){
                        let user_selectize = user_selector.get(0).selectize;
                        user_selectize.clearOptions();
                        user_selectize.trigger("initialize");
                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.item_selectize($http,$rootScope,function () {
            setTimeout(function () {
                Models.date_shortcut_of_report(function () {
                    $scope.update_report();
                });
            },500);

        },true);

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);

// delivered report
app.controller("delivered_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Delivered report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","delivered_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    $scope.total_data_action = response.total_data_action;
                    $scope.total_data = response.total_data;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {
                    });
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","delivered_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);

        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                if (customer_finder.instance){
                    customer_finder.instance.clearOptions();
                    if(value !== ""){
                        customer_finder.key_name = "customer_sales_person_"+value;
                        customer_finder.initial_load = true;
                        customer_finder.sales_person = value;
                        customer_finder.key_assign(customer_finder.key_name);
                        customer_finder.instance.trigger("initialize");

                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });


        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);
// delivered delete report
app.controller("delivered_delete_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Delivered delete report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","delivered_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    $scope.total_data_action = response.total_data_action;
                    $scope.total_data = response.total_data;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {
                    });
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[false,true],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","delivered_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true,true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);

        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                if (customer_finder.instance){
                    customer_finder.instance.clearOptions();
                    if(value !== ""){
                        customer_finder.key_name = "customer_sales_person_"+value;
                        customer_finder.initial_load = true;
                        customer_finder.sales_person = value;
                        customer_finder.key_assign(customer_finder.key_name);
                        customer_finder.instance.trigger("initialize");

                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);

// promotion delivered report
app.controller("promotion_delivered_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Promtion delivered report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","promotion_delivered_report",function (response) {
                // console.log(response);

                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    $scope.total_data_action = response.total_data_action;
                    $scope.total_data = response.total_data;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","promotion_delivered_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });
        let key_name = "customer_sales_person";
        let ware_house_types = null;
        let user_type = "customer";
        $scope.http = $http;
        let customer_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);
        Models.custom_selectize(".sales-person-selectize",{
            onInitialize:function () {
                let that = this;
                Models.get_save_admins($rootScope,function (data) {
                    let items = data;
                    for (let item_info of items){
                        item_info.label = item_info.name;
                        item_info.value = item_info.user_id;
                        that.addOption(item_info);
                    }
                    if (!items.length){

                        Models.request_sender($http,"get","estimate_admins",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                let items = data.find_data;

                                for (let item_info of items){
                                    $rootScope.save_admins.push(item_info);
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.user_id;
                                    that.addOption(item_info);
                                }

                            }

                        },["''"]);
                    }
                });
            },
            onType:function (value) {
                let that = this;
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_admins",function (data) {
                        // console.log(data);
                        if (data.find_data !== undefined){
                            let items = data.find_data;

                            for (let item_info of items){
                                $rootScope.save_admins.push(item_info);
                                item_info.label = item_info.name;
                                item_info.value = item_info.item_id;
                                that.addOption(item_info);
                            }
                            that.refreshOptions();


                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.name) +
                        '<span class="uk-display-block admin-designation uk-text-italic">(' + escape(data.designation) + ')</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                let user_selector = $(".user-selector");
                if (user_selector.length && user_selector.get(0) !== undefined){
                    if(value !== ""){
                        let user_selectize = user_selector.get(0).selectize;
                        user_selectize.clearOptions();
                        user_selectize.trigger("initialize");
                    }
                }
                Models.selectize_height_reinitialized(this);
            }
        });

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });


        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);

// stock in report
app.controller("stock_in_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Stock in report";
    let visible_columns = [];

    let loaded = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {

                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.total_data = response.total_data;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },["'in'",true],other);

        };
        Models.init_requirement();
        let key_name = "vendor_by_vendor_type";
        let ware_house_types = null;
        let user_type = "vendor";
        $scope.http = $http;
        let vendor_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);

        let options = {
            type:"ware_house_type",
            class_name:".ware-house-type",
            editable:false,
            onChange:function (value,instance) {
                if (vendor_finder.instance){
                    vendor_finder.instance.clearOptions();
                    if(value !== ""){
                        let options = Models.get_list_from_selectize(instance);
                        let filter = Models.filter_in_array(options,{
                            value:value
                        });
                        if (filter){
                            vendor_finder.key_name = "vendor_of_"+value;
                            vendor_finder.initial_load = true;
                            vendor_finder.ware_house_types = filter.label;
                            vendor_finder.key_assign(vendor_finder.key_name);
                            vendor_finder.instance.trigger("initialize");
                        }


                    }
                }
            }
        };
        Models.tag_chooser($http,$scope,function (element) {
            let options = Models.get_list_from_selectize(element);
            let filter_local_purchase = Models.filter_in_array(options,{label:'local purchase'},false,false,true);
            if (filter_local_purchase){
                element.removeOption(filter_local_purchase.value);
            }
        },options);
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);

// stock in delete report
app.controller("stock_in_delete_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Stock in delete report";
    let visible_columns = [];

    let loaded = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {
                // console.log(response);

                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.total_data = response.total_data;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },["'in'",false,true],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },["'in'",true,true],other);

        };
        Models.init_requirement();
        let key_name = "vendor_by_vendor_type";
        let ware_house_types = null;
        let user_type = "vendor";
        $scope.http = $http;
        let vendor_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);

        let options = {
            type:"ware_house_type",
            class_name:".ware-house-type",
            editable:false,
            onChange:function (value,instance) {
                if (vendor_finder.instance){
                    vendor_finder.instance.clearOptions();
                    if(value !== ""){
                        let options = Models.get_list_from_selectize(instance);
                        let filter = Models.filter_in_array(options,{
                            value:value
                        });
                        if (filter){
                            vendor_finder.key_name = "vendor_of_"+value;
                            vendor_finder.initial_load = true;
                            vendor_finder.ware_house_types = filter.label;
                            vendor_finder.key_assign(vendor_finder.key_name);
                            vendor_finder.instance.trigger("initialize");
                        }


                    }
                }
            }
        };
        Models.tag_chooser($http,$scope,function (element) {
            let options = Models.get_list_from_selectize(element);
            let filter_local_purchase = Models.filter_in_array(options,{label:'local purchase'},false,false,true);
            if (filter_local_purchase){
                element.removeOption(filter_local_purchase.value);
            }
        },options);
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);

// stock out report
app.controller("stock_out_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Stock out report";
    let visible_columns = [];

    let loaded = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {
                // console.log(response);

                $scope.report_switch = 1;

                $timeout(function () {
                    $scope.total = response.total;
                    $scope.total_data = response.total_data;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {
                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },["'out'"],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },["'out'",true],other);

        };
        Models.init_requirement();
        let key_name = "vendor_by_vendor_type";
        let ware_house_types = null;
        let user_type = "vendor";
        $scope.http = $http;
        let vendor_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);

        let options = {
            type:"ware_house_type",
            class_name:".ware-house-type",
            editable:false,
            onChange:function (value,instance) {
                if (vendor_finder.instance){
                    vendor_finder.instance.clearOptions();
                    if(value !== ""){
                        let options = Models.get_list_from_selectize(instance);
                        let filter = Models.filter_in_array(options,{
                            value:value
                        });
                        if (filter){
                            vendor_finder.key_name = "vendor_of_"+value;
                            vendor_finder.initial_load = true;
                            vendor_finder.ware_house_types = filter.label;
                            vendor_finder.key_assign(vendor_finder.key_name);
                            vendor_finder.instance.trigger("initialize");
                        }


                    }
                }
            }
        };
        Models.tag_chooser($http,$scope,function (element) {
            let options = Models.get_list_from_selectize(element);
            let filter_local_purchase = Models.filter_in_array(options,{label:'local purchase'},false,false,true);
            if (filter_local_purchase){
                element.removeOption(filter_local_purchase.value);
            }
        },options);
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);

// audit report
app.controller("audit_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Audit report";
    let visible_columns = [];

    let loaded = 0;
    let document_types = [
        {
            label:"Sales",
            value:"invoice",
            options:[
                "cash_sale","delivery_challan","undelivered_cash_sale","undelivered_cancel",
                "sale_return","delivery_change",
            ]
        },
        {
            label:"Purchase",
            value:"bill",
            options:[
                "cash_bill","bill_return"
            ]
        },
        {
            label:"Requisition",
            value:"recognition",
            options:[
                "sale_recognition","stock_recognition","stock_out_recognition"
            ]
        },
        {
            label:"Transfer",
            value:"bill",
            options:[
                "transfer_bill","transferred_bill","damage_out"
            ]
        },
    ];
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        Models.get_main_menus($http,$rootScope,function () {
            let all_document_types = basic_info.document_types;
            $scope.update_report = function(){
                $scope.report_switch = 0;
                $scope.total = 0;
                $scope.total_data = {};
                let other = {
                    form_name:".report-form",
                    data:{

                    }
                };

                let document_type_selectize = Models.get_selectize_instance(".document-type-selectize");
                if (document_type_selectize){
                    let value = document_type_selectize.getValue();
                    let document_info = Models.filter_in_array(document_types,{label:value});
                    if (document_info){
                        other.data.document_type = document_info.value;
                    }
                }

                Models.request_sender($http,"get","audit_report",function (response) {
                    // console.log(response);

                    $scope.report_switch = 1;
                    $timeout(function () {
                        $scope.total = response.total;
                        $scope.total_data = response.total_data;
                        $scope.start_date = response.start_date;
                        $scope.end_date = response.end_date;
                        $scope.report_info = response.report_info;
                        $scope.print_time = response.print_time;
                        Models.load_data_by_scroll(response.rows,$rootScope,function () {

                        });

                        let table = $(".uk-table").eq(0);
                        if (table.length){
                            let headings = [];
                            let i = 1;
                            $(table).find("th").each(
                                function () {
                                    let ob = {
                                        name:$(this).text(),
                                        id:i
                                    };
                                    let check_status = 1;
                                    if (visible_columns[i-1] !== undefined){
                                        check_status = visible_columns[i-1];
                                    }
                                    ob.status = check_status;
                                    headings.push(ob);
                                    i++;
                                }
                            );

                            let columns_template = $(".columns-template").html();
                            if (columns_template !== undefined){
                                let output = Models.compiler(columns_template,headings);
                                $(".column-selector-parent").html(output);
                                Models.init_requirement();
                                function column_arrange(visible_change=false){
                                    let i = 0;
                                    $(".column-selector-parent [type='checkbox']").each(function () {
                                        let status = $(this).prop("checked");
                                        let head = table.find("th").eq(i);
                                        table.find("tr").each(function () {
                                            let column = $(this).find("td").eq(i);
                                            if (status){
                                                column.removeClass("uk-hidden");
                                            }
                                            else{
                                                column.addClass("uk-hidden");
                                            }
                                        });

                                        if (status){
                                            head.removeClass("uk-hidden");
                                            if (visible_change){
                                                visible_columns[i] = 1;
                                            }

                                        }
                                        else{
                                            head.addClass("uk-hidden");
                                            if (visible_change){
                                                visible_columns[i] = 0;
                                            }

                                        }

                                        i++;
                                    });
                                }
                                column_arrange();

                                $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                    column_arrange(true);
                                });
                            }

                            if (!loaded){
                                table.find("th").each(function () {
                                    visible_columns.push(1);
                                });
                                loaded = 1;
                            }
                        }

                    });

                },[],other);
            };
            $scope.export_as_excel = function(){
                let other = {
                    form_name:".report-form",
                    data:{

                    }
                };
                let document_type_selectize = Models.get_selectize_instance(".document-type-selectize");
                if (document_type_selectize){
                    let value = document_type_selectize.getValue();
                    let document_info = Models.filter_in_array(document_types,{label:value});
                    if (document_info){
                        other.data.document_type = document_info.value;
                    }
                }
                Models.request_sender($http,"get","audit_report",function (response) {;
                    if (response.status){
                        Models.file_downloader($http,response,function () {

                        })
                    }
                },[true],other);

            };
            let first_time_load = 0;

            Models.init_requirement();
            let options = {
                type:"ware_house_type",
                class_name:".ware-house-type",
                editable:false,
                onChange:function (value,instance) {
                    let user_selector = $(".user-selector");
                    if (user_selector.length && user_selector.get(0) !== undefined){
                        user_selector.get(0).selectize.clearOptions();
                        user_selector.get(0).selectize.trigger("initialize");
                    }
                }
            };
            Models.tag_chooser($http,$scope,function (element) {
                let options = Models.get_list_from_selectize(element);
                let filter_local_purchase = Models.filter_in_array(options,{label:'local purchase'},false,false,true);
                if (filter_local_purchase){
                    element.removeOption(filter_local_purchase.value);
                }
            },options);
            Models.custom_selectize(".report-branch-selectize",{
                onInitialize:function () {
                    let instance = this;
                    Models.get_branches($http,$rootScope,function (branches) {
                        for(let branch of branches){
                            instance.addOption({
                                value:branch.branch_id,
                                label:branch.name
                            });
                        }
                        let logged_branch = Models.logged_branch_id($rootScope);
                        instance.setValue(logged_branch);
                    });
                    instance.addOption({
                        label:"All delivery center",
                        value:"all"
                    });
                }
            });
            Models.date_shortcut_of_report(function () {

            });
            Models.custom_selectize(".status-type-selectize",{
                options:[
                    {
                        label:"Pending",
                        value:"pending",
                    },
                    {
                        label:"Verified",
                        value:"verified",
                    },
                    {
                        label:"Doubtful",
                        value:"doubtful",
                    },

                ],
                onInitialize:function () {
                    this.setValue("pending");
                }
            });
            Models.custom_selectize(".document-sub-type-selectize",{
                sortField: [
                ],
                onChange:function () {
                    if (!first_time_load){
                        $scope.update_report();
                        first_time_load = 1;
                    }

                }
            });

            Models.custom_selectize(".document-type-selectize",{
                sortField: [
                ],
                onInitialize:function () {
                    if (basic_info !== undefined){
                        if (all_document_types !== undefined){
                            for (let item of document_types){
                                let select_object = {
                                    label:item.label,
                                    value:item.label
                                };
                                if (Models.logged_user_type($rootScope) !== 'system_designer'){
                                    let type_link = item.value;
                                    if (Models.menu_permission(type_link,$rootScope)){
                                        this.addOption(select_object);
                                    }
                                }
                                else{
                                    this.addOption(select_object);
                                }
                            }
                            let options = Models.get_list_from_selectize(this);
                            if (options.length){
                                this.setValue(options[0].value);
                            }

                        }
                    }

                },
                onChange:function (value) {
                    let sub_type_selectize = Models.get_selectize_instance(".document-sub-type-selectize");
                    if (sub_type_selectize){
                        sub_type_selectize.clearOptions();
                        let document_type = Models.filter_in_array(document_types,{label:value});
                        if (document_type){
                            let document_info = Models.filter_in_array(all_document_types,{
                                label:document_type.value
                            });
                            if (document_info){
                                let options = document_info.options;
                                for(let sub_type of document_type.options){
                                    let sub_type_info = Models.filter_in_array(options,{label:sub_type});
                                    if (sub_type_info){
                                        let select_object = {
                                            label:sub_type_info.name,
                                            value:sub_type_info.label
                                        };
                                        if (Models.logged_user_type($rootScope) !== 'system_designer'){
                                            let type_link = document_info.label+"/"+sub_type_info.label;
                                            if (Models.menu_permission(type_link,$rootScope)){
                                                sub_type_selectize.addOption(select_object);
                                            }
                                        }
                                        else{
                                            sub_type_selectize.addOption(select_object);
                                        }
                                    }
                                }

                                let get_options = Models.get_list_from_selectize(sub_type_selectize);
                                if (get_options){
                                    sub_type_selectize.setValue(get_options[0].value);
                                }
                            }
                        }

                    }

                }
            });
            Models.report_content_copier();
        })


    });
}]);

// sale recognition report
app.controller("sale_recognition_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Sale requisition report";
    let visible_columns = [];

    let loaded = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.total_data = response.total_data;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {
                    });
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },["'sale'"],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_in_out_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },["'sale'",true],other);

        };
        Models.init_requirement();
        
        let key_name = "vendor_by_vendor_type";
        let ware_house_types = null;
        let user_type = "vendor";
        $scope.http = $http;
        let vendor_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
            initial_load:false,
        },$scope);
        
        let options = {
            type:"ware_house_type",
            class_name:".ware-house-type",
            editable:false,
            onChange:function (value,instance) {
                if (vendor_finder.instance){
                    vendor_finder.instance.clearOptions();
                    if(value !== ""){
                        let options = Models.get_list_from_selectize(instance);
                        let filter = Models.filter_in_array(options,{
                            value:value
                        });
                        if (filter){
                            vendor_finder.key_name = "vendor_of_"+value;
                            vendor_finder.initial_load = true;
                            vendor_finder.ware_house_types = filter.label;
                            vendor_finder.key_assign(vendor_finder.key_name);
                            vendor_finder.instance.trigger("initialize");
                        }


                    }
                }
            }
        };
        Models.tag_chooser($http,$scope,function (element) {
            let options = Models.get_list_from_selectize(element);
            let filter_local_purchase = Models.filter_in_array(options,{label:'local purchase'},false,false,true);
            if (filter_local_purchase){
                element.removeOption(filter_local_purchase.value);
            }
        },options);
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });
        

        Models.report_content_copier();
        Models.date_type_selectize();


    });

}]);

// transfer report
app.controller("transfer_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Transfer report";
    let visible_columns = [];

    let loaded = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","transfer_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.total_data = response.total_data;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","transfer_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },["'out'",true],other);

        };
        Models.init_requirement();

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });
        Models.report_content_copier();



    });
}]);

// receive report
app.controller("receive_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Receive report";
    let visible_columns = [];

    let loaded = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","transfer_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.total_data = response.total_data;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {
                    });

                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },["'sale'"],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","transfer_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },["'in'",true],other);

        };
        Models.init_requirement();

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });
        Models.report_content_copier();



    });
}]);

// damage out report
app.controller("damage_out_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Damage out report";
    let visible_columns = [];

    let loaded = 0;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","damage_out_report",function (response) {
                // console.log(response);
                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.total_data = response.total_data;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","damage_out_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });
        Models.report_content_copier();



    });
}]);

// stock in report
app.controller("local_purchase_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Local purchase report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            $scope.total = 0;
            $scope.total_data = {};
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","local_purchase_report",function (response) {
                // console.log(response);

                $scope.report_switch = 1;
                $timeout(function () {
                    $scope.total = response.total;
                    $scope.start_date = response.start_date;
                    $scope.end_date = response.end_date;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                    $scope.total_data = response.total_data;
                    Models.load_data_by_scroll(response.rows,$rootScope,function () {

                    });
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });

            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","local_purchase_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();

        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
            }
        });
        Models.date_shortcut_of_report(function () {
            $scope.update_report();
        });

        Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });

        let key_name = "local_purchase_vendor";
        let ware_house_types = "Local purchase";
        let user_type = "vendor";
        $scope.http = $http;
        let vendor_finder = Models.customer_vendor_finder($http,$rootScope,{
            key_name:key_name,
            user_type:user_type,
            ware_house_types:ware_house_types,
            create:false,
        },$scope);

        Models.report_content_copier();
        Models.date_type_selectize();


    });
}]);

// stock report
app.controller("stock_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Stock report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_report",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.rows = response.rows;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","stock_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();
        Models.custom_selectize(".report-branch-selectize",{
            onInitialize:function () {
                let instance = this;
                Models.get_branches($http,$rootScope,function (branches) {
                    for(let branch of branches){
                        instance.addOption({
                            value:branch.branch_id,
                            label:branch.name
                        });
                    }
                    let logged_branch = Models.logged_branch_id($rootScope);
                    instance.setValue(logged_branch);
                });
                instance.addOption({
                    label:"All delivery center",
                    value:"all"
                });
                $scope.update_report();
            }
        });
        // Models.date_shortcut_of_report(function () {
        //     // $scope.update_report();
        // });

        let options = {
            type:"item_brand",
            editable:false,
            class_name:".brand-chooser"
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);
        options = {
            type:"item_group",
            editable:false,
            class_name:".group-chooser"
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });


        Models.custom_selectize(".category-selectize",{
            onInitialize:function () {
                let that = this;
                that.addOption({
                    label:"Uncategorized",
                    value:0
                });
                Models.request_sender($http,"get","categories",function (response) {
                    if (response.find_data !== undefined){
                        for(let item of response.find_data){
                            item.label = item.name;
                            item.value = item.id;
                            that.addOption(item);
                        }
                    }
                });

            }
        });

        Models.report_content_copier();



    });
}]);
// item report
app.controller("item_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Item report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","item_report",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.rows = response.rows;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","item_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();


        let options = {
            type:"item_brand",
            editable:false,
            class_name:".brand-chooser"
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);
        options = {
            type:"item_group",
            editable:false,
            class_name:".group-chooser"
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);

        Models.custom_selectize(".category-selectize",{
            onInitialize:function () {
                let that = this;
                that.addOption({
                    label:"Uncategorized",
                    value:0
                });
                Models.request_sender($http,"get","categories",function (response) {
                    if (response.find_data !== undefined){
                        for(let item of response.find_data){
                            item.label = item.name;
                            item.value = item.id;
                            that.addOption(item);
                        }
                    }
                });

            }
        });

        Models.report_content_copier();
        $scope.update_report();


    });
}]);

// promotion active item report
app.controller("promotion_item_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.report_switch = 0;
    let page_name = Models.page_name($location);
    $scope.page_title = "Active promotion report";
    let visible_columns = [];

    let loaded = 0;

    Models.get_basic_info($http,$rootScope,function () {
        $scope.update_report = function(){
            $scope.report_switch = 0;
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","promotion_item_report",function (response) {
                // console.log(response);
                if (response.status){
                    $scope.rows = response.rows;
                    $scope.report_info = response.report_info;
                    $scope.print_time = response.print_time;
                }
                $scope.report_switch = 1;
                $timeout(function () {
                    let table = $(".uk-table").eq(0);
                    if (table.length){
                        let headings = [];
                        let i = 1;
                        $(table).find("th").each(
                            function () {
                                let ob = {
                                    name:$(this).text(),
                                    id:i
                                };
                                let check_status = 1;
                                if (visible_columns[i-1] !== undefined){
                                    check_status = visible_columns[i-1];
                                }
                                ob.status = check_status;
                                headings.push(ob);
                                i++;
                            }
                        );

                        let columns_template = $(".columns-template").html();
                        if (columns_template !== undefined){
                            let output = Models.compiler(columns_template,headings);
                            $(".column-selector-parent").html(output);
                            Models.init_requirement();
                            function column_arrange(visible_change=false){
                                let i = 0;
                                $(".column-selector-parent [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    let head = table.find("th").eq(i);
                                    table.find("tr").each(function () {
                                        let column = $(this).find("td").eq(i);
                                        if (status){
                                            column.removeClass("uk-hidden");
                                        }
                                        else{
                                            column.addClass("uk-hidden");
                                        }
                                    });

                                    if (status){
                                        head.removeClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 1;
                                        }

                                    }
                                    else{
                                        head.addClass("uk-hidden");
                                        if (visible_change){
                                            visible_columns[i] = 0;
                                        }

                                    }

                                    i++;
                                });
                            }
                            column_arrange();

                            $(".column-selector-parent [type='checkbox']").on("ifChanged",function () {
                                column_arrange(true);
                            });
                        }

                        if (!loaded){
                            table.find("th").each(function () {
                                visible_columns.push(1);
                            });
                            loaded = 1;
                        }
                    }

                });
            },[],other);
        };
        $scope.export_as_excel = function(){
            let other = {
                form_name:".report-form"
            };
            Models.request_sender($http,"get","promotion_item_report",function (response) {;
                if (response.status){
                    Models.file_downloader($http,response,function () {

                    })
                }
            },[true],other);

        };
        Models.init_requirement();

        let options = {
            type:"item_brand",
            editable:false,
            class_name:".brand-chooser"
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);
        options = {
            type:"item_group",
            editable:false,
            class_name:".group-chooser"
        };
        Models.tag_chooser($http,$scope,function (element) {

        },options);

       Models.item_finder($http,$rootScope,{
            key_name:"only_item",
        });
        Models.custom_selectize(".category-selectize",{
            onInitialize:function () {
                let that = this;
                that.addOption({
                    label:"Uncategorized",
                    value:0
                });
                Models.request_sender($http,"get","categories",function (response) {
                    if (response.find_data !== undefined){
                        for(let item of response.find_data){
                            item.label = item.name;
                            item.value = item.id;
                            that.addOption(item);
                        }
                    }
                });

            }
        });

        $scope.update_report();
        Models.report_content_copier();



    });
}]);

// site switch
app.controller("switch_site",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.loading = true;
    let token = $routeParams.token;
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"other","site_authorization",function (data) {
            if (data.status == 1){
                $scope.redirect = function () {
                    $location.path("/");
                };
                let logged_user = Models.logged_user_id($rootScope);
                if (logged_user){
                    $scope.redirect();
                }
                else{
                    $rootScope.basic_info = undefined;
                    Models.get_basic_info($http,$rootScope,function () {
                        $rootScope.main_menus = undefined;
                        $timeout(function () {
                            $scope.main_menu_switch = 0;
                            service.main_menu_reload();
                            $rootScope.logged_user_type = Models.logged_user_type($rootScope);
                            let branch_selectize = $(".branch-selectize").get(0).selectize;
                            let available_branches = $rootScope.basic_info.branches;
                            branch_selectize.clear("silent");
                            branch_selectize.clearOptions();

                            for (let branch of available_branches){
                                branch.label = branch.name;
                                branch.value = branch.branch_id;
                                branch_selectize.addOption(branch);
                            }
                            let last_active_branch = $rootScope.basic_info.last_activate_branch;
                            branch_selectize.setValue(last_active_branch);
                            $(".sidebar_actions").removeClass("uk-hidden");
                            altair_main_sidebar.init();
                            $scope.redirect();
                        });

                    })
                }


            }
            else if (data.status == 2) {
                $scope.message = "Invalid/expire token";
            }
            $scope.loading = false;

        },["'"+token+"'"]);
    });

}]);

// crons
app.controller("crons",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        $scope.cron_types = Models.cron_types($rootScope);
        $scope.url_start = "/crons";
        $scope.active = "recurring_service";
        $scope.title = "";
        $scope.error = 0;
        if ($scope.cron_types){
            if ($routeParams.cron_type !== undefined){
                $scope.active = $routeParams.cron_type;
            }
            else{
                let page = Models.page_name($location,[2]);
                $location.path("/" + page + "/" + $scope.active);
                return;
            }
            let cron_info = Models.filter_in_array($scope.cron_types,{label:$scope.active});
            if (cron_info){
                $scope.title = cron_info.name;
            }
            $timeout(function () {
                $(".page_aside_inner [data-type='"+$scope.active+"']").addClass("uk-active");
                Models.cron_user($http,$routeParams.company_id,function (company_id,software_info) {
                    let cron_switch = 0;
                    if (company_id){
                        $scope.url_start = "crons/"+$routeParams.company_id;
                    }
                    let software_switch_value = software_info[$scope.active];
                    if (software_switch_value !== undefined){
                        cron_switch = software_switch_value;
                    }
                    let switch_element = $("#switch");
                    if (cron_switch){
                        switch_element.iCheck("check");
                    }

                    let mailbox_instance = Models.mailbox_init();
                    mailbox_instance.init({});
                    // mails
                    $scope.limit = '50';
                    $scope.total = 0;
                    $scope.skip = 0;
                    $scope.query_data = {};
                    $scope.collection_name = "cron_reports";
                    $scope.rows = [];
                    let sql = "" +
                        "where cron_reports.user_id = :user_id and cron_reports.cron_type = :cron_type ";
                    let sql_user_id = "";
                    if (company_id){
                        sql_user_id = company_id;
                    }
                    let sql_data = {
                        ":user_id": sql_user_id,
                        ":cron_type": $scope.active,
                    };
                    $scope.query_data.sql = sql;
                    $scope.query_data.sql_data = sql_data;
                    // $scope.query_data.columns = "notices.*,institutes.name as receiver_name,institutes.logo as receiver_image," +
                    //     "concat(extract(day from notices.time),' ',MONTHNAME(notices.time)) as time_string";
                    //
                    $scope.contact_list_init = function(){
                        Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                            // console.log(data);
                            $timeout(function () {
                                // altair_helpers.hierarchical_slide();
                                Models.init_requirement();
                                Models.scroll_finish(".uk-overflow-container",function () {
                                    $scope.$apply(function () {
                                        $scope.contact_list_load(function () {
                                        });
                                    });
                                },false);

                            });
                        })
                    };
                    $scope.contact_list_load = function(call_back=function () {}){
                        Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                            call_back(data);
                            $timeout(function () {
                                Models.init_requirement();
                            });
                        })
                    };
                    Models.total_counter($http,$scope,function (data) {
                        $scope.total = data.total;
                        /// total error count for crons with above condition
                        $scope.query_data.error_count = true;
                        Models.total_counter($http,$scope,function (error_data) {
                            $scope.error = Number(error_data.total);
                            delete $scope.query_data.error_count;

                            $scope.contact_list_init();
                        });

                    });

                    $timeout(function () {
                        Models.init_requirement();
                    });

                    $scope.search_value = "";
                    let joining = 0;
                    $scope.search = function () {
                        if ($scope.search_value.length >= 0){
                            let search_sql = "";
                            let search_sql_data = {};
                            if (sql === ""){
                                if (!joining){
                                    search_sql = "where name like :name";
                                }
                                search_sql_data[":name"] = "%"+$scope.search_value+"%";
                            }
                            else{
                                if (!joining){
                                    search_sql = " and name like :name";
                                }
                                search_sql_data[":name"] = "%"+$scope.search_value+"%";
                            }
                            joining = 1;
                            sql = sql+search_sql;
                            Object.assign(sql_data,search_sql_data);
                            $scope.query_data.sql = sql;
                            $scope.query_data.sql_data = sql_data;
                            $scope.rows = [];
                            $scope.skip = 0;
                            $scope.contact_list_load();
                        }

                    };
                    $scope.delete = function (id) {
                        Models.confirm(function () {
                            Models.deleter($http,"notices",id,function (data) {
                                if (data.status){
                                    let index = Models.index_number($scope.rows,"id",id);
                                    if (index !==-1){
                                        $scope.rows.splice(index, 1);
                                    }
                                }
                                // console.log(data);
                            })
                        });

                    };
                    $scope.delete_all = function () {
                        let data_list = [];
                        $(".md-card-list li").each(function () {
                            let element = $(this);
                            let prop = element.find("[name='mark']").prop("checked");
                            if (prop !== undefined){
                                if (prop){
                                    let id = element.attr("data-id");
                                    data_list.push({
                                        name:"ids[]",
                                        value:id
                                    });
                                }

                            }


                        });
                        if (data_list.length){
                            Models.confirm(function () {
                                let other = {};
                                other.data_list = data_list;
                                Models.request_sender($http,"other","marked_notice_delete",function (response) {
                                    if (response.status){
                                        for(let item of data_list){
                                            let id = item.value;
                                            let index = Models.index_number($scope.rows,"id",id);
                                            if (index !==-1){
                                                $scope.rows.splice(index, 1);
                                            }
                                        }
                                        Models.notify("Delete done");
                                    }
                                    else{
                                        Models.notify("Delete failed");
                                    }
                                },[],other);
                            });
                        }
                        else{
                            Models.notify("At least one item required");
                        }


                    };
                    switch_element.on("ifChecked",function () {
                        let other = {
                            data:{
                                type: "software_"+$scope.active,
                                value: 1,
                            }
                        };
                        if (company_id){
                            other.data.customer_settings = true;
                            other.data.customer_id = company_id;
                        }
                        switch_element.iCheck("disable");
                        Models.request_sender($http,"update","software_info_update",function (data) {
                            if (data.status){
                                Models.notify("Switch on");

                            }
                            else{
                                Models.notify("Change failed");
                            }
                            switch_element.iCheck("enable");
                        },[],other);
                    });

                    switch_element.on("ifUnchecked",function () {
                        let other = {
                            data:{
                                type: "software_"+$scope.active,
                                value: 0,
                            }
                        };
                        if (company_id){
                            other.data.customer_settings = true;
                            other.data.customer_id = company_id;
                        }
                        switch_element.iCheck("disable");
                        Models.request_sender($http,"update","software_info_update",function (data) {
                            if (data.status){
                                Models.notify("Switch off");

                            }
                            else{
                                Models.notify("Change failed");
                            }
                            switch_element.iCheck("enable");
                        },[],other);
                    });
                    $scope.solve = function ($event,report_id) {
                        let target_elem = $(event.target);
                        Models.small_loading(target_elem);
                        Models.request_sender($http,"update","cron_error_solve",function (data) {
                            if (data.status){
                                Models.small_loading(target_elem, 0, "Done");
                                let row_index = Models.index_number($scope.rows,"id",report_id);
                                if (row_index !== -1){
                                    $scope.rows[row_index].status = 1;
                                    $scope.rows[row_index].fail_case = 1;
                                    $scope.rows[row_index].solutioner = data.solutioner;
                                }

                            }
                            else{
                                Models.small_loading(target_elem, 0, "Failed");
                            }
                        },["'"+report_id+"'"]);
                    }

                });
            });

        }



    });

    $scope.submit = function () {
        let other_data = {
            form_name:".notice",
        };

        Models.request_sender($http,'post',"send_notice",function (data) {
            if (data.status){
                Models.notify("Done");
                if (data.data !== undefined){
                    for (let notice of data.data){
                        $scope.rows.unshift(notice);
                    }
                    $timeout(function () {
                        Models.init_requirement();
                    });
                }
                else{
                    Models.notify("New data retrieve failed");
                }

            }
            else{
                Models.notify("Failed");
            }
            $(".uk-modal-close").click();

        },[],other_data)
    };

}]);

// notifications
app.controller("notifications",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let notification_type = $routeParams.type;
    if (notification_type === undefined){
        notification_type = "self";
    }
    else if(notification_type !== "other"){
        notification_type = "self";
    }


    Models.get_basic_info($http,$rootScope,function () {
        $(".notification-bar [data-type='"+notification_type+"']").addClass("uk-active");
        $(".notification-bar .md-btn-group button").click(function () {
            let click_type = $(this).attr("data-type");
            let active_type = $(".notification-bar .md-btn-group button.uk-active").attr("data-type");
            if (active_type !== click_type){
                let url = "/notifications/"+click_type;
                $scope.$apply(function (){
                    $location.path(url);
                });
            }
        });
        let logged_user = Models.logged_user($rootScope);
        if (logged_user){
            // get unread notifications
            if (!Models.is_main_domain($rootScope)){
                $(".notification-bar .md-btn-group button").removeClass("uk-hidden");
                $rootScope.notification_informer($http);
            }

            let logged_user_id = logged_user.user_id;
            let designation = logged_user.designation;
            /// mailbox init
            let mailbox_instance = Models.mailbox_init();
            mailbox_instance.init({
                mailbox_2:false,
                onExpand:function (element) {
                    if (element.hasClass("unread")){
                        let notification_id = element.attr("data-id");
                        Models.request_sender($http,"update","read_notification",function (response) {
                            if (response.status){
                                element.removeClass("unread");

                                // get unread notifications
                                $rootScope.notification_informer($http);
                            }
                        },["'"+notification_id+"'",true]);
                    }

                }
            });
            //// mails
            $scope.limit = '50';
            $scope.total = 0;
            $scope.skip = 0;
            $scope.query_data = {

            };
            if(notification_type === "other"){
                $scope.query_data.from_main_db = true;
            }
            $scope.collection_name = "notifications";
            $scope.rows = [];
            $scope.contact_list_init = function(){
                Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                    $timeout(function () {
                        // altair_helpers.hierarchical_slide();
                        Models.init_requirement();
                        Models.scroll_finish(".notifications",function () {
                            $scope.$apply(function () {
                                $scope.contact_list_load(function () {
                                });
                            });
                        });

                    });
                })
            };
            $scope.contact_list_load = function(call_back=function () {}){
                Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                    call_back(data);
                    $timeout(function () {
                        Models.init_requirement();
                    });
                })
            };
            Models.total_counter($http,$scope,function (data) {
                $scope.total = data.total;
                $scope.contact_list_init();
            });

            $timeout(function () {
                Models.init_requirement();
            });

            $scope.search_value = "";
            let joining = 0;
            $scope.search = function () {
                if ($scope.search_value.length >= 0){
                    let search_sql = "";
                    let search_sql_data = {};
                    if (sql === ""){
                        if (!joining){
                            search_sql = "where name like :name";
                        }
                        search_sql_data[":name"] = "%"+$scope.search_value+"%";
                    }
                    else{
                        if (!joining){
                            search_sql = " and name like :name";
                        }
                        search_sql_data[":name"] = "%"+$scope.search_value+"%";
                    }
                    joining = 1;
                    sql = sql+search_sql;
                    Object.assign(sql_data,search_sql_data);
                    $scope.query_data.sql = sql;
                    $scope.query_data.sql_data = sql_data;
                    $scope.rows = [];
                    $scope.skip = 0;
                    $scope.contact_list_load();
                }

            };
            $scope.delete = function (id) {
                Models.confirm(function () {
                    Models.deleter($http,"notices",id,function (data) {
                        if (data.status){
                            let index = Models.index_number($scope.rows,"id",id);
                            if (index !==-1){
                                $scope.rows.splice(index, 1);
                            }
                        }
                        // console.log(data);
                    })
                });

            };
            $scope.delete_all = function () {
                let data_list = [];
                $(".md-card-list li").each(function () {
                    let element = $(this);
                    let prop = element.find("[name='mark']").prop("checked");
                    if (prop !== undefined){
                        if (prop){
                            let id = element.attr("data-id");
                            data_list.push({
                                name:"ids[]",
                                value:id
                            });
                        }

                    }


                });
                if (data_list.length){
                    Models.confirm(function () {
                        let other = {};
                        other.data_list = data_list;
                        Models.request_sender($http,"other","marked_notice_delete",function (response) {
                            if (response.status){
                                for(let item of data_list){
                                    let id = item.value;
                                    let index = Models.index_number($scope.rows,"id",id);
                                    if (index !==-1){
                                        $scope.rows.splice(index, 1);
                                    }
                                }
                                Models.notify("Delete done");
                            }
                            else{
                                Models.notify("Delete failed");
                            }
                        },[],other);
                    });
                }
                else{
                    Models.notify("At least one item required");
                }


            };
        }

    });

    $scope.submit = function () {
        let other_data = {
            form_name:".notice",
        };

        Models.request_sender($http,'post',"send_notice",function (data) {
            if (data.status){
                Models.notify("Done");
                if (data.data !== undefined){
                    for (let notice of data.data){
                        $scope.rows.unshift(notice);
                    }
                    $timeout(function () {
                        Models.init_requirement();
                    });
                }
                else{
                    Models.notify("New data retrieve failed");
                }

            }
            else{
                Models.notify("Failed");
            }
            $(".uk-modal-close").click();

        },[],other_data)
    };

}]);

// SMS logs
app.controller("sms_logs",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","sms_account_data",function (data) {
            $scope.account = data;
            // console.log(data);
            $timeout(function () {
                Models.init_requirement();
                let overlay = altair_md.card_overlay();

                let branch_id = "first_branch";
                let customer_payments = true;
                $scope.customer_payments = customer_payments;
                if ($(".payment-method-selectize").length){
                    Models.custom_selectize(".payment-method-selectize",{
                        onInitialize: function () {
                            let selectize = this;
                            Models.get_bank_cashes($http,$rootScope,function (data) {
                                // console.log(data);
                                for (let item of data){
                                    let new_object = new Object();
                                    Object.assign(new_object,item);
                                    if (!item.account_number){
                                        item.account_number = '';
                                    }
                                    if (item.type === "cash"){
                                        new_object.account_number = "";
                                    }
                                    else{
                                        new_object.account_number = "Ac: "+item.account_number;
                                    }

                                    new_object.label = item.name;
                                    new_object.value = item.bank_id;
                                    if (item.type !== "self"){
                                        if ($scope.customer_payments){
                                            if (new_object.type !== "cash"){
                                                selectize.addOption(new_object);
                                            }
                                        }
                                        else{
                                            selectize.addOption(new_object);
                                        }
                                    }


                                }
                            },branch_id,customer_payments);

                        },
                        onChange:function (value) {
                            let bank_reconciliation_checkbox = $("#bank_reconciliation");
                            let mobile_bank_reconciliation_checkbox = $("#mobile_bank_reconciliation");
                            mobile_bank_reconciliation_checkbox.iCheck("uncheck");
                            bank_reconciliation_checkbox.iCheck("uncheck");
                            let reconciliation_required = false;
                            if ($scope.customer_payments){
                                reconciliation_required = true;
                            }
                            else if ($scope.public_view){
                                reconciliation_required = true;
                            }

                            let bank_id_selectize = this;
                            let options = Models.get_list_from_selectize(bank_id_selectize);
                            let bank_id = bank_id_selectize.getValue();
                            // get this bank info
                            let bank_info = Models.custom_filter(options,"value",bank_id);
                            if (bank_info !== undefined){
                                let type_name = bank_info.type;
                                Models.payment_details_switch(type_name,reconciliation_required);
                            }
                            else{
                                // Models.notify("Bank type undefined");
                            }
                            overlay.rearrange();

                        },
                        render: {
                            option: function(data, escape) {
                                return  '<div class="option">' +
                                    '' + escape(data.name) +
                                    '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                    '</div>';
                            },
                            item: function(data, escape) {
                                return '<div class="item">' +
                                    '' + escape(data.name) +
                                    '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                    '</div>';
                            }
                        },
                    });
                }

            });


        });
    });

    $scope.submit = function () {
        let other_data = {
            form_name:".recharge-form",
            data:{
                document_type: "sms",
                document_sub_type: "sms_recharge"
            }
        };
        let bank_id_selectize = $(".payment-method-selectize").get(0).selectize;
        let options = Models.get_list_from_selectize(bank_id_selectize);
        let bank_id = bank_id_selectize.getValue();
        // get this bank info
        let bank_info = Models.custom_filter(options,"value",bank_id);
        if (bank_info !== undefined){
            let type_name = bank_info.type;
            other_data.data.bank_type = type_name;
            other_data.data.payment_mode = type_name;
        }
        else{
            Models.notify("Bank type undefined");
            return ;
        }

        Models.request_sender($http,'post',"add_sms_recharge",function (data) {
            if (data.status){
                Models.notify("Done");
                Models.request_sender($http,"get","sms_account_data",function (data) {
                    $scope.account = data;
                });
            }
            else{
                Models.notify("Failed");
            }
        },[true],other_data)
    };

}]);


// add dynamic report
app.controller("db_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let company_id = $routeParams.company_id;
    Models.request_sender($http,"get","sub_domain_info_by_customer",function (data) {
        // console.log(data);
        if (data.id !== undefined){
            $scope.database = data;
            $timeout(function () {
                Models.init_requirement();
                altair_md.card_overlay();
            });
        }

    },["'"+company_id+"'"]);

    // $scope.submit = function () {
    //     let other_data = {
    //         form_name:".database-info",
    //         data:{
    //             company_id:company_id,
    //         }
    //     };
    //     Models.request_sender($http,'update',"edit_dynamic_report",function (data) {
    //         console.log(data);
    //         // if (data.status){
    //         //     let url = "/dynamic-report/"+data.report_id;
    //         //     Models.add_action(data,$location,url);
    //         // }
    //
    //     },[],other_data)
    // };

}]);

// about page settings
app.controller("about_page_settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.set_iframe = function(){
        $("#tab_rsc iframe").attr("src",$scope.software.about_page_rsc.video_link);
    };
    $scope.features = [];
    $scope.price_plans = [];
    $scope.price_calculation_data = [];
    $scope.teams = [];
    $scope.qna = [];
    $scope.about_page_videos = [];
    $scope.edit_content = {};
    $scope.edit_switch = 0;
    // let gallery_2_ready = Models.gallery_2($scope);
    // let gallery_2_instance = gallery_2_ready.init();
    //
    // let gallery_team_2_ready = Models.gallery_team_2($scope);
    // let gallery_team_2_instance = gallery_team_2_ready.init();


    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","about_page_data",function (data) {
            // console.log(data);
            $scope.software = data.software_info;
            $scope.teams = data.teams;
            $scope.features = data.features;
            $scope.qna = data.qna;
            $scope.about_page_videos = data.about_page_videos;
            $scope.price_calculation_data = data.price_calculation_data;
            $timeout(function () {
                Models.init_requirement();
                Models.dropify({});
                Models.tags_maker(".seo-form [name='keywords']",{
                    plugins: {
                        'remove_button': {
                            label: ''
                        }
                    },
                    placeholder:"Add keywords. Separated by comma(,)",
                    onInitialize:function () {
                        let instance = this;
                        let options = $scope.software.about_page_seo.keywords.split(",");
                        for(let item of options){
                            if (item !== ""){
                                instance.addOption({
                                    label:item,
                                    value:item
                                });
                                instance.addItem(item);
                            }

                        }
                    }
                });
                $scope.set_iframe();

                Models.video_player();
                let options = {
                    type:"team_member_designation",
                    class_name:".designation-tag-chooser",
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);
                altair_forms.dynamic_fields_2();

                $(".default-price-plan input#"+$scope.software.about_page_default_price_plan).iCheck("check");
                $("#page_content").on('ifChecked',".default-price-plan input", function(event){
                    let value = $(event.target).val();
                    let other = {
                        data:{
                            value:value,
                            type:"software_about_page_default_price_plan"
                        }
                    };
                    Models.request_sender($http,"update","software_info_update",function (response) {
                        if (response.status){
                            Models.notify("Default price plan changed");
                            $scope.software.about_page_default_price_plan = value;
                        }
                    },[],other);
                });
            });

        });
    });

    let feature_condition = false;
    let teams_condition = false;
    let banner_bg_condition = false;
    let qna_condition = false;
    let about_page_videos_condition = false;
    let price_plan_condition = false;

    // seo
    $scope.seo_submit = function () {
        let other_data = {
            form_name:".seo-form",
            data:{
                before_image:$scope.software.about_page_seo.image
            }
        };
        Models.request_sender($http,'update',"update_about_seo",function (data) {
            if (data.status){
                $scope.software.about_page_seo = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.seo_edit = function () {
        $scope.edit_switch = 1;
        $(".seo-form [name='image']").attr("data-default-file",$scope.software.about_page_seo.image);
        $(".seo-form [name='title']").val($scope.software.about_page_seo.title);
        $(".seo-form [name='content']").val($scope.software.about_page_seo.content);
        $(".seo-form [name='keywords']").val($scope.software.about_page_seo.keywords);
        let keyword_selectize = $(".seo-form [name='keywords']").get(0).selectize;
        let options = $scope.software.about_page_seo.keywords.split(",");
        for(let item of options){
            if (item !== ""){
                keyword_selectize.addOption({
                    label:item,
                    value:item
                });
                keyword_selectize.addItem(item);
            }

        }
        let dropify_input = $(".seo .image");
        let main_input = dropify_input.find("input[name='image']");
        dropify_input.empty();
        dropify_input.html(main_input);
        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });
    };

    /// rsc
    $scope.preview_video = function (event) {
        let element_val = $(event.target).val();
        $(".preview_video iframe").attr("src",element_val);
    };
    $scope.rsc_submit = function () {
        let other_data = {
            form_name:".rsc-form",
        };
        Models.request_sender($http,'update',"update_about_rsc",function (data) {
            if (data.status){
                $scope.software.about_page_rsc = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.rsc_edit = function () {
        $scope.edit_switch = 1;
        $(".rsc-form [name='first_line']").val($scope.software.about_page_rsc.first_line);
        $(".rsc-form [name='second_line']").val($scope.software.about_page_rsc.second_line);
        $(".rsc-form [name='third_line']").val($scope.software.about_page_rsc.third_line);
        $(".rsc-form [name='third_line_icon']").val($scope.software.about_page_rsc.third_line_icon);
        $(".rsc-form [name='third_line_icon_title']").val($scope.software.about_page_rsc.third_line_icon_title);
        $(".rsc-form [name='fourth_line']").val($scope.software.about_page_rsc.fourth_line);
        $(".rsc-form [name='video_link']").val($scope.software.about_page_rsc.video_link);
        $(".rsc-form [name='video_title']").val($scope.software.about_page_rsc.video_title);
        $(".rsc-form .preview_video iframe").attr("src",$scope.software.about_page_rsc.video_link);

        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });
    };
    /// banner bg
    $scope.banner_bg_submit = function () {
        let other_data = {
            form_name:".banner-bg-form",
            data:{
                before_image:$scope.software.about_page_banner_bg
            }
        };
        Models.request_sender($http,'update',"update_about_banner_bg",function (data) {
            if (data.status){
                $scope.software.about_page_banner_bg = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    /// Custom price logo
    $scope.banner_bg_submit = function () {
        let other_data = {
            form_name:".custom-price-logo-form",
            data:{
                before_image:$scope.software.about_page_custom_price_logo
            }
        };
        Models.request_sender($http,'update',"update_about_custom_price_logo",function (data) {
            if (data.status){
                $scope.software.about_page_custom_price_logo = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };

    // faq image
    $scope.faq_image_submit = function () {
        let other_data = {
            form_name:".faq-image-form",
            data:{
                before_image:$scope.software.about_page_faq_image
            }
        };
        Models.request_sender($http,'update',"update_about_faq_image",function (data) {
            if (data.status){
                $scope.software.about_page_faq_image = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.faq_image_edit = function () {
        $scope.edit_switch = 1;
        $(".banner-bg-form [name='image']").attr("data-default-file",$scope.software.about_page_faq_image);
        let dropify_input = $(".faq-image-form .image");
        let main_input = dropify_input.find("input[name='image']");
        dropify_input.empty();
        dropify_input.html(main_input);
        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });
    };
    // attention
    $scope.attention_submit = function () {
        let other_data = {
            form_name:".attention-form",
        };
        Models.request_sender($http,'update',"update_about_attention",function (data) {
            if (data.status){
                $scope.software.about_page_attention = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.attention_edit = function () {
        $scope.edit_switch = 1;
        $(".attention-form [name='big_size']").val($scope.software.about_page_attention.big_size);
        $(".attention-form [name='small_size']").val($scope.software.about_page_attention.small_size);

        $timeout(function () {
            Models.init_requirement();
        });
    };
    // form heading
    $scope.form_heading_submit = function () {
        let other_data = {
            form_name:".form-heading-form",
        };
        Models.request_sender($http,'update',"update_about_form_heading",function (data) {
            if (data.status){
                $scope.software.about_page_form_heading = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.form_heading_edit = function () {
        $scope.edit_switch = 1;
        $(".form-heading-form [name='heading']").val($scope.software.about_page_form_heading);

        $timeout(function () {
            Models.init_requirement();
        });
    };
    ///price plan heading
    $scope.price_plan_heading_submit = function () {
        let other_data = {
            form_name:".form-price-plan-heading",
        };
        Models.request_sender($http,'update',"update_about_price_plan_heading",function (data) {
            if (data.status){
                $scope.software.about_page_price_plan_heading = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.price_plan_heading_edit = function () {
        $scope.edit_switch = 1;
        $(".form-price-plan-heading [name='heading']").val($scope.software.about_page_price_plan_heading);

        $timeout(function () {
            Models.init_requirement();
        });
    };
    // price plan
    $scope.new_price_plan_submit = function () {
        let other_data = {
            form_name:".price-plan-add-form",
        };
        Models.request_sender($http,'post',"add_price_plan",function (data) {
            if (data.status){
                $scope.price_plans.push(data.data);
                Models.notify("New price plan added");
                $("[type='reset']").click();
                $timeout(function () {
                    Models.init_requirement();
                });

            }


        },[],other_data)
    };
    $scope.price_plan_edit = function ($event) {
        let label = $($event.target).closest(".price-item").attr("data-label");
        let filter_content = Models.filter_in_array($scope.price_calculation_data,{label:label});
        if (filter_content){
            $scope.edit_content = filter_content;
        }
        $scope.price_plan_edit_show();
    };
    $scope.price_plan_edit_show = function(){
        // console.log($scope.edit_content);
        $("#price_plan_taber .edit").removeClass("uk-disabled").click();
        $scope.edit_switch = 1;
        $(".price-plan-edit-form [name='name']").val($scope.edit_content.name);
        $(".price-plan-edit-form [name='rate']").val($scope.edit_content.rate);
        $(".price-plan-edit-form [name='default_amount']").val($scope.edit_content.default_amount);
        $(".price-plan-edit-form [name='charge_from']").val($scope.edit_content.charge_from);
        if ($scope.edit_content.range){
            $(".price-plan-edit-form [name='min']").val($scope.edit_content.range.min);
            $(".price-plan-edit-form [name='max']").val($scope.edit_content.range.max);
            $(".price-plan-edit-form [name='from']").val($scope.edit_content.range.from);
        }

        $timeout(function () {
            Models.init_requirement();
            if ($scope.edit_content.required && !$('#price_required').prop("checked")){
                let elem = $('#price_required').data("ObjSwitchery");
                elem.bindClick();
            }

            let elem = $('#range');
            let elem_data = elem.data("ObjSwitchery");

            if ($scope.edit_content.range){
                if ($scope.edit_content.range && !$('#range').prop("checked")){
                    elem_data.bindClick();
                    $(".range-details").removeClass("uk-hidden");
                }
            }
            elem.change(function () {
                let status = $(this).prop("checked");
                if (status){
                    $(".range-details").removeClass("uk-hidden");
                }
                else{
                    $(".range-details").addClass("uk-hidden");
                }

            });


        });

    };
    $scope.price_plan_delete = function ($event) {
        let id = $($event.target).closest(".gallery_grid_item").find("[data-image-id]").attr("data-image-id");
        Models.confirm(function () {
            Models.request_sender($http,"other","deleter",function (response) {
                if (response.status){
                    let index = Models.index_number($scope.price_plans,"id",id);
                    if (index !== -1){
                        $scope.price_plans.splice(index,1);
                    }

                    $timeout(function () {
                        $(window).resize();
                    });

                }
            },["'price_plans'","'"+id+"'"]);
        })

    };
    $scope.price_plan_edit_hide = function(){
        $("#price_plan_taber .edit").addClass("uk-disabled");
        $scope.edit_switch = 0;
    };
    $scope.price_plan_edit_cancel = function(){
        $scope.price_plan_edit_hide();
        $("#price_plan_taber .view").click();

    };
    $scope.edit_price_plan_submit = function () {
        let other_data = {
            form_name:".price-plan-edit-form",
            data:{
                label:$scope.edit_content.label,
                edit:true,
            }
        };

        Models.request_sender($http,'update',"edit_price_plan",function (data) {
            if (data.status){
                Models.notify("Price plan updated");
                if (data.data !== undefined){
                    let index = Models.index_number($scope.price_calculation_data,"label",data.data.label);
                    if (index !== -1){
                        $scope.price_calculation_data[index] = data.data;
                    }
                    else{
                        Models.notify("Price plan info not exist in list");
                    }
                    $timeout(function () {
                        Models.init_requirement();
                    });
                }

            }


        },[],other_data)
    };
    // social
    $scope.socials_submit = function () {
        let other_data = {
            form_name:".socials-form",
        };
        Models.request_sender($http,'update',"update_about_socials",function (data) {
            if (data.status){
                $scope.software.about_page_socials = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.socials_edit = function () {
        $scope.edit_switch = 1;
        $(".socials-form [name='facebook']").val($scope.software.about_page_socials.facebook);
        $(".socials-form [name='twitter']").val($scope.software.about_page_socials.twitter);
        $(".socials-form [name='linkedin']").val($scope.software.about_page_socials.linkedin);
        $(".socials-form [name='youtube']").val($scope.software.about_page_socials.youtube);

        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });
    };
    // footer links
    $scope.footer_links_submit = function () {
        let other_data = {
            form_name:".footer-links-form",
        };
        Models.request_sender($http,'update',"update_about_footer_links",function (data) {
            if (data.status){
                $scope.software.about_page_footer_links = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.footer_links_edit = function () {
        $scope.edit_switch = 1;
        $(".footer-links-form [name='link_1_name']").val($scope.software.about_page_footer_links.link_1.name);
        $(".footer-links-form [name='link_1_link']").val($scope.software.about_page_footer_links.link_1.link);

        $(".footer-links-form [name='link_2_name']").val($scope.software.about_page_footer_links.link_2.name);
        $(".footer-links-form [name='link_2_link']").val($scope.software.about_page_footer_links.link_2.link);

        $(".footer-links-form [name='link_3_name']").val($scope.software.about_page_footer_links.link_3.name);
        $(".footer-links-form [name='link_3_link']").val($scope.software.about_page_footer_links.link_3.link);

        $(".footer-links-form [name='link_4_name']").val($scope.software.about_page_footer_links.link_4.name);
        $(".footer-links-form [name='link_4_link']").val($scope.software.about_page_footer_links.link_4.link);


        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });
    };
    //script
    $scope.script_submit = function () {
        let other_data = {
            form_name:".script-form",
        };
        Models.request_sender($http,'update',"update_about_script",function (data) {
            if (data.status){
                $scope.software.about_page_script = data.data;
                Models.notify("Update done");
            }
            else{
                Models.notify("Update failed");
            }

        },[],other_data)
    };
    $scope.script_edit = function () {
        $scope.edit_switch = 1;
        $(".script-form [name='script']").val($scope.software.about_page_script);

        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });
    };
    // feature
    $scope.new_feature_submit = function () {
        let other_data = {
            form_name:".feature-add-form",
        };
        Models.request_sender($http,'post',"add_feature",function (data) {
            if (data.status){
                $scope.features.push(data.data);
                Models.notify("New feature added");
                $("[type='reset']").click();
            }


        },[],other_data)
    };
    $scope.feature_delete = function ($event) {
        let id = $($event.target).closest(".gallery_grid_item").find("[data-image-id]").attr("data-image-id");
        Models.confirm(function () {
            Models.request_sender($http,"other","deleter",function (response) {
                if (response.status){
                    let index = Models.index_number($scope.features,"id",id);
                    if (index !== -1){
                        $scope.features.splice(index,1);
                    }

                    $timeout(function () {
                        $(window).resize();
                    });

                }
            },["'features'","'"+id+"'"]);
        })

    };
    $scope.feature_edit_show = function(){
        $("#feature_taber .edit").removeClass("uk-disabled").click();
        $scope.edit_switch = 1;
        $(".feature-edit-form [name='heading']").val($scope.edit_content.heading);
        $(".feature-edit-form [name='description']").val($scope.edit_content.description);
        $(".feature-edit-form [name='image']").attr("data-default-file",$scope.edit_content.image);
        let dropify_input = $(".feature-edit-form .image");
        let main_input = dropify_input.find("input[name='image']");
        dropify_input.empty();
        dropify_input.html(main_input);
        $timeout(function () {
            Models.init_requirement();
            Models.dropify();
        });

    };
    $scope.feature_edit_hide = function(){
        $("#feature_taber .edit").addClass("uk-disabled");
        $scope.edit_switch = 0;
    };
    // qna
    $scope.new_qna_submit = function () {
        let other_data = {
            form_name:".qna-add-form",
        };
        Models.request_sender($http,'post',"add_qna",function (data) {
            if (data.status){
                $scope.qna.push(data.data);
                Models.notify("New qna added");
                $("[type='reset']").click();
            }


        },[],other_data)
    };
    $scope.qna_delete = function ($event) {
        let id = $($event.target).closest(".qna-item" +
            "").attr("data-image-id");
        Models.confirm(function () {
            Models.request_sender($http,"other","deleter",function (response) {
                if (response.status){
                    let index = Models.index_number($scope.qna,"id",id);
                    if (index !== -1){
                        $scope.qna.splice(index,1);
                    }

                    $timeout(function () {
                        $(window).resize();
                    });

                }
            },["'qna'","'"+id+"'"]);
        })

    };
    $scope.qna_edit_show = function(){
        $("#qna_taber .edit").removeClass("uk-disabled").click();
        $scope.edit_switch = 1;
        $(".qna-edit-form [name='question']").val($scope.edit_content.question);
        $(".qna-edit-form [name='answer']").val($scope.edit_content.answer);
        $timeout(function () {
            Models.init_requirement();
        });


    };
    $scope.qna_edit_hide = function(){
        $("#qna_taber .edit").addClass("uk-disabled");
        $scope.edit_switch = 0;
    };
    $scope.qna_edit = function ($event) {
        let id = $($event.target).closest(".qna-item").attr("data-image-id");
        let filter_content = Models.filter_in_array($scope.qna,{id:id});
        if (filter_content){
            $scope.edit_content = filter_content;
        }
        $scope.qna_edit_show();
    };
    $scope.edit_qna_submit = function () {
        let other_data = {
            form_name:".qna-edit-form",
            data:{
                id:$scope.edit_content.id,
                edit:true,
            }
        };
        Models.request_sender($http,'update',"edit_qna",function (data) {
            if (data.status){
                Models.notify("QNA updated");
                let index = Models.index_number($scope.qna,"id",data.id);
                if (index !== -1){
                    $scope.qna[index]['question'] = data.data.question;
                    $scope.qna[index]['answer'] = data.data.answer;
                }
                else{
                    Models.notify("Qna info not exist in list");
                }
            }


        },[],other_data)
    };
    $scope.qna_edit_cancel = function(){
        $scope.qna_edit_hide();
        $("#qna_taber .view").click();

    };
    // about_page_videos
    $scope.new_about_page_videos_submit = function () {
        let other_data = {
            form_name:".about_page_videos-add-form",
        };
        Models.request_sender($http,'post',"add_about_page_videos",function (data) {
            if (data.status){
                $scope.about_page_videos.push(data.data);
                Models.notify("New video added");
                $("[type='reset']").click();
                Models.video_player();
            }


        },[],other_data)
    };
    $scope.about_page_videos_delete = function ($event) {
        $event.preventDefault();
        $event.stopImmediatePropagation();
        let id = $($event.target).closest(".video-item").attr("data-id");
        Models.confirm(function () {
            Models.request_sender($http,"other","deleter",function (response) {
                if (response.status){
                    let index = Models.index_number($scope.about_page_videos,"id",id);
                    if (index !== -1){
                        $scope.about_page_videos.splice(index,1);
                    }

                    $timeout(function () {
                        $(window).resize();
                    });

                }
            },["'about_page_videos'","'"+id+"'"]);
        })

    };
    $scope.about_page_videos_edit_show = function(){
        $("#about_page_videos_taber .edit").removeClass("uk-disabled").click();
        $scope.edit_switch = 1;
        $(".about_page_videos-edit-form [name='title']").val($scope.edit_content.title);
        $(".about_page_videos-edit-form [name='category']").val($scope.edit_content.category);
        $(".about_page_videos-edit-form [name='source_key']").val($scope.edit_content.source_key).change();
        $timeout(function () {
            Models.init_requirement();
        });


    };
    $scope.about_page_videos_edit_hide = function(){
        $("#about_page_videos_taber .edit").addClass("uk-disabled");
        $scope.edit_switch = 0;
    };
    $scope.about_page_videos_edit = function ($event) {
        $event.preventDefault();
        $event.stopImmediatePropagation();
        let id = $($event.target).closest(".video-item").attr("data-id");
        let filter_content = Models.filter_in_array($scope.about_page_videos,{id:id});
        if (filter_content){
            $scope.edit_content = filter_content;
        }
        $scope.about_page_videos_edit_show();
    };
    $scope.edit_about_page_videos_submit = function () {
        let other_data = {
            form_name:".about_page_videos-edit-form",
            data:{
                id:$scope.edit_content.id,
                edit:true,
            }
        };
        Models.request_sender($http,'update',"edit_about_page_videos",function (data) {
            if (data.status){
                Models.notify("video updated");
                let index = Models.index_number($scope.about_page_videos,"id",data.id);
                if (index !== -1){
                    $scope.about_page_videos[index]['title'] = data.data.title;
                    $scope.about_page_videos[index]['category'] = data.data.category;
                    $scope.about_page_videos[index]['source_key'] = data.data.source_key;
                }
                else{
                    Models.notify("about_page_videos info not exist in list");
                }
            }


        },[],other_data)
    };
    $scope.about_page_videos_edit_cancel = function(){
        $scope.about_page_videos_edit_hide();
        $("#about_page_videos_taber .view").click();

    };
    $("#page_content").on("paste change",".video-source-key",function () {
        let video_source = $(this).val();
        let iframe_embed = 'https://www.youtube.com/embed/' + video_source + '?rel=0';
        $("#preview_video_player iframe").attr('src',iframe_embed);
    });
    // feature
    $scope.feature_edit_cancel = function(){
        $scope.feature_edit_hide();
        $("#feature_taber .view").click();

    };
    $scope.feature_edit = function ($event) {
        let id = $($event.target).closest(".gallery_grid_item").find("[data-image-id]").attr("data-image-id");
        let filter_content = Models.filter_in_array($scope.features,{id:id});
        if (filter_content){
            $scope.edit_content = filter_content;
        }
        $scope.feature_edit_show();
    };
    $scope.edit_feature_submit = function () {
        let other_data = {
            form_name:".feature-edit-form",
            data:{
                id:$scope.edit_content.id,
                before_image:$scope.edit_content.image,
                edit:true,
            }
        };
        Models.request_sender($http,'update',"edit_feature",function (data) {
            if (data.status){
                Models.notify("Feature updated");
                let index = Models.index_number($scope.features,"id",data.id);
                if (index !== -1){
                    $scope.features[index]['heading'] = data.data.heading;
                    $scope.features[index]['description'] = data.data.description;
                    $scope.features[index]['image'] = data.data.image;
                }
                else{
                    Models.notify("Feature info not exist in list");
                }
            }


        },[],other_data)
    };
    /// teams
    $scope.new_team_submit = function () {
        let other_data = {
            form_name:".team-add-form",
        };
        Models.request_sender($http,'post',"add_team",function (data) {
            if (data.status){
                $scope.teams.push(data.data);
                Models.notify("New team member added");
                $("[type='reset']").click();
            }
        },[],other_data)
    };
    $scope.team_delete = function ($event) {
        let id = $($event.target).closest(".team-item").attr("data-id");
        Models.confirm(function () {
            Models.request_sender($http,"other","deleter",function (response) {
                if (response.status){
                    let index = Models.index_number($scope.teams,"id",id);
                    if (index !== -1){
                        $scope.teams.splice(index,1);
                    }
                    $timeout(function () {
                        $(window).resize();
                    });

                }
            },["'teams'","'"+id+"'"]);
        })

    };
    $scope.team_edit_show = function(){
        $("#team_taber .edit").removeClass("uk-disabled").click();
        $scope.edit_switch = 1;
        $(".team-edit-form [name='name']").val($scope.edit_content.name);
        $(".team-edit-form [name='description']").val($scope.edit_content.description);
        $(".team-edit-form [name='image']").attr("data-default-file",$scope.edit_content.image);
        $(".team-edit-form [name='email']").val($scope.edit_content.email);
        $(".team-edit-form [name='mobile']").val($scope.edit_content.mobile);
        let display_field = $scope.edit_content.display_field;
        $(".team-edit-form .display-fields [value='"+display_field+"']").iCheck("check");
        let dropify_input = $(".team-edit-form .image");
        let main_input = dropify_input.find("input[name='image']");
        dropify_input.empty();
        dropify_input.html(main_input);

        $timeout(function () {
            let designation_selector = $(".edit-designation-tag-chooser select").get(0);
            if (designation_selector.selectize !== undefined){
                designation_selector.selectize.destroy();
                $(".edit-designation-tag-chooser").removeClass("active");
            }

            Models.init_requirement();
            Models.dropify();
            let options = {
                type:"team_member_designation",
                class_name:".edit-designation-tag-chooser",
                default_value:$scope.edit_content.designation
            };
            Models.tag_chooser($http,$scope,function (element) {

            },options);
            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            },290);
        });

    };
    $scope.team_edit_hide = function(){
        $("#team_taber .edit").addClass("uk-disabled");
        $scope.edit_switch = 0;
    };
    $scope.team_edit_cancel = function(){
        $scope.team_edit_hide();
        $("#team_taber .view").click();

    };
    $scope.team_edit = function ($event) {
        let id = $($event.target).closest(".team-item").attr("data-id");
        let filter_content = Models.filter_in_array($scope.teams,{id:id});
        if (filter_content){
            $scope.edit_content = filter_content;
        }
        $scope.team_edit_show();
    };
    $scope.edit_team_submit = function () {
        let other_data = {
            form_name:".team-edit-form",
            data:{
                id:$scope.edit_content.id,
                before_image:$scope.edit_content.image,
                edit:true,
            }
        };
        Models.request_sender($http,'update',"edit_team",function (data) {
            if (data.status){
                Models.notify("Team member updated");
                let index = Models.index_number($scope.teams,"id",data.id);
                if (index !== -1){
                    $scope.teams[index] = data.data;
                }
                else{
                    Models.notify("team info not exist in list");
                }
            }


        },[],other_data)
    };


    $("#tabs_1").on("change.uk.tab",function (event,active) {
        let tab_name = active.find("a").text();

        if (tab_name === "Features"){
            if (!feature_condition){
                $("#feature_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.feature_edit_hide();

                    }
                });
                feature_condition = true;
            }
        }

        else if (tab_name === "Teams"){
            if (!teams_condition){
                $("#team_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.team_edit_hide();

                    }
                });
                teams_condition = true;
            }
        }
        else if (tab_name === "QNA"){
            if (!qna_condition){
                $("#qna_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.qna_edit_hide();

                    }
                });
                qna_condition = true;
            }
        }
        else if (tab_name === "Videos"){
            if (!about_page_videos_condition){
                $("#about_page_videos_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.about_page_videos_edit_hide();

                    }
                });
                about_page_videos_condition = true;
            }

        }
        
        else if (tab_name === "Price plans"){
            if (!price_plan_condition){
                $("#price_plan_taber").on("change.uk.tab",function (event,active) {
                    let sub_tab_name = active.find("a").text();
                    if (sub_tab_name !== "Edit"){
                        $scope.price_plan_edit_hide();

                    }
                });
                price_plan_condition = true;
            }
        }



    });
    

}]);

// item view
app.controller("pos_print",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let order_id = $routeParams.order_id;
    let width = 400;
    $scope.pos_width = "width:" + width + "px;margin:auto";
    Models.get_basic_info($http,$rootScope,function () {

        let print_setting = Models.software_setting_by_key("pos_print_width",$rootScope);
        if (print_setting){
            let active_width = print_setting.active;
            width = Number(print_setting[active_width]);
            if (width > 0){
                $scope.pos_width = "width:" + width + "px;margin:auto";
            }
        }
        $scope.doc_type = "invoice";
        $scope.document_sub_type = "cash_sale";
        $scope.software_info = Models.software_info($rootScope);
        Models.get_document($http,$scope,order_id,function (document) {
            $scope.document = document;
        });
    });


}]);

//add business_category
app.controller("add_business_category",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        /// get settings model
        Models.request_sender($http,"get","software_info",function (settings_model) {
            let model = [];
            let settings_format = Models.settings_format();
            for (let key in settings_format){
                model.push({
                    key:key,
                    name:Models.readable_text(key),
                    structure:settings_format[key],
                    info:settings_model[key]
                });
            }
            let template = $(".settings-template").html();
            if (template !== undefined){
                $(".settings").html(Models.compiler(template,model));
            }

            Models.custom_selectize(".account-map-selectize",{
                onInitialize:function () {
                    let that = this;
                    Models.get_save_accounts_maps($rootScope,function (items) {
                        for (let item_info of items){
                            item_info.label = item_info.name;
                            item_info.value = item_info.id;
                            that.addOption(item_info);
                        }
                        if (!items.length){
                            Models.request_sender($http,"get","accounts_maps",function (data) {
                                // console.log(data);
                                if (data.find_data !== undefined){
                                    $rootScope.save_accounts_maps = data.find_data;
                                    for (let item_info of data.find_data){
                                        item_info.label = item_info.name;
                                        item_info.value = item_info.id;
                                        that.addOption(item_info);
                                    }
                                }

                            });
                        }
                    });
                },
                onType:function (value) {
                    let that = this;
                    if (!that.currentResults.total){
                        let other_option = {

                        };
                        Models.request_sender($http,"get","accounts_maps",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                $rootScope.save_accounts_maps = data.find_data;
                                for (let item_info of data.find_data){
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.id;
                                    that.addOption(item_info);
                                }
                                that.refreshOptions();
                            }

                        },["'"+value+"'"],other_option);
                    }

                },

            });
            Models.init_requirement();
        },[true]);

        $scope.submit = function () {
            let other_data = {
                form_name:".add-business-category"
            };

            let settings_data = {};
            $(".setting-model-block").each(function () {
                let block = $(this);
                let block_data = 0;
                let data_type = block.attr("data-type");
                let data_key = block.attr("data-key");
                if (data_type === "json"){
                    let setting_object = {};
                    block.find(".json-key-line").each(function () {
                        let key_line_elem = $(this).find(".uk-form-row");
                        let line_key = key_line_elem.find("input").attr("name");
                        let key_type = key_line_elem.attr("data-type");
                        let key_value = "";
                        if (key_type === "input"){
                            key_value = key_line_elem.find("input[type='text']").val();
                        }
                        else if(key_type === "switch"){
                            let checkbox = key_line_elem.find("input[type='checkbox']");
                            key_value = checkbox.prop("checked");
                            if (key_value){
                                key_value = 1;
                            }
                            else{
                                key_value = 0;
                            }
                        }
                        else if(key_type === "radios"){
                            let checkbox = key_line_elem.find("input[type='radio'][name='"+data_key+"']:checked");
                            key_value = checkbox.val();
                        }

                        if (key_type === "radios"){
                            setting_object.active = key_value;
                        }
                        else{
                            setting_object[line_key] = key_value;
                        }


                    });
                    block_data = setting_object;
                }
                else if(data_type === "switch"){
                    let checkbox_elem = block.find("input[type='checkbox']");
                    let value = checkbox_elem.prop("checked");
                    if (value){
                        value = 1;
                    }
                    else{
                        value = 0;
                    }
                    block_data = value;
                }
                settings_data[data_key] = block_data;

                
            });
            other_data.data = {
                settings:JSON.stringify(settings_data)
            };
            Models.request_sender($http,'post',"add_business_category",function (data) {
                // console.log(data);
                if (data.status){
                    let url = "/edit-business-category/"+data.id;
                    Models.add_action(data,$location,url);
                }

            },[],other_data);
        };
    });

}]);

//edit business_category
app.controller("edit_business_category",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        /// get settings model
        Models.request_sender($http,"get","settings_business_category",function (response) {
            let settings_model = {};
            let accounts_map;
            if (response.status){
                settings_model = response.software_info;
                $scope.name = response.name;
                accounts_map = response.accounts_map;

            }
            else{
                Models.notify("Settings not found");
                return;
            }
            let model = [];
            let settings_format = Models.settings_format();
            for (let key in settings_format){
                model.push({
                    key:key,
                    name:Models.readable_text(key),
                    structure:settings_format[key],
                    info:settings_model[key]
                });
            }
            let template = $(".settings-template").html();
            if (template !== undefined){
                $(".settings").html(Models.compiler(template,model));
            }
            Models.custom_selectize(".account-map-selectize",{
                onInitialize:function () {
                    let that = this;
                    Models.get_save_accounts_maps($rootScope,function (items) {
                        for (let item_info of items){
                            item_info.label = item_info.name;
                            item_info.value = item_info.id;
                            that.addOption(item_info);
                        }
                        that.setValue(accounts_map);
                        if (!items.length){
                            Models.request_sender($http,"get","accounts_maps",function (data) {
                                // console.log(data);
                                if (data.find_data !== undefined){
                                    $rootScope.save_accounts_maps = data.find_data;
                                    for (let item_info of data.find_data){
                                        item_info.label = item_info.name;
                                        item_info.value = item_info.id;
                                        that.addOption(item_info);
                                    }
                                    that.setValue(accounts_map);
                                }

                            });
                        }
                    });
                },
                onType:function (value) {
                    let that = this;
                    if (!that.currentResults.total){
                        let other_option = {

                        };
                        Models.request_sender($http,"get","accounts_maps",function (data) {
                            // console.log(data);
                            if (data.find_data !== undefined){
                                $rootScope.save_accounts_maps = data.find_data;
                                for (let item_info of data.find_data){
                                    item_info.label = item_info.name;
                                    item_info.value = item_info.id;
                                    that.addOption(item_info);
                                }
                                that.refreshOptions();
                                that.setValue(accounts_map);
                            }

                        },["'"+value+"'"],other_option);
                    }

                },

            });
            Models.init_requirement();
        },["'"+id+"'"]);

        $scope.submit = function () {
            let other_data = {
                form_name:".edit-business-category"
            };

            let settings_data = {};
            $(".setting-model-block").each(function () {
                let block = $(this);
                let block_data = 0;
                let data_type = block.attr("data-type");
                let data_key = block.attr("data-key");
                if (data_type === "json"){
                    let setting_object = {};
                    block.find(".json-key-line").each(function () {
                        let key_line_elem = $(this).find(".uk-form-row");
                        let line_key = key_line_elem.find("input").attr("name");
                        let key_type = key_line_elem.attr("data-type");
                        let key_value = "";
                        if (key_type === "input"){
                            key_value = key_line_elem.find("input[type='text']").val();
                        }
                        else if(key_type === "switch"){
                            let checkbox = key_line_elem.find("input[type='checkbox']");
                            key_value = checkbox.prop("checked");
                            if (key_value){
                                key_value = 1;
                            }
                            else{
                                key_value = 0;
                            }
                        }
                        else if(key_type === "radios"){
                            let checkbox = key_line_elem.find("input[type='radio'][name='"+data_key+"']:checked");
                            key_value = checkbox.val();
                        }

                        if (key_type === "radios"){
                            setting_object.active = key_value;
                        }
                        else{
                            setting_object[line_key] = key_value;
                        }


                    });
                    block_data = setting_object;
                }
                else if(data_type === "switch"){
                    let checkbox_elem = block.find("input[type='checkbox']");
                    let value = checkbox_elem.prop("checked");
                    if (value){
                        value = 1;
                    }
                    else{
                        value = 0;
                    }
                    block_data = value;
                }
                settings_data[data_key] = block_data;


            });
            other_data.data = {
                settings:JSON.stringify(settings_data),
                edit:true,
                id:id
            };
            Models.request_sender($http,'update',"edit_business_category",function (data) {
                // console.log(data);
                if (data.status){
                    Models.notify("Change has been saved");
                }

            },[],other_data);
        };
    });

}]);

//add account map
app.controller("add_accounts_map",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.custom_selectize(".accounts-categories-selectize",{
                onInitialize:function () {
                    let instance = this;
                    Models.request_sender($http,"get","accounts_categories",function (response) {
                        if (response.find_data !== undefined){
                            for(let item of response.find_data){
                                item.label = item.name;
                                item.value = item.id;
                                instance.addOption(item);
                            }

                        }
                    });
                }
            });
            Models.init_requirement();
        });
        $scope.submit = function () {
            let other_data = {
                form_name:".add-account-map"
            };

            Models.request_sender($http,'post',"add_accounts_map",function (data) {
                // console.log(data);
                if (data.status){
                    let url = "/edit-accounts-map/"+data.id;
                    Models.add_action(data,$location,url);
                }

            },[],other_data);
        };
    });

}]);
//add account category
app.controller("add_accounts_category",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();
        });
        $scope.submit = function () {
            let other_data = {
                form_name:".add-accounts-category"
            };

            Models.request_sender($http,'post',"add_accounts_category",function (data) {
                // console.log(data);
                if (data.status){
                    let url = "/edit-accounts-category/"+data.id;
                    Models.add_action(data,$location,url);
                }

            },[],other_data);
        };
    });

}]);

//edit account map
app.controller("edit_accounts_map",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        /// get settings model
        Models.request_sender($http,"get","accounts_map_info",function (response) {
            $scope.map_info = response;
            $timeout(function () {
                Models.custom_selectize(".accounts-categories-selectize",{
                    onInitialize:function () {
                        let instance = this;
                        Models.request_sender($http,"get","accounts_categories",function (response) {
                            if (response.find_data !== undefined){
                                for(let item of response.find_data){
                                    item.label = item.name;
                                    item.value = item.id;
                                    instance.addOption(item);
                                }
                                instance.setValue($scope.map_info.accounts_category);
                            }
                        });
                    }
                });

                Models.init_requirement();
            });

        },["'"+id+"'"]);

        $scope.submit = function () {
            let other_data = {
                form_name:".edit-account-map"
            };

            other_data.data = {
                edit:true,
                id:id
            };
            Models.request_sender($http,'update',"edit_accounts_map",function (data) {
                // console.log(data);
                if (data.status){
                    Models.notify("Change has been saved");
                }

            },[],other_data);
        };
    });

}]);

//edit accounts category
app.controller("edit_accounts_category",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        /// get settings model
        Models.request_sender($http,"get","accounts_category_info",function (response) {
            $scope.category_info = response;
            $timeout(function () {
                Models.init_requirement();
            });

        },["'"+id+"'"]);

        $scope.submit = function () {
            let other_data = {
                form_name:".edit-accounts-category"
            };

            other_data.data = {
                edit:true,
                id:id
            };
            Models.request_sender($http,'update',"edit_accounts_category",function (data) {
                // console.log(data);
                if (data.status){
                    Models.notify("Change has been saved");
                }

            },[],other_data);
        };
    });

}]);

//Chart of accounts
app.controller("chart_of_accounts",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let accounts_map_id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        if (accounts_map_id === undefined){
            let default_accounts_map = Models.software_setting_by_key("accounts_map",$rootScope);
            if (default_accounts_map){
                $location.path("chart-of-accounts/"+default_accounts_map);
                return;
            }
        }
        /// get accounts source parents
        Models.request_sender($http,"get","accounts_map_info",function (accounts_map_info) {
            $scope.map_info = accounts_map_info;
            if (accounts_map_info.id !== undefined){
                Models.get_account_source_parents($http,$rootScope,accounts_map_id,function (parents_data) {
                    let template = $(".chart-of-account-template").html();
                    if (template !== undefined){
                        let output = Models.compiler(template,parents_data);
                        $(".chart-of-accounts-content").html(output);
                        $("#chart_of_accounts_tabs").on("change.uk.tab",function (event,active_item) {
                            let parent_id = $(active_item).attr("data-id");
                            Models.request_sender($http,"get","account_source_childes",function (response) {
                                if (response.find_data !== undefined){
                                    for (let item of response.find_data){
                                        item.add_new_option = 0;
                                        item.additional_field_switch = 0;
                                        if (item.parent_name.toLowerCase() === 'income' || item.parent_name.toLowerCase() === 'expenses'){
                                            item.add_new_option = 1;
                                            if (item.name.toLowerCase() === 'income' || item.name.toLowerCase() === 'cost of goods sold' || item.name.toLowerCase() === 'expense'){
                                                item.add_new_option = 0;
                                            }
                                        }
                                        else if(item.parent_name.toLowerCase() === 'assets' && item.name.toLowerCase() === 'bank and cash'){
                                            item.add_new_option = 1;
                                        }
                                        else if(item.parent_name.toLowerCase() === 'liabilities' && item.name.toLowerCase() === 'sales taxes'){
                                            item.add_new_option = 1;
                                            item.additional_field_switch = 1;
                                        }

                                    }

                                    let sub_category_template = $(".sub-category-template").html();
                                    if (sub_category_template !== undefined){
                                        let sub_category_output = Models.compiler(sub_category_template,response.find_data);
                                        $("#chart_of_accounts_content li[data-id='"+parent_id+"']").html(sub_category_output);
                                        /// if bank and cash

                                        for (let child of response.find_data){
                                            let parent_id = child.id;
                                            let extra_type = null;
                                            if (child.name === "Bank and cash"){
                                                extra_type = "Bank and cash";
                                            }
                                            Models.request_sender($http,"get","account_source_childes",function (response) {
                                                // console.log(response.find_data);
                                                if (response.find_data !== undefined){
                                                    let grand_child_template = $(".grand-child-template").html();
                                                    if (grand_child_template !== undefined){
                                                        let grand_child_output = Models.compiler(grand_child_template,response.find_data);
                                                        $("#chart_of_accounts_content .sub-category [data-id='"+parent_id+"']").html(grand_child_output);
                                                        for(let account of response.find_data){
                                                            let account_id = account.id;
                                                            let child_element = $("[data-grand-child-id='"+account_id+"']");
                                                            child_element.find(".account-info").data("account_info",account);
                                                        }

                                                    }
                                                }
                                            },["'"+parent_id+"'","'"+extra_type+"'"]);
                                        }

                                    }
                                }
                            },["'"+parent_id+"'"]);
                        });
                        $("#page_content").on("click",".add-new-account-button",function () {
                            $(this).addClass("uk-hidden");
                            let form = $(this).next(".new-account-source-form").removeClass("uk-hidden");
                            if (form.find(".bank-cash-selectize").length){
                                Models.custom_selectize(".bank-cash-selectize",{
                                    onInitialize:function () {
                                        let that = this;
                                        Models.get_bank_cash_types($http,$rootScope,function (data) {
                                            for(let item of data){
                                                let new_object = {
                                                    label: item.name,
                                                    value:item.label
                                                };
                                                that.addOption(new_object);
                                            }
                                        })
                                    }
                                });
                            }
                            altair_uikit.reinitialize_grid_margin();
                            Models.init_requirement();

                        });
                        $("#page_content").on("click",".cancel-button",function () {
                            let form = $(this).closest(".new-account-source-form").addClass("uk-hidden");
                            $(form).prev(".add-new-account-button").removeClass("uk-hidden");
                        });



                        $("#page_content").on('submit',".new-account-source-form",function (e) {
                            e.preventDefault();
                            let parent_id = $(this).closest(".sub-category").attr("data-sub-category-id");
                            let other = {
                                form_name:this,
                                data:{
                                    parent_id: parent_id
                                }
                            };
                            Models.request_sender($http,"post","accounts_type_add_from_chart_of_account",function (response) {
                                // console.log(response);
                                if (response.status){
                                    Models.notify("New account saved");
                                    $(".cancel-button").click();

                                    let grand_child_template = $(".grand-child-template").html();
                                    if (grand_child_template !== undefined){
                                        let grand_child_output = Models.compiler(grand_child_template,[response.new_account_data]);
                                        let parent_container = $("#chart_of_accounts_content .sub-category [data-id='"+parent_id+"']");
                                        parent_container.append(grand_child_output);
                                        parent_container.find(".empty-message").remove();


                                    }

                                }
                            },["'"+accounts_map_id+"'"],other);
                        });

                        $("#page_content").on("click",".edit-c-account-source",function () {
                            $(".grand-child").removeClass("active");
                            let item_area = $(this).closest(".grand-child");
                            let parent_category_element = item_area.closest(".sub-category");
                            let sub_category_name = parent_category_element.find(".sub-category-name").text();

                            item_area.addClass("active");
                            let account_id = item_area.attr("data-grand-child-id");
                            Models.request_sender($http,"get","account_source_info",function (account_info) {
                                if (account_info.id !== undefined){
                                    if (account_info.parent_name.toLowerCase() === 'sales taxes' && account_info.grand_parent_name.toLowerCase() === 'liabilities'){
                                        account_info.additional_field_switch = 1;
                                    }
                                    item_area.data("account_info",account_info);
                                    let template = $(".account-type-edit-content").html();
                                    if (template !== undefined){
                                        let output = Models.compiler(template,account_info);
                                        item_area.find(".edit-content-area").html(output);

                                        if (item_area.find(".edit-content-area .bank-cash-selectize").length){
                                            Models.custom_selectize(".bank-cash-selectize",{
                                                onInitialize:function () {
                                                    let that = this;
                                                    Models.get_bank_cash_types($http,$rootScope,function (data) {
                                                        for(let item of data){
                                                            let new_object = {
                                                                label: item.name,
                                                                value:item.label
                                                            };
                                                            that.addOption(new_object);
                                                        }
                                                        that.setValue(account_info.bank_type);
                                                    })
                                                }
                                            });
                                        }

                                        Models.init_requirement();
                                        altair_uikit.reinitialize_grid_margin();
                                    }
                                }
                                else{
                                    Models.notify("Account info not found");
                                }
                            },["'"+account_id+"'"]);

                        });
                        $("#page_content").on("click",".edit-cancel-button",function () {
                            let item_area = $(this).closest(".grand-child");
                            item_area.removeClass("active");
                            item_area.find(".edit-content-area").empty()
                        });
                        $("#page_content").on("submit",".edit-account-source-form",function (e) {
                            e.preventDefault();
                            let item_area = $(this).closest(".grand-child");
                            let before_data = item_area.data("account_info");
                            let id = before_data.id;
                            let other = {
                                form_name:$(this),
                                data:{
                                    id:id,
                                    source_type:"account",
                                    parent_id:before_data.parent_id,
                                    parent_name:before_data.parent_name,
                                    accounts_category:before_data.category_id,
                                    icon:before_data.source_icon,
                                }
                            };
                            Models.request_sender($http,"update","edit_map_source",function (response) {
                                if (response.status){
                                    item_area.find(".account-info .account-name").html(response.data.name);
                                    item_area.find(".account-info .account-comment").html(response.data.comment);
                                    Models.notify("Changed has been saved");
                                    $(".edit-account-source-form .edit-cancel-button").click();


                                }
                            },[],other);
                        });


                    }

                })
            }
        },["'"+accounts_map_id+"'"]);

    });

}]);

//domain adjustment
app.controller("domain_adjustment",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.custom_selectize(".sub-domain-selectize",{
            searchField: ['label','value','company_name'],

            onInitialize:function () {
                let that = this;
                Models.get_save_sub_domains($rootScope,function (data) {
                    let sub_domains = data;
                    if (!sub_domains.length){
                        let value = "";
                        Models.request_sender($http,"get","estimate_sub_domains",function (data) {
                            if (data.find_data !== undefined){
                                for (let sub_domain_info of data.find_data){
                                    $rootScope.save_sub_domains.push(sub_domain_info);
                                    sub_domain_info.label = sub_domain_info.sub_domain;
                                    sub_domain_info.value = sub_domain_info.id;
                                    that.addOption(sub_domain_info);
                                }
                            }

                        },["'"+value+"'"]);
                    }
                    else{
                        for (let domain_info of sub_domains){
                            domain_info.label = domain_info.sub_domain;
                            domain_info.value = domain_info.id;
                            that.addOption(domain_info);
                        }
                    }

                });
            },
            onType:function (value) {
                let that = this;
                let instance = this;
                let user_id = "";
                if (!that.currentResults.total){
                    Models.request_sender($http,"get","estimate_sub_domains",function (data) {
                        if (data.find_data !== undefined){
                            for (let sub_domain_info of data.find_data){
                                $rootScope.save_sub_domains.push(sub_domain_info);
                                sub_domain_info.label = sub_domain_info.sub_domain;
                                sub_domain_info.value = sub_domain_info.id;
                                that.addOption(sub_domain_info);
                            }
                            that.refreshOptions();
                        }

                    },["'"+value+"'"]);
                }

            },
            render: {
                option: function(data, escape) {
                    return  '<div class="option">' +
                        '' + escape(data.label) +
                        '<span class="uk-display-block select-option-helper">' + escape(data.company_name) + '</span>' +
                        '</div>';
                },
                item: function(data, escape) {
                    return '<div class="item">' +
                        '' + escape(data.label) +
                        '<span class="uk-display-block select-option-helper">' + escape(data.company_name) + '</span>' +
                        '</div>';
                }
            },
            onChange:function (value) {
                let instance = this;
                let options = Models.get_list_from_selectize(this);
                let filter = Models.filter_in_array(options,{
                    value:value
                });
                let domain_field = $("[name='domain']");
                domain_field.val("");
                if (filter){
                    domain_field.val(filter.domain);
                }
                Models.init_requirement();

            }
        });
        Models.init_requirement();
        $scope.submit = function () {
            let others = {
                form_name:".domain-adjust",
            };

            Models.request_sender($http,"update","domain_adjustment",function (data) {
                if (data.status){
                    Models.notify("Done");
                    let id = data.id;
                    let index = Models.index_number($rootScope.save_sub_domains,"id",id);
                    if (index !== -1){
                        $rootScope.save_sub_domains[index].domain = data.domain;
                    }
                }
            },[],others);
        };
    });

}]);

//balance sheet template adjustment
app.controller("balance_sheet_template_adjustment",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","balance_sheet_template",function (data) {
            let template = data.balance_sheet_template;
            let categories = [];
            let main_heads = ['assets','liabilities','equity'];
            for (let head of main_heads){
                let filter = Models.filter_in_array(template,{parent:head},true);
                let readable_name_of_head = Models.readable_text(head);
                let category = {
                    head_name: readable_name_of_head,
                    head_label:head,
                    fields:[]
                };
                if (filter){
                    for (let filed of filter){
                        let keys_of_fields = Object.keys(filed);
                        let category_name = keys_of_fields[1];
                        category.fields.push({
                            name:Models.readable_text(category_name),
                            label:category_name,
                            account_ids:filed[category_name].join(",")
                        })
                    }
                }
                categories.push(category);
            }
            $scope.categories = categories;
            $timeout(function () {
                Models.init_requirement();
                Models.custom_selectize(".accounts-selectize",{
                    optgroupField:"category_name",
                    searchField:["label","category_name"],
                    options:[

                    ],
                    plugins: {
                        'remove_button': {
                            label: ''
                        }
                    },
                    onInitialize:function () {
                        let that = this;
                        Models.get_document_save_receipt_items($http,$rootScope,function (data_list) {
                            let groups = [''];
                            for (let item_info of data_list){
                                let new_option = {
                                    label:item_info.name,
                                    value:item_info.id,
                                    category_name:item_info.parent_name,

                                };
                                that.addOption(new_option);
                                groups.push(item_info.parent_name);

                            }
                            groups = Models.unique_array(groups);
                            for (let group_name of groups){
                                that.addOptionGroup(group_name,{
                                    value:group_name,
                                    label:group_name,
                                });
                            }
                            let default_values = $(that.$input).attr("data-value").split(",");
                            for (let value of default_values){
                                that.addItem(value);
                            }
                        });
                    },
                    onChange:function () {
                        Models.selectize_height_reinitialized(this);
                    }
                })
            });
        });
        $scope.submit = function () {
            let others = {
                form_name:".balance_sheet_template_adjustment",
            };

            Models.request_sender($http,"update","balance_sheet_template_adjustment",function (data) {
                if (data.status){
                    Models.notify("Done");
                    let id = data.id;
                    let index = Models.index_number($rootScope.save_sub_domains,"id",id);
                    if (index !== -1){
                        $rootScope.save_sub_domains[index].domain = data.domain;
                    }
                }
            },[],others);
        };
    });

}]);

//cash flow template adjustment
app.controller("cash_flow_template_adjustment",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","cash_flow_template",function (data) {
            let template = data.cash_flow_template;
            let categories = [];
            let main_heads = ['operating_activities','investing_activities','financing_activities'];
            for (let head of main_heads){
                let filter = Models.filter_in_array(template,{parent:head},true);
                let readable_name_of_head = Models.readable_text(head);
                let category = {
                    head_name: readable_name_of_head,
                    head_label:head,
                    fields:[]
                };
                if (filter){
                    for (let filed of filter){
                        let keys_of_fields = Object.keys(filed);
                        let category_name = keys_of_fields[1];
                        category.fields.push({
                            name:Models.readable_text(category_name),
                            label:category_name,
                            flow_type:filed.flow_type,
                            account_ids:filed[category_name].join(",")
                        })
                    }
                }
                categories.push(category);
            }
            $scope.categories = categories;
            $timeout(function () {
                Models.init_requirement();
                Models.custom_selectize(".accounts-selectize",{
                    optgroupField:"category_name",
                    searchField:["label","category_name"],
                    options:[

                    ],
                    plugins: {
                        'remove_button': {
                            label: ''
                        }
                    },
                    onInitialize:function () {
                        let that = this;
                        Models.get_document_save_receipt_items($http,$rootScope,function (data_list) {
                            let groups = [''];
                            for (let item_info of data_list){
                                let new_option = {
                                    label:item_info.name,
                                    value:item_info.id,
                                    category_name:item_info.parent_name,

                                };
                                that.addOption(new_option);
                                groups.push(item_info.parent_name);

                            }
                            groups = Models.unique_array(groups);
                            for (let group_name of groups){
                                that.addOptionGroup(group_name,{
                                    value:group_name,
                                    label:group_name,
                                });
                            }
                            let default_values = $(that.$input).attr("data-value").split(",");
                            for (let value of default_values){
                                that.addItem(value);
                            }
                        });
                    },
                    onChange:function () {
                        Models.selectize_height_reinitialized(this);
                    }
                });
            });
        });
        $scope.submit = function () {
            let others = {
                form_name:".cash_flow_template_adjustment",
            };

            Models.request_sender($http,"update","cash_flow_template_adjustment",function (data) {
                if (data.status){
                    Models.notify("Done");
                    let id = data.id;
                    let index = Models.index_number($rootScope.save_sub_domains,"id",id);
                    if (index !== -1){
                        $rootScope.save_sub_domains[index].domain = data.domain;
                    }
                }
            },[],others);
        };
    });

}]);

// Add new dynamic page
app.controller("add_dynamic_page",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let main_domain = Models.main_domain($rootScope);
        let site_protocol = Models.site_protocol($rootScope);
        let page_link = site_protocol + "://" + main_domain+"/about/page/";
        $scope.page_link = page_link;
        let ck_instance_1 = null;
        $timeout(function () {
            let editor = Models.ck_editor_init("big");
            editor.init({
                element:"content_maker",
                onInit:function (instance) {
                    ck_instance_1 = instance;
                },
            });
            altair_md.card_fullscreen();

            Models.init_requirement();

        });

        $("#page_content").on("change keyup blur input","[name='name']",function () {
            let this_value = $(this).val();
            this_value = this_value.toLowerCase();
            this_value = this_value.replace(/[^\w\s-]+/gi, '');
            this_value = this_value.replace(/[\s]+/gi,"-");
            let label_field = $("[name='label']");
            label_field.val(this_value);
            altair_md.update_input(label_field);
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".dynamic-page-form",
                data:{

                }
            };
            other_data.data.content = ck_instance_1.getData();
            Models.request_sender($http,'post',"add_dynamic_page",function (data) {
                if (data.status){
                    $location.path("/edit-dynamic-page/"+data.id);
                    Models.add_action(data,$location);
                }

            },[],other_data)
        };
    });


}]);

// edit dynamic page
app.controller("edit_dynamic_page",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let id = $routeParams.id;

    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let main_domain = Models.main_domain($rootScope);
        let site_protocol = Models.site_protocol($rootScope);
        let page_link = site_protocol + "://" + main_domain+"/about/page/";
        $scope.page_link = page_link;
        let ck_instance_1 = null;
        Models.request_sender($http,"get","dynamic_page_info",function (page_info) {
            if (page_info.id !== undefined){
                $scope.page_info = page_info;
                $timeout(function () {
                    let editor = Models.ck_editor_init("big");
                    editor.init({
                        element:"content_maker",
                        onInit:function (instance) {
                            ck_instance_1 = instance;
                        },
                    });
                    altair_md.card_fullscreen();

                    Models.init_requirement();

                });
            }
            else{
                Models.notify("Page info not found");
            }

        },["'"+id+"'"]);

        $("#page_content").on("change keyup blur input","[name='name']",function () {
            let this_value = $(this).val();
            this_value = this_value.toLowerCase();
            this_value = this_value.replace(/[^\w\s-]+/gi, '');
            this_value = this_value.replace(/[\s]+/gi,"-");
            let label_field = $("[name='label']");
            label_field.val(this_value);
            altair_md.update_input(label_field);
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".dynamic-page-form",
                data:{
                    "id": id,
                    "edit": true
                }
            };
            other_data.data.content = ck_instance_1.getData();
            Models.request_sender($http,'update',"edit_dynamic_page",function (data) {
                if (data.status){
                    // $location.path("/edit-dynamic-page/"+data.id);
                    Models.add_action(data,$location);
                }

            },[],other_data)
        };
    });


}]);

// Add video
app.controller("add_new_video",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {

        $timeout(function () {
            Models.init_requirement();
            let options = {
                type:"video_page",
            };
            Models.tag_chooser($http,$scope,function (element) {

            },options);
        });

        $("#page_content").on("paste change","[name='source_key']",function () {
            let video_source = $(this).val();
            let iframe_embed = 'https://www.youtube.com/embed/' + video_source + '?rel=0';
            $("#video_player iframe").attr('src',iframe_embed);
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".video-form",
                data:{

                }
            };

            Models.request_sender($http,'post',"add_video",function (data) {
                if (data.status){
                    $location.path("/edit-video/"+data.id);
                    Models.add_action(data,$location);
                }

            },[],other_data)
        };
    });


}]);
// Add video
app.controller("edit_video",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        Models.request_sender($http,"get","video_info",function (video_info) {
            $scope.video_info = video_info;
            $timeout(function () {
                Models.init_requirement();
                let options = {
                    type:"video_page",
                    default_value: $scope.video_info.page
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options);
                $("[name='source_key']").change();
            });
        },["'"+id+"'"])

        $("#page_content").on("paste change","[name='source_key']",function () {
            let video_source = $(this).val();
            let iframe_embed = 'https://www.youtube.com/embed/' + video_source + '?rel=0';
            $("#video_player iframe").attr('src',iframe_embed);
        });

        $scope.submit = function () {
            let other_data = {
                form_name:".video-form",
                data:{
                    id:id,
                    edit:true
                }
            };

            Models.request_sender($http,'update',"edit_video",function (data) {
                if (data.status){
                    // $location.path("/edit-video/"+data.id);
                    Models.add_action(data,$location);
                }

            },[],other_data)
        };
    });


}]);


// data tables
app.controller("data_table",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        let branch_id = basic_info.logged_branch_id;
        $scope.columnDefs = [];
        $scope.order = [];
        if (Models.offline_switch && Number(offline_switch)) {
            $(window).bind('online', function () {
                /// auto data sync when navigator is online
                let offline_settings = Models.user_setting_by_key("offline", $rootScope);
                if (offline_settings) {
                    if (Models.logged_user_id($rootScope) && Number(offline_settings.active)) {
                        $route.reload();
                    }
                }
            });
        }

        let page_name = Models.page_name($location);
        if (page_name === "items"){
            $scope.query_data = {
            };
            $scope.page_title = "Items";
            $scope.collection_name = "items";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".item-action").html();
                        let logged_user_type = Models.logged_user_type($rootScope);
                        data.logged_user_type = logged_user_type;
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                }
            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Item name"
                },
                {
                    label:"brand_name",
                    name:"Brand name"
                },
                {
                    label:"model_number",
                    name:"Model number"
                },


                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "vendors"){

            $scope.query_data = {
                "sql":"where  customer_vendors.user_id like :user_type",
                "sql_data": {
                    ":user_type": Models.id_type("vendor",$rootScope)+"%"
                },
            };
            $scope.page_title = "Vendors";
            $scope.collection_name = "customer_vendors";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let id_type = Models.id_type_name(data.user_id,$rootScope);
                        data.user_type = id_type;
                        let html = $(".customer-vendor-action").html();
                        let logged_user_type = Models.logged_user_type($rootScope);
                        data.logged_user_type = logged_user_type;
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                }
            ];
            $scope.table_columns_format = [
                {
                    label:"company_name",
                    name:"Company name"
                },
                {
                    label:"name",
                    name:"Contact person"
                },
                {
                    label:"member_id",
                    name:"Member id"
                },
                {
                    label:"mobile",
                    name:"Mobile"
                },

                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }

        else if (page_name === "customers"){

            $scope.query_data = {
                "sql":"where customer_vendors.user_id like :user_type",
                "sql_data": {
                    ":user_type": Models.id_type("customer",$rootScope)+"%"
                },
            };
            $scope.page_title = "Customers";
            $scope.collection_name = "customer_vendors";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let id_type = Models.id_type_name(data.user_id,$rootScope);
                        data.user_type = id_type;
                        let html = $(".customer-vendor-action").html();
                        let logged_user_type = Models.logged_user_type($rootScope);
                        data.logged_user_type = logged_user_type;
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                }
            ];
            $scope.table_columns_format = [
                {
                    label:"company_name",
                    name:"Company name"
                },
                {
                    label:"name",
                    name:"Contact person"
                },
                {
                    label:"sales_person_name",
                    name:"Sales person"
                },

                {
                    label:"member_id",
                    name:"Member id"
                },
                {
                    label:"mobile",
                    name:"Mobile"
                },
                {
                    label:"area",
                    name:"Location"
                },


                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "companies"){

            $scope.query_data = {
                "sql":"where customer_vendors.user_id like :user_type",
                "sql_data": {
                    ":user_type": Models.id_type("customer",$rootScope)+"%"
                },
                "companies": true
            };
            $scope.page_title = "Companies";
            $scope.collection_name = "customer_vendors";
            $scope.columnDefs = [
                {
                    targets:4,
                    render:function (data) {
                        let html = $(".db-update-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                },
                {
                    targets:5,
                    render:function (data) {
                        let html = $(".company-activity").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                },

                {
                    targets:3,
                    render:function (data,type,row) {
                        let link_type = null;
                        if (row.referrer_member_id){
                            let user_type = Models.id_type_name(row.referrer_user_id,$rootScope);
                            if (user_type === "customer"){
                                link_type = "company";
                            }
                            else{
                                link_type = "profile";
                            }
                        }
                        row.link_type = link_type;
                        let html = $(".referrer-link").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:0,
                    render:function (data,type,row) {
                        let main_domain = Models.main_domain($rootScope);
                        let site_protocol = Models.site_protocol($rootScope);
                        let company_link = site_protocol + "://" + row.sub_domain + "." + main_domain;
                        row.company_link = company_link;
                        let html = $(".company-link").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                },
                {
                    targets:-1,
                    render:function (data) {
                        let id_type = Models.id_type_name(data.user_id,$rootScope);
                        data.user_type = id_type;
                        let html = $(".company-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                }


            ];
            if (!Models.connection){
                $scope.columnDefs.push({
                    targets:2,
                    orderable:false
                });
                $scope.columnDefs.push({
                    targets:6,
                    orderable:false
                });

            }
            $scope.table_columns_format = [
                {
                    label:"company_name",
                    name:"Company name"
                },
                {
                    label:"mobile",
                    name:"Phone"
                },
                {
                    label:"date_of_registration",
                    name:"Date of reg"
                },
                {
                    label:"referrer_mobile",
                    name:"Ref phone"
                },
                {
                    label:"database_update",
                    name:"DB update"
                },


                {
                    label:"active",
                    name:"Status"
                },
                {
                    label:"business_category_name",
                    name:"Business category"
                },

                {
                    label:null,
                    name:"Action"
                },


            ];
        }
        else if (page_name === "raw-items"){
            $scope.query_data = {};
            $scope.page_title = "Raw items";
            $scope.collection_name = "raw_items";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".raw-item-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                }
            ];
            $scope.table_columns_format = [
                {
                    label:"item_name",
                    name:"Item name"
                },
                {
                    label:"item_code",
                    name:"Item code"
                },
                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "bank-reconciliations"){
            $scope.query_data = {
                bank_reconciliation:true
            };
            $scope.page_title = "Bank reconciliations";
            $scope.collection_name = "payment_requests";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".payment-request-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:-3,
                    render:function (data) {
                        let status = Number(data);
                        let result = "Pending";
                        if (status === 1){
                            result = "Honored";
                        }
                        if (status === 3){
                            result = "Canceled";
                        }
                        return data = result;

                    },
                },
                {
                    targets:0,
                    render:function (data,type,row) {
                        let html = $(".payment-request-sender").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    }
                },



            ];
            $scope.table_columns_format = [
                {
                    label:"sender_name",
                    name:"To"
                },
                {
                    label:"bank_name",
                    name:"Bank name"
                },
                {
                    label:"amount",
                    name:"Amount."
                },

                {
                    label:"check_date",
                    name:"Check date"
                },
                {
                    label:"transaction_number",
                    name:"Transaction number"
                },
                {
                    label:"note",
                    name:"Note"
                },
                {
                    label:"active",
                    name:"Status"
                },
                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "mobile-bank-reconciliations"){
            $scope.query_data = {
                mobile_bank_reconciliation:true
            };
            $scope.page_title = "Mobile bank reconciliations";
            $scope.collection_name = "payment_requests";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".payment-request-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:-3,
                    render:function (data) {
                        let status = Number(data);
                        let result = "Pending";
                        if (status === 1){
                            result = "Honored";
                        }
                        if (status === 3){
                            result = "Canceled";
                        }
                        return data = result;

                    },
                },
                {
                    targets:0,
                    render:function (data,type,row) {
                        let html = $(".payment-request-sender").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                    orderable:false
                },



            ];
            $scope.table_columns_format = [
                {
                    label:"sender_name",
                    name:"To"
                },
                {
                    label:"bank_name",
                    name:"Bank name"
                },
                {
                    label:"amount",
                    name:"Amount."
                },
                {
                    label:"transaction_number",
                    name:"Transaction number"
                },
                {
                    label:"note",
                    name:"Note"
                },
                {
                    label:"active",
                    name:"Status"
                },
                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "recognition-slips"){
            $scope.query_data = {
                // mobile_bank_reconciliation:true
            };
            $scope.page_title = "Stock recognitions";
            $scope.collection_name = "recognition_slips";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".stock-recognition-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:-3,
                    render:function (data) {
                        let status = Number(data);
                        let result = "Pending";
                        if (status === 1){
                            result = "Honored";
                        }
                        if (status === 3){
                            result = "Canceled";
                        }
                        return data = result;

                    },
                },
                {
                    targets:0,
                    render:function (data,type,row) {
                        let html = $(".payment-request-sender").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                    orderable:false
                },



            ];
            $scope.table_columns_format = [
                {
                    label:"sender_name",
                    name:"To"
                },
                {
                    label:"warehouse_name",
                    name:"Warehouse name"
                },
                {
                    label:"member_id",
                    name:"Recognition id"
                },
                {
                    label:"active",
                    name:"Status"
                },
                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }

        else if (page_name === "bank-cashes"){
            $scope.query_data = {

            };
            $scope.page_title = "Bank cashes";
            $scope.collection_name = "bank_cashes";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".bank-cash-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },

                {
                    label:"balance",
                    name:"Balance"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "transports"){
            $scope.query_data = {
            };
            $scope.page_title = "Transports";
            $scope.collection_name = "transports";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".transport-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Vichle title"
                },

                {
                    label:"model",
                    name:"Model"
                },
                {
                    label:"number",
                    name:"Number"
                },


                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "branch-items"){
            $scope.query_data = {
                add_to_branch:true
            };
            $scope.page_title = "Delivery center items";
            $scope.collection_name = "items";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".item-add-action-template").html();
                            html = Models.compiler(html,data);
                        return html;
                    },
                    orderable:false
                },
                {
                    targets:3,
                    render:function (data,type,row) {
                        let html = $(".item-price-template").html();
                        html = Models.compiler(html,row);
                        return html;
                    },
                    orderable:false
                },
                {
                    targets:0,
                    render:function (data,type,row) {
                        let html = $(".item-view-link").html();
                        html = Models.compiler(html,row);
                        return html;
                    },
                },

                {
                    targets:4,
                    render:function (data,type,row) {
                        let html = $(".item-amount-template").html();
                        return html;
                    },
                    orderable:false
                },

                {
                    targets:5,
                    render:function (data,type,row) {
                        let html = $(".item-unit-template").html();
                            html = Models.compiler(html,row);
                        return html;
                    },
                    orderable:false
                },

                {
                    targets:6,
                    render:function (data,type,row) {
                        let date = moment().format("YYYY-MM-DD");
                        let html = $(".item-date-template").html();
                        let template = Models.compiler(html,{date:date});
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:7,
                    render:function (data,type,row) {
                        if (row.stock){
                            return "Added";
                        }

                    },
                    orderable:false
                },
                {
                    targets:8,
                    render:function (data,type,row) {
                        if (row.stock){
                            let stock = row.stock;
                            let unit_name = row.unit_name;
                            let bangla_switch = Models.bangla_switch();
                            if (bangla_switch){
                                stock = Models.number_conversion(stock,"e2b");
                            }
                            return stock +" "+ unit_name;
                        }
                    },
                    orderable:false
                },



            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Item name"
                },
                {
                    label:"brand_name",
                    name:"Brand"
                },
                {
                    label:"model_number",
                    name:"Model number"
                },


                {
                    label:null,
                    name:"price"
                },
                {
                    label:null,
                    name:"Quantity"
                },
                {
                    label:null,
                    name:"Unit"
                },
                {
                    label:null,
                    name:"Date"
                },
                {
                    label:null,
                    name:"Status"
                },
                {
                    label:null,
                    name:"Stock"
                },

                {
                    label:null,
                    name:""
                },

            ];
        }
        else if (page_name === "warehouse-items"){

            $scope.query_data = {
                add_to_ware_house:true
            };

            if ($routeParams.ware_house_id !== undefined){
                $scope.query_data.ware_house_id = $routeParams.ware_house_id;
            }

            $scope.page_title = "Warehouse items";
            $scope.collection_name = "items";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".item-add-action-template").html();
                            html = Models.compiler(html,data);
                        return html;
                    },
                    orderable:false
                },
                {
                    targets:1,
                    render:function (data,type,row) {
                        let html = $(".item-price-template").html();
                        html = Models.compiler(html,row);
                        return html;
                    },
                    orderable:false
                },
                {
                    targets:0,
                    render:function (data,type,row) {
                        let html = $(".item-view-link").html();
                        html = Models.compiler(html,row);
                        return html;
                    },
                },

                {
                    targets:2,
                    render:function (data,type,row) {
                        let html = $(".item-amount-template").html();
                        return html;
                    },
                    orderable:false
                },

                {
                    targets:3,
                    render:function (data,type,row) {
                        let html = $(".item-unit-template").html();
                            html = Models.compiler(html,row);
                        return html;
                    },
                    orderable:false
                },

                {
                    targets:4,
                    render:function (data,type,row) {
                        let date = moment().format("YYYY-MM-DD");
                        let html = $(".item-date-template").html();
                        let template = Models.compiler(html,{date:date});
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:5,
                    render:function (data,type,row) {
                        if (row.stock){
                            return "Added";
                        }

                    },
                    orderable:false
                },
                {
                    targets:6,
                    render:function (data,type,row) {
                        if (row.stock){
                            let stock = row.stock;
                            let unit_name = row.unit_name;
                            let bangla_switch = Models.bangla_switch();
                            if (bangla_switch){
                                stock = Models.number_conversion(stock,"e2b");
                            }
                            return stock +" "+ unit_name;
                        }
                    },
                    orderable:false
                },



            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Item name"
                },

                {
                    label:null,
                    name:"price"
                },
                {
                    label:null,
                    name:"Amount"
                },
                {
                    label:null,
                    name:"Unit"
                },
                {
                    label:null,
                    name:"Date"
                },
                {
                    label:null,
                    name:"Status"
                },
                {
                    label:null,
                    name:"Stock"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:""
                },

            ];
        }

        else if (page_name === "branch-bank-cashes"){
            $scope.query_data = {
                branch_permission:true
            };
            $scope.page_title = "Branch bank cashes";
            $scope.collection_name = "bank_cashes";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        // console.log(data);
                        let html = $(".bank-cash-permission").html();
                            html = Models.compiler(html,data);
                        return html;
                    },
                    orderable:false
                },

            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Bank name"
                },
                {
                    label:"account_number",
                    name:"Account number"
                },


                {
                    label:"balance",
                    name:"Balance"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:""
                },

            ];
        }
        else if (page_name === "special-items"){
            $scope.query_data = {
            };
            $scope.page_title = "Special items";
            $scope.collection_name = "special_items";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".special-item-action").html();
                            html = Models.compiler(html,data);
                        return html;
                    },
                    orderable:false
                },




            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "reports"){
            $scope.query_data = {};
            $scope.page_title = "Reports";
            $scope.collection_name = "reports";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".report-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },

                // {
                //     label:"source_name",
                //     name:"Source name"
                // },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "sms-logs"){
            $scope.query_data = {};
            $scope.page_title = "SMS logs";
            $scope.collection_name = "sms_reports";
            $scope.columnDefs = [
                {
                    targets:4,
                    render:function (data) {
                        let html = $(".status-template").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                },
                {
                    targets:3,
                    render:function (data,type,row) {
                        let html = $(".read-more").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                },

                {
                    targets:1,
                    render:function (data) {
                        return Models.readable_text(data);
                    },
                },

            ];
            $scope.table_columns_format = [
                {
                    label:"user_name",
                    name:"Customer"
                },
                {
                    label:"type",
                    name:"Type"
                },
                {
                    label:"amount",
                    name:"Amount"
                },
                {
                    label:"message",
                    name:"Message"
                },

                {
                    label:"status",
                    name:"Status"
                },




                {
                    label:"time",
                    name:"Time"
                },

            ];
        }
        else if (page_name === "dynamic-report-templates"){
            $scope.query_data = {};
            $scope.page_title = "Dynamic report templates";
            $scope.collection_name = "dynamic_report_templates";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".dynamic-report-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];
            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "business-categories"){
            $scope.query_data = {};
            $scope.page_title = "Business categories";
            $scope.collection_name = "business_categories";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".business-category-action-template").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];

            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "accounts-maps"){
            $scope.query_data = {};
            $scope.page_title = "Accounts maps";
            $scope.collection_name = "accounts_maps";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".accounts-map-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];

            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "accounts-categories"){
            $scope.query_data = {};
            $scope.page_title = "Accounts categories";
            $scope.collection_name = "accounts_categories";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".accounts-category-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];

            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "home" || page_name === "dashboard" || page_name === "" ){

            $scope.query_data = {
            };
            $scope.page_title = "Documents flow";
            $scope.collection_name = "documents";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let date_string = moment(data).format('h:mm:ss a');
                        return date_string;
                    },
                },
                {
                    targets:4,
                    render:function (data,type,row) {
                        let html = $(".document-status-template").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:3,
                    render:function (data) {
                        let currency = Models.software_setting_by_key("currency",$rootScope);
                        let amount =  data + " "+ currency;
                        if (data){
                            data = amount;
                        }
                        return data;

                    },
                    orderable:false
                },

                {
                    targets:0,
                    render:function (data,type,row) {
                        let html = $(".document-link").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                    orderable:false
                },


            ];
            $scope.table_columns_format = [
                {
                    label:"member_id",
                    name:"Document id"
                },
                {
                    label:"type_option_name",
                    name:"Type"
                },
                {
                    label:"sales_person_name",
                    name:"Person"
                },
                {
                    label:"net_payable_amount",
                    name:"Amount"
                },



                {
                    label:"payment_status",
                    name:"Status"
                },
                {
                    label:"time",
                    name:"Time"
                },

            ];
        }

        else if (page_name === "domain-adjustment"){
            $scope.query_data = {
            };
            $scope.page_title = "Sub domains";
            $scope.collection_name = "sub_domains";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".sub-domain-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                }
            ];
            $scope.table_columns_format = [
                {
                    label:"sub_domain",
                    name:"Sub domain"
                },

                {
                    label:"time",
                    name:"Time"
                },

                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "appointments"){
            $scope.query_data = {};
            $scope.page_title = "Appointments";
            $scope.collection_name = "custom_software_appointments";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".appointment-request-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:-2,
                    render:function (data) {
                        let status = Number(data);
                        let result = "Pending";
                        if (status === 1){
                            result = "Done";
                        }
                        if (status === 3){
                            result = "Canceled";
                        }
                        return data = result;

                    },
                }
            ];

            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },
                {
                    label:"company_name",
                    name:"Company name"
                },
                {
                    label:"mobile",
                    name:"Mobile"
                },
                {
                    label:"address",
                    name:"Address"
                },

                {
                    label:"meeting_time_start",
                    name:"Start time"
                },
                {
                    label:"meeting_time_end",
                    name:"End time"
                },
                {
                    label:"active",
                    name:"Status"
                },


                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "registration-requests"){
            $scope.query_data = {};
            $scope.page_title = "Registration requests";
            $scope.collection_name = "otp_tokens";
            $scope.columnDefs = [
                {
                    targets:0,
                    render:function (data,type,row) {
                        let result = data;
                        if (data.length === 10){
                            result = "0"+result;
                        }
                        return result;

                    },
                },
                {
                    targets:-1,
                    render:function (data) {
                        let main_domain = Models.main_domain($rootScope);
                        let site_protocol = Models.site_protocol($rootScope);
                        let share_link = site_protocol + "://" + main_domain + "/about/registration/"+data.token;
                        let html = $(".registration-link-copy").html();
                        let template = Handlebars.compile(html)(share_link);
                        return template;
                    },
                    orderable:false
                },
                {
                    targets:2,
                    render:function (data,type,row) {
                        let status = Number(data);
                        let result = "Expired";
                        if (status === 1){
                            result = "In progress";
                        }
                        else if (row.user_id){
                            result = "Complete";
                        }
                        return result;

                    },
                },
                {
                    targets:3,
                    render:function (data,type,row) {
                        let status = Number(row.active);
                        let result = "Expired";
                        if (status === 1){
                            result = "In progress";
                        }
                        else if (row.user_id){
                            result = "Complete";
                        }
                        row.status = result;

                        let html = $(".registration-progress").html();
                        let template = Handlebars.compile(html)(row);
                        return template;
                    },
                    orderable:false
                }

            ];

            $scope.table_columns_format = [
                {
                    label:"mobile",
                    name:"Mobile"
                },
                {
                    label:"expire",
                    name:"Expire"
                },
                {
                    label:"active",
                    name:"Status"
                },
                {
                    label:null,
                    name:"Progress"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "dynamic-page-manager"){
            $scope.query_data = {};
            $scope.page_title = "Dynamic page manager";
            $scope.collection_name = "dynamic_pages";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".dynamic-page-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },

                {
                    targets:-3,
                    render:function (data,type,row) {
                        let html = $(".about-dynamic-page-status").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                }

            ];

            $scope.table_columns_format = [
                {
                    label:"name",
                    name:"Name"
                },
                {
                    label:"label",
                    name:"Label"
                },
                {
                    label:"title",
                    name:"title"
                },
                {
                    label:"description",
                    name:"description"
                },

                {
                    label:"active",
                    name:"Status"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }
        else if (page_name === "video-manager"){
            $scope.query_data = {};
            $scope.page_title = "Video manager";
            $scope.collection_name = "page_videos";
            $scope.columnDefs = [
                {
                    targets:-1,
                    render:function (data) {
                        let html = $(".page-video-action").html();
                        let template = Handlebars.compile(html)(data);
                        return template;
                    },
                    orderable:false
                },
            ];

            $scope.table_columns_format = [
                {
                    label:"title",
                    name:"Title"
                },
                {
                    label:"page_name",
                    name:"Page"
                },
                {
                    label:"category",
                    name:"Category"
                },
                {
                    label:"source_key",
                    name:"Source key"
                },

                {
                    label:"time",
                    name:"Time"
                },
                {
                    label:null,
                    name:"Action"
                },

            ];
        }


        // make table required format
        $scope.column_format = [];
        let i = 0;
        for(let item of $scope.table_columns_format){
            let ob = {
                data:item.label
            };
            if (item.label === null){
                ob.defaultContent = "";
            }
            // if label is time sortable by time assign
            if (Models.connection) {
                if (item.label === "time" || item.label === "date_of_registration") {
                    $scope.order = [[i, 'desc']]
                }
            }
            if (!Models.connection){
                if (item.label === "time"){
                    $scope.order = [[i,'desc']]
                }
            }

            $scope.column_format.push(ob);
            i++;
        }
        let data = {
            "columns": "*",
            "sql":"",
            "sql_data": {},
            "table_name":$scope.collection_name,
            "data_table":true
        };

        Object.assign(data,$scope.query_data);
        let data_object = Models.retrive_request_object("request_data_list()");
        data_object['query_data']=JSON.stringify(data);
        // console.log(data_object);
        // let form_data = Models.form_data_maker("",data_object);
        $timeout(function () {
            let options = {
                "processing": true,
                "serverSide": true,
                "ajax":{
                    url:"request",
                    data:data_object,
                },
                "columns":$scope.column_format,
                "columnDefs":$scope.columnDefs,
                "order":$scope.order,
                pressExport:function (e, dt, node, config) {
                    let params = dt.ajax.params();
                    let options = {
                        table_name:$scope.collection_name,
                        limit:0,
                        skip:params.start,
                        data:{
                            title:$scope.page_title,
                        },
                    };
                    // if (params.order){
                    //     let order_column = params.order[0];
                    //     let order_column_name = params.columns[order_column.column].data;
                    //     let order_dir = order_column.dir;
                    //     options.data.order_column = order_column_name;
                    //     options.data.order_dir = order_dir;
                    // }

                    Models.export_data_from_data_table($http,options);
                },
                onTableInit:function (table) {

                    let button_template = $(".add-button").html();
                    let button_list = Models.list_of_add_buttons();
                    let button_data = Models.filter_in_array(button_list,{label:page_name});
                    if (button_template !== undefined && button_data){
                        let button_html = Models.compiler(button_template,button_data);
                        $(".dt_colVis_buttons .btn-group").append(button_html);
                    }
                    $timeout(function () {
                        $(".dataTables_filter [type='search']").attr("placeholder", "Search...");
                    },500);

                    if (page_name === 'warehouse-items'){
                        let template = $(".ware-house-template").html();
                        if (template !== undefined){
                            $(".dt_colVis_buttons").append(template);
                            Models.custom_selectize(".ware-house-selectize",{
                                onInitialize:function () {
                                    let instance = this;
                                    Models.request_sender($http,"get","ware_houses",function (response) {
                                        if (response.find_data !== undefined){
                                            let i = 0;
                                            for(let item of response.find_data){
                                                instance.addOption({
                                                    label:item.name,
                                                    value:item.user_id
                                                });

                                                if ($routeParams.ware_house_id === undefined){
                                                    if(!i){
                                                        instance.setValue(item.user_id,"silent");
                                                    }
                                                }
                                                else{
                                                    instance.setValue($routeParams.ware_house_id,"silent");
                                                }

                                                i++;
                                            }
                                        }
                                    })
                                },
                                onChange:function (value) {
                                    if (value !== ''){
                                        $scope.$apply(function () {
                                            $location.path("/warehouse-items/"+value);
                                        });

                                    }
                                }
                            });
                        }
                    }
                    else if(page_name === 'branch-items'){
                        let button_template = $(".branch-item-display-template").html();
                        $(".dt_colVis_buttons .btn-group").append(button_template);

                        let columns_numbers = [3,4,5,6,9];
                        function columns_visible(){
                            for(let column_number of columns_numbers){
                                table.column(column_number).visible(true);
                            }
                        }
                        function columns_disable(){
                            for(let column_number of columns_numbers){
                                table.column(column_number).visible(false);
                            }
                        }
                        columns_disable();
                        $("#page_content").on("click",".view-mode",function () {
                            columns_disable();
                        });
                        $("#page_content").on("click",".input-mode",function () {
                            columns_visible();
                        });




                    }
                    else if(page_name === 'home' || page_name === 'dashboard' || page_name === '' ){
                        let button_template = $(".full-screen-action").html();
                        $(".dt_colVis_buttons").append(button_template);
                        altair_helpers.full_screen("#table_full_screen_toggle",".documents-flow-table #page_content_inner");
                        let table_load_interval;
                        function table_load_on() {
                            table_load_interval = setInterval(function () {
                                table.draw();
                            },10000);
                            Models.intervals.push({
                                key:"dashboard_documents_table",
                                id:table_load_interval
                            });
                        }
                        function table_load_off(){
                            clearInterval(table_load_interval);
                        }
                        table_load_on();
                        $("#page_content").on("mouseover",".documents-flow-table #page_content_inner",function () {

                            table_load_off();
                        });
                        $("#page_content").on("mouseout",".documents-flow-table #page_content_inner",function () {
                            table_load_on();
                        });



                    }


                }
            };
            if (!Models.connection){
                options.ajax = function(data,callback,settings){
                    let skip = data.start;
                    let limit = data.length;
                    let keyword = data.search.value;
                    let order = data.order;
                    let columns = data.columns;
                    Models.set_offline_connection($rootScope,function (offline_connection) {
                        if (page_name === "items"){
                            let query = {
                                from:"items",
                                limit:limit,
                                skip:skip,
                                where:{
                                    active:{
                                        "<": 2
                                    }
                                }
                            };
                            let count_query = {
                                from:"items",
                                where:{
                                    active:{
                                        "<": 2
                                    }
                                }
                            };

                            if (keyword !== ""){
                                query.where.name = {
                                    like:"%"+keyword+"%"
                                };

                                count_query.where.name = {
                                    like:"%"+keyword+"%"
                                };
                            }
                            if (order.length){
                                let order_data = order[0];
                                let column_detail = columns[order_data.column];
                                if (column_detail !== undefined){
                                    query.order = {
                                        by:column_detail.data,
                                        type:order_data.dir
                                    }
                                }
                                else{
                                    Models.notify("Column detail undefined");
                                }
                            }

                            offline_connection.count(count_query).then(function (total) {
                                offline_connection.select(query).then(function (result) {
                                    let data_object = {
                                        draw:data.draw,
                                        recordsTotal:total,
                                        recordsFiltered:total,
                                        data:result
                                    };
                                    callback(data_object);
                                }).catch(function (error) {
                                    Models.notify(error.message);
                                });
                            }).catch(function (error) {
                                Models.notify(error.message);
                            });

                        }
                        else if (page_name === "customers" || page_name === "companies"){
                            let query = {
                                from:"customer_vendors",
                                limit:limit,
                                skip:skip,
                                where:{
                                    active:{
                                        "<": 2
                                    }
                                }
                            };
                            let count_query = {
                                from:"customer_vendors",
                                where:{
                                    active:{
                                        "<": 2
                                    }
                                }
                            };

                            if (keyword !== ""){
                                query.where.name = {
                                    like:"%"+keyword+"%"
                                };

                                count_query.where.name = {
                                    like:"%"+keyword+"%"
                                };
                            }
                            if (order.length){
                                let order_data = order[0];
                                let column_detail = columns[order_data.column];
                                if (column_detail !== undefined){
                                    query.order = {
                                        by:column_detail.data,
                                        type:order_data.dir
                                    }
                                }
                                else{
                                    Models.notify("Column detail undefined");
                                }
                            }

                            offline_connection.count(count_query).then(function (total) {
                                offline_connection.select(query).then(function (result) {
                                    let new_results = [];
                                    for (let item of result){
                                        item.date_of_registration = moment(item.time).format("YYYY-MM-DD");
                                        item.referrer_mobile = "offline";
                                        item.referrer_user_id = "offline";
                                        item.referrer_member_id = "offline";
                                        item.business_category_name = "offline";
                                        new_results.push(item);
                                    }
                                    let data_object = {
                                        draw:data.draw,
                                        recordsTotal:total,
                                        recordsFiltered:total,
                                        data:new_results
                                    };
                                    callback(data_object);
                                }).catch(function (error) {
                                    Models.notify(error.message);
                                });
                            }).catch(function (error) {
                                Models.notify(error.message);
                            });

                        }

                        else if (page_name === "branch-items"){

                            let table_1_query = {
                                table:"items",
                                column:'item_id',
                                where:{
                                    active:{
                                        "<": 2
                                    }
                                }
                            };
                            if (keyword !== ""){
                                table_1_query.where.name = {
                                    like:"%"+keyword+"%"
                                }
                            }

                            let join_login_1 = {
                                table1:table_1_query,
                                join:'inner',
                                table2:{
                                    table:'branch_items',
                                    column:'item_id'
                                },
                                nextJoin: {
                                    table: "items",
                                    column: "default_unit_id"
                                }
                            };

                            let join_logic_2 = {
                                table1: join_login_1,
                                join: 'left',
                                table2: {
                                    table: "item_units",
                                    column: "id"
                                }
                            };
                            let query = {
                                from:join_logic_2,
                                limit: limit,
                                skip:skip
                            };
                            let count_query = {
                                from:join_logic_2,
                            };


                            offline_connection.count(count_query).then(function (total) {
                                offline_connection.select(query).then(function (result) {

                                    let results = [];
                                    let item_ids = [];
                                    for (let item_data of result){
                                        let new_result = item_data.branch_items || {};
                                        let item_info = item_data.items;
                                        let unit_info = item_data.item_units;
                                        new_result.name = item_info.name;
                                        new_result.time = item_info.time;
                                        new_result.time = item_info.time;
                                        new_result.unit_name = unit_info.unit_name;
                                        new_result.default_unit_id = item_info.default_unit_id;
                                        new_result.default_unit_id = item_info.default_unit_id;
                                        new_result.item_id = item_info.item_id;
                                        new_result.purchase_price = item_info.purchase_price;
                                        if (!item_data.branch_items){
                                            new_result.average_rate = item_info.purchase_price;
                                        }
                                        results.push(new_result);
                                        item_ids.push(new_result.item_id);
                                    }

                                    /// get units and merge
                                    offline_connection.select({
                                        from:"item_units",
                                        where:{
                                            item_id:{
                                                in:item_ids
                                            }
                                        }
                                    }).then(function (units) {
                                        if (units.length){
                                            let i = 0;
                                            for (let item_id of item_ids){
                                                let filter_units = Models.filter_in_array(units,{item_id:item_id},true);
                                                results[i].units = filter_units;
                                                i++;
                                            }
                                        }
                                        let data_object = {
                                            draw:data.draw,
                                            recordsTotal:total,
                                            recordsFiltered:total,
                                            data:results
                                        };
                                        callback(data_object);

                                    }).catch(function (error) {
                                        Models.notify(error.message);
                                    });


                                }).catch(function (error) {
                                    Models.notify(error.message);
                                });

                            }).catch(function (error) {
                                Models.notify(error.message);
                            });

                        }

                    })
                };
            }



            let table = altair_datatables.dt_tableHeeshab(options);
            if (table !== undefined){
                let container = table.table_container;
                table.on("draw",function (e,dt) {
                    // console.log(dt.json);
                    // let params = table.ajax.params();

                    if ($(".item-unit:visible").length){
                        Models.custom_selectize(".item-unit");
                        altair_md.checkbox_radio();
                    }
                    else if ($(".bank-cash-permission-checkbox:visible").length){
                        Models.init_requirement();
                    }

                    if (page_name === "branch-items" || page_name === "warehouse-items" ){
                        let action_column = container.find("thead tr:first th:last");
                        let mark_template = $(".mark-action-template").html();
                        let footer_action_column = container.find("tfoot tr:first th:last");
                        action_column.html(mark_template);
                        footer_action_column.html(mark_template);
                        let mark_save_button = $(".mark-save-button").html();
                        footer_action_column.append(mark_save_button);
                    }
                    else if (page_name === 'sms-logs'){
                        $timeout(function () {
                            $('.more_content').readmore({
                                speed: 100,
                                collapsedHeight: 40,
                                heightMargin: 16,
                                moreLink: '<a href="#">Read More</a>',
                                lessLink: '<a href="#">Close</a>',
                                embedCSS: true,
                                blockCSS: 'display: block; width: 100%;',
                                startOpen: false,
                                blockProcessed: function() {},
                                beforeToggle: function(){},
                                afterToggle: function(){}
                            });
                        });

                    }

                    if (page_name === "registration-requests"){
                        let clipboard = new ClipboardJS('.copy-btn');
                        clipboard.on('success', function(e) {
                            Models.notify("Copied");
                            e.clearSelection();
                        });

                    }

                    if (Models.is_offline_permission($rootScope) && !Models.connection){
                        setConnected(0);
                    }
                });
                container.on("click",".delete",function () {
                    let row = table.row( $(this).closest("tr") );
                    let data = row.data();
                    let id = data.id;
                    let table_name = $scope.collection_name;
                    let logged_user_type = Models.logged_user_type($rootScope);
                    if (logged_user_type !== "system_designer"){
                        Models.delete_confirm(function () {
                            let form_content = $(".modal-with-delete-reason");
                            let password = form_content.find("[name='password']").val();
                            let reason = form_content.find("[name='reason']").val();
                            let password_confirm_data = {
                                data:{
                                    password:password,
                                    reason:reason,
                                }
                            };
                            Models.request_sender($http,"get","password_checker",function (response) {
                                if (response.status){
                                    Models.request_sender($http,"other","deleter",function (data) {
                                        if (data.status){
                                            let delete_type = "";

                                            if ($scope.collection_name === "items"){
                                                delete_type = "item_delete";
                                            }
                                            else if (page_name === "customers"){
                                                delete_type = "customer_delete";
                                            }
                                            else if (page_name === "vendors"){
                                                delete_type = "vendor_delete";
                                            }

                                            password_confirm_data.data.table_name = table_name;
                                            password_confirm_data.data.affected_id = id;
                                            password_confirm_data.data.delete_type = delete_type;
                                            Models.request_sender($http,"post","add_delete_reason",function (reason_response) {
                                                if(reason_response.status){

                                                }
                                            },[],password_confirm_data);


                                            row.remove().draw(false);
                                            Models.set_offline_connection($rootScope,function (connection) {
                                                connection.remove({
                                                    from:table_name,
                                                    where:{
                                                        id:Number(id)
                                                    }
                                                }).then(function (row_deleted) {

                                                }).catch(function (error) {
                                                    Models.notify(error.message)
                                                });
                                            });
                                        }
                                    },["'"+table_name+"'",id]);
                                }
                            },[],password_confirm_data);

                        },function () {

                        },{onModalShow:function (modal) {
                                $(".modal-with-delete-reason").css({"font-size":"14px"});
                                Models.init_requirement();
                            }});
                    }
                    else{
                        Models.confirm(function () {
                            Models.request_sender($http,"other","deleter",function (data) {
                                if (data.status){
                                    row.remove().draw(false);
                                    Models.set_offline_connection($rootScope,function (connection) {
                                        connection.remove({
                                            from:table_name,
                                            where:{
                                                id:Number(id)
                                            }
                                        }).then(function (row_deleted) {

                                        }).catch(function (error) {
                                            Models.notify(error.message)
                                        });
                                    });
                                }
                            },["'"+table_name+"'",id]);
                        });

                    }


                });
                container.on("click",".mark-all",function () {
                    container.find("tbody .add-item-to-branch").addClass("uk-hidden");
                    container.find("tbody .mark-checkbox").removeClass("uk-hidden");
                    container.find("tbody .mark-checkbox").each(function() {
                        let check_box = $(this).find("input");
                        check_box.iCheck('check');
                    });
                    container.find(".save-marked").removeClass("uk-hidden");
                    container.find(".unmark-all").removeClass("uk-hidden");

                });
                container.on("click",".unmark-all",function () {
                    container.find("tbody .add-item-to-branch").removeClass("uk-hidden");
                    container.find("tbody .mark-checkbox").addClass("uk-hidden");
                    container.find("tbody .mark-checkbox").each(function() {
                        let check_box = $(this).find("input");
                        check_box.iCheck('uncheck');
                    });
                    container.find(".save-marked").addClass("uk-hidden");
                    container.find(".unmark-all").addClass("uk-hidden");

                });
                container.on("click",".save-marked",function () {
                    let form_data = [];
                    container.find("tbody tr").each(function () {
                        let this_row = $(this);
                        let checkbox = this_row.find(".mark-checkbox input").prop("checked");
                        if (checkbox){
                            let price = this_row.find("[name='price']").val();
                            let quantity = this_row.find("[name='quantity']").val();
                            let date = this_row.find("[name='date']").val();
                            let unit = this_row.find(".item-unit").val();
                            let row_data = table.row( this_row ).data();
                            let item_id = row_data.item_id;
                            let branch_item_id = row_data.branch_item_id;
                            let default_unit_id = row_data.default_unit_id;
                            let assign = 0;
                            if (row_data.stock){
                                assign = 1;
                            }
                            form_data = form_data.concat([
                                {
                                    name:"price[]",
                                    value: price
                                },
                                {
                                    name:"quantity[]",
                                    value: quantity
                                },
                                {
                                    name:"date[]",
                                    value: date
                                },
                                {
                                    name:"unit[]",
                                    value: unit
                                },
                                {
                                    name:"item_id[]",
                                    value: item_id
                                },
                                {
                                    name:"assign[]",
                                    value: assign
                                },
                                {
                                    name:"default_unit_id[]",
                                    value: default_unit_id
                                },
                                {
                                    name:"branch_item_id[]",
                                    value: branch_item_id
                                },



                            ])
                        }

                    });
                    let other_options = {
                        data_list:form_data
                    }

                    if (!form_data.length){
                        Models.notify("At least 1 item required");
                        return;
                    }
                    Models.confirm(function () {
                        Models.request_sender($http,"post","add_item_to_branch_multiple",function (response) {
                            if (response.status){
                                Models.notify("Add to store done.");
                                table.draw(false);
                                if (Models.is_offline_permission($rootScope)){
                                    // save the new data into offline database
                                    Models.set_offline_connection($rootScope,function (connection) {
                                        let branch_items = response.offline_branch_items_info;
                                        Models.insert_multiple_offline_data(connection,"branch_items",branch_items,function (status,error) {
                                            if (!status){
                                                Models.notify(error);
                                            }

                                        });


                                    });
                                }
                            }
                            else{
                                Models.notify("Data initiate failed");
                            }
                        },[],other_options);
                    })
                });

                container.on("click",".add-item-to-branch",function () {
                    let this_tr =$(this).closest("tr");
                    let row = table.row( this_tr );
                    Models.confirm(function () {
                        let data = row.data();
                        let item_id = data.item_id;
                        let branch_item_id = data.branch_item_id;
                        let user_item_id = data.user_item_id;
                        let quantity = this_tr.find("[name='quantity']").val();
                        let item_unit = this_tr.find("[name='item_unit']").val();
                        let date = this_tr.find("[name='date']").val();
                        let price = this_tr.find("[name='price']").val();
                        let assign = 0;
                        if (data.stock){
                            assign = 1;
                        }

                        let other_option= {
                            data:{
                                item_id:item_id,
                                quantity:quantity,
                                item_unit:item_unit,
                                date:date,
                                assign:assign,
                                price:price,
                                branch_item_id:branch_item_id
                            }
                        };
                        let request_name = "add_item_to_branch";
                        if (page_name === 'warehouse-items'){
                            request_name = "add_item_to_ware_house";
                            let ware_house_id = $(".ware-house-selectize").val();
                            if (ware_house_id !== ''){
                                other_option.data.ware_house_id = ware_house_id;
                                other_option.data.user_item_id = user_item_id;
                            }
                            else{
                                Models.notify("Select a warehouse");
                                return false;
                            }
                        }
                        Models.request_sender($http,"post",request_name,function (data) {
                            if (data.status){
                                Models.notify("Add to delivery center done.");
                                table.draw(false);
                                if (Models.is_offline_permission($rootScope)){
                                    // save the new data into offline database
                                    Models.set_offline_connection($rootScope,function (connection) {
                                        let prepare_data = {
                                            branch_items: data.offline_branch_item_info,
                                        };

                                        Models.insert_offline_data(connection,prepare_data,function (status,error) {
                                            if (!status){
                                                Models.notify(error);
                                            }

                                        });

                                    });
                                }
                            }
                        },[],other_option);
                    });

                });
                container.on("ifChanged",".bank-cash-permission-checkbox input",function () {
                    let check_box = $(this);
                    let status = check_box.prop("checked");
                    let this_tr =$(this).closest("tr");
                    let row = table.row( this_tr );
                    let data = row.data();
                    if (status){
                        status = 1;
                    }
                    else{
                        status = 0;
                    }
                    let bank_id = data.bank_id;
                    let assign = 0;
                    if (data.branch_id){
                        assign = 1;
                    }
                    let other_option= {
                        data:{
                            bank_id:bank_id,
                            status:status,
                            assign:assign
                        }
                    };

                    Models.request_sender($http,"post","bank_cash_permission",function (data) {
                        if (data.status){
                            Models.notify("Done.");
                            if (Models.is_offline_permission($rootScope)){
                                // save the new data into offline database
                                Models.set_offline_connection($rootScope,function (connection) {
                                    let prepare_data = {
                                        bank_cashes: data.offline_bank_info,
                                    };

                                    Models.insert_offline_data(connection,prepare_data,function (status,error) {
                                        if (!status){
                                            Models.notify(error);
                                        }

                                    });

                                });
                            }
                            // table.draw();
                        }
                    },[],other_option);

                });

                container.on("click",".request-honor,.request-cancel",function () {
                    let activity_type = 1;
                    if ($(this).hasClass("request-cancel")){
                        activity_type = 3;
                    }
                    let row = table.row( $(this).closest("tr") );
                    let data = row.data();
                    Models.confirm(function () {
                        let tb_row = $(this).closest("tr");

                        let request_id = data.id;
                        let other = {
                            data:{
                                request_id:request_id,
                                activity:activity_type
                            }
                        };
                        Models.request_sender($http,"update","change_payment_request_status",function (data) {
                            if (data.status){
                                table.draw(false);
                                Models.insert_invoice_bill_data_by_response_in_offline(data,$rootScope);
                            }

                        },[],other);
                    });



                });
                container.on("click",".appointment-request-honor,.appointment-request-cancel",function () {
                    let activity_type = 1;
                    if ($(this).hasClass("appointment-request-cancel")){
                        activity_type = 3;
                    }
                    let row = table.row( $(this).closest("tr") );
                    let data = row.data();
                    Models.confirm(function () {
                        let tb_row = $(this).closest("tr");

                        let request_id = data.id;
                        let other = {
                            data:{
                                request_id:request_id,
                                activity:activity_type
                            }
                        };
                        Models.request_sender($http,"update","change_appointment_request_status",function (data) {
                            if (data.status){
                                table.draw(false);
                            }

                        },[],other);
                    });



                });

                container.on("click",".db-update",function () {
                    let row = table.row( $(this).closest("tr") );
                    let data = row.data();
                    Models.confirm(function () {
                        let tb_row = $(this).closest("tr");

                        let user_id = data.user_id;
                        Models.request_sender($http,"other","sub_domain_database_update",function (data) {
                            if (data.status){
                                table.draw(false);
                            }

                        },["'"+user_id+"'"]);
                    });



                });
                container.on("click",".switch-site",function () {
                    let row = table.row( $(this).closest("tr") );
                    let data = row.data();
                    let sub_domain = data.sub_domain;
                    Models.request_sender($http,"other","authorize_token_generate",function (response) {
                        if (response.status){
                            let new_window = window.open(data.company_link+"/switch-site/"+response.token,"_blank");
                            new_window.focus();
                        }
                    },["'"+sub_domain+"'"]);
                });



            }

        });
    });

}]);

// POS
app.controller("pos",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.query_data = {
        pos:true
    };
    $scope.collection_name = "branch_items";
    $scope.rows = [];
    $scope.rootScope = $rootScope;
    $scope.layout_type = $routeParams.layout;
    $rootScope.search_switch = true;
    /// mobile pos
    $rootScope.shortcut_important_list_switch = 1;

    $rootScope.search_bar_init = function(){
        $scope.pos_switch = false;
        Models.get_basic_info($http,$rootScope,function (data) {
            $scope.software_info = Models.software_info($rootScope);

            $scope.items_load = function(){
                //// items load
                let sql = "";
                let sql_data = {};
                $scope.query_data.sql = sql;
                $scope.query_data.sql_data = sql_data;
                $scope.query_data.products = true;
                $scope.contact_list_init = function(){
                    Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                        // console.log(data);
                        $timeout(function () {
                            $scope.first_load = true;
                            Models.scroll_finish(".products",function () {
                                $scope.$apply(function () {
                                    $scope.contact_list_load(function () {
                                    });
                                });
                            });

                        });
                    },function () {
                        $scope.first_load = true;
                    })
                };
                $scope.contact_list_load = function(call_back=function () {}){
                    Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                        // console.log(data);
                        call_back(data);
                    })
                };
                Models.total_counter($http,$scope,function (data) {
                    // console.log(data);
                    $scope.total = data.total;
                    $scope.contact_list_init();
                });

                $timeout(function () {
                    altair_main_header.init();
                    Models.init_requirement();
                });

                let joining = 0;
                $rootScope.product_search = function () {
                    let search_value = $(".header_main_search_input").val();
                    let search_sql = "";
                    let search_sql_data = {};
                    if (sql === ""){
                        if (!joining){
                            search_sql = "where items.name like :name";
                        }
                        search_sql_data[":name"] = "%"+search_value+"%";
                    }
                    else{
                        if (!joining){
                            search_sql = " and items.name like :name";
                        }
                        search_sql_data[":name"] = "%"+search_value+"%";
                    }
                    joining = 1;
                    sql = sql+search_sql;
                    Object.assign(sql_data,search_sql_data);
                    $scope.query_data.sql = sql;
                    $scope.query_data.sql_data = sql_data;
                    $scope.rows = [];
                    $scope.skip = 0;
                    $scope.contact_list_load();

                };
            };
            $scope.load_cart =  function(){

                // for cart
                $rootScope.cart_switch = 1;
                $scope.rows = [];
                $scope.cart = [];
                $scope.products_switch = 1;
                let before_item = [];
                let cookies = Cookies.getJSON();
                // console.log(cookies);
                for (let x in cookies){
                    if(x !== 'PHPSESSID' && x !== 'holds' && x !== 'logged_user_id'){
                        before_item.push(x);
                    }
                }
                Models.request_sender($http,"get","cart_items",function (response) {
                    let finds = response.find_data;
                    for (let item of finds){
                        let item_id = item.item_id;
                        let cart_ob = cookies[item_id];
                        item.quantity = cart_ob.quantity;
                        if (item.stock <= 0 && Number(item.stock_trace)){

                        }
                        else{
                            $scope.cart.push(item);
                        }


                    }
                    $scope.calculate();
                    $scope.items_load_switch = 1;
                    $timeout(function () {
                        $scope.items_load();
                    });

                },["'"+before_item+"'"]);

                $scope.add_to_cart = function(item_id,$event=0){
                    if ($event){
                        $event.stopImmediatePropagation();
                    }
                    Models.add_to_cart($rootScope,$scope, item_id);
                    // console.log($scope.products);
                };
                $scope.delete_cart_item = function($index,item_id){
                    $scope.cart.splice($index, 1);
                    Cookies.remove(item_id);
                    $scope.calculate();
                };
                $scope.left_to_cart = function(item_id,$event){
                    $event.stopImmediatePropagation();
                    let index = Models.index_number($scope.cart,"item_id",item_id);
                    let item = $scope.cart[index];
                    let before_quantity = item.quantity;
                    let net_quantity = Number(before_quantity)-1;
                    if(net_quantity > 0 ){
                        Models.add_to_cart($rootScope,$scope, item_id,net_quantity,true);
                    }
                    else{
                        $scope.delete_cart_item(index,item_id);
                    }

                };


                $scope.total_amount = 0;
                $scope.total_item = 0;
                $scope.calculate = function(){
                    let cart_items = $scope.cart;
                    let calculation = Models.invoice_bill_calculation($scope,true,cart_items);
                    let calculate_data = calculation.calculation();
                    $scope.grand_total = calculate_data.grand_total;
                    $scope.actual_total_price = calculate_data.actual_total_price;
                    $scope.total_item = cart_items.length;
                    $scope.net_payable_amount = calculate_data.net_payable_amount;
                    $scope.round_amount = calculate_data.round_amount;
                    $scope.total_vat = calculate_data.total_vat;
                    $scope.discount = calculate_data.discount;
                    $scope.offer_discount = calculate_data.offer_discount;
                    // $('.odometer').html($scope.total_amount);


                    Models.init_requirement();


                };
                $scope.clear_cart = function(){
                    for (let item of $scope.cart){
                        Cookies.remove(item.item_id);
                    }
                    $scope.cart = [];
                    $("[name='discount']").val("");
                    $scope.calculate();
                    Models.init_requirement();
                };

                $scope.hold_rows = [];
                $scope.add_to_hold = function(){
                    let discount = $("[name='discount']").val();
                    let cart_name = $("[name='cart_name']").val();
                    let discount_type = $(".pos-discount-type button.uk-active").attr("data-type");
                    let user_id = $(".cart-user-search").val();
                    let items = {};
                    for(let item of $scope.cart){
                        items[item.item_id] = item.quantity;
                    }
                    let hold_data = {
                        items:items,
                        discount:discount,
                        discount_type:discount_type,
                        user_id: user_id,
                        name:cart_name
                    };
                    let holds = $scope.holds();
                    holds.push(hold_data);
                    Cookies.set("holds",holds);
                    $scope.clear_cart();
                    Models.notify("Added in hold");
                    $scope.hold_rows_details_data();
                    let user_selector_1 = $(".cart-user-search").get(0).selectize;
                    user_selector_1.setValue("");

                };
                $scope.holds = function(){
                    let holds = [];
                    let hold_cookies = Cookies.getJSON("holds");
                    if (hold_cookies !== undefined){
                        holds = hold_cookies;
                    }
                    return holds;
                };

                $scope.hold_rows_details_data = function(){
                    $scope.hold_rows = [];
                    let item_ids = [];
                    let user_ids = [];
                    for (let item of $scope.holds()){
                        item_ids = item_ids.concat(Object.keys(item.items));
                        user_ids.push(item.user_id);
                    }
                    Models.request_sender($http,"get","cart_users",function (response) {
                        let users = response.find_data;

                        Models.request_sender($http,"get","cart_items",function (response) {
                            let finds = response.find_data;
                            for(let item of $scope.holds()){
                                let item_keys = Object.keys(item.items);
                                let items_data = [];
                                for (let item_id of item_keys){
                                    let item_info = Models.filter_in_array(finds,{item_id:item_id});
                                    item_info.quantity = item.items[item_id];
                                    items_data.push(item_info);
                                }
                                item.items_data = items_data;
                                let user_info = Models.filter_in_array(users,{user_id:item.user_id});
                                item.user_info = user_info;
                                $scope.hold_rows.push(item);
                            }


                        },["'"+item_ids+"'"]);



                    },["'"+user_ids+"'"]);


                };

                $scope.hold_rows_details_data();
                $scope.restore_in_cart = function($index){
                    let hold_data = $scope.hold_rows[$index];
                    if (hold_data !== undefined){
                        if (hold_data.user_info){
                            hold_data.user_info.label = hold_data.user_info.name;
                            hold_data.user_info.value = hold_data.user_info.user_id;
                            $(".cart-actions").each(function () {
                                let user_selector = $(this).find(".cart-user-search").get(0).selectize;
                                user_selector.addOption(hold_data.user_info);
                                user_selector.setValue(hold_data.user_info.user_id);
                            });

                        }
                        $timeout(function () {
                            $scope.clear_cart();
                            $("[name='discount']").val(hold_data.discount);
                            $(".pos-discount-type button").removeClass("uk-active");
                            $(".pos-discount-type button[data-type='"+hold_data.discount_type+"']").addClass("uk-active");

                            for(let cart_item of hold_data.items_data){
                                Cookies.set(cart_item.item_id,{"quantity": cart_item.quantity});
                            }
                            $scope.cart = hold_data.items_data;
                            $scope.calculate();
                            Models.init_requirement();
                            let holds = $scope.holds();
                            holds.splice($index,1);
                            Cookies.set("holds",holds);
                            $scope.hold_rows_details_data();
                        });


                    }
                    else{
                        Models.notify("Hold data undefined");
                    }
                };

                //// sales list
                $scope.sales_other = {};
                $scope.sales_function_name = "documents";
                $scope.sales_limit = 10;
                $scope.sales_skip = 0;
                $scope.sales_rows = [];
                $scope.sales_total = 0;
                $scope.sales_other.data = {
                    document_type:"invoice",
                    type_option: "cash_sale"
                };
                // initiate common function
                $scope.sales_load_data = function(call_back=function () {}){
                    Models.sales_load_data_with_limit($http,$scope,$timeout,function (data) {
                        call_back(data);
                    });

                };
                $scope.sales_list_maker = function(call_back,empty_call_back=function () {}){
                    Models.sales_load_data_with_limit_total_counter($http,$scope,function (data) {
                        let total = data.total;
                        $scope.sales_total = total;
                        if (total){
                            $scope.sales_load_data(function (data) {
                                call_back(data);
                            })
                        }
                        else{
                            empty_call_back();
                        }


                    })
                };
                $scope.sales_list_maker(function () {});
                /// document delete
                $("#page_content").on("click",".sale-delete",function () {
                    let document_id = $(this).attr("data-id");
                    $scope.document_sub_type = "cash_sale";
                    let other = {};

                    Models.confirm(function () {
                        Models.request_sender($http,"other","document_deleter",function (data) {
                            if (data.status){
                                let index = Models.index_number($scope.sales_rows,"document_id",document_id);
                                if (index !== -1){
                                    $scope.sales_rows.splice(index,1);
                                }
                                else{
                                    Models.notify("Delete row item not found");
                                }
                                Models.notify("Delete done");
                                Models.document_delete_in_offline_by_response(Number(data.document_row_id),$rootScope);
                            }
                        },["'"+document_id+"'","'"+$scope.document_sub_type+"'"]);
                    });

                });

                $("#page_content").on("click",".user-save",function (e) {
                    e.stopImmediatePropagation();

                    let user_action_parent = $(e.target).closest(".cart-actions");
                    let user_type = "customer";
                    let user_form = user_action_parent.find(".new-user-form");
                    let name_field = user_form.find("[name='name']");
                    let address_line_1_field = user_form.find("[name='address_line_1']");
                    let mobile_field = user_form.find("[name='mobile']");

                    let name = name_field.val();
                    let address_line_1 = address_line_1_field.val();
                    let mobile = mobile_field.val();

                    let other = {
                        data:{
                            name:name,
                            address_line_1:address_line_1,
                            mobile:mobile,
                            active:1,
                            from_pos:1
                        }
                    };

                    Models.request_sender($http,"post","add_customer_vendor",function (data) {
                        if (data.status){
                            Models.insert_customer_data_by_response_in_offline(data,$rootScope);

                            let member_id = data.member_id;
                            let other = {

                            };
                            Models.request_sender($http,"get","customer_vendor_info",function (data) {
                                if (data.user_id !== undefined) {
                                    let user_selectize = user_action_parent.find(".cart-user-search").get(0).selectize;
                                    let user_name = data.name;
                                    data.label = user_name;
                                    data.value = data.user_id;
                                    user_selectize.removeOption(user_name);
                                    user_selectize.addOption(data);
                                    user_selectize.setValue(data.user_id);
                                    name_field.val("");
                                    address_line_1_field.val("");
                                    mobile_field.val("");
                                    user_form.addClass("uk-hidden");

                                    let template = $(".user-template").html();
                                    let compile = Handlebars.compile(template)(data);
                                    user_action_parent.find(".user-info").html(compile);
                                }
                                else{
                                    Models.notify("user info not found");
                                }
                            },["'"+member_id+"'",true]);
                        }

                        // console.log(data);
                    },["'"+user_type+"'"],other);
                });
                $("#page_content").on("click",".user-cancel",function (e) {
                    let user_action_parent = $(e.target).closest(".cart-actions");
                    let user_form = user_action_parent.find(".new-user-form");
                    let user_selectize = user_action_parent.find(".cart-user-search").get(0).selectize;
                    let options = Models.get_list_from_selectize(user_selectize);
                    user_selectize.setValue("");
                    $(".user-info").html("");
                    for (let item of options){
                        let user_id = item.user_id;
                        let value = item.value;
                        if (user_id === undefined){
                            user_selectize.removeOption(value);
                        }
                    }

                    user_form.addClass("uk-hidden");
                });

                $("#page_content").on("show.uk.dropdown",".hold-dropdown",function () {
                    // next hold
                    let total_hold = $scope.holds().length+1;
                    $(".hold-form [name='cart_name']").val("Hold "+total_hold);
                    Models.init_requirement();
                });

                $("#page_content").on("change keyup",".quantity",function () {
                    let quantity = Number($(this).val());
                    let item_id = $(this).closest("tr").attr("data-id");

                    $scope.$apply(function () {
                        $scope.products = $rootScope.products;
                        Models.add_to_cart($rootScope,$scope, item_id,quantity,true);
                    });
                });
                $("#page_content").on("click",".cart .discount-type button",function (e) {
                    $scope.$apply(function () {
                        $scope.calculate();
                    });
                });
                $("#page_content").on("keyup",".cart [name='discount']",function () {
                    $scope.$apply(function () {
                        $scope.calculate();
                    });
                });
                $scope.submit = function($event){
                    let logged_user_type = Models.logged_user_type($rootScope);
                    if (!Models.logged_user_id($rootScope)){
                        Models.notify("Your are not logged yet!. <a href='login'>Login</a> required, if you want to checkout");
                        return;
                    }
                    let cart_actions = $($event.target).closest(".cart-actions");
                    let form = cart_actions.find(".checkout-form");
                    let other = {
                        form_name:form,
                        data:{
                            type_option:"cash_sale",
                            document_sub_type:"cash_sale",
                            document_type:"invoice",
                        }
                    };
                    let bank_id_selectize = cart_actions.find(".payment-method-selectize").get(0).selectize;
                    let options = Models.get_list_from_selectize(bank_id_selectize);
                    let bank_id = bank_id_selectize.getValue();
                    if (bank_id === ""){
                        Models.notify("Select payment method");
                        return;
                    }
                    // get this bank info
                    let bank_info = Models.custom_filter(options,"value",bank_id);
                    if (bank_info !== undefined){
                        let type_name = bank_info.type;
                        other.data.bank_type = type_name;
                        other.data.payment_mode = type_name;
                    }
                    else{
                        Models.notify("Bank type undefined");
                        return ;
                    }

                    let user_selector,user_selectize;
                    let user_id = "";
                    user_selector = cart_actions.find(".cart-user-search");
                    if (user_selector.length){
                        user_selectize = user_selector.get(0).selectize;
                        user_id = user_selectize.getValue();
                        other.data.receiver_id = user_id;
                    }
                    let data_list = [];
                    for (let item of $scope.cart){
                        let rate = item.selling_price;
                        if (item.offer_price > 0){
                            rate = item.offer_price;
                        }
                        data_list = data_list.concat([
                            {
                                name:"item_id[]",
                                value: item.item_id
                            },
                            {
                                name:"rate[]",
                                value: rate
                            },
                            {
                                name:"quantity[]",
                                value: item.quantity
                            },
                            {
                                name:"item_unit[]",
                                value: item.default_unit_id
                            },
                            {
                                name:"commission[]",
                                value: 0
                            },

                        ]);

                    }
                    other.data_list = data_list;
                    let discount = $(".calculation").find("[name='discount']").val();
                    let discount_type = $(".discount-type .uk-active").attr("data-type");
                    other.data.discount = discount;
                    other.data.discount_type = discount_type;
                    $(".pos-payment-button").text("Loading...");
                    $scope.rootScope = $rootScope;
                    Models.request_sender($http,"post","order",function (response) {
                        if(response.status){
                            $(".pos-payment-button").text("Done");
                            $scope.clear_cart();
                            let net_item_stocks = response.stock_updates;
                            for (let item of net_item_stocks){
                                let index = Models.index_number($scope.rows,"item_id",item.item_id);
                                if (index !== -1){
                                    if (Number(item.stock)){
                                        $scope.rows[index].stock = item.stock;
                                    }
                                    else{
                                        $scope.rows.splice(index,1);
                                    }

                                }
                            }
                            // $rootScope.bag_switch();
                            if (user_selector.length){
                                user_selectize.setValue("");
                            }
                            Models.insert_invoice_bill_data_by_response_in_offline(response,$rootScope);

                            let pos_print_active = Models.software_setting_by_key("pos",$rootScope);
                            if (pos_print_active){
                                let document_id = response.data.document_id;
                                let form_data = Models.form_data_maker("",{document_id:document_id});
                                if (Models.connection){
                                    Models.$http($http,form_data,function (data) {
                                        let print_setting = Models.user_setting_by_key("pos_print",$rootScope);
                                        if (typeof data == "object"){
                                            Models.informer(data);
                                        }
                                        else{
                                            if(print_setting){
                                                if (print_setting.printer_type === "mobile_bluetooth"){
                                                    window.location.href = data;
                                                }
                                                else{
                                                    Models.server_response(data);
                                                }

                                            }
                                            else{
                                                Models.notify("Pos print setting not found");
                                            }
                                        }
                                    },true,"pos-print",false);
                                }
                                else{
                                    Models.notify("Done and connection required for pos print");
                                }

                            }
                        }
                        else{
                            $(".pos-payment-button").text("Failed");
                        }
                    },[],other,$scope);
                };
                $scope.payment_method_init = function () {
                    /// payment method
                    if ($(".payment-method-selectize").length){
                        $scope.customer_payments = false;
                        let branch_id = null;
                        let customer_payments = $scope.customer_payments;
                        Models.custom_selectize(".payment-method-selectize",{
                            onInitialize: function () {
                                let selectize = this;
                                Models.get_bank_cashes($http,$rootScope,function (data) {

                                    for (let item of data){
                                        let new_object = new Object();
                                        Object.assign(new_object,item);
                                        if (!item.account_number){
                                            item.account_number = '';
                                        }
                                        if (item.type === "cash"){
                                            new_object.account_number = "";
                                        }
                                        else{
                                            new_object.account_number = "Ac: "+item.account_number;
                                        }

                                        new_object.label = item.name;
                                        new_object.value = item.bank_id;
                                        selectize.addOption(new_object);
                                        if (item.type === "cash"){
                                            selectize.setValue(item.bank_id,"silent");
                                        }


                                    }

                                },branch_id,customer_payments,true);

                            },
                            onChange:function (value) {
                                let instance = this;
                                let bank_reconciliation_checkbox = $("#bank_reconciliation");
                                let mobile_bank_reconciliation_checkbox = $("#mobile_bank_reconciliation");
                                mobile_bank_reconciliation_checkbox.iCheck("uncheck");
                                bank_reconciliation_checkbox.iCheck("uncheck");
                                let reconciliation_required = false;
                                if ($scope.customer_payments){
                                    reconciliation_required = true;
                                }
                                else if ($scope.public_view){
                                    reconciliation_required = true;
                                }

                                let bank_id_selectize = this;
                                let options = Models.get_list_from_selectize(bank_id_selectize);
                                let bank_id = bank_id_selectize.getValue();
                                // get this bank info
                                let bank_info = Models.custom_filter(options,"value",bank_id);
                                if (bank_info !== undefined){
                                    let type_name = bank_info.type;
                                    Models.payment_details_switch(type_name,reconciliation_required);
                                }
                                else{
                                    // Models.notify("Bank type undefined");
                                }
                                let other_payment_select = $("select.payment-method-selectize").not(instance.$input);
                                if (other_payment_select.length){
                                    let other_payment_selectize = other_payment_select.get(0).selectize;
                                    if (bank_info !== undefined){
                                        other_payment_selectize.addOption(bank_info);
                                    }
                                    other_payment_selectize.setValue(value,"silent");
                                }

                                UIkit.dropdown(".pos-payment-button [data-uk-dropdown]",{mode:'click',pos:'bottom-left'}).show();
                                Models.init_requirement();
                                $(".reconciliation-box [name='note']").closest(".uk-width-medium-1-1").addClass("uk-margin-top");

                            },
                            render: {
                                option: function(data, escape) {
                                    return  '<div class="option">' +
                                        '' + escape(data.name) +
                                        '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                        '</div>';
                                },
                                item: function(data, escape) {
                                    return '<div class="item">' +
                                        '' + escape(data.name) +
                                        '<span class="uk-display-block account-number">' + escape(data.account_number) + '</span>' +
                                        '</div>';
                                }
                            },
                        });
                    }
                };
                $timeout(function () {
                    Models.cart_size();
                    Models.cart_items_columns_manage();
                },1000);

                $(window).resize(function () {
                    Models.cart_size();
                });

                $(".cart .uk-overflow-container").resize(function () {
                    Models.cart_items_columns_manage();
                });
                logged_user_id = Models.logged_user_id($rootScope);
                logged_user_type = Models.logged_user_type($rootScope);
                if (logged_user_id && logged_user_type !== "worker"){
                    $rootScope.user_chooser = true;
                }
                $scope.cart_user_search = function(){
                    Models.custom_selectize(".cart-user-search",{
                        searchField: ['label','value','member_id','company_name'],
                        create:function(input) {
                            return {
                                value: input,
                                label: input,
                                name: input,
                                mobile: $(".new-user-form #mobile").val(),
                            }
                        },
                        onInitialize:function () {
                            let that = this;
                            let instance = this;
                            Models.get_document_save_customers($rootScope,function (data) {
                                let users = data;

                                for (let user_info of users){
                                    user_info.label = user_info.name;
                                    user_info.value = user_info.user_id;
                                    that.addOption(user_info);
                                }
                                if (!users.length){
                                    let user_type = "customer";
                                    Models.request_sender($http,"get","estimate_customer_vendors",function (data) {
                                        // console.log(data);
                                        let other_user_selectize = null;
                                        let other_user_select = $("select.cart-user-search").not(instance.$input);

                                        if (other_user_select.length) {
                                            other_user_selectize = other_user_select.get(0).selectize;
                                        }

                                        if (data.find_data !== undefined){
                                            for (let user_info of data.find_data){
                                                $rootScope.document_save_customers.push(user_info);
                                                user_info.label = user_info.name;
                                                user_info.value = user_info.user_id;
                                                that.addOption(user_info);
                                                if (other_user_selectize){
                                                    other_user_selectize.addOption(user_info);
                                                }

                                            }
                                            // that.refreshOptions();
                                        }

                                    },["'"+user_type+"'","''"]);
                                }
                            });
                        },
                        onType:function (value) {
                            let that = this;
                            let instance = this;
                            let user_id = "";
                            if (!that.currentResults.total){
                                let user_type = "customer";
                                Models.request_sender($http,"get","estimate_customer_vendors",function (data) {
                                    // console.log(data);
                                    let other_user_selectize = null;
                                    let other_user_select = $("select.cart-user-search").not(instance.$input);

                                    if (other_user_select.length) {
                                        other_user_selectize = other_user_select.get(0).selectize;
                                    }

                                    if (data.find_data !== undefined){
                                        for (let user_info of data.find_data){
                                            $rootScope.document_save_customers.push(user_info);
                                            user_info.label = user_info.name;
                                            user_info.value = user_info.user_id;
                                            that.addOption(user_info);
                                            if (other_user_selectize){
                                                other_user_selectize.addOption(user_info);
                                            }

                                        }
                                        that.refreshOptions();
                                    }

                                },["'"+user_type+"'","'"+value+"'"]);
                            }

                        },
                        render: {
                            option: function(data, escape) {
                                return  '<div class="option">' +
                                    '' + escape(data.name) +
                                    '<span class="uk-display-block mobile-number">' + escape(data.mobile) + '</span>' +
                                    '</div>';
                            },
                            item: function(data, escape) {
                                return '<div class="item">' +
                                    '' + escape(data.name) +
                                    '<span class="uk-display-block mobile-number">' + escape(data.mobile) + '</span>' +
                                    '</div>';
                            }
                        },
                        onChange:function (value) {
                            let instance = this;
                            let options = Models.get_list_from_selectize(this);
                            let icon_content = '<i class="material-icons">person_add</i>';
                            let filter = Models.filter_in_array(options,{user_id:value});

                            let other_user_select = $("select.cart-user-search").not(instance.$input);
                            let cart_action_parent = $(instance.$input).closest(".cart-actions");
                            if (other_user_select.length){
                                let other_user_selectize = other_user_select.get(0).selectize;
                                if (filter){
                                    other_user_selectize.addOption(filter);
                                }
                                other_user_selectize.setValue(value,"silent");
                            }

                            if (value !== ""){
                                if (filter){
                                    icon_content = "<img src='"+filter.image+"' class='user-search-image'>";
                                }
                                Models.add_self_payment_method();
                            }
                            else{
                                Models.remove_self_payment_method();
                            }
                            $(".add-cart-user").children("span").html(icon_content);


                            /// new user generate
                            let user_info = Models.custom_filter(options,"user_id",value);
                            if (user_info !== undefined){
                                let template = $(".user-template").html();
                                let compile = Handlebars.compile(template)(user_info);
                                $(".user-info").html(compile);
                                if (value === ""){
                                    $(".user-info").html("");
                                }

                            }
                            else{
                                if (value !== ""){
                                    let user_form = cart_action_parent.find(".new-user-form");
                                    user_form.removeClass("uk-hidden");
                                    let name_field = user_form.find("[name='name']");
                                    name_field.val(value);
                                    altair_uikit.reinitialize_grid_margin();
                                    Models.update_inputs();
                                    name_field.focus();
                                    $(".user-info").html("");
                                }

                            }
                            if (value === ""){
                                $(".user-info").html("");
                            }

                            if (value !== ''){
                                let dropdown_element = cart_action_parent.find(".add-cart-user[data-uk-dropdown]");
                                UIkit.dropdown(dropdown_element,{pos:'top-right',mode:'click'}).show();

                            }

                        }
                    });
                };

                $(document).pos({
                    scan_dependencies: ".cart"
                });
                $(document).on('scan.pos.barcode', function(event){
                    let barcode = event.code;
                    $("[name='barcode']").val(event.code);
                    Models.request_sender($http,"get","item_info",function (item_info) {
                        let item_id = item_info.item_id;
                        if (item_id !== undefined){
                            Models.add_to_cart($rootScope,$scope,item_id,1,replace=false,item_info);
                            $("[name='barcode']").val("");
                        }
                    },["'"+barcode+"'",true]);
                });
                // $rootScope.bag_open();
                $timeout(function () {
                    $("[name='barcode']").focus();
                },500);


                altair_secondary_sidebar.init(true,function () {
                    let active_tab_type = $("#tabbed_sidebar").children("li.uk-active").find("a").attr("data-type");
                    let sale_item_shown = $(".sales ul li.item-shown").length;
                    if (active_tab_type === "sales" && !sale_item_shown){
                        $scope.sales_load_data(function () {

                        });
                    }
                });

                /// .sales
                let side_bar_list_instance = Models.side_bar_list_init();

                // $("#page_content").on("change.uk.tab","#tabbed_sidebar",function (event,active) {
                //     let tab_name = active.find("a").attr('data-type');
                //     console.log(tab_name);
                //
                // });

                side_bar_list_instance.init({
                    expandDependency: ".item-option",
                    onExpand:function (element) {
                        element.find(".rotate_initialize").addClass("reverse_rotation");
                        element.addClass("mail-box-item-shown");
                        element.find(".md-card-list-item-subject").addClass("initial");

                        if (element.closest(".sales").length){

                            let document_id = element.attr("data-document-id");
                            $scope.doc_type = "invoice";
                            $scope.document_sub_type = "cash_sale";
                            Models.get_document($http,$scope,document_id,function (document) {
                                if (document.document_row_id !== undefined){
                                    let template = $(".sale-info-template").html();
                                    if (template !== undefined){
                                        let compile = Models.compiler(template,document);
                                        element.find(".md-card-list-item-content").html(compile);
                                    }
                                }
                                else{
                                    element.find(".md-card-list-item-content").html("<h4 class='uk-text-center'>Sale details not found</h4>");
                                }
                            });
                        }
                    },
                    onContact:function (element) {
                        element.find(".rotate_initialize").removeClass("reverse_rotation");
                        element.removeClass("mail-box-item-shown");
                        element.find(".md-card-list-item-subject").removeClass("initial");

                    },

                });

            };

            Models.request_sender($http,"get","settings_by_controller",function (user_settings) {
                if ($scope.layout_type === undefined){
                    $scope.layout_type = user_settings.pos_layout;
                }

                else{
                    let update_other = {
                        data:{
                            "type": "pos_layout",
                            "value": $scope.layout_type
                        }
                    };
                    Models.request_sender($http,"update","user_setting_update",function (response) {

                    },[],update_other);
                }

                $timeout(function () {
                    if ($scope.layout_type === "list"){
                        $scope.edit_item = function($event){
                            let form = $($event.target);
                            let item_id = form.attr("data-id");
                            let other = {
                                form_name:form,
                                data:{
                                    item_id:item_id
                                }
                            };

                            Models.request_sender($http,"update","edit_item_from_pos",function (response) {
                                if (response.status){
                                    let index_in_rows = Models.index_number($scope.rows,"item_id",item_id);
                                    if (index_in_rows !== -1){
                                        if (response.data !== undefined){
                                            let merge = Object.assign($scope.rows[index_in_rows],response.data);

                                        }
                                    }
                                    Models.notify("Changed has been saved");
                                }
                            },[],other);
                        };
                        let mailbox_instance = Models.mailbox_init();
                        mailbox_instance.init({
                            mailbox_2:false,
                            expandDependency: ".item-option",
                            onExpand:function (element) {
                                element.find(".stock-view").removeClass("uk-hidden");
                                element.find(".md-card-list-item-subject").addClass("initial");
                                element.find(".rotate_initialize").addClass("reverse_rotation");
                                setTimeout(function() {
                                    // reinitialize uikit margin
                                    altair_uikit.reinitialize_grid_margin();
                                },290);
                                Models.init_requirement();

                            },
                            onContact:function (element) {
                                element.find(".md-card-list-item-subject").removeClass("initial");
                                element.find(".stock-view").addClass("uk-hidden");
                                element.find(".rotate_initialize").removeClass("reverse_rotation");

                            },


                        });
                        $scope.pos_switch = true;
                    }
                    else{
                        $scope.pos_switch = true;

                    }

                });
            });


        });
    };
    if ($scope.layout_type !== undefined && $rootScope.search_switch){
        $rootScope.search_bar_init();
    }
    else if($scope.layout_type === undefined && $(".header_main_search_form").length){
        $rootScope.search_bar_init();
    }




}]);








