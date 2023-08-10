// service view
app.register.controller("pay_structure_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.customize_permission = 0;
    Models.get_basic_info($http,$rootScope,function () {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }

        Models.request_sender($http,"get","pay_structure_template_info",function (data) {
            $scope.pay_structure_template = data;
            $timeout(function () {
                altair_md.checkbox_radio();
                altair_forms.switches();
            });
        },["'"+$routeParams.id+"'"]);
    });


}]);
