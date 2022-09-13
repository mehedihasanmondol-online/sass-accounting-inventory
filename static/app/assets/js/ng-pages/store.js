// store
app.register.controller("store",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.page_title = "Store info";
    $scope.edit_page_name = "edit-store";
    Models.google_map_resource(function () {
        $scope.$applyAsync(function () {
            Models.get_basic_info($http,$rootScope,function () {

                Models.request_sender($http,"get","store_info",function (data) {
                    $scope.store = data;
                    $timeout(function () {
                        Models.google_map.init(function (map) {
                            let instance = Models.google_map;
                            let current_marker = null;
                            if ($scope.store.latitude != 0){
                                current_marker = instance.add_marker({
                                    lat:Number($scope.store.latitude),
                                    lng:Number($scope.store.longitude),
                                    icon:'store'
                                });
                            }

                        })
                    });

                    // console.log(data);
                },["'"+$routeParams.member_id+"'",1]);
            })
        });
    });

}]);
