// account source manager
app.register.controller("account_source",['$scope','$http','$rootScope','service','$location','$route','$timeout','$routeParams',function ($scope,$http,$rootScope,service,$location,$route,$timeout,$routeParams) {
    let id = $routeParams.id;
    Models.fancy_tree_resource(function () {
        Models.script_load("static/app/assets/js/ng-functions/account_map.js",function () {
            $scope.$applyAsync(function () {
                Models.get_basic_info($http,$rootScope,function () {
                    $timeout(function () {
                        Models.init_requirement();
                        let option = {
                            source_type:"account",
                            tree_element:".account-source-tree",
                            section_element:".account-source-add-section",
                            accounts_category:id,
                        };

                        if (!Models.is_main_domain($rootScope)){
                            option.delete = false;
                        }

                        // console.log(option);
                        Models.map_source_manager($http,$rootScope,$scope,$timeout,option);
                    });

                });
            });
        });
    });


}]);
