// add pay_structure_template
app.register.controller("edit_pay_structure_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.name = "";
    $scope.user_id = $routeParams.user_id || "";
    $scope.title = "Edit pay structure ";
    Models.get_basic_info($http,$rootScope,function (basic_info) {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/item.js",
        ],function () {

            if ($scope.user_id !== ""){
                Models.request_sender($http,"get","admin_basic_info",function (admin_info) {
                    $scope.title += admin_info.name;
                },["'"+$scope.user_id+"'"]);
            }
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        Models.request_sender($http,"get","pay_structure_template_info",function (data) {
                            $scope.pay_structure_template = data;
                            $scope.total_units = 0;
                            $timeout(function () {
                                Models.init_requirement();

                                let options = {
                                    type: "designation",
                                    class_name: ".designation-chooser",
                                    default_value:data.designation
                                };
                                Models.tag_chooser($http, $scope, function (element) {
                                }, options);

                                let wraper = $(".items [data-dynamic-fields]");
                                let template = $("#field_template_modal").html() || '';
                                let i = 0;

                                $scope.positive_items = Models.filter_in_array($scope.pay_structure_template.items,{
                                    calculation_type:'positive',
                                },true);




                                for (let set_unit of $scope.positive_items){
                                    let output = Models.compiler(template,{
                                        index:i,
                                        id:set_unit.id,
                                        currency:basic_info.software_info.currency,
                                        service_title:set_unit.service_title,
                                        cost_type:set_unit.cost_type,
                                        amount:set_unit.amount,
                                        calculation_type:set_unit.calculation_type,
                                        delete_button:$scope.positive_items.length - 1 !== i,
                                    });
                                    wraper.append(output);
                                    i++;
                                }
                                wraper.attr('dynamic-fields-counter',i);







                                altair_forms.dynamic_fields($(".items"),null,$scope.positive_items.length,function (element,brand_new) {

                                    if (brand_new){
                                       $(element).find(".cost-type-selectize").removeAttr("data-default-value");
                                    }
                                    Models.custom_selectize($(element).find(".cost-type-selectize"),{
                                        options:[
                                            {
                                                label:"Basic",
                                                value:"basic",
                                            },
                                            {
                                                label:"Gross",
                                                value:"gross",
                                            },
                                            {
                                                label:"Standard",
                                                value:"manual",
                                            },

                                        ],
                                        onInitialize:function () {
                                            this.setValue('manual');

                                            if (!brand_new){
                                                this.setValue($(this.$input).attr("data-default-value"))
                                            }
                                        },
                                        onChange:function (value) {
                                            $(this.$input).closest(".uk-grid").find(".discount-type").addClass("uk-hidden");
                                            if (value !== 'manual'){
                                                $(this.$input).closest(".uk-grid").find(".discount-type").removeClass("uk-hidden");

                                            }

                                        }
                                    });

                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                });





                                $scope.negative_items = Models.filter_in_array($scope.pay_structure_template.items,{
                                    calculation_type:'negative',
                                },true);
                                wraper = $(".items_2 [data-dynamic-fields]");
                                template = $("#field_template_modal_2").html() || '';
                                i = 0;

                                for (let set_unit of $scope.negative_items){
                                    let output = Models.compiler(template,{
                                        index:i,
                                        id:set_unit.id,
                                        service_title:set_unit.service_title,
                                        cost_type:set_unit.cost_type,
                                        amount:set_unit.amount,
                                        calculation_type:set_unit.calculation_type,
                                        delete_button:$scope.negative_items.length - 1 !== i,
                                    });
                                    wraper.append(output);
                                    i++;
                                }
                                wraper.attr('dynamic-fields-counter',i);


                                altair_forms.dynamic_fields($(".items_2"),null,$scope.negative_items.length,function (element,brand_new) {

                                    if (brand_new){
                                       $(element).find(".cost-type-selectize").removeAttr("data-default-value");
                                    }

                                    Models.custom_selectize($(element).find(".cost-type-selectize"),{
                                        options:[
                                            {
                                                label:"Basic",
                                                value:"basic",
                                            },
                                            {
                                                label:"Gross",
                                                value:"gross",
                                            },
                                            {
                                                label:"Standard",
                                                value:"manual",
                                            },

                                        ],
                                        onInitialize:function () {
                                            this.setValue('manual');
                                            //
                                            if (!brand_new){
                                                this.setValue($(this.$input).attr("data-default-value"))
                                            }
                                        },
                                        onChange:function (value) {
                                            $(this.$input).closest(".uk-grid").find(".discount-type").addClass("uk-hidden");
                                            if (value !== 'manual'){
                                                $(this.$input).closest(".uk-grid").find(".discount-type").removeClass("uk-hidden");

                                            }

                                        }
                                    });

                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                });

                                $scope.late_pay_off_initiate = function(){

                                    $("#promotion_tabs_late_pay_off").on("change.uk.tab",function (event,active) {
                                        let default_check_id = "late_pay_bonus_type";

                                        let tab_name = active.find("a").attr("data-name");
                                        active.closest(".rule-container").find(".rule-category").val(tab_name);

                                        if (tab_name === "ratio" && $scope.pay_structure_template.late_pay_off_rule_category === "ratio"){
                                            let ratio_tab = active.find("li[data-name='ratio']");
                                            if ($scope.pay_structure_template.late_pay_off_rules.length){
                                                let bonus_type = $scope.pay_structure_template.late_pay_off_rules[0].bonus_type;
                                                if (bonus_type === "amount"){
                                                    default_check_id = "late_pay_bonus_type2";
                                                }
                                            }
                                            ratio_tab.find("#"+default_check_id).iCheck("check");

                                        }

                                    });

                                    $("#late_pay_off_rule_status").on("change",function () {
                                        let status = $(this).prop("checked");
                                        if (status){
                                            $("#late_pay_off_rules .rule-content").removeClass("uk-hidden");
                                        }
                                        else{
                                            $("#late_pay_off_rules .rule-content").addClass("uk-hidden");
                                        }
                                    });

                                    if (Number($scope.pay_structure_template.late_pay_off_rule_status)){
                                        $("#late_pay_off_rules .rule-content").removeClass("uk-hidden");
                                    }

                                    if (Number($scope.pay_structure_template.late_pay_off_rule_category === "manual")){
                                        $("#promotion_tabs_late_pay_off li:nth-of-type(2)").click();

                                    }
                                    else{
                                        if ($scope.pay_structure_template.late_pay_off_rules.length){
                                            let ratio_elem = $("#promotion_form_late_pay_off [data-name='ratio']");
                                            ratio_elem.find("[name='sale_quantity']").val($scope.pay_structure_template.late_pay_off_rules[0].sale_quantity);
                                            if ($scope.pay_structure_template.late_pay_off_rules[0].bonus_type === "quantity"){
                                                ratio_elem.find('#late_pay_bonus_type').iCheck('check');
                                                ratio_elem.find("[name='bonus_quantity']").val($scope.pay_structure_template.late_pay_off_rules[0].amount);
                                            }
                                            else{
                                                ratio_elem.find('#late_pay_bonus_type2').iCheck('check');
                                                ratio_elem.find("[name='promotion_discount']").val($scope.pay_structure_template.late_pay_off_rules[0].amount);
                                            }
                                            Models.init_requirement();
                                        }
                                    }

                                    let wraper = $(".manual-rules-late_pay_off [data-dynamic-fields]");
                                    let template = $("#field_template_modal_late_pay_off").html() || '';
                                    let i = 0;
                                    for (let rule of ($scope.pay_structure_template.late_pay_off_rule_category === 'manual' ? $scope.pay_structure_template.late_pay_off_rules : [])){
                                        Object.assign(rule,{
                                            index:i,
                                            delete_button:$scope.pay_structure_template.late_pay_off_rules.length - 1 !== i,
                                        });

                                        let output = Models.compiler(template,rule);
                                        wraper.append(output);
                                        i++;
                                    }
                                    wraper.attr('dynamic-fields-counter',i);

                                    altair_forms.dynamic_fields($(".manual-rules-late_pay_off"),null,
                                        $scope.pay_structure_template.late_pay_off_rule_category === 'manual' ? $scope.pay_structure_template.late_pay_off_rules.length : 0,function (element) {
                                        altair_uikit.reinitialize_grid_margin();
                                        Models.init_requirement();
                                    });


                                };
                                $scope.late_pay_off_initiate();
                                
                                $scope.early_out_pay_off_initiate = function(){

                                    $("#promotion_tabs_early_out_pay_off").on("change.uk.tab",function (event,active) {
                                        let default_check_id = "early_out_bonus_type";

                                        let tab_name = active.find("a").attr("data-name");
                                        active.closest(".rule-container").find(".rule-category").val(tab_name);

                                        if (tab_name === "ratio" && $scope.pay_structure_template.early_out_pay_off_rule_category === "ratio"){
                                            let ratio_tab = active.find("li[data-name='ratio']");
                                            if ($scope.pay_structure_template.early_out_pay_off_rules.length){
                                                let bonus_type = $scope.pay_structure_template.early_out_pay_off_rules[0].bonus_type;
                                                if (bonus_type === "amount"){
                                                    default_check_id = "early_out_bonus_type2";
                                                }
                                            }
                                            ratio_tab.find("#"+default_check_id).iCheck("check");

                                        }

                                    });

                                    $("#early_out_pay_off_rule_status").on("change",function () {
                                        let status = $(this).prop("checked");
                                        if (status){
                                            $("#early_out_pay_off_rules .rule-content").removeClass("uk-hidden");
                                        }
                                        else{
                                            $("#early_out_pay_off_rules .rule-content").addClass("uk-hidden");
                                        }
                                    });

                                    if (Number($scope.pay_structure_template.early_out_pay_off_rule_status)){
                                        $("#early_out_pay_off_rules .rule-content").removeClass("uk-hidden");
                                    }

                                    if (Number($scope.pay_structure_template.early_out_pay_off_rule_category === "manual")){
                                        $("#promotion_tabs_early_out_pay_off li:nth-of-type(2)").click();

                                    }
                                    else{
                                        if ($scope.pay_structure_template.early_out_pay_off_rules.length){
                                            let ratio_elem = $("#promotion_form_early_out_pay_off [data-name='ratio']");
                                            ratio_elem.find("[name='sale_quantity']").val($scope.pay_structure_template.early_out_pay_off_rules[0].sale_quantity);
                                            if ($scope.pay_structure_template.early_out_pay_off_rules[0].bonus_type === "quantity"){
                                                ratio_elem.find('#early_out_pay_bonus_type').iCheck('check');
                                                ratio_elem.find("[name='bonus_quantity']").val($scope.pay_structure_template.early_out_pay_off_rules[0].amount);
                                            }
                                            else{
                                                ratio_elem.find('#early_out_pay_bonus_type2').iCheck('check');
                                                ratio_elem.find("[name='promotion_discount']").val($scope.pay_structure_template.early_out_pay_off_rules[0].amount);
                                            }
                                            Models.init_requirement();
                                        }
                                    }

                                    let wraper = $(".manual-rules-early_out_pay_off [data-dynamic-fields]");
                                    let template = $("#field_template_modal_early_out_pay_off").html() || '';
                                    let i = 0;
                                    for (let rule of ($scope.pay_structure_template.early_out_pay_off_rule_category === 'manual' ? $scope.pay_structure_template.early_out_pay_off_rules : [])){
                                        Object.assign(rule,{
                                            index:i,
                                            delete_button:$scope.pay_structure_template.early_out_pay_off_rules.length - 1 !== i,
                                        });

                                        let output = Models.compiler(template,rule);
                                        wraper.append(output);
                                        i++;
                                    }
                                    wraper.attr('dynamic-fields-counter',i);

                                    altair_forms.dynamic_fields($(".manual-rules-early_out_pay_off"),null,
                                        $scope.pay_structure_template.early_out_pay_off_rule_category === 'manual' ? $scope.pay_structure_template.early_out_pay_off_rules.length : 0,function (element) {
                                        altair_uikit.reinitialize_grid_margin();
                                        Models.init_requirement();
                                    });


                                };
                                $scope.early_out_pay_off_initiate();
                                
                                $scope.over_time_pay_off_initiate = function(){

                                    $("#promotion_tabs_over_time_pay_off").on("change.uk.tab",function (event,active) {
                                        let default_check_id = "early_out_bonus_type";

                                        let tab_name = active.find("a").attr("data-name");
                                        active.closest(".rule-container").find(".rule-category").val(tab_name);

                                        if (tab_name === "ratio" && $scope.pay_structure_template.over_time_pay_off_rule_category === "ratio"){
                                            let ratio_tab = active.find("li[data-name='ratio']");
                                            if ($scope.pay_structure_template.over_time_pay_off_rules.length){
                                                let bonus_type = $scope.pay_structure_template.over_time_pay_off_rules[0].bonus_type;
                                                if (bonus_type === "amount"){
                                                    default_check_id = "early_out_bonus_type2";
                                                }
                                            }
                                            ratio_tab.find("#"+default_check_id).iCheck("check");

                                        }

                                    });

                                    $("#over_time_pay_off_rule_status").on("change",function () {
                                        let status = $(this).prop("checked");
                                        if (status){
                                            $("#over_time_pay_off_rules .rule-content").removeClass("uk-hidden");
                                        }
                                        else{
                                            $("#over_time_pay_off_rules .rule-content").addClass("uk-hidden");
                                        }
                                    });

                                    if (Number($scope.pay_structure_template.over_time_pay_off_rule_status)){
                                        $("#over_time_pay_off_rules .rule-content").removeClass("uk-hidden");
                                    }

                                    if (Number($scope.pay_structure_template.over_time_pay_off_rule_category === "manual")){
                                        $("#promotion_tabs_over_time_pay_off li:nth-of-type(2)").click();

                                    }
                                    else{
                                        if ($scope.pay_structure_template.over_time_pay_off_rules.length){
                                            let ratio_elem = $("#promotion_form_over_time_pay_off [data-name='ratio']");
                                            ratio_elem.find("[name='sale_quantity']").val($scope.pay_structure_template.over_time_pay_off_rules[0].sale_quantity);
                                            if ($scope.pay_structure_template.over_time_pay_off_rules[0].bonus_type === "quantity"){
                                                ratio_elem.find('#over_time_pay_bonus_type').iCheck('check');
                                                ratio_elem.find("[name='bonus_quantity']").val($scope.pay_structure_template.over_time_pay_off_rules[0].amount);
                                            }
                                            else{
                                                ratio_elem.find('#over_time_pay_bonus_type2').iCheck('check');
                                                ratio_elem.find("[name='promotion_discount']").val($scope.pay_structure_template.over_time_pay_off_rules[0].amount);
                                            }
                                            Models.init_requirement();
                                        }
                                    }

                                    let wraper = $(".manual-rules-over_time_pay_off [data-dynamic-fields]");
                                    let template = $("#field_template_modal_over_time_pay_off").html() || '';
                                    let i = 0;
                                    for (let rule of ($scope.pay_structure_template.over_time_pay_off_rule_category === 'manual' ? $scope.pay_structure_template.over_time_pay_off_rules : [])){
                                        Object.assign(rule,{
                                            index:i,
                                            delete_button:$scope.pay_structure_template.over_time_pay_off_rules.length - 1 !== i,
                                        });

                                        let output = Models.compiler(template,rule);
                                        wraper.append(output);
                                        i++;
                                    }
                                    wraper.attr('dynamic-fields-counter',i);

                                    altair_forms.dynamic_fields($(".manual-rules-over_time_pay_off"),null,
                                        $scope.pay_structure_template.over_time_pay_off_rule_category === 'manual' ? $scope.pay_structure_template.over_time_pay_off_rules.length : 0,function (element) {
                                        altair_uikit.reinitialize_grid_margin();
                                        Models.init_requirement();
                                    });


                                };
                                $scope.over_time_pay_off_initiate();

                                $("#attendance_bonus_status").on("change",function () {
                                    let status = $(this).prop("checked");
                                    if (status){
                                        $("#attendance_bonus_rules .rule-content").removeClass("uk-hidden");
                                    }
                                    else{
                                        $("#attendance_bonus_rules .rule-content").addClass("uk-hidden");
                                    }
                                });
                                if (Number($scope.pay_structure_template.attendance_bonus_status)){
                                    $("#attendance_bonus_rules .rule-content").removeClass("uk-hidden");
                                }
                                
                                $("#extra_benefit_status").on("change",function () {
                                    let status = $(this).prop("checked");
                                    if (status){
                                        $("#extra_benefit_rules .rule-content").removeClass("uk-hidden");
                                    }
                                    else{
                                        $("#extra_benefit_rules .rule-content").addClass("uk-hidden");
                                    }
                                });
                                if (Number($scope.pay_structure_template.extra_benefit_status)){
                                    $("#extra_benefit_rules .rule-content").removeClass("uk-hidden");
                                }
                                
                                
                                
                                



                                setTimeout(function() {
                                    // reinitialize uikit margin
                                    altair_uikit.reinitialize_grid_margin();
                                },290);

                            });


                        },["'"+$routeParams.id+"'"]);

                    });
                })
            });
        });



    });

    $scope.submit = function () {
        let other = {
            form_name:".edit-item-set",
            data:{
                id:$routeParams.id,
                user_id:$scope.user_id,
            }
        };

        let bonus_rules = [];
        $scope.late_pay_off_data_collection = function () {
            let active_tab = "ratio";
            let active_tab_elem = $("#promotion_form_late_pay_off li.uk-active");
            if (active_tab_elem.length){
                active_tab = active_tab_elem.attr("data-name");
            }


            if (active_tab === "ratio"){
                let sale_quantity = active_tab_elem.find("[name='sale_quantity']").val();
                let bonus_category = "ratio";
                let bonus_type = "quantity";
                let amount = 0;
                if (active_tab_elem.find("#late_pay_bonus_type2").prop("checked")){
                    bonus_type = "amount";
                    amount = active_tab_elem.find("[name='promotion_discount']").val();
                }
                else{
                    amount = active_tab_elem.find("[name='bonus_quantity']").val();
                }
                bonus_rules.push({
                    late_pay_off_bonus_category:bonus_category,
                    late_pay_off_bonus_type:bonus_type,
                    late_pay_off_sale_quantity:sale_quantity,
                    late_pay_off_amount:amount,
                });

            }
            else{
                $(".manual-rules-late_pay_off .form_section").each(function () {
                    let line_elem = $(this);
                    let sale_quantity = line_elem.find("[name='minimum_sale_quantity']").val();
                    let bonus_category = "manual";
                    let bonus_type = "quantity";
                    let amount = 0;
                    if (line_elem.find("#late_pay_bonus_type2").prop("checked")){
                        bonus_type = "amount";
                        amount = line_elem.find("[name='promotion_discount']").val();

                    }
                    else{
                        amount = line_elem.find("[name='bonus_quantity']").val();

                    }


                    bonus_rules.push({
                        late_pay_off_bonus_category:bonus_category,
                        late_pay_off_bonus_type:bonus_type,
                        late_pay_off_sale_quantity:sale_quantity,
                        late_pay_off_amount:amount,
                    });
                })
            }
        };
        $scope.late_pay_off_data_collection();

        
        $scope.early_out_pay_off_data_collection = function () {
            let active_tab = "ratio";
            let active_tab_elem = $("#promotion_form_early_out_pay_off li.uk-active");
            if (active_tab_elem.length){
                active_tab = active_tab_elem.attr("data-name");
            }


            if (active_tab === "ratio"){
                let sale_quantity = active_tab_elem.find("[name='sale_quantity']").val();
                let bonus_category = "ratio";
                let bonus_type = "quantity";
                let amount = 0;
                if (active_tab_elem.find("#early_out_pay_bonus_type2").prop("checked")){
                    bonus_type = "amount";
                    amount = active_tab_elem.find("[name='promotion_discount']").val();
                }
                else{
                    amount = active_tab_elem.find("[name='bonus_quantity']").val();
                }
                bonus_rules.push({
                    early_out_pay_off_bonus_category:bonus_category,
                    early_out_pay_off_bonus_type:bonus_type,
                    early_out_pay_off_sale_quantity:sale_quantity,
                    early_out_pay_off_amount:amount,
                });

            }
            else{
                $(".manual-rules-early_out_pay_off .form_section").each(function () {
                    let line_elem = $(this);
                    let sale_quantity = line_elem.find("[name='minimum_sale_quantity']").val();
                    let bonus_category = "manual";
                    let bonus_type = "quantity";
                    let amount = 0;
                    if (line_elem.find("#early_out_pay_bonus_type2").prop("checked")){
                        bonus_type = "amount";
                        amount = line_elem.find("[name='promotion_discount']").val();
                    }
                    else{
                        amount = line_elem.find("[name='bonus_quantity']").val();
                    }

                    bonus_rules.push({
                        early_out_pay_off_bonus_category:bonus_category,
                        early_out_pay_off_bonus_type:bonus_type,
                        early_out_pay_off_sale_quantity:sale_quantity,
                        early_out_pay_off_amount:amount,
                    });
                })
            }
        };
        $scope.early_out_pay_off_data_collection();
        
        $scope.over_time_pay_off_data_collection = function () {
            let active_tab = "ratio";
            let active_tab_elem = $("#promotion_form_over_time_pay_off li.uk-active");
            if (active_tab_elem.length){
                active_tab = active_tab_elem.attr("data-name");
            }


            if (active_tab === "ratio"){
                let sale_quantity = active_tab_elem.find("[name='sale_quantity']").val();
                let bonus_category = "ratio";
                let bonus_type = "quantity";
                let amount = 0;
                if (active_tab_elem.find("#over_time_pay_bonus_type2").prop("checked")){
                    bonus_type = "amount";
                    amount = active_tab_elem.find("[name='promotion_discount']").val();
                }
                else{
                    amount = active_tab_elem.find("[name='bonus_quantity']").val();
                }
                bonus_rules.push({
                    over_time_pay_off_bonus_category:bonus_category,
                    over_time_pay_off_bonus_type:bonus_type,
                    over_time_pay_off_sale_quantity:sale_quantity,
                    over_time_pay_off_amount:amount,
                });

            }
            else{
                $(".manual-rules-over_time_pay_off .form_section").each(function () {
                    let line_elem = $(this);
                    let sale_quantity = line_elem.find("[name='minimum_sale_quantity']").val();
                    let bonus_category = "manual";
                    let bonus_type = "quantity";
                    let amount = 0;
                    if (line_elem.find("#over_time_pay_bonus_type2").prop("checked")){
                        bonus_type = "amount";
                        amount = line_elem.find("[name='promotion_discount']").val();
                    }
                    else{
                        amount = line_elem.find("[name='bonus_quantity']").val();
                    }

                    bonus_rules.push({
                        over_time_pay_off_bonus_category:bonus_category,
                        over_time_pay_off_bonus_type:bonus_type,
                        over_time_pay_off_sale_quantity:sale_quantity,
                        over_time_pay_off_amount:amount,
                    });
                })
            }
        };
        $scope.over_time_pay_off_data_collection();
        
        
        
        


        let multiple_data_list = [];
        for (let item of bonus_rules){
            for(let key in item){
                multiple_data_list.push({
                    name:key+"[]",
                    value:item[key]
                });
            }
        }
        other.data_list = multiple_data_list;

        //
        // console.log(other)
        // return;

        Models.request_sender($http,"update","edit_pay_structure_template",function (data) {
            if (data.status){
                let url = "/pay-structure-templates";
                if ($scope.user_id !== ""){
                    url = "/profile/"+data.data.profile_id
                }
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };


}]);