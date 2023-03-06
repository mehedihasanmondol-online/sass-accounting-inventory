//sales taxes report
app.register.controller("customer_statement_report",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    $scope.loading = true;
    $scope.load_status = 0;
    $scope.page_permission = 1;
    $scope.account_id = $routeParams.account_id || null;
    Models.get_basic_info($http,$rootScope,function () {

        if ($scope.account_id){
            $scope.loading = 0;
            $scope.load_status = 1;
        }
        else{
            Models.request_sender($http,"get","get_report_requirement",function (requirement) {
                $location.path((Models.software_setting_by_key("party_statement_report",$rootScope) ? "party-statement-report/"  : "customer-statement-report/")+requirement.transactions_type+"/"+requirement.user_id+"/"+requirement.start_date+"/"+requirement.end_date+"/"+requirement.account_id+"/"+requirement.branch_id);
            },["'customer_statement'"])
        }


    });
}]);