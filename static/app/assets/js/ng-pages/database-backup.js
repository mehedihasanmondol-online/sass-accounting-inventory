// add database_backup
app.register.controller("database_backup",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.permitted = 0;
    $scope.athorization_url = "";
    $scope.checking = 1;
    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","get_cloud_authorization",function (response) {
            $scope.checking = 0;
            if (!response.data.authorization){
                $scope.athorization_url = response.data.authorization_url;
                return;
            }
            else{
                $scope.permitted = 1;
            }
        },["'"+$location.path()+"'","'database_backup'","'"+Models.main_domain($rootScope)+"'"]);


        $scope.database_backup_on_drive = function () {
            Models.request_sender($http,'other','database_backup_on_drive',function (data,status) {
                Models.add_action(data,$location);
            });
        };
        $scope.token_reset = function () {
            Models.request_sender($http,'other','token_reset',function (data,status) {
                Models.add_action(data,$location);
                $route.reload();
            },["'database_backup'","'"+Models.main_domain($rootScope)+"'"]);
        };
        $scope.permission = function () {
            window.location = $scope.athorization_url ;
        };

        $scope.main_database_backup = function () {
            Models.request_sender($http,'other','main_database_backup',function (data,status) {
    
                if (data.status){
                    Models.add_action(data,$location);
    
                    let main_domain = Models.main_domain($rootScope);
                    let site_protocol = Models.site_protocol($rootScope);
                    let link = site_protocol + "://" + main_domain + "/"+data.data;
                    Models.file_downloader($http,{
                        file_path:link,
                        file_name:"Database file "
                    },function () {
    
                    },true);
    
                }
    
            });
        };

        


    });


}]);