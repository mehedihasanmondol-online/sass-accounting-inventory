// courier
app.register.controller("courier",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","courier_info",function (data) {
            $scope.courier = data;
            $timeout(function () {
                Models.init_requirement();
            })

            // console.log(data);
        },["'"+$routeParams.id+"'",1]);

        $scope.delete_area = function (id) {
            Models.deleter($http,$rootScope,"courier_areas",id,function (data) {
                if (data.status){
                    Models.notify("Delete done");
                    $route.reload();
                }
            })

        };

    })
}]);