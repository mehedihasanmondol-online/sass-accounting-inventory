// add item
app.register.controller("edit_shift",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {

    Models.get_basic_info($http,$rootScope,function () {
        Models.request_sender($http,"get","shift_info",function (data) {
            $scope.shift = data;
            $timeout(function () {
                Models.init_requirement();
                altair_uikit.reinitialize_grid_margin();
            });

        },["'"+$routeParams.id+"'"]);




    });

    $scope.submit = function () {
        let other = {
            form_name:".edit-shift",
            data: {
                id:$routeParams.id,
                edit:1
            }
        };

        $scope.rootScope = $rootScope;
        Models.request_sender($http,"update","edit_shift",function (data) {
            if (data.status){
                Models.notify("Shift changed has been saved");
                $location.path("/shifts");
            }
        },[],other,$scope);
    };
}]);