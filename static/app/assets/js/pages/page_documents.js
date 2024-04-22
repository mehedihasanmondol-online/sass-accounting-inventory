let $document_card,
    $document_preview,
    $document_form,
    $document_edit_form,
    $documents_list_main,
    document_list_class, // main/sidebar list
    $invoice_add_btn,
    $invoice_edit_btn,
    $rootScope;
altair_documents  = {
    init: function($http,$scope,copy_list_side_bar=function () {}) {
        $rootScope = $scope.root;
        $document_card = $('#document'),
        $document_preview = $('#document_preview'),
        $document_form = $('#document_form'),
        $document_edit_form = $('#document_edit_form'),
        $documents_list_main = $('#documents_list'),
        document_list_class = '.documents_list', // main/sidebar list
        $invoice_add_btn = $('#document_add');
        // add new document
        altair_documents.add_new($http,$scope);
        /// edit document
        altair_documents.edit($http,$scope);
        altair_documents.cancel($http,$scope);
        altair_documents.drop_shipping($http,$scope);
        altair_documents.sticker_print($http,$scope);

        if ($scope.requisition_mode){
            altair_documents.add_requisition($http,$scope);
        }

        // open document
        let document_id = false;
        let with_delete = false;
        let url_document_id = $scope.route_params.document_id;
        if (url_document_id !== undefined){
            document_id = url_document_id;

        }
        if ($scope.route_params.document_id !== undefined){
            with_delete = $scope.route_params.with_delete;
        }


        if (document_id){
            let index_into_list = Models.index_number($scope.rows,"document_id",document_id);
            if (index_into_list === -1){
                altair_documents.get_document_item($http,$scope,document_id,function (items) {
                    for (let item of items){
                        $scope.rows.unshift(item);
                    }
                    $scope.timeout(function () {
                        altair_documents.open_document($http,$scope,items.length ? items[0].document_id : document_id);
                    });
                },with_delete)
            }
            else{
                altair_documents.open_document($http,$scope,document_id);
            }

        }
        else{
            altair_documents.open_document($http,$scope,document_id);
        }


        // print invoice btn
        altair_documents.print_document($scope);
        // search invoices
        // altair_documents.search_invoices();
    },
    action_reminder_fields:function(default_data={}){
        default_data.action_reminder_switch = (default_data.reminder_date || '0000-00-00') != '0000-00-00' ? 1 : 0;
        $(".document [name='note']").closest("div").before(Models.compiler($("#action_reminder_template").html() || '',default_data));
        Models.custom_selectize(".action-reminder-status",{
            options:[
                {
                    label:"Pending",
                    value:"Pending",
                },
                {
                    label:"Done",
                    value:"Done",
                },


            ],
            onInitialize:function () {
                this.setValue("Pending");
                if (default_data.action_reminder_switch){
                    this.setValue(default_data.reminder_status);
                }
            }
        });
        Models.init_requirement();
        $("#action_reminder_switch").change(function () {
            if ($(this).prop("checked")){
                $(".action-reminder-content").removeClass("uk-hidden");
            }
            else{
                $(".action-reminder-content").addClass("uk-hidden");
            }

        })
    },
    get_document_item:function($http,$scope,document_id,call_back,with_delete=false){
        $rootScope = $scope.root;
        let other = {
            data:{
                query_data:JSON.stringify({
                    document_type:$scope.doc_type,
                    type_option:$scope.document_sub_type,
                    document_id:document_id,
                })
            }
        };
        if (with_delete){
            other.data.with_delete = true;
        }
        Models.request_sender($http,"get","request_data_list",function (response) {
            if (response.data !== undefined){
                call_back([response.data]);
            }
            else{
                call_back([]);
            }
        },["'documents'",1,0,false],other);
    },
    document_disable:function(){
        $("#document_form,#document_edit_form,#document_add").addClass("disabled");
    },
    document_enable:function(){
        $("#document_form,#document_edit_form,#document_add").removeClass("disabled");
    },
    user_selectize:function($http,$scope){
        let selectize_create = true;
        if ($scope.document_sub_type === 'return' || $scope.document_sub_type === 'change' || $scope.doc_type === 'receipt' ){
            selectize_create = false;
        }

        let key_name = "customer";
        let ware_house_types = null;

        let user_type = "customer";
        if ($scope.doc_type === "bill" || $scope.document_sub_type === "payment" || $scope.document_sub_type === "payment_to_supplier" || $scope.document_sub_type === "collection_from_supplier" || $scope.document_sub_type === "supplier_balance_adjustment"){
            user_type = "vendor";
            key_name = "vendor";
        }
        else if ($scope.document_sub_type === "requisition" ){
            user_type = "distributor";
            key_name = "distributor";
        }

        $scope.http = $http;
        if (Models.software_setting_by_key("drop_shipping",$scope.root) && ($scope.document_sub_type === "purchase"  || ($scope.document_sub_type === "draft" && $scope.doc_type === "bill"))){

            if ($("#drop_shipping").prop("checked")){
                $(".drop-shipping-customer").removeClass("uk-hidden");
            }

            document.querySelector('#drop_shipping').onchange = function(e){
                if ($(this).prop("checked")){
                    $(".drop-shipping-customer").removeClass("uk-hidden");
                }
                else{
                    $(".drop-shipping-customer").addClass("uk-hidden");
                }
            };
            Models.customer_vendor_finder($http,$scope.root,{
                key_name:"drop_shipping_customer",
                user_type:"customer",
                element:".drop-shipping-user-selector",
                create:selectize_create,
                shortcut_tooltip:false,
                onInitialize:function(instance){
                    /// for new user add
                    let default_user_id = $(instance.$input).attr("data-default-value");
                    let options = {
                        type:"customer_vendor_area",
                    };
                    Models.tag_chooser($http,$scope,function (instance) {
                        let chemist_form = $(".drop-shippin-new-user-form");
                        instance.on("change",function (value) {
                            if (value !== ""){
                                chemist_form.find("[name='mobile']").focus();
                            }
                        });
                    },options,$scope.root);


                },
                onChange:function (value,instance) {
                    $(".drop-shipping-suggest-before-documents").addClass("uk-hidden");
                    let list = Models.get_list_from_selectize(instance);
                    let user_info = Models.custom_filter(list,"user_id",value);

                    if (user_info !== undefined){
                        let template = $(".user-template").html();
                        user_info.document_type = $scope.doc_type;
                        let compile = Handlebars.compile(template)(user_info);
                        $(".drop-shipping-user-info").html(compile);
                        let sale_person_instance = Models.get_selectize_instance(".sales-person-selectize");

                        if (sale_person_instance){
                            sale_person_instance.setValue(user_info.sale_person_id)
                        }

                        if (value === ""){
                            $(".drop-shipping-user-info").html("");
                            $(".add-new-vendor-button").removeClass("uk-hidden");
                        }
                        else{
                            /// item selectize

                            if ($(".document-service-name").length){

                                let item_selectize = $(".document-service-name").get(0).selectize;

                                if ($scope.document_sub_type === 'change'){
                                    item_selectize = $(".change-in-document-service-name").get(0).selectize;
                                }

                                Models.scroll_by_document_service(".drop-shipping-user-info");
                                // console.log(item_selectize);
                                if (item_selectize !== undefined){
                                    item_selectize.focus();
                                }

                            }

                            if ($(".drop-shipping-number-of-suggest").length){
                                Models.request_sender($http,"get","get_user_documents",function (response) {
                                    // console.log(response);
                                    if (response.data !== undefined){
                                        $(".drop-shipping-number-of-suggest").text(response.data.length);
                                        $(".drop-shipping-suggestion-description").html("<span class='uk-text-small uk-text-muted'>"+response.description+" "+$scope.root.currency+"</span>");
                                        let suggest_elem = $(".drop-shipping-suggest-before-documents");
                                        suggest_elem.removeClass("uk-hidden");
                                        suggest_elem.find(".uk-button-dropdown").addClass("disabled");
                                        if (response.data.length){
                                            suggest_elem.find(".uk-button-dropdown").removeClass("disabled");
                                            let list_template = $(".suggest-document-items-template").html();
                                            if (list_template !== undefined){
                                                list_template = Models.compiler(list_template,response.data);
                                                suggest_elem.find("ul").html(list_template);
                                            }

                                        }
                                        else{
                                            $(".add-new-vendor-button").removeClass("uk-hidden");
                                        }


                                    }
                                    else{
                                        $(".add-new-vendor-button").removeClass("uk-hidden");
                                    }
                                },["'"+value+"'","'sale'","'invoice'"]);
                            }


                        }
                    }
                    else{
                        if (value !== ""){
                            let user_form = $(".drop-shipping-new-user-form");
                            user_form.removeClass("uk-hidden");
                            let name_field = user_form.find("[name='company_name']");
                            name_field.val(value);
                            Models.scroll_by_document_service(user_form);

                            Models.update_inputs();
                            name_field.focus();
                            $(".drop-shipping-user-info").html("");
                        }

                    }
                    if (value === ""){
                        $(".drop-shipping-user-info").html("");
                        $(".add-new-vendor-button").removeClass("uk-hidden");
                    }
                    else{
                        $(".add-new-vendor-button").addClass("uk-hidden");
                    }
                    altair_uikit.reinitialize_grid_margin();
                }
            },$scope);
        }


        Models.customer_vendor_finder($http,$scope.root,{
            key_name:key_name,
            user_type:user_type,
            element:".user-selector",
            create:selectize_create,
            shortcut_tooltip:false,
            onInitialize:function(instance){
                /// for new user add
                let default_user_id = $(instance.$input).attr("data-default-value");
                let options = {
                    type:"customer_vendor_area",
                };
                Models.tag_chooser($http,$scope,function (instance) {
                    let chemist_form = $(".new-user-form");
                    instance.on("change",function (value) {
                        if (value !== ""){
                            chemist_form.find("[name='mobile']").focus();
                        }
                    });
                },options,$scope.root);


            },
            onChange:function (value,instance) {
                $(".suggest-before-documents").addClass("uk-hidden");
                let list = Models.get_list_from_selectize(instance);
                let user_info = Models.custom_filter(list,"user_id",value);

                if (user_info !== undefined){
                    let template = $(".user-template").html();
                    user_info.document_type = $scope.doc_type;
                    let compile = Handlebars.compile(template)(user_info);
                    $(".user-info").html(compile);
                    let sale_person_instance = Models.get_selectize_instance(".sales-person-selectize");

                    if (sale_person_instance){
                        sale_person_instance.setValue(user_info.sale_person_id)
                    }

                    if (value === ""){
                        $(".user-info").html("");
                        $(".add-new-vendor-button").removeClass("uk-hidden");
                    }
                    else{
                        /// item selectize

                        let drop_shipping = $("#drop_shipping").prop("checked") || 0;

                        if (!drop_shipping){
                            if ($(".document-service-name").length){

                                let item_selectize = $(".document-service-name").get(0).selectize;

                                if ($scope.document_sub_type === 'change'){
                                    item_selectize = $(".change-in-document-service-name").get(0).selectize;
                                }

                                Models.scroll_by_document_service(".user-info");
                                // console.log(item_selectize);
                                if (item_selectize !== undefined){
                                    item_selectize.focus();
                                }

                            }
                        }
                        else{
                            Models.get_selectize_instance(".drop-shipping-user-selector").focus();
                        }



                        if ($(".number-of-suggest").length){
                            Models.request_sender($http,"get","get_user_documents",function (response) {
                                // console.log(response);
                                if (response.data !== undefined){
                                    $(".number-of-suggest").text(response.data.length);
                                    $(".suggestion-description").html("<span class='uk-text-small uk-text-muted'>"+response.description+" "+$scope.root.currency+"</span>");
                                    let suggest_elem = $(".suggest-before-documents");
                                    suggest_elem.removeClass("uk-hidden");
                                    suggest_elem.find(".uk-button-dropdown").addClass("disabled");
                                    if (response.data.length){
                                        suggest_elem.find(".uk-button-dropdown").removeClass("disabled");
                                        let list_template = $(".suggest-document-items-template").html();
                                        if (list_template !== undefined){
                                            list_template = Models.compiler(list_template,response.data);
                                            suggest_elem.find("ul").html(list_template);
                                        }

                                    }
                                    else{
                                        $(".add-new-vendor-button").removeClass("uk-hidden");
                                    }


                                }
                                else{
                                    $(".add-new-vendor-button").removeClass("uk-hidden");
                                }
                            },["'"+value+"'","'"+$scope.document_sub_type+"'","'"+$scope.doc_type+"'"]);
                        }


                    }
                }
                else{
                    if (value !== ""){
                        let user_form = $(".new-user-form");
                        user_form.removeClass("uk-hidden");
                        let name_field = user_form.find("[name='company_name']");
                        name_field.val(value);

                        if (user_type === 'customer' && Models.software_setting_by_key("invoice_optional_inputs",$scope.root).customer_id_show) {
                            Models.request_sender($http, "get", "customer_enrol_basic_info", function (data) {
                                if (data.status) {
                                    user_form.find("[name='member_id']").val(data.data.member_id);
                                    Models.init_requirement();
                                    name_field.focus();
                                }

                            });
                        }

                        Models.scroll_by_document_service(user_form);

                        Models.update_inputs();
                        name_field.focus();
                        $(".user-info").html("");
                    }

                }
                if (value === ""){
                    $(".user-info").html("");
                    $(".add-new-vendor-button").removeClass("uk-hidden");
                }
                else{
                    $(".add-new-vendor-button").addClass("uk-hidden");
                }
                altair_uikit.reinitialize_grid_margin();
            }
        },$scope);



    },
    receipt_reference_requirement:function($http,$rootScope){
        Models.controller_finder($http,$rootScope,{
            element:".sales-person-selectize",
            controller_type:'admin',
            tag:$rootScope.basic_info.profile_tag_types.assign_by,
        });
    },
    receipt_recurring_requirement:function($http,$rootScope){
        Models.custom_selectize(".recurring-type-selectize",{
            options:[
                {
                    label:"Year",
                    value:"year"
                },
                {
                    label:"Month",
                    value:"month"
                },

            ],
            onInitialize:function () {
                this.setValue("month")
            },
        });


        Models.payment_selectize($http,$rootScope,{
            branch_id:Models.logged_branch_id($rootScope)
        });
    },

    qrcode_scanner_visible:function(){
        $(".document-qr-scanner").removeClass("uk-hidden");
    },
    qrcode_scanner_hidden:function(){
        $(".document-qr-scanner").addClass("uk-hidden");
    },

    add_new: function($http,$scope) {
        /// add new off when distribution requisition mode 1
        if ($scope.requisition_mode){
            return false;
        }
        $rootScope = $scope.root;
        let invoice_calculation = null;

        if($invoice_add_btn) {

            let insert_form = function() {

                let $document_form_template = $('#document_form_template'),
                    card_height = $document_card.height(),
                    content_height = $document_card.find('.md-card-content').innerHeight(),
                    document_form_template_content = $document_form_template.html();
                    let context = {
                        currency:$scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" ? '$' : $scope.root.currency,
                        current_date:$scope.current_date,
                        logged_user_type:$scope.root.logged_user_type,
                        software_info:Models.software_info($scope.root),
                        document_type: $scope.doc_type,
                        document_type_option: $scope.document_sub_type,
                        document_type_option_name:$scope.document_type_option_name,
                        manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                        doctor_and_patient:Models.software_setting_by_key('doctor_and_patient',$scope.root),
                    };
                    let user_type = "customer";
                    if ($scope.doc_type === "bill"){
                        user_type = "vendor";
                    }
                    let default_due_day = 0;
                    if (Models.bangla_switch()){
                        default_due_day = Models.number_conversion(default_due_day);
                    }
                    if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase" ){
                        Object.assign(context,{
                            user_type: user_type,
                            default_due_day: default_due_day,
                            discount_permission:Models.permission_of_part("invoice_discount",$scope.root),
                            invoice_flat_rate:Models.permission_of_part("invoice_flat_rate",$scope.root),
                            invoice_draft_switch:Models.menu_permission('invoice/draft',$scope.root)

                        });

                    }
                    else if ($scope.document_sub_type === "transfer" || $scope.document_sub_type === "stock-requisition" || $scope.document_sub_type === "damage"  || $scope.document_sub_type === "contra" || $scope.document_sub_type === "earning-transfer" || $scope.doc_type === "requisition"){
                        Object.assign(context,{
                            branch_id: Models.logged_branch_id($rootScope),

                        });
                    }
                    else if ($scope.document_sub_type === "stock-in" ){
                        Object.assign(context,{
                            draft_switch:Models.menu_permission('requisition/stock-in',$rootScope)

                        });
                    }
                    else if ($scope.document_sub_type === "collection_from_customer" || $scope.document_sub_type === "payment_to_customer" || $scope.document_sub_type === "customer_balance_adjustment" || $scope.document_sub_type === "supplier_balance_adjustment" || $scope.document_sub_type === "collection_from_recharge" || $scope.document_sub_type === "payment_to_supplier"  || $scope.document_sub_type === "collection_from_supplier" ){
                        Object.assign(context,{
                            user_switch:1

                        });
                    }
                    else if ($scope.document_sub_type === "collection" || $scope.document_sub_type === "payment" ){
                        Object.assign(context,{
                            reference:1

                        });
                    }
                    else if ($scope.document_sub_type === "sales_contract" ){
                        Object.assign(context,{
                            terms_note:Models.software_setting_by_key("document_terms_and_condition",$rootScope).sales_contract

                        });
                    }
                    else if ($scope.document_sub_type === "master_pi" ){
                        Object.assign(context,{
                            terms_note:Models.software_setting_by_key("document_terms_and_condition",$rootScope).master_pi

                        });
                    }









                    document_form_template_content = Handlebars.compile(document_form_template_content)(context);
                // remove "uk-active" class form invoices list
                $(document_list_class).find('.md-list-item-active').removeClass('md-list-item-active');
                // set height for card-single
                $document_card.height(card_height);

                $document_form
                    .hide()
                    // add form to card
                    .html(document_form_template_content)
                    // set height for card content
                    .find('.md-card-content').innerHeight(content_height);
                if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "draft" || $scope.document_sub_type === "quotation" || $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" ||$scope.document_sub_type === "requisition" ||$scope.document_sub_type === "purchase"){
                    // user selector
                    altair_documents.invoice_bill_form_requirement($scope,$http);

                    if ($scope.document_sub_type === "purchase") {
                        Models.get_lc_last_update($http,$scope.root,function (lc_update) {
                            $("[name='exchange_rate']").val(lc_update.exchange_rate);
                            $("[name='exchange_currency']").val(lc_update.exchange_currency);
                            Models.init_requirement();
                        })
                    }

                }

                else if ($scope.document_sub_type === "return"){
                    // user
                    altair_documents.return_form_requirement($scope,$http);

                }
                else if ($scope.doc_type === "manufacture" ){
                    // manufacture template
                    altair_documents.manufacture_form_requirement($scope,$http);

                }

                else if ($scope.document_sub_type === "change"){
                    // user
                    altair_documents.change_form_requirement($scope,$http);

                }
                else if ($scope.doc_type === "requisition"){
                    altair_documents.distribution_requisition_form_requirement($scope,$http,true);

                }
                else if ($scope.document_sub_type === "transfer" || $scope.document_sub_type === "stock-requisition" || $scope.document_sub_type === "damage" || $scope.document_sub_type === "contra"){
                    //
                    altair_documents.requisition_form_requirement($scope,$http,false,{
                        OnToBranchChange:function (value,instance) {
                            if ($scope.document_sub_type === 'contra'){
                                let to_payment_instance = Models.get_selectize_instance(".to-payment-method-selectize");
                                if (to_payment_instance){
                                    to_payment_instance.clearOptions();

                                    Models.get_bank_cashes($http,$scope.root,function (bank_cashes) {
                                        for (let bank of bank_cashes){
                                            bank.label = bank.name;
                                            bank.value = bank.id;
                                            bank.account_number = bank.description;
                                            if (bank.bank_type === "cash"){
                                                bank.account_number = "";
                                            }
                                            to_payment_instance.addOption(bank);
                                        }

                                    },value,true);
                                }


                            }
                        },
                        stock_required: $scope.document_sub_type !== 'stock-requisition'
                    });

                }

                else if ($scope.document_sub_type === "earning-transfer"){

                    Models.branch_finder($http,$scope.root,{
                        element:".from-branch-chooser",
                        onChange:function (value) {

                            Models.request_sender($http,"get","get_earning_transfer_data",function (response) {
                                if (response.status){
                                    $(".earning-transfer-amount").text(response.data.gross_profit + " " + $scope.root.currency);
                                    $("[name='amount']").val(response.data.gross_profit);
                                    $("[name='issue_date']").val(response.end_date);
                                    Models.init_requirement();
                                }
                            },[],{
                                data:{
                                    branch_id:value
                                }
                            });
                        },
                        onInitialize:function (instance) {
                            instance.addOption({
                                label:"All",
                                name:"All",
                                value:"all",
                                address:""
                            });
                        }
                    });

                }

                else if ($scope.document_sub_type === "collection" || $scope.document_sub_type === "payment" || $scope.document_sub_type === "payment_to_supplier" || $scope.document_sub_type === "collection_from_supplier" || $scope.document_sub_type === "collection_from_customer" || $scope.document_sub_type === "payment_to_customer" || $scope.document_sub_type === "customer_balance_adjustment" || $scope.document_sub_type === "supplier_balance_adjustment" || $scope.document_sub_type === "collection_from_recharge"){

                    altair_documents.append_receipt_service($http,$scope);
                    altair_documents.user_selectize($http,$scope);
                    altair_documents.receipt_reference_requirement($http,$scope.root);

                }
                else if ($scope.document_sub_type === "recurring_in" || $scope.document_sub_type === "recurring_out"){
                    altair_documents.append_receipt_service($http,$scope);
                    altair_documents.receipt_recurring_requirement($http,$scope.root);

                }
                else if ($scope.doc_type === "payroll" && $scope.document_sub_type === 'salary'){
                    // user selector
                    altair_documents.salary_form_requirement($scope,$http);

                }
                else if ($scope.doc_type === "payroll"){
                    // user selector
                    altair_documents.application_form_requirement($scope,$http);

                }





                // invoice due-date radio boxes
                altair_md.checkbox_radio();

            };

            // show invoice form on animation complete
            let show_form = function(call_back=function () {}) {
                $document_card.css({
                    'height': ''
                });
                $document_form.show();
                $document_preview.html('');
                $document_edit_form.html('');
                altair_documents.qrcode_scanner_visible();
                setTimeout(function() {
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                    call_back();
                },560); //2 x animation duration
            };


            // show invoice form on fab click event
            $invoice_add_btn.on('click', function (e) {
                e.stopImmediatePropagation();
                e.preventDefault();
                altair_md.card_show_hide($document_card,insert_form,function () {
                    show_form(function () {
                        if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase" || $scope.document_sub_type === "draft" || $scope.document_sub_type === "quotation" || $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" || $scope.document_sub_type === "requisition"){

                            $("#invoice-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 150){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });

                            $("[name='row_number']").focus().select();
                            if ($scope.document_sub_type === 'purchase'){

                                $('#lc').on('ifChecked', function(event){
                                    $(".lc-field").removeClass("uk-hidden");
                                    altair_uikit.reinitialize_grid_margin();
                                });
                                $('#lc').on('ifUnchecked', function(event){
                                    $(".lc-field").addClass("uk-hidden");
                                    altair_uikit.reinitialize_grid_margin();
                                });

                            }

                        }

                        else if($scope.document_sub_type === "return" || $scope.document_sub_type === "bill_return" ){
                            $("#return-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 150){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });

                        }
                        else if($scope.doc_type === "manufacture" ){
                            $("#invoice-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 150){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });


                        }

                        else if($scope.document_sub_type === "contra" ){
                            Models.custom_selectize(".payment-method-selectize", {
                                onInitialize: function () {
                                    let instance = this;
                                    Models.get_bank_cashes($http,$scope.root,function (bank_cashes) {
                                        for (let bank of bank_cashes){
                                            bank.label = bank.name;
                                            bank.value = bank.id;
                                            bank.account_number = bank.description;
                                            if (bank.bank_type === "cash"){
                                                bank.account_number = "";
                                            }
                                            instance.addOption(bank);
                                        }

                                    });
                                }
                            });

                            Models.custom_selectize(".to-payment-method-selectize", {
                                onInitialize: function () {

                                }
                            });


                        }

                        else if($scope.document_sub_type === "change"){
                            $("#change-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 150){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });


                        }


                        else if($scope.document_sub_type === "damage"){
                            Models.branch_finder($http,$scope.root,{
                                element:".from-branch-chooser"
                            });


                            $('#document_form_append_service_btn').on('click', function (e) {
                                e.stopImmediatePropagation();
                                e.preventDefault();
                                // append service to transfer form
                                altair_documents.append_required_stock_service($http,$scope);

                            });

                        }


                        else if($scope.doc_type === "receipt"){

                            $("#invoice-form-content").on("scroll",function () {

                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 150){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });

                            invoice_calculation = Models.receipt_calculation($scope);


                            $('#document_form_append_service_btn').on('click', function (e) {
                                e.stopImmediatePropagation();
                                e.preventDefault();
                                // append service to receipt form
                                altair_documents.append_receipt_service($http,$scope);

                            });



                        }

                        if ($scope.document_sub_type === 'quotation' || $scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi'){
                            Models.ck_editor_init().init({
                                element:"HeaderNoteCKEditor",
                                onInit:function (instance) {
                                    HeaderNoteEditor = instance;
                                },
                            });


                        }

                        if ($scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi'){
                            Models.ck_editor_init().init({
                                element:"TermsNoteCKEditor",
                                onInit:function (instance) {
                                    TermsNoteCKEditor = instance;
                                },
                            });


                        }

                        if ($scope.doc_type === 'payroll'){

                            let options = {
                                type:"application_tag",
                            };

                            Models.tag_chooser($http,$scope,function (instance) {

                            },options,$scope.root);
                        }

                        Models.multiple_image_uploader().init({},function () {
                            if (Models.software_setting_by_key("document_action_reminder",$scope.root)){
                                altair_documents.action_reminder_fields();
                            }

                        });

                        /// note and other helper for by key press
                        //note
                        Models.document_helper_suggester("note","#document_form [name='note']",$scope,$http);
                        //
                        //remarks
                        Models.document_helper_suggester("remarks","#document_form [name='remarks']",$scope,$http);
                    });
                },undefined);

                if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "cash_bill"){
                    /// invoice/bill calculation
                    invoice_calculation = Models.invoice_bill_calculation($scope);
                }
                $("[data-button-name='save_and_new']").addClass("uk-hidden");
                Models.init_requirement();

            });

        }
    },

    add_requisition: function($http,$scope) {
        $rootScope = $scope.root;
        let invoice_calculation = null;
        if($invoice_add_btn) {

            let insert_form = function(document_data) {

                let $document_form_template = $('#document_requisition_form_template'),
                    card_height = $document_card.height(),
                    content_height = $document_card.find('.md-card-content').innerHeight(),
                    document_form_template_content = $document_form_template.html();
                    let context = {
                        distributor_id:$scope.distributor_id,
                        currency:$scope.root.currency,
                        current_date:$scope.current_date,
                        logged_user_type:$scope.root.logged_user_type,
                        software_info:Models.software_info($scope.root),
                        document_type: $scope.doc_type,
                        document_type_option: $scope.document_sub_type,
                        document_type_option_name:$scope.document_type_option_name,
                        manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                    };
                    Object.assign(context,document_data);

                    document_form_template_content = Handlebars.compile(document_form_template_content)(context);
                // remove "uk-active" class form invoices list
                $(document_list_class).find('.md-list-item-active').removeClass('md-list-item-active');
                // set height for card-single
                $document_card.height(card_height);

                $document_form
                    .hide()
                    // add form to card
                    .html(document_form_template_content)
                    // set height for card content
                    .find('.md-card-content').innerHeight(content_height);
                altair_documents.distribution_requisition_form_requirement($scope,$http,true);
                // invoice due-date radio boxes
                altair_md.checkbox_radio();

            };

            // show invoice form on animation complete
            let show_form = function(call_back=function () {}) {
                $document_card.css({
                    'height': ''
                });
                $document_form.show();
                $document_preview.html('');
                $document_edit_form.html('');
                setTimeout(function() {
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                    call_back();
                },560); //2 x animation duration
            };

            // show invoice form on fab click event
            $invoice_add_btn.on('click', function (e) {
                e.stopImmediatePropagation();
                e.preventDefault();
                Models.request_sender($http,'get','requisition_data',function (document_data) {

                    altair_md.card_show_hide($document_card,insert_form,function () {
                        show_form(function () {
                            $("#invoice-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 20){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });
                            Models.multiple_image_uploader().init();
                            $("[name='row_number']").focus().select();

                        });
                    },document_data.data);

                    invoice_calculation = Models.invoice_bill_calculation($scope);
                    $("[data-button-name='save_and_new']").addClass("uk-hidden");
                    Models.init_requirement();
                },["'"+$scope.distributor_id+"'"]);


            });


        }
    },
    requisition_form_requirement:function($scope,$http,edit=false,options = {}){
        let default_options = {
            OnToBranchChange:function () {

            },
            stock_required:true
        };

        Object.assign(default_options,options);

        Models.branch_finder($http,$scope.root,{
            element:".from-branch-chooser",
            onInitialize:function (instance) {
                Models.selectize_height_reinitialized(instance);
            }
        });
        Models.branch_finder($http,$scope.root,{
            element:".branch-chooser",
            onInitialize:function (that) {
                if ($scope.document_sub_type !== 'contra'){
                    that.removeOption(Models.logged_branch_id($scope.root));
                }

            },
            onChange:function (value,instance) {
                default_options.OnToBranchChange(value,instance);
            }
        });

        let $rootScope = $scope.root;
        Models.controller_finder($http,$rootScope,{
            element:".sales-person-selectize",
            controller_type:'admin',
            multiple:true
        });


        altair_documents.append_required_stock_service($http,$scope,edit,default_options.stock_required);
        if (edit){
            let last_item = $(".service-item:nth-last-of-type(1)");
            last_item.prev("hr").remove();
            last_item.remove();
        }

        $('#document_form_append_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to transfer form
            altair_documents.append_required_stock_service($http,$scope,edit,default_options.stock_required);

        });

    },
    application_form_requirement:function($scope,$http,edit=false){

        Models.dropify({
            messages: {
                'default': 'Support document image',
            }
        });


        Models.controller_finder($http,$scope.root,{
            element:".document-teacher-selectize",
            controller_type:'admin',
            multiple:true,
            onInitialize:function (instance) {
                instance.addOption({
                    label:"All",
                    name:"All",
                    value:"all",
                    designation:"",
                    user_type:"",
                    mobile:"",
                });

                instance.setValue(Models.logged_user_id($scope.root));
            }
        });

        Models.controller_finder($http,$scope.root,{
            element:".document-to-selectize",
            controller_type:'admin',
            multiple:true,
            key_name:"application_to",
            onInitialize:function (instance) {
            }
        });


        Models.request_sender($http,"get","is_application_confirmation_permitted",function (response) {
            if (response.data == 1){
                $(".document-user-selectize-area").removeClass("uk-hidden");
            }
        });

        $("#application_type_tab").on("change.uk.tab",function (event,active) {
            let tab_name = active.find("a").text();
            if (!$("#application_type_input").length){
                $("#document_form .add-document").prepend("<input id='application_type_input' type='hidden' name='type'/>");
            }
            $("#application_type_input").val(tab_name);

        });



    },
    salary_form_requirement:function($scope,$http,edit=false){

        Models.dropify({
            messages: {
                'default': 'Support document image',
            }
        });


        Models.controller_finder($http,$scope.root,{
            element:".document-teacher-selectize",
            controller_type:'admin',
            multiple:true,
            onInitialize:function (instance) {

            }
        });

        Models.request_sender($http,"get","admin_dates",function (response) {
            if (response.status) {
                $scope.date_range_start_date = response.data.start_date;
                $scope.date_range_end_date = response.data.end_date;
            }

            Models.date_type_selectize();

            Models.date_shortcut_of_report(function () {
            },{
                start_date:response.data.start_date,
                end_date:response.data.end_date,
                default_value:'This month'
            });

        });


    },

    distribution_requisition_form_requirement:function($scope,$http,edit=false){
        invoice_calculation = Models.invoice_bill_calculation($scope);
        let software_info = Models.software_info($scope.root);

        Models.dropify({
            messages: {
                'default': 'Support document image',
            }
        });


        let item_value_set = false;
        // append services to invoice form
        let append_service = function() {
            let $invoice_services = $document_form.find('#form_document_services');
            let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;

            let context = {
                software_info:software_info,
                manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                service_id:service_id,
                invoice_flat_rate:Models.permission_of_part("invoice_flat_rate",$scope.root),
                document_type_option:$scope.document_sub_type,
                requisition_mode:$scope.requisition_mode,
            };
            let $document_form_template_services = $('#document_form_template_services');
            let template = $document_form_template_services.html();
            template = Handlebars.compile(template)(context);
            let services = $invoice_services.append(template);
            // invoice md inputs
            if (!Models.fast_sale_mode()){
                altair_md.inputs();
                altair_md.checkbox_radio();
                // invoice textarea autosize
                altair_forms.textarea_autosize();
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();

            }

            altair_documents.new_item_field_off($(".service-item:nth-last-of-type(1)"));


            let key_name = "branch_item";
            $scope.http = $http;

            altair_documents.item_selectize_requirement(key_name,false,$http,$scope,false,false);


            return services;
        };


        append_service();
        if (edit){
            let last_item = $(".service-item:nth-last-of-type(1)");
            last_item.prev("hr").remove();
            last_item.remove();
        }

        if ($('.service-item').length){
            $('#document_form_append_service_btn').addClass("uk-hidden");
        }
        else{
            append_service();
        }

        $('#document_form_append_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to invoice form
            let service = append_service();
            let new_service = service.find(".service-item:nth-last-of-type(1)");
            let item_element = new_service.find(".document-service-name");
            if (item_element.length){
                /// item selectize
                let item_selectize = item_element.get(0).selectize;
                let previous_service_item = Models.previous_service_item_elem(new_service);
                if (previous_service_item){
                    Models.scroll_by_document_service(previous_service_item);
                }
                else{
                    Models.scroll_by_document_service(item_selectize);
                }
            }
            altair_documents.focus_last_item_field();


        });

        $('.calculate-button').on('click', function (e) {
            e.stopImmediatePropagation();
            invoice_calculation.calculation(true);
        });

        function requisition_all_deselect(){
            $(".service-item [type='checkbox']").iCheck('uncheck');
        }

        $('#requisition_select_all').on('ifUnchecked', function(event){
            requisition_all_deselect();
        });
        $('#requisition_select_all').on('ifChecked', function(event){
            requisition_all_deselect();
            $(".service-item").each(function () {
                $(this).find("[type='checkbox']").iCheck('check');
            });


        });

    },
    items_loaded:false,
    item_selectize_requirement:function(key_name,dropDownAnimation,$http,$scope,stock_required,create=false,inventory_type=false,inventory_type_tooltip=true,rate_field_update=true,options = {}){
        let default_options = {
            itemOnInitialize:function () {

            }
        };

        Object.assign(default_options,options);

        let size_switch = Models.software_setting_by_key('item_additional_fields',$scope.root).size.active;
        let manufacture_switch = Models.is_manufacture_switch_on($scope.root);
        Models.custom_selectize("#form_document_services .document-service-unit",{
            dropDownAnimation:dropDownAnimation,
            onChange:function (value) {
                /// item rate convert by unit
                let service_item = $(this.$input).closest(".service-item");
                let item_info = service_item.data();
                let rate = service_item.find("[name='rate[]']").val();
                rate = Models.number_conversion(rate,"b2e");
                let unit_id = value;
                if (unit_id !== ""){
                    let input_unit = Models.filter_in_array(item_info.units,{id:unit_id});
                    let item_name = item_info.name;
                    if (input_unit){
                        rate = Models.item_unit_price(rate,item_info.default_unit_id,item_info,input_unit.id);
                    }
                    else{
                        Models.notify("Input unit info not found of "+item_name);
                    }
                }
                service_item.find("[name='rate[]']").val(Models.number_conversion(rate,"e2b"));
                if (unit_id !== ""){
                    invoice_calculation.calculation();
                }


            },

        });

        Models.tags_maker("#form_document_services .parts-number-tags",{


        });
        Models.tags_maker("#form_document_services .rack-tags",{
            create:function (input) {
                let instance = this;
                let service_item = $(this.$input).closest(".service-item");
                if (service_item.find(".branch-item-finder").val() !== ""){

                    Models.request_sender($http,"post","add_rack",function (response) {
                        if (!response.status){
                            this.setValue("");
                            this.removeOption(input);
                        }
                        else{
                            $scope.$applyAsync(function () {
                                let index = Models.index_number($scope.root[key_name].items,"branch_item_id",service_item.find(".branch-item-finder").val());
                                if (index !== -1){
                                    $scope.root[key_name].items[index].racks = response.data;
                                }

                            });
                        }
                    },["'"+input+"'","'"+service_item.find(".branch-item-finder").val()+"'"])

                    return {
                        label:input,
                        value:input,
                        name:input
                    }
                }
                else{
                    return false;
                }
            },
            onInitialize:function () {
                let instance = this;
                $(this.$input).closest(".add-rack-field").find('.rack-delete-button').click(function () {
                    if (instance.getValue() !== ""){
                        Models.request_sender($http,"other","delete_rack",function (response) {
                            if (response.status){
                                instance.removeOption(instance.getValue());
                                instance.removeOption(instance.getValue());

                                $scope.$applyAsync(function () {
                                    let index = Models.index_number($scope.root[key_name].items,"branch_item_id",$(instance.$input).closest(".service-item").find(".branch-item-finder").val());
                                    if (index !== -1){
                                        $scope.root[key_name].items[index].racks = response.data;
                                    }

                                });

                            }
                        },["'"+instance.getValue()+"'","'"+$(instance.$input).closest(".service-item").find(".branch-item-finder").val()+"'"]);

                    }

                });
            },
            onChange:function (value) {
                console.log(this)
                if (this.items.length == 1){
                    $(this.$input).closest(".add-rack-field").find('.rack-delete-button').removeClass("uk-hidden");
                }
                else{
                    $(this.$input).closest(".add-rack-field").find('.rack-delete-button').addClass("uk-hidden");
                }

            }


        });

        Models.custom_selectize("#form_document_services .document-service-size",{
            dropDownAnimation:dropDownAnimation,
            onChange:function (value) {

            },

        });

        Models.custom_selectize("#form_document_services .document-service-inventory-type",{
            dropDownAnimation:dropDownAnimation,
            onChange:function (value) {
                // if (inventory_type_tooltip){
                //
                // }
                Models.inventory_type_setter_above_item(this);

            },

        });

        if (Models.software_setting_by_key("item_warranty",$scope.root)){
            Models.tags_maker(".labels",{
                plugins: {
                    'remove_button': {
                        label: ''
                    }
                },
                placeholder:"Serials",
            });
        }


        Models.branch_item_finder($http,$scope.root,{
            key_name:key_name,
            document_type:$scope.doc_type,
            dropDownAnimation:dropDownAnimation,
            stock_required:stock_required,
            inventory_type:inventory_type,
            shortcut_tooltip:false,
            last_purchase_cost:$scope.document_sub_type === 'sale' && Models.software_setting_by_key('invoice_optional_inputs',$scope.root).last_purchase_cost,
            create,
            onChange:function (value,instance) {
                let list = Models.get_list_from_selectize(instance);
                // filter this item info
                let item_info = Models.custom_filter(list,"branch_item_id",value);
                let this_service = $(instance.$input).closest(".service-item");
                let this_unit_selecter = Models.get_selectize_instance(this_service.find(".document-service-unit"));
                let this_part_number_selecter = Models.get_selectize_instance(this_service.find(".parts-number-tags"));
                let this_rack_selecter = Models.get_selectize_instance(this_service.find(".rack-tags"));
                let this_size_selecter = Models.get_selectize_instance(this_service.find(".document-service-size"));
                let this_inventory_type_selecter = Models.get_selectize_instance(this_service.find(".document-service-inventory-type"));
                let new_created = false;
                altair_documents.new_item_field_off(this_service);
                this_service.find(".uk-width-medium-9-10 .item-selectize-image").remove();
                if (this_unit_selecter){
                    if (item_info !== undefined){

                        if (item_info.created){
                            new_created = true;
                            altair_documents.new_item_field_on(this_service,$scope,$http);
                            altair_uikit.reinitialize_grid_margin();
                        }
                        else{
                            if (Models.software_setting_by_key("invoice_optional_inputs",$scope.root).item_preview){
                                this_service.find(".uk-width-medium-9-10").addClass("uk-position-relative");
                                this_service.find(".uk-width-medium-9-10").prepend("<img class='item-selectize-image' data-uk-lightbox=\"{group:'gallery'}\" src='"+item_info.image+"' href='"+item_info.image+"'/>");

                            }

                            Models.item_inventory_types($http,item_info,function (inventory_types) {
                                Models.item_sizes($http,item_info,function (sizes) {
                                    Models.item_units($http,item_info,function (units) {
                                        //কোন একটা অজানা কারনে একবার clear করলে হয়না । তাই দুইবার  clear করা হয়েছে।
                                        this_unit_selecter.clearOptions();
                                        this_unit_selecter.clearOptions();
                                        if (size_switch && this_size_selecter){
                                            this_size_selecter.clearOptions();
                                            this_size_selecter.clearOptions();
                                        }
                                        if (manufacture_switch && this_inventory_type_selecter){
                                            this_inventory_type_selecter.clearOptions();
                                            this_inventory_type_selecter.clearOptions();
                                        }
                                        


                                        let i=0;
                                        for (let item of units){
                                            item.label = item.unit_name;
                                            item.value = item.id;
                                            this_unit_selecter.addOption(item);
                                            if (i===0){
                                                this_unit_selecter.setValue(item.id,"silent");
                                            }
                                            i++;
                                        }

                                        let default_unit_id = $(this_unit_selecter.$input).attr("data-default-value");
                                        if (default_unit_id !== undefined) {
                                            this_unit_selecter.setValue(default_unit_id,"silent");
                                        }

                                        Models.recommended_additional_stock_default_set(
                                            {
                                                size:sizes,
                                                inventory_type:inventory_types,
                                                combined:item_info.combined_stocks,
                                            }
                                            ,
                                            {
                                                size:this_size_selecter,
                                                inventory_type:this_inventory_type_selecter
                                            },
                                            {
                                                size:size_switch,
                                                inventory_type:manufacture_switch
                                            },
                                            instance,
                                            stock_required,
                                            Models.basic_info_by_key('inventory_types',$scope.root)

                                        );




                                        /// if default value available
                                        if (instance.getValue() === $(instance.$input).attr("data-default-value")){
                                            let default_unit_id = $(this_unit_selecter.$input).attr("data-default-value");
                                            if (default_unit_id !== undefined){
                                                this_unit_selecter.setValue(default_unit_id,"silent");
                                            }

                                        }

                                        if (this_part_number_selecter){
                                            item_info.parts_number.split(",").forEach(function (item) {
                                                if (item!==""){
                                                    this_part_number_selecter.addOption({
                                                        name:item,
                                                        label:item,
                                                        value:item
                                                    });
                                                    this_part_number_selecter.addItem(item);
                                                }

                                            })

                                        }
                                        if (this_rack_selecter){
                                            item_info.racks.forEach(function (item) {
                                                this_rack_selecter.addOption({
                                                    name:item.rack_name,
                                                    label:item.rack_name,
                                                    value:item.rack_name
                                                });

                                            })

                                        }





                                        Models.put_data_in_service($scope,item_info,this_service,function () {
                                            setTimeout(function () {

                                                if ($scope.document_sub_type === "sale"){
                                                    if (Models.software_setting_by_key("invoice_optional_inputs",$scope.root).last_price_recommendation && !Models.fast_sale_mode()){
                                                        Models.request_sender($http,"get","user_last_price",function (last_price_response) {
                                                            if (last_price_response.status){
                                                                this_service.find("[name='rate[]']").val(last_price_response.data);
                                                                Models.update_inputs();

                                                            }
                                                        },["'"+$(".user-selector").val()+"'","'"+value+"'"]);
                                                    }

                                                }

                                                if (value !== ""){
                                                    this_service.find("[name='quantity[]']").focus().select();
                                                }

                                                if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase" || $scope.document_sub_type === "draft" || $scope.document_sub_type === "quotation" || $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" || $scope.document_sub_type === "requisition" || $scope.doc_type === "manufacture"){
                                                    setTimeout(function () {
                                                        invoice_calculation.calculation();
                                                    },500);
                                                }

                                                if ($scope.document_sub_type === "purchase" || $scope.document_sub_type === "draft" ){
                                                    this_service.find("[name='warranty_day[]']").val(0);

                                                    if (Models.software_setting_by_key("item_warranty",$scope.root) && Number(item_info.warranty_switch)){
                                                        this_service.find("[name='warranty_day[]']").val(item_info.warranty_day);
                                                    }
                                                }


                                            },100);

                                        });
                                    });
                                });
                            });


                        }


                    }
                }


            },
            onInitialize:function (instance) {
                default_options.itemOnInitialize(instance);
                $(instance.$input).closest('.service-item').find(".new-item-save-button").click(function () {
                    let value = instance.getValue();
                    let this_service = $(instance.$input).closest('.service-item');
                    let rack_id_selectize = Models.get_selectize_instance(this_service.find("[name='rack_id[]']"));
                    let part_number_selectize = Models.get_selectize_instance(this_service.find("[name='part_number_id[]']"));
                    let size_selectize = Models.get_selectize_instance(this_service.find("[name='sizes[]']"));
                    let inventory_type_selectize = Models.get_selectize_instance(this_service.find("[name='inventory_types[]']"));
                    let rack_values = [];
                    if (rack_id_selectize){
                        rack_values = rack_id_selectize.getValue();
                    }
                    
                    let size_values = [];
                    if (size_selectize){
                        size_values = size_selectize.getValue();
                    }
                    let inventory_type_values = [];
                    if (inventory_type_selectize){
                        inventory_type_values = inventory_type_selectize.getValue();
                    }
                    
                    
                    
                    
                    let part_number_values = [];
                    if (part_number_selectize){
                        part_number_values = part_number_selectize.getValue()
                    }
                    
                    
                    let data_list = [];
                    for (let value of rack_values){
                        data_list.push({
                            name:"rack_id[]",
                            value: value
                        });

                    }
                    for (let value of size_values){
                        data_list.push({
                            name:"sizes[]",
                            value: value
                        });

                    }

                    for (let value of inventory_type_values){
                        data_list.push({
                            name:"inventory_types[]",
                            value: value
                        });

                    }
                    


                    for (let value of part_number_values){
                        data_list.push({
                            name:"part_number_id[]",
                            value: value
                        });

                    }

                    let other = {
                        data:{
                            item_name:value,
                            selling_price:this_service.find("[name='new_rate']").val(),
                            item_unit:this_service.find("[name='new_unit']").val(),
                            model_number:this_service.find("[name='model_number']").val() || '',
                            bag_size:this_service.find("[name='bag_size']").val() || '',
                            expire_day:this_service.find("[name='expire_day']").val() || '',
                            code:this_service.find("[name='code']").val() || '',
                            barcode:this_service.find("[name='barcode']").val() || '',
                            style:this_service.find("[name='style']").val() || '',
                            category_id:this_service.find("[name='category_id']").val(),
                            group_id:this_service.find("[name='group_id']").val() || '',
                            brand:this_service.find("[name='brand']").val(),
                            warranty_day:this_service.find("[name='new_item_warranty_day']").val() || 0,
                            warranty_switch: this_service.find("[name='warranty_switch']").length ? (this_service.find("[name='warranty_switch']").prop("checked") ? 1 : 0) : 0,
                            vat:0,
                            vat_type:'flat'

                        },
                        data_list
                    };

                    if ($scope.document_sub_type === 'sale' || $scope.document_sub_type === 'draft' || $scope.document_sub_type === 'quotation' || $scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi' || $scope.document_sub_type === 'requisition'){
                        other.data.selling_price = this_service.find("[name='new_rate']").val();
                        other.data.purchase_price = 1;
                    }
                    else if ($scope.document_sub_type === 'purchase'){
                        other.data.purchase_price = this_service.find("[name='new_rate']").val();
                        other.data.selling_price = 1;
                    }

                    Models.request_sender($http,"post","add_item_from_document",function (new_item_response) {
                        if (new_item_response.status){
                            new_item_response.data.label = new_item_response.data.name;
                            new_item_response.data.value = new_item_response.data.branch_item_id;
                            $rootScope[key_name].items.push(new_item_response.data);
                            instance.updateOption(value,new_item_response.data);
                            instance.setValue(new_item_response.data.branch_item_id);
                            altair_documents.new_item_field_off(this_service);

                        }
                        else{
                            instance.removeOption(value);
                        }
                    },[],other);
                });
            }
        },$scope);

        if (Models.software_setting_by_key("item_warranty",$scope.root)){
            altair_forms.switches();
            if ($scope.document_sub_type === 'purchase' || $scope.document_sub_type === 'draft'){
                $(".serial-generator").on("change",function (e) {
                    e.stopImmediatePropagation();
                    let service_item = $(this).closest(".service-item");
                    let status = $(this).prop("checked");

                    if (status){
                        service_item.find(".warranty-serials-field-area").removeClass("uk-hidden");
                        let warranty_serial = service_item.find("[name='warranty_serial[]']").val();
                        let quantity = service_item.find("[name='quantity[]']").val();
                        let warranty_serials_instance = Models.get_selectize_instance(service_item.find("[name='warranty_serials[]']"));
                        if (warranty_serials_instance){
                            warranty_serials_instance.clearOptions();
                            let number = Models.get_number(warranty_serial);
                            for (let i = number; i < number + Number(quantity); i++){
                                warranty_serials_instance.addOption({
                                    label:Models.get_string(warranty_serial)+i,
                                    value:Models.get_string(warranty_serial)+i
                                });
                                warranty_serials_instance.addItem(Models.get_string(warranty_serial)+i);

                            }

                            Models.selectize_height_reinitialized(warranty_serials_instance);
                        }
                    }
                    else{
                        service_item.find(".warranty-serials-field-area").addClass("uk-hidden");
                    }
                });

            }
        }
    },
    service_selectize_requirement:function(key_name,dropDownAnimation,$http,$scope,create=false,rate_field_update=true){
        
        Models.service_finder($http,$scope.root,{
            key_name:key_name,
            document_type:$scope.doc_type,
            dropDownAnimation:dropDownAnimation,
            shortcut_tooltip:false,
            create,
            onChange:function (value,instance) {
                let list = Models.get_list_from_selectize(instance);
                // filter this item info
                let service_info = Models.custom_filter(list,"id",value);
                let this_service = $(instance.$input).closest(".additional-service-item");
                let new_created = false;
                altair_documents.new_service_field_off(this_service);
                if (service_info !== undefined){

                    if (service_info.created){
                        new_created = true;
                        altair_documents.new_service_field_on(this_service);
                    }
                    else{
                        setTimeout(function () {
                            if (value !== "" && rate_field_update){
                                this_service.find("[name='cost[]']").val(service_info.cost).focus().select();
                            }
                            else{
                                this_service.find("[name='cost[]']").focus().select();
                            }

                            $(this_service).data(service_info);
                            setTimeout(function () {
                                invoice_calculation.calculation();
                            },500);

                        },200);


                    }


                }

            },
            onInitialize:function (instance) {
                $(instance.$input).closest('.additional-service-item').find(".new-service-save-button").click(function () {
                    let value = instance.getValue();
                    let this_service = $(instance.$input).closest('.additional-service-item');
                    let process_status_selectize = Models.get_selectize_instance(this_service.find("[name='process_status[]']"));
                    let process_status_values = [];
                    if (process_status_selectize){
                        process_status_values = process_status_selectize.getValue();
                    }

                   
                    let data_list = [];
                    for (let value of process_status_values){
                        data_list.push({
                            name:"process_status[]",
                            value: value
                        });

                    }
                    

                    let other = {
                        data:{
                            name:value,
                            active:1,
                            cost:this_service.find("[name='new_cost']").val(),
                        },
                        data_list
                    };


                    Models.request_sender($http,"post","add_service_from_document",function (new_service_response) {
                        if (new_service_response.status){
                            new_service_response.data.label = new_service_response.data.name;
                            new_service_response.data.value = new_service_response.data.id;
                            $rootScope[key_name].items.push(new_service_response.data);
                            instance.updateOption(value,new_service_response.data);
                            instance.setValue(new_service_response.data.id);
                            altair_documents.new_service_field_off(this_service);

                        }
                        else{
                            instance.removeOption(value);
                        }
                    },[],other);
                });
            }
        },$scope);

    },

    focus_last_item_field: function(){
        setTimeout(function () {
            let selectize = Models.get_selectize_instance($(".service-item:last-child select.document-service-name"));
            if (selectize){
                selectize.focus();
            }
        },0);

    },
    focus_last_service_field: function(){
        setTimeout(function () {
            let selectize = Models.get_selectize_instance($(".additional-service-item:last-child select.document-additional-service-name"));
            if (selectize){
                selectize.focus();
            }
        },0);

    },

    new_item_field_off:function(service_item){
        $(service_item).find(".new-item-field").addClass("uk-hidden");
        $(service_item).find(".old-item-field").removeClass("uk-hidden");

        $(service_item).find("[name='new_rate']").val("");
        $(service_item).find("[name='model_number']").val("");
        $(service_item).find("[name='new_unit']").val("Pcs");
        $(service_item).find("select[name='category_id'],select[name='brand'],select[name='group_id']").each(function () {
            let selectize = Models.get_selectize_instance(this);
            if (selectize){
                selectize.setValue("");
            }
        });



    },
    new_item_field_on:function(service_item,$scope,$http){
        $(service_item).find(".new-item-field").removeClass("uk-hidden");
        $(service_item).find(".old-item-field").addClass("uk-hidden");
        if (Models.software_setting_by_key('item_additional_fields',$scope.root).qrcode.active){
            Models.request_sender($http,"get","new_qrcode",function (response) {
                if (response.status) {
                    $(service_item).find(".new-item-field").find("input[name='qrcode']").val(response.data);
                    Models.init_requirement();

                }
            });
        }
    },
    new_service_field_off:function(service_service){
        $(service_service).find(".new-service-field").addClass("uk-hidden");
        $(service_service).find(".old-service-field").removeClass("uk-hidden");

        $(service_service).find("[name='new_cost']").val("0");


    },
    new_service_field_on:function(service_service){
        $(service_service).find(".new-service-field").removeClass("uk-hidden");
        $(service_service).find(".old-service-field").addClass("uk-hidden");
    },

    add_item_set_by_scan:function(content,$http,$rootScope){
        Models.request_sender($http,"get","get_scan_item_set",function (scan_response) {

            if (scan_response.status){
                $("#form_document_services").find(".service-item select[name='branch_item_id[]']").each(function () {
                    $(this).removeAttr('data-filled');
                });

                scan_response.data.items.forEach(function (item,index) {
                    let exist = 0;
                    let blank_item = null;
                    $("#form_document_services").find(".service-item select[name='branch_item_id[]']").each(function () {
                        if ($(this).val() === item.branch_item_id){
                            exist++;
                        }

                        if ($(this).val() === ""){
                            if ($(this).attr("data-filled") === undefined){
                                blank_item = $(this);
                                blank_item.attr('data-filled',"qrscan");
                                if (index === 0){
                                    altair_documents.add_item_set($(this).closest(".service-item"),scan_response.data);
                                }

                            }

                        }
                    });

                    if (!exist){
                        $rootScope["branch_item"].items.push(item);
                        if (!blank_item){
                            $document_form.append_item({set_id:scan_response.data.id});
                        }

                        let last_service_item = $("#form_document_services").find(".service-item:nth-last-of-type(1)");
                        let item_selectize = Models.get_selectize_instance(last_service_item.find("select[name='branch_item_id[]']"));
                        if(blank_item){
                            item_selectize = Models.get_selectize_instance(blank_item);
                            item_selectize.addOption(Object.assign(item,{
                                label:item.name,
                                value:item.branch_item_id
                            }));
                        }
                        if (item_selectize){
                            item_selectize.setValue(item.branch_item_id);
                            $(item_selectize.$input).closest(".service-item").find("[name='quantity[]']").val(item.quantity);
                        }

                        if (index === 0){
                            altair_documents.add_item_set(last_service_item,scan_response.data);
                        }
                    }
                });





            }
        },["'"+content+"'"]);

    },
    add_item_by_scan: function(content,$http,$rootScope){
        Models.request_sender($http,"get","get_pos_scan_item",function (scan_response) {
            if (scan_response.status){
                let exist = 0;
                let blank_item = null;
                $("#form_document_services").find(".service-item select[name='branch_item_id[]']").each(function () {
                    if ($(this).val() === scan_response.data.branch_item_id){
                        exist++;
                    }

                    if ($(this).val() === ""){
                        blank_item = $(this);
                    }
                });

                if (!exist){
                    $rootScope["branch_item"].items.push(scan_response.data);
                    if (!blank_item){
                        $document_form.append_item({});
                    }

                    let last_service_item = $("#form_document_services").find(".service-item:nth-last-of-type(1)");
                    let item_selectize = Models.get_selectize_instance(last_service_item.find("select[name='branch_item_id[]']"));
                    if(blank_item){
                        item_selectize = Models.get_selectize_instance(blank_item);
                        item_selectize.addOption(Object.assign(scan_response.data,{
                            label:scan_response.data.name,
                            value:scan_response.data.branch_item_id
                        }));
                    }
                    if (item_selectize){
                        item_selectize.setValue(scan_response.data.branch_item_id);
                    }
                }




            }
        },["'"+content+"'"]);

    },

    add_item_set:function(service_item_element,set_data){
        service_item_element = $(service_item_element);
        if (!service_item_element.find(".item-set-container").length) {
            service_item_element.prepend(Models.compiler($("#document_item_set_template").html() || '', set_data));
        }
        service_item_element.attr("data-set-id",set_data.id);
        service_item_element.find(".item-set-container").data("set_information",set_data);
        service_item_element.find("input[name='set_id[]']").val(set_data.id);

        // Models.custom_selectize(".item-set-selectize");

        Models.init_requirement();
        altair_uikit.reinitialize_grid_margin();


    },

    invoice_bill_form_requirement:function($scope,$http,edit=false){

        invoice_calculation = Models.invoice_bill_calculation($scope);
        let software_info = Models.software_info($scope.root);
        let stock_recognition = 0;
        let stock_out_recognition = 0;

        if ($scope.document_sub_type === 'stock_recognition' || $scope.document_sub_type === 'stock_recognition_draft'){
            stock_recognition = 1;
        }
        if ($scope.document_sub_type === 'stock_out_recognition'){
            stock_out_recognition = 1;
        }

        altair_documents.user_selectize($http,$scope);

        Models.dropify({
            messages: {
                'default': 'Support document image',
            }
        });
        let $rootScope = $scope.root;
        Models.controller_finder($http,$rootScope,{
            element:".coordinator-selectize",
            controller_type:'admin',
            tag:$scope.root.basic_info.profile_tag_types.coordinator,
            multiple:true
        });

        Models.controller_finder($http,$rootScope,{
            element:".sales-person-selectize",
            controller_type:'admin',
            tag:$scope.root.basic_info.profile_tag_types.sale_reference,
        });
        if (software_info.item_set) {
            Models.item_set_finder($http, $rootScope, {
                element: ".append-item-set-selectize",
                key_name:"item_set",
                onChange:function (value,instance) {
                    let option = Models.filter_in_array(Models.get_list_from_selectize(instance),{value});
                    if (option){
                        altair_documents.add_item_set_by_scan(option.qrcode,$http,$scope.root);
                    }

                }
            });
        }


        if (software_info.doctor_and_patient){

            $scope.patient_requirement = {
                open:function () {
                    $('.patient-requirement').removeClass("uk-hidden");
                    altair_uikit.reinitialize_grid_margin();
                },
                close:function () {
                    $('.patient-requirement').addClass("uk-hidden");
                }
            };
            $scope.patient_requirement.close();

            $("#user_edit_patient").change(function () {
                let status = $(this).prop("checked");
                if (status){
                    $scope.patient_requirement.open();
                }
                else{
                    $scope.patient_requirement.close();
                }

            });


            $scope.options = [];
            for (let i=0; i<=100; i++){
                let current_year = moment().format("YYYY") - i;
                $scope.options.push({
                    label:i+" Year",
                    value:current_year+"-01-01"
                });
            }

            Models.custom_selectize(".age-selectize",{
                options:$scope.options,
                sortField:false,
                onInitialize:function () {
                    this.setValue($(this.$input).attr("data-default-value"));
                }
            });
            Models.custom_selectize(".gender-selectize",{
                onInitialize:function () {
                    this.setValue($(this.$input).attr("data-default-value"));
                }
            });

            Models.custom_selectize(".doctor-institute-selectize");

            Models.controller_finder($http,$rootScope,{
                element:".doctor-selectize",
                controller_type:'doctor',
                onChange:function (value,instance) {
                    Models.request_sender($http,"get","doctor_institutes",function (response) {
                        let institute_instance = Models.get_selectize_instance(".doctor-institute-selectize");
                        if (institute_instance){
                            institute_instance.clearOptions();

                            response.data.forEach(function (option) {
                                institute_instance.addOption({
                                    label:option.tag_name,
                                    value:option.tag_id
                                });
                            });


                            institute_instance.setValue($(institute_instance.$input).attr("data-default-value"));

                        }
                    },["'"+value+"'"]);
                }
            });


        }






        let item_value_set = false;
        // append services to invoice form
        let append_service = function(extra_data={}) {
            let $invoice_services = $document_form.find('#form_document_services');
            if (edit){
                $invoice_services = $document_edit_form.find('#form_document_services');
            }
            let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;

            let context = {
                software_info:software_info,
                manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                service_id:service_id,
                invoice_flat_rate:Models.permission_of_part("invoice_flat_rate",$scope.root),
                document_type_option:$scope.document_sub_type,
                document_type:$scope.doc_type
            };
            Object.assign(context,extra_data);

            let $document_form_template_services = $('#document_form_template_services');
            let template = $document_form_template_services.html();
            template = Handlebars.compile(template)(context);
            let services = $invoice_services.append(template);
            // invoice md inputs
            if (!Models.fast_sale_mode()){
                altair_md.inputs();
                // invoice textarea autosize
                altair_forms.textarea_autosize();
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();

                let options = {
                    type:"item_brand",
                    class_name:".brand-chooser",
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options,$scope.root);

                options = {
                    type:"item_group",
                    class_name:".group-chooser",
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options,$scope.root);

                options = {
                    type:"item_category",
                    class_name:".category-chooser",
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options,$scope.root);

                options = {
                    type:"item_rack",
                    class_name:".rack-chooser",
                    multiple:true
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options,$scope.root);

                options = {
                    type:"item_size",
                    class_name:".size-chooser",
                    multiple:true
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options,$scope.root);

                options = {
                    type:"item_inventory_type",
                    class_name:".inventory-type-chooser",
                    multiple:true
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options,$scope.root);



                options = {
                    type:"item_part_number",
                    class_name:".part-number-chooser",
                    multiple:true
                };
                Models.tag_chooser($http,$scope,function (element) {

                },options,$scope.root);


            }
            altair_documents.new_item_field_off($(".service-item:nth-last-of-type(1)"));


            if ($scope.doc_type === 'invoice' || $scope.doc_type === 'bill'){
                let dropDownAnimation = true;
                if (Models.fast_sale_mode()){
                    dropDownAnimation = false;
                }

                let stock_required = false;
                let key_name = "branch_item";

                $scope.http = $http;

                let item_create = false;
                if ($scope.document_sub_type === 'sale' || $scope.document_sub_type === 'draft' || $scope.document_sub_type === 'quotation' || $scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi' || $scope.document_sub_type === 'purchase'){
                    item_create = true;
                }


                if (Models.fast_sale_mode()){
                    item_create = false;
                }

                if (item_create){
                    let invoice_option_settings = Models.software_setting_by_key('invoice_optional_inputs',$scope.root)
                    item_create = Number(invoice_option_settings.add_item || 0);
                }

                altair_documents.item_selectize_requirement(key_name,dropDownAnimation,$http,$scope,stock_required,item_create);



            }


            return services;
        };
        let append_additional_service = function() {
            let $invoice_services = $document_form.find('#form_additional_services');
            if (edit){
                $invoice_services = $document_edit_form.find('#form_additional_services');
            }
            let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;

            let context = {
                service_id:service_id,
                document_type_option:$scope.document_sub_type
            };
            let $document_form_template_services = $('#document_form_template_additional_services');
            let template = $document_form_template_services.html();
            template = Handlebars.compile(template)(context);
            let services = $invoice_services.append(template);
            // invoice md inputs
            if (!Models.fast_sale_mode()){
                altair_md.inputs();
                // invoice textarea autosize
                altair_forms.textarea_autosize();
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();

                let options = {
                    type:"service_process_status",
                    class_name:".service-default-status-tag-chooser",
                    default_value:Models.software_setting_by_key('service',$scope.root).default_process_status,
                    multiple:true

                };
                Models.tag_chooser($http,$scope,function (element) {},options);


            }
            altair_documents.new_service_field_off($(".additional-service-item:nth-last-of-type(1)"));


            if ($scope.doc_type === 'invoice'){
                let dropDownAnimation = true;
                if (Models.fast_sale_mode()){
                    dropDownAnimation = false;
                }

                let stock_required = false;
                let key_name = "additional_service";

                $scope.http = $http;

                let service_create = false;
                if ($scope.document_sub_type === 'sale' || $scope.document_sub_type === 'draft' || $scope.document_sub_type === 'quotation' || $scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi' || $scope.document_sub_type === 'purchase'){
                    service_create = true;
                }


                if (Models.fast_sale_mode()){
                    service_create = false;
                }

                altair_documents.service_selectize_requirement(key_name,dropDownAnimation,$http,$scope,service_create,!edit);


            }


            return services;
        };


        append_service();
        if (edit){

            let last_item = $(".service-item:nth-last-of-type(1)");
            last_item.prev("hr").remove();
            last_item.remove();

            if (Models.software_setting_by_key('service',$scope.root).active == 1 && $(".additional-service-item").length){
                append_additional_service();
                let last_item = $(".additional-service-item:nth-last-of-type(1)");
                last_item.prev("hr").remove();
                last_item.remove();
            }
        }

        $('#document_form_append_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to invoice form
            let service = append_service();
            let new_service = service.find(".service-item:nth-last-of-type(1)");
            let item_element = new_service.find(".document-service-name");
            if (item_element.length){
                /// item selectize
                let item_selectize = item_element.get(0).selectize;
                let previous_service_item = Models.previous_service_item_elem(new_service);
                if (previous_service_item){
                    Models.scroll_by_document_service(previous_service_item);
                }
                else{
                    Models.scroll_by_document_service(item_selectize);
                }
            }
            altair_documents.focus_last_item_field();


        });
        $('#document_form_append_additional_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to invoice form
            let service = append_additional_service();
            altair_documents.focus_last_service_field();
        });

        $('.calculate-button').on('click', function (e) {
            e.stopImmediatePropagation();
            invoice_calculation.calculation(true);
        });


        $("#faster_switch").on("change",function (e) {
            e.stopImmediatePropagation();
            $("#form_document_services").empty();
            let status = $(this).prop("checked");
            if (status){
                let row_number = $("[name='row_number']").val();
                for (let i = 1; i <= row_number; i++){
                    append_service();
                }

                $(".calculate-button").removeClass("uk-hidden");
            }
            else{
                append_service();
                $(".calculate-button").addClass("uk-hidden");
            }
        });

        Object.assign($document_form,{
            append_item:function (extra_data) {
                append_service(extra_data);
            }
        });


    },
    item_warranty_serial_add:function(service_item_element){
        let warranty_serial = service_item_element.find("[name='warranty_serial[]']").val();
        let warranty_serials_instance = Models.get_selectize_instance(service_item_element.find("[name='warranty_serials[]']"));

        if (warranty_serials_instance){
            service_item_element.find(".warranty-serials-field-area").removeClass("uk-hidden");
            warranty_serials_instance.addOption({
                label:warranty_serial,
                value:warranty_serial
            });
            warranty_serials_instance.addItem(warranty_serial);
            Models.selectize_height_reinitialized(warranty_serials_instance);
            service_item_element.find("[name='warranty_serial[]']").val("").focus();

        }
    },
    change_out_item_warranty_serial_add:function(service_item_element){
        let warranty_serial = service_item_element.find("[name='change_out_warranty_serial[]']").val();
        let warranty_serials_instance = Models.get_selectize_instance(service_item_element.find("[name='change_out_warranty_serials[]']"));

        if (warranty_serials_instance){
            service_item_element.find(".warranty-serials-field-area").removeClass("uk-hidden");
            warranty_serials_instance.addOption({
                label:warranty_serial,
                value:warranty_serial
            });
            warranty_serials_instance.addItem(warranty_serial);
            Models.selectize_height_reinitialized(warranty_serials_instance);
            service_item_element.find("[name='change_out_warranty_serial[]']").val("").focus();

        }
    },


    manufacture_form_requirement:function($scope,$http,edit=false,dropDownOption=true){
        invoice_calculation = Models.manufacture_template_calculation($scope);
        invoice_calculation.calculation();
        Models.dropify({
            messages: {
                'default': 'Support document image',
            }
        });

        let $rootScope = $scope.root;
        Models.manufacture_template_finder($http,$rootScope,{
            onChange:function (value,instance) {
                $(".set-number-field").addClass("uk-hidden");
                Models.request_sender($http,"get","manufacture_template_data",function (response) {

                    if (response.status){
                        let default_finish_goods_items_template = $("#default_finish_goods_items_template").html() || '';
                        $("#form_document_services[data-type='finish_goods']").html(Models.compiler(default_finish_goods_items_template,{
                            finish_goods:response.data.finish_goods,
                            software_info:Models.software_info($scope.root),
                            manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                            document_type_option:$scope.document_sub_type
                        }));

                        let default_raw_material_items_template = $("#default_raw_material_items_template").html() || '';
                        $("#form_document_services[data-type='raw_material']").html(Models.compiler(default_raw_material_items_template,{
                            raw_materials:response.data.raw_materials,
                            software_info:Models.software_info($scope.root),
                            manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                            document_type_option:$scope.document_sub_type
                        }));

                        let default_pipeline_items_template = $("#default_pipeline_items_template").html() || '';
                        $("#form_document_services[data-type='pipeline']").html(Models.compiler(default_pipeline_items_template,{
                            pipeline_items:response.data.pipeline_items,
                            software_info:Models.software_info($scope.root),
                            manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                            document_type_option:$scope.document_sub_type
                        }));
                        
                        let default_refurbished_items_template = $("#default_refurbished_items_template").html() || '';
                        $("#form_document_services[data-type='refurbished']").html(Models.compiler(default_refurbished_items_template,{
                            refurbished_items:response.data.refurbished_items,
                            software_info:Models.software_info($scope.root),
                            manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                            document_type_option:$scope.document_sub_type
                        }));

                        if ($scope.document_sub_type === "raw_to_finish_goods" || $scope.document_sub_type === "raw_to_pipeline"){
                            $("[name='labor_cost']").val(response.data.labor_cost);
                            $("[name='labor_cost']").attr("data-original-value",response.data.labor_cost);
                            $("[name='transport_cost']").val(response.data.transport_cost);
                            $("[name='transport_cost']").attr("data-original-value",response.data.transport_cost);
                            $("[name='other_cost']").val(response.data.other_cost);
                            $("[name='other_cost']").attr("data-original-value",response.data.other_cost);
                            // $("[name='set_number']").val(response.data.set_number);
                        }


                        if (response.data.finish_goods.length || response.data.raw_materials.length || response.data.pipeline_items.length || response.data.refurbished_items.length) {
                            $(".set-number-field").removeClass("uk-hidden");
                            $("[name='set_number']").val(1);
                        }


                        altair_documents.manufacture_form_requirement($scope,$http,true);



                    }
                },["'"+value+"'"])
            }
        });

        let key_name = "branch_item";

        let item_value_set = false;
        // append services to invoice form
        let item_init = function () {
            // invoice md inputs
            if (!Models.fast_sale_mode()){
                altair_md.inputs();
                // invoice textarea autosize
                altair_forms.textarea_autosize();
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();

            }

            altair_documents.new_item_field_off($(".service-item:nth-last-of-type(1)"));



            altair_documents.item_selectize_requirement(key_name,true,$http,$scope,false,false,false,$scope.document_sub_type === 'refurbished_to_finish_goods');
        }
        let append_service = function(clicked_button,data_type=null) {
            let $invoice_services = $(clicked_button).closest('.items-area').find('#form_document_services');

            let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;

            let context = {
                software_info:Models.software_info($scope.root),
                manufacture_switch:Models.is_manufacture_switch_on($scope.root),
                service_id:service_id,
                invoice_flat_rate:Models.permission_of_part("invoice_flat_rate",$scope.root),
                document_type_option:$scope.document_sub_type,
                stock_type:data_type ? data_type : $invoice_services.attr('data-type'),
            };
            if ($scope.doc_type === 'manufacture'){
                context.rate_field = 1;
                if($scope.document_sub_type === 'raw_to_finish_goods' && context.stock_type === 'raw_material'){
                    context.rate_field = 0;
                }
                else if($scope.document_sub_type === 'raw_to_pipeline' && context.stock_type === 'raw_material'){
                    context.rate_field = 0;
                }
                else if($scope.document_sub_type === 'pipeline_to_finish_goods' && context.stock_type === 'pipeline'){
                    context.rate_field = 0;
                }
                else if($scope.document_sub_type === 'refurbished_to_finish_goods' && (context.stock_type === 'refurbished' || context.stock_type === 'raw_material')){
                    context.rate_field = 0;
                }


            }


            let $document_form_template_services = $('#document_form_template_services');
            let template = $document_form_template_services.html();
            template = Handlebars.compile(template)(context);
            let services = $invoice_services.append(template);

            item_init();
            return services;
        };

        if (!edit){
            append_service($("#document_form_append_service_btn"));
            append_service($("#document_form_raw_material_append_service_btn"));
        }
        else{
            item_init();
        }



        $('#document_form_append_service_btn,#document_form_raw_material_append_service_btn,#document_form_finish_goods_append_service_btn,#document_form_refurbished_append_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to invoice form
            let service = append_service(this);
            let new_service = service.find(".service-item:nth-last-of-type(1)");
            let item_element = new_service.find(".document-service-name");
            if (item_element.length){
                /// item selectize
                let item_selectize = item_element.get(0).selectize;
                let previous_service_item = Models.previous_service_item_elem(new_service);
                if (previous_service_item){
                    Models.scroll_by_document_service(previous_service_item);
                }
                else{
                    Models.scroll_by_document_service(item_selectize);
                }
            }

        });

        $('#document_form_refurbished_raw_material_append_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to invoice form
            let service = append_service(this,'raw_material');
            let new_service = service.find(".service-item:nth-last-of-type(1)");
            let item_element = new_service.find(".document-service-name");
            if (item_element.length){
                /// item selectize
                let item_selectize = item_element.get(0).selectize;
                let previous_service_item = Models.previous_service_item_elem(new_service);
                if (previous_service_item){
                    Models.scroll_by_document_service(previous_service_item);
                }
                else{
                    Models.scroll_by_document_service(item_selectize);
                }
            }

        });


    },

    return_form_requirement:function($scope,$http){
        let return_calculation = Models.return_calculation($scope);
        let size_switch = Models.software_setting_by_key('item_additional_fields',$scope.root).size.active;
        let manufacture_switch = Models.is_manufacture_switch_on($scope.root);

        altair_documents.user_selectize($http,$scope);

        let append_service = function() {
            let $invoice_services = $document_form.find('#form_document_services');
            let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;

            let context = {
                service_id,
                software_info:Models.software_info($scope.root),
                document_type:$scope.doc_type,
                manufacture_switch:Models.is_manufacture_switch_on($scope.root),
            };
            let $document_form_template_services = $('#document_form_template_services');
            let template = $document_form_template_services.html();
            template = Handlebars.compile(template)(context);
            let services = $invoice_services.append(template);
            // invoice md inputs
            if (!Models.fast_sale_mode()){
                altair_md.inputs();
                // invoice textarea autosize
                altair_forms.textarea_autosize();
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            }


            if ($scope.doc_type === 'invoice' || $scope.doc_type === 'bill'  || $scope.doc_type === 'recognition' ){
                let dropDownAnimation = true;
                if (Models.fast_sale_mode()){
                    dropDownAnimation = false;
                }

                Models.custom_selectize("#form_document_services .document-service-unit",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                        if (value !== ""){
                            return_calculation.calculation();
                        }
                    },

                });
                Models.custom_selectize("#form_document_services .document-service-size",{
                    onChange:function (value) {

                    },

                });
                Models.custom_selectize("#form_document_services .document-service-inventory-type",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                        Models.inventory_type_setter_above_item(this);
                    },

                });

                if ($scope.document_sub_type === 'return' && $scope.doc_type === 'invoice'){
                    Models.tags_maker(".labels",{
                        onChange:function () {
                            Models.selectize_height_reinitialized(this);
                        },
                        create:null,
                        plugins: {
                            'remove_button': {
                                label: ''
                            }
                        },
                        placeholder:"Serials",
                    });
                }

                Models.custom_selectize("#form_document_services .challan-id-selectize",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                        let options = Models.get_list_from_selectize(this);
                        let total_adjustable_quantity = 0;
                        let unit_name = '';
                        let unit_id = 0;

                        let size_name = '';
                        let size_id = 0;
                        let inventory_type_name = '';
                        let inventory_type_id = 0;
                        let batch_name = "";
                        let batch = "";
                        let warranty_serial_name = "";
                        let warranty_serial = "";
                        let warranty_expire = "";



                        let rate = 0;
                        let document = Models.filter_in_array(options,{
                            document_id:value
                        });
                        if (document){
                            total_adjustable_quantity = document.selected_unit_adjustable_quantity;
                            unit_name = document.unit_name;
                            unit_id = document.unit_id;
                            size_name = document.size;
                            size_id = document.branch_item_size_id;
                            
                            inventory_type_name = document.inventory_type;
                            inventory_type_id = document.branch_item_inventory_type_id;

                            rate = document.rate;
                            batch = document.batch;
                            batch_name = document.batch_name;
                            warranty_expire = document.warranty_days_remain;

                        }

                        $(this.$input).closest(".service-item").find(".returnable-quantity").text(total_adjustable_quantity+unit_name);
                        $(this.$input).closest(".service-item").find("[name='rate[]']").val(rate);
                        $(this.$input).closest(".service-item").find("[name='batch[]']").val(batch);
                        $(this.$input).closest(".service-item").find("[name='batch_name[]']").val(batch_name);
                        if (Models.software_setting_by_key("item_warranty",$scope.root)){
                            $(this.$input).closest(".service-item").find("[name='warranty_serial[]']").val(warranty_serial);
                            $(this.$input).closest(".service-item").find("[name='warranty_serial_name[]']").val(warranty_serial_name);
                            $(this.$input).closest(".service-item").find(".warranty-expire").text(warranty_expire);


                        }

                        let unit_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".document-service-unit"));
                        let size_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".document-service-size"));
                        let inventory_type_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".document-service-inventory-type"));
                        let warranty_serial_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".labels"));

                        if (unit_selectize){
                            unit_selectize.clearOptions();
                            unit_selectize.addOption({
                                label:unit_name,
                                value:unit_id
                            });
                            unit_selectize.setValue(unit_id);
                        }
                        if (size_selectize){
                            size_selectize.clearOptions();
                            size_selectize.addOption({
                                label:size_name,
                                value:size_id
                            });
                            size_selectize.setValue(size_id);

                        }

                        if (inventory_type_selectize){
                            inventory_type_selectize.clearOptions();
                            inventory_type_selectize.addOption({
                                label:inventory_type_name,
                                value:inventory_type_id
                            });
                            inventory_type_selectize.setValue(inventory_type_id);

                        }
                        if (warranty_serial_selectize){
                            warranty_serial_selectize.clearOptions();
                            warranty_serial_selectize.clearOptions();
                            if (document){
                                document.warranty_serials.forEach(function (item) {
                                    warranty_serial_selectize.addOption({
                                        label:item.warranty_serial_name,
                                        value:item.warranty_serial_name
                                    });
                                });

                                if(document.warranty_serials.length){
                                    warranty_serial_selectize.setValue(document.warranty_serials[0].warranty_serial_name);
                                }
                            }



                        }


                    },
                    sortField:false,
                    render: {
                        option: function(data, escape) {
                            return  '<div class="option">' +
                                '' + escape(data.label) +
                                '<span class="uk-display-block item-brand-name">(' + escape(data.time) + ')</span>' +
                                '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item">' +
                                '' + escape(data.label) +
                                '<span class="uk-display-block item-brand-name">(' + escape(data.time) + ')</span>' +
                                '</div>';
                        }
                    },

                });

                
                let key_name = "branch_item";
                $scope.http = $http;
                Models.branch_item_finder($http,$scope.root,{
                    key_name:key_name,
                    document_type:$scope.doc_type,
                    dropDownAnimation:dropDownAnimation,
                    stock_required:false,
                    shortcut_tooltip:false,
                    onChange:function (value,instance) {
                        let user_selectize = Models.get_selectize_instance(".user-selector");
                        if (user_selectize){
                            let user_id = user_selectize.getValue();
                            if (user_id === ""){
                                Models.notify("Select "+($scope.doc_type === 'invoice' ? 'customer' : 'supplier')+" first");
                                Models.scroll_by_document_service('.user-selector');
                                user_selectize.focus();
                                instance.setValue("",'silent');
                            }
                            else{

                                let service_item = $(instance.$input).closest(".service-item");
                                let challan_selectize = Models.get_selectize_instance(service_item.find(".challan-id-selectize"));
                                if (challan_selectize) {
                                    challan_selectize.clearOptions();
                                    if (value !== ""){
                                        let excludes = [];
                                        for (let line_element of $(".service-item")){
                                            let line_branch_item_id = $(line_element).find("select.document-service-name").val();
                                            if (line_branch_item_id === value){
                                                excludes.push({
                                                    challan_id:$(line_element).find("select.challan-id-selectize").val() || '',
                                                    branch_item_inventory_type_id:$(line_element).find("select.document-service-inventory-type").val() || '',
                                                    branch_item_id:line_branch_item_id,
                                                    branch_item_size_id:$(line_element).find("select.document-service-size").val() || '',
                                                    batch:$(line_element).find("input.document-service-batch").val() || '',
                                                    warranty_serial:$(line_element).find("input.document-service-warranty_serial").val() || '',
                                                });
                                            }
                                        }

                                        let other = {
                                            data:{}
                                        };

                                        let data_list = [];
                                        for (let item of excludes){
                                            data_list = data_list.concat([
                                                {
                                                    name:"exclude_challan_id[]",
                                                    value: item.challan_id
                                                },
                                                {
                                                    name:"branch_item_inventory_type_id[]",
                                                    value: item.branch_item_inventory_type_id
                                                },
                                                {
                                                    name:"branch_item_size_id[]",
                                                    value: item.branch_item_size_id
                                                },
                                                {
                                                    name:"batch[]",
                                                    value: item.batch
                                                },
                                                {
                                                    name:"warranty_serial[]",
                                                    value: item.warranty_serial
                                                },
                                                


                                            ]);

                                        }
                                        other.data_list = data_list;

                                        other.data.document_type = $scope.doc_type;

                                            Models.request_sender($http,"get","returnable_items",function (response) {
                                            if (response.status){
                                                
                                                for(let item of response.data){
                                                    item.label = item.member_id;
                                                    item.value = item.document_id;
                                                    challan_selectize.addOption(item);
                                                }
                                                if (response.data.length){
                                                    challan_selectize.addItem(response.data[0].document_id);
                                                }
                                            }

                                        },["'"+user_id+"'","'"+value+"'"],other);
                                    }
                                }
                            }
                        }
                    }
                },$scope);


            }

            return services;
        };
        append_service();
        $('#document_form_append_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to invoice form
            let service = append_service();
            let new_service = service.find(".service-item:nth-last-of-type(1)");
            let item_element = new_service.find(".document-service-name");

        });
    },
    change_form_requirement:function($scope,$http){
        let change_calculation = Models.change_calculation($scope);
        let size_switch = Models.software_setting_by_key('item_additional_fields',$scope.root).size.active;
        let manufacture_switch = Models.is_manufacture_switch_on($scope.root);
        altair_documents.user_selectize($http,$scope);

        let append_service = function() {
            let $invoice_services = $document_form.find('#form_document_services');
            let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;

            let context = {
                service_id,
                software_info:Models.software_info($scope.root),
                manufacture_switch:Models.is_manufacture_switch_on($scope.root),
            };
            let $document_form_template_services = $('#document_form_template_services');
            let template = $document_form_template_services.html();
            template = Handlebars.compile(template)(context);
            let services = $invoice_services.append(template);
            // invoice md inputs
            if (!Models.fast_sale_mode()){
                altair_md.inputs();
                // invoice textarea autosize
                altair_forms.textarea_autosize();
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            }


            if ($scope.doc_type === 'invoice' || $scope.doc_type === 'bill'  || $scope.doc_type === 'recognition' ){
                let dropDownAnimation = true;
                if (Models.fast_sale_mode()){
                    dropDownAnimation = false;
                }

                Models.custom_selectize("#form_document_services .change-out-document-service-unit",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                        if (value !== ""){
                            change_calculation.calculation();
                        }
                    },

                });

                Models.custom_selectize("#form_document_services .change-in-document-service-unit",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                        if (value !== ""){
                            change_calculation.calculation();
                        }
                    },

                });

                Models.custom_selectize("#form_document_services .change-out-document-service-size",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {

                    },

                });

                Models.custom_selectize("#form_document_services .change-in-document-service-size",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {

                    },

                });

                Models.custom_selectize("#form_document_services .change-out-document-service-inventory-type",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                        Models.inventory_type_setter_above_item(this);
                    },

                });

                Models.custom_selectize("#form_document_services .change-in-document-service-inventory-type",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                    },

                });

                if ($scope.document_sub_type === 'change' && $scope.doc_type === 'invoice' && Models.software_setting_by_key("item_warranty",$scope.root)){
                    Models.tags_maker(".change-in-labels",{
                        onChange:function () {
                            Models.selectize_height_reinitialized(this);
                        },
                        create:null,
                        plugins: {
                            'remove_button': {
                                label: ''
                            }
                        },
                        placeholder:"Serials",
                    });
                    Models.tags_maker(".change-out-labels",{
                        onChange:function () {
                            Models.selectize_height_reinitialized(this);
                        },
                        plugins: {
                            'remove_button': {
                                label: ''
                            }
                        },
                        placeholder:"Serials",
                    });

                }




                Models.custom_selectize("#form_document_services .challan-id-selectize",{
                    dropDownAnimation:dropDownAnimation,
                    onChange:function (value) {
                        let options = Models.get_list_from_selectize(this);
                        let total_adjustable_quantity = 0;
                        let unit_name = '';
                        let unit_id = 0;

                        let size_name = '';
                        let size_id = 0;
                        let inventory_type_name = '';
                        let inventory_type_id = 0;
                        let batch_name = "";
                        let batch = "";
                        let warranty_serial_name = "";
                        let warranty_serial = "";
                        let warranty_expire = "";
                        
                        

                        let rate = 0;
                        let document = Models.filter_in_array(options,{
                            document_id:value
                        });

                        if (document){
                            total_adjustable_quantity = document.selected_unit_adjustable_quantity;
                            unit_name = document.unit_name;
                            unit_id = document.unit_id;

                            size_name = document.size;
                            size_id = document.branch_item_size_id;
                            
                            inventory_type_name = document.inventory_type;
                            inventory_type_id = document.branch_item_inventory_type_id;
                            

                            rate = document.rate;
                            batch = document.batch;
                            batch_name = document.batch_name;
                            warranty_serial = document.warranty_serial;
                            warranty_serial_name = document.warranty_serial_name;
                            warranty_expire = document.warranty_days_remain;
                            
                        }

                        $(this.$input).closest(".service-item").find(".changeable-quantity").text(total_adjustable_quantity+unit_name);
                        $(this.$input).closest(".service-item").find("[name='change_in_rate[]']").val(rate);
                        $(this.$input).closest(".service-item").find("[name='change_in_quantity[]']").focus();
                        $(this.$input).closest(".service-item").find("[name='change_in_batch[]']").val(batch);
                        $(this.$input).closest(".service-item").find("[name='batch_name[]']").val(batch_name);
                        if (Models.software_setting_by_key("item_warranty",$scope.root)) {
                            $(this.$input).closest(".service-item").find("[name='change_in_warranty_serial[]']").val(warranty_serial);
                            $(this.$input).closest(".service-item").find("[name='warranty_serial_name[]']").val(warranty_serial_name);
                            $(this.$input).closest(".service-item").find(".warranty-expire").text(warranty_expire);
                        }
                        
                        let unit_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".change-in-document-service-unit"));
                        let size_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".change-in-document-service-size"));
                        let inventory_type_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".change-in-document-service-inventory-type"));
                        let change_in_warranty_serial_selectize = Models.get_selectize_instance($(this.$input).closest(".service-item").find(".change-in-labels"));

                        if (unit_selectize){
                            unit_selectize.clearOptions();

                            unit_selectize.addOption({
                                label:unit_name,
                                value:unit_id
                            });
                            unit_selectize.setValue(unit_id);

                        }

                        if (size_selectize && size_switch){
                            size_selectize.clearOptions();
                            size_selectize.addOption({
                                label:size_name,
                                value:size_id
                            });
                            size_selectize.setValue(size_id);
                        }
                        if (inventory_type_selectize && manufacture_switch){
                            inventory_type_selectize.clearOptions();
                            inventory_type_selectize.addOption({
                                label:inventory_type_name,
                                value:inventory_type_id
                            });
                            inventory_type_selectize.setValue(inventory_type_id);
                            let item_element = $(this.$input).closest(".service-item").find("select.change-in-document-service-name");
                            $(this.$input).closest(".service-item").find("select.change-in-document-service-name").closest('.uk-input-group').find('.inventory-type-tooltip-fixed').remove();
                            item_element.before("<span class='inventory-type-tooltip-fixed uk-text-muted uk-text-small'> "+inventory_type_name+"</span>");

                        }

                        if (change_in_warranty_serial_selectize){
                            change_in_warranty_serial_selectize.clearOptions();
                            change_in_warranty_serial_selectize.clearOptions();
                            if (document){
                                document.warranty_serials.forEach(function (item) {
                                    change_in_warranty_serial_selectize.addOption({
                                        label:item.warranty_serial_name,
                                        value:item.warranty_serial_name
                                    });
                                });

                                if(document.warranty_serials.length){
                                    change_in_warranty_serial_selectize.setValue(document.warranty_serials[0].warranty_serial_name);
                                }
                            }



                        }


                    },
                    sortField:false,
                    render: {
                        option: function(data, escape) {
                            return  '<div class="option">' +
                                '' + escape(data.label) +
                                '<span class="uk-display-block item-brand-name">(' + escape(data.time) + ')</span>' +
                                '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item">' +
                                '' + escape(data.label) +
                                '<span class="uk-display-block item-brand-name">(' + escape(data.time) + ')</span>' +
                                '</div>';
                        }
                    },

                });


                let key_name = "branch_item";
                $scope.http = $http;
                Models.branch_item_finder($http,$scope.root,{
                    key_name:key_name,
                    element:".change-in-branch-item-finder",
                    document_type:$scope.doc_type,
                    dropDownAnimation:dropDownAnimation,
                    shortcut_tooltip:false,
                    onChange:function (value,instance) {
                        let user_selectize = Models.get_selectize_instance(".user-selector");
                        if (user_selectize){
                            let user_id = user_selectize.getValue();
                            if (user_id === ""){
                                Models.notify("Select receiver first");
                                Models.scroll_by_document_service('.user-selector');
                                user_selectize.focus();
                                instance.setValue("",'silent');
                            }
                            else{

                                let service_item = $(instance.$input).closest(".service-item");
                                let challan_selectize = Models.get_selectize_instance(service_item.find(".challan-id-selectize"));
                                if (challan_selectize) {
                                    challan_selectize.clearOptions();
                                    if (value !== ""){
                                        let excludes = [];
                                        for (let line_element of $(".service-item")){
                                            let line_branch_item_id = $(line_element).find("select.change-in-document-service-name").val();
                                            if (line_branch_item_id === value){
                                                excludes.push({
                                                    challan_id:$(line_element).find("select.challan-id-selectize").val() || '',
                                                    branch_item_inventory_type_id:$(line_element).find("select.change-in-document-service-inventory-type").val() || '',
                                                    branch_item_id:line_branch_item_id,
                                                    branch_item_size_id:$(line_element).find("select.change-in-document-service-size").val() || '',
                                                    batch:$(line_element).find("input.change-in-document-service-batch").val() || '',
                                                    warranty_serial:$(line_element).find("input.change-in-document-service-warranty-serial").val() || '',
                                                });
                                            }
                                        }

                                        let other = {
                                            data:{}
                                        };

                                        let data_list = [];
                                        for (let item of excludes){
                                            data_list = data_list.concat([
                                                {
                                                    name:"exclude_challan_id[]",
                                                    value: item.challan_id
                                                },
                                                {
                                                    name:"branch_item_inventory_type_id[]",
                                                    value: item.branch_item_inventory_type_id
                                                },
                                                {
                                                    name:"branch_item_size_id[]",
                                                    value: item.branch_item_size_id
                                                },
                                                {
                                                    name:"batch[]",
                                                    value: item.batch
                                                },
                                                {
                                                    name:"warranty_serial[]",
                                                    value: item.warranty_serial
                                                },
                                                


                                            ]);

                                        }
                                        other.data_list = data_list;
                                        Models.request_sender($http,"get","changeable_items",function (response) {
                                            if (response.status){

                                                for(let item of response.data){
                                                    item.label = item.member_id;
                                                    item.value = item.document_id;
                                                    challan_selectize.addOption(item);
                                                }
                                                if (response.data.length){
                                                    challan_selectize.addItem(response.data[0].document_id);
                                                }
                                            }

                                        },["'"+user_id+"'","'"+value+"'"],other);
                                    }
                                }
                            }
                        }
                    }
                },$scope);

                Models.branch_item_finder($http,$scope.root,{
                    key_name:key_name,
                    element:".change-out-branch-item-finder",
                    document_type:$scope.doc_type,
                    dropDownAnimation:dropDownAnimation,
                    shortcut_tooltip:false,
                    stock_required:true,
                    onChange:function (value,instance) {
                        let list = Models.get_list_from_selectize(instance);
                        // filter this item info
                        let item_info = Models.custom_filter(list,"branch_item_id",value);
                        let this_service = $(instance.$input).closest(".service-item");
                        let this_unit_selecter = Models.get_selectize_instance(this_service.find(".change-out-document-service-unit"));
                        let this_size_selecter = Models.get_selectize_instance(this_service.find(".change-out-document-service-size"));
                        let this_inventory_type_selecter = Models.get_selectize_instance(this_service.find(".change-out-document-service-inventory-type"));

                        if (this_unit_selecter){
                            if (item_info !== undefined){
                                Models.item_inventory_types($http,item_info,function (inventory_types) {
                                    Models.item_sizes($http,item_info,function (sizes) {
                                        Models.item_units($http,item_info,function (units) {
                                            //কোন একটা অজানা কারনে একবার clear করলে হয়না । তাই দুইবার  clear করা হয়েছে।
                                            this_unit_selecter.clearOptions();
                                            this_unit_selecter.clearOptions();
                                            if (size_switch && this_size_selecter){
                                                this_size_selecter.clearOptions();
                                                this_size_selecter.clearOptions();
                                            }
                                            if (manufacture_switch && this_inventory_type_selecter){
                                                this_inventory_type_selecter.clearOptions();
                                                this_inventory_type_selecter.clearOptions();
                                            }



                                            let i=0;
                                            for (let item of units){
                                                item.label = item.unit_name;
                                                item.value = item.id;
                                                this_unit_selecter.addOption(item);
                                                if (i===0){
                                                    this_unit_selecter.setValue(item.id,"silent");
                                                }
                                                i++;
                                            }
                                            Models.recommended_additional_stock_default_set(
                                                {
                                                    size: sizes,
                                                    inventory_type: inventory_types,
                                                    combined: item_info.combined_stocks,
                                                }
                                                ,
                                                {
                                                    size: this_size_selecter,
                                                    inventory_type: this_inventory_type_selecter
                                                },
                                                {
                                                    size: size_switch,
                                                    inventory_type: manufacture_switch
                                                },
                                                instance,
                                                true,
                                                Models.basic_info_by_key('inventory_types', $scope.root)
                                            );

                                            /// if default value available
                                            if (instance.getValue() === $(instance.$input).attr("data-default-value")){
                                                let default_unit_id = $(this_unit_selecter.$input).attr("data-default-value");
                                                if (default_unit_id !== undefined){
                                                    this_unit_selecter.setValue(default_unit_id,"silent");
                                                }

                                            }

                                            setTimeout(function () {
                                                if (value !== ""){
                                                    this_service.find("[name='change_out_quantity[]']").focus().select();
                                                    this_service.find("[name='change_out_rate[]']").val(item_info.selling_price);
                                                }
                                                change_calculation.calculation();
                                                Models.selectize_height_reinitialized(instance);
                                            },200);
                                        });
                                    });
                                });



                            }
                        }
                    }
                },$scope);

                if (Models.software_setting_by_key("item_warranty",$scope.root)){
                    altair_forms.switches();
                    $(".serial-generator").on("change",function (e) {
                        e.stopImmediatePropagation();
                        let service_item = $(this).closest(".service-item");
                        let status = $(this).prop("checked");

                        if (status){
                            service_item.find(".warranty-serials-field-area").removeClass("uk-hidden");
                            let warranty_serial = service_item.find("[name='change_out_warranty_serial[]']").val();
                            let quantity = service_item.find("[name='change_out_quantity[]']").val();
                            let warranty_serials_instance = Models.get_selectize_instance(service_item.find("[name='change_out_warranty_serials[]']"));
                            if (warranty_serials_instance){
                                warranty_serials_instance.clearOptions();
                                let number = Models.get_number(warranty_serial);
                                for (let i = number; i < number + Number(quantity); i++){
                                    warranty_serials_instance.addOption({
                                        label:Models.get_string(warranty_serial)+i,
                                        value:Models.get_string(warranty_serial)+i
                                    });
                                    warranty_serials_instance.addItem(Models.get_string(warranty_serial)+i);

                                }

                                Models.selectize_height_reinitialized(warranty_serials_instance);
                            }
                        }
                        else{
                            service_item.find(".warranty-serials-field-area").addClass("uk-hidden");
                        }
                    });
                }


            }

            return services;
        };
        append_service();
        $('#document_form_append_service_btn').on('click', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();
            // append service to invoice form
            let service = append_service();
            let new_service = service.find(".service-item:nth-last-of-type(1)");
            let item_element = new_service.find(".document-service-name");

        });
    },
    

    append_required_stock_service: function($http,$scope,edit=false,stock_required=true) {
        $rootScope = $scope.root;
        let item_additional_fields = Models.software_setting_by_key('item_additional_fields',$scope.root);
        let size_switch = item_additional_fields.size.active;
        let manufacture_switch = Models.is_manufacture_switch_on($scope.root);
        let $invoice_services = $document_form.find('#form_document_services');
        if (edit){
            $invoice_services = $document_edit_form.find('#form_document_services');
        }
        let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;
        // $scope.$apply(function () {
        //     $scope.invoice_service_id = service_id;
        // });
        let context = {
            software_info:Models.software_info($scope.root),
            service_id:service_id,
            invoice_flat_rate:Models.permission_of_part("invoice_flat_rate",$scope.root),
            manufacture_switch:Models.is_manufacture_switch_on($scope.root),
        };
        let $document_form_template_services = $('#document_form_template_services');
        let template = $document_form_template_services.html();
        template = Handlebars.compile(template)(context);

        let services = $invoice_services.append(template);
        // invoice md inputs
        altair_md.inputs();
        // invoice textarea autosize
        altair_forms.textarea_autosize();
        // reinitialize uikit margin
        altair_uikit.reinitialize_grid_margin();
        // console.log($("#form_document_services .document-service-name"));
        Models.custom_selectize("#form_document_services .document-service-unit",{
            onChange:function (value) {
                /// item rate convert by unit
                let service_item = $(this.$input).closest(".service-item");
                let item_info = service_item.data();
                let rate = service_item.find("[name='rate[]']").val();
                rate = Models.number_conversion(rate,"b2e");
                let unit_id = value;
                if (unit_id !== ""){
                    let input_unit = Models.filter_in_array(item_info.units,{id:unit_id});
                    let item_name = item_info.name;
                    if (input_unit){
                        rate = Models.item_unit_price(rate,item_info.default_unit_id,item_info,input_unit.id);
                    }
                    else{
                        Models.notify("Input unit info not found of "+item_name);
                    }
                }
                service_item.find("[name='rate[]']").val(Models.number_conversion(rate,"e2b"));
                if (unit_id !== ""){
                    invoice_calculation.calculation();
                }


            }
        });

        if (item_additional_fields.batch.active){
            Models.custom_selectize("#form_document_services .document-service-batch",{
                onChange:function (value) {
                    let batch_info = Models.filter_in_array(Models.get_list_from_selectize(this),{
                        value
                    });
                    if (batch_info){
                        $(this.$input).closest(".service-item").find("[name='expire_date[]']").val(batch_info.expire_date);

                    }
                    else{
                        $(this.$input).closest(".service-item").find("[name='expire_date[]']").val('');
                    }

                },
            });
        }
        Models.custom_selectize("#form_document_services .document-service-size",{
            onChange:function (value) {

            },

        });

        Models.custom_selectize("#form_document_services .document-service-inventory-type",{
            onChange:function (value) {
                Models.inventory_type_setter_above_item(this);
            },

        });

        Models.custom_selectize("#form_document_services .document-service-inventory-type",{
            onChange:function (value) {
                Models.inventory_type_setter_above_item(this);
            },

        });

        if (Models.software_setting_by_key("item_warranty",$scope.root)){
            Models.tags_maker(".labels",{
                plugins: {
                    'remove_button': {
                        label: ''
                    }
                },
                placeholder:"Serials",
            });
        }



        $scope.http = $http;
        Models.branch_item_finder($http,$scope.root,{
            key_name:'branch_item',
            document_type:$scope.doc_type,
            dropDownAnimation:true,
            stock_required:stock_required,
            onChange:function (value,instance) {
                let list = Models.get_list_from_selectize(instance);
                // filter this item info
                let item_info = Models.custom_filter(list,"branch_item_id",value);
                let this_service = $(instance.$input).closest(".service-item");
                let this_unit_selecter = Models.get_selectize_instance(this_service.find(".document-service-unit"));
                let this_size_selecter = Models.get_selectize_instance(this_service.find(".document-service-size"));
                let this_batch_selecter = Models.get_selectize_instance(this_service.find(".document-service-batch"));
                let this_inventory_type_selecter = Models.get_selectize_instance(this_service.find(".document-service-inventory-type"));

                if (this_unit_selecter){
                    if (item_info !== undefined){
                        let units = item_info.units;
                        Models.item_inventory_types($http,item_info,function (inventory_types) {
                            Models.item_sizes($http,item_info,function (sizes) {
                                Models.item_units($http,item_info,function (units) {
                                    //কোন একটা অজানা কারনে একবার clear করলে হয়না । তাই দুইবার  clear করা হয়েছে।
                                    this_unit_selecter.clearOptions();
                                    this_unit_selecter.clearOptions();
                                    if (size_switch && this_size_selecter) {
                                        this_size_selecter.clearOptions();
                                        this_size_selecter.clearOptions();
                                    }
                                    if (manufacture_switch && this_inventory_type_selecter){
                                        this_inventory_type_selecter.clearOptions();
                                        this_inventory_type_selecter.clearOptions();
                                    }
                                    if (this_batch_selecter){
                                        this_batch_selecter.clearOptions();
                                        this_batch_selecter.clearOptions();
                                    }


                                    let i=0;
                                    for (let item of units){
                                        item.label = item.unit_name;
                                        item.value = item.id;
                                        this_unit_selecter.addOption(item);
                                        if (i===0){
                                            this_unit_selecter.setValue(item.id,"silent");
                                        }
                                        i++;
                                    }
                                    i=0;

                                    Models.recommended_additional_stock_default_set(
                                        {
                                            size:sizes,
                                            inventory_type:inventory_types,
                                            combined:item_info.combined_stocks,
                                        }
                                        ,
                                        {
                                            size:this_size_selecter,
                                            inventory_type:this_inventory_type_selecter
                                        },
                                        {
                                            size:size_switch,
                                            inventory_type:manufacture_switch
                                        },
                                        instance,
                                        true,
                                        Models.basic_info_by_key('inventory_types',$scope.root)

                                    );


                                    /// if default value available
                                    if (instance.getValue() === $(instance.$input).attr("data-default-value")){
                                        let default_unit_id = $(this_unit_selecter.$input).attr("data-default-value");
                                        if (default_unit_id !== undefined){
                                            this_unit_selecter.setValue(default_unit_id,"silent");
                                        }

                                    }


                                    if (this_batch_selecter){
                                        Models.request_sender($http,"get","get_item_batches",function (response) {
                                            if (response.data.length){

                                                let additional_stock_id = "";
                                                if (size_switch && manufacture_switch){
                                                    let size_id = this_size_selecter.getValue();
                                                    let inventory_type_id = this_inventory_type_selecter.getValue();

                                                    let size_info = Models.filter_in_array(item_info.sizes,{
                                                        branch_item_size_id:size_id,
                                                    });
                                                    let inventory_type_info = Models.filter_in_array(item_info.inventory_types,{
                                                        branch_item_inventory_type_id:inventory_type_id,
                                                    });
                                                    

                                                    let combined_stock = Models.filter_in_array(Models.get_list_from_selectize(item_info.combined_stocks),{
                                                        size_id: size_info.item_size_id,
                                                        inventory_type_id: inventory_type_info.item_inventory_type_id,
                                                    });

                                                    additional_stock_id = combined_stock.combined_stock_id;
                                                }
                                                else if (size_switch){
                                                    additional_stock_id = this_size_selecter.getValue();
                                                }
                                                else if (manufacture_switch){
                                                    additional_stock_id = this_inventory_type_selecter.getValue();
                                                }

                                                response.data.forEach(function (item) {
                                                    if (item.additional_stock_id === additional_stock_id){
                                                        item.value = item.batch;
                                                        item.label = item.batch_name;
                                                        this_batch_selecter.addOption(item);
                                                    }


                                                });

                                            }
                                        },["'"+item_info.branch_item_id+"'"]);
                                    }


                                    Models.put_data_in_service($scope,item_info,this_service,function () {
                                        setTimeout(function () {
                                            if (value !== ""){
                                                this_service.find("[name='quantity[]']").focus().select();
                                            }

                                        },200);

                                    });
                                });
                            });
                        });

                    }
                }

            }
        },$scope);


        return services;

    },
    get_preview_data:function($http,$scope,document_id,call_back){
        let preview_data = $document_preview.data();

        if (preview_data.document_id !== undefined){
            call_back(preview_data);
        }
        else{
            Models.get_document($http,$scope,document_id,function (response) {
                call_back(response);
            },{
                reminder_data:Models.software_setting_by_key("document_action_reminder",$scope.root)
            })
        }
        return true;
    },
    edit: function($http,$scope) {
        $rootScope = $scope.root;

        let insert_form = function(document_data,param_edit_form=null) {
            if ($scope.document_sub_type === "delivery_challan") {
                /// line total customize
                let j = 0;
                if (document_data.items !== undefined && document_data.items.length) {
                    for (let item of document_data.items) {
                        document_data.items[j].line_total = item.rate * item.adjustable_quantity;
                        j++;
                    }
                }
            }

            document_data.total_transport_cost = Number(document_data.total_transport_cost);
            document_data.total_labor_cost = Number(document_data.total_labor_cost);
            document_data.adjustment_discount = Number(document_data.adjustment_discount);
            document_data.currency = $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" ? '$' : $scope.root.currency;
            document_data.manufacture_switch = Models.is_manufacture_switch_on($scope.root);
            document_data.doctor_and_patient = Models.software_setting_by_key('doctor_and_patient',$scope.root);
            document_data.software_info = Models.software_info($scope.root);
            let $document_form_template = $('#document_edit_form_template');
            if (param_edit_form){
                $document_form_template = param_edit_form;

            }

            let card_height = $document_card.height(),
                content_height = $document_card.find('.md-card-content').innerHeight(),
                document_form_template_content = $document_form_template.html();
            let context = document_data;


            document_form_template_content = Handlebars.compile(document_form_template_content)(context);
            // set height for card-single
            $document_card.height(card_height);

            $document_edit_form
                .hide()
                // add form to card
                .html(document_form_template_content)
                // set height for card content
                .find('.md-card-content').innerHeight(content_height);
            if ($scope.document_sub_type === "delivery_challan"){
                // append services to invoice form
                // append first service to change form on init
                altair_documents.append_required_stock_service($http,$scope,true);

                $('#document_form_append_service_btn').on('click', function (e) {
                    e.stopImmediatePropagation();
                    e.preventDefault();
                    // append service to invoice form
                    let service = altair_documents.append_required_stock_service($http,$scope,true);
                    let new_service = service.find(".service-item:nth-last-of-type(1)");
                    let item_element = new_service.find(".document-service-name");
                    if (item_element.length){
                        /// item selectize
                        let item_selectize = item_element.get(0).selectize;
                        Models.scroll_by_document_service(item_selectize);
                        item_selectize.focus();
                    }

                });
            }

            // invoice due-date radio boxes
            altair_md.checkbox_radio();
            $document_edit_form.data(document_data);


        };
        // show invoice form on animation complete
        let show_form = function(call_back=function () {}) {
            $document_card.css({
                'height': ''
            });
            $document_edit_form.show();
            $document_preview.html('');
            $document_form.html('');
            altair_documents.qrcode_scanner_visible();
            invoice_calculation = Models.invoice_bill_calculation($scope);

            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
                call_back();
            },560); //2 x animation duration


        };

        // show invoice form on fab click event
        $("#page_content").on('click',".document-edit", function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            let document_id = $(this).attr('data-id');
            $(this).closest('li').siblings('li').removeClass('md-list-item-active').end().addClass('md-list-item-active');
            altair_documents.document_disable();


            altair_documents.get_preview_data($http,$scope,document_id,function (document_data) {

                document_data.software_info = Models.software_info($scope.root);
                if ($scope.document_sub_type === "delivery_challan"){
                    document_data.coordinators = [];
                }

                altair_md.card_show_hide($document_card, insert_form, function () {
                    show_form(function () {
                        altair_documents.document_enable();
                        if ($scope.document_sub_type !== "transferred_bill"){
                            Models.multiple_image_uploader().init({},function () {
                                if (Models.software_setting_by_key("document_action_reminder",$scope.root)) {
                                    altair_documents.action_reminder_fields(document_data);
                                }
                            });

                        }

                        //// don't joint above condition

                        if ($scope.document_sub_type === 'sale' || $scope.document_sub_type === 'purchase' || $scope.document_sub_type === 'transfer' || $scope.document_sub_type === 'stock-requisition'){
                            let $rootScope = $scope.root;
                            Models.controller_finder($http,$rootScope,{
                                element:".coordinator-selectize",
                                controller_type:'admin',
                                tag:$scope.root.basic_info.profile_tag_types.coordinator,
                                multiple:true
                            });

                            Models.controller_finder($http,$rootScope,{
                                element:".sales-person-selectize",
                                controller_type:'admin',
                                tag:$scope.root.basic_info.profile_tag_types.sale_reference,
                            });



                        }
                        else if ($scope.doc_type === 'receipt'){
                            altair_documents.receipt_reference_requirement($http,$scope.root);
                        }
                        else if ($scope.document_sub_type === 'delivery_challan'){
                            let change_calculator = Models.change_calculation($scope);
                            $(".decision-row [type='checkbox']").on("ifChanged",function () {
                                let total_status = 0;
                                $(".decision-row [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    if (status){
                                        total_status++;
                                    }
                                });
                                if (total_status){
                                    $(".change-content").removeClass("uk-hidden");
                                }
                                else{
                                    $(".change-content").addClass("uk-hidden");
                                }
                                change_calculator.calculation();

                            });
                            $("#invoice-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 1){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });

                            change_calculator.calculation();
                        }
                        else if($scope.document_sub_type === "draft" || $scope.document_sub_type === "quotation" || $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" || $scope.document_sub_type === "requisition"){
                            altair_documents.invoice_bill_form_requirement($scope,$http,true);
                            $("#invoice-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 150){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });

                        }


                        else if($scope.document_sub_type === "stock-in-draft"){
                            altair_documents.requisition_form_requirement($scope,$http,true);
                        }

                        if ($scope.doc_type === 'bill' && ($scope.document_sub_type === 'purchase' || $scope.document_sub_type === 'draft' || $scope.document_sub_type === 'quotation' || $scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi'  )){
                            $('#lc').on('ifChecked', function(event){
                                $(".lc-field").removeClass("uk-hidden");
                                altair_uikit.reinitialize_grid_margin();
                            });
                            $('#lc').on('ifUnchecked', function(event){
                                $(".lc-field").addClass("uk-hidden");
                                altair_uikit.reinitialize_grid_margin();
                            });
                            if (document_data.lc_available){
                                $('#lc').iCheck('check');
                            }



                        }

                        if ($scope.document_sub_type === 'quotation' || $scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi'){
                            Models.ck_editor_init().init({
                                element:"HeaderNoteCKEditor",
                                onInit:function (instance) {
                                    HeaderNoteEditor = instance;
                                },
                            });


                        }

                        if ($scope.document_sub_type === 'sales_contract' || $scope.document_sub_type === 'master_pi' ){
                            Models.ck_editor_init().init({
                                element:"TermsNoteCKEditor",
                                onInit:function (instance) {
                                    TermsNoteCKEditor = instance;
                                },
                            });
                        }



                        if (!Models.fast_sale_mode()){
                            Models.init_requirement();
                        }
                        else{
                            altair_md.checkbox_radio();
                            altair_forms.switches();
                            $(".calculate-button").removeClass("uk-hidden");
                        }

                        //note
                        Models.document_helper_suggester("note","#document_edit_form [name='note']",$scope,$http);


                    });
                }, document_data);

                $("[data-button-name='save_and_new']").addClass("uk-hidden");
            });



        });


        // show return form on fab click event
        $("#page_content").on('click',".document-return", function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            let document_id = $(this).attr('data-id');
            Models.get_document($http,$scope,document_id,function (document_data) {

                if ($scope.document_sub_type === "delivery_challan"){
                    document_data.coordinators = [];
                }
                altair_md.card_show_hide($document_card, insert_return_form, function () {
                    show_form(function () {
                        if ($scope.document_sub_type !== "transferred_bill"){
                            Models.multiple_image_uploader().init();
                            let $rootScope = $scope.root;
                            Models.custom_selectize(".sales-person-selectize",{
                                plugins: {
                                    'remove_button': {
                                        label: ''
                                    }
                                },
                                onInitialize:function () {
                                    let that = this;
                                    let coordinator_ids = [];

                                    for (let item of document_data.coordinators){
                                        coordinator_ids.push(item.coordinator);
                                    }
                                    function set_selected_user(){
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
                                                for (let item of document_data.coordinators){
                                                    that.addItem(item.coordinator);
                                                }

                                            }

                                        },["''","'"+coordinator_ids+"'"]);
                                    }

                                    Models.get_save_admins($rootScope,function (data) {
                                        let items = data;
                                        for (let item_info of items){
                                            item_info.label = item_info.name;
                                            item_info.value = item_info.user_id;
                                            that.addOption(item_info);
                                        }
                                        set_selected_user();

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
                                                    item_info.value = item_info.user_id;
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
                            });

                        }
                        else if ($scope.document_sub_type === 'delivery_challan'){
                            let return_calculator = Models.return_calculation($scope);
                            $(".decision-row [type='checkbox']").on("ifChanged",function () {
                                let total_status = 0;
                                $(".decision-row [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    if (status){
                                        total_status++;
                                    }
                                });
                                if (total_status){
                                    $(".change-content").removeClass("uk-hidden");
                                }
                                else{
                                    $(".change-content").addClass("uk-hidden");
                                }
                                return_calculator.calculation();

                            });
                            $("#invoice-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 1){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });

                            return_calculator.calculation();
                        }



                        Models.init_requirement();
                        //note
                        Models.document_helper_suggester("note","#document_edit_form [name='note']",$scope,$http);


                    });
                }, document_data);
                $("[data-button-name='save_and_new']").addClass("uk-hidden");
            });

        });

    },
    cancel: function($http,$scope) {
        $rootScope = $scope.root;
        let invoice_calculation = null;
        let insert_form = function(document_data) {
            // console.log(document_data);
            let $document_form_template = $('#document_undelivered_cancel_form_template'),
                card_height = $document_card.height(),
                content_height = $document_card.find('.md-card-content').innerHeight(),
                document_form_template_content = $document_form_template.html();
            let context = document_data;


            document_form_template_content = Handlebars.compile(document_form_template_content)(context);
            // set height for card-single
            $document_card.height(card_height);

            $document_edit_form
                .hide()
                // add form to card
                .html(document_form_template_content)
                // set height for card content
                .find('.md-card-content').innerHeight(content_height);

            // invoice due-date radio boxes
            altair_md.checkbox_radio();
            $document_edit_form.data(document_data);


        };

        // show invoice form on animation complete
        let show_form = function(call_back=function () {}) {
            $document_card.css({
                'height': ''
            });
            $document_edit_form.show();
            $document_preview.html('');
            $document_form.html('');


            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
                call_back();
            },560); //2 x animation duration


        };

        // show invoice form on fab click event
        $("#page_content").on('click',".document-undelivered-cancel", function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            let document_id = $(this).attr('data-id');
            Models.get_document($http,$scope,document_id,function (document_data) {

                document_data.software_info = Models.software_info($scope.root);
                /// line total customize
                let j = 0;
                if (document_data.items !== undefined && document_data.items.length){
                    for(let item of document_data.items){
                        document_data.items[j].line_total = item.rate * item.selected_unit_undelivered_quantity;
                        j++;
                    }
                }
                altair_md.card_show_hide($document_card, insert_form, function () {
                    show_form(function () {


                        if ($scope.document_sub_type === 'sale' || $scope.document_sub_type === 'purchase'){
                            let calculator = Models.cancel_calculation($scope);
                            $(".decision-row [type='checkbox']").on("ifChanged",function () {
                                let total_status = 0;
                                $(".decision-row [type='checkbox']").each(function () {
                                    let status = $(this).prop("checked");
                                    if (status){
                                        total_status++;
                                    }
                                });
                                if (total_status){
                                    $(".change-content").removeClass("uk-hidden");
                                }
                                else{
                                    $(".change-content").addClass("uk-hidden");
                                }
                                calculator.calculation();

                            });
                            $("#invoice-form-content").on("scroll",function () {
                                let scrollTop=$(this).scrollTop();
                                if (scrollTop > 1){
                                    $(".document-fixed-total-amount").removeClass("uk-hidden");
                                }
                                else{
                                    $(".document-fixed-total-amount").addClass("uk-hidden");
                                }
                            });

                            calculator.calculation();
                        }


                        Models.init_requirement();
                        Models.multiple_image_uploader().init();
                        //note
                        Models.document_helper_suggester("note","#document_edit_form [name='note']",$scope,$http);


                    });
                }, document_data);

                $("[data-button-name='save_and_new']").addClass("uk-hidden");
            },{remove_bonus_item:true},"undelivered");



        });



    },
    drop_shipping: function($http,$scope) {
        $rootScope = $scope.root;
        let invoice_calculation = null;
        let insert_form = function(document_data) {
            // console.log(document_data);
            let $document_form_template = $('#document_drop_shipping_form_template'),
                card_height = $document_card.height(),
                content_height = $document_card.find('.md-card-content').innerHeight(),
                document_form_template_content = $document_form_template.html();
            let context = document_data;


            document_form_template_content = Handlebars.compile(document_form_template_content)(context);
            // set height for card-single
            $document_card.height(card_height);

            $document_edit_form
                .hide()
                // add form to card
                .html(document_form_template_content)
                // set height for card content
                .find('.md-card-content').innerHeight(content_height);

            // invoice due-date radio boxes
            altair_md.checkbox_radio();
            $document_edit_form.data(document_data);


        };

        // show invoice form on animation complete
        let show_form = function(call_back=function () {}) {
            $document_card.css({
                'height': ''
            });
            $document_edit_form.show();
            $document_preview.html('');
            $document_form.html('');


            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
                call_back();
            },560); //2 x animation duration


        };

        // show invoice form on fab click event
        $("#page_content").on('click',".document-drop-shipping", function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            let document_id = $(this).attr('data-id');

            altair_documents.get_preview_data($http,$scope,document_id,function (document_data) {

                document_data.software_info = Models.software_info($scope.root);
                document_data.current_date = $scope.current_date;
                altair_md.card_show_hide($document_card, insert_form, function () {
                    show_form(function () {

                        Models.init_requirement();
                        Models.multiple_image_uploader().init();
                        //note
                        Models.document_helper_suggester("note","#document_edit_form [name='note']",$scope,$http);


                    });
                }, document_data);
            });

        });


    },

    sticker_print: function($http,$scope) {
        $rootScope = $scope.root;
        let invoice_calculation = null;
        let insert_form = function(document_data) {
            // console.log(document_data);
            let $document_form_template = $('#document_sticker_form_template'),
                card_height = $document_card.height(),
                content_height = $document_card.find('.md-card-content').innerHeight(),
                document_form_template_content = $document_form_template.html();
            let context = document_data;


            document_form_template_content = Handlebars.compile(document_form_template_content)(context);
            // set height for card-single
            $document_card.height(card_height);

            $document_edit_form
                .hide()
                // add form to card
                .html(document_form_template_content)
                // set height for card content
                .find('.md-card-content').innerHeight(content_height);

            // invoice due-date radio boxes
            altair_md.checkbox_radio();
            $document_edit_form.data(document_data);


        };

        // show invoice form on animation complete
        let show_form = function(call_back=function () {}) {
            $document_card.css({
                'height': ''
            });
            $document_edit_form.show();
            $document_preview.html('');
            $document_form.html('');


            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
                call_back();
            },560); //2 x animation duration


        };

        // show invoice form on fab click event for sticker print
        $("#page_content").on('click',".document-sticker-print", function (e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            let document_id = $(this).attr('data-id');
            if ($scope.doc_type === "invoice"){

            }
            Models.request_sender($http,"get",($scope.doc_type === "invoice" ? "get_sale_stickers"  : "get_purchase_stickers"),function (sticker_response) {
                let document_data = {
                    software_info:Models.software_info($scope.root),
                    data:sticker_response.data
                };

                altair_md.card_show_hide($document_card, insert_form, function () {
                    show_form(function () {
                        Models.init_requirement();
                        window.print();

                    });
                }, document_data);
            },["'"+document_id+"'"]);



        });

    },


    append_service: function($http,$scope,context_data,call_back=function () {}) {

        let $invoice_services = $document_form.find('#form_document_services');
        let $document_form_template_services = $('#document_form_template_services');
        let template = $document_form_template_services.html();

        let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;

        let context = {
            service_id:service_id,
        };
        Object.assign(context,context_data);

        template = Handlebars.compile(template)(context);
        let services = $invoice_services.append(template);
        // invoice md inputs
        altair_md.inputs();
        // invoice textarea autosize
        altair_forms.textarea_autosize();
        // reinitialize uikit margin
        altair_uikit.reinitialize_grid_margin();
        let service_item = $invoice_services.find(".service-item:nth-last-of-type(1)");
        call_back(service_item);

    },
    append_receipt_service:function($http,$scope){
        this.append_service($http,$scope,{},function (service_item) {
            $scope.http = $http;
            Models.receipt_item_finder($http,$scope.root,{
                type:$scope.document_sub_type,
                onChange:function (value,instance) {

                }
            },$scope);
        });
    },
    append_distribution_service: function($http,$rootScope) {
        let $invoice_services = $document_form.find('#form_document_services');
        let service_id = (!$invoice_services.children().length) ? 1 : parseInt($invoice_services.children('.uk-grid:last').attr('data-service-number')) + 1;
        // $scope.$apply(function () {
        //     $scope.invoice_service_id = service_id;
        // });
        let data = $("#document_form").data();

        let context = {
            service_id:service_id,
            items:data.distributional_items
        };
        let $document_form_template_services = $('#document_form_template_services');
        let template = $document_form_template_services.html();
        template = Handlebars.compile(template)(context);
        let services = $invoice_services.append(template);
        // invoice md inputs
        altair_md.inputs();
        // invoice textarea autosize
        altair_forms.textarea_autosize();
        // reinitialize uikit margin
        altair_uikit.reinitialize_grid_margin();
        Models.custom_selectize(".document-distribution-service-unit");
        Models.distribution_branch_manager($http,$rootScope);
        return services;

    },
    open_document: function($http,$scope,document_id=false,other_data={}) {
        $rootScope = $scope.root;
        let item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
        let size_switch = item_additional_fields.size.active;
        let manufacture_switch = Models.is_manufacture_switch_on($scope.root);


        if ($scope.public_view && document_id){
            if (!$(".md-list li a[data-document-id='"+document_id+"']").length){
                let before_public_view_item = $(".md-list li.public-view");
                if (before_public_view_item.length){
                    before_public_view_item.remove();
                }

                let new_list_item = "<li><a href='#' class='md-list-content' data-document-id='"+document_id+"'>View document</a> </li>";
                $(".md-list").append(new_list_item);
            }

        }
        let show_document = function(element) {
            altair_documents.qrcode_scanner_hidden();
            let $this = element;
            let invoice_id =$this.attr('data-document-id');
            let extra_data = {};
            if ($scope.customer_payments){
                extra_data.customer_payments = true;
            }
            if ($scope.from_main_db){
                extra_data.from_main_db = true;
            }
            if ($scope.requisition_mode){
                extra_data.requisition_mode = true;
            }
            extra_data.reminder_data = Models.software_setting_by_key("document_action_reminder",$scope.root);





            Models.get_document($http,$scope,invoice_id,function (data) {

                if (!Models.software_setting_by_key("invoice_optional_inputs",$scope.root).customer_contact_show){
                    data.receiver_contact_person = '';
                    data.receiver_mobile_number = '';
                }
                data.currency = $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi" ? '$' : $scope.root.currency;
                data.manufacture_switch = Models.is_manufacture_switch_on($scope.root);
                data.public_view = $scope.public_view;
                data.software_info = Models.software_info($scope.root);

                if (!data.software_info.invoice_optional_inputs.footer_banner){
                    data.branch_footer_banner_switch = 0;
                }

                data.logged_user_id = Models.logged_user_id($scope.root);
                if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase" || $scope.document_sub_type === "quotation" || $scope.document_sub_type === "sales_contract" || $scope.document_sub_type === "master_pi"){
                    data.share_url = Models.site_protocol($scope.root) + "://" + Models.main_domain($scope.root) + "/"+$scope.doc_type +"/"+$scope.document_sub_type+"/"+data.member_id+"/1";
                    data.share_title = data.document_type_option_name + " | "+data.member_id + " at "+data.document_time;

                }


                if ($scope.requisition_mode){
                    data.stock_customization = 0;
                    data.payment_switch = 0;
                    data.all_change_available = 0;
                    data.check_status = 5;
                    data.activities = [];
                }

                let $invoice_template = $('#document_template');
                let template_ht = $invoice_template.html();

                template_ht = Handlebars.compile(template_ht)(data);
                $document_preview.html(template_ht);
                $document_form.html('');
                $document_edit_form.html('');

                /// check status template include
                let check_status_template = $("#check_status_template").html();
                let check_status_content_elem = $(".check-status-content");
                if (check_status_template !== undefined && check_status_content_elem.length){
                    let output = Models.compiler(check_status_template,{check_status:data.check_status,check_status_text:data.check_status_text});
                    check_status_content_elem.html(output);
                }

                /// payment status template include
                let payment_status_template = $("#payment_status_template").html();
                let payment_status_content_elem = $(".payment-status-content");
                if (payment_status_template !== undefined && payment_status_content_elem.length){
                    let output = Models.compiler(payment_status_template,{payment_status:data.payment_status});
                    payment_status_content_elem.html(output);
                }


                $window.resize();



                if ((data.public_payment_switch || 0)){
                    Models.payment_selectize($http,$scope.root,{
                        cash:false,
                        auto_transaction_mode:true,
                        only_auto_transaction:true,
                        branch_id:data.branch_id || null,
                        onClickAutoTransaction:function (api_type,bank_id,e) {
                            $scope.$applyAsync(function () {
                                Models.script_load("static/app/assets/js/ng-functions/online-payment.js",function () {
                                    Models.auto_transaction_online_payment($http,{
                                        amount:$document_preview.data().payment_amount,
                                        document_id:data.document_id,
                                        bank_id,
                                        api_type,
                                        onSuccessPayment:function () {
                                            altair_documents.open_document($http,$scope,data.document_id);

                                            let color_class = Models.payment_status_class(1);
                                            let status_name = Models.get_payment_status($scope.root,1);
                                            let status_element = $("[data-document-id="+data.document_id+"]").find(".payment-status");
                                            Models.remove_badge_class(status_element);
                                            status_element.addClass(color_class).text(status_name);
                                        },
                                        onFailPayment:function () {

                                        },

                                    });
                                });
                            });
                        }
                    });
                }
                else{
                    Models.payment_form("",$http,$scope);
                }

                
                if (Number(data.document_type_option) === 29 || Number(data.document_type_option) === 30 || Number(data.document_type_option) === 54 || Number(data.document_type_option) === 55){
                    $(".adjustment-payment-adjustment").click(function () {
                        Models.request_sender($http,"update","advance_payment_adjustment",function (response) {
                            if (response.status){
                                Models.add_action(response);
                                altair_documents.open_document($http,$scope,data.document_id);
                            }
                        },["'"+data.document_id+"'"])
                    });
                }

                setTimeout(function() {
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                    if (!Models.connection && Models.offline_switch){
                        setConnected(false);
                    }

                },290);
                if ($scope.document_sub_type === "sale_return" || $scope.document_sub_type === "bill_return" ){
                    Models.init_requirement();
                }
                $(".document-qr-scanner .uk-button-dropdown").removeClass("qr-code-icon-position");
                if ($scope.document_sub_type === "sale"){
                    altair_documents.qrcode_scanner_visible();
                    $(".document-qr-scanner .uk-button-dropdown").addClass("qr-code-icon-position");
                }



                $document_preview.data(data);

                function info_helper_width(helper = ".invoice-info-helper"){
                    let helper_elem = $(helper);
                    let total_width = helper_elem.width();
                    let button_elem = helper_elem.find(".info-buttons");
                    let button_group_width = button_elem.find(".md-btn-group").outerWidth();


                    let net_width = (total_width - button_group_width) - 5;
                    let single_part_of_net_width = 0;
                    if (net_width){
                        single_part_of_net_width = (net_width / 2) - 50;
                    }


                    if ($(window).width() > 767){
                        button_elem.width(button_group_width +'px');
                        helper_elem.find(".hr-line:nth-of-type(1)").width(single_part_of_net_width +'px');
                        single_part_of_net_width -= 17;
                        helper_elem.find(".hr-line:nth-of-type(3)").width(single_part_of_net_width + "px");

                    }
                    else{
                        button_elem.removeAttr("style");
                        helper_elem.find(".hr-line:nth-of-type(1)").removeAttr("style");
                        single_part_of_net_width -= 17;
                        helper_elem.find(".hr-line:nth-of-type(3)").removeAttr("style");
                    }

                }

                if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase" ){

                    $(window).resize(function () {
                        info_helper_width();
                    });

                    if (data.document_id !== undefined){
                        let branch_items_ids = [];
                        for (let item of data.items){
                            if (item.adjustable_quantity > 0){
                                branch_items_ids.push(item.branch_item_id);
                            }
                        }

                        if ($scope.document_sub_type === "sale"){
                            Models.custom_selectize(".location-selectize",{
                                onChange:function (value) {
                                    let instance = Models.get_selectize_instance(".courier-selectize");
                                    if (value !== ""){
                                        let option = Models.filter_in_array(Models.get_list_from_selectize(this),{value:value});
                                        Models.get_courier_pricing_rules($http,$rootScope,function (rules) {
                                            let rule_info = Models.filter_in_array(rules,{id:option.rule_id});
                                            if (rule_info){
                                                $(instance.$input).data("rules",rule_info.rule_items);
                                            }
                                            else{
                                                $(instance.$input).data("rules",[]);

                                            }



                                        });
                                    }
                                    else{
                                        $(instance.$input).data("rules",[]);

                                    }
                                }
                            });

                            if (Models.software_setting_by_key("invoice_optional_inputs",$scope.root)){
                                Models.custom_selectize(".shipping-address-suggestion",{
                                    onInitialize:function(){
                                        let suggesion_instance = this;
                                        Models.request_sender($http,"get","shipping_address_list",function (response) {
                                            response.data.forEach(function (item) {
                                                suggesion_instance.addOption({
                                                    label:item.shipping_address,
                                                    value:item.shipping_address,
                                                });
                                            });
                                            if (response.data.length){
                                                suggesion_instance.setValue(response.data[0].shipping_address);
                                            }
                                            else{
                                                $("[name='shipping_address']").val($document_preview.data().receiver_address);
                                            }
                                        },["'"+$document_preview.data().receiver_id+"'"]);
                                    },
                                    onChange:function (value) {
                                        $("[name='shipping_address']").val(value);
                                    }
                                });
                            }




                            Models.custom_selectize(".courier-selectize",{
                                onInitialize: function () {
                                    let selectize = this;
                                    Models.get_couriers($http,$rootScope,function (data) {

                                        let default_found = false;
                                        let default_courier = 0;
                                        for (let item of data){
                                            item.label = item.name;
                                            item.value = item.id;
                                            selectize.addOption(item);
                                            if (Number(item.default_courier)){
                                                default_found = true;
                                                default_courier = item.id;
                                            }
                                        }

                                        let last_courier = $document_preview.data().courier_last_challan.courier || '';

                                        if (last_courier !== ''){
                                            default_courier = $document_preview.data().courier_last_challan.courier;
                                        }

                                        selectize.setValue(default_courier);


                                    });
                                },
                                onChange:function (value) {
                                    let instance = this;
                                    let location_selectize = Models.get_selectize_instance(".location-selectize");

                                    location_selectize.clearOptions();
                                    location_selectize.clearOptions();

                                    if (value !== "" && location_selectize){
                                        let couriers = Models.get_list_from_selectize(this);
                                        let current_courier = Models.filter_in_array(couriers,{id:value});
                                        if (current_courier) {
                                            let current_courier_areas = current_courier.areas;
                                            for (let area of current_courier.areas){
                                                area.label = area.area_name;
                                                area.value = area.area_id;
                                                location_selectize.addOption(area);
                                            }

                                            let last_courier = $document_preview.data().courier_last_challan.area || '';

                                            if (last_courier !== ''){
                                                location_selectize.setValue($document_preview.data().courier_last_challan.area);
                                            }
                                            else if(current_courier_areas.length){
                                                location_selectize.setValue(current_courier_areas[0].area_id);
                                            }

                                        }
                                    }


                                },

                            });

                            if ($document_preview.data().courier_last_challan  && $document_preview.data().courier_last_challan.area !== '') {
                                $("[name='shipping_address']").val($document_preview.data().courier_last_challan.shipping_address);
                            }
                            else{
                                $("[name='shipping_address']").val($document_preview.data().receiver_address);
                            }

                            altair_uikit.reinitialize_grid_margin();
                        }

                        altair_documents.prepare_required_branch_items($http,$scope.root,branch_items_ids,function () {
                            let logged_branch_id = Models.logged_branch_id($scope.root);

                            function customization_checker(){
                                let document_info = $document_preview.data();
                                let delivery_items = 0;
                                let recognition_items = 0;
                                $(".stock-out-row").each(function () {
                                    let instance = Models.get_selectize_instance($(this).find(".center-selectize"));
                                    if (instance){
                                        let value = instance.getValue();
                                        if (value.indexOf(logged_branch_id) !== -1){
                                            delivery_items++;
                                            $(instance.$wrapper).closest(".details-view-line").removeClass("for-stock for-recognition").addClass("for-stock");
                                            let options = Models.get_list_from_selectize(instance);
                                            for (let option of options){
                                                if (option.value !== logged_branch_id){
                                                    instance.removeOption(option.value);
                                                }
                                            }
                                            $(instance.$wrapper).addClass("disabled");
                                        }
                                        else{
                                            recognition_items++;
                                            $(instance.$wrapper).closest(".details-view-line").removeClass("for-stock for-recognition").addClass("for-recognition");
                                        }
                                    }

                                });

                                if (recognition_items && (Models.logged_user_type($scope.root) === "admin" || Models.logged_user_type($scope.root) === "system_designer")){
                                    $("button[data-type='recognition']").removeClass("uk-hidden");
                                }
                                else{
                                    $("button[data-type='recognition']").addClass("uk-hidden");
                                }

                                if (data.software_info.ecommerce && (Models.logged_user_type($scope.root) === "customer")){
                                    $("button[data-type='review']").removeClass("uk-hidden");
                                }
                                else{
                                    $("button[data-type='review']").addClass("uk-hidden");
                                }


                                if (!delivery_items && document_info.delivery_status === "undelivered"){
                                    $(".report-view-type button[data-type='stock']").addClass("uk-hidden");
                                }
                                else if (!delivery_items){
                                    $(".report-view-type button[data-type='stock']").addClass("uk-hidden");
                                }

                                else{
                                    $(".report-view-type button[data-type='stock']").removeClass("uk-hidden");
                                }

                                info_helper_width();

                            }

                            function all_deselect(){
                                $(".details-view-line [type='checkbox']").iCheck('uncheck');
                            }

                            Models.tags_maker(".quantity-field",{
                                placeholder:"Enter quantity",
                                plugins: {
                                    'remove_button': {
                                        label: ''
                                    }
                                },
                                delimiter: ',',
                                persist: false,
                                create: function(input) {
                                    let instance = this;
                                    let branch_item_id = $(instance.$input).closest(".line-form").attr("data-item-id");
                                    let document_data = $document_preview.data();
                                    let items = document_data.items;
                                    let sale_item = Models.filter_in_array(items,{branch_item_id:branch_item_id});

                                    let adjustable_quantity = Number(sale_item.selected_unit_adjustable_quantity);
                                    $(instance.$input).data("adjustable_quantity",adjustable_quantity);
                                    let instance_options = Models.get_list_from_selectize(instance);
                                    let adjusted_quantity = 0;
                                    for (let option of instance_options){
                                        adjusted_quantity += Number(option.label);
                                    }

                                    if (adjusted_quantity + Number(input) > adjustable_quantity ){
                                        let net_quantity = adjustable_quantity - adjusted_quantity;
                                        Models.notify("Not more than "+net_quantity);
                                        return false;
                                    }
                                    else{
                                        return {
                                            value: input,
                                            label: input
                                        }
                                    }

                                },
                                onChange:function (values) {
                                    if (values && values.length){
                                        let form = $(this.$input).closest(".details-view-line").find(".line-form");
                                        let quantity_selectize = form.find(".stock-out-row .quantity-field").get(0).selectize;
                                        let center_selectize = form.find(".stock-out-row .center-selectize").get(0).selectize;
                                        let quantities = Models.get_list_from_selectize(quantity_selectize);
                                        let selected_centers = Models.get_selected_items_from_selectize(center_selectize);
                                        let selected_quantities = Models.get_selected_items_from_selectize(quantity_selectize);

                                        let index = 0;
                                        for (let center_id of selected_centers){
                                            let quantity = selected_quantities[index];
                                            if (quantity !== undefined){
                                                let quantity_option = Models.filter_in_array(quantities,{value:quantity});
                                                quantity_option.center = center_id;
                                                quantity_selectize.updateOption(quantity_option.value,quantity_option);
                                            }
                                            index++;
                                        }
                                        let adjustable_quantity = $(this.$input).data("adjustable_quantity");
                                        if (adjustable_quantity !== undefined){
                                            let total_quantity = 0;
                                            for (let quantity of values){
                                                total_quantity += quantity;
                                            }
                                            if (total_quantity < adjustable_quantity){
                                                $(this.$input).closest(".uk-table-middle").addClass("different-adjustment-row");
                                            }
                                            else{
                                                $(this.$input).closest(".uk-table-middle").removeClass("different-adjustment-row");
                                            }
                                        }

                                    }

                                    setTimeout(function () {
                                        if ($(".different-adjustment-row.for-stock").length){
                                            $("button[data-type='stock']").addClass("different-adjustment-button");
                                        }
                                        else{
                                            $("button[data-type='stock']").removeClass("different-adjustment-button");
                                        }

                                        if ($(".different-adjustment-row.for-recognition").length){
                                            $("button[data-type='recognition']").addClass("different-adjustment-button");
                                        }
                                        else{
                                            $("button[data-type='recognition']").removeClass("different-adjustment-button");
                                        }
                                    },200);
                                }
                            });
                            Models.branch_finder($http,$scope.root,{
                                element:'.center-selectize',
                                type:'delivery_center',
                                multiple:true,
                                initial_load:false,
                                onInitialize:function (instance) {
                                    let that = instance;

                                    let branch_item_id = $(instance.$input).closest(".line-form").attr("data-item-id");
                                    let branch_item_size_id = $(instance.$input).closest(".line-form").attr("data-item-size-id");
                                    let branch_item_inventory_type_id = $(instance.$input).closest(".line-form").attr("data-item-inventory-type-id");
                                    let stock_ids = {
                                        branch_item_size_id,
                                        branch_item_id,
                                        branch_item_inventory_type_id,
                                    };


                                    Models.get_branch_item($http,$scope.root,branch_item_id,function (item_info) {
                                        let possible = false;

                                        if (item_info){
                                            let current_stock = Models.stock_checker($rootScope,item_info,stock_ids,item_additional_fields,Models.basic_info_by_key('stock_types',$scope.root));

                                            if (current_stock > 0){
                                                possible = true;
                                            }

                                            if (possible){
                                                let logged_branch = Models.logged_branch($scope.root);
                                                if (logged_branch){
                                                    instance.addOption({
                                                        branch_id:logged_branch.branch_id,
                                                        value:logged_branch.branch_id,
                                                        name:logged_branch.name,
                                                        label:logged_branch.name,
                                                        address:logged_branch.address,
                                                        stock:current_stock,
                                                        item_info
                                                    });
                                                    instance.addItem(logged_branch.branch_id);

                                                }

                                                customization_checker();


                                            }
                                        }





                                    });
                                    customization_checker();

                                },
                                onChange:function (values,instance) {
                                    let form = $(instance.$input).closest(".line-form");
                                    let branch_item_id = form.attr("data-item-id");
                                    let sale_item_id = form.attr("data-id");
                                    let tag_maker = $(instance.$input).closest(".line-form .stock-out-row").find(".quantity-field");

                                    let logged_branch_id = Models.logged_branch_id($scope.root);
                                    if (tag_maker.get(0) !== undefined){

                                        let document_data = $document_preview.data();
                                        let items = document_data.items;
                                        let sale_item = Models.filter_in_array(items,{id:sale_item_id});

                                        let adjustable_quantity = (Number(sale_item.selected_unit_adjustable_quantity));
                                        tag_maker = tag_maker.get(0).selectize;
                                        tag_maker.clearOptions();
                                        let instance_options = Models.get_list_from_selectize(instance);
                                        let net_adjustable_quantity = adjustable_quantity;
                                        $(tag_maker.$input).data("adjustable_quantity",adjustable_quantity);


                                        if (values){
                                            for (let value of values){
                                                if (net_adjustable_quantity){
                                                    let option_info = Models.filter_in_array(instance_options,{value:value});

                                                    let selected_unit_stock = Models.item_unit_quantity(option_info.stock,option_info.item_info.default_unit_id,option_info.item_info,sale_item.unit_id);
                                                    if (option_info.value === logged_branch_id){
                                                        let line_adjust_quantity = 0;
                                                        if (selected_unit_stock >= net_adjustable_quantity){
                                                            line_adjust_quantity = net_adjustable_quantity;
                                                            net_adjustable_quantity = 0;
                                                        }
                                                        else{
                                                            line_adjust_quantity = selected_unit_stock;
                                                            net_adjustable_quantity = net_adjustable_quantity - line_adjust_quantity;
                                                        }

                                                        let tag_option = {
                                                            label:line_adjust_quantity,
                                                            value:line_adjust_quantity,
                                                            center:value,
                                                        };
                                                        tag_maker.addOption(tag_option);
                                                        tag_maker.addItem(line_adjust_quantity);
                                                    }
                                                    else{
                                                        let line_adjust_quantity = net_adjustable_quantity;
                                                        net_adjustable_quantity = 0;
                                                        let tag_option = {
                                                            label:line_adjust_quantity,
                                                            value:line_adjust_quantity,
                                                            center:value,
                                                        };
                                                        tag_maker.addOption(tag_option);
                                                        tag_maker.addItem(line_adjust_quantity);
                                                    }

                                                }

                                            }
                                        }


                                    }

                                    Models.selectize_height_reinitialized(instance);
                                },
                            });
                            if ($scope.document_sub_type === "sale" || $scope.document_sub_type === "purchase"){
                                Models.add_serial_with_check = function(value,instance){
                                    if (value !== ""){
                                        Models.request_sender($http,"get","serial_info",function (response) {
                                            if (response.id !== undefined){
                                                instance.updateOption(value,{
                                                    name:value,
                                                    label:value,
                                                    value,
                                                    warranty_day:response.warranty_day,
                                                })
                                            }
                                            else{
                                                instance.removeItem(value);
                                                instance.removeOption(value);
                                                Models.notify(value+" serial not exist");
                                            }
                                        },["'"+value+"'"]);
                                    }
                                };
                                Models.tags_maker(".labels",{
                                    plugins: {
                                        'remove_button': {
                                            label: ''
                                        }
                                    },
                                    placeholder:"Serials",
                                    create:function (input) {
                                        if ($scope.document_sub_type === "sale"){
                                            Models.add_serial_with_check(input,this);
                                        }

                                        return {
                                            value: input,
                                            label: input
                                        };

                                    },
                                    render: {
                                        option: function(data, escape) {
                                            data.warranty_day = data.warranty_day || '';
                                            if ($scope.document_sub_type === "sale"){
                                                data.warranty_day += ' day';
                                            }
                                            return  '<div class="option">' +
                                                '' + escape(data.label) +
                                                '<span class="uk-display-block account-number">' + escape(data.warranty_day) + ' </span>' +
                                                '</div>';
                                        },
                                        item: function(data, escape) {
                                            data.warranty_day = data.warranty_day || '';
                                            if ($scope.document_sub_type === "sale"){
                                                data.warranty_day += ' day';
                                            }
                                            return '<div class="item">' +
                                                '' + escape(data.label) +
                                                '<span class="uk-display-block account-number">' + escape(data.warranty_day) + ' </span>' +
                                                '</div>';
                                        }
                                    },

                                });
                            }


                            $(".report-view-type button").click(function (e) {
                                let type = $(this).attr("data-type");
                                function all_close() {
                                    $(".item-row,.details-view-line,.stock-adjustment-helper-style,.all-save-buttons,.details-view,.stock-adjust-view,.return-adjust-view,.receive-adjust-view,.for-recognition,.for-stock,.details-view-content,.issue-date-field,.requisition-view,.review-form,.service-content").addClass("uk-hidden");
                                }
                                function common_show() {
                                    $(".details-view,.service-content").removeClass("uk-hidden");
                                }

                                function disabled_save_button() {
                                    $(".all-save-buttons").removeClass("uk-hidden").addClass("disabled");
                                }

                                function form_common_show() {
                                    $(".stock-adjustment-helper-style").removeClass("uk-hidden");
                                    $(".for-recognition,.for-stock").addClass("uk-hidden");

                                }

                                all_close();
                                $('#select_all').iCheck("uncheck");

                                if (type === "stock"){
                                    form_common_show();
                                    disabled_save_button();
                                    $(".stock-adjust-view,.for-stock,.issue-date-field").removeClass("uk-hidden");
                                    $(this).closest("#document_preview").find(".stock-out-row select.center-selectize").each(function () {
                                        let get_elem = $(this).get(0);
                                        if (get_elem !== undefined){
                                            let center_instance = get_elem.selectize;
                                            Models.selectize_height_reinitialized(center_instance);
                                        }
                                    });
                                    $(".stock-adjusted-row").each(function () {
                                        $(this).closest(".details-view-line").removeClass("uk-hidden");
                                    });
                                    $(".for-stock").each(function () {
                                        $(this).prev(".item-row").removeClass("uk-hidden");
                                    });
                                    $(".stock-adjusted-row").each(function () {
                                        $(this).closest(".details-view-line").prev(".item-row").removeClass("uk-hidden");
                                    });
                                    if (!$(".for-stock").length){
                                        $(".stock-adjust-view.all-save-buttons,.stock-adjustment-helper-style").addClass("uk-hidden");
                                    }



                                    Models.init_requirement();
                                }
                                else if (type === "recognition"){


                                    $(".stock-adjust-view,.for-recognition").removeClass("uk-hidden");
                                    $(this).closest("#document_preview").find(".stock-out-row select.center-selectize").each(function () {
                                        let get_elem = $(this).get(0);
                                        if (get_elem !== undefined){
                                            let center_instance = get_elem.selectize;
                                            Models.selectize_height_reinitialized(center_instance);
                                        }
                                    });
                                    $(".for-recognition").each(function () {
                                        $(this).prev(".item-row").removeClass("uk-hidden");
                                    });

                                    $(".all-save-buttons,.stock-adjust-view").addClass("uk-hidden");
                                    $(".requisition-view").removeClass("uk-hidden");

                                    Models.init_requirement();
                                }

                                else if(type === 'return'){
                                    form_common_show();
                                    disabled_save_button();
                                    $(".return-adjust-view").removeClass("uk-hidden");
                                    $(".return-row").each(function () {
                                        $(this).closest(".details-view-line").removeClass("uk-hidden");
                                        $(this).closest(".details-view-line").prev(".item-row").removeClass("uk-hidden");
                                    });

                                    $(".stock-adjusted-row").each(function () {
                                        $(this).closest(".details-view-line").removeClass("uk-hidden");
                                    });
                                    $(".return-adjusted-row").each(function () {
                                        $(this).closest(".details-view-line").prev(".item-row").removeClass("uk-hidden");
                                    });
                                    $(".receive-save-button").addClass("uk-hidden");


                                }
                                else if(type === 'receive'){
                                    form_common_show();
                                    disabled_save_button();
                                    $(".receive-adjust-view").removeClass("uk-hidden");
                                    $(".receive-row").each(function () {
                                        $(this).closest(".details-view-line").removeClass("uk-hidden");
                                        $(this).closest(".details-view-line").prev(".item-row").removeClass("uk-hidden");
                                    });

                                    $(".stock-adjusted-row").each(function () {
                                        $(this).closest(".details-view-line").removeClass("uk-hidden");
                                    });
                                    $(".receive-adjusted-row").each(function () {
                                        $(this).closest(".details-view-line").prev(".item-row").removeClass("uk-hidden");
                                    });
                                    $(".return-save-button").addClass("uk-hidden");


                                }

                                else if(type === 'details'){
                                    common_show();
                                }
                                if (type === "summary" || type === "details"){
                                    $(".item-row").removeClass("uk-hidden");
                                    $(".details-view-content,.service-content").removeClass("uk-hidden");
                                }

                                if (type === "review"){
                                    let rating = Models.rating_plugin();
                                    form_common_show();
                                    disabled_save_button();
                                    $(".item-row,.details-view-line,.review-action-view,.review-form").removeClass("uk-hidden");

                                    $(".rating").each(function () {

                                        rating.init({
                                            element:this,
                                            starHeight: 13,
                                            onClick:function (score) {
                                                $(this).next("[name='rating[]']").val(score);
                                            }
                                        },function () {
                                            altair_uikit.reinitialize_grid_margin();
                                        });
                                    });

                                }


                                save_button_visibility(type);



                            });



                            $('#select_all').on('ifChecked', function(event){
                                all_deselect();
                                let active_tab = $(".report-view-type button.uk-active").attr("data-type");
                                if (active_tab === "stock"){
                                    $(".for-stock").each(function () {
                                        $(this).find("[type='checkbox']").iCheck('check');
                                    });
                                }
                                else if (active_tab === "recognition"){
                                    $(".for-recognition").each(function () {
                                        $(this).find("[type='checkbox']").iCheck('check');
                                    });
                                }
                                else if (active_tab === "return"){

                                    $(".return-row").each(function () {
                                        $(this).closest(".details-view-line").find(".return-checkbox[type='checkbox']").iCheck('check');
                                    });
                                }
                                else if (active_tab === "receive"){

                                    $(".receive-row").each(function () {
                                        $(this).closest(".details-view-line").find(".receive-checkbox[type='checkbox']").iCheck('check');
                                    });
                                }

                                else if (active_tab === "review"){

                                    $(".review-action-view").each(function () {
                                        $(this).find(".review-checkbox[type='checkbox']").iCheck('check');
                                    });
                                }


                            });

                            $('#select_all').on('ifUnchecked', function(event){
                                all_deselect();
                            });

                            function save_button_visibility(active_tab){
                                $(".stock-save-button,.return-save-button,.receive-save-button,.review-save-button").addClass("disabled");

                                if (active_tab === "stock"){
                                    let total_checked = 0;
                                    $(".for-stock").each(function () {
                                        let status = $(this).find("[type='checkbox']").prop("checked");
                                        if (status){
                                            total_checked++;
                                        }
                                    });
                                    if (total_checked){
                                        $(".stock-save-button").removeClass("disabled");
                                    }

                                }
                                else if (active_tab === "recognition"){
                                    let total_checked = 0;
                                    $(".for-recognition").each(function () {
                                        let status = $(this).find("[type='checkbox']").prop("checked");
                                        if (status){
                                            total_checked++;
                                        }
                                    });
                                    if (total_checked){
                                        $(".stock-save-button").removeClass("disabled");
                                    }
                                }
                                else if (active_tab === "return"){
                                    let total_checked = 0;
                                    $(".return-adjust-view").each(function () {
                                        let status = $(this).find("[type='checkbox']").prop("checked");
                                        if (status){
                                            total_checked++;
                                        }
                                    });
                                    if (total_checked){
                                        $(".return-save-button").removeClass("disabled");
                                    }
                                }
                                else if (active_tab === "receive"){
                                    let total_checked = 0;
                                    $(".receive-adjust-view").each(function () {
                                        let status = $(this).find("[type='checkbox']").prop("checked");
                                        if (status){
                                            total_checked++;
                                        }
                                    });
                                    if (total_checked){
                                        $(".receive-save-button").removeClass("disabled");
                                    }
                                }

                                else if (active_tab === "review"){
                                    let total_checked = 0;
                                    $(".review-action-view").each(function () {
                                        let status = $(this).find("[type='checkbox']").prop("checked");
                                        if (status){
                                            total_checked++;
                                        }
                                    });
                                    if (total_checked){

                                        $(".review-save-button").removeClass("disabled");
                                    }
                                }
                            }
                            /// save button show/hide by checkbox available
                            $(".save-all-form input[type='checkbox'],.return-adjust-view input[type='checkbox'],.review-action-view input[type='checkbox']").on('ifChanged', function(event){
                                let active_tab = $(".report-view-type button.uk-active").attr("data-type");
                                save_button_visibility(active_tab);
                            });


                            function stock_form_fix(){
                                $(".line-form").each(function () {
                                    let form = $(this);
                                    // let form = $(this).closest(".details-view-line").find(".line-form");
                                    if (form.find(".stock-out-row .quantity-field").length){
                                        let quantity_selectize = form.find(".stock-out-row .quantity-field").get(0).selectize;
                                        let center_selectize = form.find(".stock-out-row .center-selectize").get(0).selectize;
                                        let centers = Models.get_list_from_selectize(center_selectize);
                                        let quantities = Models.get_list_from_selectize(quantity_selectize);
                                        let selected_centers = Models.get_selected_items_from_selectize(center_selectize);
                                        let selected_quantities = Models.get_selected_items_from_selectize(quantity_selectize);
                                        let selected_quantities_data = [];
                                        for(let quantity of selected_quantities){
                                            let filter = Models.filter_in_array(quantities,{value:quantity});
                                            selected_quantities_data.push(filter);
                                        }
                                        for (let center_id of selected_centers){
                                            let filter = Models.filter_in_array(selected_quantities_data,{center:center_id});
                                            if (!filter){
                                                center_selectize.removeItem(center_id,"silent");
                                            }
                                        }
                                    }

                                });

                            }

                            function customization(item_id=null){
                                stock_form_fix();
                                let document_info = $document_preview.data();
                                let document_id = document_info.document_id;

                                let other = {
                                    form_name:'.save-all-form',
                                    data:{
                                        document_id:document_id,
                                    }
                                };

                                if ($("[name='issue_date']:visible").length){
                                    let issue_date = $("[name='issue_date']").val();
                                    other.data.issue_date = issue_date;
                                }

                                if ($("[name='expire_date_validation']").prop("checked")){
                                    other.data.expire_date_validation = 1;
                                }
                                if ($("[name='stock_alert_validation']").prop("checked")){
                                    other.data.stock_alert_validation = 1;
                                }



                                if (item_id){
                                    other.data.target_item = item_id;
                                }
                                let target_elem = $(this).closest(".transparent-button");
                                if (item_id){
                                    let view_line = $(".line-form[data-item-id='"+item_id+"']").closest(".details-view-line");
                                    target_elem = view_line.find(".transparent-button");
                                }

                                Models.small_loading(target_elem);
                                let function_name = "invoice_customization";
                                if ($scope.doc_type === 'bill' && $(".report-view-type .uk-active").attr("data-type") == 'return'){
                                    function_name = "bill_customization";
                                }
                                else if ($scope.doc_type === 'bill' && $(".report-view-type .uk-active").attr("data-type") == 'receive'){
                                    function_name = "bill_stock_receive";
                                }

                                Models.request_sender($http,"post",function_name,function (response) {
                                    // console.log(response);
                                    if (response.status){
                                        let document_id = document_info.document_id;
                                        Models.small_loading(target_elem, 0, '<i class="material-icons md-icon line-form-save-button">save</i>');
                                        altair_documents.open_document($http,$scope,document_info.document_id);

                                        if (response.delivery_status !== undefined) {
                                            let status_name = Models.get_delivery_status($scope.root,response.delivery_status);
                                            if (function_name === 'bill_stock_receive') {
                                                status_name = Models.get_delivery_receive_status($scope.root,response.delivery_status);
                                            }
                                            let color_class = Models.delivery_status_class(response.delivery_status);
                                            let status_element = $("[data-document-id="+document_id+"]").find(".delivery-status");
                                            Models.remove_badge_class(status_element);
                                            status_element.addClass(color_class).text(status_name);
                                        }


                                        /// update stock by last stock updates from response data
                                        Models.update_stocks($scope.root,response.stock_updates);


                                    }
                                    else{
                                        Models.small_loading(target_elem, 0, "Failed "+'<i class="material-icons md-icon line-form-save-button">save</i>');
                                    }
                                },[],other)

                            }

                            $("#page_content").on("click",".line-form-save-button",function (e) {
                                e.preventDefault();
                                e.stopImmediatePropagation();
                                let form = $(this).closest(".details-view-line").find(".line-form");
                                let item_id = form.attr("data-item-id");
                                customization(item_id);
                            });
                            $("#page_content").on("click",".save-all-button",function (e) {
                                e.preventDefault();
                                e.stopImmediatePropagation();
                                customization();
                            });

                            $("#page_content").on("click",".save-all-review-button",function (e) {
                                e.preventDefault();
                                e.stopImmediatePropagation();
                                let other = {
                                    form_name:'.save-all-form',
                                    data:{
                                        document_id:$document_preview.data().document_id,
                                    }
                                };

                                Models.request_sender($http,"post",'save_item_review',function (response) {
                                    // console.log(response);
                                    if (response.status){
                                        Models.notify("Thank's for review");
                                        altair_documents.open_document($http,$scope,$document_preview.data().document_id);
                                    }

                                },[],other)
                            });


                            $("#page_content").on("click",".clear-button",function (e) {
                                e.preventDefault();
                                e.stopImmediatePropagation();
                                $(".line-form").each(function () {
                                    let form = $(this);
                                    if (form.find(".stock-out-row .center-selectize").length){
                                        let center_selectize = form.find(".stock-out-row .center-selectize").get(0).selectize;
                                        center_selectize.clear();
                                    }

                                    form.find(".md-input").val("");
                                    Models.init_requirement();
                                });
                            });

                            $(".service-report-view-type button").click(function (e) {
                                let type = $(this).attr("data-type");
                                if (type === "summary"){
                                    $(".service-details-view-line").addClass("uk-hidden");
                                }
                                else{
                                    $(".service-details-view-line").removeClass("uk-hidden");
                                }
                            });
                            Models.controller_finder($http,$rootScope,{
                                element:".processor-selectize",
                                controller_type:'admin',
                                tag:$scope.root.basic_info.profile_tag_types.processor,
                            });

                            $(".line-form").each(function () {
                                let line = $(this);
                                Models.custom_selectize(line.find(".status-selectize"),{
                                    onInitialize:function () {
                                        let instance = this;
                                        let service_info = Models.filter_in_array($document_preview.data().services || [],{
                                            service_id:line.attr("data-service-id")
                                        });

                                        (service_info.process_status || []).forEach(function (item) {
                                            instance.addOption({
                                                label:item.process_status,
                                                value:item.status_id
                                            });

                                            instance.setValue($(instance.$input).attr("data-default-value"));
                                        })


                                    }
                                });
                            });

                            $("#page_content").on("click",".process-status-update",function (e) {
                                e.preventDefault();
                                e.stopImmediatePropagation();
                                let form = $(this).closest(".line-form");
                                let other = {
                                    data:{
                                        sale_service_id:form.attr("data-sale-service-id"),
                                        document_id:$document_preview.data().document_id,
                                        user_id:Models.get_selectize_instance(form.find(".processor-selectize")).getValue(),
                                        status_id:Models.get_selectize_instance(form.find(".status-selectize")).getValue(),
                                    }
                                };
                                Models.request_sender($http,"post","add_sale_process_status",function (response) {
                                    if (response.status){
                                        altair_documents.open_document($http,$scope,$document_preview.data().document_id);
                                    }
                                },[],other);
                            });






                            Models.init_requirement();



                        })

                    }


                }
                else if ($scope.doc_type === 'requisition' ){
                    $(window).resize(function () {
                        info_helper_width();
                    });
                    $(".report-view-type button").click(function (e) {
                        let type = $(this).attr("data-type");
                        if (type === "summary"){
                            $(".details-view-line,.stock-adjustment-helper-style,.all-save-buttons,.details-view").addClass("uk-hidden");
                        }
                        else{
                            $(".details-view-line,.stock-adjustment-helper-style,.all-save-buttons,.details-view").removeClass("uk-hidden");
                        }
                    });

                    Models.init_requirement();

                    altair_documents.item_selectize_requirement('branch_item',false,$http,$scope,false);

                    $("#page_content").on("click",".recognition-cancel-button,.recognition-submit-button",function (e) {
                        e.stopImmediatePropagation();
                        let document_info = $document_preview.data();
                        let status = 0;
                        if ($(this).hasClass("recognition-submit-button")){
                            status = 1;
                        }
                        let other = {
                            form_name:".recognition-form",
                            data:{
                                status:status,
                                document_type:$scope.doc_type,
                                type_option:$scope.document_sub_type,
                                document_id:document_info.document_id
                            }

                        };


                        Models.request_sender($http,"update","change_stock_recognition_status",function (response) {
                            // console.log(response);
                            if (response.status){
                                let document_id = document_info.document_id;
                                altair_documents.open_document($http,$scope,document_id);
                                if (response.requisition_status !== undefined){
                                    let requisition_status = data.requisition_status;
                                    let color_class = Models.requisition_status_class(requisition_status);
                                    let status_name = Models.get_requisition_status($scope.root,requisition_status);
                                    let status_element = $("[data-document-id="+document_id+"]").find(".requisition-status");
                                    Models.remove_badge_class(status_element);
                                    status_element.addClass(color_class).text(status_name);


                                }
                                /// update stock by last stock updates from response data
                                Models.update_stocks($scope.root,response.stock_updates);

                            }
                        },[],other);
                    })

                }
                else if ($scope.document_sub_type === 'receive' ){
                    $(window).resize(function () {
                        info_helper_width();
                    });
                    $(".report-view-type button").click(function (e) {
                        let type = $(this).attr("data-type");
                        if (type === "summary"){
                            $(".details-view-line,.stock-adjustment-helper-style,.all-save-buttons,.details-view").addClass("uk-hidden");
                        }
                        else{
                            $(".details-view-line,.stock-adjustment-helper-style,.all-save-buttons,.details-view").removeClass("uk-hidden");
                        }
                    });

                    if (Models.software_setting_by_key("item_warranty",$scope.root)){
                        Models.tags_maker(".labels",{
                            plugins: {
                                'remove_button': {
                                    label: ''
                                }
                            },
                            placeholder:"Serials",

                        });
                    }


                    Models.init_requirement();

                    $("#page_content").on("click",".save-all-button,.cancel-button",function (e) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        let document_info = $document_preview.data();
                        let status = 0;
                        if ($(this).hasClass("save-all-button")){
                            status = 1;
                        }
                        let other = {
                            form_name:".save-all-form",
                            data:{
                                status:status,
                                document_type:$scope.doc_type,
                                type_option:$scope.document_sub_type,
                                document_id:document_info.document_id
                            }

                        };


                        Models.request_sender($http,"update","transfer_confirmation",function (response) {
                            // console.log(response);
                            if (response.status){
                                let document_id = document_info.document_id;
                                altair_documents.open_document($http,$scope,document_id);
                                if (response.receive_status !== undefined){
                                    let color_class = Models.receive_status_class(response.receive_status);
                                    let status_name = Models.get_receive_status($scope.root,response.receive_status);
                                    let status_element = $("[data-document-id="+document_id+"]").find(".receive-status");
                                    Models.remove_badge_class(status_element);
                                    status_element.addClass(color_class).text(status_name);


                                }
                                /// update stock by last stock updates from response data
                                Models.update_stocks($scope.root,response.stock_updates);

                            }
                        },[],other);
                    })

                }
                else if ($scope.document_sub_type === 'stock-requisition' ){
                    $(window).resize(function () {
                        info_helper_width();
                    });
                    $(".report-view-type button").click(function (e) {
                        let type = $(this).attr("data-type");
                        if (type === "summary"){
                            $(".details-view-line,.stock-adjustment-helper-style,.all-save-buttons,.details-view").addClass("uk-hidden");
                        }
                        else{
                            $(".details-view-line,.stock-adjustment-helper-style,.all-save-buttons,.details-view").removeClass("uk-hidden");
                        }
                    });

                    function all_deselect(){
                        $(".details-view-line [type='checkbox']").iCheck('uncheck');
                    }

                    $('#select_all').on('ifChecked', function(event){
                        all_deselect();

                        $(".stock-adjust-view").each(function () {
                            $(this).find("[type='checkbox']").iCheck('check');
                        });



                    });

                    $('#select_all').on('ifUnchecked', function(event){
                        all_deselect();
                    });

                    if (Models.software_setting_by_key("item_warranty",$scope.root)){
                        Models.tags_maker(".labels",{
                            plugins: {
                                'remove_button': {
                                    label: ''
                                }
                            },
                            placeholder:"Serials",

                        });
                    }


                    Models.init_requirement();

                    $("#page_content").on("click",".save-all-button,.cancel-button",function (e) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        let document_info = $document_preview.data();
                        if ($(this).hasClass("delivery")){
                            let status = 0;
                            if ($(this).hasClass("save-all-button")){
                                status = 1;

                                let other = {
                                    form_name:".save-all-form",
                                    data:{
                                        status:status,
                                        document_type:$scope.doc_type,
                                        type_option:$scope.document_sub_type,
                                        document_id:document_info.document_id
                                    }

                                };


                                Models.request_sender($http,"update","stock_requisition_delivery",function (response) {
                                    // console.log(response);
                                    if (response.status){
                                        let document_id = document_info.document_id;
                                        altair_documents.open_document($http,$scope,document_id);
                                        if (response.delivery_status !== undefined){
                                            let color_class = Models.delivery_status_class(response.delivery_status);
                                            let status_name = Models.get_delivery_status($scope.root,response.delivery_status);
                                            let status_element = $("[data-document-id="+document_id+"]").find(".delivery-status");
                                            Models.remove_badge_class(status_element);
                                            status_element.addClass(color_class).text(status_name);


                                        }
                                        /// update stock by last stock updates from response data
                                        // Models.update_stocks($scope.root,response.stock_updates);

                                    }
                                },[],other);

                            }



                        }
                        else{
                            let status = 0;
                            if ($(this).hasClass("save-all-button")){
                                status = 1;
                            }

                            let other = {
                                form_name:".save-all-form",
                                data:{
                                    status:status,
                                    document_type:$scope.doc_type,
                                    type_option:$scope.document_sub_type,
                                    document_id:document_info.document_id
                                }

                            };


                            Models.request_sender($http,"update","stock_requisition_confirmation",function (response) {
                                // console.log(response);
                                if (response.status){
                                    let document_id = document_info.document_id;
                                    altair_documents.open_document($http,$scope,document_id);
                                    if (response.receive_status !== undefined){
                                        let color_class = Models.receive_status_class(response.receive_status);
                                        let status_name = Models.get_receive_status($scope.root,response.receive_status);
                                        let status_element = $("[data-document-id="+document_id+"]").find(".receive-status");
                                        Models.remove_badge_class(status_element);
                                        status_element.addClass(color_class).text(status_name);


                                    }
                                    /// update stock by last stock updates from response data
                                    // Models.update_stocks($scope.root,response.stock_updates);

                                }
                            },[],other);

                        }

                    })

                }



                /// payments record view
                let payment_records = data.payments || [];
                if (payment_records.length){
                    $(".invoice-changed-info-helper").removeClass("uk-hidden");
                    let payment_record_template = $("#payments-records").html() || '';
                    let payment_record_button_template = $("#payment-record-button").html() || '';
                    let change_view_button_group = $(".changed-view-type");
                    let change_view_content = $(".change-view-content");

                    change_view_button_group.append(Models.compiler(payment_record_button_template,{}));

                    change_view_content.append(Models.compiler(payment_record_template,payment_records));


                }
                
                /// activities record view
                let activities_records = data.activities || [];
                if (activities_records.length){
                    $(".activities").removeClass("uk-hidden");
                    let activities_record_template = $("#activities_template").html() || '';
                    $(".activities").append(Models.compiler(activities_record_template,activities_records));

                }
                
                

                $(".changed-view-type button").click(function (e) {
                    function all_close() {
                        $(".delivered-items-table,.returned-items-table,.change-in-items-table,.change-out-items-table,.undelivered-items-table,.undelivered-cancel-items-table,.payment-table,.sale-service-process-status-table").addClass("uk-hidden");
                    }
                    let type = $(this).attr("data-type");
                    if (type === 'delivered' || type === 'stock_received'){
                        all_close();
                        $(".delivered-items-table").removeClass("uk-hidden");
                    }
                    else if (type === 'returned'){
                        all_close();
                        $(".returned-items-table").removeClass("uk-hidden");
                    }
                    else if (type === 'change_in'){
                        all_close();
                        $(".change-in-items-table").removeClass("uk-hidden");
                    }
                    else if (type === 'change_out'){
                        all_close();
                        $(".change-out-items-table").removeClass("uk-hidden");
                    }

                    else if (type === 'undelivered'){
                        all_close();
                        $(".undelivered-items-table").removeClass("uk-hidden");
                    }
                    else if (type === 'undelivered_cancel'){
                        all_close();
                        $(".undelivered-cancel-items-table").removeClass("uk-hidden");
                    }
                    else if (type === 'payments'){
                        all_close();
                        $(".payment-table").removeClass("uk-hidden");
                    }
                    else if (type === 'process_status'){
                        all_close();
                        $(".sale-service-process-status-table").removeClass("uk-hidden");
                    }




                });

                info_helper_width(".invoice-changed-info-helper");
                $(".changed-view-type button:nth-of-type(1)").click();

                if ($(".link-copy").length){
                    let clipboard = new ClipboardJS('.link-copy');
                    clipboard.on('success', function(e) {
                        $(e.trigger).attr("title","Link copied");
                        UIkit.tooltip(e.trigger).show();
                        setTimeout(function () {
                            $(e.trigger).attr("title","Copy to clipboard");
                            UIkit.tooltip(e.trigger).hide();
                        },1000)

                    });
                }


            },extra_data);

        };

        $(document_list_class)
            .on('click','a:not(.document-edit)', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                // toggle card and show invoice
                altair_md.card_show_hide($document_card,undefined,show_document,$(this));
                // set active class
                $(this).closest('li').siblings('li').removeClass('md-list-item-active').end().addClass('md-list-item-active');
            });



        if($(document_list_class).find('a').length) {
            // open first invoice
            if (document_id){
                let doc_item_elem = $(document_list_class).find("a[data-document-id='"+document_id+"']").eq(0);
                if (doc_item_elem.length){
                    doc_item_elem.click();
                }
                else{
                    altair_documents.open_empty_document($http,$scope,"Not found. Your requested document!");
                }

            }
            else{
                $(document_list_class).find('a').eq(0).click();
            }

        }
        else {
            if ($scope.requisition_mode){
                $invoice_add_btn.click();
            }
            else{
                altair_documents.open_empty_document($http,$scope);
            }



        }

    },
    lc_view: function($http,$scope,document_id) {
        $rootScope = $scope.root;

        // show invoice form on animation complete
        let show_document = function(call_back=function () {}) {

            Models.get_document($http,$scope,document_id,function (data) {
                let $invoice_template = $('#document_template');
                let template_ht = $invoice_template.html();

                template_ht = Handlebars.compile(template_ht)(data);
                $document_preview.html(template_ht);
                $document_form.html('');
                $document_edit_form.html('');


                setTimeout(function() {
                    // reinitialize uikit margin
                    altair_uikit.reinitialize_grid_margin();
                },560); //2 x animation duration

            },{lc:true});

        };

        altair_md.card_show_hide($document_card,undefined,show_document,$(this));

    },
    prepare_required_branch_items: function($http,$rootScope,branch_item_ids,call_back){

        if ($rootScope['branch_item'] === undefined){
            $rootScope['branch_item'] = {
                items:[],
                skip:[]
            };
        }

        let new_ids = [];
        let items  = $rootScope['branch_item'].items;
        for (let branch_item_id of branch_item_ids){
            let filter_exist = Models.filter_in_array(items,{branch_item_id:branch_item_id});
            if (!filter_exist){
                new_ids.push(branch_item_id);
            }
        }

        if (new_ids.length){
            let skip = 0;
            let keyword = '';
            let key_data = $rootScope['branch_item'];
            let skip_data = key_data.skip;
            let keyword_index = Models.index_number(key_data.skip,"keyword",keyword);
            if (keyword_index !== -1){
                skip = skip_data[keyword_index].amount;
            }

            let other = {
                data:{}
            };
            other.data.branch_item_ids = new_ids;

            Models.request_sender($http,"get","estimate_branch_items",function (response) {
                if (response.data !== undefined){
                    let key_data = $rootScope['branch_item'];
                    key_data.items = key_data.items.concat(response.data);
                    call_back();
                }

            },["'"+keyword+"'",skip],other);
        }
        else{
            call_back();
        }
    },
    open_empty_document: function($http,$scope,message=null) {
        $rootScope = $scope.root;
        let show_document = function(element) {
            let $this = element;
            let invoice_id =$this.attr('data-document-id');
            let $invoice_template = $('#empty_document');
            let template_ht = $invoice_template.html();
            if (!message){
                message = "Empty";
            }

            template_ht = Handlebars.compile(template_ht)({message:message});
            $document_preview.html("");
            $document_edit_form.html("");
            $document_form.html(template_ht);

            $window.resize();

            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            },290);
        };

        // toggle card and show invoice
        altair_md.card_show_hide($document_card,undefined,show_document,$(this));
        // set active class
        $(this).closest('li').siblings('li').removeClass('md-list-item-active').end().addClass('md-list-item-active');


    },

    print_document: function($scope) {


        $body.on('click','#document_print',function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            if ($scope.document_sub_type === 'delivery_challan'){
                // hide sidebar
                altair_main_sidebar.hide_sidebar();
                // wait for dialog to fully hide
                setTimeout(function () {
                    window.print();
                }, 300);
            }
            else{
                Models.confirm(function () {
                    // hide sidebar
                    altair_main_sidebar.hide_sidebar();
                    // wait for dialog to fully hide
                    setTimeout(function () {
                        window.print();
                    }, 300)
                },"Do you want to print this?")
            }

        })
    },
    copy_list_sidebar: function($scope,call_back=function () {}) {
        let $sidebar_secondary = $('#sidebar_secondary'),
        $sidebar_secondary_toggle = $('#sidebar_secondary_toggle');
        // hide secondary sidebar toggle btn for large screens
        $sidebar_secondary_toggle.addClass('uk-hidden-large');

        let documents_list_sidebar = $documents_list_main.clone();

        documents_list_sidebar.attr('id','documents_list_sidebar');

        $sidebar_secondary
            .find('.sidebar_secondary_wrapper').html(documents_list_sidebar)
            .end();
        let secondary_selectize = $sidebar_secondary.find("select.document-sub-types");
        secondary_selectize.removeClass("selectized");
        let default_option = secondary_selectize.val();
        secondary_selectize.next(".selectize-control").remove();
        $scope.document_type_selector($scope.document_sub_type);
        // $scope.$apply(function () {
        //     $scope.document_type_selector();
        // });
        altair_secondary_sidebar.init();
        $sidebar_secondary_toggle.attr("sidebar-active",true);
        call_back();

    },
};