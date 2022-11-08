// product section block
app.register.controller("product_section",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","product_section_info",function (data) {
            $scope.product_section = data;
            // console.log(data);
        },["'"+$routeParams.id+"'"]);
    })
}]);

