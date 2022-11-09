
// product section
app.register.controller("product_section_block",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","product_section_block_info",function (data) {
            $scope.block = data;
            // console.log(data);
        },["'"+$routeParams.id+"'",1]);
    })
}]);
