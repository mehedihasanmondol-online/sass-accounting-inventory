// add database_backup
app.register.controller("database_backup",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.activation_process = 'start';
    $scope.balance_checking = 1;
    $scope.payment_address = '';

    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","get_cloud_autorization",function (response) {
            if (!response.data.authorization){
                window.location = response.data.authorization_url;
                return;
            }
        },["'"+$location.path()+"'","'database_backup'","'"+Models.main_domain($rootScope)+"'"]);


        $scope.database_backup_on_drive = function () {
            Models.request_sender($http,'other','database_backup_on_drive',function (data,status) {
                Models.add_action(data,$location);
            });
        };

    });


}]);