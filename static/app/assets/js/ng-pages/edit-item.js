// edit item
app.register.controller("edit_item",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    $scope.rootScope = $rootScope;
    let ck_instance_1 = null;
    let ck_instance_short_desc = null;
    let ck_instance_feature = null;
    $scope.short_description_word_limit = 100;
    $scope.feature_word_limit = 400;

    Models.clip_board_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/image_size.js",function () {
            Models.fancy_tree_resource(function () {
                Models.dropify_resource(function () {
                    Models.script_load("static/app/assets/js/ng-functions/item.js",function () {
                        Models.handlebars_resource(function () {
                            $scope.$applyAsync(function () {
                                Models.get_basic_info($http,$rootScope,function () {
                                    let invoice_optional_inputs = Models.software_setting_by_key("invoice_optional_inputs",$rootScope);
                                    if (invoice_optional_inputs){
                                        if (invoice_optional_inputs.vat == 1 && invoice_optional_inputs.vat_type === 'item'){
                                            $scope.vat_switch = 1;
                                        }


                                    }

                                    $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);

                                    $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
                                    $scope.inventory_type_tag_recommend = Models.inventory_type_tag_recommend($rootScope);
                                    $scope.ecommerce = Models.software_setting_by_key("ecommerce",$rootScope);

                                    let item_id = $routeParams.item_id;
                                    Models.request_sender($http,"get","item_info",function (data) {
                                        data.promotion_status = Number(data.promotion_status);
                                        $scope.item = data;
                                        $scope.youtube_video_url = data.video;

                                        let current_date = moment().format("YYYY-MM-DD");
                                        if (data.promotion_start_date === "0000-00-00"){
                                            $scope.item.promotion_start_date = current_date;
                                        }
                                        if (data.promotion_end_date === "0000-00-00"){
                                            $scope.item.promotion_end_date = current_date;
                                        }
                                        $scope.permission_branches = [];
                                        Models.request_sender($http,"get","branches",function (response) {
                                            if (response.data !== undefined){
                                                $scope.permission_branches = response.data;
                                                $timeout(function () {
                                                    altair_tree.tree_a(".access-permission-branches",{
                                                        select: function(event, data) {
                                                            // Display list of selected nodes
                                                            let selected_nodes = data.tree.getSelectedNodes();
                                                            selected_nodes = Models.filter_in_array(selected_nodes,{
                                                                children:null
                                                            },true);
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
                                                                    $(".stock-customization [name='rate']").val(stock_info.purchase_price);
                                                                    // if ($scope.item_additional_fields.batch.active){
                                                                    //     $(".stock-customization [name='expire_date']").val( moment().add("days",Number($scope.item.expire_day)).format("YYYY-MM-DD"));
                                                                    //
                                                                    // }
                                                                    $(".stock-customization [name='quantity']").val(0);
                                                                    $(".stock-customization [name='label']").val("");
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
                                                    let tree = $(".access-permission-branches").fancytree("getTree");

                                                    for (let x of $scope.item.assigned_branches) {
                                                        if (Number(x.active)){
                                                            let node = tree.getNodeByKey(x.branch_id);
                                                            if (node && !node.children){
                                                                node.setSelected(true);
                                                            }
                                                        }


                                                    }
                                                });


                                            }
                                        });

                                        $timeout(function () {
                                            if ($scope.youtube_video_url !== ""){
                                                $(".item-video").attr("src","https://www.youtube.com/embed/"+$scope.youtube_video_url);
                                            }
                                            altair_forms.textarea_autosize();
                                            let upload_image_size = Models.get_upload_image_size("square");

                                            $(".dropify")
                                            // .attr("data-min-width",upload_image_size.width)
                                            // .attr("data-max-width",upload_image_size.width)
                                            // .attr("data-min-height",upload_image_size.height)
                                            // .attr("data-max-height",upload_image_size.height);
                                            $(".image-messages .width").text(upload_image_size.width);
                                            $(".image-messages .height").text(upload_image_size.height);

                                            Models.image_size_adjustment();
                                            Models.dropify();

                                            if ($scope.ecommerce || $scope.item_additional_fields.extra_image.active) {

                                                Models.multiple_image_uploader().init({
                                                    minHeight: upload_image_size.height,
                                                    maxHeight: upload_image_size.height,
                                                    minWidth: upload_image_size.width,
                                                    maxWidth: upload_image_size.width,
                                                    message: "Add more images"
                                                });
                                                $("#page_content").on("click", ".support-document-deleter", function () {
                                                    let target_element = $(this);
                                                    let id = $(this).attr("data-id");
                                                    Models.confirm(function () {
                                                        Models.request_sender($http, "other", "support_document_deleter", function (data) {
                                                            if (data.status) {
                                                                target_element.closest(".support-document-item").remove();
                                                                if (!$(".support-document-item").length) {
                                                                    $(".support-document-heading").after('<div class="uk-badge uk-badge-warning  uk-margin-bottom">Empty</div>');
                                                                }
                                                            }
                                                        }, ["'" + id + "'"]);
                                                    });

                                                });
                                            }

                                            if ($scope.ecommerce){
                                                let editor = Models.ck_editor_init();

                                                editor.init({
                                                    element:"description",
                                                    onInit:function (instance) {
                                                        ck_instance_1 = instance;
                                                    },
                                                });
                                                $timeout(function () {
                                                    editor.init({
                                                        element:"short_description",
                                                        word_limit:$scope.short_description_word_limit,
                                                        limit_counter:function(instance){
                                                            let message_elem = $("[data-editor-id='"+this.element+"']");
                                                            let value = instance.getData();
                                                            let count_word = Models.word_count(value);
                                                            if (count_word <= this.word_limit){
                                                                message_elem.find(".message").removeClass("uk-text-danger");
                                                            }
                                                            else{
                                                                message_elem.find(".message").addClass("uk-text-danger");
                                                            }
                                                            let remain = this.word_limit - count_word;
                                                            message_elem.find(".word-remaining").text(remain);
                                                        },
                                                        onInit:function (instance) {
                                                            ck_instance_short_desc = instance;
                                                            $("[data-editor-id='"+this.element+"']").find(".word-remaining").text(this.word_limit);
                                                            this.limit_counter(instance);
                                                        },
                                                        onChange:function (instance) {
                                                            this.limit_counter(instance);
                                                        }
                                                    });



                                                },2000);


                                                $("#page_content").on("keyup",".item-video-field",function () {
                                                    let url = "https://www.youtube.com/embed/"+$(this).val();
                                                    $(".item-video").attr("src",url);
                                                });


                                            }

                                            if($scope.item_additional_fields.feature.active){
                                                $timeout(function () {
                                                let editor = Models.ck_editor_init();
                                                editor.init({
                                                    element:"feature",
                                                    word_limit:$scope.feature_word_limit,
                                                    limit_counter:function(instance){
                                                        let message_elem = $("[data-editor-id='"+this.element+"']");
                                                        let value = instance.getData();
                                                        let count_word = Models.word_count(value);
                                                        if (count_word <= this.word_limit){
                                                            message_elem.find(".message").removeClass("uk-text-danger");
                                                        }
                                                        else{
                                                            message_elem.find(".message").addClass("uk-text-danger");
                                                        }
                                                        let remain = this.word_limit - count_word;
                                                        message_elem.find(".word-remaining").text(remain);
                                                    },
                                                    onInit:function (instance) {
                                                        ck_instance_feature = instance;
                                                        $("[data-editor-id='"+this.element+"']").find(".word-remaining").text(this.word_limit);
                                                        this.limit_counter(instance);
                                                    },
                                                    onChange:function (instance) {
                                                        this.limit_counter(instance);
                                                    }
                                                });
                                                },2000);
                                            }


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
                                            Models.custom_selectize(".size-selectize",{
                                                onInitialize:function () {
                                                    let instance = this;
                                                    for(let size of $scope.item.sizes){
                                                        instance.addOption({
                                                            label:size.size,
                                                            value:size.id
                                                        });
                                                    }

                                                    if ($scope.item.sizes.length){
                                                        instance.setValue($scope.item.sizes[0].id);
                                                    }

                                                }
                                            });
                                            Models.custom_selectize(".inventory-type-selectize",{
                                                onInitialize:function () {
                                                    let instance = this;
                                                    for(let inventory_type of $scope.item.inventory_types){
                                                        instance.addOption({
                                                            label:inventory_type.inventory_type,
                                                            value:inventory_type.id
                                                        });
                                                    }

                                                    if ($scope.item.inventory_types.length){
                                                        instance.setValue($scope.item.inventory_types[0].id);
                                                    }

                                                }
                                            });


                                            if (Models.software_setting_by_key("item_warranty",$rootScope)){
                                                Models.tags_maker(".labels",{
                                                    plugins: {
                                                        'remove_button': {
                                                            label: ''
                                                        }
                                                    },
                                                    placeholder:"Serials",
                                                });

                                                $(".serial-generator").on("change",function (e) {

                                                    e.stopImmediatePropagation();
                                                    let service_item = $(this).closest(".service-item");
                                                    let status = $(this).prop("checked");

                                                    if (status){
                                                        service_item.find(".warranty-serials-field-area").removeClass("uk-hidden");
                                                        let warranty_serial = service_item.find("[name='warranty_serial']").val();
                                                        let quantity = service_item.find("[name='quantity']").val();
                                                        let warranty_serials_instance = Models.get_selectize_instance(service_item.find("[name='warranty_serials']"));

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
                                                $("#page_content").on("keyup keydown",".service-item input",function (e) {
                                                    // enter button submit off and code move to serial tag field
                                                    let keyCode = e.keyCode || e.which;
                                                    if (keyCode === 13 || keyCode === 9) {
                                                        if ($(e.target).attr('name') === 'warranty_serial' && e.type === 'keyup'){
                                                            let service_item_element = $(e.target).closest(".service-item");
                                                            let warranty_serial = service_item_element.find("[name='warranty_serial']").val();
                                                            let warranty_serials_instance = Models.get_selectize_instance(service_item_element.find("[name='warranty_serials']"));

                                                            if (warranty_serials_instance){
                                                                service_item_element.find(".warranty-serials-field-area").removeClass("uk-hidden");
                                                                warranty_serials_instance.addOption({
                                                                    label:warranty_serial,
                                                                    value:warranty_serial
                                                                });
                                                                warranty_serials_instance.addItem(warranty_serial);
                                                                Models.selectize_height_reinitialized(warranty_serials_instance);
                                                                service_item_element.find("[name='warranty_serial']").val("").focus();

                                                            }
                                                        }
                                                        e.stopImmediatePropagation();
                                                        e.preventDefault();
                                                        return false;
                                                    }
                                                });
                                                altair_uikit.reinitialize_grid_margin();

                                            }

                                            if ($scope.item_additional_fields.qrcode.active){
                                                Models.qrcode_scanner($scope,{
                                                    onScan:function (content) {
                                                        $("input[name='qrcode']").val(content);
                                                        Models.init_requirement();
                                                    }
                                                })
                                            }


                                            $(".update-stock-button").click(function () {
                                                Models.confirm(function () {
                                                    let branch_id = $(".stock-customization [name='branch_id']").val();
                                                    let item_id = $(".stock-customization [name='item_id']").val();
                                                    let rate = $(".stock-customization [name='rate']").val();
                                                    let quantity = $(".stock-customization [name='quantity']").val();
                                                    let assign = $(".stock-customization [name='assign']").val();
                                                    let branch_item_id = $(".stock-customization [name='branch_item_id']").val();
                                                    let expire_date = $(".stock-customization [name='expire_date']").val();
                                                    let warranty_serial = $(".stock-customization [name='warranty_serial']").val();
                                                    let warranty_day = $(".stock-customization [name='warranty_day']").val();
                                                    let warranty_serials = $(".stock-customization [name='warranty_serials']").val();
                                                    let unit_id = $(".unit-selectize").val();
                                                    let size_id = $(".size-selectize").val();
                                                    let inventory_type_id = $(".inventory-type-selectize").val();
                                                    let date = moment().format("YYYY-MM-DD");
                                                    let other_option= {
                                                        data:{
                                                            item_id:item_id,
                                                            quantity:quantity,
                                                            item_unit:unit_id,
                                                            item_size:size_id || 0,
                                                            item_inventory_type:inventory_type_id || 0,
                                                            date:date,
                                                            assign:assign,
                                                            price:rate,
                                                            branch_id:branch_id,
                                                            branch_item_id:branch_item_id,
                                                            expire_date:expire_date,
                                                            warranty_serial:warranty_serial,
                                                            warranty_day:warranty_day,
                                                            warranty_serials:warranty_serials
                                                        }
                                                    };

                                                    let request_name = "add_item_to_branch";
                                                    Models.request_sender($http,"post",request_name,function (data) {
                                                        if (data.status){
                                                            let tree = $(".access-permission-branches").fancytree("getTree");
                                                            tree._triggerTreeEvent("select");

                                                            Models.notify("Add to delivery center done.");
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
                                            $scope.total_rule = 0;
                                            if ($scope.item.promotion_category === 'manual'){
                                                $scope.total_rule = $scope.item.promotion_rules.length;
                                            }
                                            $scope.manual_rules_initiate = function(){
                                                let wraper = $("[data-dynamic-fields]");
                                                let template = $("#field_template_modal").html() || '';
                                                let i = 0;
                                                for (let rule of ($scope.item.promotion_category === 'manual' ? $scope.item.promotion_rules : [])){
                                                    Object.assign(rule,{
                                                        index:i,
                                                        delete_button:$scope.total_rule - 1 !== i,
                                                    });

                                                    let output = Models.compiler(template,rule);
                                                    wraper.append(output);
                                                    i++;
                                                }
                                                wraper.attr('dynamic-fields-counter',i);

                                                altair_forms.dynamic_fields($(".manual-rules"),null,$scope.total_rule,function (element) {
                                                    altair_uikit.reinitialize_grid_margin();
                                                    Models.init_requirement();
                                                });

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

                                            });


                                            if (Number($scope.item.promotion_status)){
                                                $(".promotion .md-card").removeClass("uk-hidden");
                                            }

                                            if (Number($scope.item.promotion_category === "manual")){
                                                $(".promotion #promotion_tabs li:nth-of-type(2)").click();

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

                                            $scope.manual_rules_initiate();


                                            Models.item_unit_manager($http,$scope,{
                                                item_id:$scope.item.item_id
                                            });

                                            let options = {
                                                type:"item_brand",
                                                class_name:".brand-chooser",
                                                default_value: $scope.item.brand_id
                                            };
                                            Models.tag_chooser($http,$scope,function (element) {

                                            },options);

                                            options = {
                                                type:"item_category",
                                                class_name:".category-chooser",
                                                default_value: $scope.item.category_id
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

                                            options = {
                                                type:"item_rack",
                                                class_name:".rack-chooser",
                                                default_value: $scope.item.rack_ids,
                                                multiple:true
                                            };
                                            Models.tag_chooser($http,$scope,function (element) {

                                            },options);

                                            options = {
                                                type:"item_size",
                                                class_name:".size-chooser",
                                                default_value: $scope.item.size_ids,
                                                multiple:true
                                            };
                                            Models.tag_chooser($http,$scope,function (element) {

                                            },options);

                                            options = {
                                                type:"item_inventory_type",
                                                class_name:".inventory-type-chooser",
                                                default_value: $scope.item.inventory_type_ids,
                                                multiple:true
                                            };
                                            Models.tag_chooser($http,$scope,function (element) {

                                            },options);

                                            Models.tags_maker(".parts-number-tags",{});
                                            Models.tags_maker(".seo-tags",{
                                                onChange:function (value) {
                                                    $(this.$input).closest(".seo-tags-area").find("[data-clipboard-text]").attr("data-clipboard-text",value);
                                                },
                                                onInitialize:function () {
                                                    $(this.$input).closest(".seo-tags-area").find("[data-clipboard-text]").attr("data-clipboard-text",this.getValue());
                                                    $timeout(function () {
                                                        Models.selectize_height_reinitialized(instance);
                                                    },500)
                                                }
                                            });
                                            let clipboard = new ClipboardJS('.tag-copy');
                                            clipboard.on('success', function(e) {
                                                $(e.trigger).attr("title","Tag copied");
                                                UIkit.tooltip(e.trigger).show();
                                                setTimeout(function () {
                                                    $(e.trigger).attr("title","Copy to clipboard");
                                                    UIkit.tooltip(e.trigger).hide();
                                                },1000)

                                            });






                                            $(".notification-switch").on('ifChecked', function(event){
                                                $(".notification-amount-field").removeClass("uk-hidden");
                                            });
                                            $(".notification-switch").on('ifUnchecked', function(event){
                                                $(".notification-amount-field").addClass("uk-hidden");
                                            });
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

                                            $timeout(function () {
                                                if ($scope.item_additional_fields.stock_alert.active){
                                                    $scope.item.stock_alerts.forEach(function (item) {
                                                        $("#min_"+item.branch_id).val(item.min);
                                                        $("#max_"+item.branch_id).val(item.max);
                                                    })
                                                }
                                            });
                                            Models.init_requirement();


                                            setTimeout(function() {
                                                // reinitialize uikit margin
                                                altair_uikit.reinitialize_grid_margin();
                                            },290);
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
                            });
                        });

                    });

                });
            });
        });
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
            edit:true,
            promotion_status:$("#promotion_active").prop("checked") ? 1 : 0,
        };

        if ($scope.ecommerce){
            other.data.short_description = ck_instance_short_desc.getData();
            other.data.description = ck_instance_1.getData();
            if (Models.word_count(other.data.short_description) > $scope.short_description_word_limit){
                Models.notify("Too large short description");
                return;
            }
        }

        if ($scope.item_additional_fields.feature.active){
            other.data.feature = ck_instance_feature.getData();
            if (Models.word_count(other.data.feature) > $scope.feature_word_limit){
                Models.notify("Too large feature");
                return;
            }
        }



        if (!$scope.vat_switch){
            other.data.vat_amount = 0;
            other.data.vat = 0;
        }

        if (!$scope.commission_switch){
            other.data.sale_commission_amount = 0;
            other.data.purchase_commission_amount = 0;
        }
        if (!$scope.labor_cost_switch){
            other.data.sale_labor_cost_amount = 0;
            other.data.purchase_labor_cost_amount = 0;
        }


        $scope.rootScope = $rootScope;
        Models.request_sender($http,"update","edit_item",function (data) {
            if (data.status){
                if (data.next_item_id !== undefined && edit_and_next){
                    let url = "/edit-item/"+data.next_item_id;
                    Models.add_action(data,$location,url);
                }
                else{
                    let url = "/items";
                    Models.add_action(data,$location,url);

                }

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);
