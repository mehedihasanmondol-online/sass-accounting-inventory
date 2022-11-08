// add courier
app.register.controller("add_courier",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.script_load("static/app/assets/js/ng-functions/courier.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                $scope.pricing_rule_selector = function () {
                    Models.custom_selectize(".courier-rule-selectize",{
                        placeholder:"Pricing rule",
                        onInitialize:function () {
                            let instance = this;
                            Models.get_courier_pricing_rules($http,$rootScope,function (rules) {
                                for(let item of rules){
                                    item.label = item.name;
                                    item.value = item.id;
                                    instance.addOption(item);
                                }
                            });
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

                    altair_forms.dynamic_fields(false,false,false,function () {
                        $scope.pricing_rule_selector();
                        Models.tag_chooser($http,$scope,function (element) {
                        },options);

                        altair_uikit.reinitialize_grid_margin();
                        Models.init_requirement();
                    });
                });
                $scope.submit = function () {
                    let other_data = {
                        form_name:".add-courier",
                    };
                    Models.request_sender($http,'post',"add_courier",function (data) {
                        if (data.status){
                            Models.add_action(data,$location,"/couriers");
                        }

                    },[],other_data)
                };
            });
        });
    });




}]);
