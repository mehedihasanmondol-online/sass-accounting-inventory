// add item_set
app.register.controller("add_pay_structure_template",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.name = "";
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
        ],function () {
            Models.item_resource(function () {
                Models.handlebars_resource(function () {
                    $scope.$applyAsync(function () {
                        $timeout(function () {
                            let options = {
                                type: "designation",
                                class_name: ".designation-chooser",
                            };
                            Models.tag_chooser($http, $scope, function (element) {
                            }, options);

                            Models.init_requirement();
                            altair_forms.dynamic_fields(null,null,null,function (element,brand_new) {
                                Models.custom_selectize(".cost-type-selectize",{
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
                                        this.setValue('manual')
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

                                // altair_forms.dynamic_fields($(".manual-rules-late_pay_off"),null,0,function (element) {
                                //         altair_uikit.reinitialize_grid_margin();
                                //         Models.init_requirement();
                                //     });


                            };
                            $scope.late_pay_off_initiate();

                            $scope.early_out_pay_off_initiate = function(){

                                $("#promotion_tabs_early_out_pay_off").on("change.uk.tab",function (event,active) {
                                    let default_check_id = "early_out_bonus_type";

                                    let tab_name = active.find("a").attr("data-name");
                                    active.closest(".rule-container").find(".rule-category").val(tab_name);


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


                                // altair_forms.dynamic_fields($(".manual-rules-early_out_pay_off"),null,0,function (element) {
                                //         altair_uikit.reinitialize_grid_margin();
                                //         Models.init_requirement();
                                //     });


                            };
                            $scope.early_out_pay_off_initiate();

                            $scope.over_time_pay_off_initiate = function(){

                                $("#promotion_tabs_over_time_pay_off").on("change.uk.tab",function (event,active) {
                                    let default_check_id = "early_out_bonus_type";

                                    let tab_name = active.find("a").attr("data-name");
                                    active.closest(".rule-container").find(".rule-category").val(tab_name);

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


                                // altair_forms.dynamic_fields($(".manual-rules-over_time_pay_off"),null,0,function (element) {
                                //         altair_uikit.reinitialize_grid_margin();
                                //         Models.init_requirement();
                                //     });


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

                            $("#extra_benefit_status").on("change",function () {
                                let status = $(this).prop("checked");
                                if (status){
                                    $("#extra_benefit_rules .rule-content").removeClass("uk-hidden");
                                }
                                else{
                                    $("#extra_benefit_rules .rule-content").addClass("uk-hidden");
                                }
                            });
                         

                            setTimeout(function() {
                                // reinitialize uikit margin
                                altair_uikit.reinitialize_grid_margin();
                            },290);

                        });


                    });
                })
            });
        });



    });

    $scope.submit = function () {
        let other = {
            form_name:".add-item-set"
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

        Models.request_sender($http,"post","add_pay_structure_template",function (data) {
            if (data.status){
                let url = "/pay-structure-templates";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };
}]);