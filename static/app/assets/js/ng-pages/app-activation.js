// add transport
app.register.controller("app_activation",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.activation_process = 'start';
    $scope.balance_checking = 1;
    $scope.payment_address = '';

    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();
            if (Models.software_setting_by_key('app_active_status',$rootScope) == 1){
                $scope.activation_process = 'done';
            }

        });

        Models.request_sender($http,"other","app_balance",function (response) {
            $scope.balance_checking = 0;
            if (response.status){
                $scope.balance = response.data;
                $scope.balance.invoice_balance_expire_text = moment($scope.balance.invoice_balance_expire).format('MMMM Do YYYY, h:mm:ss a');
                $scope.balance.sms_balance_expire_text = moment($scope.balance.sms_balance_expire).format('MMMM Do YYYY, h:mm:ss a');


                Models.request_sender($http,"other","domain_payment_address",function (response) {
                    $scope.payment_address = response.data;
                },["'"+$scope.balance.customer_mobile+"'"]);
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