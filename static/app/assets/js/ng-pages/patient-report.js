// patient report
app.register.controller("patient_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.report_url = "templates/app/pages/patient-statement-report.html?version="+AppVersion;
    if ($routeParams.report_type === 'therapy'){
        $scope.report_url = "templates/app/pages/patient-therapy-report.html?version="+AppVersion;
    }
    else if ($routeParams.report_type === 'new_patient'){
        $scope.report_url = "templates/app/pages/new-patient-statement-report.html?version="+AppVersion;
    }


}]);