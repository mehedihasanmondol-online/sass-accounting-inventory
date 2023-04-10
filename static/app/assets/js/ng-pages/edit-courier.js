// edit courier
app.register.controller("edit_courier",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.total_area = 0;
    Models.script_load("static/app/assets/js/ng-functions/courier.js",function () {
        Models.handlebars_resource(function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    Models.request_sender($http,"get","courier_info",function (data) {
                        $scope.courier = data;

                        $timeout(function () {
                            altair_uikit.reinitialize_grid_margin();
                            Models.init_requirement();
                        });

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
