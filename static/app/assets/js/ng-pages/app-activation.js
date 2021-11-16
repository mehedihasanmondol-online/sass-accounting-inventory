// add transport
app.register.controller("app_activation",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.activation_process = 'start';
    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();
            if (Models.software_setting_by_key('app_active_status',$rootScope) == 1){
                $scope.activation_process = 'done';
            }

        });

        $scope.submit = function () {
            let other_data = {
                form_name:".app-activation-form",
            };
            Models.request_sender($http,'other',"confirm_activation_key",function (data) {
                if (data.status){
                   $rootScope.basic_info.software_info.app_active_status = 1;
                   Models.add_action(data,$location,'/');
                }

            },[],other_data);
        };

        $scope.send_activation_request = function () {

            Models.request_sender($http,'other',"send_activation_request",function (data) {
                if (data.status){
                    $scope.activation_process = 'pending';
                }

            },[]);
        };

    });


}]);