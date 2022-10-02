// store
app.register.controller("store",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Store info";
    $scope.edit_page_name = "edit-store";
    $scope.customize_permission = 0;
    Models.google_map_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {
                if (Models.logged_user_type($rootScope) !== "auditor"){
                    $scope.customize_permission = 1;
                }
                Models.request_sender($http,"get","store_info",function (data) {
                    $scope.store = data;
                    $timeout(function () {
                        Models.google_map.init(function (container) {
                            let current_marker = null;
                            if ($scope.store.latitude != 0){
                                current_marker = container.add_marker({
                                    lat:Number($scope.store.latitude),
                                    lng:Number($scope.store.longitude),
                                    icon:'store',
                                    set_center:true
                                });
                            }

                        },document.getElementById("map"))
                    });

                    // console.log(data);
                },["'"+$routeParams.member_id+"'",1]);
            })
        });
    });

}]);
