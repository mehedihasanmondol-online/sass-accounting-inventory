// edit courier
app.register.controller("edit_courier_area",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.total_area = 0;
    Models.script_load("static/app/assets/js/ng-functions/courier.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    Models.request_sender($http,"get","courier_area_info",function (data) {
                        $scope.courier_area = data;
                        Models.get_courier_pricing_rules($http,$rootScope,function (rules) {
                            $scope.pricing_rule_selector = function () {
                                Models.custom_selectize(".courier-rule-selectize",{
                                    dropDownAnimation:false,
                                    onInitialize:function () {
                                        let instance = this;
                                        for(let item of rules){
                                            item.label = item.name;
                                            item.value = item.id;
                                            instance.addOption(item);
                                        }
                                        instance.setValue($(instance.$input).attr("data-default-value"));
                                    }
                                });

                            };


                            $timeout(function () {
                                Models.init_requirement();
                                let options = {
                                    type:"courier_area",
                                    class_name:".area-chooser",
                                    // editable:false
                                };

                                $scope.pricing_rule_selector();
                                Models.tag_chooser($http,$scope,function (element) {
                                    element.setValue($(element.$input).attr("data-default-value"));
                                },options);

                                altair_uikit.reinitialize_grid_margin();
                                Models.init_requirement();


                            });
                        });


                        // console.log(data);
                    },["'"+$routeParams.id+"'"]);

                    $scope.submit = function () {
                        let others = {
                            form_name:".edit-courier-area",
                            data: {
                                id:$routeParams.id,
                                courier_id:$scope.courier_area.courier_id,
                                edit:1,
                            }
                        };

                        Models.request_sender($http,"update","edit_courier_area",function (data) {
                            if (data.status){
                                let url = "/courier/"+$scope.courier_area.courier_id;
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
