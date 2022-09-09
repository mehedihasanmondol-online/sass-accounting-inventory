// profile of distributor
app.register.controller("distributor",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Distributor profile";

    $scope.main_domain = false;

    Models.get_basic_info($http,$rootScope,function () {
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
