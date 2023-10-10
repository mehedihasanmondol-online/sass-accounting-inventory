// Add manufacture template
app.register.controller("edit_manufacture_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.template_id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.software_info = Models.software_info($rootScope);
        $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
        $scope.manufacture_workflow = Models.software_setting_by_key("manufacture_workflow",$rootScope);

        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/document.js",
            "static/app/assets/js/ng-functions/item.js",
            "static/app/assets/js/ng-functions/sale-calculation.js",
            "static/app/assets/js/ng-functions/manufacture-calculation.js",
        ],function () {
            Models.handlebars_resource(function () {
                $scope.$applyAsync(function () {

                    let calculator = Models.manufacture_template_calculation();
                    $scope.calculation = {};
                    $("#page_content").on("keyup paste",".edit_manufacture_template input",function (e) {
                        let selectize_parent = $(this).closest(".selectize-control");
                        if (!selectize_parent.length){
                            $scope.$applyAsync(function () {
                                $scope.calculation = calculator.calculation();
                            });

                        }

                    });
                    Models.request_sender($http,"get","manufacture_template",function (template_info) {
                        $scope.template = template_info;
                        $timeout(function () {
                            $("[data-dynamic-fields]").each(function () {
                                let wraper = $(this);
                                let template_type = wraper.attr('data-dynamic-fields');
                                let template = $("#"+template_type).html() || '';


                                let items = template_type === 'raw_items_template' ? $scope.template.raw_materials : template_type === 'pipeline_items_template' ? $scope.template.pipeline_items : $scope.template.finish_goods;

                                let i = 0;
                                for (let item of items){
                                    let output = Models.compiler(template,Object.assign({
                                        template_type,
                                        index:i,
                                        software_info:$scope.software_info,
                                        delete_button:items.length - 1 !== i,

                                    },item));
                                    wraper.append(output);
                                    i++;
                                }

                                wraper.attr('dynamic-fields-counter',i);

                                altair_forms.dynamic_fields($(this).closest(".items-parent"),null,items.length,function (element,brand_new) {
                                    $scope.line_initialize(element);
                                    if (brand_new){
                                        Models.init_requirement();
                                    }
                                });

                            });

                            Models.customer_vendor_finder($http,$rootScope,{
                                key_name:'customer',
                                user_type:'customer',
                                element:".user-selector,.end-user-finder",
                                onInitialize:function (instance) {
                                }
                            },$scope);

                            Models.init_requirement();
                        });
                    },["'"+$scope.template_id+"'"]);

                    $scope.line_initialize = function(element){
                        let selectize_element = $(element).find(".item-finder");
                        let inventory_type = selectize_element.attr("data-type") || '';

                        let size_switch = Models.software_setting_by_key('item_additional_fields',$rootScope).size;
                        Models.custom_selectize(".document-service-unit",{
                            onChange:function () {
                                $scope.$applyAsync(function () {
                                    $scope.calculation = calculator.calculation();
                                });
                            }
                        });

                        Models.custom_selectize(".document-service-size",{});

                        Models.item_finder($http,$rootScope,{
                            key_name:"only_item_"+inventory_type,
                            element:selectize_element,
                            shortcut_tooltip:false,
                            inventory_type,
                            onChange:function (value,instance) {
                                let list = Models.get_list_from_selectize(instance);
                                // filter this item info
                                let item_info = Models.custom_filter(list,"item_id",value);
                                let this_service = $(instance.$input).closest(".service-item");
                                let this_unit_selecter = Models.get_selectize_instance(this_service.find(".document-service-unit"));
                                let this_size_selecter = Models.get_selectize_instance(this_service.find(".document-service-size"));


                                if (this_unit_selecter){
                                    if (item_info !== undefined){
                                        Models.item_sizes($http,item_info,function (sizes) {
                                            Models.item_units($http,item_info,function (units) {
                                                item_info.units = units;
                                                $(this_service).data(item_info);
                                                //কোন একটা অজানা কারনে একবার clear করলে হয়না । তাই দুইবার  clear করা হয়েছে।
                                                this_unit_selecter.clearOptions();
                                                this_unit_selecter.clearOptions();
                                                if (size_switch && this_size_selecter){
                                                    this_size_selecter.clearOptions();
                                                    this_size_selecter.clearOptions();
                                                }


                                                let i=0;
                                                for (let item of units){
                                                    item.label = item.unit_name;
                                                    item.value = item.id;
                                                    this_unit_selecter.addOption(item);
                                                    if (i===0){
                                                        this_unit_selecter.setValue(item.id);
                                                    }
                                                    i++;
                                                }

                                                if (size_switch && this_size_selecter) {
                                                    i = 0;

                                                    for (let item of sizes) {
                                                        item.label = item.size;
                                                        item.value = item.id;
                                                        this_size_selecter.addOption(item);
                                                        if (i === 0) {
                                                            this_size_selecter.setValue(item.id, "silent");
                                                        }
                                                        i++;
                                                    }
                                                }


                                                /// if default value available
                                                if (instance.getValue() === $(instance.$input).attr("data-default-value")){
                                                    let default_unit_id = $(this_unit_selecter.$input).attr("data-default-value");
                                                    if (default_unit_id !== undefined){
                                                        this_unit_selecter.setValue(default_unit_id);
                                                    }

                                                    if (size_switch && this_size_selecter) {
                                                        let default_size_id = $(this_size_selecter.$input).attr("data-default-value");
                                                        if (default_size_id !== undefined) {
                                                            this_size_selecter.setValue(default_size_id, "silent");
                                                        }
                                                    }
                                                }

                                                $scope.$applyAsync(function () {
                                                    $scope.calculation = calculator.calculation();
                                                });

                                            });
                                        });


                                    }
                                }



                            }
                        });
                    };


                });
            });
        });

    });


    $scope.submit = function () {
        let other_data = {
            form_name:".edit_manufacture_template",
            data:{
                id:$scope.template.id
            }
        };

        Models.request_sender($http,'update',"edit_manufacture_template",function (data) {
            if (data.status){
                let url = "/manufacture-templates";
                Models.add_action(data,$location,url);
            }

        },[],other_data)
    };


}]);
