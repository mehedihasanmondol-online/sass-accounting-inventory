// sales report
app.register.controller("sales_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.report_url = "templates/app/pages/sale-report.html?version="+AppVersion;
    if ($routeParams.report_type === 'customer'){
        $scope.report_url = "templates/app/pages/customer-sale-report.html?version="+AppVersion;
    }
    else if ($routeParams.report_type === 'overdue'){
        $scope.report_url = "templates/app/pages/overdue-sale-report.html?version="+AppVersion;
    }

    else if ($routeParams.report_type === 'service'){
        $scope.report_url = "templates/app/pages/service-sale-report.html?version="+AppVersion;
    }


}]);