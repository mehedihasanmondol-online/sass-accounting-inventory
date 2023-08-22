// Activities
app.register.controller("document_flow",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_permission = 1;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.page_permission = Models.permission_of_part("dashboard",$rootScope);;
    });
}]);
