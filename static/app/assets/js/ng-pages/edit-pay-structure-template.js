// add pay_structure_template
app.register.controller("edit_pay_structure_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.name = "";
    Models.get_basic_info($http,$rootScope,function () {
        Models.multiple_script_loader([
            "static/app/assets/js/ng-functions/item.js",
        ],function () {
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
                                        }
                                    });

                                    altair_uikit.reinitialize_grid_margin();
                                    Models.init_requirement();

                                });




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
                id:$routeParams.id
            }
        };
        Models.request_sender($http,"update","edit_pay_structure_template",function (data) {
            if (data.status){
                let url = "/pay-structure-templates";
                Models.add_action(data,$location,url);

            }
            // console.log(data);
        },[],other,$scope);
    };


}]);