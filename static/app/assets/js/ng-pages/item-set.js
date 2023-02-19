// service view
app.register.controller("item_set",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.customize_permission = 0;
    Models.get_basic_info($http,$rootScope,function () {
        if (Models.logged_user_type($rootScope) !== "auditor"){
            $scope.customize_permission = 1;
        }
        $scope.item_additional_fields = Models.software_setting_by_key('item_additional_fields',$rootScope);
        Models.request_sender($http,"get","item_set_info",function (data) {
            $scope.item_set = data;
            $timeout(function () {
                altair_md.checkbox_radio();
                altair_forms.switches();
            });
        },["'"+$routeParams.id+"'"]);
    });


}]);
