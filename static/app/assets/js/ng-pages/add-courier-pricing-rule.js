// add courier pricing rule
app.register.controller("add_courier_pricing_rule",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {


    Models.handlebars_resource(function () {
        $scope.$applyAsync(function () {
            $timeout(function () {
                Models.init_requirement();
                altair_forms.dynamic_fields(false,false,false,function () {
                    altair_uikit.reinitialize_grid_margin();
                    Models.init_requirement();
                });


            });
            $scope.submit = function () {
                let other_data = {
                    form_name:".add-courier-pricing-rule",
                };
                Models.request_sender($http,'post',"add_courier_pricing_rule",function (data) {
                    if (data.status){
                        Models.add_action(data,$location,"/courier-pricing-rules");

                    }

                },[],other_data)
            };
        });

    });


}]);
