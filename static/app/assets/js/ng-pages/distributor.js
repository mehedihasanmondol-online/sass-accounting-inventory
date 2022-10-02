// profile of distributor
app.register.controller("distributor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Distributor profile";

    $scope.main_domain = false;

    $scope.customize_permission = 0;
    Models.get_basic_info($http,$rootScope,function () {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }
        let member_id = $routeParams.member_id;
        Models.request_sender($http,"get","distributor_info",function (data) {
            $scope.user = data;

            Models.request_sender($http,"get","distribution_summary_info",function (response) {
                $scope.summary = response.data;
            },["'"+$scope.user.user_id+"'"]);

            Models.init_requirement();
            altair_uikit.reinitialize_grid_margin();
        },["'"+member_id+"'",true]);
    });
}]);
