// sales report
app.register.controller("admin_pay_structure",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.report_url = "templates/app/pages/edit-pay-structure-template.html?version="+AppVersion;

}]);