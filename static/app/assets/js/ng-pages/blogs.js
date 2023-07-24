// controller list
app.register.controller("blogs",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    $scope.limit = '50';
    $scope.total = 0;
    $scope.skip = 0;
    $scope.next_load = 1;

    $scope.query_data = {};
    $scope.collection_name = "blogs";
    $scope.rows = [];

    Models.get_basic_info($http,$rootScope,function (data) {
        $scope.contact_list_init = function(){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                $timeout(function () {
                    Models.scroll_finish(".handlers",function () {
                        $scope.$apply(function () {
                            $scope.contact_list_load(function () {
                            });
                        });
                    });

                });
            })
        };
        $scope.contact_list_load = function(call_back=function () {}){
            Models.request_data_load($http,$scope,$rootScope,$timeout,function (data) {
                call_back(data);
            });
        };

        $scope.contact_list_init();

        $timeout(function () {
            Models.init_requirement();
        });

        $scope.search_value = "";
        let joining = 0;

        let search_field = Models.search_field_init("#contact_list_search");
        search_field.init({
            onAfter:function () {
                if ($scope.search_value.length >= 0){
                    $scope.query_data.search_keyword = $scope.search_value;
                    $scope.rows = [];
                    $scope.skip = 0;
                    $scope.next_load = 1;
                    $scope.contact_list_load();
                }

            },
            delay:700
        });

        $scope.delete = function (user_id) {
            Models.deleter($http,$rootScope,$scope.collection_name,user_id,function (data) {
                if (data.status){
                    let index = Models.index_number($scope.rows,"user_id",user_id);
                    if (index !==-1){
                        $scope.rows.splice(index, 1);
                    }
                }
            })

        };

    });


}]);
