// add item
app.register.controller("add_shift",['$scope','$http','$rootScope','service','$location','$route','$timeout',function ($scope,$http,$rootScope,service,$location,$route,$timeout) {

    $scope.days = [
        "Sunday",
        "Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"
    ];

    Models.get_basic_info($http,$rootScope,function () {
        $timeout(function () {
            Models.init_requirement();

            setTimeout(function() {
                // reinitialize uikit margin
                altair_uikit.reinitialize_grid_margin();
            },290);


        });


    });

    $scope.submit = function () {
        let other = {
            form_name:".add-shift",
        };

        $scope.rootScope = $rootScope;
        Models.request_sender($http,"post","add_shift",function (data) {
            if (data.status){
                Models.notify("Shift saved");
                $location.path("/shifts");
            }
        },[],other,$scope);
    };
}]);