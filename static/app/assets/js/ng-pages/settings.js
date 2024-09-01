// software settings
app.register.controller("settings",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.is_main_domain = false;
    $scope.is_sub_domain = false;
    Models.script_load("static/app/assets/js/pages/page_contact_list.js",function () {
        Models.clip_board_resource(function () {
            Models.dropify_resource(function () {
                $scope.$applyAsync(function () {
                    Models.get_basic_info($http,$rootScope,function (basic_info) {
                        $scope.is_main_domain = Models.is_main_domain($rootScope);
                        if (!$scope.is_main_domain){
                            $scope.is_sub_domain = true;
                        }

                        let SalesContractNoteEditor,MasterPiNoteEditor = null;
                        Models.request_sender($http,"get","software_info",function (data) {
                            // delete data.item_additional_fields.inventory_type;
                            $scope.software = data;
                            $timeout(function () {

                                Models.init_requirement();
                                Models.ck_editor_init().init({
                                    element:"sales_contract_note",
                                    onInit:function (instance) {
                                        SalesContractNoteEditor = instance;
                                    },
                                });
                                Models.ck_editor_init().init({
                                    element:"master_pi_note",
                                    onInit:function (instance) {
                                        MasterPiNoteEditor = instance;
                                    },
                                });




                                Models.dropify({},".dropify-logo");
                                Models.dropify({},".dropify-payment-transaction-logo");
                                Models.dropify({},".dropify-favicon");
                                altair_forms.dynamic_fields_2(function () {
                                    overlay.rearrange();
                                },function () {
                                    overlay.rearrange();
                                });
                                // if ($scope.is_main_domain){
                                if (Models.logged_user_type($rootScope) === 'system_designer'){
                                    // accounts_maps
                                    Models.request_sender($http,"get","get_all_business_types",function (accounts_maps) {
                                        Models.custom_selectize(".business_type_id_selectize",{
                                            onInitialize:function () {
                                                let instance = this;
                                                if(accounts_maps.data !== undefined){
                                                    for (let item of accounts_maps.data){
                                                        item.label = item.name;
                                                        item.value = item.id;
                                                        instance.addOption(item);
                                                    }
                                                    instance.setValue(data.business_type_id);

                                                }

                                            },
                                        });

                                        Models.custom_selectize(".stock_business_type_id_selectize",{
                                            onInitialize:function () {
                                                let instance = this;
                                                if(accounts_maps.data !== undefined){
                                                    for (let item of accounts_maps.data){
                                                        item.label = item.name;
                                                        item.value = item.id;
                                                        instance.addOption(item);
                                                    }
                                                    instance.setValue(data.stock_business_type_id);

                                                }
                                                $(window).resize();
                                            },
                                        });
                                    });

                                    Models.fancy_tree_resource(function () {
                                        Models.request_sender($http,"get","enrol_system_accessible_menu_requirement_basic_info",function (data) {
                                            // console.log(data);
                                            if (data.status){
                                                $scope.estimate_access_menus = Models.tree_maker(data.data.estimate_access_menus);

                                                $timeout(function () {
                                                    altair_tree.tree_a(".tree-checkbox",{
                                                        expand:function () {
                                                            overlay.rearrange();
                                                        },
                                                        collapse:function () {
                                                            overlay.rearrange();
                                                        },

                                                    });

                                                    // initial checked items for access menus

                                                    let tree = $(".tree-checkbox").fancytree("getTree");
                                                    for (let x of data.data.access_menus) {
                                                        let node = tree.getNodeByKey(x.value);
                                                        if (node && !node.children){
                                                            node.setSelected(true);
                                                        }

                                                    }

                                                });
                                            }

                                        },[]);
                                    });





                                }

                                // service default status selector
                                let options = {
                                    type:"service_process_status",
                                    class_name:".service-default-status-tag-chooser",
                                    default_value:data.service.default_process_status,
                                    multiple:true

                                };
                                Models.tag_chooser($http,$scope,function (element) {

                                },options);

                                options = {
                                    type:"designation",
                                    class_name:".designation-chooser",
                                };
                                Models.tag_chooser($http,$scope,function (element) {
                                    let selectize = Models.get_selectize_instance(element.$input);
                                    selectize.setValue($(element.$input).attr("data-default-value"));
                                },options);

                                let clipboard = new ClipboardJS('.link-copy');
                                clipboard.on('success', function(e) {
                                    $(e.trigger).attr("title","Link copied");
                                    UIkit.tooltip(e.trigger).show();
                                    setTimeout(function () {
                                        $(e.trigger).attr("title","Copy to clipboard");
                                        UIkit.tooltip(e.trigger).hide();
                                    },1000)

                                });

                                altair_contact_list.init();
                                let overlay = altair_md.card_overlay({
                                    cards:$("#contact_list .md-card")
                                });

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
                            let common_types = ["title","shipping_address_placeholder","currency","time_zone","time_format","email","phone","company_name","company_db_prefix","sms_expiration_minute"];
                            let common_index = common_types.indexOf(form_type);
                            if(common_index === -1){
                                let image_file_available = this_form.find("[name='image']").length;
                                let checkbox_available = this_form.find("[type='checkbox']").length;
                                if (form_type === 'pos_print_view'){
                                    other.form_name = this_form;
                                    let logo_switch = 0;
                                    let active = $("#pos_print_logo").prop("checked");
                                    if (active){
                                        logo_switch = 1;
                                    }

                                    let notes = [];
                                    this_form.find("[name='notes[]']").each(function () {
                                        notes.push($(this).val());
                                    });

                                    let obj = {
                                        logo_switch:logo_switch,
                                        image:'',
                                        notes
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                        before_file:$scope.software[form_type].image
                                    };

                                    other.data = data;
                                }

                                else if (form_type === 'monitoring_positions'){
                                    other.form_name = this_form;
                                    let positions = [];
                                    this_form.find("[name='positions[]']").each(function () {
                                        positions.push({
                                            position:$(this).val(),
                                            name:$(this).closest(".uk-grid").find("[name='names[]']").val(),
                                        });
                                    });

                                    let value = JSON.stringify(positions);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                        before_file:$scope.software[form_type].image
                                    };

                                    other.data = data;
                                }

                                else if (form_type === 'pos'){
                                    other.form_name = this_form;
                                    let pos_switch = 0;
                                    let active = $("#pos").prop("checked");
                                    if (active){
                                        pos_switch = 1;
                                    }

                                    let data = {
                                        type: "software_"+form_type,
                                        value: pos_switch,
                                    };
                                    other.data = data;
                                }
                                else if (form_type === 'engagement'){
                                    other.form_name = this_form;
                                    let engagement_switch = 0;
                                    let active = $("#engagement").prop("checked");
                                    if (active){
                                        engagement_switch = 1;
                                    }

                                    let data = {
                                        type: "software_"+form_type,
                                        value: engagement_switch,
                                    };
                                    other.data = data;
                                }


                                else if (form_type === 'business_type_id'){
                                    other.form_name = this_form;
                                    let accounts_maps_selectize = $(".business_type_id_selectize").get(0).selectize;
                                    let selected_option = accounts_maps_selectize.getValue();

                                    let data = {
                                        type: "software_"+form_type,
                                        value: selected_option
                                    };
                                    other.data = data;
                                }
                                else if (form_type === 'stock_business_type_id'){
                                    other.form_name = this_form;
                                    let accounts_maps_selectize = $(".stock_business_type_id_selectize").get(0).selectize;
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
                                else if (form_type === 'service'){
                                    other.form_name = this_form;
                                    let active = 0;
                                    let item = 0;
                                    let process = 0;
                                    let default_process_status = [];
                                    let status = this_form.find("[name='active']").prop("checked");
                                    if (status){
                                        active = 1;
                                    }
                                    item = this_form.find("[name='item']").prop("checked");
                                    if (item){
                                        item = 1;
                                    }
                                    

                                    status = this_form.find("[name='process']").prop("checked");
                                    if (status){
                                        process = 1;
                                    }

                                    let default_status_selectize = Models.get_selectize_instance(this_form.find("[name='service_process_status']"));
                                    if (default_status_selectize){
                                        default_process_status = default_status_selectize.getValue();
                                    }
                                    let obj = {
                                        default_process_status,
                                        active,
                                        process,
                                        item
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }
                                else if (form_type === 'store_locator'){
                                    other.form_name = this_form;
                                    let active = 0;
                                    let default_process_status = [];
                                    let status = this_form.find("[name='active']").prop("checked");
                                    if (status){
                                        active = 1;
                                    }

                                    let obj = {
                                        scan_range:this_form.find("[name='scan_range']").val() || 1,
                                        active:active
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }
                                else if (form_type === 'stock_requisition_authorizers'){
                                    other.form_name = this_form;
                                    let active = 0;
                                    let default_process_status = [];
                                    let status = this_form.find("[name='active']").prop("checked");
                                    if (status){
                                        active = 1;
                                    }

                                    let obj = {
                                        authorizer_1:this_form.find("[name='authorizer_1']").val() || 0,
                                        authorizer_2:this_form.find("[name='authorizer_2']").val() || 0,
                                        authorizer_3:this_form.find("[name='authorizer_3']").val() || 0,
                                        active:active
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }

                                else if (form_type === 'footer_mark'){
                                    other.form_name = this_form;
                                    let active = 0;
                                    let default_process_status = [];
                                    let status = this_form.find("[name='active']").prop("checked");
                                    if (status){
                                        active = 1;
                                    }

                                    let obj = {
                                        mark:this_form.find("[name='mark']").val(),
                                        link:this_form.find("[name='link']").val(),
                                        active:active
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }
                                else if (form_type === 'document_terms_and_condition'){

                                    let obj = {
                                        sales_contract:SalesContractNoteEditor.getData(),
                                        master_pi:MasterPiNoteEditor.getData(),
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }

                                else if (form_type === 'payroll_extra_benefit'){
                                    other.form_name = this_form;
                                    let obj = {
                                        hour:this_form.find("[name='hour']").val(),
                                        amount:this_form.find("[name='amount']").val(),
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }

                                else if (form_type === 'recaptcha'){
                                    other.form_name = this_form;
                                    let active = 0;
                                    let default_process_status = [];
                                    let recaptcha_active_ecommerce_login = this_form.find("[name='recaptcha_active_ecommerce_login']").prop("checked");
                                    if (recaptcha_active_ecommerce_login){
                                        recaptcha_active_ecommerce_login = 1;
                                    }
                                    let recaptcha_active_order= this_form.find("[name='recaptcha_active_order']").prop("checked");
                                    if (recaptcha_active_order){
                                        recaptcha_active_order= 1;
                                    }

                                    let obj = {
                                        ecommerce_login:recaptcha_active_ecommerce_login,
                                        order:recaptcha_active_order
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }

                                else if (form_type === 'dbid'){
                                    other.form_name = this_form;
                                    let active = 0;
                                    let default_process_status = [];
                                    let status = this_form.find("[name='active']").prop("checked");
                                    if (status){
                                        active = 1;
                                    }

                                    let obj = {
                                        id:this_form.find("[name='id']").val(),
                                        active:active
                                    };

                                    let value = JSON.stringify(obj);
                                    let data = {
                                        type: "software_"+form_type,
                                        value: value,
                                    };
                                    other.data = data;
                                }
                                
                                else if (form_type === 'auto_stock_import'){
                                    other.form_name = this_form;
                                    let active = 0;
                                    let default_process_status = [];
                                    let status = this_form.find("[name='active']").prop("checked");
                                    if (status){
                                        active = 1;
                                    }

                                    let obj = {
                                        stock_amount:this_form.find("[name='stock_amount']").val(),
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

                                else if (form_type === 'invoice_optional_inputs'){
                                    other.form_name = this_form;
                                    let vat = 0;
                                    let add_item = 0;
                                    let last_purchase_cost = 0;
                                    let item_name_mask = 0;
                                    let vat_type = 'item';
                                    let ecommerce_courier = 0;
                                    let different_shipping_address = 0;
                                    let po_number = 0;
                                    let challan_mode = 0;
                                    let last_price_recommendation = 0;
                                    let challan_if_paid = 0;
                                    let item_preview = 0;
                                    let manual_delivery_status = 0;
                                    let customer_total_due = 0;
                                    let customer_total_due_print = 0;
                                    let total_paid_amount = 0;
                                    let customer_id_show = 0;
                                    let customer_contact_show = 0;
                                    let discount_control = 0;
                                    let footer_banner = 0;
                                    let stock_hint = 0;
                                    let promotion_hint = 0;

                                    if (this_form.find("input#vat").prop("checked")){
                                        vat = 1;
                                    }
                                    if (this_form.find("input#add_item").prop("checked")){
                                        add_item = 1;
                                    }
                                    if (this_form.find("input#last_purchase_cost").prop("checked")){
                                        last_purchase_cost = 1;
                                    }
                                    if (this_form.find("input#item_name_mask").prop("checked")){
                                        item_name_mask = 1;
                                    }
                                    if (this_form.find("input#ecommerce_courier").prop("checked")){
                                        ecommerce_courier = 1;
                                    }
                                    if (this_form.find("input#different_shipping_address").prop("checked")){
                                        different_shipping_address = 1;
                                    }

                                    if (this_form.find("input#po_number").prop("checked")){
                                        po_number = 1;
                                    }
                                    if (this_form.find("input#challan_mode").prop("checked")){
                                        challan_mode = 1;
                                    }
                                    if (this_form.find("input#last_price_recommendation").prop("checked")){
                                        last_price_recommendation = 1;
                                    }
                                    if (this_form.find("input#challan_if_paid").prop("checked")){
                                        challan_if_paid = 1;
                                    }
                                    if (this_form.find("input#item_preview").prop("checked")){
                                        item_preview = 1;
                                    }
                                    if (this_form.find("input#manual_delivery_status").prop("checked")){
                                        manual_delivery_status = 1;
                                    }
                                    if (this_form.find("input#customer_total_due").prop("checked")){
                                        customer_total_due = 1;
                                    }
                                    if (this_form.find("input#customer_total_due_print").prop("checked")){
                                        customer_total_due_print = 1;
                                    }
                                    if (this_form.find("input#total_paid_amount").prop("checked")){
                                        total_paid_amount = 1;
                                    }

                                    
                                    if (this_form.find("input#customer_id_show").prop("checked")){
                                        customer_id_show = 1;
                                    }
                                    if (this_form.find("input#customer_contact_show").prop("checked")){
                                        customer_contact_show = 1;
                                    }

                                    if (this_form.find("input#discount_control").prop("checked")){
                                        discount_control = 1;
                                    }

                                    if (this_form.find("input#footer_banner").prop("checked")){
                                        footer_banner = 1;
                                    }
                                    if (this_form.find("input#stock_hint").prop("checked")){
                                        stock_hint = 1;
                                    }
                                    if (this_form.find("input#promotion_hint").prop("checked")){
                                        promotion_hint = 1;
                                    }


                                    if (this_form.find("input#vat_type_invoice").prop("checked")){
                                        vat_type = 'invoice';
                                    }

                                    let value_data = {
                                        vat,
                                        add_item,
                                        last_purchase_cost,
                                        item_name_mask,
                                        ecommerce_courier,
                                        different_shipping_address,
                                        vat_type,
                                        po_number,
                                        last_price_recommendation,
                                        challan_if_paid,
                                        item_preview,
                                        challan_mode,
                                        manual_delivery_status,
                                        customer_total_due,
                                        customer_total_due_print,
                                        total_paid_amount,
                                        customer_id_show,
                                        customer_contact_show,
                                        footer_banner,
                                        discount_control,
                                        stock_hint,promotion_hint
                                    };

                                    let data = {
                                        type: "software_"+form_type,
                                        value: JSON.stringify(value_data),
                                    };
                                    other.data = data;
                                }
                                else if (form_type === 'branch_types'){
                                    other.form_name = this_form;
                                    let value_data = {

                                    };
                                    for(let key in $scope.software.branch_types){
                                        if (this_form.find("input#"+key).prop("checked")){
                                            value_data[key] = 1;
                                        }
                                        else{
                                            value_data[key] = 0;
                                        }
                                    }

                                    let data = {
                                        type: "software_"+form_type,
                                        value: JSON.stringify(value_data),
                                    };
                                    other.data = data;
                                }
                                else if (form_type === 'dashboard_sections'){
                                    other.form_name = this_form;
                                    let value_data = {

                                    };
                                    for(let key in $scope.software.dashboard_sections){
                                        if (this_form.find("input#"+key).prop("checked")){
                                            value_data[key] = 1;
                                        }
                                        else{
                                            value_data[key] = 0;
                                        }
                                    }

                                    let data = {
                                        type: "software_"+form_type,
                                        value: JSON.stringify(value_data),
                                    };
                                    other.data = data;
                                }
                                
                                else if (form_type === 'item_additional_fields'){
                                    other.form_name = this_form;
                                    let value_data = {

                                    };
                                    for(let key in $scope.software.item_additional_fields){
                                        value_data[key] = {};
                                        for(let option_key in $scope.software.item_additional_fields[key]){
                                            if (this_form.find("input#"+key+"_"+option_key).prop("checked")){
                                                value_data[key][option_key] = 1;
                                            }
                                            else{
                                                value_data[key][option_key] = 0;
                                            }
                                        }

                                    }

                                    let data = {
                                        type: "software_"+form_type,
                                        value: JSON.stringify(value_data),
                                    };
                                    other.data = data;
                                }

                                else if (form_type === 'required_documents'){
                                    other.form_name = this_form;
                                    let value_data = {

                                    };
                                    for(let parent_key in $scope.software.required_documents){
                                        let keys = {};
                                        for(let key in $scope.software.required_documents[parent_key]){
                                            if (this_form.find("input#"+parent_key+"_"+key).prop("checked")){
                                                keys[key] = 1;
                                            }
                                            else{
                                                keys[key] = 0;
                                            }
                                        }

                                        value_data[parent_key] = keys;
                                    }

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
                        $scope.accessible_menu_submit = function () {
                            let others = {
                                form_name:".accessible-menu",
                                data: {
                                },
                                fancy_tree:[
                                    {
                                        element_name: ".tree-checkbox",
                                        selected_name: "menu_ids[]",
                                        active_name: "parent"
                                    },
                                ]
                            };

                            Models.request_sender($http,"update","update_system_accessible_menu",function (data) {
                                // console.log(data);
                                if (data.status){
                                    Models.add_action(data,null,null);
                                }
                            },[],others);
                        };
                    });
                });
            });
        });
    });





}]);