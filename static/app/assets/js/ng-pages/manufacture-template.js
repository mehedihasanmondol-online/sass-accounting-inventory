// template view
app.register.controller("manufacture_template",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.vat_switch = 0;
    $scope.commission_switch = 0;
    $scope.labor_cost_switch = 0;
    let id = $routeParams.id;
    Models.get_basic_info($http,$rootScope,function () {
        $scope.software_info = Models.software_info($rootScope);
        $scope.manufacture_switch = Models.is_manufacture_switch_on($rootScope);
        Models.request_sender($http,"get","manufacture_template",function (data) {
            $scope.template = data;
            $timeout(function () {
                altair_md.checkbox_radio();
                altair_forms.switches();
            });
        },["'"+id+"'"]);
    });


}]);
