// location tracking
app.register.controller("location_tracking",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Location tracking";
    $scope.loading = 1;
    $scope.location_types = [
        {
            name:"Admin live",
            type:"admin"
        },
        // {
        //     name:"User location",
        //     type:"user"
        // },
        {
            name:"Admin history",
            type:"admin_history"
        },


    ];
    $scope.type = $routeParams.type || 'admin';

    Models.get_basic_info($http,$rootScope,function () {

        if (Models.software_setting_by_key("distribution",$rootScope)){
            $scope.location_types = [
                {
                    name:"SR live",
                    type:"sale_representative"
                },
                {
                    name:"SR history",
                    type:"sale_representative_history"
                },
            ].concat($scope.location_types);

            $scope.type = $routeParams.type || 'sale_representative';
        }


        $scope.report_url = "templates/app/pages/user-location-activity.html?version="+AppVersion;
        if ($scope.type === 'admin'){
            $scope.report_url = "templates/app/pages/admin-location.html?version="+AppVersion;
        }
        else if ($scope.type === 'sale_representative'){
            $scope.report_url = "templates/app/pages/sale-representative-location.html?version="+AppVersion;
        }
        else if ($scope.type === 'admin_history'){
            $scope.report_url = "templates/app/pages/admin-location-history.html?version="+AppVersion;
        }
        else if ($scope.type === 'sale_representative_history'){
            $scope.report_url = "templates/app/pages/sale-representative-location-history.html?version="+AppVersion;
        }
    });

    $scope.loading_off = function () {
        $scope.loading = 0;
    }

}]);