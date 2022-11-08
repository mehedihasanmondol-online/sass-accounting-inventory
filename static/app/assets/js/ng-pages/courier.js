// courier
app.register.controller("courier",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","courier_info",function (data) {
            $scope.courier = data;
            // console.log(data);
        },["'"+$routeParams.id+"'",1]);
    })
}]);