// Invoice bill reciept
app.register.controller("document",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.timeout = $timeout;
    $rootScope.document_switch = 1;
    $scope.document_resource_url = 'templates/app/pages/parts/loading.html?version='+$rootScope.AppVersion;
    $scope.document_list_url = 'templates/app/pages/parts/document-list.html?version='+$rootScope.AppVersion;
    HeaderNoteEditor = null;
    Models.handlebars_resource(function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/ecommerce-item.js",
            "static/app/assets/js/pages/page_documents.js",
            "static/app/assets/js/ng-functions/document.js",
            "static/app/assets/js/ng-functions/sale-calculation.js",
            "static/app/assets/js/ng-functions/manufacture-calculation.js",
            "static/app/assets/js/ng-functions/item.js",
            "static/app/assets/js/ng-functions/pos.js",
        ],function () {
            Models.clip_board_resource(function () {
                Models.dropify_resource(function () {
                    $scope.$applyAsync(function () {
                        Models.get_basic_info($http,$rootScope,function () {
                            Models.get_main_menus($http,$rootScope,function () {
                                $scope.software_info = Models.software_info($rootScope);
                                $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);

                                $timeout(function () {
                                    let logged_user_type = Models.logged_user_type($rootScope);
                                    $scope.root = $rootScope;
                                    $scope.rootScope = $rootScope;
                                    $scope.route_params = $routeParams;
                                    $scope.doc_type = 'invoice';

                                    $scope.requisition_mode = 0;
                                    $scope.quotation_mode = 0;
                                    $scope.distributor_id = Models.logged_user_id($rootScope);

                                    $scope.current_date = moment().format("YYYY-MM-DD");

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
                                    else if(logged_user_id && $rootScope.ecommerce_mode){
                                        $scope.public_view = true;
                                    }
                                    // if (Models.logged_user_type($rootScope) === "customer"){
                                    //     $scope.public_view = true;
                                    // }

                                    ///model for  documents
                                    $scope.document_resource = [
                                        {
                                            type: "invoice",
                                            option:"sale",
                                            resource_url:'templates/app/pages/parts/sale-bill.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "invoice",
                                            option:"challan",
                                            resource_url:'templates/app/pages/parts/delivery-challan.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "invoice",
                                            option:"cancel",
                                            resource_url:'templates/app/pages/parts/undelivered-cancel.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "invoice",
                                            option:"undelivered",
                                            resource_url:'templates/app/pages/parts/undelivery-challan.html',
                                            add_button:false,
                                        },

                                        {
                                            type: "invoice",
                                            option:"quotation",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "invoice",
                                            option:"sales_contract",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "invoice",
                                            option:"master_pi",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:true,
                                        },



                                        {
                                            type: "invoice",
                                            option:"requisition",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:false,
                                        },

                                        {
                                            type: "invoice",
                                            option:"return",
                                            resource_url:'templates/app/pages/parts/sale-bill-return.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "invoice",
                                            option:"change",
                                            resource_url:'templates/app/pages/parts/delivery-change.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "invoice",
                                            option:"invoice_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "invoice",
                                            option:"change_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "invoice",
                                            option:"sale_return_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "bill",
                                            option:"purchase",
                                            resource_url:'templates/app/pages/parts/sale-bill.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "bill",
                                            option:"draft",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "bill",
                                            option:"requisition",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:true,
                                        },


                                        {
                                            type: "bill",
                                            option:"stock_receive",
                                            resource_url:'templates/app/pages/parts/bill-receive.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "bill",
                                            option:"cancel",
                                            resource_url:'templates/app/pages/parts/bill-undelivered-cancel.html',
                                            add_button:false,
                                        },

                                        {
                                            type: "bill",
                                            option:"transfer",
                                            resource_url:'templates/app/pages/parts/transfer-bill.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "bill",
                                            option:"receive",
                                            resource_url:'templates/app/pages/parts/transfer-bill.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "bill",
                                            option:"damage",
                                            resource_url:'templates/app/pages/parts/damage-out.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "bill",
                                            option:"bill_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "bill",
                                            option:"bill_return_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },

                                        {
                                            type: "receipt",
                                            option:"collection",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "receipt",
                                            option:"collection_from_customer",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "receipt",
                                            option:"payment_to_customer",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },

                                        {
                                            type: "receipt",
                                            option:"customer_balance_adjustment",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "receipt",
                                            option:"supplier_balance_adjustment",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },


                                        {
                                            type: "receipt",
                                            option:"collection_from_recharge",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "receipt",
                                            option:"payment_of_recharge",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:false,
                                        },



                                        {
                                            type: "receipt",
                                            option:"payment",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "receipt",
                                            option:"payment_to_supplier",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "receipt",
                                            option:"collection_from_supplier",
                                            resource_url:'templates/app/pages/parts/receipt.html',
                                            add_button:true,
                                        },


                                        {
                                            type: "receipt",
                                            option:"contra",
                                            resource_url:'templates/app/pages/parts/contra.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "receipt",
                                            option:"withdrawal_expense",
                                            resource_url:'templates/app/pages/parts/withdrawal.html',
                                        },

                                        {
                                            type: "receipt",
                                            option:"collection_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "receipt",
                                            option:"payment_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "receipt",
                                            option:"collection_from_customer_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "receipt",
                                            option:"collection_from_recharge_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "receipt",
                                            option:"payment_of_recharge_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },


                                        {
                                            type: "receipt",
                                            option:"payment_to_supplier_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },
                                        {
                                            type: "receipt",
                                            option:"withdrawal_expense_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },

                                        {
                                            type: "receipt",
                                            option:"recurring_in",
                                            resource_url:'templates/app/pages/parts/recurring-receipt.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "receipt",
                                            option:"recurring_out",
                                            resource_url:'templates/app/pages/parts/recurring-receipt.html',
                                            add_button:true,
                                        },




                                        {
                                            type: "requisition",
                                            option:"stock-in",
                                            resource_url:'templates/app/pages/parts/requisition.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "requisition",
                                            option:"stock-out",
                                            resource_url:'templates/app/pages/parts/requisition.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "requisition",
                                            option:"stock-in-draft",
                                            resource_url:'templates/app/pages/parts/requisition-draft.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "transfer",
                                            option:"earning-transfer",
                                            resource_url:'templates/app/pages/parts/earning-transfer.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "transfer",
                                            option:"stock-requisition",
                                            resource_url:'templates/app/pages/parts/stock-requisition-bill.html',
                                            add_button:true,
                                        },

                                        {
                                            type: "manufacture",
                                            option:"raw_to_finish_goods",
                                            resource_url:'templates/app/pages/parts/manufacture.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "manufacture",
                                            option:"raw_to_pipeline",
                                            resource_url:'templates/app/pages/parts/manufacture.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "manufacture",
                                            option:"pipeline_to_finish_goods",
                                            resource_url:'templates/app/pages/parts/manufacture.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "manufacture",
                                            option:"refurbished_to_finish_goods",
                                            resource_url:'templates/app/pages/parts/manufacture.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "payroll",
                                            option:"leave_application",
                                            resource_url:'templates/app/pages/parts/application.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "payroll",
                                            option:"training_application",
                                            resource_url:'templates/app/pages/parts/application.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "payroll",
                                            option:"application",
                                            resource_url:'templates/app/pages/parts/application.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "payroll",
                                            option:"attendance_request",
                                            resource_url:'templates/app/pages/parts/attendance-request.html',
                                            add_button:false,
                                        },


                                        {
                                            type: "payroll",
                                            option:"salary",
                                            resource_url:'templates/app/pages/parts/salary.html',
                                            add_button:true,
                                        },
                                        {
                                            type: "payroll",
                                            option:"salary_money_receipt",
                                            resource_url:'templates/app/pages/parts/cash-memo.html',
                                            add_button:false,
                                        },




                                    ];

                                    if (page_name === "requisition"){
                                        $scope.document_resource.push({
                                            type: "invoice",
                                            option:"draft",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:true,
                                        });
                                    }
                                    else{
                                        $scope.document_resource.push({
                                            type: "invoice",
                                            option:"draft",
                                            resource_url:'templates/app/pages/parts/draft-sale-bill.html',
                                            add_button:false,
                                        });
                                    }


                                    if (Models.software_setting_by_key("purchase_stock_reconciliation",$rootScope)){
                                        $scope.document_resource.push({
                                            type: "bill",
                                            option:"return",
                                            resource_url:'templates/app/pages/parts/sale-bill-return.html',
                                            add_button:true,
                                        });
                                    }
                                    else{
                                        $scope.document_resource.push({
                                            type: "bill",
                                            option:"return",
                                            resource_url:'templates/app/pages/parts/bill-return.html',
                                            add_button:false,
                                        });
                                    }
                                    $scope.document_add_permission = 0;

                                    $scope.default_document_sub_type = "sale";
                                    if ($scope.doc_type === "bill"){
                                        $scope.default_document_sub_type = "purchase";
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
                                        $scope.default_document_sub_type = "raw_to_finish_goods";
                                    }

                                    if ($scope.customer_payments){
                                        $scope.default_document_sub_type = "one_time_service";
                                    }

                                    if (page_name === "requisition"){
                                        $scope.doc_type = "invoice";
                                        $scope.default_document_sub_type = "draft";
                                        $scope.requisition_mode = 1;
                                    }





                                    let url_document_sub_type = $routeParams.document_sub_type || $scope.default_document_sub_type;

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

                                    if ($scope.default_document_sub_type === "quotation" || $scope.default_document_sub_type === "sales_contract" || $scope.default_document_sub_type === "master_pi"){
                                        $scope.quotation_mode = 1;
                                    }


                                    $scope.document_switch_on = function(type,option){
                                        let filter = Models.filter_in_array($scope.document_resource,{
                                            type:type,
                                            option:option
                                        });
                                        if (filter){
                                            $scope.document_resource_url = filter.resource_url + '?version='+$rootScope.AppVersion;
                                        }
                                        else{
                                            Models.notify("resource url not found");
                                        }
                                    };

                                    $scope.document_add_permission_checker = function(document_sub_type){
                                        let filter = Models.filter_in_array($scope.document_resource,{type:$scope.doc_type,option:document_sub_type});
                                        if (filter && filter.add_button){
                                            $scope.document_add_permission = 1;
                                        }
                                        else{
                                            $scope.document_add_permission = 0;
                                        }

                                        if ($rootScope.logged_user_type === "auditor" || $rootScope.logged_user_type === "customer"  || $rootScope.logged_user_type === "vendor" ){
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
                                        if (!$rootScope.logged_user_type) {
                                            md_list.addClass("uk-hidden");
                                        }
                                        if ($rootScope.logged_user_type === "customer" || !$rootScope.logged_user_type){
                                            $rootScope.public_document_view = 1;
                                            $rootScope.shortcut_important_list_switch = 1;
                                        }

                                    }
                                    else{
                                        if (md_list.hasClass("uk-hidden")){
                                            md_list.removeClass("uk-hidden");
                                            $scope.document_add_permission_checker($scope.default_document_sub_type);
                                        }


                                    }

                                    $scope.document_type_selector = function (mini_sidebar=null) {
                                        $scope.document_type_option_name = Models.document_type_option_name($scope.doc_type,$scope.default_document_sub_type,$rootScope);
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
                                                                    if ($scope.requisition_mode && x.label == 'draft'){
                                                                        select_object.label = "Requisition";
                                                                    }
                                                                    if (Models.logged_user_type($rootScope) !== 'system_designer'){
                                                                        let type_link = doc_type_info.label+"/"+x.label;
                                                                        if (Models.menu_permission(type_link,$rootScope)){
                                                                            this.addOption(select_object);
                                                                        }
                                                                    }
                                                                    else{
                                                                        this.addOption(select_object);
                                                                    }

                                                                    i++;
                                                                }

                                                                let default_value = $scope.default_document_sub_type;
                                                                if (mini_sidebar){
                                                                    default_value = mini_sidebar;
                                                                }

                                                                let default_option = Models.filter_in_array(doc_type_options,{label:default_value});
                                                                if (default_option){
                                                                    this.setValue(default_value,"silent");
                                                                    $scope.document_sub_type = default_option.label;
                                                                    $scope.document_type_option_name = default_option.name;
                                                                    $(".md-list-outside-search").each(function () {
                                                                        $(this).find("#invoice-filtering").attr("placeholder","Search...");
                                                                    });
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
                                                                Models.notify("DocumentType type options undefined");
                                                            }
                                                        }
                                                        // else{
                                                        //     Models.notify("DocumentType type undefined");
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
                                                        $scope.document_switch_on($scope.doc_type,value);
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

                                            if (e.ctrlKey && e.altKey && keyCode === 13 && $("#document_form_append_additional_service_btn").length) {
                                                e.stopImmediatePropagation();
                                                e.preventDefault();
                                                $("#document_form_append_additional_service_btn").click();
                                                return false;

                                            }

                                            else if (e.ctrlKey && keyCode === 13) {
                                                e.stopImmediatePropagation();
                                                e.preventDefault();
                                                $("#document_form_append_service_btn").click();
                                                altair_documents.focus_last_item_field();
                                                return false;

                                            }

                                            else if (e.ctrlKey && keyCode === 83) {
                                                e.stopImmediatePropagation();
                                                e.preventDefault();
                                                // Ctrl-s pressed
                                                $("#document_form [data-button-name='save']").eq(0).click();
                                                return false;
                                            }
                                        }

                                        // enter button submit off
                                        if (keyCode === 13 || keyCode === 9) {
                                            if ($scope.document_sub_type === "purchase" || $scope.document_sub_type === "change" ){
                                                if ($(e.target).attr('name') === 'warranty_serial[]' && e.type === 'keyup'){
                                                    altair_documents.item_warranty_serial_add($(e.target).closest(".service-item"));
                                                }
                                                else if ($(e.target).attr('name') === 'change_out_warranty_serial[]' && e.type === 'keyup'){
                                                    altair_documents.change_out_item_warranty_serial_add($(e.target).closest(".service-item"));
                                                }

                                            }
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
                                                $("#document_form [data-button-name='save']").eq(0).click();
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
                                            else if (e.ctrlKey && e.altKey && keyCode === 13 && $("#document_form_append_additional_service_btn").length) {
                                                e.stopImmediatePropagation();
                                                e.preventDefault();
                                                if (e.target.nodeName.toLowerCase() !== 'input') {
                                                    $("#document_form_append_additional_service_btn").click();
                                                    return false;
                                                }

                                            }


                                            else if (e.ctrlKey && keyCode === 13) {
                                                e.preventDefault();
                                                if (e.target.nodeName.toLowerCase() !== 'input') {
                                                    // Ctrl-enter pressed
                                                    $("#document_form_append_service_btn").click();
                                                    altair_documents.focus_last_item_field();
                                                    return false;
                                                }

                                            }

                                        }
                                    });


                                    //requirement for document list
                                    $scope.other = {
                                        data:{}
                                    };
                                    $scope.query_data = {};

                                    $scope.collection_name = "documents";
                                    $scope.limit = 50;
                                    $scope.skip = 0;
                                    $scope.rows = [];
                                    $scope.total = 0;
                                    $scope.next_load = 1;

                                    if (page_name === 'requisition'){
                                        $scope.query_data.receiver_id = $scope.distributor_id;
                                    }
                                    if (logged_user_type === 'customer' || logged_user_type === 'vendor' ){
                                        $scope.query_data.receiver_id = Models.logged_user_id($rootScope);
                                    }


                                    if ($scope.requisition_mode){
                                        $scope.query_data.requisition_mode = $scope.requisition_mode;
                                    }
                                    if ($scope.quotation_mode){
                                        $scope.query_data.quotation_mode = $scope.quotation_mode;
                                    }





                                    // initiate common function
                                    $scope.load_data = function(call_back=function () {}){
                                        let keyword_input = $(".invoice-filtering:visible");
                                        if(keyword_input.length){
                                            $scope.query_data.keyword = keyword_input.val();
                                        }
                                        Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                                            call_back(data);
                                        });

                                    };
                                    $scope.document_list_maker = function(call_back=function () {}){
                                        $scope.total = 0;
                                        $scope.skip = 0;
                                        $scope.rows = [];
                                        $scope.next_load = 1;
                                        $scope.load_data(function () {
                                            call_back();
                                        })
                                    };

                                    $scope.default_actions = function(){
                                        $scope.document_type_selector();
                                        altair_md.card_single();
                                        altair_md.list_outside(function () {
                                            if ($scope.rows.length){
                                                $scope.load_data(function () {

                                                })
                                            }

                                        });
                                        altair_secondary_sidebar.init();
                                        $sidebar_secondary_toggle.attr("sidebar-active",true);

                                        $scope.document_switch_on($scope.doc_type,$scope.default_document_sub_type);
                                        $scope.document_sub_type = $scope.default_document_sub_type;

                                    };
                                    $timeout(function () {
                                        $scope.default_actions();

                                    });

                                    $scope.keyword = "";
                                    $scope.search = function(){
                                    };

                                    let search_field = Models.search_field_init(".invoice-filtering");
                                    search_field.init({
                                        onAfter:function () {
                                            if ($scope.document_sub_type){
                                                $scope.document_list_maker(function () {

                                                });
                                            }

                                        },
                                        delay:700
                                    });

                                    $scope.autorization_flag = 0;
                                    let document_save_process = 0;
                                    $scope.templates_init = function () {
                                        document_save_process = 0;

                                        $timeout(function () {
                                            if (Models.software_setting_by_key('item_additional_fields',$scope.root).qrcode.active && ($scope.doc_type === 'invoice' || $scope.doc_type === 'bill')){
                                                Models.qrcode_scanner($scope,{
                                                    onScan:function (content) {
                                                        if (!$(".document-qr-scanner:visible").length){
                                                            return;
                                                        }
                                                        if ($scope.document_sub_type === 'sale' && $("#document_preview .invoice_content").length){
                                                            if ($("#invoice-filtering").val() !== content){
                                                                $("#invoice-filtering").val(content);
                                                                $("#invoice-filtering").trigger("keyup");
                                                                Models.update_inputs();
                                                                console.log(content)
                                                                Models.request_sender($http,"get","document_id_by_member_id",function (response) {
                                                                    altair_documents.open_document($http,$scope,response.data);
                                                                },["'"+content+"'"]);
                                                            }
                                                            return;
                                                        }
                                                        if (Models.software_setting_by_key('item_set',$scope.root)) {
                                                            // content = "IS-Set23";
                                                            if (content.split("IS-").length > 1){
                                                                altair_documents.add_item_set_by_scan(content,$http,$rootScope);
                                                                return;
                                                            }

                                                        }

                                                        altair_documents.add_item_by_scan(content,$http,$rootScope);
                                                    }
                                                })
                                            }



                                            let labels = [];
                                            $(".search-label-helper").addClass("uk-hidden");



                                            if ($routeParams.document_id === undefined){
                                                $scope.query_data.document_type = $scope.doc_type;
                                                $scope.query_data.type_option = $scope.document_sub_type;

                                                $scope.document_list_maker(function (data) {
                                                    // console.log(data);
                                                    //if data available
                                                    $timeout(function () {
                                                        altair_documents.init($http,$scope);
                                                    });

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
                                            /// add cash sales invoice
                                            if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase"  || $scope.document_sub_type === "draft" || $scope.document_sub_type === "quotation" || $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi"  || $scope.document_sub_type === "requisition" ){
                                                let logged_user_type = Models.logged_user_type($rootScope);
                                                let worker_id = null;
                                                /// check then new customer / vendor data saved
                                                if (!$scope.requisition_mode){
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
                                                }


                                                let discount_type = "flat";
                                                if ($(".discount-type").length){
                                                    let discount_attr = $(".discount-type button.uk-active").attr('data-type');
                                                    if (discount_attr === "percent"){
                                                        discount_type = "percent";
                                                    }
                                                }

                                                let vat_type = "flat";
                                                if ($(".vat-type").length){
                                                    let vat_attr = $(".vat-type button.uk-active").attr('data-type');
                                                    if (vat_attr === "percent"){
                                                        vat_type = "percent";
                                                    }
                                                }



                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        discount_type:discount_type,
                                                        vat_type:vat_type,
                                                        document_type:$scope.doc_type,
                                                    }
                                                };

                                                // let special_items_form_data = Models.special_items_form_data($scope);

                                                if (!$("[name='discount']").length){
                                                    other.data.discount = 0;
                                                }
                                                if (!$("[name='vat']").length){
                                                    other.data.vat = 0;
                                                }


                                                $scope.rootScope = $rootScope;
                                                if (!document_save_process) {
                                                    document_save_process = 1;
                                                    let function_name = "add_invoice_bill";
                                                    if (button_name === "save_draft"){
                                                        function_name = "add_invoice_draft";
                                                    }

                                                    if ($scope.document_sub_type === "draft" || $scope.document_sub_type === "requisition"){
                                                        function_name = "add_invoice_draft";
                                                    }
                                                    if ($scope.doc_type === "bill" && $scope.document_sub_type === "requisition"){
                                                        function_name = "add_bill_draft";
                                                    }



                                                    if ($scope.requisition_mode){
                                                        function_name = "add_requisition";
                                                        other.data.requisition_mode = 1;
                                                    }

                                                    if ($scope.quotation_mode){
                                                        function_name = "add_quotation";
                                                        other.data.quotation_mode = 1;
                                                        other.data.other_note = HeaderNoteEditor.getData();

                                                        if ($scope.document_sub_type === "sales_contract"){
                                                            other.data.contract_mode = 1;
                                                            other.data.terms_note = TermsNoteCKEditor.getData();
                                                        }
                                                        else if ($scope.document_sub_type === "master_pi"){
                                                            // other.data.contract_mode = 1;
                                                            other.data.master_pi_mode = 1;
                                                            other.data.terms_note = TermsNoteCKEditor.getData();
                                                        }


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

                                                                if ($scope.document_sub_type === "purchase"){
                                                                    /// update stock by last stock updates from response data
                                                                    Models.update_stocks($rootScope,data.stock_updates);
                                                                }

                                                                if ($scope.document_sub_type === "sale"){
                                                                    /// update price by last price updates from response data
                                                                    Models.update_item($rootScope,data.item_updates);
                                                                    Models.update_customer($rootScope,data.customer_update);
                                                                    $rootScope.basic_info.company_balance = data.company_balance;
                                                                    $timeout(function () {
                                                                        $scope.payment_check($rootScope,$location);
                                                                    },1000);


                                                                }


                                                                if (Models.connection){
                                                                    // update user wise data
                                                                    let user_wise_data = data.user_wise_data;
                                                                    if (user_wise_data !== undefined){
                                                                        let receiver_id = data.receiver_id;
                                                                        if (receiver_id !== undefined){
                                                                            // Models.update_user_wise_data($rootScope,receiver_id,user_wise_data,function () {
                                                                            //     Models.get_document_save_users($scope.root,function (users) {
                                                                            //         // console.log(users);
                                                                            //     })
                                                                            // })
                                                                        }
                                                                        else{
                                                                            Models.notify("Receiver id undefined");
                                                                        }

                                                                    }
                                                                    else{
                                                                        // Models.notify("User wise data undefined");
                                                                    }
                                                                }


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

                                            /// end cash sales condition

                                            /// add recognition
                                            else if ($scope.doc_type === 'requisition' && $scope.document_sub_type !== 'stock-in-draft'){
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

                                                    let function_name = "add_requisition";
                                                    if (button_name === "save_draft"){
                                                        function_name = "add_requisition_draft";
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

                                            /// add requisition draft
                                            else if ($scope.doc_type === 'requisition' && $scope.document_sub_type === 'stock-in-draft'){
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
                                                    Models.request_sender($http, "post", "add_requisition_draft", function (data) {
                                                        document_save_process = 0;
                                                        if (data.status) {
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
                                                        // console.log(data);

                                                    }, [], other, $scope);
                                                }
                                            }
                                            /// end recognition condition


                                            /// add damage out
                                            else if ($scope.document_sub_type === "damage"){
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
                                            /// end damage out condition


                                            /// add manufacture
                                            else if ($scope.doc_type === "manufacture"){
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
                                                    let function_name = 'add_manufacture_raw_to_finish_goods';
                                                    if ($scope.document_sub_type === "raw_to_pipeline"){
                                                        function_name = "add_manufacture_raw_to_pipeline";
                                                    }
                                                    else if ($scope.document_sub_type === "pipeline_to_finish_goods"){
                                                        function_name = "add_manufacture_pipeline_to_finish_goods";
                                                    }
                                                    else if ($scope.document_sub_type === "refurbished_to_finish_goods"){
                                                        function_name = "add_manufacture_refurbished_to_finish_goods";
                                                    }



                                                    Models.request_sender($http,"post",function_name,function (data) {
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

                                            /// add manufacture
                                            else if ($scope.document_sub_type === "pipeline"){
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
                                                    Models.request_sender($http,"post",'add_manufacture_pipeline',function (data) {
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




                                            // add sales return
                                            else if($scope.doc_type === "invoice" && $scope.document_sub_type === "return"){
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
                                                        /// update stock by last stock updates from response data
                                                        Models.update_stocks($rootScope,data.stock_updates);
                                                    }
                                                },[],other);

                                            }

                                            // add change
                                            else if($scope.doc_type === "invoice" && $scope.document_sub_type === "change"){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                };
                                                Models.request_sender($http,"post","add_invoice_bill_change",function (data) {
                                                    if (data.status) {
                                                        let new_document_data = data.data;
                                                        $scope.rows.unshift(new_document_data);
                                                        $timeout(function () {
                                                            altair_documents.open_document($http, $scope);
                                                        });
                                                        /// update stock by last stock updates from response data
                                                        Models.update_stocks($rootScope,data.stock_updates);
                                                    }
                                                },[],other);

                                            }

                                            // add bill return
                                            else if($scope.doc_type === "bill" && $scope.document_sub_type === "return"){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                };
                                                Models.request_sender($http,"post","add_bill_return",function (data) {
                                                    if (data.status) {
                                                        let new_document_data = data.data;
                                                        $scope.rows.unshift(new_document_data);
                                                        $timeout(function () {
                                                            altair_documents.open_document($http, $scope);
                                                        });
                                                        /// update stock by last stock updates from response data
                                                        Models.update_stocks($rootScope,data.stock_updates);
                                                    }
                                                },[],other);

                                            }


                                            // end sales return condition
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
                                            else if($scope.document_sub_type === "transfer"){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                };
                                                if (!document_save_process) {
                                                    document_save_process = 1;
                                                    Models.request_sender($http,"post","add_transfer",function (data) {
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
                                            else if($scope.document_sub_type === "stock-requisition"){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                };
                                                if (!document_save_process) {
                                                    document_save_process = 1;
                                                    Models.request_sender($http,"post","add_stock_requisition",function (data) {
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
                                                            // Models.update_stocks($rootScope,data.stock_updates);
                                                        }

                                                    },[],other);

                                                }

                                            }


                                            else if($scope.doc_type === "receipt"){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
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
                                            else if($scope.document_sub_type === "earning-transfer"){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type
                                                    }
                                                };
                                                Models.request_sender($http,"post","add_earning_transfer",function (data) {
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
                                            else if($scope.doc_type === "payroll" && $scope.document_sub_type === 'salary'){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type
                                                    }
                                                };

                                                Models.request_sender($http,"post","add_salary",function (data) {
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
                                            else if($scope.doc_type === "payroll"){
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                    }
                                                };

                                                Models.request_sender($http,"post","add_application",function (data) {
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
                                            Models.notify("DocumentType sub type undefined");
                                        }
                                    });

                                    ///update document data
                                    $("#page_content").on("click","#document_edit_form [data-button-name]",function (e) {
                                        e.preventDefault();
                                        e.stopImmediatePropagation();
                                        let button_name = $(this).attr("data-button-name");

                                        if ($scope.document_sub_type){
                                            if(($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase") && button_name === 'undelivered_cancel'){
                                                let edit_data = $('#document_edit_form').data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:edit_data.document_id,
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
                                            else if($scope.document_sub_type === "purchase" && button_name === 'drop-shipping-save'){
                                                let edit_data = $('#document_edit_form').data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:edit_data.document_id,
                                                    }
                                                };
                                                Models.request_sender($http,"post","add_drop_shipping",function (data) {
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


                                            /// edit cash sales draft
                                            else if (($scope.document_sub_type === "draft" || $scope.document_sub_type === "quotation" || $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" || $scope.document_sub_type === "requisition") && $scope.doc_type === "invoice"){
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
                                                let vat_type = "flat";
                                                if ($(".vat-type").length){
                                                    let vat_attr = $(".vat-type button.uk-active").attr('data-type');
                                                    if (vat_attr === "percent"){
                                                        vat_type = "percent";
                                                    }
                                                }


                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        discount_type:discount_type,
                                                        vat_type:vat_type,
                                                        document_type:$scope.doc_type,
                                                        document_row_id:edit_data.document_row_id,
                                                        document_id:edit_data.document_id,
                                                    }
                                                };

                                                if (!$("[name='discount']").length){
                                                    other.data.discount = 0;
                                                }
                                                if (!$("[name='vat']").length){
                                                    other.data.vat = 0;
                                                }



                                                $scope.rootScope = $rootScope;
                                                if (!document_save_process) {
                                                    document_save_process = 1;
                                                    let function_name = "edit_cash_sale_draft";
                                                    let send_type = "update";

                                                    if ($scope.quotation_mode){
                                                        function_name = "edit_quotation_draft";
                                                        other.data.other_note = HeaderNoteEditor.getData();

                                                        if ($scope.document_sub_type === "sales_contract"){
                                                            other.data.contract_mode = 1;
                                                            other.data.terms_note = TermsNoteCKEditor.getData();
                                                        }
                                                        else if ($scope.document_sub_type === "master_pi"){
                                                            // other.data.contract_mode = 1;
                                                            other.data.master_pi_mode = 1;
                                                            other.data.terms_note = TermsNoteCKEditor.getData();
                                                        }


                                                    }


                                                    if (button_name === "save_invoice"){
                                                        send_type = "post";
                                                        if ($scope.quotation_mode){
                                                            function_name = "quotation_to_invoice";
                                                        }
                                                        else{
                                                            function_name = "draft_to_invoice";
                                                        }

                                                    }




                                                    Models.request_sender($http,send_type,function_name,function (data) {
                                                        document_save_process = 0;
                                                        if (data.status){
                                                            $scope.initial_current_date = moment().format("YYYY-MM-DD");
                                                            if(send_type === "update"){
                                                                altair_documents.open_document($http,$scope,document_id);
                                                            }
                                                            else{
                                                                if (data.delete === true){
                                                                    let index = Models.index_number($scope.rows, "document_id", document_id);
                                                                    if (index !== -1) {
                                                                        $scope.rows.splice(index, 1);
                                                                        $timeout(function () {
                                                                            altair_documents.open_document($http, $scope);
                                                                        });
                                                                    }
                                                                }
                                                                else{
                                                                    altair_documents.open_document($http,$scope,document_id);
                                                                }

                                                            }

                                                        }
                                                        // console.log(data);

                                                    },[],other,$scope);
                                                }


                                            }

                                            /// edit bill purchase draft
                                            else if (($scope.document_sub_type === "draft" || $scope.document_sub_type === "requisition" ) && $scope.doc_type === "bill"){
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
                                                let vat_type = "flat";
                                                if ($(".vat-type").length){
                                                    let vat_attr = $(".vat-type button.uk-active").attr('data-type');
                                                    if (vat_attr === "percent"){
                                                        vat_type = "percent";
                                                    }
                                                }


                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        discount_type:discount_type,
                                                        vat_type:vat_type,
                                                        document_type:$scope.doc_type,
                                                        document_row_id:edit_data.document_row_id,
                                                        document_id:edit_data.document_id,
                                                    }
                                                };

                                                if (!$("[name='discount']").length){
                                                    other.data.discount = 0;
                                                }
                                                if (!$("[name='vat']").length){
                                                    other.data.vat = 0;
                                                }



                                                $scope.rootScope = $rootScope;
                                                if (!document_save_process) {
                                                    document_save_process = 1;
                                                    let function_name = "edit_purchase_draft";
                                                    let send_type = "update";
                                                    if (button_name === "save_invoice"){
                                                        function_name = "draft_to_purchase";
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
                                                            }

                                                        }
                                                        // console.log(data);

                                                    },[],other,$scope);
                                                }


                                            }

                                            /// edit stock recognition draft
                                            else if ($scope.document_sub_type === "stock-in-draft"){
                                                let edit_data = $('#document_edit_form').data();
                                                let document_id = edit_data.document_id;
                                                let logged_user_type = Models.logged_user_type($rootScope);
                                                let worker_id = null;


                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:edit_data.document_id,
                                                    }
                                                };

                                                $scope.rootScope = $rootScope;
                                                if (!document_save_process) {
                                                    document_save_process = 1;

                                                    let function_name = "edit_stock_in_draft";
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

                                            /// edit cash sales invoice
                                            else if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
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
                                            /// end cash sales condition

                                            /// edit undelivered cancel
                                            else if ($scope.document_sub_type === "cancel"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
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
                                            else if ($scope.document_sub_type === "return"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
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
                                            /// end cash sales condition
                                            /// edit purchase stock receive
                                            else if ($scope.document_sub_type === "stock_receive"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
                                                    }
                                                };

                                                $scope.rootScope = $rootScope;
                                                Models.request_sender($http,"update","edit_bill_stock_receive",function (data) {
                                                    if (data.status){
                                                        $timeout(function () {
                                                            altair_documents.open_document($http,$scope,document_info.document_id);
                                                        });

                                                    }
                                                    // console.log(data);

                                                },[],other,$scope);

                                            }
                                            /// end cash sales condition


                                            /// edit delivery change
                                            else if ($scope.document_sub_type === "change"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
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
                                            /// end cash sales condition

                                            /// edit transfer
                                            else if ($scope.document_sub_type === "transfer"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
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
                                            else if ($scope.document_sub_type === "damage"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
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
                                            /// edit manufacture
                                            else if ($scope.doc_type === "manufacture"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
                                                    }
                                                };

                                                $scope.rootScope = $rootScope;
                                                Models.request_sender($http,"update","edit_manufacture",function (data) {
                                                    if (data.status){
                                                        $timeout(function () {
                                                            altair_documents.open_document($http,$scope,document_info.document_id);
                                                        });

                                                    }
                                                    // console.log(data);

                                                },[],other,$scope);

                                            }
                                            /// end manufacture condition

                                            /// edit receipt
                                            else if ($scope.doc_type === "receipt"  || $scope.document_sub_type === "contra" || $scope.document_sub_type === "withdrawal_expense"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
                                                    }
                                                };

                                                $scope.rootScope = $rootScope;
                                                Models.request_sender($http,"update","edit_receipt",function (data) {
                                                    if (data.status){
                                                        $timeout(function () {
                                                            altair_documents.open_document($http,$scope,document_info.document_id);
                                                        });

                                                    }
                                                    // console.log(data);

                                                },[],other,$scope);

                                            }

                                            /// end receipt out condition

                                            /// edit salary
                                            else if ($scope.doc_type === "payroll"  && $scope.document_sub_type === "salary"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
                                                    }
                                                };

                                                $scope.rootScope = $rootScope;
                                                Models.request_sender($http,"update","edit_salary",function (data) {
                                                    if (data.status){
                                                        $timeout(function () {
                                                            altair_documents.open_document($http,$scope,document_info.document_id);
                                                        });

                                                    }
                                                    // console.log(data);

                                                },[],other,$scope);

                                            }

                                            /// edit application
                                            else if ($scope.doc_type === "payroll"  && $scope.document_sub_type === "application"){
                                                let document_info = $("#document_edit_form").data();
                                                let other = {
                                                    form_name:$(this).closest("form"),
                                                    data:{
                                                        type_option:$scope.document_sub_type,
                                                        document_type:$scope.doc_type,
                                                        document_id:document_info.document_id,
                                                    }
                                                };

                                                $scope.rootScope = $rootScope;
                                                Models.request_sender($http,"update","edit_application",function (data) {
                                                    if (data.status){
                                                        $timeout(function () {
                                                            altair_documents.open_document($http,$scope,document_info.document_id);
                                                        });

                                                    }
                                                    // console.log(data);

                                                },[],other,$scope);

                                            }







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
                                            Models.notify("DocumentType sub type undefined");
                                        }
                                    });

                                    /// document delete
                                    $("#page_content").on("click",".document-delete",function () {
                                        let document_data = $('#document_edit_form > *').length ? $('#document_edit_form').data() : $('#document_preview').data() ;
                                        let document_id = document_data.document_id;

                                        let other = {};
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
                                                                password_confirm_data.data.affected_id = data.document_id;
                                                                password_confirm_data.data.description = data.description;
                                                                password_confirm_data.data.delete_type = delete_type;
                                                                Models.request_sender($http, "post", "add_delete_reason", function (reason_response) {
                                                                    if (reason_response.status) {

                                                                    }
                                                                }, [], password_confirm_data);

                                                                /// update stock by last stock updates from response data
                                                                if (data.stock_updates !== undefined){
                                                                    Models.update_stocks($rootScope,data.stock_updates);
                                                                }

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
                                                            }
                                                        }, ["'" + document_id + "'", "'" + $scope.document_sub_type + "'","'" + $scope.doc_type + "'"]);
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
                                                        /// update stock by last stock updates from response data
                                                        if (data.stock_updates !== undefined){
                                                            Models.update_stocks($rootScope,data.stock_updates);
                                                        }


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
                                                    }
                                                }, ["'" + document_id + "'", "'" + $scope.document_sub_type + "'","'" + $scope.doc_type + "'"]);
                                            });

                                        }
                                    });

                                    /// edit cancel
                                    $("#page_content").on("click",".edit-cancel-button,.delivery-challan-cancel-button,.undelivered-cancel-cancel-button,.add-cancel-button",function () {
                                        let document_id = $(this).attr("data-cancel-id");
                                        altair_documents.open_document($http,$scope,document_id);
                                    });


                                    /// withdrawal cancel
                                    $("#page_content").on("click",".withdrawal-cancel",function () {
                                        let document_id = $(this).attr("data-id");
                                        Models.request_sender($http,"update","withdrawal_cancel",function (response) {
                                            if (response.status){
                                                Models.notify("Withdrawal canceled");
                                                altair_documents.open_document($http,$scope,document_id);

                                            }

                                        },["'"+document_id+"'"]);
                                    });

                                    /// get courier api last status
                                    $("#page_content").on("click",".courier-last-status-button",function () {
                                        let button = $(this);
                                        let document_id = $(this).attr("data-id");
                                        Models.request_sender($http,"get","api_courier_last_status",function (response) {
                                            if (response.status){
                                                button.parent().append("<div class='hidden-print'>"+response.data+"</div>");
                                                button.remove();
                                            }

                                        },["'"+document_id+"'"]);
                                    });



                                    /// lc view
                                    $("#page_content").on("click",".document-lc-view",function () {
                                        let document_id = $(this).attr("data-id");
                                        altair_documents.lc_view($http,$scope,document_id);

                                    });


                                    $("#page_content").on("click","#document .cancel-button",function () {
                                        if ($scope.rows.length){
                                            altair_documents.open_document($http,$scope);
                                        }
                                        else{
                                            altair_documents.open_empty_document($http,$scope);
                                        }

                                    });

                                    if (Models.software_setting_by_key("invoice_optional_inputs",$rootScope).item_name_mask){
                                        $("#page_content").on("click",".item-mask-maker",function (e) {
                                            e.preventDefault();
                                            e.stopImmediatePropagation();
                                            let service_item = $(this).closest(".service-item");
                                            let options = Models.get_list_from_selectize(Models.get_selectize_instance(service_item.find(".branch-item-finder")));
                                            let option = Models.filter_in_array(options,{value:Models.get_selectize_instance(service_item.find(".branch-item-finder")).getValue()});
                                            service_item.find("[name='item_mask[]']").val("");
                                            if (option){
                                                service_item.find("[name='item_mask[]']").val(option.name);
                                            }
                                            Models.update_inputs();
                                        });
                                    }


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

                                    /// document authorized
                                    $("#page_content").on("click","button.application-document-authorize",function () {
                                        let document_id = $(this).attr("data-id");
                                        let status = $(this).hasClass('done') ? 1 : 2;

                                        let other = {
                                            data:{
                                                status,
                                                document_id
                                            }
                                        };
                                        Models.confirm(function () {
                                            Models.request_sender($http,"post","document_authorize",function (data) {
                                                if (data.status){
                                                    altair_documents.open_document($http,$scope,document_id);
                                                    let color_class = Models.authorize_status_class(status);
                                                    let status_name = Models.get_verified_status($rootScope,status);
                                                    let status_element = $("[data-document-id="+document_id+"]").find(".authorize-status");
                                                    Models.remove_badge_class(status_element);
                                                    status_element.addClass(color_class).text(status_name);
                                                }
                                            },[],other);
                                        });

                                    });

                                    /// requisition authorized
                                    $("#page_content").on("click","button.requisition-document-authorize",function () {
                                        let document_id = $(this).attr("data-id");
                                        let status = $(this).hasClass('done') ? 1 : 2;

                                        let other = {
                                            data:{
                                                status,
                                                document_id
                                            }
                                        };
                                        Models.confirm(function () {
                                            Models.request_sender($http,"post","requisition_document_authorize",function (data) {
                                                if (data.status){
                                                    let index = Models.index_number($scope.rows, "document_id", document_id);
                                                    if (index !== -1) {
                                                        $scope.rows.splice(index, 1);
                                                        $timeout(function () {
                                                            altair_documents.open_document($http, $scope);
                                                        });
                                                    }
                                                }
                                            },[],other);
                                        });

                                    });

                                    /// attendance request document authorized
                                    $("#page_content").on("click","button.attendance-document-authorize",function () {
                                        let document_id = $(this).attr("data-id");
                                        let status = $(this).hasClass('done') ? 1 : 2;

                                        let other = {
                                            data:{
                                                status,
                                                document_id
                                            }
                                        };
                                        Models.confirm(function () {
                                            Models.request_sender($http,"post","attendance_document_authorize",function (data) {
                                                if (data.status){
                                                    altair_documents.open_document($http,$scope,document_id);
                                                    let color_class = Models.authorize_status_class(status);
                                                    let status_name = Models.get_verified_status($rootScope,status);
                                                    let status_element = $("[data-document-id="+document_id+"]").find(".authorize-status");
                                                    Models.remove_badge_class(status_element);
                                                    status_element.addClass(color_class).text(status_name);
                                                }
                                            },[],other);
                                        });

                                    });


                                    /// document checked
                                    $("#page_content").on("click",".document-check",function () {
                                        let document_id = $(this).attr("data-id");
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
                                                        // console.log(data);
                                                        altair_documents.open_document($http,$scope,document_id);
                                                        let document_element = $("#documents_list").find("[data-document-id='"+document_id+"']");
                                                        let status_class = "uk-badge-danger";
                                                        if (data.check_status === 'Verified'){
                                                            status_class = "uk-badge-info";
                                                        }
                                                        else{
                                                            status_class = "uk-badge-warning";
                                                        }

                                                        document_element.find(".check-status").removeClass("uk-badge-danger uk-badge-warning uk-badge-info").addClass(status_class).text(data.check_status);
                                                    }
                                                },["'"+document_id+"'"],other);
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
                                    /// application document checked
                                    $("#page_content").on("click",".application-document-check",function () {
                                        let document_id = $(this).attr("data-id");
                                        let other = {
                                            data:{
                                                logged_user_id:logged_user_id,
                                                status_type:"verified",
                                                other_status:"",
                                            },
                                            form_name:".document-check-form"
                                        };
                                        Models.confirm_positive('Are you sure?',function () {
                                            Models.request_sender($http,"post","document_check",function (data) {
                                                if (data.status){
                                                    // console.log(data);
                                                    altair_documents.open_document($http,$scope,document_id);
                                                    let document_element = $("#documents_list").find("[data-document-id='"+document_id+"']");
                                                    let status_class = "uk-badge-danger";
                                                    if (data.check_status === 'Verified'){
                                                        status_class = "uk-badge-info";
                                                    }
                                                    else{
                                                        status_class = "uk-badge-warning";
                                                    }

                                                    document_element.find(".check-status").removeClass("uk-badge-danger uk-badge-warning uk-badge-info").addClass(status_class).text("Recommended");
                                                }
                                            },["'"+document_id+"'"],other);
                                        });


                                    });

                                    /// document manual delivery status update
                                    $("#page_content").on("click",".document-delivery-status",function () {
                                        let document_id = $(this).attr("data-id");
                                        let other = {
                                            data:{
                                                logged_user_id:logged_user_id
                                            },
                                            form_name:".document-delivery-status-form"
                                        };
                                        let template = $("#manual_delivery_status_template").html();
                                        if (template !== undefined){
                                            Models.confirm_positive(template,function () {
                                                Models.request_sender($http,"update","document_delivery_status_update",function (data) {
                                                    if (data.status){
                                                        // console.log(data);
                                                        altair_documents.open_document($http,$scope,document_id);
                                                        let document_element = $("#documents_list").find("[data-document-id='"+document_id+"']");
                                                        let status_class = Models.delivery_status_class(data.data);


                                                        document_element.find(".delivery-status").removeClass("uk-badge-danger uk-badge-warning uk-badge-info uk-badge-success").addClass(status_class).text(Models.delivery_status_name_by_code(data.data));
                                                    }
                                                },["'"+document_id+"'"],other);
                                            },function () {
                                                /// on cancel action
                                            },{
                                                onModalShow:function (modal) {
                                                    let elem = $(modal.dialog);
                                                    elem.addClass("content-modal");
                                                    Models.init_requirement();
                                                    Models.custom_selectize(".manual-delivery-status-selectize",{
                                                        onInitialize:function () {
                                                            this.setValue($("#document_preview").data().delivery_status);
                                                        }
                                                    });
                                                }
                                            });
                                        }


                                    });

                                    /// document clone
                                    $("#page_content").on("click",".document-clone",function () {
                                        let document_id = $(this).attr("data-id");
                                        let other = {
                                            data:{
                                                document_id:document_id
                                            },
                                        };
                                        let function_name = "";
                                        if ($scope.document_sub_type === "sale"){
                                            function_name = "add_invoice_clone";
                                        }
                                        else if ($scope.document_sub_type === "purchase"){
                                            function_name = "add_purchase_clone";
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
                                    // /// drop shipping
                                    // $("#page_content").on("click",".document-drop-shipping",function () {
                                    //     let document_id = $(this).attr("data-id");
                                    //     let other = {
                                    //         data:{
                                    //             document_id:document_id
                                    //         },
                                    //     };
                                    //
                                    //     Models.request_sender($http,"post","add_drop_shipping",function (data) {
                                    //         if (data.status){
                                    //             Models.notify("Drop shipping document create done");
                                    //             altair_documents.open_document($http,$scope,document_id);
                                    //
                                    //         }
                                    //     },[],other);
                                    //
                                    //
                                    // });



                                    /// document pos print
                                    $("#page_content").on("click",".pos-print",function () {
                                        Models.pos_print($http,$(this).attr("data-id"),$scope.root);

                                    });

                                    /// document-challan-mode
                                    $("#page_content").on("click",".document-challan-mode.hidden-for-challan-mode",function (e) {
                                        e.preventDefault();
                                        e.stopImmediatePropagation();

                                        Models.request_sender($http,"get","generate_challan_id",function (response) {
                                            $("#dummy_document_name").remove();
                                            if (response.status){
                                                $("#document_name").addClass("uk-hidden");
                                                $("#document_name").after("<h3 class=\"md-card-toolbar-heading-text large\" id=\"dummy_document_name\">\n" +
                                                    response.data+
                                                    "        </h3>");
                                                $(".hidden-for-challan-mode").addClass("uk-hidden");
                                                $(".visible-for-challan-mode").removeClass("uk-hidden");
                                                $(".print-time-text").removeClass("visible-print");
                                            }
                                        })

                                    });
                                    $("#page_content").on("click",".document-challan-mode.visible-for-challan-mode",function (e) {
                                        e.preventDefault();
                                        e.stopImmediatePropagation();
                                        $("#dummy_document_name").remove();
                                        $("#document_name").removeClass("uk-hidden");
                                        $(".hidden-for-challan-mode").removeClass("uk-hidden");
                                        $(".visible-for-challan-mode").addClass("uk-hidden");
                                        $(".print-time-text").addClass("visible-print");
                                        $("#document_preview tbody tr").removeClass("uk-hidden");

                                    });
                                    $("#page_content").on("click",".line-item-hidden",function (e) {
                                        e.preventDefault();
                                        e.stopImmediatePropagation();
                                        $(this).closest("tr").addClass("uk-hidden");

                                    });




                                    if (Models.software_setting_by_key('item_set',$scope.root)) {
                                        /// document item-set-quantity
                                        $("#page_content").on("keyup", ".item-set-quantity", function () {
                                            let quantity = $(this).val() || 1;
                                            let set_id = $(this).closest(".item-set-container").attr("data-set-id");
                                            let set_data = $(this).closest(".item-set-container").data("set_information");
                                            $(".service-item[data-set-id='" + set_id + "']").each(function () {
                                                let service_item = $(this);
                                                let item_info = Models.filter_in_array(set_data.items, {branch_item_id: service_item.find("select.document-service-name").val()});
                                                if (item_info) {
                                                    service_item.find("input[name='quantity[]']").val(item_info.quantity * quantity);

                                                }

                                            });
                                            Models.init_requirement();

                                        });
                                    }


                                    $("#page_content").on("click",".user-save",function (e) {
                                        let drop_shipping = 0;
                                        if ($(this).hasClass("drop-shipping")){
                                            drop_shipping = 1;
                                        }
                                        let user_type = "customer";
                                        if ($scope.doc_type === "bill"){
                                            user_type = "vendor";
                                        }
                                        if ($(this).hasClass("drop-shipping")){
                                            user_type = "customer";
                                        }
                                        e.stopImmediatePropagation();
                                        let user_form = $(".new-user-form");
                                        if (drop_shipping){
                                            user_form = $(".drop-shipping-new-user-form");
                                        }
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
                                        let doctor_field = user_form.find("[name='doctor']");
                                        let doctor_institute_field = user_form.find("[name='doctor_institute']");
                                        let gender_field = user_form.find("[name='gender']");
                                        let birth_date_field = user_form.find("[name='birth_date']");
                                        let name = name_field.val();
                                        let company_name = company_name_field.val();
                                        let email = email_field.val();
                                        let mobile = mobile_field.val();
                                        let address_line_1 = address_line_1_field.val();
                                        let address_line_2 = address_line_2_field.val();
                                        let english_address = english_address_field.val();
                                        let area = area_field.val();

                                        let birth_date = birth_date_field.val();
                                        let doctor = doctor_field.val();
                                        let doctor_institute = doctor_institute_field.val();
                                        let gender = gender_field.val();

                                        let bangla_company_name = bangla_company_name_field.val();
                                        let other = {
                                            data:{
                                                name:company_name,
                                                email:email,
                                                company_name:company_name,
                                                bangla_company_name:bangla_company_name,
                                                mobile:mobile,
                                                address_line_1:address_line_1,
                                                address_line_2:address_line_2,
                                                english_address:english_address,
                                                contact_person:name,
                                                birth_date:birth_date,
                                                doctor:doctor,
                                                doctor_institute:doctor_institute,
                                                gender:gender,
                                                area:area,
                                                active:1,
                                                from_document:1
                                            }
                                        };

                                        if ($('#user_edit_patient').length){
                                            if (document.querySelector('#user_edit_patient').checked) {
                                                other.data.patient = 1;
                                            }
                                        }


                                        if (sales_person.length){
                                            other.data.sales_person = sales_person.val();
                                        }
                                        $scope.rootScope = $rootScope;

                                        Models.request_sender($http,"post","add_customer_vendor",function (data) {
                                            if (data.status){
                                                let member_id = data.member_id;
                                                let other = {

                                                };
                                                Models.request_sender($http,"get","customer_vendor_info",function (data) {
                                                    if (data.user_id !== undefined) {
                                                        let user_selectize = $(".user-selector").get(0).selectize;
                                                        if (drop_shipping){
                                                            user_selectize = $(".drop-shipping-user-selector").get(0).selectize;
                                                        }
                                                        let user_name = data.name;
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

                                                        if ($('#user_edit_patient').length) {
                                                            if (document.querySelector('#user_edit_patient').checked) {
                                                                Models.get_selectize_instance(doctor_field).setValue('');
                                                                Models.get_selectize_instance(doctor_institute_field).setValue('');
                                                                Models.get_selectize_instance(gender_field).setValue('');
                                                                Models.get_selectize_instance(birth_date_field).setValue('');
                                                            }
                                                        }

                                                        let template = $(".user-template").html();
                                                        let compile = Handlebars.compile(template)(data);
                                                        if (drop_shipping){
                                                            $(".drop-shipping-user-info").html(compile);
                                                            Models.empty_service_item();
                                                        }
                                                        else{

                                                            $(".user-info").html(compile);
                                                            if ($(".drop-shipping-customer:visible").length){
                                                                Models.get_selectize_instance(".drop-shipping-user-selector").focus();
                                                            }
                                                            else{
                                                                Models.empty_service_item();
                                                            }
                                                        }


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
                    });

                });
            });

        });
    });

}]);
