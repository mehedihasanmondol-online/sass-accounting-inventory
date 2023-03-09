// edit courier
app.register.controller("edit_courier",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.total_area = 0;
    Models.script_load("static/app/assets/js/ng-functions/courier.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    Models.request_sender($http,"get","courier_info",function (data) {
                        $scope.courier = data;

                        altair_uikit.reinitialize_grid_margin();
                        Models.init_requirement();

                        // Models.get_courier_pricing_rules($http,$rootScope,function (rules) {
                        //     $scope.pricing_rule_selector = function () {
                        //         Models.custom_selectize(".courier-rule-selectize",{
                        //             dropDownAnimation:false,
                        //             onInitialize:function () {
                        //                 let instance = this;
                        //                 for(let item of rules){
                        //                     item.label = item.name;
                        //                     item.value = item.id;
                        //                     instance.addOption(item);
                        //                 }
                        //                 instance.setValue($(instance.$input).attr("data-default-value"));
                        //             }
                        //         });
                        //
                        //     };
                        //
                        //
                        //     $timeout(function () {
                        //         Models.init_requirement();
                        //         let options = {
                        //             type:"courier_area",
                        //             class_name:".area-chooser",
                        //             // editable:false
                        //         };
                        //
                        //
                        //         let wraper = $("[data-dynamic-fields]");
                        //         let template = $("#field_template_modal").html() || '';
                        //         let i = 0;
                        //         for (let item of $scope.courier.areas){
                        //             let output = Models.compiler(template,{
                        //                 index:i,
                        //                 area_id:item.area_id,
                        //                 rule_id:item.rule_id,
                        //                 delete_button:$scope.courier.areas.length - 1 !== i,
                        //             });
                        //             wraper.append(output);
                        //             i++;
                        //         }
                        //         wraper.attr('dynamic-fields-counter',i);
                        //
                        //         altair_forms.dynamic_fields($(".courier-area"),null,$scope.courier.areas.length,function (element,brand_new) {
                        //             if (brand_new){
                        //                 $scope.pricing_rule_selector();
                        //                 Models.tag_chooser($http,$scope,function (element) {
                        //                     element.setValue($(element.$input).attr("data-default-value"));
                        //                 },options);
                        //
                        //                 altair_uikit.reinitialize_grid_margin();
                        //                 Models.init_requirement();
                        //             }
                        //
                        //
                        //         });
                        //
                        //         $scope.pricing_rule_selector();
                        //         Models.tag_chooser($http,$scope,function (element) {
                        //             element.setValue($(element.$input).attr("data-default-value"));
                        //         },options);
                        //
                        //         altair_uikit.reinitialize_grid_margin();
                        //         Models.init_requirement();
                        //
                        //
                        //     });
                        // });


                        // console.log(data);
                    },["'"+$routeParams.id+"'"]);

                    $scope.submit = function () {
                        let others = {
                            form_name:".edit-courier",
                            data: {
                                id:$routeParams.id,
                                edit:1,
                            }
                        };

                        Models.request_sender($http,"update","edit_courier",function (data) {
                            if (data.status){
                                let url = "/couriers";
                                Models.add_action(data,$location,url);
                            }
                            // console.log(data);
                        },[],others);
                    };
                })
            });
        });
    });

}]);
